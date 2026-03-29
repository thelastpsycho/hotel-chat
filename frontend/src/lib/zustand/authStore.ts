import { create } from 'zustand';
import type { User, Room } from '@hotel-system/types';

interface AuthState {
  // State
  user: User | null;
  room: Room | null;
  isAuthenticated: boolean;
  isLoading: boolean;
  error: string | null;

  // Actions
  setUser: (user: User | null) => void;
  setRoom: (room: Room | null) => void;
  setLoading: (loading: boolean) => void;
  setError: (error: string | null) => void;
  clearAuth: () => void;
}

export const useAuthStore = create<AuthState>((set) => ({
  // Initial state
  user: null,
  room: null,
  isAuthenticated: false,
  isLoading: true,
  error: null,

  // Actions
  setUser: (user) => set({ user, isAuthenticated: !!user, error: null }),
  setRoom: (room) => set({ room, isAuthenticated: !!room, error: null }),
  setLoading: (isLoading) => set({ isLoading }),
  setError: (error) => set({ error }),
  clearAuth: () => set({
    user: null,
    room: null,
    isAuthenticated: false,
    error: null,
  }),
}));
