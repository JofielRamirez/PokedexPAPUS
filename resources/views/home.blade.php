@extends('layouts.app')
@section('title', 'Inicio')

@section('styles')
<style>
    .hero-section { background:linear-gradient(135deg,#1a1a2e 0%,#16213e 50%,#0f3460 100%); border-radius:24px; color:#fff; padding:60px 40px; text-align:center; position:relative; overflow:hidden; margin-bottom:36px; }
    .hero-title { font-family:'Press Start 2P',cursive;font-size:1.9rem;color:#ffcb05;text-shadow:4px 4px 0 rgba(0,0,0,.4);margin-bottom:14px;line-height:1.5; }
    .hero-sub { font-size:1.1rem;color:#ccc;max-width:500px;margin:0 auto 28px; }
    .btn-explore { background:linear-gradient(135deg,#e3350d,#b71c1c);color:#fff;font-weight:700;font-size:1rem;padding:12px 36px;border-radius:50px;border:none;box-shadow:0 6px 20px rgba(227,53,13,.4);transition:transform .2s,box-shadow .2s;text-decoration:none;display:inline-block; }
    .btn-explore:hover { transform:translateY(-3px);box-shadow:0 10px 28px rgba(227,53,13,.5);color:#fff; }
    .stat-highlight { background:#fff;border-radius:16px;padding:22px;text-align:center;box-shadow:0 4px 16px rgba(0,0,0,.08); }
    .stat-highlight h2 { font-family:'Press Start 2P',cursive;font-size:1.4rem;color:#e3350d;margin-bottom:4px; }
    .trainer-welcome { background:linear-gradient(135deg,#ffcb05,#ff9800);border-radius:16px;padding:18px 24px;margin-bottom:28px;color:#1a1a2e;font-weight:700; }
    .quick-card { border:none;border-radius:16px;box-shadow:0 4px 16px rgba(0,0,0,.08);background:#fff;padding:24px;text-align:center;transition:transform .2s;text-decoration:none;display:block;color:inherit; }
    .quick-card:hover { transform:translateY(-4px);color:inherit; }
    .quick-icon { width:56px;height:56px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px; }
    .starter-icon { width:56px;height:56px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 10px; }
</style>
@endsection

@section('content')

<div class="trainer-welcome d-flex align-items-center gap-3">
    <i class="bi bi-person-circle fs-2"></i>
    <div>
        <p class="mb-0 fs-5">Bienvenido, Entrenador <strong>{{ Auth::user()->name }}</strong></p>
        <p class="mb-0 small" style="opacity:.8;">Lista para explorar el mundo Pokemon.</p>
    </div>
</div>

<section class="hero-section">
    <h1 class="hero-title">PokePAPUS</h1>
    <p class="hero-sub">Explora, guarda favoritos y descarga Pokemon para verlos sin internet.</p>
    <a href="{{ route('pokemon.index') }}" class="btn-explore">
        <i class="bi bi-search me-2"></i>Explorar Pokemon
    </a>
</section>

<div class="row g-3 mb-5">
    @foreach([['1000+','Pokemon'],['18','Tipos'],['9','Generaciones'],['3','Starters']] as [$num,$label])
    <div class="col-6 col-md-3">
        <div class="stat-highlight">
            <h2>{{ $num }}</h2>
            <p class="mb-0 text-muted small">{{ $label }}</p>
        </div>
    </div>
    @endforeach
</div>

<h5 class="fw-700 mb-3"><i class="bi bi-lightning-fill text-warning me-2"></i>Accesos Rápidos</h5>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <a href="{{ route('pokemon.index') }}" class="quick-card">
            <div class="quick-icon" style="background:#e3350d22;">
                <i class="bi bi-grid-fill fs-3 text-danger"></i>
            </div>
            <p class="poke-name mb-1">Ver Pokemon</p>
            <p class="text-muted small mb-0">Explora el catálogo completo</p>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('favorites.index') }}" class="quick-card">
            <div class="quick-icon" style="background:#e3350d22;">
                <i class="bi bi-heart-fill fs-3 text-danger"></i>
            </div>
            <p class="poke-name mb-1">Mis Favoritos</p>
            <p class="text-muted small mb-0">Tus Pokemon guardados</p>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('about') }}" class="quick-card">
            <div class="quick-icon" style="background:#3b4cca22;">
                <i class="bi bi-people-fill fs-3" style="color:#3b4cca;"></i>
            </div>
            <p class="poke-name mb-1">El Equipo</p>
            <p class="text-muted small mb-0">Conoce a los desarrolladores</p>
        </a>
    </div>
</div>

<h5 class="fw-700 mb-3"><i class="bi bi-star-fill text-warning me-2"></i>Starters Clásicos</h5>
<div class="row g-3">
    @foreach([['bulbasaur','#3CB371','001'],['charmander','#FF4500','004'],['squirtle','#1E90FF','007']] as [$name,$color,$num])
    <div class="col-4">
        <a href="{{ route('pokemon.show', $name) }}" class="text-decoration-none">
            <div class="poke-card p-3 text-center">
                <div class="starter-icon" style="background:{{ $color }}22;">
                    <i class="bi bi-circle-fill" style="color:{{ $color }};font-size:1.4rem;"></i>
                </div>
                <p class="poke-number">#{{ $num }}</p>
                <p class="poke-name mb-0">{{ ucfirst($name) }}</p>
            </div>
        </a>
    </div>
    @endforeach
</div>

@endsection