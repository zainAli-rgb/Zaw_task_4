<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\EmployeeController;

use App\Http\Controllers\UserController;
use App\Jobs\SendEmail;
use App\Jobs\SendEmailsjb;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



// Sticky notes routes

Route::get('/register', [AuthController::class, '']);












Route::get('/', function () {
    return view('welcome');
});
Route::controller(UserController::class)->group(function () {
    Route::get('/users', 'index')->name('users.show');
    Route::post('/user/create', 'userStore')->name('user.store');
    Route::get('/user/form', 'userForm')->name('user.form');
    Route::delete('/user/delete/{id}', 'delete')->name('user.delete');
});
Route::controller(CompanyController::class)->group(function () {
    Route::get('/company', 'index')->name('company');
    Route::view('/company/create', 'Company.createCompany')->name('company.page');
    Route::post('/company/store', 'storeCompanyPost')->name('company.store');
    Route::get('/company/edit/{id}', 'updateCompanyData')->name('company.edit');
    Route::put('/company/update/{id}', 'putCompanyData')->name('company.update');
    Route::delete('/company/delete/{id}', 'deleteCompanyData')->name('company.delete');

});
Route::controller(EmployeeController::class)->group(function () {
    Route::get('/employees', 'index')->name('employee');
    Route::view('/employee/create', 'Employee.createEmployee')->name('employee.create');
    Route::post('/employees', 'storeEmployeeData')->name('employee.store');
    Route::get('/employees/{id}/edit', 'updateEmployeedata')->name('employee.edit');
    Route::put('/employees/{id}', 'putEmployeeData')->name('employee.update');
    Route::delete('/employee/{id}', 'deleteEmployeeData')->name('employee.delete');
});

Route::view('/admin', 'auth.register');
Route::get('/email', function () {
    $data['email'] = 'zainaliasghar12@gmail.com';
    return 'done';
});
