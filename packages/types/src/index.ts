// User types (from User model)
export interface User {
  id: string;
  hotel_id: string;
  name: string;
  email: string;
  role: 'admin' | 'manager' | 'staff';
  telegram_id: string | null;
  email_verified_at: string | null;
  created_at: string;
  updated_at: string;
  departments?: Department[];
  department_access?: string[];
  is_online?: boolean;
}

// Hotel types (from Hotel model)
export interface Hotel {
  id: string;
  name: string;
  address: string | null;
  phone: string | null;
  email: string | null;
  settings: Record<string, any> | null;
  created_at: string;
  updated_at: string;
  rooms_count?: number;
  users_count?: number;
}

// Room types (from Room model)
export interface Room {
  id: string;
  hotel_id: string;
  room_number: string;
  number?: string; // Alias for room_number for compatibility
  qr_code: string;
  qr_code_url: string | null;
  is_active: boolean;
  floor: number | null;
  created_at: string;
  updated_at: string;
  hotel?: Hotel;
}

// Department types (from Department model)
export interface Department {
  id: string;
  name: string;
  slug: string;
  description: string | null;
  color?: string;
  created_at: string;
  updated_at: string;
}

// JWT payload types (from CONTEXT.md decisions D-03, D-04)
export interface JwtPayload {
  iss: string;
  iat: number;
  exp: number;
  type: 'staff' | 'guest';
}

export interface StaffJwtPayload extends JwtPayload {
  type: 'staff';
  user_id: string;
  hotel_id: string;
  role: User['role'];
  department_access: string[];
}

export interface GuestJwtPayload extends JwtPayload {
  type: 'guest';
  room_id: string;
  hotel_id: string;
}

// API response types (API-02)
export interface ApiResponse<T> {
  data: T;
  message?: string;
  meta?: Record<string, any>;
}

export interface ApiError {
  error: string;
  message?: string;
  errors?: Record<string, string[]>;
  retry_after?: number;
}

// Authentication types
export interface LoginRequest {
  email: string;
  password: string;
}

export interface LoginResponse {
  user: User;
}

export interface GuestSessionRequest {
  room_id: string;
}

export interface GuestSessionResponse {
  room: Room;
}

// Form types for API validation (API-06)
export interface CreateHotelRequest {
  name: string;
  address?: string;
  phone?: string;
  email?: string;
  settings?: Record<string, any>;
}

export interface CreateRoomRequest {
  hotel_id: string;
  room_number: string;
  floor?: number;
  is_active?: boolean;
}

// Chat types
export interface Conversation {
  id: string;
  room_id: string;
  hotel_id: string;
  guest_identifier: string | null;
  guest_device_id: string | null;
  started_at: string;
  last_message_at: string | null;
  message_count: number;
  created_at: string;
  updated_at: string;
  room?: Room;
  hotel?: Hotel;
}

export interface Message {
  id: string;
  conversation_id: string;
  room_id: string;
  hotel_id: string;
  sender_type: 'guest' | 'staff' | 'ai';
  sender_id: string | null;
  content: string;
  is_ai_generated: boolean;
  ai_confidence: number | null;
  created_at: string;
  updated_at: string;
  service_request?: ServiceRequest;
  sender?: User;
}

export type SenderType = 'guest' | 'staff' | 'ai';

export interface ChatData {
  conversation: Conversation;
  room: Room & { hotel: Hotel };
  messages: Message[];
}

export interface SendMessageRequest {
  conversation_id: string;
  content: string;
  sender_type?: SenderType;
  sender_id?: string;
}

export interface SendMessageResponse {
  message: Message;
  ai_response: {
    message: Message;
    confidence: number;
    escalated: boolean;
  } | null;
}

// Service Request types
export interface ServiceRequest {
  id: string;
  conversation_id: string;
  room_id: string;
  hotel_id: string;
  department_id: string;
  message_id: string | null;
  status: 'pending' | 'in_progress' | 'completed';
  is_urgent: boolean;
  description: string;
  guest_details: string | null;
  ai_confidence: number;
  assigned_staff_id: string | null;
  completed_at: string | null;
  created_at: string;
  updated_at: string;
  department?: Department;
  room?: Room;
  hotel?: Hotel;
  assigned_staff?: User;
  status_history?: RequestStatusHistory[];
}

export type ServiceRequestStatus = 'pending' | 'in_progress' | 'completed';

