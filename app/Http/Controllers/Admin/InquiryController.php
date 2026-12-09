<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateInquiryRequest;
use App\Http\Requests\ContactInquiryRequest;
use App\Models\ContactInquiry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $service = (string) $request->query('service', '');
        $search = trim((string) $request->query('search', ''));

        $inquiries = ContactInquiry::query()
            ->when($status !== '' && array_key_exists($status, ContactInquiry::statusOptions()), function ($query) use ($status): void {
                $query->where('status', $status);
            })
            ->when($service !== '', function ($query) use ($service): void {
                $query->where('service_interest', $service);
            })
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('company', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.inquiries.index', [
            'inquiries' => $inquiries,
            'statusOptions' => ContactInquiry::statusOptions(),
            'serviceOptions' => ContactInquiryRequest::serviceOptions(),
            'filters' => [
                'status' => $status,
                'service' => $service,
                'search' => $search,
            ],
        ]);
    }

    public function show(ContactInquiry $inquiry): View
    {
        return view('admin.inquiries.show', [
            'inquiry' => $inquiry,
            'statusOptions' => ContactInquiry::statusOptions(),
        ]);
    }

    public function update(UpdateInquiryRequest $request, ContactInquiry $inquiry): RedirectResponse
    {
        $inquiry->update($request->validated());

        return redirect()
            ->route('admin.inquiries.show', $inquiry)
            ->with('admin_success', 'Inquiry status and notes updated.');
    }

    public function destroy(ContactInquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();

        return redirect()
            ->route('admin.inquiries.index')
            ->with('admin_success', 'Inquiry deleted.');
    }
}
