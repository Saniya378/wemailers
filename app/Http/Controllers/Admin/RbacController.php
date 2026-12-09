<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Contracts\View\View;

class RbacController extends Controller
{
    public function roles(): View
    {
        $roles = Role::query()->with(['permissions', 'users'])->orderBy('id')->get();
        $permissions = Permission::query()->orderBy('module')->orderBy('id')->get()->groupBy('module');

        return view('admin.security.roles', [
            'roles' => $roles,
            'permissionsByModule' => $permissions,
        ]);
    }

    public function auditLogs(): View
    {
        $logs = AuditLog::query()->with('user')->latest('created_at')->paginate(20);

        return view('admin.security.audit-logs', [
            'logs' => $logs,
        ]);
    }
}
