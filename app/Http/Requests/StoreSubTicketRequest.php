<?php

namespace App\Http\Requests;

use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;

class StoreSubTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        $parent = $this->route('parent');
        return $parent instanceof Ticket && $this->user()->can('createSubTicket', $parent);
    }

    public function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'nullable|exists:sub_categories,id',
            'priority' => 'required|in:low,medium,high,urgent',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'attachments.*' => 'nullable|file|max:10240',
        ];
    }
}
