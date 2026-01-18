@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Novo Cliente</div>

                <div class="card-body">
                    <h2>Campos com * são obrigatórios</h2>
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <form action="{{route('cliente.update', $cliente->id)}}" method="post">
                        @csrf
                        @method("put")
                        <div class="row">
                            <div class="col-12">
                                <label for="nome" class="form-label">Nome Completo *</label>
                                <input type="text" class="form-control" id="nome" name="nome"
                                    placeholder="João da Silva" value="{{ old('nome') ? old('nome') : $cliente->nome }}" required>
                            </div>
                            <div class="col-12 col-md-6 mt-3">
                                <label for="cpf" class="form-label">CPF *</label>
                                <input type="text" class="form-control" id="cpf" name="cpf" maxlength="14"
                                    placeholder="000.000.000-00" value="{{ old('cpf') ? old('cpf') : $cliente->cpf }}" required>
                            </div>
                            <div class="col-12 col-md-6 mt-3">
                                <label for="telefone" class="form-label">Telefone *</label>
                                <input type="text" class="form-control" id="telefone" name="telefone" maxlength="14"
                                    placeholder="(00)91234-5678" value="{{ old('telefone') ? old('telefone') : $cliente->telefone }}" required>
                            </div>
                            <div class="col-12 mt-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" maxlength="255"
                                    placeholder="joaodasilva@dominio.br" value="{{ old('email') ? old('email') : $cliente->email }}" required>
                            </div>
                            <!-- Endereco -->
                            <div class="col-4 col-md-4 mt-3">
                                <label for="cep" class="form-label">CEP *</label>
                                <input type="text" class="form-control" id="cep" name="cep" maxlength="9"
                                    placeholder="04268-020" value="{{ old('cep') ? old('cep') : $cliente->cep }}" required>
                            </div>
                            <div class="col-8 col-md-8 mt-3">
                                <label for="endereco" class="form-label">Logradouro *</label>
                                <input type="text" class="form-control" id="endereco" name="rua" maxlength="255"
                                    placeholder="Rua Tal Tal" value="{{ old('rua') ? old('rua') : $cliente->rua }}" required>
                            </div>
                            <div class="col-4 col-md-4 mt-3">
                                <label for="numero" class="form-label">Num *</label>
                                <input type="text" class="form-control" id="numero" name="numero" maxlength="10"
                                    placeholder="151" value="{{ old('numero') ? old('numero') : $cliente->numero }}" pattern="\d{1,10}" value="{{ old('num') }}"
                                    required>
                            </div>
                            <div class="col-8 col-md-4 mt-3">
                                <label for="bairro" class="form-label">Bairro</label>
                                <input type="text" class="form-control" id="bairro" name="bairro" maxlength="255"
                                    value="{{ old('bairro') ? old('bairro') : $cliente->bairro }}" placeholder="Casa B, fundos">
                            </div>
                            <div class="col-12 col-md-4 mt-3">
                                <label for="complemento" class="form-label">Complemento</label>
                                <input type="text" class="form-control" id="complemento" name="complemento"
                                    value="{{ old('complemento') ? old('complemento') : $cliente->complemento }}" maxlength="255" placeholder="Casa B, fundos">
                            </div>
                            <div class="col-8 mt-3">
                                <label for="cidade" class="form-label">Cidade</label>
                                <input type="text" class="form-control" id="cidade" name="cidade" maxlength="255"
                                    placeholder="São Paulo" value="{{ old('cidade') ? old('cidade') : $cliente->cidade }}" required>
                            </div>
                            <div class="col-4 mt-3">
                                <label for="uf" class="form-label">Estado</label>
                                <input type="text" class="form-control" id="uf" name="uf" maxlength="2" placeholder="SP"
                                    value="{{ old('uf') ? old('uf') : $cliente->uf }}" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mt-3 text-center">
                                <button type="submit" class="btn btn-success text-center">Enviar</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection