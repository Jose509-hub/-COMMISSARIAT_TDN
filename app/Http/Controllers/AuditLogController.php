<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AuditLog;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('user.personnel')->latest('created_at');

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('modele')) {
            $query->where('modele_cible', $request->modele);
        }

        $logs = $query->paginate(20)->withQueryString();

        return view('audit.index', compact('logs'));
    }
}
