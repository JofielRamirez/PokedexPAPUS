<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PokePAPUS &mdash; @yield('title', 'Inicio')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* ── TEMAS ── */
        :root {
            --poke-red:#e3350d; --poke-dark:#1a1a2e; --poke-yellow:#ffcb05; --poke-blue:#3b4cca;
            --bg:#f0f4ff; --card-bg:#fff; --text:#1a1a2e; --text-muted:#6c757d;
            --nav-grad:linear-gradient(135deg,#e3350d 0%,#b71c1c 100%);
            --music-grad:linear-gradient(135deg,#b71c1c 0%,#7f0000 100%);
            --footer-bg:#1a1a2e; --border:#e0e0e0; --input-bg:#fff;
        }
        [data-theme="dark"] {
            --poke-red:#e3350d; --poke-dark:#0d0d1a; --poke-yellow:#ffcb05; --poke-blue:#4f6ef7;
            --bg:#0d0d1a; --card-bg:#1a1a2e; --text:#e0e0ff; --text-muted:#9999bb;
            --nav-grad:linear-gradient(135deg,#1a0000 0%,#0d0d1a 100%);
            --music-grad:linear-gradient(135deg,#1a0000 0%,#0d0d1a 100%);
            --footer-bg:#050510; --border:#2a2a4a; --input-bg:#1a1a2e;
        }
        [data-theme="hoenn"] {
            --poke-red:#9B111E; --poke-dark:#1C1C1C; --poke-yellow:#00A8A8; --poke-blue:#0077BE;
            --bg:#e8f4f8; --card-bg:#fff; --text:#1C1C1C; --text-muted:#555;
            --nav-grad:linear-gradient(135deg,#9B111E 0%,#0077BE 100%);
            --music-grad:linear-gradient(135deg,#0077BE 0%,#00A8A8 100%);
            --footer-bg:#1C1C1C; --border:#b0d4e0; --input-bg:#fff;
        }
        [data-theme="sinnoh"] {
            --poke-red:#F4A6B8; --poke-dark:#1E3A8A; --poke-yellow:#F4A6B8; --poke-blue:#1E3A8A;
            --bg:#F9FAFB; --card-bg:#fff; --text:#374151; --text-muted:#6B7280;
            --nav-grad:linear-gradient(135deg,#1E3A8A 0%,#374151 100%);
            --music-grad:linear-gradient(135deg,#374151 0%,#1E3A8A 100%);
            --footer-bg:#1E3A8A; --border:#e5e7eb; --input-bg:#fff;
        }
        [data-theme="alola"] {
            --poke-red:#FF7F11; --poke-dark:#1a0a2e; --poke-yellow:#FF7F11; --poke-blue:#38BDF8;
            --bg:#fff8f0; --card-bg:#fff; --text:#1a0a2e; --text-muted:#666;
            --nav-grad:linear-gradient(135deg,#FF7F11 0%,#6A0DAD 100%);
            --music-grad:linear-gradient(135deg,#6A0DAD 0%,#38BDF8 100%);
            --footer-bg:#1a0a2e; --border:#ffe0c0; --input-bg:#fff;
        }
        [data-theme="paldea"] {
            --poke-red:#DC2626; --poke-dark:#1e1b4b; --poke-yellow:#FACC15; --poke-blue:#7C3AED;
            --bg:#f5f3ff; --card-bg:#fff; --text:#1e1b4b; --text-muted:#6b7280;
            --nav-grad:linear-gradient(135deg,#7C3AED 0%,#DC2626 100%);
            --music-grad:linear-gradient(135deg,#DC2626 0%,#7C3AED 100%);
            --footer-bg:#1e1b4b; --border:#ddd6fe; --input-bg:#fff;
        }

        body { font-family:"Nunito",sans-serif; background:var(--bg); color:var(--text); min-height:100vh; transition:background .3s,color .3s; }
        .navbar-poke { background:var(--nav-grad); box-shadow:0 3px 10px rgba(0,0,0,.3); }
        .navbar-poke .navbar-brand { font-family:"Press Start 2P",cursive; font-size:.8rem; color:var(--poke-yellow)!important; }
        .navbar-poke .nav-link { color:#fff!important; font-weight:600; transition:color .2s; }
        .navbar-poke .nav-link:hover,.navbar-poke .nav-link.active { color:var(--poke-yellow)!important; }
        .pokeball-icon { width:24px;height:24px;display:inline-block;border-radius:50%;background:linear-gradient(to bottom,#e3350d 50%,#fff 50%);border:3px solid #333;position:relative;margin-right:6px;vertical-align:middle; }
        .pokeball-icon::after { content:"";position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:7px;height:7px;border-radius:50%;background:#fff;border:2px solid #333; }
        .music-bar { background:var(--music-grad); border-top:1px solid rgba(255,255,255,.12); padding:5px 16px; display:flex; align-items:center; gap:10px; }
        .music-now-playing { font-size:.7rem; color:var(--poke-yellow); font-weight:700; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:280px; flex:1; }
        .track-game { color:rgba(255,255,255,.6); font-weight:400; }
        .music-btn { background:none;border:none;color:#fff;font-size:.95rem;padding:2px 5px;cursor:pointer;transition:color .2s;line-height:1; }
        .music-btn:hover { color:var(--poke-yellow); }
        .music-progress { width:120px;height:3px;border-radius:4px;accent-color:var(--poke-yellow);cursor:pointer; }
        .music-time { font-size:.65rem;color:rgba(255,255,255,.55);white-space:nowrap; }
        .music-vol { width:55px;height:3px;accent-color:var(--poke-yellow);cursor:pointer; }
        .poke-card { border:none;border-radius:16px;box-shadow:0 4px 16px rgba(0,0,0,.1);transition:transform .25s,box-shadow .25s,background .3s;overflow:hidden;background:var(--card-bg); }
        .poke-card:hover { transform:translateY(-6px);box-shadow:0 8px 24px rgba(0,0,0,.18); }
        .poke-card .card-img-top { background:linear-gradient(135deg,#e8eaf6,#fce4ec);padding:12px;height:130px;object-fit:contain; }
        .poke-number { color:#aaa;font-size:.75rem;font-weight:700; }
        .poke-name { font-weight:700;font-size:1rem;text-transform:capitalize;color:var(--text); }
        .type-badge { display:inline-block;padding:2px 10px;border-radius:20px;font-size:.7rem;font-weight:700;color:#fff;text-transform:capitalize;letter-spacing:.5px;margin:2px; }
        .stat-label { font-size:.75rem;font-weight:700;color:#555;text-transform:uppercase;width:80px;display:inline-block; }
        .stat-value { font-size:.78rem;font-weight:700;color:var(--poke-dark);width:34px;display:inline-block;text-align:right;margin-right:8px; }
        .stat-bar-bg { background:#e9ecef;border-radius:10px;height:10px;flex:1; }
        .stat-bar-fill { height:10px;border-radius:10px;transition:width .8s ease; }
        .search-box { border-radius:30px;border:2px solid var(--poke-blue);padding-left:20px; }
        .btn-search { border-radius:30px;background:var(--poke-blue);color:#fff;font-weight:700; }
        .btn-search:hover { background:var(--poke-dark);color:#fff; }
        .offline-badge { background:#ff9800;color:#fff;font-size:.7rem;padding:3px 10px;border-radius:20px;font-weight:700; }

        /* ── Selector de temas ── */
        .theme-selector { display:flex; align-items:center; gap:6px; }
        .theme-dot {
            width:20px; height:20px; border-radius:50%; cursor:pointer;
            border:2px solid rgba(255,255,255,.4); transition:transform .2s,border-color .2s;
            display:inline-block; flex-shrink:0;
        }
        .theme-dot:hover { transform:scale(1.3); border-color:#fff; }
        .theme-dot.active { border-color:#ffcb05; transform:scale(1.2); box-shadow:0 0 6px #ffcb05; }
        .theme-label { font-size:.65rem; color:rgba(255,255,255,.6); white-space:nowrap; }
        footer { background:var(--footer-bg);color:#aaa;font-size:.8rem;padding:18px 0;margin-top:60px;transition:background .3s; }
    </style>
    @yield('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-poke">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <span class="pokeball-icon"></span>PokePAPUS
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="bi bi-list text-white fs-4"></i>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto gap-1 align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="bi bi-house-fill me-1"></i>Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pokemon.*') ? 'active' : '' }}" href="{{ route('pokemon.index') }}">
                        <i class="bi bi-grid-fill me-1"></i>Pokemon
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('favorites.*') ? 'active' : '' }}" href="{{ route('favorites.index') }}">
                        <i class="bi bi-heart-fill me-1"></i>Favoritos
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('minigames.*') ? 'active' : '' }}" href="{{ route('minigames.index') }}">
                        <i class="bi bi-controller me-1"></i>Minijuegos
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                        <i class="bi bi-info-circle-fill me-1"></i>About
                    </a>
                </li>
                <li class="nav-item ms-lg-2 d-flex align-items-center">
                    <div class="theme-selector me-2">
                        <span class="theme-label">Tema:</span>
                        <span class="theme-dot active" data-theme="default" style="background:linear-gradient(135deg,#e3350d,#1a1a2e);" title="Clasico"></span>
                        <span class="theme-dot" data-theme="dark"   style="background:linear-gradient(135deg,#0d0d1a,#4f6ef7);" title="Oscuro"></span>
                        <span class="theme-dot" data-theme="hoenn"  style="background:linear-gradient(135deg,#9B111E,#0077BE);" title="Hoenn"></span>
                        <span class="theme-dot" data-theme="sinnoh" style="background:linear-gradient(135deg,#1E3A8A,#F4A6B8);" title="Sinnoh"></span>
                        <span class="theme-dot" data-theme="alola"  style="background:linear-gradient(135deg,#FF7F11,#6A0DAD);" title="Alola"></span>
                        <span class="theme-dot" data-theme="paldea" style="background:linear-gradient(135deg,#7C3AED,#DC2626);" title="Paldea"></span>
                    </div>
                </li>
                <li class="nav-item ms-lg-0">
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-light rounded-pill dropdown-toggle fw-700" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item text-danger fw-700" type="submit">
                                        <i class="bi bi-box-arrow-right me-2"></i>Cerrar sesion
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="music-bar">
    <i class="bi bi-music-note-beamed" style="color:var(--poke-yellow);font-size:.85rem;flex-shrink:0;"></i>
    <div class="music-now-playing"><span id="nowPlaying">Selecciona play para escuchar</span></div>
    <button class="music-btn" id="btnPrev"><i class="bi bi-skip-start-fill"></i></button>
    <button class="music-btn" id="btnPlay"><i class="bi bi-play-fill" id="playIcon"></i></button>
    <button class="music-btn" id="btnNext"><i class="bi bi-skip-end-fill"></i></button>
    <input type="range" class="music-progress" id="progressBar" value="0" min="0" step="0.1" max="100">
    <span class="music-time" id="musicTime">0:00 / 0:00</span>
    <i class="bi bi-volume-up" style="color:rgba(255,255,255,.6);font-size:.8rem;flex-shrink:0;"></i>
    <input type="range" class="music-vol" id="volBar" value="60" min="0" max="100">
</div>

<main class="container py-4">
    @if(session('status'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @yield('content')
</main>

<footer class="text-center">
    <p class="mb-0">PokePAPUS &copy; {{ date('Y') }} &mdash; Datos de <a href="https://pokeapi.co" class="text-warning" target="_blank">PokeAPI</a></p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
var musicTracks = [
    { file: "music/Pokemon Center.mp3",     name: "Centro Pokemon",      game: "Rojo/Azul (1996)" },
    { file: "music/Title Screen.mp3",        name: "Pantalla de Titulo",  game: "Rojo/Azul (1996)" },
    { file: "music/Twinleaf Town (Day).mp3", name: "Pueblo Hojasgemelas", game: "Diamante/Perla (2006)" },
    { file: "music/Pokemon Gym.mp3",         name: "Gimnasio Pokemon",    game: "Diamante/Perla (2006)" }
];
var musicIndex = 0;
var musicAudio = new Audio();
musicAudio.volume = 0.6;

function musicFmt(s) {
    if (!s || isNaN(s)) return "0:00";
    var m = Math.floor(s / 60);
    var sec = Math.floor(s % 60);
    return m + ":" + (sec < 10 ? "0" : "") + sec;
}

function musicLoad(idx, autoplay) {
    musicIndex = (idx + musicTracks.length) % musicTracks.length;
    var t = musicTracks[musicIndex];
    musicAudio.src = t.file;
    document.getElementById("nowPlaying").innerHTML = "<strong>" + t.name + "</strong> &mdash; <span class='track-game'>" + t.game + "</span>";
    document.getElementById("progressBar").value = 0;
    document.getElementById("musicTime").textContent = "0:00 / 0:00";
    if (autoplay) musicAudio.play().catch(function(){});
}

musicAudio.addEventListener("timeupdate", function() {
    if (musicAudio.duration && !isNaN(musicAudio.duration)) {
        document.getElementById("progressBar").max = musicAudio.duration;
        document.getElementById("progressBar").value = musicAudio.currentTime;
        document.getElementById("musicTime").textContent = musicFmt(musicAudio.currentTime) + " / " + musicFmt(musicAudio.duration);
    }
});
musicAudio.addEventListener("ended",  function() { musicLoad(musicIndex + 1, true); });
musicAudio.addEventListener("play",   function() { document.getElementById("playIcon").className = "bi bi-pause-fill"; });
musicAudio.addEventListener("pause",  function() { document.getElementById("playIcon").className = "bi bi-play-fill"; });
musicAudio.addEventListener("error",  function() {
    document.getElementById("nowPlaying").innerHTML = "<span style='color:#ff8a80;'>No se pudo cargar: " + musicTracks[musicIndex].name + "</span>";
});

document.getElementById("progressBar").addEventListener("input", function() { musicAudio.currentTime = this.value; });
document.getElementById("volBar").addEventListener("input",      function() { musicAudio.volume = this.value / 100; });
document.getElementById("btnPlay").addEventListener("click",     function() { musicAudio.paused ? musicAudio.play().catch(function(){}) : musicAudio.pause(); });
document.getElementById("btnPrev").addEventListener("click",     function() { musicLoad(musicIndex - 1, !musicAudio.paused); });
document.getElementById("btnNext").addEventListener("click",     function() { musicLoad(musicIndex + 1, !musicAudio.paused); });

musicLoad(0, false);
</script>

<script>
// ── SISTEMA DE TEMAS ──
(function() {
    var saved = localStorage.getItem('pokepapus_theme') || 'default';
    applyTheme(saved);

    function applyTheme(theme) {
        if (theme === 'default') {
            document.documentElement.removeAttribute('data-theme');
        } else {
            document.documentElement.setAttribute('data-theme', theme);
        }
        document.querySelectorAll('.theme-dot').forEach(function(dot) {
            dot.classList.toggle('active', dot.dataset.theme === theme);
        });
        localStorage.setItem('pokepapus_theme', theme);
    }

    document.querySelectorAll('.theme-dot').forEach(function(dot) {
        dot.addEventListener('click', function() {
            applyTheme(this.dataset.theme);
        });
    });
})();
</script>
@yield('scripts')
</body>
</html>