<?php

namespace App\Http\Controllers;

use App\Services\CompanyDataService;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function __construct(private CompanyDataService $companyData)
    {
    }

    public function index()
    {
        $departments = $this->companyData->getDepartments();

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'head' => 'nullable|string|max:100',
        ]);

        $this->companyData->createDepartment($validated);

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department created successfully!');
    }

    public function show(string $id)
    {
        $department = $this->companyData->findDepartment((int) $id);

        if (!$department) {
            return redirect()
                ->route('departments.index')
                ->with('error', 'Department not found.');
        }

        return view('departments.show', compact('department'));
    }

    public function edit(string $id)
    {
        $department = $this->companyData->findDepartment((int) $id);

        if (!$department) {
            return redirect()
                ->route('departments.index')
                ->with('error', 'Department not found.');
        }

        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'head' => 'nullable|string|max:100',
        ]);

        $updated = $this->companyData->updateDepartment((int) $id, $validated);

        if (!$updated) {
            return redirect()
                ->route('departments.index')
                ->with('error', 'Department not found.');
        }

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department updated successfully!');
    }

    public function destroy(string $id)
    {
        $deleted = $this->companyData->deleteDepartment((int) $id);

        if (!$deleted) {
            return redirect()
                ->route('departments.index')
                ->with('error', 'Department not found.');
        }

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department deleted successfully!');
    }
}