<?php

namespace App\Http\Controllers;

use App\DataTables\CompanyDataTable;
use App\Interfaces\CompanyRepoInterface;
use Illuminate\Http\Request;
use App\Http\Requests\CompanyRequest;


class CompanyController extends Controller
{
    protected $companyRepo;
    public function __construct(CompanyRepoInterface $companyRepo)
    {
        $this->companyRepo = $companyRepo;
    }
    /**
     * This function shows datatable by calling index method of CompanyRepo
     * @param \App\DataTables\CompanyDataTable $dataTable
     */
    public function index(CompanyDataTable $dataTable)
    {
        try {
            return $this->companyRepo->index($dataTable);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error occurred during showing company data: ' . $e->getMessage());
        }
    }

    /**
     * This Function shows company form to enter
     * company data
     */
    public function showCompanyForm()
    {
        try {
            return $this->companyRepo->showCompanyForm();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error occurred during showing company form: ' . $e->getMessage());
        }
    }
    /**
     * This function store company data by calling storeCompanyPost method of CompanyRepo
     * @param \Illuminate\Http\Request $request
     * @param \App\Http\Requests\CompanyRequest $companyRequest
     */
    public function storeCompanyPost(Request $request, CompanyRequest $companyRequest)
    {
        try {
            return $this->companyRepo->storeCompanyPost($request);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error occurred during storing company data: ' . $e->getMessage());
        }
    }
    /**
     * This function update company data by calling updateCompanyData method of CompanyRepo
     * @param mixed $id
     */
    public function updateCompanyData($id)
    {
        try {
            return $this->companyRepo->updateCompanyData($id);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred during updating data: ' . $e->getMessage());
        }
    }
    /**
     * This function put company data by calling putCompanyData method of CompanyRepo
     * @param mixed $id
     * @param \Illuminate\Http\Request $request
     */
    public function putCompanyData($id, Request $request)
    {
        try {
            return $this->companyRepo->putCompanyData($id, $request);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    /**
     * This function delete company data by calling deleteCompanyData method of CompanyRepo
     * @param mixed $id
     */
    public function deleteCompanyData($id)
    {
        try {
            return $this->companyRepo->deleteCompanyData($id);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error occurred during deleting company: ' . $e->getMessage());
        }
    }


}
