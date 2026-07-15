<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $services = Service::query()
            ->search($request->get('q'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $openModal = null;
        if ($request->get('open') === 'create') {
            $openModal = 'modal-service-create';
        } elseif (str_starts_with((string) $request->get('open'), 'edit-')) {
            $id = str_replace('edit-', '', $request->get('open'));
            $openModal = 'modal-service-edit-'.$id;
        }

        return view('admin.services.index', compact('services', 'openModal'));
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.services.index', ['open' => 'create']);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        if ($path = $this->safeStore($request->file('cover_image'), 'services/covers')) {
            $data['cover_image'] = $path;
        }

        Service::create($data);

        return redirect()->route('admin.services.index')->with('status', 'Servicio creado correctamente.');
    }

    public function edit(Service $service): RedirectResponse
    {
        return redirect()->route('admin.services.index', ['open' => 'edit-'.$service->id]);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $this->validated($request);

        if ($path = $this->safeStore($request->file('cover_image'), 'services/covers')) {
            if ($service->cover_image) {
                Storage::disk('public')->delete($service->cover_image);
            }
            $data['cover_image'] = $path;
        }

        $service->update($data);

        return redirect()->route('admin.services.index')->with('status', 'Servicio actualizado.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        if ($service->cover_image) {
            Storage::disk('public')->delete($service->cover_image);
        }

        $service->delete();

        return redirect()->route('admin.services.index')->with('status', 'Servicio eliminado.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'is_negotiable' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'cover_image' => ['nullable', 'image', 'max:4096'],
        ]);

        $data['is_negotiable'] = $request->boolean('is_negotiable');
        $data['is_active'] = $request->boolean('is_active');

        if ($data['is_negotiable']) {
            $data['price'] = null;
        }

        return collect($data)->except(['cover_image'])->all();
    }

    private function safeStore(?UploadedFile $file, string $directory): ?string
    {
        if (! $file instanceof UploadedFile || ! $file->isValid()) {
            return null;
        }

        $realPath = $file->getRealPath();
        if (! is_string($realPath) || $realPath === '' || ! is_file($realPath)) {
            return null;
        }

        Storage::disk('public')->makeDirectory($directory);

        try {
            return Storage::disk('public')->putFile($directory, $file) ?: null;
        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }
}
