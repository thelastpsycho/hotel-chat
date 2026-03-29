<?php

namespace App\Services\AI;

use App\Models\Conversation;
use App\Models\Department;
use App\Models\Message;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIService
{
    private string $apiKey;
    private string $apiUrl;
    private string $model;

    public function __construct()
    {
        $this->apiKey = config('services.openai.api_key') ?? env('OPENAI_API_KEY');
        $this->apiUrl = 'https://api.openai.com/v1/chat/completions';
        $this->model = config('services.openai.model') ?? 'gpt-4o-mini';
    }

    /**
     * Generate AI response for guest message
     */
    public function generateResponse(Conversation $conversation, Message $userMessage): array
    {
        if (empty($this->apiKey)) {
            Log::warning('OpenAI API key not configured');
            return $this->fallbackResponse();
        }

        try {
            $conversationHistory = $this->buildConversationHistory($conversation);
            $systemPrompt = $this->buildSystemPrompt($conversation);

            $response = Http::timeout(30)->withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->apiUrl, [
                'model' => $this->model,
                'messages' => array_merge([
                    ['role' => 'system', 'content' => $systemPrompt],
                ], $conversationHistory, [
                    ['role' => 'user', 'content' => $userMessage->content],
                ]),
                'temperature' => 0.7,
                'max_tokens' => 500,
            ]);

            if (!$response->successful()) {
                Log::error('OpenAI API error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return $this->fallbackResponse();
            }

            $data = $response->json();
            $aiContent = $data['choices'][0]['message']['content'] ?? null;

            if (!$aiContent) {
                return $this->fallbackResponse();
            }

            // Check if AI flagged this for escalation
            $escalated = $this->shouldEscalate($aiContent);

            return [
                'should_respond' => true,
                'response' => $escalated ? $this->getEscalationMessage() : $aiContent,
                'confidence' => $escalated ? 0.3 : 0.9,
                'escalated' => $escalated,
            ];

        } catch (\Exception $e) {
            Log::error('AI service error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return $this->fallbackResponse();
        }
    }

    /**
     * Build conversation history from messages
     */
    private function buildConversationHistory(Conversation $conversation): array
    {
        $messages = $conversation->messages()
            ->orderBy('created_at', 'asc')
            ->take(20)
            ->get();

        $history = [];
        foreach ($messages as $message) {
            if ($message->is_ai_generated) {
                $history[] = ['role' => 'assistant', 'content' => $message->content];
            } elseif ($message->isFromGuest()) {
                $history[] = ['role' => 'user', 'content' => $message->content];
            }
        }

        return $history;
    }

    /**
     * Build system prompt with hotel context
     */
    private function buildSystemPrompt(Conversation $conversation): string
    {
        $hotelName = $conversation->hotel->name ?? 'our hotel';

        return "You are a friendly and helpful hotel assistant for {$hotelName}. Your role is to:

1. Answer common guest questions about hotel amenities, hours, WiFi, checkout, etc.
2. Provide accurate and concise responses
3. Be warm and welcoming in tone
4. If a guest asks for something outside your knowledge (like specific reservations, billing disputes, complex issues), politely explain that you'll connect them with a staff member
5. Keep responses brief (under 150 words) and conversational

Common questions you can answer:
- Hotel hours: Front desk is open 24/7
- WiFi: Network is 'HotelGuest', password is 'welcome2024'
- Checkout time: 11:00 AM
- Breakfast: 6:30 AM - 10:00 AM in the dining room
- Pool: 6:00 AM - 10:00 PM
- Gym: 24/7 access with room key
- Parking: Free self-parking available
- Room service: 6:00 AM - 11:00 PM

If you don't know the answer or the request is complex, say: 'I'd be happy to help you with that. Let me connect you with a staff member who can better assist you.'

Remember: Be helpful, concise, and friendly!";
    }

    /**
     * Check if response should be escalated to human staff
     */
    private function shouldEscalate(string $response): bool
    {
        $escalationKeywords = [
            'connect you with a staff member',
            'staff member who can better assist',
            'unable to help',
            'beyond my capabilities',
        ];

        foreach ($escalationKeywords as $keyword) {
            if (str_contains(strtolower($response), strtolower($keyword))) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get escalation message
     */
    private function getEscalationMessage(): string
    {
        return "I've connected you with our staff. Someone will be with you shortly to help you with your request.";
    }

    /**
     * Fallback response when AI fails
     */
    private function fallbackResponse(): array
    {
        return [
            'should_respond' => true,
            'response' => "Thank you for your message. A staff member will be with you shortly to assist you.",
            'confidence' => 0.0,
            'escalated' => true,
        ];
    }

    /**
     * Classify a guest message into a department with urgency detection
     */
    public function classifyRequest(string $messageContent, int $hotelId): array
    {
        if (empty($this->apiKey)) {
            Log::warning('OpenAI API key not configured for classification');
            return $this->fallbackClassification($messageContent);
        }

        // First check for urgent keywords
        $isUrgent = $this->detectUrgency($messageContent);

        try {
            $departments = Department::all();
            $departmentList = $departments->map(fn($d) => "{$d->id}: {$d->name}")->join(', ');

            $systemPrompt = "You are a hotel service request classifier. Your job is to categorize guest requests into the correct department.

Available departments (return ONLY the department ID):
{$departmentList}

Classification rules:
- Housekeeping: towels, cleaning, soap, sheets, toiletries, room cleaning, trash
- Engineering/Maintenance: broken things, leaks, electrical issues, AC, heating, plumbing, repairs
- Food & Beverage: room service, dining, breakfast, lunch, dinner, drinks, menu
- Front Desk/Concierge: check-in, check-out, reservations, questions, information, directions
- General: anything else or unclear requests

Respond with JSON format: {\"department_id\": \"uuid\", \"confidence\": 0.0-1.0, \"reasoning\": \"brief explanation\"}";

            $response = Http::timeout(15)->withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->apiUrl, [
                'model' => $this->model,
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $messageContent],
                ],
                'temperature' => 0.3,
                'max_tokens' => 200,
                'response_format' => ['type' => 'json_object'],
            ]);

            if (!$response->successful()) {
                Log::error('OpenAI classification error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return $this->fallbackClassification($messageContent, $isUrgent);
            }

            $data = $response->json();
            $content = $data['choices'][0]['message']['content'] ?? null;

            if (!$content) {
                return $this->fallbackClassification($messageContent, $isUrgent);
            }

            $result = json_decode($content, true);

            if (!$result || !isset($result['department_id'])) {
                return $this->fallbackClassification($messageContent, $isUrgent);
            }

            // Verify the department exists
            $department = Department::find($result['department_id']);
            if (!$department) {
                Log::warning("AI classified to invalid department: {$result['department_id']}");
                return $this->fallbackClassification($messageContent, $isUrgent);
            }

            return [
                'department_id' => $result['department_id'],
                'department_name' => $department->name,
                'confidence' => (float) ($result['confidence'] ?? 0.8),
                'reasoning' => $result['reasoning'] ?? '',
                'is_urgent' => $isUrgent,
            ];

        } catch (\Exception $e) {
            Log::error('AI classification error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return $this->fallbackClassification($messageContent, $isUrgent);
        }
    }

    /**
     * Detect urgency from message content using keyword matching
     */
    public function detectUrgency(string $messageContent): bool
    {
        $urgentKeywords = [
            'urgent', 'emergency', 'asap', 'immediately', 'immediate',
            'hurry', 'quickly', 'hurry up', 'right now', 'as soon as possible',
            'broken', 'leak', 'leaking', 'fire', 'smoke', 'hurt', 'sick',
            'injured', 'injury', 'pain', 'bleeding', 'dangerous', 'unsafe',
            'emergency', 'help', 'priority', 'critical',
        ];

        $lowerContent = strtolower($messageContent);

        foreach ($urgentKeywords as $keyword) {
            if (str_contains($lowerContent, $keyword)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if message appears to be a service request vs general question
     */
    public function isServiceRequest(string $messageContent): bool
    {
        $requestIndicators = [
            'need', 'want', 'request', 'can i get', 'could i get',
            'please', 'would like', 'looking for', 'bring me',
            'send someone', 'can you send', 'is there',
        ];

        $questionIndicators = [
            'what time', 'where is', 'how do i', 'what is the',
            'check out', 'check in', 'wifi password', 'hours',
        ];

        $lowerContent = strtolower($messageContent);

        // Check for explicit request indicators
        foreach ($requestIndicators as $indicator) {
            if (str_contains($lowerContent, $indicator)) {
                return true;
            }
        }

        // If it's clearly a question, it's probably not a request
        foreach ($questionIndicators as $indicator) {
            if (str_contains($lowerContent, $indicator)) {
                return false;
            }
        }

        // Default: treat ambiguous messages as potential requests
        return true;
    }

    /**
     * Get follow-up question for a request type
     */
    public function getFollowUpQuestion(string $departmentName): ?string
    {
        return match ($departmentName) {
            'Housekeeping' => "What time would you like us to come, and how many items do you need?",
            'Engineering/Maintenance' => "What seems to be the problem, and is it an emergency?",
            'Food & Beverage' => "What would you like to order, and what time should we bring it?",
            'Front Desk/Concierge' => "How can we help you? Are you in your room now?",
            default => null,
        };
    }

    /**
     * Fallback classification using keyword matching
     */
    private function fallbackClassification(string $messageContent, bool $isUrgent = false): array
    {
        $lowerContent = strtolower($messageContent);

        // Get General department as fallback
        $generalDept = Department::where('slug', 'general')->first();

        // Simple keyword-based classification
        $departmentMap = [
            'housekeeping' => ['towel', 'towels', 'clean', 'soap', 'sheet', 'sheets', 'toilet', 'trash', 'vacuum', 'amenity'],
            'engineering-maintenance' => ['broken', 'leak', 'ac', 'heating', 'plumbing', 'electric', 'repair', 'maintenance', 'lock', 'tv'],
            'food-beverage' => ['food', 'drink', 'water', 'breakfast', 'lunch', 'dinner', 'order', 'menu', 'room service', 'meal'],
            'front-desk-concierge' => ['check', 'reservation', 'direction', 'where', 'information', 'concierge', 'front desk'],
        ];

        foreach ($departmentMap as $slug => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($lowerContent, $keyword)) {
                    $dept = Department::where('slug', $slug)->first();
                    if ($dept) {
                        return [
                            'department_id' => $dept->id,
                            'department_name' => $dept->name,
                            'confidence' => 0.6,
                            'reasoning' => "Matched keyword: {$keyword}",
                            'is_urgent' => $isUrgent,
                        ];
                    }
                }
            }
        }

        // Default to General department
        return [
            'department_id' => $generalDept?->id,
            'department_name' => $generalDept?->name ?? 'General',
            'confidence' => 0.3,
            'reasoning' => 'Could not classify - using keyword matching',
            'is_urgent' => $isUrgent,
        ];
    }
}
