<?php
namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index()
    {
        $events = auth()->user()->managedEvents()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.events.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date_time' => 'required|date|after:now',
            'location' => 'required|string',
            'capacity' => 'required|integer|min:1',
            'category_id' => 'required|exists:categories,id',
            'banner' => 'required|image|max:2048',
        ]);

        if ($request->hasFile('banner')) {
            $extension = $request->file('banner')->getClientOriginalExtension();
            $obfuscatedName = Str::random(40) . '.' . $extension;
            $path = $request->file('banner')->storeAs('banners', $obfuscatedName, 'public');
            $validated['banner_path'] = $path;
        }

        auth()->user()->managedEvents()->create($validated);

        return redirect()->route('admin.events.index')->with('success', 'Evento publicado com sucesso.');
    }

    public function edit(Event $event)
    {
        if ($event->user_id !== auth()->id()) {
            abort(403, 'Acesso negado: Este evento pertence a outro organizador.');
        }

        $categories = Category::all();
        return view('admin.events.edit', compact('event', 'categories'));
    }

    public function update(Request $request, Event $event)
    {
        if ($event->user_id !== auth()->id()) {
            abort(403, 'Acesso negado.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date_time' => 'required|date|after:now',
            'location' => 'required|string',
            'capacity' => 'required|integer|min:1',
            'category_id' => 'required|exists:categories,id',
            'banner' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('banner')) {
            if ($event->banner_path) {
                Storage::disk('public')->delete($event->banner_path);
            }
            $extension = $request->file('banner')->getClientOriginalExtension();
            $obfuscatedName = Str::random(40) . '.' . $extension;
            $path = $request->file('banner')->storeAs('banners', $obfuscatedName, 'public');
            $validated['banner_path'] = $path;
        }

        $event->update($validated);

        return redirect()->route('admin.events.index')->with('success', 'Evento atualizado.');
    }

    public function destroy(Event $event)
    {
        if ($event->user_id !== auth()->id()) {
            abort(403);
        }

        if ($event->attendees()->exists()) {
            return back()->with('error', 'Não é possível excluir eventos que possuem participantes.');
        }

        if ($event->banner_path) {
            Storage::disk('public')->delete($event->banner_path);
        }

        $event->delete();
        return redirect()->route('admin.events.index')->with('success', 'Evento removido.');
    }
}