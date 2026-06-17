@extends('layouts/app')
@section('content')
<div class="card lg:card-side bg-base-100 shadow-xl max-w-5xl mx-auto border border-base-300 overflow-hidden">
    <figure class="lg:w-1/2 min-h-[320px] bg-base-300 relative">
        <img src="{{ asset('storage/' . $event->banner_path) }}" class="w-full h-full object-cover" alt="Banner">
    </figure>
    
    <div class="card-body lg:w-1/2 p-6 sm:p-10 justify-between">
        <div class="space-y-5">
            <div>
                <span class="badge badge-primary font-bold tracking-wide text-xs mb-3">{{ $event->category->name }}</span>
                <h2 class="text-3xl font-black text-base-content tracking-tight leading-none mb-2">{{ $event->title }}</h2>
                <p class="text-sm opacity-60">Organizado por: <span class="font-bold text-base-content">{{ $event->owner->name ?? 'Organizador' }}</span></p>
            </div>
            
            <div class="divider my-0"></div>
            
            <p class="whitespace-pre-line text-base-content/80 text-base leading-relaxed font-normal">
                {{ $event->description }}
            </p>
            
            <div class="bg-base-200 p-4 rounded-xl border border-base-300 space-y-2 text-sm text-base-content/80">
                <p class="flex items-center gap-2"><strong>📅 Data/Hora:</strong> {{ date('d/m/Y \à\s H:i', strtotime($event->date_time)) }}</p>
                <p class="flex items-center gap-2"><strong>📍 Localização:</strong> {{ $event->location }}</p>
                <p class="flex items-center gap-2"><strong>🎟️ Ingressos:</strong> 
                    <span class="badge badge-neutral font-mono">
                        {{ $event->capacity - $event->attendees()->count() }} / {{ $event->capacity }} disponíveis
                    </span>
                </p>
            </div>
        </div>

        <div class="card-actions mt-8">
            @auth
                @if(auth()->user()->role === 'Participante')
                    @if($event->attendees()->where('user_id', auth()->id())->exists())
                        <form action="{{ route('events.cancel', $event->id) }}" method="POST" class="w-full" onsubmit="return confirm('Deseja cancelar sua inscrição?');">
                            @csrf @method('DELETE')
                            <button class="btn btn-error btn-block font-bold">Cancelar Minha Inscrição</button>
                        </form>
                    @elseif($event->capacity - $event->attendees()->count() <= 0)
                        <button class="btn btn-disabled btn-block" disabled>Vagas Esgotadas</button>
                    @else
                        <form action="{{ route('events.register', $event->id) }}" method="POST" class="w-full">
                            @csrf
                            <button class="btn btn-primary btn-block font-bold">Garantir Minha Vaga</button>
                        </form>
                    @endif
                @else
                    <button class="btn btn-neutral btn-block cursor-not-allowed" disabled>Inscrição Restrita a Participantes</button>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-secondary btn-block font-bold">Faça login para se inscrever</a>
            @endauth
        </div>
    </div>
</div>
@endsection