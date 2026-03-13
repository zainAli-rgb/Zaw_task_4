<?php

namespace App\Http\Controllers;

use App\DataTables\UsersDataTable;
use App\Http\Requests\UserRequest;
use App\Interfaces\UserRepoInterface;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $userRepo;
    public function __construct(UserRepoInterface $userRepo)
    {
        $this->userRepo = $userRepo;
    }

    /**
     * This function shows datatable by calling index method of UserRepo
     * @param \App\DataTables\UsersDataTable $dataTable
     */
    public function index(UsersDataTable $dataTable)
    {
        try {
            return $this->userRepo->index($dataTable);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error occurred during showing user data: ' . $e->getMessage());
        }
    }
    /**
     * This function store user data by calling userStore method of UserRepo
     * @param \Illuminate\Http\Request $request
     * @param \App\Http\Requests\UserRequest $userRequest
     */
    public function userStore(Request $request, UserRequest $userRequest)
    {
        try {
            return $this->userRepo->userStore($request);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error occurred during storing user data: ' . $e->getMessage());
        }
    }
    /**
     * This Function shows user form to enter 
     * user data
     */
    public function userForm()
    {
        try {
            return $this->userRepo->userForm();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error occurred during showing user form: ' . $e->getMessage());
        }
    }
    /**
     * This function delete user data by calling delete method of UserRepo
     * @param mixed $id
     */
    public function delete($id)
    {
        try {
            return $this->userRepo->delete($id);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error occurred during deleting user data: ' . $e->getMessage());
        }
    }
}
