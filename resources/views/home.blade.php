@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12">
            <h2>Dashboard</h2>
            <li>
                <a href="{{ route('cliente.create') }}">Novo cliente</a>
                <a href="{{ route('cliente.index') }}">Ver clientes</a>
            </li>

        </div>
    </div>
</div>
@endsection