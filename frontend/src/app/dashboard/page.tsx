'use client';

import { useEffect, useState, Suspense } from 'react';
import { useSearchParams } from 'next/navigation';
import RequestList from '@/components/dashboard/RequestList';
import DetailPanel from '@/components/dashboard/DetailPanel';
import FilterBar from '@/components/dashboard/FilterBar';
import { useWebSocket } from '@/hooks/useWebSocket';
import { useNotifications } from '@/hooks/useNotifications';
import { useAuthStore } from '@/lib/zustand/authStore';
import { toast } from 'sonner';
import { ServiceRequest, Department, User, DashboardStats } from '@hotel-system/types';
import AnalyticsDashboard from '@/components/analytics/AnalyticsDashboard';
import AdminPanel from '@/components/admin/AdminPanel';

type DashboardView = 'requests' | 'analytics' | 'admin';

function DashboardContent() {
  const searchParams = useSearchParams();
  const { user } = useAuthStore();
  const [currentView, setCurrentView] = useState<DashboardView>('requests');

  // Filter state (persisted in localStorage)
  const [filters, setFilters] = useState(() => {
    if (typeof window !== 'undefined') {
      const saved = localStorage.getItem('dashboard-filters');
      return saved ? JSON.parse(saved) : {
        status: null,
        department_id: null,
        is_urgent: null,
      };
    }
    return { status: null, department_id: null, is_urgent: null };
  });

  // Initial department filter from JWT
  useEffect(() => {
    if (user?.department_access && user.department_access.length > 0 && !filters.department_id) {
      const firstDept = user.department_access.find((d): d is string => d !== null);
      if (firstDept) {
        setFilters((prev: any) => ({ ...prev, department_id: firstDept }));
      }
    }
  }, [user, filters.department_id]);

  // Save filters to localStorage
  useEffect(() => {
    if (typeof window !== 'undefined') {
      localStorage.setItem('dashboard-filters', JSON.stringify(filters));
    }
  }, [filters]);

  const [requests, setRequests] = useState<ServiceRequest[]>([]);
  const [departments, setDepartments] = useState<Department[]>([]);
  const [staff, setStaff] = useState<User[]>([]);
  const [stats, setStats] = useState<DashboardStats | null>(null);
  const [selectedRequestId, setSelectedRequestId] = useState<string | null>(
    searchParams.get('request') || null
  );

  const hotelId = user?.hotel_id || '';

  // Notifications setup
  const {
    permission: notificationPermission,
    requestPermission,
    showAssignmentNotification,
    showStatusChangeNotification,
  } = useNotifications();

  // Request notification permission on mount (D-09)
  useEffect(() => {
    if (notificationPermission === 'default') {
      // Show a prompt to user with clear explanation
      const hasPrompted = localStorage.getItem('notification-prompted');
      if (!hasPrompted) {
        toast('Stay updated on guest requests with browser notifications', {
          action: {
            label: 'Enable',
            onClick: () => {
              requestPermission();
              localStorage.setItem('notification-prompted', 'true');
            },
          },
        });
        localStorage.setItem('notification-prompted', 'true');
      }
    }
  }, [notificationPermission, requestPermission]);

  // Fetch initial data
  useEffect(() => {
    async function fetchData() {
      const params = new URLSearchParams();
      if (filters.department_id) params.append('department_id', filters.department_id);
      if (filters.status) params.append('status', filters.status);
      if (filters.is_urgent !== null) params.append('is_urgent', filters.is_urgent.toString());

      const [requestsRes, deptsRes, staffRes, statsRes] = await Promise.all([
        fetch(`/api/v1/hotels/${hotelId}/service-requests?${params}`, {
          headers: { Authorization: `Bearer ${localStorage.getItem('token')}` },
        }),
        fetch(`/api/v1/dashboard/hotels/${hotelId}/departments`, {
          headers: { Authorization: `Bearer ${localStorage.getItem('token')}` },
        }),
        fetch(`/api/v1/dashboard/hotels/${hotelId}/staff`, {
          headers: { Authorization: `Bearer ${localStorage.getItem('token')}` },
        }),
        fetch(`/api/v1/dashboard/hotels/${hotelId}/stats?${params}`, {
          headers: { Authorization: `Bearer ${localStorage.getItem('token')}` },
        }),
      ]);

      if (requestsRes.ok) {
        const data = await requestsRes.json();
        setRequests(data.data);
      }
      if (deptsRes.ok) {
        const data = await deptsRes.json();
        setDepartments(data.data);
      }
      if (staffRes.ok) {
        const data = await staffRes.json();
        setStaff(data.data);
      }
      if (statsRes.ok) {
        const data = await statsRes.json();
        setStats(data.data);
      }
    }

    if (hotelId) fetchData();
  }, [hotelId, filters]);

  // WebSocket integration
  const { isConnected, connectionStatus } = useWebSocket({
    channels: [
      `hotel.${hotelId}.requests`,
      filters.department_id ? `department.${filters.department_id}.requests` : null,
      selectedRequestId ? `request.${selectedRequestId}` : null,
      `hotel.${hotelId}.presence`,
    ].filter((c): c is string => Boolean(c)),
  });

  // Handle WebSocket events
  useEffect(() => {
    if (!isConnected) return;

    const handleEvent = (event: CustomEvent) => {
      const { type, data } = event.detail;

      switch (type) {
        case 'ServiceRequestCreated':
          // Add new request at top with flash animation
          setRequests(prev => [{ ...data.request, isNew: true }, ...prev]);
          // Update stats
          setStats(prev => prev ? { ...prev, pending: prev.pending + 1 } : null);
          // Show in-app badge notification
          toast.info('New service request received', {
            description: `Room ${data.request.room?.room_number || 'Unknown'} - ${data.request.department?.name || 'General'}`,
          });
          break;

        case 'ServiceRequestStatusChanged':
          // Update request status
          setRequests(prev => prev.map(req =>
            req.id === data.request_id
              ? { ...req, status: data.to_status }
              : req
          ));
          // Update stats
          setStats(prev => {
            if (!prev) return null;
            const fromKey = data.from_status === 'in_progress' ? 'in_progress' : data.from_status;
            const toKey = data.to_status === 'in_progress' ? 'in_progress' : data.to_status;
            return {
              ...prev,
              [fromKey]: Math.max(0, (prev as any)[fromKey] - 1),
              [toKey]: (prev as any)[toKey] + 1,
            };
          });
          // Show notification for status changes
          const updatedRequest = requests.find(r => r.id === data.request_id);
          if (updatedRequest?.room?.room_number) {
            showStatusChangeNotification(updatedRequest.room.room_number, data.to_status);
            toast.success(`Request status updated to ${data.to_status.replace('_', ' ')}`);
          }
          break;

        case 'ServiceRequestAssigned':
          // Check if assigned to current user
          const isAssignedToMe = data.new_staff_id === user?.id;

          // Update assigned staff
          setRequests(prev => prev.map(req =>
            req.id === data.request_id
              ? { ...req, assigned_staff_id: data.new_staff_id }
              : req
          ));

          // Show all three notifications for assignment (D-13)
          if (isAssignedToMe) {
            const assignedRequest = requests.find(r => r.id === data.request_id);
            if (assignedRequest) {
              // Browser push notification (D-10: includes urgency indicator)
              showAssignmentNotification(
                user?.name || 'You',
                assignedRequest.room?.room_number || 'Unknown',
                assignedRequest.department?.name || 'General',
                assignedRequest.is_urgent
              );
              // In-app badge notification
              toast.success('🔔 You have been assigned to a new request!', {
                description: `Room ${assignedRequest.room?.room_number} - ${assignedRequest.department?.name}`,
                duration: 5000,
              });
            }
          } else if (data.previousStaffId === user?.id) {
            // Unassigned notification
            toast.info('Request unassigned from you');
          }
          break;

        case 'MessageSent':
          // If in detail panel for this conversation, refresh
          if (selectedRequestId) {
            // Trigger refresh of conversation messages
            setSelectedRequestId(selectedRequestId);
          }
          // Show notification for new messages
          if (data.sender_type === 'guest' && data.message?.conversation_id) {
            toast.success('New message from guest', {
              description: data.message.content?.substring(0, 50) + '...',
            });
          }
          break;

        case 'StaffOnlineStatusChanged':
          // Update staff online status
          setStaff(prev => prev.map(s =>
            s.id === data.staff_id
              ? { ...s, is_online: data.is_online }
              : s
          ));
          // Show subtle notification for staff coming online
          if (data.is_online && data.staff_id !== user?.id) {
            const staffMember = staff.find(s => s.id === data.staff_id);
            if (staffMember) {
              toast(`${staffMember.name} is now online`, {
                description: 'Available for assignments',
                duration: 3000,
              });
            }
          }
          break;
      }
    };

    window.addEventListener('ws-event', handleEvent as EventListener);
    return () => window.removeEventListener('ws-event', handleEvent as EventListener);
  }, [isConnected, selectedRequestId]);

  const selectedRequest = requests.find(r => r.id === selectedRequestId) || null;

  const canAccessAdmin = user?.role === 'admin' || user?.role === 'manager';

  return (
    <div className="h-screen flex flex-col bg-gray-50 dark:bg-gray-900">
      {/* Header */}
      <header className="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
        <div className="px-4 py-3">
          <div className="flex items-center justify-between mb-3">
            <h1 className="text-xl font-semibold text-gray-900 dark:text-white">
              Staff Dashboard
            </h1>
            {connectionStatus !== 'connected' && (
              <div className="flex items-center gap-2 text-amber-600 dark:text-amber-400">
                <div className="w-2 h-2 rounded-full bg-amber-500 animate-pulse" />
                <span className="text-sm">
                  {connectionStatus === 'connecting' ? 'Connecting...' : 'Reconnecting...'}
                </span>
              </div>
            )}
          </div>

          {/* Navigation Tabs */}
          <nav className="flex gap-1">
            <button
              onClick={() => setCurrentView('requests')}
              className={`
                px-4 py-2 text-sm font-medium rounded-lg transition-colors
                ${currentView === 'requests'
                  ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300'
                  : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                }
              `}
            >
              📋 Requests
            </button>
            <button
              onClick={() => setCurrentView('analytics')}
              className={`
                px-4 py-2 text-sm font-medium rounded-lg transition-colors
                ${currentView === 'analytics'
                  ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300'
                  : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                }
              `}
            >
              📊 Analytics
            </button>
            {canAccessAdmin && (
              <button
                onClick={() => setCurrentView('admin')}
                className={`
                  px-4 py-2 text-sm font-medium rounded-lg transition-colors
                  ${currentView === 'admin'
                    ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300'
                    : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                  }
                `}
              >
                ⚙️ Admin
              </button>
            )}
          </nav>
        </div>
      </header>

      {/* Content based on current view */}
      {currentView === 'requests' && (
        <>
          {/* Filter Bar */}
          <FilterBar
            filters={filters}
            setFilters={setFilters}
            departments={departments}
            userDepartmentAccess={user?.department_access || []}
            stats={stats}
          />

          {/* Main Content - Split View */}
          <div className="flex-1 flex overflow-hidden">
            {/* Request List */}
            <div className="w-full md:w-1/2 lg:w-2/5 border-r border-gray-200 dark:border-gray-700">
              <RequestList
                requests={requests}
                selectedRequestId={selectedRequestId}
                onSelectRequest={setSelectedRequestId}
              />
            </div>

            {/* Detail Panel */}
            <div className="hidden md:block md:w-1/2 lg:w-3/5">
              <DetailPanel
                request={selectedRequest}
                staff={staff}
                onClose={() => setSelectedRequestId(null)}
              />
            </div>
          </div>

          {/* Mobile Detail Modal */}
          {selectedRequestId && (
            <div className="md:hidden fixed inset-0 z-50 bg-white dark:bg-gray-800">
              <DetailPanel
                request={selectedRequest}
                staff={staff}
                onClose={() => setSelectedRequestId(null)}
              />
            </div>
          )}
        </>
      )}

      {currentView === 'analytics' && (
        <div className="flex-1 overflow-auto p-4">
          <AnalyticsDashboard hotelId={hotelId} />
        </div>
      )}

      {currentView === 'admin' && canAccessAdmin && (
        <AdminPanel hotelId={hotelId} />
      )}
    </div>
  );
}

export default function DashboardPage() {
  return (
    <Suspense fallback={
      <div className="h-screen flex items-center justify-center bg-gray-50 dark:bg-gray-900">
        <div className="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600" />
      </div>
    }>
      <DashboardContent />
    </Suspense>
  );
}
