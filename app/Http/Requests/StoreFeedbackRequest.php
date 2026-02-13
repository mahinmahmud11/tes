<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFeedbackRequest extends FormRequest
{
    public function authorize(): bool
    {
        $ticket = $this->route('ticket');
        return $ticket && $this->user()->can('giveFeedback', $ticket);
    }

    public function rules(): array
    {
        return [
            'rating' => 'required|integer|min:1|max:5',
            'feedback_comment' => 'nullable|string|max:2000',
        ];
    }

    public function attributes(): array
    {
        return [
            'rating' => __('Rating'),
            'feedback_comment' => __('Komentar'),
        ];
    }
}
