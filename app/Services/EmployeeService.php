<?php

namespace App\Services;

use App\Models\Employee;

class EmployeeService
{
    public function save(array $data, Employee $employee = null)
    {
        $employeeData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'position' => $data['position'],
            'salary' => $data['salary'],
        ];

        if ($employee) {
            $employee->update($employeeData);
        } else {
            $employee = Employee::create($employeeData);
        }

        if (isset($data['addresses']) && is_array($data['addresses'])) {
            $existingAddressIds = [];
            
            foreach ($data['addresses'] as $addressData) {
                if (isset($addressData['id']) && $addressData['id']) {
                    $address = $employee->addresses()->find($addressData['id']);
                    if ($address) {
                        $address->update($addressData);
                        $existingAddressIds[] = $address->id;
                    }
                } else {
                    $newAddress = $employee->addresses()->create($addressData);
                    $existingAddressIds[] = $newAddress->id;
                }
            }

            $employee->addresses()->whereNotIn('id', $existingAddressIds)->delete();
        } else {
            $employee->addresses()->delete();
        }

        return $employee;
    }
}
