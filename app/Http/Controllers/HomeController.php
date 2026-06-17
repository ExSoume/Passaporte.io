<?php
namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with(['category', 'owner']);

        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $events = $query->orderBy('date_time', 'asc')->get();
        $categories = Category::all();

        return view('home', compact('events', 'categories'));
    }

    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }
}