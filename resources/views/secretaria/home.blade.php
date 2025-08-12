@extends('layouts.layout')

@section('title', 'Entrar Secretaria Municipal')

@section('header')
<header class="bg-primary  p-4">
    <div class="mx-auto flex justify-between items-center">
        <h1 class="text-xl font-bold text-white">Sistema de Gestão Escolar</h1>
        <nav>
            <ul class="flex justify-between items-center gap-3 font-semibold">
                <li>
                    <a href={{ route('secretaria.home') }} class="text-white">Dashboard</a>
                </li>
                <li>
                    <a href={{ route('secretaria.home') }} class="text-white">Escolas</a>
                </li>
                <li>
                    <a href={{ route('secretaria.home') }} class="text-white">Professores</a>
                </li>
                <li>
                    <a href={{ route('secretaria.home') }} class="text-white">Relátorios</a>
                </li>
                <li>
                    <button class="bg-white p-1 cursor-pointer" style="color: var(--color-primary);">MENU</button>
                </li>
            </ul>
        </nav>
    </div>
</header>
@endsection

@push('styles')
<style>
    /* CSS específico desta página */
</style>
@endpush

@section('content')
    <section class="visão-geral">
        <header>
            <h3 class="text-2xl font-bold mb-4">Visão Geral do Sistema</h3>
        </header>
        <div class="cards grid max-sm:grid-cols-1 md: grid-cols-2 lg:grid-cols-4 gap-2">
            <div class="card bg-white w-full p-3 flex flex-col justify-center items-center  gap-2 rounded-md">
                <div class="flex justify-center items-center gap-2">
                    <x-phosphor-student-fill class="w-15 h-15 fill-primary"/>
                    @isset($alunos)
                        <span class="font-bold text-3xl">{{ $alunos->count() }}</span>
                    @else
                        <span class="font-bold text-3xl">0</span>
                    @endisset
                </div>
                <h3 class="text-xl font-semibold">Número de alunos</h3>
            </div>
            
            <div class="card bg-white w-full p-3 flex flex-col justify-center items-center  gap-2 rounded-md">
                <div class="flex justify-center items-center gap-2">
                    <x-phosphor-chalkboard-teacher-fill class="w-15 h-15 fill-primary"/>
                        
                        @isset($professores)
                            <span class="font-bold text-3xl">{{ $professores->count() }}</span>
                        @else
                            <span class="font-bold text-3xl">0</span>
                        @endisset
                </div>
                <h3 class="text-xl font-semibold">Número de professores</h3>
            </div>
            <div class="card bg-white w-full p-3 flex flex-col justify-center items-center  gap-2 rounded-md">
                <div class="flex justify-center items-center gap-2">
                    <x-bxs-school class="w-15 h-15 fill-primary"/>
                    
                    @isset($escolas)
                    <span class="font-bold text-3xl">{{ $escolas->count() }}</span>
                    @else
                            <span class="font-bold text-3xl">0</span>
                            @endisset
                        </div>
                        <h3 class="text-xl font-semibold">Número de escolas</h3>
                    </div>
                    <div class="card bg-white w-full p-3 flex flex-col justify-center items-center gap-2 rounded-md">
                        <div class="flex justify-center items-center gap-2 ">                     
                            <x-gmdi-people-outline class="w-15 h-15 fill-primary"/>
                        @isset($turmas)
                            <span class="font-bold text-3xl">{{ $turmas->count() }}</span>
                        @else
                            <span class="font-bold text-3xl">0</span>
                        @endisset
                </div>
                <h3 class="text-xl font-semibold">Número de turmas</h3>
            </div>
        </div>
    </section>
    <section class="acesso-rapido ">
        <header>
            <h3 class="text-2xl font-bold mt-4 mb-4">Acesso Rápido</h3>
        </header>
        <div class="btn-area grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-4 gap-2">
            <a href="#" class="col-span-1">
                <x-button value="Gerenciar Matrículas" class="w-full"/>
            </a>
            <a href="#" class="col-span-1">
                <x-button value="Gerenciar Escolas" class="w-full "/>
            </a>
            <a href="#" class="col-span-1">
                <x-button value="Cadastro de Aluno" class="w-full"/>
            </a>
            <a href="#" class="col-span-1">
                <x-button value="Relatórios" class="w-full"/>
            </a>
        </div>
        
        
        
        
        
        
    </section>
@endsection

@push('scripts')
<script>
    // console.log('Página de lista de escolas carregada.');
</script>
@endpush
