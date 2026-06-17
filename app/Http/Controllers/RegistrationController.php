<?php
namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    public function index()
    {
        $tickets = auth()->user()->belongsToMany(Event::class)->withPivot('ticket_code', 'status')->paginate(10);
        return view('tickets.index', compact('tickets'));
    }

    public function store(Event $event)
    {
        $user = auth()->user();

        if ($event->attendees()->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'Você já está inscrito neste evento.');
        }

        if ($event->attendees()->count() >= $event->capacity) {
            return back()->with('error', 'Vagas Esgotadas!');
        }

        DB::transaction(function () use ($event, $user) {
            $event->attendees()->attach($user->id, [
                'ticket_code' => 'PASS-' . strtoupper(Str::random(10)),
                'status' => 'Confirmada',
                'created_at' => now(),
                'updated_at' => now()
            ]);
        });

        return back()->with('success', 'Inscrição realizada com sucesso!');
    }

    public function destroy(Event $event)
    {
        $event->attendees()->detach(auth()->user()->id);
        return back()->with('success', 'Sua inscrição foi cancelada.');
    }
}