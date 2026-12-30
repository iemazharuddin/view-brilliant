<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display all registered users.
     */
    public function index()
    {
        $users = User::latest()->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Customer accounts are created through registration.
     */
    public function create()
    {
        return redirect()
            ->route('admin.users.index')
            ->with('error', 'Customers can register through the website.');
    }

    /**
     * Do not create customers from this action.
     */
    public function store(Request $request)
    {
        return redirect()
            ->route('admin.users.index')
            ->with('error', 'Customers can register through the website.');
    }

    /**
     * Display customer details.
     */
    public function show(string $id)
    {
        $user = User::with('orders')->findOrFail($id);

        return view('admin.users.show', compact('user'));
    }

    /**
     * Show edit customer form.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);

        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update customer details.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        $user->update($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Customer updated successfully!');
    }

    /**
     * Delete customer account.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        // Keep orders and remove only the customer account.
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Customer account deleted successfully!');
    }
}
