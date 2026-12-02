{{-- resources/views/pedido/index.blade.php --}}

@extends('layouts.app')

@section('titulo', 'Horario')

@section('contenido')

<form method="POST" action="{{ route('pedido.guardar') }}">
    @csrf
    <p> Código
        <input name="codigo" value="{{ old('codigo') }}">
        @error('codigo')
            <p style="color: red;">{{ $message }}</p>
        @enderror
    </p>

    <p>
        Unidades
        <input name="unidades" type="number" value="{{ old('unidades') }}">
        @error('unidades')
            <p style="color: red;">{{ $message }}</p>
        @enderror
    </p>

    <button>Pedir</button>
</form>

@endsection
