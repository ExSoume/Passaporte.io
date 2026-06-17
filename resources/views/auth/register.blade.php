@extends('layouts/app')
@section('content')
<div class="max-w-md mx-auto card bg-base-100 shadow-xl border border-base-300 mt-6 p-6 sm:p-8">
    <h2 class="text-2xl font-black text-center mb-1 text-base-content tracking-tight">Criar Nova Conta</h2>
    <p class="text-sm opacity-60 text-center mb-6">Selecione seu perfil de acesso no formulário</p>
    
    <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf
        <div class="form-control">
            <label class="label"><span class="label-text font-semibold">Nome Completo</span></label>
            <input type="text" name="name" value="{{ old('name') }}" class="input input-bordered w-full focus:input-primary" required />
        </div>
        <div class="form-control">
            <label class="label"><span class="label-text font-semibold">E-mail</span></label>
            <input type="email" name="email" value="{{ old('email') }}" class="input input-bordered w-full focus:input-primary" required />
            @error('email') <span class="text-error text-xs mt-1 font-medium">{{ $message }}</span> @enderror
        </div>
        <div class="form-control">
            <label class="label"><span class="label-text font-semibold">Tipo de Conta</span></label>
            <select name="role" class="select select-bordered w-full focus:select-primary" required>
                <option value="Participante">Participante (Quero ir a eventos)</option>
                <option value="Organizador">Organizador (Quero criar eventos)</option>
            </select>
        </div>
        <div class="form-control">
            <label class="label"><span class="label-text font-semibold">Senha</span></label>
            <input type="password" name="password" class="input input-bordered w-full focus:input-primary" required />
        </div>
        <div class="form-control">
            <label class="label"><span class="label-text font-semibold">Confirmar Senha</span></label>
            <input type="password" name="password_confirmation" class="input input-bordered w-full focus:input-primary" required />
        </div>
        <button type="submit" class="btn btn-primary w-full mt-6 font-bold">Cadastrar Perfil</button>
    </form>
</div>
@endsection