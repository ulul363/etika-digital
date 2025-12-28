<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index()
    {
        $data = Consultation::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('consultations.index', compact('data'));
    }

    public function create()
    {
        return view('consultations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required|string'
        ]);

        Consultation::create([
            'user_id' => auth()->id(),
            'question' => $request->question,
            'status' => 'pending',
        ]);

        return redirect()->route('consultation.index')
            ->with('success', 'Konsultasi dikirim.');
    }

    public function show($id)
    {
        $consultation = Consultation::findOrFail($id);

        if ($consultation->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        return view('consultations.show', compact('consultation'));
    }

    public function destroy($id)
    {
        $consultation = Consultation::findOrFail($id);

        if ($consultation->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $consultation->delete();

        return back()->with('success', 'Konsultasi dihapus.');
    }
}
