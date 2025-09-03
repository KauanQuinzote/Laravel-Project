@extends('layouts.app')

@section('title', 'Criar Produto')

@section('content')
   
     @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <ul style="color:red">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('produtos.store') }}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Nome do produto">
        <button type="submit">Cadastrar</button>
    </form>

    <a href="{{ route('produtos') }}" class="btn btn-primary">
        Voltar à lista de produtos
    </a>

@endsection