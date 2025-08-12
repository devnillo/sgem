@extends('layouts.layout')

@section('title', 'Editar Escola')

@push('styles')
<style>
    /* CSS específico desta página */
</style>
@endpush

@section('content')
    <div class="container mx-auto">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold">Editar Escola</h2>
            <a href="{{ route('escola.show', $escola->id) }}" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">
                Voltar
            </a>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('escola.update', $escola->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <h3 class="text-lg font-bold mb-4">Dados Básicos</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <x-input type="text" id="codigo_escola_inep" name="codigo_escola_inep" 
                                label="Código INEP *" value="{{ old('codigo_escola_inep', $escola->codigo_escola_inep) }}" required />
                    </div>
                    <div>
                        <x-input type="text" id="nome_escola" name="nome_escola" 
                                label="Nome da Escola *" value="{{ old('nome_escola', $escola->nome_escola) }}" required />
                    </div>
                    <div>
                        <x-input type="email" id="email_escola" name="email_escola" 
                                label="Email da Escola" value="{{ old('email_escola', $escola->email_escola) }}" />
                    </div>
                    <div>
                        <label for="situacao_funcionamento" class="block text-sm font-medium text-gray-700 mb-1">
                            Situação de Funcionamento
                        </label>
                        <select id="situacao_funcionamento" name="situacao_funcionamento" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Selecione...</option>
                            <option value="em_atividade" {{ old('situacao_funcionamento', $escola->situacao_funcionamento) == 'em_atividade' ? 'selected' : '' }}>Em Atividade</option>
                            <option value="paralisada" {{ old('situacao_funcionamento', $escola->situacao_funcionamento) == 'paralisada' ? 'selected' : '' }}>Paralisada</option>
                            <option value="extinta" {{ old('situacao_funcionamento', $escola->situacao_funcionamento) == 'extinta' ? 'selected' : '' }}>Extinta</option>
                        </select>
                    </div>
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">
                            Status
                        </label>
                        <select id="status" name="status" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="ativa" {{ old('status', $escola->status) == 'ativa' ? 'selected' : '' }}>Ativa</option>
                            <option value="inativa" {{ old('status', $escola->status) == 'inativa' ? 'selected' : '' }}>Inativa</option>
                        </select>
                    </div>
                </div>

                <h3 class="text-lg font-bold mb-4">Endereço</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <x-input type="text" id="cep" name="cep" 
                                label="CEP *" value="{{ old('cep', $escola->cep) }}" required />
                    </div>
                    <div>
                        <x-input type="text" id="endereco" name="endereco" 
                                label="Endereço *" value="{{ old('endereco', $escola->endereco) }}" required />
                    </div>
                    <div>
                        <x-input type="text" id="numero" name="numero" 
                                label="Número *" value="{{ old('numero', $escola->numero) }}" required />
                    </div>
                    <div>
                        <x-input type="text" id="complemento" name="complemento" 
                                label="Complemento" value="{{ old('complemento', $escola->complemento) }}" />
                    </div>
                    <div>
                        <x-input type="text" id="bairro" name="bairro" 
                                label="Bairro" value="{{ old('bairro', $escola->bairro) }}" />
                    </div>
                    <div>
                        <x-input type="text" id="municipio_codigo" name="municipio_codigo" 
                                label="Código do Município *" value="{{ old('municipio_codigo', $escola->municipio_codigo) }}" required />
                    </div>
                    <div>
                        <x-input type="text" id="distrito_codigo" name="distrito_codigo" 
                                label="Código do Distrito *" value="{{ old('distrito_codigo', $escola->distrito_codigo) }}" required />
                    </div>
                </div>

                <h3 class="text-lg font-bold mb-4">Contato</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <x-input type="text" id="ddd" name="ddd" 
                                label="DDD" value="{{ old('ddd', $escola->ddd) }}" maxlength="2" />
                    </div>
                    <div>
                        <x-input type="text" id="telefone" name="telefone" 
                                label="Telefone" value="{{ old('telefone', $escola->telefone) }}" />
                    </div>
                    <div>
                        <x-input type="text" id="outro_telefone" name="outro_telefone" 
                                label="Outro Telefone" value="{{ old('outro_telefone', $escola->outro_telefone) }}" />
                    </div>
                </div>

                <h3 class="text-lg font-bold mb-4">Informações Administrativas</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <x-input type="number" id="secretaria_id" name="secretaria_id" 
                                label="ID da Secretaria *" value="{{ old('secretaria_id', $escola->secretaria_id) }}" required />
                    </div>
                    <div>
                        <label for="dependencia_administrativa" class="block text-sm font-medium text-gray-700 mb-1">
                            Dependência Administrativa *
                        </label>
                        <select id="dependencia_administrativa" name="dependencia_administrativa" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="">Selecione...</option>
                            <option value="federal" {{ old('dependencia_administrativa', $escola->dependencia_administrativa) == 'federal' ? 'selected' : '' }}>Federal</option>
                            <option value="estadual" {{ old('dependencia_administrativa', $escola->dependencia_administrativa) == 'estadual' ? 'selected' : '' }}>Estadual</option>
                            <option value="municipal" {{ old('dependencia_administrativa', $escola->dependencia_administrativa) == 'municipal' ? 'selected' : '' }}>Municipal</option>
                            <option value="privada" {{ old('dependencia_administrativa', $escola->dependencia_administrativa) == 'privada' ? 'selected' : '' }}>Privada</option>
                        </select>
                    </div>
                    <div>
                        <label for="localizacao_zona" class="block text-sm font-medium text-gray-700 mb-1">
                            Zona de Localização
                        </label>
                        <select id="localizacao_zona" name="localizacao_zona" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Selecione...</option>
                            <option value="urbana" {{ old('localizacao_zona', $escola->localizacao_zona) == 'urbana' ? 'selected' : '' }}>Urbana</option>
                            <option value="rural" {{ old('localizacao_zona', $escola->localizacao_zona) == 'rural' ? 'selected' : '' }}>Rural</option>
                        </select>
                    </div>
                </div>

                <h3 class="text-lg font-bold mb-4">Ano Letivo</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <x-input type="date" id="data_inicio_ano_letivo" name="data_inicio_ano_letivo" 
                                label="Data de Início" value="{{ old('data_inicio_ano_letivo', $escola->data_inicio_ano_letivo) }}" />
                    </div>
                    <div>
                        <x-input type="date" id="data_termino_ano_letivo" name="data_termino_ano_letivo" 
                                label="Data de Término" value="{{ old('data_termino_ano_letivo', $escola->data_termino_ano_letivo) }}" />
                    </div>
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('escola.show', $escola->id) }}" class="bg-gray-500 text-white px-6 py-2 rounded-md hover:bg-gray-600">
                        Cancelar
                    </a>
                    <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-md hover:bg-blue-600">
                        Salvar Alterações
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Script para buscar endereço pelo CEP
    document.getElementById('cep')?.addEventListener('blur', function() {
        const cep = this.value.replace(/\D/g, '');
        if (cep.length === 8) {
            fetch(`https://viacep.com.br/ws/${cep}/json/`)
                .then(response => response.json())
                .then(data => {
                    if (!data.erro) {
                        document.getElementById('endereco').value = data.logradouro;
                        document.getElementById('bairro').value = data.bairro;
                        // Você pode adicionar mais campos conforme necessário
                    }
                })
                .catch(error => console.error('Erro ao buscar CEP:', error));
        }
    });
</script>
@endpush