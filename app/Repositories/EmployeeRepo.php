<?php

namespace App\Repositories;

use App\Events\EmployeeCreated;
use App\Interfaces\EmployeeRepoInterface;
use App\Models\Employee;
use Illuminate\Database\QueryException;
use Mail;

class EmployeeRepo implements EmployeeRepoInterface
{
    protected $employee;

    public function __construct(Employee $employee)
    {
        $this->employee = $employee;

    }
    public function showEmployeeForm()
    {
        try {
            return view("createEmployee");
        } catch (\Exception $e) {
            return redirect()->back()->with("error", $e->getMessage());
        }
    }

    /**
     * This is responsible for displaying employee list
     * @param mixed $dataTable
     * @return mixed
     */
    public function index($dataTable): mixed
    {
        try {
            return $dataTable->render('Employee.employeeSheet');
        } catch (\Exception $e) {
            return redirect()->back()->with("error", $e->getMessage());
        }
    }

    public function storeEmployeeData($request)
    {
        try {
            $data = $request->all();
            $data = $this->employee->create($data);
            if ($data) {
                event(new EmployeeCreated());
            }
            return redirect()
                ->route('employee')
                ->with('Success', "Data Stored Successfully");
        } catch (QueryException $e) {
            return redirect()
                ->back()->with('error', 'Database error: ' . $e->getMessage());
        }
    }
    /**
     * This renders user to filed employee
     * @param mixed $id
     * @param mixed $request
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\RedirectResponse
     */
    public function updateEmployeedata($id, $request)
    {
        try {
            $employeeData = $this->employee->findOrFail($id);
            return view('Employee.editEmployee', compact('employeeData'));
        } catch (QueryException $e) {
            return redirect()
                ->back()
                ->with('error', 'Database error: ' . $e
                    ->getMessage());
        }
    }
    /**
     * This function updates employee data
     * @param mixed $id
     * @param mixed $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function putEmployeeData($id, $request)
    {
        try {
            $employee = $this->employee->findOrFail($id);
            $data = $request->all();
            $employee->update($data);
            return redirect()->route('employee')->with('success', 'Successfully updated');
        } catch (QueryException $e) {
            return redirect()
                ->back()
                ->with('error', 'Database error: ' . $e
                    ->getMessage());
        }
    }
    /**
     * This function deletes employee by
     * @param mixed $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function deleteEmployeeData($id)
    {
        try {
            $employee = $this->employee->findOrFail($id);
            $employee->delete();
            return redirect()->route('employee')->with('success', 'Successfully deleted');
        } catch (QueryException $e) {
            return redirect()
                ->back()
                ->with('error', 'Database error: ' . $e
                    ->getMessage());
        }
    }


}