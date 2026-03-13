<?php
namespace App\Repositories;
use App\Http\Traits\imgTrait;
use App\Interfaces\UserRepoInterface;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use \Illuminate\View\View;
use Illuminate\Http\Request;

class UserRepo implements UserRepoInterface
{

    public function __construct(private User $user)
    {

    }
    /**
     * This is responsible for displaying user list
     * @param mixed $dataTable
     * @return mixed
     */
    public function index($dataTable): mixed
    {
        try {
            return $dataTable->render('users.userView');
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }
    /** 
     * This function deletes user by 
     * searching through id
     */
    public function delete($id): RedirectResponse
    {
        try {
            $user = $this->user->find($id);
            if ($user) {
                $user->delete();
                return Redirect()->back()->with('success', 'Deleted Successfully');
            }
            return redirect()->back()->with('success', 'Deleted Successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        } catch (QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
    /**
     * This function store user data
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function userStore(Request $request)
    {
        try {
            $data = $request->all();

            $data['password'] = bcrypt($data['password']);

            $user = $this->user->create($data);

            if ($user) {
                event(new \App\Events\UserEvent());
                return redirect('users')->with('success', 'User created successfully!');
            }

            return back()->with('error', 'Something went wrong.');
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }
    /**
     * This function returns user form view
     */
    public function userForm(): View
    {
        try {
            return view('users.userFormView');
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }

}