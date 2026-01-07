<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use Illuminate\Http\Request;
use App\Models\User;
use Chatify\Facades\ChatifyMessenger as Chatify;

class ConsultationController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $data = Consultation::latest()->paginate(10);

        } elseif ($user->role === 'konsultan') {
            $data = Consultation::whereNull('konsultan_id') // bisa diambil
                ->orWhere('konsultan_id', $user->id)  // sudah diambil sendiri
                ->latest()
                ->paginate(10);

        } else { // user
            $data = Consultation::where('user_id', $user->id)
                ->latest()
                ->paginate(10);
        }

        return view('consultations.index', compact('data'));
    }

    public function create()
    {
        return view('consultations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required|string',
        ]);

        $consultation = Consultation::create([
            'user_id' => auth()->id(),
            'question' => $request->question,
            'status' => 'pending',
        ]);

        $konsultan = User::where('role', 'konsultan')->inRandomOrder()->first();

        if ($konsultan) {
            // 3️⃣ Auto buat chat
            Chatify::newMessage([
                'from_id' => auth()->id(),
                'to_id' => $konsultan->id,
                'body' => "Halo, saya ingin konsultasi:\n\n" . $request->question,
                'attachment' => null,
                'type' => 'text',
                'seen' => 0,
            ]);
        }

        // 4️⃣ Redirect langsung ke chat
        return redirect('/chatify')
            ->with('success', 'Konsultasi berhasil dikirim. Silakan lanjutkan di chat.');
    }

    public function show($id)
    {
        $consultation = Consultation::findOrFail($id);

        if ($consultation->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403);
        }

        return view('consultations.show', compact('consultation'));
    }

    public function destroy($id)
    {
        $consultation = Consultation::findOrFail($id);

        if ($consultation->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403);
        }

        $consultation->delete();

        return back()->with('success', 'Konsultasi dihapus.');
    }

    public function take($id)
    {
        $consultation = Consultation::findOrFail($id);

        // Pastikan hanya konsultan yang bisa ambil
        if (auth()->user()->role !== 'konsultan') {
            abort(403);
        }

        // Update konsultan_id
        $consultation->update([
            'konsultan_id' => auth()->id(),
            'status' => 'pending', // tetap pending sampai dijawab
        ]);

        // Kirim chat notifikasi ke konsultan via Chatify (opsional)
        Chatify::newMessage([
            'from_id' => $consultation->user_id,
            'to_id' => auth()->id(),
            'body' => "Konsultasi baru telah diambil oleh " . auth()->user()->name,
            'attachment' => null,
            'type' => 'text',
            'seen' => 0,
        ]);

        return redirect()->back()->with('success', 'Konsultasi berhasil diambil.');
    }

    /**
     * Konsultan menjawab konsultasi
     */
    public function answer(Request $request, $id)
    {
        $request->validate([
            'answer' => 'required|string',
        ]);

        $consultation = Consultation::findOrFail($id);

        // Pastikan hanya konsultan yang assigned bisa jawab
        if ($consultation->konsultan_id !== auth()->id()) {
            abort(403);
        }

        $consultation->update([
            'answer' => $request->answer,
            'status' => 'done',
        ]);

        // Kirim chat notifikasi ke user via Chatify (opsional)
        Chatify::newMessage([
            'from_id' => auth()->id(),
            'to_id' => $consultation->user_id,
            'body' => "Konsultasi Anda telah dijawab:\n\n" . $request->answer,
            'attachment' => null,
            'type' => 'text',
            'seen' => 0,
        ]);

        return redirect()->back()->with('success', 'Konsultasi berhasil dijawab.');
    }
}
