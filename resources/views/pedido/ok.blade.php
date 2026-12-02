{{-- resources/views/pedido/index.blade.php --}}

@extends('layouts.app')

@section('titulo', 'Horario')

@section('contenido')
    <h2>Resumen de Pedido:</h2>
    <p> Has pedido {{ $pedido['unidades'] }} unidades del producto {{ $pedido['codigo'] }} </p>
    <p> Total: {{ number_format($pedido['total'], "2", ",", ".")  }} €</p>
    <p> hecho con éxito</p>


@endsection
