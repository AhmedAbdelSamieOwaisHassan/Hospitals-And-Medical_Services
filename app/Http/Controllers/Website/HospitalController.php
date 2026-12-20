<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Hospital;
use Illuminate\Contracts\View\View;

class HospitalController extends Controller
{
    /**
     * Display all active hospitals.
     */
    public function index(): View
    {
        $hospitals = Hospital::with([
            'translations',
            'image',
        ])
            ->where('status', 1)
            ->latest('id')
            ->paginate(12);

        return view('WebSite.pages.hospital', compact('hospitals'));
    }

    /**
     * Display a single active hospital.
     */
    public function show(Hospital $hospital): View
    {
        abort_unless((bool) $hospital->status, 404);

        $hospital->load([
            'translations',
            'image',
            'sections.translations',
        ]);

        return view('WebSite.pages.hospital-details', compact('hospital'));
    }
}
