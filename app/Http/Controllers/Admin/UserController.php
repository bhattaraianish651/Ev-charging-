<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Station;
use App\Models\User;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //

    
    
   
    public function index()
    {
        $users = User::with('station')->where('usertype', 'user')->get();
        return view('admin.users.index', compact('users'));
    }

    // Show single user details
    public function show($id)
    {
        $user = User::with('station')->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    // Toggle user status
    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        $user->status = $user->status === 'active' ? 'blocked' : 'active';
        $user->save();

        return redirect()->back()->with('success', 'User status updated successfully!');
    }

    // Delete user
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'User deleted successfully!');
    }

    // Edit user form
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $stations = Station::all();
        return view('admin.users.edit', compact('user', 'stations'));
    }

    // Update user info
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'station_id' => 'nullable|exists:stations,id',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'station_id' => $request->station_id,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User info updated successfully!');
    }
}