<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\UserRequest;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a paginated list of users.
     */
    public function index()
    {
        $users = User::latest()->paginate(10); // Fetch users, newest first, 10 per page
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        return view('users.form'); // Return empty form
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(UserRequest $request)
    {
        $data = $request->validated(); // Validate using UserRequest
        $data['password'] = Hash::make($data['password']); // Hash password before saving
        User::create($data); // Create user record

        // Return JSON response if AJAX request
        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'User created successfully'
            ]);
        }

        // Redirect with success message for normal request
        return redirect()->route('users.index')
            ->with('success', 'User created successfully');
    }

    /**
     * Show the form for editing an existing user.
     */
    public function edit(User $user)
    {
        return view('users.form', compact('user')); // Return form with user data
    }

    /**
     * Update an existing user in storage.
     */
    public function update(UserRequest $request, User $user)
    {
        $data = $request->validated();

        // Hash password if provided, else remove from data to avoid overwriting
        if(!empty($data['password'])){
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data); // Update user record

        // Return JSON response if AJAX request
        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'User updated successfully'
            ]);
        }

        // Redirect with success message for normal request
        return redirect()->route('users.index')
            ->with('success','User updated successfully');
    }

    /**
     * Delete a user.
     */
    public function destroy(User $user, Request $request)
    {
        $user->delete(); // Remove user from database

        // Return JSON response if AJAX request
        if($request->ajax()){
            return response()->json(['success'=>'User deleted successfully']);
        }

        // Redirect with success message for normal request
        return redirect()->route('users.index')
            ->with('success','User deleted successfully');
    }

    /**
     * Toggle the active status of a user (Active/Inactive).
     */
    public function toggleStatus(User $user, Request $request)
    {
        // Toggle the active status
        $user->is_active = !$user->is_active;
        $user->save();

        // Return JSON response if AJAX request
        if ($request->ajax()) {
            return response()->json([
                'success' => 'User status updated successfully',
                'status'  => $user->is_active, // 1 = Active, 0 = Inactive
            ]);
        }

        // Fallback for non-AJAX request
        return redirect()
            ->route('users.index')
            ->with('success', 'User status updated successfully');
    }
}
