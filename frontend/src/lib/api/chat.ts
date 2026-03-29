import api from '../api';
import type {
  ChatData,
  SendMessageRequest,
  SendMessageResponse,
} from '@hotel-system/types';

export const chatApi = {
  /**
   * GET /api/v1/chat/room/{qrCode}
   * Get or create conversation by room QR code
   */
  getByQR: async (qrCode: string): Promise<ChatData> => {
    const response = await api.get<ChatData>(`/chat/room/${qrCode}`);
    return response.data;
  },

  /**
   * POST /api/v1/chat/messages
   * Send a message
   */
  sendMessage: async (data: SendMessageRequest): Promise<SendMessageResponse> => {
    const response = await api.post<{ data: SendMessageResponse }>(
      '/chat/messages',
      data
    );
    return response.data.data;
  },

  /**
   * GET /api/v1/chat/conversations/{id}/messages
   * Get conversation messages
   */
  getMessages: async (conversationId: string) => {
    const response = await api.get(`/chat/conversations/${conversationId}/messages`);
    return response.data.data;
  },
};
