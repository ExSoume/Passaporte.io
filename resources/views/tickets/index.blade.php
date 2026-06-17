@extends('layouts/app')
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-black tracking-tight text-base-content">Meus Ingressos</h1>
    <p class="text-sm opacity-60">Confira suas inscrições confirmadas e códigos de acesso</p>
</div>

<div class="overflow-x-auto card bg-base-100 shadow-md border border-base-300">
    <table class="table table-zebra w-full">
        <thead>
            <tr class="bg-base-200 text-sm">
                <th>Evento</th>
                <th>Data da Atividade</th>
                <th>Código do Voucher</th>
                <th>Status</th>
                <th class="text-right">Ações</th>
            </tr>
        </thead>
        <tbody class="text-sm">
            @forelse($tickets as $ticket)
                <tr class="hover">
                    <td><span class="font-bold text-base-content">{{ $ticket->title }}</span></td>
                    <td>{{ date('d/m/Y H:i', strtotime($ticket->date_time)) }}</td>
                    <td>
                        <span class="font-mono text-xs bg-neutral text-neutral-content font-bold px-2.5 py-1 rounded-md tracking-wider border border-base-300">
                            {{ $ticket->pivot->ticket_code ?? 'PENDENTE' }}
                        </span>
                    </td>
                    <td><div class="badge badge-success font-semibold text-xs py-2 shadow-sm uppercase">{{ $ticket->pivot->status }}</div></td>
                    <td class="text-right">
                        <form action="{{ route('events.cancel', $ticket->id) }}" method="POST" onsubmit="return confirm('Deseja cancelar sua inscrição?');">
                            @csrf @method('DELETE')
                            <button class="btn btn-error btn-outline btn-xs font-semibold">Cancelar Inscrição</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-8 opacity-60">Você ainda não se inscreveu em nenhum evento.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $tickets->links() }}</div>
@endsection