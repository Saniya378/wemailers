<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactInquiryRequest;
use App\Mail\ContactInquiryMail;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    /**
     * Display the Contact Us page.
     */
    public function show(Request $request): View
    {
        $serviceOptions = ContactInquiryRequest::serviceOptions();
        $requestedService = (string) $request->query('service', '');

        $selectedService = in_array($requestedService, $serviceOptions, true)
            ? $requestedService
            : '';

        return view('pages.contact', [
            'serviceOptions' => $serviceOptions,
            'selectedService' => $selectedService,
        ]);
    }

    /**
     * Process a validated contact inquiry submission.
     */
    public function store(ContactInquiryRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $recipient = config('mail.from.address');

        if (empty($recipient) || ! filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            return back()
                ->withInput()
                ->with('contact_error', 'Email delivery is not configured yet. Please configure a valid mail recipient before submitting.');
        }

        try {
            Mail::to($recipient)->send(new ContactInquiryMail($validated));
        } catch (Throwable $exception) {
            Log::error('Contact inquiry mail dispatch failed.', [
                'error' => $exception->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('contact_error', 'We could not send your inquiry right now due to a mail server issue. Please try again later.');
        }

        return redirect()
            ->route('contact')
            ->with('contact_success', 'Thank you for reaching out. Your inquiry has been received and will be reviewed by our team.');
    }
}
