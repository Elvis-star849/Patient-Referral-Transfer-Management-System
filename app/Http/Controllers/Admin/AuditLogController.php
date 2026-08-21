<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Support\Permissions;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->can(Permissions::AUDIT_VIEW), 403);

        $logs = AuditLog::query()
            ->with('user')
            ->when($request->q, fn ($q, $term) => $q->where('description', 'like', "%{$term}%"))
            ->latest()
            ->paginate(40)
            ->withQueryString();

        return view('admin.audit-logs.index', compact('logs'));
    }
}
