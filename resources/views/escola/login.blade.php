@extends('layouts.layout')

@section('title', 'Login - Escola')

@push('styles')
<style>
    /* CSS específico desta página */
</style>
@endpush

@section('content')
    <div class="container mx-auto">
        <h2 class="text-2xl font-bold mb-4">Login - Escola</h2>
        <div class="max-w-md mx-auto">
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-lg font-bold mb-4">Dados de Acesso</h3>
                
                @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('escola.authenticate') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <x-input type="email" id="email" name="email" label="Email da Escola" value="{{ old('email') }}" />
                    </div>
                    <div class="mb-4">
                        <x-input type="password" id="password" name="password" label="Senha" />
                    </div>
                    <div class="flex justify-between items-center">
                        <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-md hover:bg-blue-600">
                            Entrar
                        </button>
                        <a href="{{ route('escola.create') }}" class="text-blue-500 hover:underline">
                            Cadastrar nova escola
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Scripts específicos da página
</script>
@endpush