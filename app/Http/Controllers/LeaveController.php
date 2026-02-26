<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
    // Create Request (Mengajukan Cuti)
    public function store(Request $request)
    {
        $request->validate([
            'reason' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $leave = Leave::create([
            'user_id' => Auth::id(), // Ambil ID user yang sedang login
            'reason' => $request->reason,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        return response()->json(['message' => 'Leave requested successfully', 'data' => $leave], 201);
    }

    // View Requests (Melihat daftar cuti)
    public function index()
    {
        $user = Auth::user();

        // Jika admin, bisa lihat semua. Jika employee, cuma lihat miliknya sendiri.
        if ($user->role === 'admin') {
            $leaves = Leave::with('user')->get();
        } else {
            $leaves = Leave::where('user_id', $user->id)->get();
        }

        return response()->json($leaves);
    }
}
