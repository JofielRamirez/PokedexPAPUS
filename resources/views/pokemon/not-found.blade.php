@extends('layouts.app')
@section('title', 'No encontrado')

@section('content')
<div class="text-center py-5">
    <i class="bi bi-question-circle text-danger" style="font-size:5rem;"></i>
    <h2 class="fw-700 mt-3 mb-2">Pokemon no encontrado</h2>
    <p class="text-muted fs-5 mb-4">
        No existe ningun Pokemon llamado <strong>{{ ucfirst($name) }}</strong>,
        o no tienes conexion y no esta descargado.
    </p>
    <a href="{{ route('pokemon.index') }}" class="btn btn-danger rounded-pill px-5 fw-700">
        <i class="bi bi-arrow-left me-2"></i>Volver al listado
    </a>
</div>
@endsection
