<?php

namespace App\Repository\Doctors;

use App\Events\MyEvent;
use App\Interfaces\Doctors\DoctorRepositoryInterface;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Section;
use App\Traits\UploadTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DoctorRepository implements DoctorRepositoryInterface
{
    // verifyAndStoreImage الي اسمها  Fun لازمن استخدم دي علشان اقدر استدعي منها ال
    use UploadTrait;

    public function index()
    {
        // $doctors = Doctor->all();
        // get علشان لو عايز ارجع البيانات كلها
        $doctors = Doctor::with(['section', 'image'])->get();
        // event(new MyEvent('hello world', auth('admin')->user()->name));

        return view('Dashboard.Doctors.index', compact('doctors'));
    }

    // public function create()
    // {
    //     $sections = Section::all();
    //     $appointments = Appointment::all();

    //     return view('Dashboard.Doctors.add', compact('sections', 'appointments'));
    // }
    public function create()
    {
        $sections = Section::all();

        // $appointments = Appointment::whereNotNull('appointment')
        //     ->where('appointment', '>=', now())
        //     ->orderBy('appointment')
        //     ->get();
        $appointments = Appointment::whereNotNull('appointment')
    ->orderBy('appointment')
    ->get();

        return view('Dashboard.Doctors.add', compact('sections', 'appointments'));
    }

    // $request دة بياخد البيانات الي جيا
    public function store($request)
    {
        DB::beginTransaction();

        try {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:doctors,email'],
                'password' => ['required', 'string', 'min:8'],
                'phone' => ['required', 'string', 'max:255'],
                'section_id' => ['required', 'integer', 'exists:sections,id'],
                'number_of_statements' => ['required', 'integer', 'min:1'],
                'bio_ar' => ['nullable', 'string', 'max:3000'],
                'bio_en' => ['nullable', 'string', 'max:3000'],
                'availability_ar' => ['nullable', 'string', 'max:2000'],
                'availability_en' => ['nullable', 'string', 'max:2000'],
                // 'price' => ['required', 'numeric', 'min:0'],
                'appointments' => ['required', 'array', 'min:1'],
                'appointments.*' => ['integer', 'exists:appointments,id'],
            ]);

            $doctors = new Doctor();
            $doctors->email = $validated['email'];
            $doctors->password = Hash::make($validated['password']);
            $doctors->section_id = $validated['section_id'];
            $doctors->phone = $validated['phone'];
            $doctors->number_of_statements = $validated['number_of_statements'];
            // $doctors->price = $validated['price'];
            $doctors->status = 1;
            $doctors->save();

            $doctors->name = $validated['name'];
            foreach (['ar', 'en'] as $locale) {
                $translation = $doctors->translateOrNew($locale);
                $translation->name = $translation->name ?: $validated['name'];
                $translation->bio = $validated['bio_'.$locale] ?? null;
                $translation->availability = $validated['availability_'.$locale] ?? null;
            }
            $doctors->save();

            // insert pivot tABLE
            // ملحوظة مهمة: sync() لا يحذف سجلات المواعيد نفسها من جدول appointments، لكنه يحذف الربط فقط من جدول Pivot وهو appointment_doctor.

            // يعني باختصار: السطر ده بيخلي الطبيب مرتبط بالضبط بالمواعيد الموجودة داخل $validated['appointments'].
            // $validated['appointments']
            // دي البيانات اللي تم التحقق منها باستخدام Validation.
            $doctors->doctorappointments()->sync($validated['appointments']);

            $this->verifyAndStoreImage($request, 'photo', 'doctors', 'upload_image', $doctors->id, 'App\Models\Doctor');

            DB::commit();
            session()->flash('add');

            return redirect()->route('Doctors.create');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update($request)
    {
        DB::beginTransaction();

        try {
            // findorfail Id لاقاها بيرجعلي ال  DB من ال  Query هو بيجبلي ال
            $doctor = Doctor::findorfail($request->id);

            $doctor->email = $request->email;
            $doctor->section_id = $request->section_id;
            $doctor->phone = $request->phone;
            $doctor->number_of_statements = $request->number_of_statements;
            $doctor->save();
            // store trans
            $doctor->name = $request->name;
            foreach (['ar', 'en'] as $locale) {
                $translation = $doctor->translateOrNew($locale);
                $translation->name = $translation->name ?: $request->name;
                $translation->bio = $request->input('bio_'.$locale);
                $translation->availability = $request->input('availability_'.$locale);
            }
            $doctor->save();

            $doctor->doctorappointments()->sync($request->appointments);
            if ($request->has('photo')) {
                // Delete old photo
                if ($doctor->image) {
                    $old_img = $doctor->image->filename;
                    $this->Delete_attachment('upload_image', 'doctors/'.$old_img, $request->id);
                }
                $this->verifyAndStoreImage($request, 'photo', 'doctors', 'upload_image', $request->id, 'App\Models\Doctor');
            }
            DB::commit();
            session()->flash('edit');

            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($request)
    {
        if ($request->page_id == 1) {
            if ($request->filename) {
                $this->Delete_attachment('upload_image', 'doctors/'.$request->filename, $request->id, $request->filename);
            }
            Doctor::destroy($request->id);
            session()->flash('delete');

            return redirect()->route('Doctors.index');
        }

        // ---------------------------------------------------------------

        else {
            $delete_select_id = explode(',', $request->delete_select_id);
            foreach ($delete_select_id as $ids_doctors) {
                $doctor = Doctor::findorfail($ids_doctors);
                if ($doctor->image) {
                    $this->Delete_attachment('upload_image', 'doctors/'.$doctor->image->filename, $ids_doctors, $doctor->image->filename);
                }
            }
            Doctor::destroy($delete_select_id);
            session()->flash('delete');

            return redirect()->route('Doctors.index');
        }
    }

    public function edit($id)
    {
        // $sections = Section::all();
        // $appointments = Appointment::all();
        // $doctor = Doctor::findorfail($id);
        //     $appointments = Appointment::whereNotNull('appointment')
        // ->where('appointment', '>=', now())
        // ->orderBy('appointment')
        // ->get();

        //     return view('Dashboard.Doctors.edit', compact('sections', 'appointments', 'doctor'));
        $doctor = Doctor::findOrFail($id);

        $sections = Section::with('translations')->get();

        // $appointments = Appointment::whereNotNull('appointment')
        //     ->where('appointment', '>=', now())
        //     ->orderBy('appointment')
        //     ->get();
        $appointments = Appointment::whereNotNull('appointment')
    ->orderBy('appointment')
    ->get();

        return view('Dashboard.Doctors.edit', compact(
            'sections',
            'appointments',
            'doctor'
        ));
    }

    public function update_password($request)
    {
        try {
            $doctor = Doctor::findorfail($request->id);
            $doctor->update([
                'password' => Hash::make($request->password),
            ]);

            session()->flash('edit');

            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update_status($request)
    {
        try {
            $doctor = Doctor::findorfail($request->id);
            $doctor->update([
                'status' => $request->status,
            ]);

            session()->flash('edit');

            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
