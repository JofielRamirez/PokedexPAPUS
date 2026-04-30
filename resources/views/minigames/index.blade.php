@extends('layouts.app')
@section('title', 'Minijuegos')

@section('content')
<h2 class="fw-700 mb-4"><i class="bi bi-controller me-2 text-danger"></i>Minijuegos</h2>

<div class="row g-3">
    <div class="col-md-4">
        <a href="{{ route('minigames.trivia') }}" class="text-decoration-none">
            <div class="poke-card p-4 text-center">
                <div style="width:64px;height:64px;border-radius:50%;background:#e3350d22;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                    <i class="bi bi-patch-question-fill fs-2 text-danger"></i>
                </div>
                <h5 class="fw-700 mb-1">Trivia Pokemon</h5>
                <p class="text-muted small mb-0">3 vidas, 10 preguntas, varias opciones. Cuanto sabes de Pokemon?</p>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('minigames.runner') }}" class="text-decoration-none">
            <div class="poke-card p-4 text-center">
                <div style="width:64px;height:64px;border-radius:50%;background:#ffcb0522;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                    <i class="bi bi-lightning-fill fs-2 text-warning"></i>
                </div>
                <h5 class="fw-700 mb-1">Pokemon Runner</h5>
                <p class="text-muted small mb-0">Corre con Pikachu y esquiva a Gengar, Geodude y Snorlax. Estilo dino de Google!</p>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <div class="poke-card p-4 text-center" style="opacity:.5;">
            <div style="width:64px;height:64px;border-radius:50%;background:#3b4cca22;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                <i class="bi bi-dice-5-fill fs-2" style="color:#3b4cca;"></i>
            </div>
            <h5 class="fw-700 mb-1">Proximamente</h5>
            <p class="text-muted small mb-0">Mas minijuegos en camino...</p>
        </div>
    </div>
</div>
@endsection
