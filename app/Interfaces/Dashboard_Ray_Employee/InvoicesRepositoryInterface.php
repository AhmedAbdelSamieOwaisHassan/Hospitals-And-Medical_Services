<?php

namespace App\Interfaces\Dashboard_Ray_Employee;

use Illuminate\Http\Request;

interface InvoicesRepositoryInterface
{
    // Methods that the InvoicesRepository class must implement
    public function index();

    public function completed_invoices();

    public function edit($id);

    public function update(Request $request, $id);

    public function view_rays($id);
}
