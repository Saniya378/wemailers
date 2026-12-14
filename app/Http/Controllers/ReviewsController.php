<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ClientReview;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewsController extends Controller
{
    /**
     * Display the public Client Reviews page.
     */
    public function index(): View
    {
        return view('pages.reviews', [
            'reviews' => ClientReview::query()->published()->ordered()->get(),
        ]);
    }

    /**
     * Verify client email against the Clients database and store a pending review.
     */
    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('website_url')) {
            return redirect()
                ->route('reviews')
                ->with('review_success', 'Thank you! Your review has been submitted for verification.');
        }

        $validated = $request->validate([
            'email' => ['required', 'email', 'max:180'],
            'client_name' => ['required', 'string', 'min:2', 'max:120'],
            'role_or_company' => ['nullable', 'string', 'max:150'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'quote' => ['required', 'string', 'min:15', 'max:1000'],
        ]);

        $normalizedEmail = strtolower(trim($validated['email']));

        $client = Client::query()
            ->whereRaw('LOWER(email) = ?', [$normalizedEmail])
            ->where('status', '!=', 'archived')
            ->first();

        if (! $client) {
            return back()
                ->withInput()
                ->withErrors([
                    'email' => 'No active WeMailers client account matches this email. Only clients who have worked with WeMailers can submit a review, or use the private review link from your account manager.',
                ]);
        }

        if ($client->reviews()->exists()) {
            return back()
                ->withInput()
                ->withErrors([
                    'email' => 'A review for this client account has already been submitted. Thank you for your feedback!',
                ]);
        }

        ClientReview::query()->create([
            'client_id' => $client->id,
            'client_name' => $validated['client_name'],
            'client_email' => $client->email,
            'role_or_company' => $validated['role_or_company'] ?: $client->company_name,
            'quote' => $validated['quote'],
            'rating' => (int) $validated['rating'],
            'sort_order' => ((int) (ClientReview::query()->max('sort_order') ?? 0)) + 1,
            'is_published' => false,
            'submission_source' => 'public_email',
        ]);

        return redirect()
            ->route('reviews')
            ->with('review_success', 'Thank you! Your client account has been verified and your review is pending admin approval before publishing.');
    }

    /**
     * Display the private client review invite page.
     */
    public function invite(string $token): View
    {
        $client = Client::query()
            ->where('review_token', $token)
            ->where('status', '!=', 'archived')
            ->firstOrFail();

        return view('pages.review-invite', [
            'client' => $client,
            'alreadySubmitted' => $client->reviews()->exists(),
        ]);
    }

    /**
     * Store a review submitted via a client's private invite link.
     */
    public function storeInvite(Request $request, string $token): RedirectResponse
    {
        $client = Client::query()
            ->where('review_token', $token)
            ->where('status', '!=', 'archived')
            ->firstOrFail();

        if ($client->reviews()->exists()) {
            return redirect()
                ->route('reviews.invite', ['token' => $token])
                ->with('review_success', 'Your review has already been submitted. Thank you!');
        }

        $validated = $request->validate([
            'client_name' => ['required', 'string', 'min:2', 'max:120'],
            'role_or_company' => ['nullable', 'string', 'max:150'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'quote' => ['required', 'string', 'min:15', 'max:1000'],
        ]);

        ClientReview::query()->create([
            'client_id' => $client->id,
            'client_name' => $validated['client_name'],
            'client_email' => $client->email,
            'role_or_company' => $validated['role_or_company'] ?: $client->company_name,
            'quote' => $validated['quote'],
            'rating' => (int) $validated['rating'],
            'sort_order' => ((int) (ClientReview::query()->max('sort_order') ?? 0)) + 1,
            'is_published' => false,
            'submission_source' => 'invite_link',
        ]);

        return redirect()
            ->route('reviews.invite', ['token' => $token])
            ->with('review_success', 'Thank you! Your review has been received and will appear on our website once published.');
    }
}
