<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UsersIndexRequest;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index(UsersIndexRequest $request)
    {
        // Start query building
        $query = User::query();

        // filtering conditions
        if (! empty($value = $request->get('id'))) {
            $query->where('id', $value);
        }

        if (! empty($value = $request->get('name'))) {
            $query->where('name', 'like', '%'.$value.'%');
        }

        if (! empty($value = $request->get('email'))) {
            $query->where('email', 'like', '%'.$value.'%');
        }

        $users = $query->orderByDesc('id')->paginate(5)->withQueryString(); // Retain query string parameters

        return view('admin.users', [
            'users' => $users,
            'usersCount' => $users->total(),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->back();
    }

    /**
     * Verify the email of a user by their ID.
     *
     * @param  int  $id  The user's ID to verify.
     */
    public function verifyEmail(int $id)
    {
        /** @var User $user */
        $user = User::findOrFail($id);
        // Update the user's email verification status to 'active'
        $user->verifyEmail();

        // return redirect()->route('admin.users.show', $user);
        return redirect()->back();
    }
}