export interface RequestStatusHistory {
  id: string;
  service_request_id: string;
  from_status: ServiceRequestStatus | null;
  to_status: ServiceRequestStatus;
  changed_by_staff_id: string | null;
  notes: string | null;
  created_at: string;
  updated_at: string;
  changed_by_staff?: User;
}

export interface CreateServiceRequestRequest {
  conversation_id: string;
  room_id: string;
  hotel_id: string;
  message_id?: string;
  description: string;
  guest_details?: string;
}

export interface UpdateServiceRequestRequest {
  status?: ServiceRequestStatus;
  department_id?: string;
  assigned_staff_id?: string;
  is_urgent?: boolean;
  description?: string;
  guest_details?: string;
  status_notes?: string;
}

export interface ServiceRequestClassification {
  department_id: string;
  department_name: string;
  confidence: number;
  reasoning: string;
  is_urgent: boolean;
}

export interface CreateServiceRequestResponse {
  request: ServiceRequest;
  classification: ServiceRequestClassification;
  follow_up_question: string | null;
}

// Dashboard types
export interface DashboardStats {
  pending: number;
  in_progress: number;
  completed: number;
  urgent: number;
  unassigned: number;
  my_assigned: number;
}

// Rating types (RATE-01 through RATE-04)
export interface Rating {
  id: string;
  service_request_id: string;
  room_id: string;
  hotel_id: string;
  rating: number; // 1-5
  comment: string | null;
  rated_at: string;
}

export interface CreateRatingRequest {
  rating: number; // 1-5
  comment?: string;
}

// Analytics types (ANAL-01 through ANAL-07)
export interface AnalyticsDashboard {
  total_requests: number;
  avg_response_time: {
    first_response: number; // seconds
    acknowledged: number; // seconds
    resolution: number; // seconds
  };
  completion_rate: number; // percentage
  avg_rating: {
    average: number;
    count: number;
    distribution: {
      1: number;
      2: number;
      3: number;
      4: number;
      5: number;
    };
  };
  request_volume: Array<{
    date: string;
    count: number;
  }>;
  by_department: Array<{
    department: string;
    count: number;
  }>;
  staff_performance: Array<{
    staff_id: string;
    name: string;
    requests_handled: number;
    completion_rate: number;
    avg_first_response_time: number;
    avg_rating: number | null;
  }>;
}

export interface StaffPerformance {
  staff_id: string;
  name: string;
  requests_handled: number;
  completion_rate: number;
  avg_first_response_time: number;
  avg_rating: number | null;
}

// Hotel Settings types (ADMIN-01 through ADMIN-06)
export interface HotelSettings {
  branding: {
    logo_url?: string;
    primary_color?: string;
    widget_color?: string;
  };
  notifications: {
    default_browser_push?: boolean;
    default_telegram?: boolean;
  };
  operating_hours?: {
    [key: string]: {
      open: string; // HH:MM format
      close: string; // HH:MM format
      timezone?: string;
    };
  };
}

export interface UpdateHotelSettingsRequest {
  settings: {
    branding?: {
      logo_url?: string;
      primary_color?: string;
      widget_color?: string;
    };
    notifications?: {
      default_browser_push?: boolean;
      default_telegram?: boolean;
    };
    operating_hours?: Record<string, unknown>;
  };
}

// Staff Notification Preferences types
export interface StaffNotificationPreferences {
  id: string;
  user_id: string;
  browser_push_enabled: boolean;
  telegram_enabled: boolean;
  event_preferences: {
    new_assignment?: boolean;
    status_change?: boolean;
    new_message?: boolean;
    escalation?: boolean;
  };
  created_at: string;
  updated_at: string;
}

export interface UpdateStaffPreferencesRequest {
  browser_push_enabled?: boolean;
  telegram_enabled?: boolean;
  event_preferences?: {
    new_assignment?: boolean;
    status_change?: boolean;
    new_message?: boolean;
    escalation?: boolean;
  };
}

// Telegram Linking types
export interface TelegramVerificationCode {
  code: string;
  bot_username: string;
  expires_in: number; // seconds
}

// Audit Log types (AUDIT-04, AUDIT-05)
export interface AuditLog {
  id: string;
  user_id: string;
  hotel_id: string;
  action: string;
  model: string;
  model_id: string;
  old_values: Record<string, unknown> | null;
  new_values: Record<string, unknown> | null;
  ip_address: string | null;
  user_agent: string | null;
  created_at: string;
  updated_at: string;
  user?: User;
}

export interface AuditLogFilters {
  start_date?: string;
  end_date?: string;
  action?: string;
  model?: string;
  user_id?: string;
  per_page?: number;
}
