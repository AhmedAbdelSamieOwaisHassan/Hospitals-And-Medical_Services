<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RayEmployeeLoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RayEmployeeController extends Controller
{
    public function create()
    {
        return view('Dashboard.User.auth.signin');
    }

    public function store(RayEmployeeLoginRequest $request)
    {
        $request->authenticate();
        $request->session()->regenerate();

        return redirect()->route('dashboard.ray_employee');
    }

    public function destroy(Request $request)
    {
        Auth::guard('ray_employee')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
