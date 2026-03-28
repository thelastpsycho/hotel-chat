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
