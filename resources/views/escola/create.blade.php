@extends('layouts.layout')

@section('title', 'Cadastrar Nova Escola')

@push('styles')
<style>
    /* CSS específico desta página */
</style>
@endpush

@section('content')
    <div class="container mx-auto">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold">Cadastrar Nova Escola</h2>
            <a href="{{ route('escola.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">
                Voltar
            </a>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">

            <form action="{{ route('escola.store') }}" method="POST">
                @csrf
                
                <h3 class="text-lg font-bold mb-4">Dados Básicos</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <x-input type="text" id="codigo_escola_inep" name="codigo_escola_inep" 
                                label="Código INEP *" value="{{ old('codigo_escola_inep') }}"  />
                    </div>
                    <div>
                        <x-input type="text" id="nome_escola" name="nome_escola" 
                                label="Nome da Escola *" value="{{ old('nome_escola') }}"  />
                    </div>
                    <div>
                        <x-input type="email" id="email_escola" name="email_escola" 
                                label="Email da Escola" value="{{ old('email_escola') }}" />
                    </div>
                    <div>
                        <label for="situacao_funcionamento" class="block text-sm font-medium text-gray-700 mb-1">
                            Situação de Funcionamento
                        </label>
                        <select id="situacao_funcionamento" name="situacao_funcionamento" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Selecione...</option>
                            <option value="1" {{ old('situacao_funcionamento') == '1' ? 'selected' : '' }}>Em Atividade</option>
                            <option value="2" {{ old('situacao_funcionamento') == '2' ? 'selected' : '' }}>Paralisada</option>
                            <option value="3" {{ old('situacao_funcionamento') == '3' ? 'selected' : '' }}>Extinta</option>
                        </select>
                        @error('situacao_funcionamento')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label for="localizacao_diferenciada" class="block text-sm font-medium text-gray-700 mb-1">
                            Localização Diferenciada
                        </label>
                        <select id="localizacao_diferenciada" name="localizacao_diferenciada" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Selecione...</option>
                            <option value="1" {{ old('localizacao_diferenciada') == '1' ? 'selected' : '' }}>Área de assentamento</option>
                            <option value="2" {{ old('localizacao_diferenciada') == '2' ? 'selected' : '' }}>Terra indígena</option>
                            <option value="3" {{ old('localizacao_diferenciada') == '3' ? 'selected' : '' }}>Comunidade quilombola</option>
                            <option value="7" {{ old('localizacao_diferenciada') == '7' ? 'selected' : '' }}>Não está em área de localização diferenciada</option>
                            <option value="8" {{ old('localizacao_diferenciada') == '8' ? 'selected' : '' }}>Área onde se localizam povos e comunidades tradicionais</option>
                        </select>
                        @error('localizacao_diferenciada')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <h3 class="text-lg font-bold mb-4">Endereço</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <x-input type="text" id="cep" name="cep" 
                                label="CEP *" value="{{ old('cep') }}"  />
                    </div>
                    <div>
                        <x-input type="text" id="endereco" name="endereco" 
                                label="Endereço *" value="{{ old('endereco') }}"  />
                    </div>
                    <div>
                        <x-input type="text" id="numero" name="numero" 
                                label="Número *" value="{{ old('numero') }}"  />
                    </div>
                    <div>
                        <x-input type="text" id="complemento" name="complemento" 
                                label="Complemento" value="{{ old('complemento') }}" />
                    </div>
                    <div>
                        <x-input type="text" id="bairro" name="bairro" 
                                label="Bairro" value="{{ old('bairro') }}" />
                    </div>
                    <div>
                        <x-input type="text" id="municipio_codigo" name="municipio_codigo" 
                                label="Código do Município *" value="{{ old('municipio_codigo') }}"  />
                    </div>
                    <div>
                        <x-input type="text" id="distrito_codigo" name="distrito_codigo" 
                                label="Código do Distrito *" value="{{ old('distrito_codigo') }}"  />
                    </div>
                </div>

                <h3 class="text-lg font-bold mb-4">Contato</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <x-input type="text" id="ddd" name="ddd" 
                                label="DDD" value="{{ old('ddd') }}" maxlength="2" />
                    </div>
                    <div>
                        <x-input type="text" id="telefone" name="telefone" 
                                label="Telefone" value="{{ old('telefone') }}" />
                    </div>
                    <div>
                        <x-input type="text" id="outro_telefone" name="outro_telefone" 
                                label="Outro Telefone" value="{{ old('outro_telefone') }}" />
                    </div>
                </div>

                <h3 class="text-lg font-bold mb-4">Informações Administrativas</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label for="dependencia_administrativa" class="block text-sm font-medium text-gray-700 mb-1">
                            Dependência Administrativa *
                        </label>
                        <select id="dependencia_administrativa" name="dependencia_administrativa" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500" >
                        <option value="">Selecione...</option>
                        <option value="1" {{ old('dependencia_administrativa') == '1' ? 'selected' : '' }}>Federal</option>
                        <option value="2" {{ old('dependencia_administrativa') == '2' ? 'selected' : '' }}>Estadual</option>
                        <option value="3" {{ old('dependencia_administrativa') == '3' ? 'selected' : '' }}>Municipal</option>
                            <option value="4" {{ old('dependencia_administrativa') == '4' ? 'selected' : '' }}>Privada</option>
                        </select>
                        @error('dependencia_administrativa')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label for="localizacao_zona" class="block text-sm font-medium text-gray-700 mb-1">
                            Zona de Localização
                        </label>
                        <select id="localizacao_zona" name="localizacao_zona" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Selecione...</option>
                        <option value="1" {{ old('localizacao_zona') == '1' ? 'selected' : '' }}>Urbana</option>
                        <option value="2" {{ old('localizacao_zona') == '2' ? 'selected' : '' }}>Rural</option>
                    </select>
                    @error('localizacao_zona')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            
            <div class="flex justify-end gap-2">
                <a href="{{ route('escola.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-md hover:bg-gray-600">
                    Cancelar
                </a>
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-md hover:bg-blue-600">
                    Cadastrar Escola
                </button>
            </div>
            <input type="hidden" id="secretaria_id" name="secretaria_id" value="{{ auth('secretaria')->user()->id }}"/>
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