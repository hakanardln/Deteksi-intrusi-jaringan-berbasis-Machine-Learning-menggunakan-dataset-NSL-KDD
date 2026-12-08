<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    public function index(Request $request)
    {
        $query = Alert::with(['analyst', 'predictionLog.user']);

        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $alerts = $query->latest()->paginate(15)->withQueryString();

        return view('alerts.index', compact('alerts'));
    }

    public function updateStatus(Request $request, Alert $alert)
    {
        $request->validate([
            'status' => 'required|in:New,Investigating,Resolved',
            'analyst_notes' => 'nullable|string|max:2000',
        ]);

        $alert->update([
            'status' => $request->status,
            'assigned_to' => $request->user()->id,
            'analyst_notes' => $request->has('analyst_notes') ? $request->analyst_notes : $alert->analyst_notes,
        ]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'alert' => $alert->load('analyst')]);
        }

        return back()->with('success', "Status alert {$alert->alert_code} diperbarui menjadi {$request->status} oleh {$request->user()->name}.");
    }

    public function destroy(Alert $alert)
    {
        $alert->delete();

        return back()->with('success', 'Alert berhasil dihapus.');
    }

    public function clearAll()
    {
        Alert::query()->delete();

        return back()->with('success', 'Semua riwayat alert telah dibersihkan oleh Lead SOC.');
    }
}

