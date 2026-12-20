<?php

namespace App\Repository\RayEmployee;

use App\Interfaces\RayEmployee\RayEmployeeRepositoryInterface;
use App\Models\RayEmployee;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;

class RayEmployeeRepository implements RayEmployeeRepositoryInterface
{
    public function index()
    {
        $ray_employees = RayEmployee::all();

        return view('Dashboard.ray_employee.index', compact('ray_employees'));
    }
public function store($request)
{
    try {
        $ray_employee = new RayEmployee();

        $ray_employee->name = $request->input('name');
        $ray_employee->email = $request->input('email');
        $ray_employee->password = Hash::make($request->input('password'));

        // dd([
        //     'name_before_save' => $ray_employee->name,
        //     'email_before_save' => $ray_employee->email,
        //     'model_attributes' => $ray_employee->getAttributes(),
        // ]);

        $ray_employee->save();

        session()->flash('add');

        return back();

    } catch (\Exception $e) {
        return redirect()->back()->withErrors(['error' => $e->getMessage()]);
    }
}
    // public function store($request)
    // {
    // //      dd([
    // //     'all_data' => $request->all(),
    // //     'name' => $request->input('name'),
    // //     'email' => $request->input('email'),
    // // ]);
    //     try {
    //         $ray_employee = new RayEmployee();
    //         $ray_employee->name = $request->name;
    //         $ray_employee->email = $request->email;
    //         $ray_employee->password = Hash::make($request->password);
    //         $ray_employee->save();
    //         session()->flash('add');

    //         return back();
    //     } catch (\Exception $e) {
    //         return redirect()->back()->withErrors(['error' => $e->getMessage()]);
    //     }
    // }

    public function update($request, $id)
    {
        $input = $request->all();

        if (!empty($input['password'])) {
            $input['password'] = Hash::make($input['password']);
        } else {
            // Arr::except   . Laravel موجودة جوا    Helpers function دي حاجة اسمها
            $input = Arr::except($input, ['password']);
        }

        $ray_employee = RayEmployee::findOrFail($id);
        $ray_employee->update($input);

        session()->flash('edit');

        return redirect()->back();
    }

    public function destroy($id)
    {
        try {
            RayEmployee::destroy($id);
            session()->flash('delete');

            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
