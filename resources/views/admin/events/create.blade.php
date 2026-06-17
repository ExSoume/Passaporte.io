@extends('layouts/app')
@section('content')
<div class="max-w-2xl mx-auto card bg-base-100 shadow-xl border border-base-300 p-6 sm:p-10">
    <h2 class="text-2xl font-black text-base-content tracking-tight mb-2">Publicar Novo Evento</h2>
    <p class="text-sm opacity-60 mb-6">Preencha os campos abaixo para disponibilizar as vagas na plataforma</p>
    
    <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        <div class="form-control">
            <label class="label"><span class="label-text font-semibold">Título do Evento</span></label>
            <input type="text" name="title" class="input input-bordered focus:input-primary w-full" placeholder="Ex: Workshop PHP Laravel" required />
        </div>
        
        <div class="form-control">
            <label class="label"><span class="label-text font-semibold">Categoria</span></label>
            <select name="category_id" class="select select-bordered focus:select-primary w-full" required>
                @foreach($categories as $cat) <option value="{{ $cat->id }}">{{ $cat->name }}</option> @endforeach
            </select>
        </div>
        
        <div class="form-control">
            <label class="label"><span class="label-text font-semibold">Descrição Geral</span></label>
            <textarea name="description" class="textarea textarea-bordered focus:textarea-primary h-28 leading-relaxed" placeholder="Descreva cronograma, requisitos e detalhes importantes..." required></textarea>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="form-control">
                <label class="label"><span class="label-text font-semibold">Data/Hora de Início</span></label>
                <input type="datetime-local" name="date_time" class="input input-bordered focus:input-primary" required />
                @error('date_time') <span class="text-error text-xs mt-1 font-medium">{{ $message }}</span> @enderror
            </div>
            <div class="form-control">
                <label class="label"><span class="label-text font-semibold">Capacidade Máxima</span></label>
                <input type="number" name="capacity" min="1" class="input input-bordered focus:input-primary" placeholder="Ex: 50" required />
            </div>
        </div>
        
        <div class="form-control">
            <label class="label"><span class="label-text font-semibold">Localização Física (ou Link se Online)</span></label>
            <input type="text" name="location" class="input input-bordered focus:input-primary" placeholder="Ex: Auditório Central ou Zoom" required />
        </div>
        
        <div class="form-control">
            <label class="label"><span class="label-text font-semibold">Banner Promocional <span class="opacity-50 text-xs">(Max 2MB)</span></span></label>
            <input type="file" name="banner" class="file-input file-input-bordered w-full focus:file-input-primary" required />
            @error('banner') <span class="text-error text-xs mt-1 font-medium">{{ $message }}</span> @enderror
        </div>
        
        <div class="flex justify-end gap-3 mt-8 border-t border-base-300 pt-5">
            <a href="{{ route('admin.events.index') }}" class="btn btn-ghost">Cancelar</a>
            <button type="submit" class="btn btn-primary px-6 font-bold">Salvar Evento</button>
        </div>
    </form>
</div>
@endsection