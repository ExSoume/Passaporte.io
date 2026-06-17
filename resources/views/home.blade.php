@extends('layouts/app')
@section('content')

<div class="flex gap-2 mb-8 overflow-x-auto py-2 no-scrollbar">
    <a href="{{ route('home') }}" class="btn btn-sm rounded-full {{ !request('category_id') ? 'btn-primary' : 'btn-outline border-base-300' }}">Todos</a>
    @foreach($categories as $cat)
        <a href="{{ route('home', ['category_id' => $cat->id]) }}" class="btn btn-sm rounded-full {{ request('category_id') == $cat->id ? 'btn-primary' : 'btn-outline border-base-300' }}">{{ $cat->name }}</a>
    @endforeach
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($events as $event)
        <div class="card bg-base-100 shadow-lg border border-base-300 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition duration-200">
            <figure class="relative h-48 w-full bg-base-300">
                <img src="{{ asset('storage/' . $event->banner_path) }}" class="w-full h-full object-cover" alt="Banner">
                <div class="absolute top-3 left-3">
                    <span class="badge badge-secondary font-semibold text-xs py-2 shadow-sm">{{ $event->category->name }}</span>
                </div>
            </figure>
            <div class="card-body p-6 justify-between">
                <div>
                    <h2 class="card-title text-xl font-bold tracking-tight mb-2 text-base-content">{{ $event->title }}</h2>
                    <div class="space-y-1 text-sm text-base-content/70">
                        <p class="flex items-center gap-2">📅 {{ date('d/m/Y H:i', strtotime($event->date_time)) }}</p>
                        <p class="flex items-center gap-2 truncate">📍 {{ $event->location }}</p>
                    </div>
                </div>
                <div class="card-actions mt-5 border-t border-base-300 pt-4">
                    <a href="{{ route('events.show', $event->id) }}" class="btn btn-primary btn-sm btn-block">Ver Detalhes</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-3 card bg-base-100 border border-base-300 p-12 text-center">
            <p class="text-base-content/60 font-medium text-lg">Nenhum evento localizado para esta categoria.</p>
        </div>
    @endforelse
</div>
@endsection