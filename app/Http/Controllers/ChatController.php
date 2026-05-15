<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class ChatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Chat/Index', [
            // Mengambil pesan yang sudah ada di database
            'messages' => \App\Models\Message::with('user')
                ->where('user_id', Auth::id())
                ->orWhere('receiver_id', Auth::id())
                ->oldest()
                ->get(),
            'authUser' => Auth::user(),
            'receiver_id' => \App\Models\Message::with('user')
                ->Where('receiver_id', Auth::id())->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Log::info('Step 1: Mencapai Controller');
        $userId = $request->user()->id;
        $message = \App\Models\Message::create([
            'user_id' => $userId,
            'receiver_id' => $request->receiver_id,
            'message' => $request->message
        ]);
        $message->load('user');
        Log::info('Step 2: Message berhasil dibuat dengan ID: ' . $message->id);
        broadcast(new MessageSent($message))->toOthers();
        Log::info('Step 3: Baris broadcast sudah dilewati');
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
