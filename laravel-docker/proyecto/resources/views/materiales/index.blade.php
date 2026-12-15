@extends('layouts.app')

@section('titulo', 'Catálogo de la biblioteca')

@section('contenido')
    <h1>Catálogo de la biblioteca</h1>

    <ul>
    @foreach ($materiales as $m)
        <li>
            {{ $m->mostrarFicha() }}
            — {{ $m->isDisponible() ? '✅ Disponible' : '❌ Prestado' }}
            @if($m->isDisponible())
                · <a href="{{ route('materiales.show', $m->getId()) }}">Ver ficha</a>
            @endif
        </li>
    @endforeach
    </ul>
@endsection
