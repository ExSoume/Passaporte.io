@extends('layouts/app')
@section('content')
<div class="max-w-md mx-auto card bg-base-100 shadow-xl border border-base-300 mt-12 p-6 sm:p-8">
    <h2 class="text-2xl font-black text-center mb-1 text-base-content tracking-tight">Acessar Conta</h2>
    <p class="text-sm opacity-60 text-center mb-6">Insira suas credenciais abaixo</p>
    
    <form action="{{ route('login') }}" method="POST" class="space-y-4">
        @csrf
        <div class="form-control">
            <label class="label"><span class="label-text font-semibold">E-mail corporativo</span></label>
            <input type="email" name="email" value="{{ old('email') }}" class="input input-bordered w-full focus:input-primary" required />
            @error('email') <span class="text-error text-xs mt-1 font-medium">{{ $message }}</span> @enderror
        </div>
        <div class="form-control">
            <label class="label"><span class="label-text font-semibold">Senha de acesso</span></label>
            <input type="password" name="password" class="input input-bordered w-full focus:input-primary" required />
        </div>
        <button type="submit" class="btn btn-primary w-full mt-6 font-bold">Entrar no Sistema</button>
    </form>
</div>
@endsection