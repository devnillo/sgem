@extends('layouts.app')

@section('title', 'Lista de Escolas')

@push('styles')
<style>
    /* CSS específico desta página */
</style>
@endpush

@section('content')
    <div class="container mx-auto">
        <h2 class="text-2xl font-bold mb-4">Registrar Secretaria Municipal</h2>
        <div class="mx-auto">
            <div class="bg-white p-4 rounded-lg shadow-md ">
                <h3 class="text-lg font-bold mb-2">Dados da Secretaria</h3>
                <form  method="POST">
                    @csrf
                    <div class="mb-4">
                        <x-input type="text" id="name" name="name" label="Nome" />
                    </div>
                    <div class="mb-4">
                        <x-input type="email" id="email" name="email" label="Email" class="w-full" />
                    </div>
                    <div class="mb-4">
                        <x-input type="password" id="password" name="password" label="Senha" />
                    </div>
                    <div class="mb-4">
                        <x-input type="password" id="password_confirmation" name="password_confirmation" label="Confirmar Senha" />
                    </div>
                    <button type="submit" class="bg-blue-500 text-white px-10 py-2 rounded-md hover:bg-blue-600">Registrar</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // console.log('Página de lista de escolas carregada.');
</script>
@endpush
