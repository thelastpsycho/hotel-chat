'use client';

import { useEffect, useRef } from 'react';
import { authApi } from '@/lib/api';
import { useAuthStore } from '@/lib/zustand/authStore';
import type { User, Room } from '@hotel-system/types';

export function AuthProvider({ children }: { children: React.ReactNode }) {
  const { setUser, setRoom, setLoading, clearAuth } = useAuthStore();
  const hasChecked = useRef(false);

  useEffect(() => {
    // Only check once on mount to avoid loops
    if (hasChecked.current) return;
    hasChecked.current = true;

    // Check authentication status on mount
    const checkAuth = async () => {
      try {
        const data = await authApi.me();

        if (data.type === 'staff') {
          setUser(data.user as User);
        } else if (data.type === 'guest') {
          setRoom(data.room as Room);
        }
      } catch (error) {
        // Not authenticated
        clearAuth();
      } finally {
        setLoading(false);
      }
    };

    checkAuth();
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, []);

  return <>{children}</>;
}
