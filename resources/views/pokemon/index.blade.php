@extends('layouts.app')
@section('title', 'Pokémon')

@section('content')
<div class="d-flex align-items-center mb-3 gap-2 flex-wrap">
    <h2 class="fw-700 mb-0"><i class="bi bi-grid-fill me-2 text-danger"></i>Pokémon</h2>
    @if($offline)
        <span class="offline-badge"><i class="bi bi-wifi-off me-1"></i>Offline</span>
    @endif
    @if(!empty($search))
        <span class="badge bg-secondary">Buscando: {{ $search }}</span>
    @endif
</div>

{{-- Buscador --}}
<form action="{{ route('pokemon.index') }}" method="GET" class="mb-4">
    <div class="input-group" style="max-width:500px;">
        <input type="text" name="search" value="{{ $search }}"
               class="form-control search-box"
               placeholder="Buscar Pokémon por nombre…" autocomplete="off">
        <button class="btn btn-search" type="submit">
            <i class="bi bi-search me-1"></i>Buscar
        </button>
        @if(!empty($search))
            <a href="{{ route('pokemon.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-x-circle"></i>
            </a>
        @endif
    </div>
    @if(!empty($error))
        <div class="alert alert-warning mt-2 py-2 px-3 d-inline-block rounded-pill">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $error }}
        </div>
    @endif
</form>

{{-- Cards --}}
@if(count($pokemon) > 0)
    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-3">
        @foreach($pokemon as $poke)
        <div class="col">
            <div class="poke-card card h-100">
                @if(!empty($poke['sprite']))
                    <img src="{{ $poke['sprite'] }}" class="card-img-top" alt="{{ $poke['name'] }}" loading="lazy">
                @else
                    <div class="card-img-top d-flex align-items-center justify-content-center" style="height:130px;background:linear-gradient(135deg,#e8eaf6,#fce4ec);">
                        <span style="font-size:3rem;">🔴</span>
                    </div>
                @endif
                <div class="card-body p-2">
                    <p class="poke-number mb-0">#{{ $poke['number'] }}</p>
                    <p class="poke-name mb-1">{{ ucfirst($poke['name']) }}</p>
                    @if(!empty($poke['types']))
                        <div class="mb-2">
                            @foreach($poke['types'] as $type)
                                @php $colors=['fire'=>'#FF4500','water'=>'#1E90FF','grass'=>'#3CB371','electric'=>'#e6b800','psychic'=>'#FF69B4','ice'=>'#00CED1','dragon'=>'#7B68EE','dark'=>'#4B0082','fairy'=>'#FF1493','normal'=>'#A9A9A9','fighting'=>'#B22222','flying'=>'#87CEEB','poison'=>'#9400D3','ground'=>'#D2691E','rock'=>'#808000','bug'=>'#6B8E23','ghost'=>'#483D8B','steel'=>'#708090']; @endphp
                                <span class="type-badge" style="background:{{ $colors[$type] ?? '#888' }}">{{ $type }}</span>
                            @endforeach
                        </div>
                    @endif
                    <a href="{{ route('pokemon.show', $poke['name']) }}" class="btn btn-sm btn-danger rounded-pill w-100 fw-700">
                        <i class="bi bi-eye-fill me-1"></i>Ver
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@elseif(empty($error))
    <div class="alert alert-warning rounded-3">
        <i class="bi bi-emoji-frown me-2"></i>No se encontraron Pokémon.
        <a href="{{ route('pokemon.index') }}">Ver todos</a>
    </div>
@endif
@endsection
