@extends('layouts.app')

@section('title', 'Produtos')

@section('content')

    @foreach ($products as $product)
        <p>{{$product->name}}</p>
    @endforeach
    
    <a href="{{ route('produtos.create') }}" class="btn btn-primary">
        Criar Produto
    </a>


@endsection