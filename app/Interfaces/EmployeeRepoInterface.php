<?php

namespace App\Interfaces;

use App\DataTables\EmployeeDataTable;
use Illuminate\Http\Request;
use Illuminate\View\View;

interface EmployeeRepoInterface
{
    /**
     * This function shows datatable by calling index method of EmployeeRepo
     * @param \App\DataTables\EmployeeDataTable $dataTable
     * @return mixed
     */
    public function index(EmployeeDataTable $dataTable): mixed;
    /**
     * This function shows employee form to enter
     * employee data
     * @return \Illuminate\View\View
     */
    public function storeEmployeeData(Request $request);

    /**
     * This function update employee data by calling updateEmployeedata method of EmployeeRepo
     * @param mixed $id
     * @param \Illuminate\Http\Request $request
     * @return void
     */
    public function updateEmployeedata($id, Request $request);

    /**
     * This function put employee data by calling putEmployeeData method of EmployeeRepo
     * @param mixed $id
     * @param \Illuminate\Http\Request $request
     * @return void
     */
    public function putEmployeeData($id, Request $request);
    /**
     * This function delete employee data by calling deleteEmployeeData method of EmployeeRepo
     * @param mixed $id
     * @return void
     */
    public function deleteEmployeeData($id);

}