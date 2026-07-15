<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceCatalogController extends Controller
{
    public function index(Request $request): View
    {
        $services = Service::query()
            ->active()
            ->search($request->get('q'))
            ->when($request->get('price_type') === 'fixed', fn ($q) => $q->where('is_negotiable', false)->whereNotNull('price'))
            ->when($request->get('price_type') === 'negotiable', fn ($q) => $q->where('is_negotiable', true))
            ->when($request->get('sort') === 'price_asc', fn ($q) => $q->orderBy('price'))
            ->when($request->get('sort') === 'price_desc', fn ($q) => $q->orderByDesc('price'))
            ->when($request->get('sort') === 'name', fn ($q) => $q->orderBy('name'))
            ->when(! $request->filled('sort') || $request->get('sort') === 'newest', fn ($q) => $q->latest())
            ->paginate(12)
            ->withQueryString();

        return view('services.index', compact('services'));
    }

    public function show(Service $service): View
    {
        abort_unless($service->is_active || (auth()->check() && auth()->user()->isAdmin()), 404);

        return view('services.show', compact('service'));
    }
}
