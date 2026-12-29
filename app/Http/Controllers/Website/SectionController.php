<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Section;
use Illuminate\Contracts\View\View;

class SectionController extends Controller
{
    /**
     * Display all sections.
     */
    public function index(): View
    {
        $sections = Section::with([
            'translations',
            'image',
            'hospital.translations',
        ])
            ->latest('id')
            ->paginate(12);

        return view('WebSite.pages.section', compact('sections'));
    }

    /**
     * Display a single section.
     */
    public function show(Section $section): View
    {
        $section->load([
            'translations',
            'image',
            'hospital.translations',
            'doctors.translations',
            'doctors.image',
        ]);

        return view('WebSite.pages.hsection-details', compact('section'));
    }
}
