<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Crypt;
use Throwable;

class StoreInquiryRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        // Send people back to the form, not to the top of the page.
        $this->redirect = strtok(url()->previous(), '#').'#contact-form';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email:rfc', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\-.\s]{7,30}$/'],
            'preferred_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:today'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'property_id' => ['nullable', 'integer', 'exists:properties,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Enter your name.',
            'email.required' => 'Enter your email so JP can reply.',
            'email.email' => 'Check the email address. It should look like name@example.com.',
            'phone.regex' => 'Use digits only, for example 647-555-0123.',
            'preferred_date.after_or_equal' => 'Pick today or a later date.',
            'message.required' => 'Write a short message.',
            'message.min' => 'Add a little more detail, at least 10 characters.',
        ];
    }

    /** Bots fill the hidden field, or post the form within two seconds of loading it. */
    public function looksLikeSpam(): bool
    {
        if ($this->filled('website')) {
            return true;
        }

        try {
            return now()->timestamp - (int) Crypt::decryptString((string) $this->input('started')) < 2;
        } catch (Throwable) {
            return true;
        }
    }
}
