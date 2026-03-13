<?php

namespace App\Http\Controllers;

use App\DataTables\EmployeeDataTable;
use App\Http\Requests\EmployeeRequest;
use App\Interfaces\EmployeeRepoInterface;
use Illuminate\Http\Request;
use Mail;

class EmployeeController extends Controller
{
    protected $employeeRepo;
    public function __construct(EmployeeRepoInterface $employeeRepo)
    {
        $this->employeeRepo = $employeeRepo;
    }
    /**
     * This function shows datatable by calling index method of EmployeeRepo
     * @param \App\DataTables\EmployeeDataTable $dataTable
     */
    public function index(EmployeeDataTable $dataTable)
    {
        try {
            return $this->employeeRepo->index($dataTable);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }


    /**
     * This function store employee data by calling storeEmployeeData method of EmployeeRepo
     * @param \Illuminate\Http\Request $request
     * @param \App\Http\Requests\EmployeeRequest $employeeRequest
     */
    public function storeEmployeeData(Request $request, EmployeeRequest $employeeRequest)
    {
        try {
            return $this->employeeRepo->storeEmployeeData($request);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error during storing employee data: ' . $e->getMessage());
        }
    }
    /**
     * This function update employee data by calling updateEmployeedata method of EmployeeRepo
     * @param mixed $id
     * @param \Illuminate\Http\Request $request
     */
    public function updateEmployeedata($id, Request $request)
    {
        try {
            return $this->employeeRepo->updateEmployeedata($id, $request);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    /**
     * This function put employee data by calling putEmployeeData method of EmployeeRepo
     * @param mixed $id
     * @param \Illuminate\Http\Request $request
     */
    public function putEmployeeData($id, Request $request)
    {
        try {
            return $this->employeeRepo->putEmployeeData($id, $request);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error occured : ' . $e->getMessage());
        }
    }
    /**
     * This function delete employee data by calling deleteEmployeeData method of EmployeeRepo
     * @param mixed $id
     */
    public function deleteEmployeeData($id)
    {
        try {
            return $this->employeeRepo->deleteEmployeeData($id);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error occured during deleting employee: ' . $e->getMessage());
        }
    }



}
