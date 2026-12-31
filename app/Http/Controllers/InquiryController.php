<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Mail\InquiryReceived;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class InquiryController extends Controller
{
    public function store(StoreInquiryRequest $request): RedirectResponse
    {
        // Spam gets the same reply as a real message, so bots learn nothing.
        if (! $request->looksLikeSpam()) {
            $inquiry = Inquiry::create($request->validated());

            try {
                Mail::to(config('agent.inquiry_email'))->send(new InquiryReceived($inquiry));
                $inquiry->forceFill(['emailed_at' => now()])->save();
            } catch (Throwable $e) {
                report($e); // The message is already saved, so the visitor sees no error.
            }
        }

        return redirect()->to(strtok(url()->previous(), '#').'#contact-form')->with('sent', true);
    }
}
