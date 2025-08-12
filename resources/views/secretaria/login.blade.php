@extends('layouts.layout')

@section('title', 'Entrar Secretaria Municipal')


@push('styles')
<style>
    /* CSS específico desta página */
</style>
@endpush

@section('content')
{{-- @if ($errors->any())
    <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif --}}
    <div class="container mx-auto">
        <h2 class="text-2xl font-bold mb-4">Entrar Secretaria Municipal</h2>
        <div class="mx-auto">
            <div class="bg-white p-4 rounded-lg shadow-md ">
                <h3 class="text-lg font-bold mb-2">Dados da Secretaria</h3>
                <form action="{{ route('secretaria.login.post') }}" method="POST">
                    @csrf
                    <div class="form-group max-md:grid-cols-1">
                        <div class="mb-4">
                            <x-input type="email" id="email" name="email" label="Email" />
                        </div>
                        <div class="mb-4">
                            <x-input type="password" id="password" name="password" label="Senha" />
                        </div>
                    </div>
                    <button type="submit" class="bg-blue-500 text-white px-10 py-2 rounded-md hover:bg-blue-600">Entrar</button>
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
