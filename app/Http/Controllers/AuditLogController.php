<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::query()->latest();

        // Filter aktivitas
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter modul
        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        // Filter tanggal
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // Pencarian
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('user_name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('record_id', 'like', "%{$search}%");
            });
        }

        // Pagination
        $logs = $query->paginate(10)->withQueryString();

        // Statistik aktivitas
        $totalLogs = AuditLog::count();

        $totalCreate = AuditLog::where('action', 'CREATE')->count();

        $totalUpdate = AuditLog::where('action', 'UPDATE')->count();

        $totalDelete = AuditLog::where('action', 'DELETE')->count();

        return view('audit-logs.index', compact(
            'logs',
            'totalLogs',
            'totalCreate',
            'totalUpdate',
            'totalDelete'
        ));
    }
}
