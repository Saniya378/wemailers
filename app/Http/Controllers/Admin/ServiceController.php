<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreServiceRequest;
use App\Models\ServiceItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = ServiceItem::query()->ordered()->get();

        return view('admin.services.index', [
            'services' => $services,
        ]);
    }

    public function create(): View
    {
        return view('admin.services.form', [
            'service' => new ServiceItem([
                'is_active' => true,
                'sort_order' => 0,
                'includes' => [],
                'benefits' => [],
                'gallery_images' => [],
            ]),
            'isEdit' => false,
        ]);
    }

    public function store(StoreServiceRequest $request): RedirectResponse
    {
        ServiceItem::query()->create($this->prepareData($request));

        return redirect()
            ->route('admin.services.index')
            ->with('admin_success', 'Service created.');
    }

    public function edit(ServiceItem $service): View
    {
        return view('admin.services.form', [
            'service' => $service,
            'isEdit' => true,
        ]);
    }

    public function update(StoreServiceRequest $request, ServiceItem $service): RedirectResponse
    {
        $service->update($this->prepareData($request, $service));

        return redirect()
            ->route('admin.services.index')
            ->with('admin_success', 'Service updated.');
    }

    public function destroy(ServiceItem $service): RedirectResponse
    {
        if ($service->image_path && ! str_starts_with($service->image_path, 'images/')) {
            Storage::disk('public')->delete($service->image_path);
        }

        foreach ($service->gallery_images ?? [] as $galleryPath) {
            if (is_string($galleryPath) && ! str_starts_with($galleryPath, 'images/')) {
                Storage::disk('public')->delete($galleryPath);
            }
        }

        $service->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('admin_success', 'Service deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareData(StoreServiceRequest $request, ?ServiceItem $existing = null): array
    {
        $validated = $request->validated();
        $imagePath = $validated['image_path'] ?? $existing?->image_path;

        if ($request->hasFile('image')) {
            if ($existing?->image_path && ! str_starts_with($existing->image_path, 'images/')) {
                Storage::disk('public')->delete($existing->image_path);
            }
            $imagePath = $request->file('image')->store('services', 'public');
        }

        $gallery = is_array($existing?->gallery_images) ? $existing->gallery_images : [];
        $toRemove = $request->input('remove_gallery_images', []);

        if (is_array($toRemove) && $toRemove !== []) {
            $gallery = array_values(array_filter($gallery, function (string $path) use ($toRemove): bool {
                if (in_array($path, $toRemove, true)) {
                    if (! str_starts_with($path, 'images/')) {
                        Storage::disk('public')->delete($path);
                    }

                    return false;
                }

                return true;
            }));
        }

        foreach ($request->file('gallery_images', []) as $file) {
            if ($file && $file->isValid()) {
                $gallery[] = $file->store('services', 'public');
            }
        }

        return [
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'tag' => $validated['tag'],
            'short_description' => $validated['short_description'],
            'description' => $validated['description'],
            'image_path' => $imagePath ?: null,
            'image_alt' => ! empty($validated['image_alt']) ? $validated['image_alt'] : $validated['title'],
            'gallery_images' => array_values(array_unique($gallery)),
            'includes' => $this->splitLines($validated['includes_text']),
            'benefits' => $this->splitLines($validated['benefits_text']),
            'sort_order' => (int) $validated['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ];
    }

    /**
     * @return list<string>
     */
    private function splitLines(string $text): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $text) ?: []),
            fn (string $line): bool => $line !== ''
        ));
    }
}
