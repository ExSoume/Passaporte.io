@extends('layouts/app')
@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-black tracking-tight text-base-content">Gerenciar Eventos</h1>
        <p class="text-sm opacity-60">Acompanhe as vagas e atualizações dos seus eventos criados</p>
    </div>
    <a href="{{ route('admin.events.create') }}" class="btn btn-primary font-bold">Criar Novo Evento</a>
</div>

<div class="overflow-x-auto card bg-base-100 shadow-md border border-base-300">
    <table class="table table-zebra w-full">
        <thead>
            <tr class="bg-base-200 text-sm">
                <th>Título</th>
                <th>Data/Hora</th>
                <th>Vagas Ocupadas</th>
                <th class="text-right">Ações</th>
            </tr>
        </thead>
        <tbody class="text-sm">
            @forelse($events as $event)
                <tr class="hover">
                    <td><span class="font-bold text-base-content">{{ $event->title }}</span></td>
                    <td>{{ date('d/m/Y H:i', strtotime($event->date_time)) }}</td>
                    <td>
                        <div class="flex items-center gap-2">
                            <span class="font-semibold">{{ $event->attendees()->count() }} / {{ $event->capacity }}</span>
                            <progress class="progress progress-primary w-20" value="{{ $event->attendees()->count() }}" max="{{ $event->capacity }}"></progress>
                        </div>
                    </td>
                    <td class="text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.events.edit', $event->id) }}" class="btn btn-warning btn-xs font-semibold">Editar</a>
                            <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Deseja realmente deletar este evento?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-error btn-xs font-semibold btn-outline">Excluir</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-8 opacity-60">Você ainda não publicou nenhum evento.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $events->links() }}</div>
@endsection