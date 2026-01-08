<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index');
    }
    
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }
    
    public function update(Request $request, User $user)
    {
        // Logika update
        return back();
    }
    
    public function destroy(User $user)
    {
        // Logika destroy
        return back();
    }
}