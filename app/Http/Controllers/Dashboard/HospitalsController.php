<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Hospital;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HospitalsController extends Controller
{
    // Query Builder
    public function index()
    {
        $hospitals = Hospital::with(['translations', 'image'])
            ->latest()
            ->paginate(10);

        return view('Dashboard.Hospitals.index', compact('hospitals'));
    }

    public function create()
    {
        return view('Dashboard.Hospitals.add');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'status' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $storedPath = null;

        try {
            DB::transaction(function () use ($validated, $request, &$storedPath) {
                $hospital = new Hospital();

                $hospital->phone = $validated['phone'] ?? null;
                $hospital->email = $validated['email'] ?? null;
                $hospital->address = $validated['address'] ?? null;
                $hospital->status = $validated['status'] ?? 1;

                $hospital->save();

                foreach (['ar', 'en'] as $locale) {
                    $translation = $hospital->translateOrNew($locale);

                    $translation->name = $validated['name_'.$locale];
                    $translation->description =
                        $validated['description_'.$locale] ?? null;
                }

                $hospital->save();

                if ($request->hasFile('photo')) {
                    $photo = $request->file('photo');

                    $filename = 'hospital-'.Str::uuid().'.'.$photo->extension();

                    $storedPath = $photo->storeAs(
                        'hospitals',
                        $filename,
                        'upload_image'
                    );

                    $hospital->image()->create([
                        'filename' => $filename,
                    ]);
                }
            });

            return redirect()
                ->route('hospitals.index')
                ->with('add', 'تم إضافة المستشفى بنجاح');
        } catch (\Throwable $e) {
            if ($storedPath) {
                Storage::disk('upload_image')->delete($storedPath);
            }

            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function edit(string $id)
    {
        $hospital = Hospital::with(['translations', 'image'])
            ->findOrFail($id);

        return view('Dashboard.Hospitals.edit', compact('hospital'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'status' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $storedPath = null;
        $oldImagePath = null;

        try {
            DB::transaction(function () use (
                $validated,
                $request,
                $id,
                &$storedPath,
                &$oldImagePath
            ) {
                $hospital = Hospital::with('image')->findOrFail($id);

                $hospital->phone = $validated['phone'] ?? null;
                $hospital->email = $validated['email'] ?? null;
                $hospital->address = $validated['address'] ?? null;
                $hospital->status = $validated['status'] ?? 0;

                foreach (['ar', 'en'] as $locale) {
                    $translation = $hospital->translateOrNew($locale);

                    $translation->name = $validated['name_'.$locale];
                    $translation->description =
                        $validated['description_'.$locale] ?? null;
                }

                $hospital->save();

                if ($request->hasFile('photo')) {
                    $photo = $request->file('photo');

                    $filename = 'hospital-'.Str::uuid().'.'.$photo->extension();

                    $storedPath = $photo->storeAs(
                        'hospitals',
                        $filename,
                        'upload_image'
                    );

                    if ($hospital->image) {
                        $oldImagePath = 'hospitals/'.$hospital->image->filename;

                        $hospital->image()->delete();
                    }

                    $hospital->image()->create([
                        'filename' => $filename,
                    ]);
                }
            });

            if ($oldImagePath) {
                Storage::disk('upload_image')->delete($oldImagePath);
            }

            return redirect()
                ->route('hospitals.index')
                ->with('edit', 'تم تعديل بيانات المستشفى بنجاح');
        } catch (\Throwable $e) {
            if ($storedPath) {
                Storage::disk('upload_image')->delete($storedPath);
            }

            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy(string $id)
    {
        try {
            $hospital = Hospital::with('image')->findOrFail($id);

            DB::transaction(function () use ($hospital) {
                $hospital->image()->delete();
                $hospital->delete();
            });
            if (
                DB::table('doctors')->where('hospital_id', $hospital->id)->exists()
                || DB::table('sections')->where('hospital_id', $hospital->id)->exists()
            ) {
                return redirect()
                    ->back()
                    ->withErrors([
                        'error' => 'لا يمكن حذف المستشفى لأنها مرتبطة بأطباء أو أقسام. يجب مراجعة الارتباطات أولاً.',
                    ]);
            }
            if ($hospital->image) {
                Storage::disk('upload_image')->delete(
                    'hospitals/'.$hospital->image->filename
                );
            }

            return redirect()
                ->route('hospitals.index')
                ->with('delete', 'تم حذف المستشفى بنجاح');
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }
}
