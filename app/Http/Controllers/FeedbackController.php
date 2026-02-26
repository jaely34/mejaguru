<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi Input
        $validated = $request->validate([
            'email' => 'required|email',
            'category' => 'required|in:ide_fitur,lapor_bug,lainnya',
            'satisfaction' => 'required',
            'content' => 'required|min:10',
        ]);

        // 2. Simpan ke Database
        Feedback::create([
            'email' => $validated['email'],
            'category' => $validated['category'],
            'satisfaction' => $validated['satisfaction'],
            'content' => $validated['content'],
            'status' => 'tahap_diskusi', // Status default
            'upvotes' => 0
        ]);

        // 3. Kembali ke halaman dengan pesan sukses
        return back()->with('success', 'Terima kasih! Masukan Anda sangat berharga bagi kami.');
    }
}
