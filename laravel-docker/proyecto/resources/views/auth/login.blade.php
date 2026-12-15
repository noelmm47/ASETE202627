@extends('layouts.app')

@section('titulo', 'Entrar')

@section('contenido')
    <h1>Entrar</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <p>
            <label>Email<br>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </label>
        </p>
        <p>
            <label>Contraseña<br>
                <input type="password" name="password" required>
            </label>
        </p>

        @error('email') <p class="error">{{ $message }}</p> @enderror
        @error('password') <p class="error">{{ $message }}</p> @enderror

        <p>
            <label><input type="checkbox" name="recordarme" value="1"> Recordarme</label>
        </p>

        <p><button type="submit">Entrar</button></p>
    </form>
@endsection