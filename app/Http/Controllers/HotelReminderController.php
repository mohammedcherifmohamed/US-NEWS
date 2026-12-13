<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\HotelReminder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HotelReminderController extends Controller
{
    public function store(Request $request, Hotel $hotel): RedirectResponse
    {
        $validated = $request->validate([
            'remind_at' => ['required', 'date'],
            'note' => ['required', 'string', 'max:255'],
        ], [
            'remind_at.required' => 'La date de rappel est requise.',
            'note.required' => 'Une courte note est requise.',
        ]);

        $hotel->reminders()->create([
            'user_id' => $request->user()->id,
            'remind_at' => $validated['remind_at'],
            'note' => $validated['note'],
        ]);

        return redirect()->route('hotels.show', $hotel)
            ->with('success', 'Rappel de relance enregistré.');
    }

    public function markDone(HotelReminder $reminder): RedirectResponse
    {
        $reminder->update([
            'is_done' => true,
            'done_at' => now(),
        ]);

        return back()->with('success', 'Rappel marqué comme traité.');
    }
}
