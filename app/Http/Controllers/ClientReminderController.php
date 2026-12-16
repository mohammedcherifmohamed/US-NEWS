<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ClientReminder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ClientReminderController extends Controller
{
    public function store(Request $request, Client $client): RedirectResponse
    {
        $validated = $request->validate([
            'remind_at' => ['required', 'date'],
            'note' => ['required', 'string', 'max:255'],
        ], [
            'remind_at.required' => 'La date de rappel est requise.',
            'note.required' => 'Une courte note est requise.',
        ]);

        $client->reminders()->create([
            'user_id' => $request->user()->id,
            'remind_at' => $validated['remind_at'],
            'note' => $validated['note'],
        ]);

        return redirect()->route('clients.show', $client)
            ->with('success', 'Rappel de relance enregistré.');
    }

    public function markDone(ClientReminder $reminder): RedirectResponse
    {
        $reminder->update([
            'is_done' => true,
            'done_at' => now(),
        ]);

        return back()->with('success', 'Rappel marqué comme traité.');
    }
}
