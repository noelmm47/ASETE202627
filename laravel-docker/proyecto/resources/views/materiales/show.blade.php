@extends('layouts.app')

@section('titulo', $material->getTitulo())

@section('contenido')
    <h1>{{ $material->mostrarFicha() }}</h1>

    <dl>
        <dt>Tipo</dt><dd>{{ $material->tipoMaterial() }}</dd>
        <dt>Autor</dt><dd>{{ $material->getAutor() }}</dd>
        <dt>Año</dt><dd>{{ $material->getAnio() ?? '—' }}</dd>
        <dt>Antigüedad</dt><dd>{{ $material->antiguedad() }} años</dd>
        <dt>Préstamo</dt><dd>{{ $material->diasPrestamo() }} días</dd>
        <dt>Estado</dt><dd>{{ $material->isDisponible() ? 'Disponible' : 'Prestado' }}</dd>
    </dl>

    @if($material->isDisponible())
        <form method="POST" action="{{ route('prestamos.store') }}">
            @csrf
            <input type="hidden" name="material_id" value="{{ $material->getId() }}">
            <button type="submit">Prestar</button>
        </form>
    @endif
@endsection
