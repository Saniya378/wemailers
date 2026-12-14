<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreClientReviewRequest;
use App\Models\AuditLog;
use App\Models\ClientReview;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ClientReviewController extends Controller
{
    public function index(): View
    {
        $reviews = ClientReview::query()->ordered()->paginate(15);

        return view('admin.reviews.index', [
            'reviews' => $reviews,
        ]);
    }

    public function create(): View
    {
        $nextOrder = ((int) (ClientReview::query()->max('sort_order') ?? 0)) + 1;

        return view('admin.reviews.form', [
            'review' => new ClientReview(['rating' => 5, 'sort_order' => $nextOrder, 'is_published' => true]),
            'isEdit' => false,
        ]);
    }

    public function store(StoreClientReviewRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $review = ClientReview::query()->create([
            'client_name' => $validated['client_name'],
            'role_or_company' => $validated['role_or_company'] ?? null,
            'quote' => $validated['quote'],
            'rating' => (int) $validated['rating'],
            'sort_order' => (int) $validated['sort_order'],
            'is_published' => $request->boolean('is_published'),
        ]);

        AuditLog::record('review.created', $review, ['client_name' => $review->client_name]);

        return redirect()
            ->route('admin.reviews.index')
            ->with('admin_success', 'Client review added.');
    }

    public function edit(ClientReview $review): View
    {
        return view('admin.reviews.form', [
            'review' => $review,
            'isEdit' => true,
        ]);
    }

    public function update(StoreClientReviewRequest $request, ClientReview $review): RedirectResponse
    {
        $validated = $request->validated();
        $review->update([
            'client_name' => $validated['client_name'],
            'role_or_company' => $validated['role_or_company'] ?? null,
            'quote' => $validated['quote'],
            'rating' => (int) $validated['rating'],
            'sort_order' => (int) $validated['sort_order'],
            'is_published' => $request->boolean('is_published'),
        ]);

        AuditLog::record('review.updated', $review, ['client_name' => $review->client_name]);

        return redirect()
            ->route('admin.reviews.index')
            ->with('admin_success', 'Client review updated.');
    }

    public function toggle(ClientReview $review): RedirectResponse
    {
        $review->update(['is_published' => ! $review->is_published]);

        AuditLog::record(
            $review->is_published ? 'review.published' : 'review.unpublished',
            $review,
            ['client_name' => $review->client_name],
        );

        return redirect()
            ->route('admin.reviews.index')
            ->with('admin_success', $review->is_published ? 'Review published to public website.' : 'Review moved to pending/draft.');
    }

    public function destroy(ClientReview $review): RedirectResponse
    {
        AuditLog::record('review.deleted', $review, ['client_name' => $review->client_name]);
        $review->delete();

        return redirect()
            ->route('admin.reviews.index')
            ->with('admin_success', 'Client review deleted.');
    }
}
