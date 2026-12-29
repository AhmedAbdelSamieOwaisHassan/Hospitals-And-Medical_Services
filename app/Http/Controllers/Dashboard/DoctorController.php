<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDoctorsRequest;
use App\Http\Requests\UpdateDoctorPasswordRequest;
use App\Interfaces\Doctors\DoctorRepositoryInterface;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    // Implementations
    private $Doctor;

    public function __construct(DoctorRepositoryInterface $Doctor)
    {

        $this->Doctor = $Doctor;
    }

    // end Implementations
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->Doctor->index();
        // return 'afasfaaaf';

        // $doctors = Doctor::find(1);
        // $doctors = Doctor::all();

        // return view('Dashboard.Doctors.index', compact('doctors'));
        // dd($doctors);
        // $image = $doctors->image();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return $this->Doctor->create();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDoctorsRequest $request)
    {
        return $this->Doctor->store($request);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return $this->Doctor->edit($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreDoctorsRequest $request)
    {
        return $this->Doctor->update($request);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        return $this->Doctor->destroy($request);
    }

    public function update_password(UpdateDoctorPasswordRequest $request)
    {
        return $this->Doctor->update_password($request);
    }

    public function update_status(Request $request)
    {
        $request->validate([
            'status' => 'required|in:0,1',
        ]);

        return $this->Doctor->update_status($request);
    }
}
