'use client';

import { useState } from 'react';
import { CreateRatingRequest } from '@hotel-system/types';

interface RatingPromptProps {
  serviceRequestId: string;
  roomNumber: string;
  onSubmit: (rating: CreateRatingRequest) => Promise<void>;
  onCancel: () => void;
}

// Context D-13: Rating emojis
const starEmojis = ['😞', '😟', '😐', '😀', '😃'];

export default function RatingPrompt({
  serviceRequestId,
  roomNumber,
  onSubmit,
  onCancel,
}: RatingPromptProps) {
  const [rating, setRating] = useState<number>(0);
  const [hoverRating, setHoverRating] = useState<number>(0);
  const [comment, setComment] = useState('');
  const [submitting, setSubmitting] = useState(false);

  const handleSubmit = async () => {
    if (rating === 0) return;

    setSubmitting(true);
    try {
      await onSubmit({ rating, comment: comment || undefined });
    } finally {
      setSubmitting(false);
    }
  };

  const canSubmit = rating > 0 && !submitting;

  return (
    <div className="bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 p-6 max-w-md mx-auto">
      {/* Header */}
      <div className="text-center mb-6">
        <h3 className="text-lg font-semibold text-gray-900 dark:text-white mb-2">
          How was your service?
        </h3>
        <p className="text-sm text-gray-600 dark:text-gray-400">
          Your feedback helps us improve. <span className="text-gray-400">(Room {roomNumber})</span>
        </p>
      </div>

      {/* Star Rating with Emojis */}
      <div className="mb-6">
        <div className="flex justify-center gap-2 mb-4">
          {[1, 2, 3, 4, 5].map((star) => {
            const isActive = (hoverRating || rating) >= star;
            return (
              <button
                key={star}
                type="button"
                onClick={() => setRating(star)}
                onMouseEnter={() => setHoverRating(star)}
                onMouseLeave={() => setHoverRating(0)}
                disabled={submitting}
                className={`
                  text-3xl transition-all duration-200 transform hover:scale-110
                  ${isActive ? 'scale-110' : 'scale-100 opacity-50 hover:opacity-100'}
                  ${submitting ? 'cursor-not-allowed' : 'cursor-pointer'}
                `}
              >
                {isActive ? '⭐' : '☆'}
              </button>
            );
          })}
        </div>

        {/* Emoji Feedback */}
        {rating > 0 && (
          <div className="text-center">
            <span className="text-4xl animate-bounce-in">
              {starEmojis[rating - 1]}
            </span>
            <p className="text-sm text-gray-600 dark:text-gray-400 mt-2">
              {rating === 1 && 'We\'re very sorry 😔'}
              {rating === 2 && 'We\'ll do better'}
              {rating === 3 && 'Thanks for your feedback'}
              {rating === 4 && 'Glad you liked it!'}
              {rating === 5 && 'Wonderful! Thank you! 🎉'}
            </p>
          </div>
        )}
      </div>

      {/* Comment Input */}
      <div className="mb-6">
        <label htmlFor="comment" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
          Additional comments (optional)
        </label>
        <textarea
          id="comment"
          value={comment}
          onChange={(e) => setComment(e.target.value)}
          placeholder="Tell us more about your experience..."
          rows={3}
          maxLength={1000}
          disabled={submitting}
          className="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg
            bg-white dark:bg-gray-700 text-gray-900 dark:text-white
            placeholder-gray-400 dark:placeholder-gray-500
            focus:ring-2 focus:ring-blue-500 focus:border-transparent
            disabled:opacity-50 disabled:cursor-not-allowed
            resize-none"
        />
        <p className="text-xs text-gray-500 dark:text-gray-400 mt-1 text-right">
          {comment.length}/1000
        </p>
      </div>

      {/* Action Buttons */}
      <div className="flex gap-3">
        <button
          type="button"
          onClick={onCancel}
          disabled={submitting}
          className="flex-1 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg
            text-gray-700 dark:text-gray-300 font-medium
            hover:bg-gray-50 dark:hover:bg-gray-700
            disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
        >
          Maybe Later
        </button>
        <button
          type="button"
          onClick={handleSubmit}
          disabled={!canSubmit}
          className="flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg
            disabled:opacity-50 disabled:cursor-not-allowed transition-colors
            flex items-center justify-center gap-2"
        >
          {submitting ? (
            <>
              <svg className="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4" />
                <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
              </svg>
              Submitting...
            </>
          ) : (
            'Submit Rating'
          )}
        </button>
      </div>

      {/* Info Text */}
      <p className="text-xs text-gray-500 dark:text-gray-400 text-center mt-4">
        First rating is final • Your feedback is anonymous to staff
      </p>
    </div>
  );
}
