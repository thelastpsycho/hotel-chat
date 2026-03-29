import axios, { AxiosError, AxiosResponse } from 'axios';
import type {
  ApiResponse,
  ApiError,
  LoginRequest,
  LoginResponse,
  GuestSessionRequest,
  GuestSessionResponse,
  User,
  Room,
  Hotel,
} from '@hotel-system/types';

const API_URL = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000';

// Create axios instance with defaults (API-01: versioned endpoints)
const api = axios.create({
  baseURL: `${API_URL}/api/v1`,
  timeout: 10000,
  withCredentials: true, // Send httpOnly cookies
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
});

// Request interceptor - add auth token if available (in memory only)
api.interceptors.request.use((config) => {
  // JWT is in httpOnly cookie, no need to manually add header
  return config;
});

// Response interceptor - handle errors
api.interceptors.response.use(
  (response: AxiosResponse) => response,
  (error: AxiosError<ApiError>) => {
    // Handle common errors
    if (error.response?.status === 401) {
      // Unauthorized - clear auth state
      window.location.href = '/login';
    } else if (error.response?.status === 429) {
      // Rate limited
      console.error('Rate limited. Please try again later.');
    }

    return Promise.reject(error);
  }
);

// Auth API (from Plan 01-02)
export const authApi = {
  /**
   * POST /api/v1/auth/login
   * Staff login with email/password
   */
  login: async (credentials: LoginRequest): Promise<LoginResponse> => {
    const response = await api.post<ApiResponse<LoginResponse>>(
      '/auth/login',
      credentials
    );
    return response.data.data;
  },

  /**
   * POST /api/v1/auth/guest-session
   * Create guest session from room QR code
   */
  createGuestSession: async (
    data: GuestSessionRequest
  ): Promise<GuestSessionResponse> => {
    const response = await api.post<ApiResponse<GuestSessionResponse>>(
      '/auth/guest-session',
      data
    );
    return response.data.data;
  },

  /**
   * GET /api/v1/auth/me
   * Get current authenticated user/guest
   */
  me: async () => {
    const response = await api.get('/auth/me');
    return response.data.data;
  },

  /**
   * POST /api/v1/auth/logout
   * Logout and clear JWT cookie
   */
  logout: async () => {
    const response = await api.post('/auth/logout');
    return response.data;
  },
};

// Hotels API (from Plan 01-03)
export const hotelsApi = {
  /**
   * GET /api/v1/hotels
   * List all hotels
   */
  list: async (): Promise<Hotel[]> => {
    const response = await api.get<ApiResponse<Hotel[]>>('/hotels');
    return response.data.data;
  },

  /**
   * GET /api/v1/hotels/{id}
   * Get hotel details
   */
  get: async (id: string): Promise<Hotel> => {
    const response = await api.get<ApiResponse<Hotel>>(`/hotels/${id}`);
    return response.data.data;
  },

  /**
   * POST /api/v1/hotels
   * Create new hotel
   */
  create: async (data: any): Promise<Hotel> => {
    const response = await api.post<ApiResponse<Hotel>>('/hotels', data);
    return response.data.data;
  },
};

// Rooms API (from Plan 01-03)
export const roomsApi = {
  /**
   * GET /api/v1/hotels/{hotelId}/rooms
   * List rooms for a hotel
   */
  list: async (hotelId: string): Promise<Room[]> => {
    const response = await api.get<ApiResponse<Room[]>>(
      `/hotels/${hotelId}/rooms`
    );
    return response.data.data;
  },

  /**
   * POST /api/v1/hotels/{hotelId}/rooms
   * Create room (with QR code generation)
   */
  create: async (hotelId: string, data: any): Promise<Room> => {
    const response = await api.post<ApiResponse<Room>>(
      `/hotels/${hotelId}/rooms`,
      data
    );
    return response.data.data;
  },

  /**
   * GET /api/v1/rooms/{id}/qr-code
   * Download QR code image
   */
  downloadQrCode: async (roomId: string): Promise<Blob> => {
    const response = await api.get(`/rooms/${roomId}/qr-code`, {
      responseType: 'blob',
    });
    return response.data;
  },
};

export default api;
