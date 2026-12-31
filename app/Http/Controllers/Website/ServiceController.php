<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $services = Service::with('translations')
            ->where('status', 1)
            ->when($search, function ($query) use ($search) {
                $query->whereHas('translations', function ($translationQuery) use ($search) {
                    $translationQuery
                        ->where('locale', app()->getLocale())
                        ->where('name', 'like', '%'.$search.'%');
                });
            })
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        $totalServices = Service::where('status', 1)->count();

        return view('WebSite.pages.services', compact(
            'services',
            'totalServices',
            'search'
        ));
    }
}
