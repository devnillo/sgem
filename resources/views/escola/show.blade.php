@extends('layouts.layout')

@section('title', 'Detalhes da Escola')

@push('styles')
<style>
    /* CSS específico desta página */
</style>
@endpush

@section('content')
    <div class="container mx-auto">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold">Detalhes da Escola</h2>
            <div class="space-x-2">
                <a href="{{ route('escola.edit', $escola->id) }}" class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">
                    Editar
                </a>
                <a href="{{ route('escola.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">
                    Voltar
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-lg font-bold mb-3 text-gray-700">Informações Básicas</h3>
                    <dl class="space-y-2">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Código INEP:</dt>
                            <dd class="text-sm text-gray-900">{{ $escola->codigo_escola_inep }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Nome da Escola:</dt>
                            <dd class="text-sm text-gray-900">{{ $escola->nome_escola }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Email:</dt>
                            <dd class="text-sm text-gray-900">{{ $escola->email_escola ?? 'Não informado' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status:</dt>
                            <dd class="text-sm">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $escola->status === 'ativa' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($escola->status) }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Situação de Funcionamento:</dt>
                            <dd class="text-sm text-gray-900">{{ ucfirst(str_replace('_', ' ', $escola->situacao_funcionamento ?? 'Não informado')) }}</dd>
                        </div>
                    </dl>
                </div>

                <div>
                    <h3 class="text-lg font-bold mb-3 text-gray-700">Endereço</h3>
                    <dl class="space-y-2">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">CEP:</dt>
                            <dd class="text-sm text-gray-900">{{ $escola->cep }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Endereço:</dt>
                            <dd class="text-sm text-gray-900">
                                {{ $escola->endereco }}, {{ $escola->numero }}
                                @if($escola->complemento)
                                    - {{ $escola->complemento }}
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Bairro:</dt>
                            <dd class="text-sm text-gray-900">{{ $escola->bairro ?? 'Não informado' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Código do Município:</dt>
                            <dd class="text-sm text-gray-900">{{ $escola->municipio_codigo }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Código do Distrito:</dt>
                            <dd class="text-sm text-gray-900">{{ $escola->distrito_codigo }}</dd>
                        </div>
                    </dl>
                </div>

                <div>
                    <h3 class="text-lg font-bold mb-3 text-gray-700">Contato</h3>
                    <dl class="space-y-2">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Telefone:</dt>
                            <dd class="text-sm text-gray-900">
                                @if($escola->ddd && $escola->telefone)
                                    ({{ $escola->ddd }}) {{ $escola->telefone }}
                                @else
                                    Não informado
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Outro Telefone:</dt>
                            <dd class="text-sm text-gray-900">{{ $escola->outro_telefone ?? 'Não informado' }}</dd>
                        </div>
                    </dl>
                </div>

                <div>
                    <h3 class="text-lg font-bold mb-3 text-gray-700">Informações Administrativas</h3>
                    <dl class="space-y-2">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Dependência Administrativa:</dt>
                            <dd class="text-sm text-gray-900">{{ ucfirst($escola->dependencia_administrativa) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Zona de Localização:</dt>
                            <dd class="text-sm text-gray-900">{{ ucfirst($escola->localizacao_zona ?? 'Não informado') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Localização Diferenciada:</dt>
                            <dd class="text-sm text-gray-900">{{ $escola->localizacao_diferenciada ?? 'Não informado' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">ID da Secretaria:</dt>
                            <dd class="text-sm text-gray-900">{{ $escola->secretaria_id }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            @if($escola->data_inicio_ano_letivo || $escola->data_termino_ano_letivo)
                <div class="mt-6 pt-6 border-t">
                    <h3 class="text-lg font-bold mb-3 text-gray-700">Ano Letivo</h3>
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Data de Início:</dt>
                            <dd class="text-sm text-gray-900">
                                {{ $escola->data_inicio_ano_letivo ? \Carbon\Carbon::parse($escola->data_inicio_ano_letivo)->format('d/m/Y') : 'Não informado' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Data de Término:</dt>
                            <dd class="text-sm text-gray-900">
                                {{ $escola->data_termino_ano_letivo ? \Carbon\Carbon::parse($escola->data_termino_ano_letivo)->format('d/m/Y') : 'Não informado' }}
                            </dd>
                        </div>
                    </dl>
                </div>
            @endif

            <div class="mt-6 pt-6 border-t flex justify-end space-x-2">
                <form action="{{ route('escola.destroy', $escola->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600"
                            onclick="return confirm('Tem certeza que deseja excluir esta escola?')">
                        Excluir Escola
                    </button>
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