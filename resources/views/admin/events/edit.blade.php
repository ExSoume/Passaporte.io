@extends('layouts/app')
@section('content')
<div class="max-w-2xl mx-auto card bg-base-100 shadow-xl border border-base-300 p-6 sm:p-10">
    <h2 class="text-2xl font-black text-base-content tracking-tight mb-2">Editar Evento</h2>
    <p class="text-sm opacity-60 mb-6">Modifique as informações necessárias para atualizar os dados do evento</p>
    
    <form action="{{ route('admin.events.update', $event->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf 
        @method('PUT')
        
        <div class="form-control">
            <label class="label"><span class="label-text font-semibold">Título do Evento</span></label>
            <input type="text" name="title" value="{{ $event->title }}" class="input input-bordered focus:input-primary w-full" required />
        </div>
        
        <div class="form-control">
            <label class="label"><span class="label-text font-semibold">Categoria</span></label>
            <select name="category_id" class="select select-bordered focus:select-primary w-full" required>
                @foreach($categories as $cat) 
                    <option value="{{ $cat->id }}" {{ $event->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option> 
                @endforeach
            </select>
        </div>
        
        <div class="form-control">
            <label class="label"><span class="label-text font-semibold">Descrição Geral</span></label>
            <textarea name="description" class="textarea textarea-bordered focus:textarea-primary h-28 leading-relaxed" required>{{ $event->description }}</textarea>
        </div>
        
        <!-- O erro estava aqui: Grid aberto e devidamente isolado -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="form-control">
                <label class="label"><span class="label-text font-semibold">Data/Hora de Início</span></label>
                <input type="datetime-local" name="date_time" value="{{ date('Y-m-d\TH:i', strtotime($event->date_time)) }}" class="input input-bordered focus:input-primary" required />
                @error('date_time') <span class="text-error text-xs mt-1 font-medium">{{ $message }}</span> @enderror
            </div>
            <div class="form-control">
                <label class="label"><span class="label-text font-semibold">Capacidade Máxima</span></label>
                <input type="number" name="capacity" value="{{ $event->capacity }}" min="1" class="input input-bordered focus:input-primary" required />
            </div>
        </div> <!-- Tag de fechamento corrigida -->
        
        <div class="form-control">
            <label class="label"><span class="label-text font-semibold">Localização Física (ou Link se Online)</span></label>
            <input type="text" name="location" value="{{ $event->location }}" class="input input-bordered focus:input-primary" required />
        </div>
        
        <div class="form-control">
            <label class="label"><span class="label-text font-semibold">Atualizar Banner Promocional <span class="opacity-50 text-xs">(Opcional - Max 2MB)</span></span></label>
            <input type="file" name="banner" class="file-input file-input-bordered w-full focus:file-input-primary" />
            @error('banner') <span class="text-error text-xs mt-1 font-medium">{{ $message }}</span> @enderror
        </div>
        
        <div class="flex justify-end gap-3 mt-8 border-t border-base-300 pt-5">
            <a href="{{ route('admin.events.index') }}" class="btn btn-ghost">Cancelar</a>
            <button type="submit" class="btn btn-primary px-6 font-bold">Atualizar Evento</button>
        </div>
    </form>
</div>
@endsection