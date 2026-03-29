import axios from 'axios';

const API_BASE_URL = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000';

interface LoginCredentials {
  email: string;
  password: string;
}

interface LoginResponse {
  user: {
    id: string;
    name: string;
    email: string;
    role: string;
    hotel_id: string;
    department_access: string[];
  };
}

export const authApi = {
  login: async (credentials: LoginCredentials): Promise<LoginResponse> => {
    const response = await axios.post<LoginResponse>(
      `${API_BASE_URL}/api/v1/auth/login`,
      credentials,
      {
        withCredentials: true, // Important for cookies
      }
    );
    return response.data;
  },

  logout: async (): Promise<void> => {
    await axios.post(
      `${API_BASE_URL}/api/v1/auth/logout`,
      {},
      {
        withCredentials: true,
      }
    );
  },

  getMe: async (): Promise<any> => {
    const response = await axios.get(`${API_BASE_URL}/api/v1/auth/me`, {
      withCredentials: true,
    });
    return response.data;
  },
};
