@extends('layouts.app')
@section('title', 'Mis Favoritos')

@section('content')
<h2 class="fw-700 mb-4"><i class="bi bi-heart-fill text-danger me-2"></i>Mis Pokemon Favoritos</h2>

@if(count($pokemon) > 0)
    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-3">
        @foreach($pokemon as $poke)
        <div class="col">
            <div class="poke-card card h-100">
                @if(!empty($poke['sprite']))
                    <img src="{{ $poke['sprite'] }}" class="card-img-top" alt="{{ $poke['name'] }}" loading="lazy"
                         style="height:130px;object-fit:contain;background:linear-gradient(135deg,#e8eaf6,#fce4ec);padding:12px;">
                @else
                    <div class="card-img-top d-flex align-items-center justify-content-center"
                         style="height:130px;background:linear-gradient(135deg,#e8eaf6,#fce4ec);">
                        <i class="bi bi-image text-muted fs-1"></i>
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
                    <div class="d-flex gap-1">
                        <a href="{{ route('pokemon.show', $poke['name']) }}" class="btn btn-sm btn-danger rounded-pill flex-fill fw-700">
                            <i class="bi bi-eye-fill"></i>
                        </a>
                        <form action="{{ route('favorites.toggle', $poke['name']) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill" title="Quitar favorito">
                                <i class="bi bi-heart-fill"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@else
    <div class="text-center py-5">
        <i class="bi bi-heart text-muted" style="font-size:5rem;"></i>
        <h4 class="fw-700 mt-3">Aun no tienes favoritos</h4>
        <p class="text-muted">Explora el listado y guarda tus Pokemon favoritos.</p>
        <a href="{{ route('pokemon.index') }}" class="btn btn-danger rounded-pill px-5 fw-700">
            <i class="bi bi-grid-fill me-2"></i>Ver Pokemon
        </a>
    </div>
@endif
@endsection
