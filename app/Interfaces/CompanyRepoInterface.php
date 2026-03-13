<?php

namespace App\Interfaces;

use App\DataTables\CompanyDataTable;
use Illuminate\Http\Request;

interface CompanyRepoInterface
{
    /**
     * This function shows datatable by calling index method of CompanyRepo
     * @param \App\DataTables\CompanyDataTable $dataTable
     * @return void
     */
    public function index(CompanyDataTable $dataTable);
    /**
     * This function shows company form to enter
     * company data by calling showCompanyForm method of CompanyRepo
     * @return void
     */
    public function showCompanyForm();
    /**
     * This function store company data by calling storeCompanyPost method of CompanyRepo
     * @param \Illuminate\Http\Request $request
     * @return void
     */
    public function storeCompanyPost(Request $request);
    /**
     * This method update company data by calling updateCompanyData method of CompanyRepo
     * @param mixed $id
     * @return void
     */
    public function updateCompanyData($id);
    /**
     * This method delete company data by calling deleteCompanyData method of CompanyRepo
     * @param mixed $id
     * @return void
     */
    public function deleteCompanyData($id);
    /**
     * This method put company data by calling putCompanyData method of CompanyRepo
     * @param mixed $id
     * @param \Illuminate\Http\Request $request
     * @return void
     */
    public function putCompanyData($id, Request $request);

}
