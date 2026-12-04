<?php

namespace App\Services;

class CompanyDataService
{
    public function getDepartments(): array
    {
        if (!session()->has('departments')) {
            session(['departments' => [
                1 => ['id' => 1, 'name' => 'Engineering', 'head' => 'Sara Khan'],
                2 => ['id' => 2, 'name' => 'Human Resources', 'head' => 'Bilal Ahmed'],
            ]]);
        }

        return session('departments');
    }

    public function findDepartment(int $id): ?array
    {
        return $this->getDepartments()[$id] ?? null;
    }

    public function createDepartment(array $data): array
    {
        $departments = $this->getDepartments();
        $id = empty($departments) ? 1 : max(array_keys($departments)) + 1;

        $departments[$id] = [
            'id' => $id,
            'name' => $data['name'],
            'head' => $data['head'] ?? 'TBD',
        ];

        session(['departments' => $departments]);
        return $departments[$id];
    }

    public function updateDepartment(int $id, array $data): bool
    {
        $departments = $this->getDepartments();
        if (!isset($departments[$id])) {
            return false;
        }

        $departments[$id]['name'] = $data['name'];
        $departments[$id]['head'] = $data['head'] ?? $departments[$id]['head'];

        session(['departments' => $departments]);
        return true;
    }

    public function deleteDepartment(int $id): bool
    {
        $departments = $this->getDepartments();
        if (!isset($departments[$id])) {
            return false;
        }

        unset($departments[$id]);
        session(['departments' => $departments]);
        return true;
    }

    public function getEmployees(): array
    {
        if (!session()->has('employees')) {
            session(['employees' => [
                1 => ['id' => 1, 'name' => 'Ali Raza', 'email' => 'ali@company.com', 'department' => 'Engineering'],
                2 => ['id' => 2, 'name' => 'Ayesha Noor', 'email' => 'ayesha@company.com', 'department' => 'Human Resources'],
            ]]);
        }

        return session('employees');
    }

    public function findEmployee(int $id): ?array
    {
        return $this->getEmployees()[$id] ?? null;
    }

    public function createEmployee(array $data): array
    {
        $employees = $this->getEmployees();
        $id = empty($employees) ? 1 : max(array_keys($employees)) + 1;

        $employees[$id] = [
            'id' => $id,
            'name' => $data['name'],
            'email' => $data['email'],
            'department' => $data['department'],
        ];

        session(['employees' => $employees]);
        return $employees[$id];
    }

    public function updateEmployee(int $id, array $data): bool
    {
        $employees = $this->getEmployees();
        if (!isset($employees[$id])) {
            return false;
        }

        $employees[$id]['name'] = $data['name'];
        $employees[$id]['email'] = $data['email'];
        $employees[$id]['department'] = $data['department'];

        session(['employees' => $employees]);
        return true;
    }

    public function deleteEmployee(int $id): bool
    {
        $employees = $this->getEmployees();
        if (!isset($employees[$id])) {
            return false;
        }

        unset($employees[$id]);
        session(['employees' => $employees]);
        return true;
    }
}