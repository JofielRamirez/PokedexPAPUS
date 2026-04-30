@extends('layouts.app')
@section('title', ucfirst($pokemon['name']))

@section('styles')
<style>
    .detail-hero { background:linear-gradient(135deg,#1a1a2e,#16213e); border-radius:24px; color:#fff; padding:36px 28px; position:relative; overflow:hidden; }
    .detail-hero::before { content:'';position:absolute;top:-80px;right:-80px;width:300px;height:300px;border-radius:50%;background:rgba(255,255,255,.04);pointer-events:none; }
    .poke-sprite { max-width:220px;filter:drop-shadow(0 12px 24px rgba(0,0,0,.5));animation:float 3s ease-in-out infinite; }
    @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-12px)} }
    .info-card { border:none;border-radius:20px;box-shadow:0 4px 20px rgba(0,0,0,.08);background:#fff; }
    .stat-bar-bg { background:#e9ecef;border-radius:10px;height:10px;flex:1; }
    .stat-bar-fill { height:10px;border-radius:10px;transition:width .8s ease; }
    .btn-fav-on  { background:#e3350d;color:#fff;border:none; }
    .btn-fav-off { background:transparent;color:#e3350d;border:2px solid #e3350d; }
    .btn-dl { background:#1a1a2e;color:#fff;border:none; }
    .btn-dl.downloaded { background:#2e7d32; }
    .offline-tag { background:#ff9800;color:#fff;font-size:.72rem;padding:3px 12px;border-radius:20px;font-weight:700; }
</style>
@endsection

@section('content')
<a href="{{ route('pokemon.index') }}" class="btn btn-outline-secondary rounded-pill mb-4">
    <i class="bi bi-arrow-left me-1"></i>Volver al listado
</a>

@if($offline)
    <div class="mb-3">
        <span class="offline-tag"><i class="bi bi-wifi-off me-1"></i>Modo offline — datos locales</span>
    </div>
@endif

<div class="row g-4">
    {{-- Hero --}}
    <div class="col-md-5">
        <div class="detail-hero text-center">
            <p class="text-warning fw-700 mb-1" style="font-family:'Press Start 2P',cursive;font-size:.7rem;">#{{ $pokemon['number'] }}</p>
            <h1 class="fw-700 text-white mb-3" style="font-size:2rem;text-transform:capitalize;">{{ $pokemon['name'] }}</h1>

            @if(!empty($pokemon['sprite']))
                <img src="{{ $pokemon['sprite'] }}" alt="{{ $pokemon['name'] }}" class="poke-sprite img-fluid mb-3">
            @else
                <div class="py-4" style="font-size:5rem;">🔴</div>
            @endif

            <div class="mb-3">
                @foreach($pokemon['types'] as $type)
                    @php
                        $colors=['fire'=>'#FF4500','water'=>'#1E90FF','grass'=>'#3CB371','electric'=>'#e6b800','psychic'=>'#FF69B4','ice'=>'#00CED1','dragon'=>'#7B68EE','dark'=>'#4B0082','fairy'=>'#FF1493','normal'=>'#A9A9A9','fighting'=>'#B22222','flying'=>'#87CEEB','poison'=>'#9400D3','ground'=>'#D2691E','rock'=>'#808000','bug'=>'#6B8E23','ghost'=>'#483D8B','steel'=>'#708090'];
                        $bg=$colors[$type]??'#888';
                    @endphp
                    <span class="type-badge" style="background:{{$bg}};font-size:.85rem;padding:5px 16px;">{{$type}}</span>
                @endforeach
            </div>

            {{-- Botones Favorito y Descargar --}}
            <div class="d-flex gap-2 justify-content-center flex-wrap mt-2">
                <form action="{{ route('favorites.toggle', $pokemon['name']) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn rounded-pill px-4 fw-700 {{ $isFav ? 'btn-fav-on' : 'btn-fav-off' }}">
                        <i class="bi bi-heart{{ $isFav ? '-fill' : '' }} me-1"></i>
                        {{ $isFav ? 'En Favoritos' : 'Favorito' }}
                    </button>
                </form>

                @if(!$offline)
                <form action="{{ route('pokemon.download', $pokemon['name']) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn rounded-pill px-4 fw-700 btn-dl {{ $isDownloaded ? 'downloaded' : '' }}">
                        <i class="bi bi-{{ $isDownloaded ? 'check-circle-fill' : 'download' }} me-1"></i>
                        {{ $isDownloaded ? 'Descargado' : 'Descargar' }}
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>

    {{-- Info --}}
    <div class="col-md-7 d-flex flex-column gap-3">
        <div class="info-card p-4">
            <h5 class="fw-700 mb-3"><i class="bi bi-bar-chart-fill text-danger me-2"></i>Estadísticas Base</h5>
            @foreach([['HP',$pokemon['stats']['hp'],'#4CAF50'],['Ataque',$pokemon['stats']['attack'],'#FF5722'],['Defensa',$pokemon['stats']['defense'],'#2196F3']] as [$label,$val,$color])
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="stat-label">{{ $label }}</span>
                <span class="stat-value">{{ $val }}</span>
                <div class="stat-bar-bg">
                    <div class="stat-bar-fill" style="width:{{ min(100,($val/255)*100) }}%;background:{{ $color }};"></div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="info-card p-4">
            <h5 class="fw-700 mb-3"><i class="bi bi-info-circle-fill text-primary me-2"></i>Información</h5>
            <div class="row g-2">
                <div class="col-6">
                    <div class="bg-light rounded-3 p-3 text-center">
                        <p class="text-muted small mb-1">Altura</p>
                        <p class="fw-700 mb-0 fs-5">{{ $pokemon['height'] }} m</p>
                    </div>
                </div>
                <div class="col-6">
                    <div class="bg-light rounded-3 p-3 text-center">
                        <p class="text-muted small mb-1">Peso</p>
                        <p class="fw-700 mb-0 fs-5">{{ $pokemon['weight'] }} kg</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
