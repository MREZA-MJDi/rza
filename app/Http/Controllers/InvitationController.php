<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InvitationController extends Controller
{
    public function index(Request $request)
    {
        $invitations = $request->user()->invitations()->withCount('responses')->with('responses')->latest()->paginate(12);

        return view('invitations.index', compact('invitations'));
    }

    public function create()
    {
        return view('invitations.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'event_type' => ['required', 'in:birthday,wedding,party,gathering,other'],
            'title' => ['required', 'string', 'max:160'],
            'host_name' => ['required', 'string', 'max:120'],
            'event_at' => ['required', 'date', 'after:now'],
            'venue' => ['nullable', 'string', 'max:180'],
            'map_url' => ['nullable', 'url', 'max:500'],
            'message' => ['nullable', 'string', 'max:2000'],
            'theme' => ['required', 'in:midnight,ivory,rose'],
            'rsvp_deadline' => ['nullable', 'date', 'before_or_equal:event_at'],
        ]);

        do {
            $slug = Str::lower(Str::random(10));
        } while (Invitation::where('slug', $slug)->exists());

        $invitation = $request->user()->invitations()->create($data + [
            'slug' => $slug,
            'is_published' => true,
        ]);

        return redirect()->route('invitations.show', $invitation->slug)
            ->with('success', app()->isLocale('fa') ? 'دعوت‌نامه منتشر شد؛ لینک اختصاصی آماده است.' : 'Your invitation is published and ready to share.');
    }

    public function show(string $slug)
    {
        $invitation = Invitation::where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('invitations.show', compact('invitation'));
    }

    public function respond(Request $request, string $slug)
    {
        $invitation = Invitation::where('slug', $slug)->where('is_published', true)->firstOrFail();
        abort_if($invitation->rsvp_deadline && now()->gt($invitation->rsvp_deadline), 410);

        $data = $request->validate([
            'guest_name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'response' => ['required', 'in:yes,no,maybe'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:20'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $invitation->responses()->create($data);

        return back()->with('success', app()->isLocale('fa') ? 'پاسخت ثبت شد. ممنون!' : 'Your response has been saved. Thank you!');
    }
}
