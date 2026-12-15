@extends('layouts.app')

@section('titulo', 'Panel de administración')

@section('contenido')
    <h1>Panel de administración</h1>

    <p>Has entrado como <strong>{{ auth()->user()->email }}</strong>.</p>
    <p>Rol: <code>{{ auth()->user()->rol }}</code></p>

    <p>Esta zona solo la ven los usuarios con rol <code>admin</code>: la ruta está
        protegida con <code>middleware('rol:admin')</code>, así que si un usuario normal
        pide <code>/admin</code> recibe un 403.</p>
@endsection