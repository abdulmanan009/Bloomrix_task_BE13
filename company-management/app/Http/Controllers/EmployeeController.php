<?php

namespace App\Http\Controllers;

use App\Services\CompanyDataService;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function __construct(private CompanyDataService $companyData)
    {
    }

    public function index()
    {
        $employees = $this->companyData->getEmployees();

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $departments = $this->companyData->getDepartments();

        return view('employees.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'department' => 'required|string|max:100',
        ]);

        $this->companyData->createEmployee($validated);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee created successfully!');
    }

    public function show(string $id)
    {
        $employee = $this->companyData->findEmployee((int) $id);

        if (!$employee) {
            return redirect()
                ->route('employees.index')
                ->with('error', 'Employee not found.');
        }

        return view('employees.show', compact('employee'));
    }

    public function edit(string $id)
    {
        $employee = $this->companyData->findEmployee((int) $id);

        if (!$employee) {
            return redirect()
                ->route('employees.index')
                ->with('error', 'Employee not found.');
        }

        $departments = $this->companyData->getDepartments();

        return view('employees.edit', compact('employee', 'departments'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'department' => 'required|string|max:100',
        ]);

        $updated = $this->companyData->updateEmployee((int) $id, $validated);

        if (!$updated) {
            return redirect()
                ->route('employees.index')
                ->with('error', 'Employee not found.');
        }

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee updated successfully!');
    }

    public function destroy(string $id)
    {
        $deleted = $this->companyData->deleteEmployee((int) $id);

        if (!$deleted) {
            return redirect()
                ->route('employees.index')
                ->with('error', 'Employee not found.');
        }

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee deleted successfully!');
    }
}