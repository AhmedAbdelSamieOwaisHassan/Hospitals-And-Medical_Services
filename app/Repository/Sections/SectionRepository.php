<?php

namespace App\Repository\Sections;

use App\Interfaces\Sections\SectionRepositoryInterface;
use App\Models\Hospital;
use App\Models\Section;
use App\Traits\UploadTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SectionRepository implements SectionRepositoryInterface
{
    use UploadTrait;

    public function index()
    {
        $sections = Section::with([
            'translations',
            'hospital.translations',
            'image',
        ])->withCount('doctors')->get();

        $hospitals = Hospital::with('translations')->get();

        return view('Dashboard.Sections.index', compact(
            'sections',
            'hospitals'
        ));
    }

    public function store($request)
    {
        $section = new Section();

        $section->hospital_id = $request->input('hospital_id');
        $section->save();

        $translation = $section->translateOrNew(app()->getLocale());
        $translation->name = $request->input('name');
        $translation->description = $request->input('description');
        $translation->save();
        $this->verifyAndStoreImage($request, 'photo', 'section', 'upload_image', $section->id, 'App\Models\Section');

        session()->flash('add');

        return redirect()->route('Sections.index');
    }

    public function update($request, $id)
    {
        $section = Section::withCount('doctors')->findOrFail($id);

        $newHospitalId = $request->input('hospital_id');

        // منع نقل قسم مرتبط بأطباء إلى مستشفى أخرى
        if (
            $section->doctors_count > 0
            && $section->hospital_id !== $newHospitalId
        ) {
            return redirect()
                ->back()
                ->withInput(array_merge($request->all(), [
                    '_section_id' => $id,
                ]))
                ->withErrors([
                    'hospital_id' => 'لا يمكن نقل هذا القسم إلى مستشفى أخرى لأنه مرتبط بأطباء. أعد إسناد الأطباء أولاً.',
                ]);
        }

        $section->hospital_id = $newHospitalId;

        $translation = $section->translateOrNew(app()->getLocale());
        $translation->name = $request->input('name');
        $translation->description = $request->input('description');

        $section->save();
        $this->verifyAndStoreImage($request, 'photo', 'section', 'upload_image', $section->id, 'App\Models\Section');

        $translation->save();

        session()->flash('edit');

        return redirect()->route('Sections.index');
    }

    public function destroy($request)
    {
        $section = Section::findOrFail($request->id);

        $relatedTables = [
            'doctors' => 'أطباء',
            'appointments' => 'مواعيد',
            'group_invoices' => 'فواتير مجموعات',
            'invoices' => 'فواتير',
            'single_invoices' => 'فواتير فردية',
        ];

        foreach ($relatedTables as $table => $label) {
            if (
                Schema::hasTable($table)
                  && Schema::hasColumn($table, 'section_id')
                  && DB::table($table)
                      ->where('section_id', $section->id)
                      ->exists()
            ) {
                return redirect()
                    ->route('Sections.index')
                    ->with(
                        'error',
                        "لا يمكن حذف هذا القسم لأنه مرتبط بـ {$label}. يجب مراجعة الارتباطات أولاً."
                    );
            }
        }

        $section->delete();
        // بي ان تم حذف القسمalert دي علشان يحبلي
        session()->flash('delete');

        return redirect()->route('Sections.index');
    }

    public function show($id)
    {
        $section = Section::with([
            'translations',
            'hospital.translations',
            'doctors.translations',
        ])->findOrFail($id);

        $doctors = $section->doctors;

        return view(
            'Dashboard.Sections.show_doctors',
            compact('doctors', 'section')
        );
    }
}
