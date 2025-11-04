@extends('layouts.app')

@section('title', 'Iniciar Sesión')

@section('content')
<div class="container" style="max-width: 420px;">
    <h1 style="text-align:center; color:#d9b3ff;"> Iniciar Sesión</h1>

    <form method="POST" action="#" style="margin-top: 20px;">
        @csrf
        <label for="email" style="font-weight:bold;">Correo electrónico</label>
        <input type="email" name="email" id="email" placeholder="ejemplo@correo.com"
               style="width:100%;padding:10px;margin:8px 0;border-radius:6px;border:none;">

        <label for="password" style="font-weight:bold;">Contraseña</label>
        <input type="password" name="password" id="password" placeholder="•••••••"
               style="width:100%;padding:10px;margin:8px 0;border-radius:6px;border:none;">

        <button type="submit"
                style="width:100%;padding:12px;margin-top:10px;background-color:#b300ff;color:white;border:none;
                       border-radius:8px;font-weight:bold;cursor:pointer;">
            Ingresar
        </button>
    </form>

    <p style="text-align:center;margin-top:20px;">
        ¿No tienes una cuenta?
        <a href="{{ url('/register') }}" style="color:#d6b6ff;text-decoration:none;">Regístrate aquí</a>
    </p>
</div>
@endsection
