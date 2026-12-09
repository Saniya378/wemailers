<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Models\AuditLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->with('role')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.users.index', [
            'users' => $users,
        ]);
    }

    public function create(): View
    {
        return view('admin.users.form', [
            'user' => new User(['is_active' => true]),
            'roles' => Role::query()->orderBy('id')->get(),
            'isEdit' => false,
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
            'password' => $validated['password'],
            'is_active' => $request->boolean('is_active'),
            'email_verified_at' => now(),
        ]);

        AuditLog::record('user.created', $user, ['email' => $user->email]);

        return redirect()
            ->route('admin.users.index')
            ->with('admin_success', 'User account created.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', [
            'user' => $user,
            'roles' => Role::query()->orderBy('id')->get(),
            'isEdit' => true,
        ]);
    }

    public function update(StoreUserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
            'is_active' => $request->boolean('is_active'),
        ];

        if (! empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $user->update($data);
        AuditLog::record('user.updated', $user, ['email' => $user->email]);

        return redirect()
            ->route('admin.users.index')
            ->with('admin_success', 'User account updated.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return redirect()
                ->route('admin.users.index')
                ->withErrors(['user' => 'You cannot delete your own active account.']);
        }

        AuditLog::record('user.deleted', $user, ['email' => $user->email]);
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('admin_success', 'User account deleted.');
    }
}
