<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Services\EmployeeService;

class EmployeeController extends Controller
{
    protected $employeeService;

    public function __construct(EmployeeService $employeeService)
    {
        $this->employeeService = $employeeService;
    }

    public function index()
    {
        $employees = Employee::latest()->get();
        return view('employees.index', compact('employees'));
    }

    public function store(Request $request)
    {
        $id = $request->id ?: null;
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $id . ',id,deleted_at,NULL',
            'position' => 'required|string|max:255',
            'salary' => 'required|numeric|min:0',
            'addresses' => 'array',
            'addresses.*.address_line' => 'required|string',
            'addresses.*.city' => 'required|string',
            'addresses.*.state' => 'required|string',
            'addresses.*.zip_code' => 'required|string',
        ]);

        $employee = $this->employeeService->save($data);

        return \App\Helpers\ResponseHelper::json(true, 'Employee created successfully', $employee);
    }

    public function edit(string $id)
    {
        $employee = Employee::with('addresses')->findOrFail($id);
        return \App\Helpers\ResponseHelper::json(true, 'Employee fetched successfully', $employee);
    }

    public function update(Request $request, string $id)
    {
        $employee = Employee::findOrFail($id);
        
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $employee->id . ',id,deleted_at,NULL',
            'position' => 'required|string|max:255',
            'salary' => 'required|numeric|min:0',
            'addresses' => 'array',
            'addresses.*.id' => 'nullable|integer|exists:employee_addresses,id',
            'addresses.*.address_line' => 'required|string',
            'addresses.*.city' => 'required|string',
            'addresses.*.state' => 'required|string',
            'addresses.*.zip_code' => 'required|string',
        ]);

        $employee = $this->employeeService->save($data, $employee);

        return \App\Helpers\ResponseHelper::json(true, 'Employee updated successfully', $employee);
    }

    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();
        
        return \App\Helpers\ResponseHelper::json(true, 'Employee deleted successfully');
    }
}
