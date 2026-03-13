<?php

namespace App\Interfaces;

use App\DataTables\UsersDataTable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use \Illuminate\View\View;


interface UserRepoInterface
{

    /**
     * This function delete user data by calling delete method of UserRepo
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete(int $id): RedirectResponse;
    /**
     * This function shows datatable by calling index method of UserRepo
     * @param \App\DataTables\UsersDataTable $dataTable
     * @return mixed
     */
    public function index(UsersDataTable $dataTable): mixed;
    /**
     * This Function shows user form to enter
     * user data
     * @return \Illuminate\View\View
     */
    public function userForm(): View;
    /**
     * This function store user data by calling userStore method of UserRepo
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function userStore(Request $request);

}