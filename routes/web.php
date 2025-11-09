<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\FormEntryController;
use App\Http\Controllers\FormFieldController;
use App\Http\Controllers\FormPermissionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login')->middleware('guest');

Route::post('/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended('/dashboard');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
})->middleware('guest');

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->name('logout')->middleware('auth');

// Registration disabled - users can only be created by admins or users with permission
// Route::get('/register', function () {
//     return view('auth.register');
// })->name('register')->middleware('guest');

// Route::post('/register', function (\Illuminate\Http\Request $request) {
//     $validated = $request->validate([
//         'name' => 'required|string|max:255',
//         'email' => 'required|string|email|max:255|unique:users',
//         'password' => 'required|string|min:8|confirmed',
//     ]);

//     $user = \App\Models\User::create([
//         'name' => $validated['name'],
//         'email' => $validated['email'],
//         'password' => bcrypt($validated['password']),
//         'role' => 'user',
//     ]);

//     Auth::login($user);

//     return redirect('/dashboard');
// })->middleware('guest');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('forms.index');
    })->name('dashboard');

    // Forms
    Route::resource('forms', FormController::class);
    Route::post('forms/{form}/toggle-pause', [FormController::class, 'togglePause'])->name('forms.toggle-pause');

    // Form Fields
    Route::post('forms/{form}/fields', [FormFieldController::class, 'store'])->name('form-fields.store');
    Route::put('forms/{form}/fields/{field}', [FormFieldController::class, 'update'])->name('form-fields.update');
    Route::delete('forms/{form}/fields/{field}', [FormFieldController::class, 'destroy'])->name('form-fields.destroy');

    // Form Entries (Spreadsheet Data)
    Route::get('forms/{form}/entries', [FormEntryController::class, 'index'])->name('form-entries.index');
    Route::post('forms/{form}/entries', [FormEntryController::class, 'store'])->name('form-entries.store');
    Route::put('forms/{form}/entries/{entry}', [FormEntryController::class, 'update'])->name('form-entries.update');
    Route::put('forms/{form}/entries/{entry}/cell', [FormEntryController::class, 'updateCell'])->name('form-entries.update-cell');
    Route::delete('forms/{form}/entries/{entry}', [FormEntryController::class, 'destroy'])->name('form-entries.destroy');

    // Form Permissions
    Route::get('forms/{form}/permissions', [FormPermissionController::class, 'index'])->name('form-permissions.index');
    Route::post('forms/{form}/permissions', [FormPermissionController::class, 'store'])->name('form-permissions.store');
    Route::put('forms/{form}/permissions/{permission}', [FormPermissionController::class, 'update'])->name('form-permissions.update');
    Route::delete('forms/{form}/permissions/{permission}', [FormPermissionController::class, 'destroy'])->name('form-permissions.destroy');

    // Activity Logs
    Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('forms/{form}/activity-logs', [ActivityLogController::class, 'show'])->name('activity-logs.show');
    
    // Admin Users Management (admin or users with permission)
    Route::get('admin/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('admin/users/create', [UserController::class, 'create'])->name('admin.users.create');
    Route::post('admin/users', [UserController::class, 'store'])->name('admin.users.store');
    Route::get('admin/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('admin/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
    Route::put('admin/users/{user}/role', [UserController::class, 'updateRole'])->name('admin.users.update-role');
    Route::put('admin/users/{user}/create-permission', [UserController::class, 'updateCreatePermission'])->name('admin.users.update-create-permission');
    Route::put('admin/users/{user}/create-users-permission', [UserController::class, 'updateCreateUsersPermission'])->name('admin.users.update-create-users-permission');
    
    // Profile
    Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});

Route::get('/', function () {
    return redirect()->route('login');
});
