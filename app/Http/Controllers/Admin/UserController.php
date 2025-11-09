<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        // Check if user is admin or has permission to create users
        if (!Auth::user()->isAdmin() && !Auth::user()->canCreateUsers()) {
            abort(403, 'You do not have permission to access this page');
        }
        
        $users = User::withCount(['forms', 'entries', 'formPermissions'])->latest()->get();
        
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        // Check if user is admin or has permission to create users
        if (!Auth::user()->isAdmin() && !Auth::user()->canCreateUsers()) {
            abort(403, 'You do not have permission to create users');
        }
        
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        // Check if user is admin or has permission to create users
        if (!Auth::user()->isAdmin() && !Auth::user()->canCreateUsers()) {
            return back()->withErrors(['permission' => 'You do not have permission to create users']);
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,user',
            'can_create_forms' => 'nullable|boolean',
            'can_create_users' => 'nullable|boolean',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'can_create_forms' => $request->has('can_create_forms') ? (bool)$request->can_create_forms : false,
            'can_create_users' => $request->has('can_create_users') ? (bool)$request->can_create_users : false,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully!');
    }

    public function edit(User $user)
    {
        // Check if user is admin or has permission to create users
        if (!Auth::user()->isAdmin() && !Auth::user()->canCreateUsers()) {
            abort(403, 'You do not have permission to edit users');
        }
        
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        // Check if user is admin or has permission to create users
        if (!Auth::user()->isAdmin() && !Auth::user()->canCreateUsers()) {
            return back()->withErrors(['permission' => 'You do not have permission to update users']);
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:admin,user',
            'can_create_forms' => 'nullable|boolean',
            'can_create_users' => 'nullable|boolean',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        
        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }
        
        $user->can_create_forms = $request->has('can_create_forms') ? (bool)$request->can_create_forms : false;
        $user->can_create_users = $request->has('can_create_users') ? (bool)$request->can_create_users : false;
        
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully!');
    }

    public function updateRole(Request $request, User $user)
    {
        if (!Auth::user()->isAdmin()) {
            return response()->json(['error' => 'Only admins can change user roles'], 403);
        }
        
        $request->validate([
            'role' => 'required|in:admin,user'
        ]);
        
        $user->role = $request->role;
        $user->save();
        
        return response()->json(['success' => true, 'user' => $user]);
    }

    public function updateCreatePermission(Request $request, User $user)
    {
        if (!Auth::user()->isAdmin()) {
            return response()->json(['error' => 'Only admins can change permissions'], 403);
        }
        
        // Validate input - accept boolean, integer (0/1), or string ("0"/"1")
        $request->validate([
            'can_create_forms' => 'required'
        ]);
        
        // Handle boolean conversion - can be string "1"/"0", integer 1/0, or boolean true/false
        $canCreate = $request->input('can_create_forms');
        
        // Convert to boolean - handle string "1"/"0", integer 1/0, or boolean
        if (is_string($canCreate)) {
            $canCreate = in_array(strtolower($canCreate), ['1', 'true', 'yes', 'on']) || (int)$canCreate === 1;
        } elseif (is_int($canCreate)) {
            $canCreate = $canCreate === 1;
        } else {
            $canCreate = (bool) $canCreate;
        }
        
        try {
            $user->can_create_forms = $canCreate;
            $user->save();
            
            return response()->json([
                'success' => true, 
                'user' => $user->fresh(),
                'message' => $canCreate ? 'User can now create forms' : 'User can no longer create forms'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to update permission: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateCreateUsersPermission(Request $request, User $user)
    {
        if (!Auth::user()->isAdmin()) {
            return response()->json(['error' => 'Only admins can change user creation permissions'], 403);
        }
        
        // Validate input
        $request->validate([
            'can_create_users' => 'required'
        ]);
        
        // Handle boolean conversion
        $canCreate = $request->input('can_create_users');
        
        if (is_string($canCreate)) {
            $canCreate = in_array(strtolower($canCreate), ['1', 'true', 'yes', 'on']) || (int)$canCreate === 1;
        } elseif (is_int($canCreate)) {
            $canCreate = $canCreate === 1;
        } else {
            $canCreate = (bool) $canCreate;
        }
        
        try {
            $user->can_create_users = $canCreate;
            $user->save();
            
            return response()->json([
                'success' => true, 
                'user' => $user->fresh(),
                'message' => $canCreate ? 'User can now create users' : 'User can no longer create users'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to update permission: ' . $e->getMessage()
            ], 500);
        }
    }
}
