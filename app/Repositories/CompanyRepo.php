<?php
namespace App\Repositories;

use App\Http\Traits\imgTrait;
use App\Interfaces\CompanyRepoInterface;
use App\Models\Company;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class CompanyRepo implements CompanyRepoInterface
{
    use imgTrait;
    protected $company;
    public function __construct(Company $company)
    {
        $this->company = $company;
    }
    /**
     * This is responsible for displaying company list
     * @param mixed $dataTable
     */
    public function index($dataTable)
    {
        try {
            return $dataTable->render('Company.companySheet');
        } catch (\Exception $e) {
            return redirect()->back()->with("error", $e->getMessage());
        }
    }
    /**
     * This function shows company form
     */
    public function showCompanyForm()
    {
        try {
            return view("createCompany");
        } catch (\Exception $e) {
            return redirect()->back()->with("error", $e->getMessage());
        }

    }
    /**
     * This function store company data
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeCompanyPost(Request $request)
    {
        try {
            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $this->uploadImage($request);
            }

            $this->company::create([
                'name' => $request->name,
                'email' => $request->email,
                'website' => $request->website,
                'image' => $imagePath,
            ]);

            return redirect()->route('company')->with('success', 'Company stored successfully!');

        } catch (QueryException $e) {
            return redirect()
                ->back()->with('error', 'Database error: ' . $e->getMessage());
        }
    }
    /**
     * This function renders company data to edit form
     * @param mixed $id
     */
    public function updateCompanyData($id)
    {
        try {
            $companyData = $this->company::find($id);
            return view('Company.editCompanyData', compact('companyData'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
        ;
    }
    /**
     * This function deletes company by
     * @param mixed $id
     */
    public function deleteCompanyData($id)
    {
        try {
            $companyData = $this->company::find($id);
            $this->deleteImage($companyData->image);
            $companyData->delete();

            return redirect()
                ->back()
                ->with('success', 'Company data is Deleted Successfully');

        } catch (QueryException $e) {
            return redirect()
                ->back()
                ->with('error', 'Unable to delete, Database Error ' . $e
                    ->getMessage())
                ->withInput();
        }

    }
    /**
     * This function updates company data
     * @param mixed $id
     * @param \Illuminate\Http\Request $request
     */
    public function putCompanyData($id, Request $request)
    {
        try {
            $companyData = $this->company::findOrFail($id);
            $dataUpdated = $request->all();

            $companyData->update($dataUpdated);

            return redirect()->route('company')->with('success', 'Updated Successfully');
        } catch (QueryException $e) {
            return redirect()
                ->back()
                ->with('error', 'Database error: ' . $e->getMessage())
                ->withInput();
        }
    }
}