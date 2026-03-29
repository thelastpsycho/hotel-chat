'use client';

import { useEffect } from 'react';
import { authApi } from '@/lib/api';
import { useAuthStore } from '@/lib/zustand/authStore';
import type { User, Room } from '@hotel-system/types';

export function AuthProvider({ children }: { children: React.ReactNode }) {
  const { setUser, setRoom, setLoading, clearAuth } = useAuthStore();

  useEffect(() => {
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
  }, [setUser, setRoom, setLoading, clearAuth]);

  return <>{children}</>;
}
