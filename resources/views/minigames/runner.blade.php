@extends('layouts.app')
@section('title', 'Pokemon Runner')

@section('styles')
<style>
    .runner-wrap { max-width:800px; margin:0 auto; }
    .runner-card { background:#1a1a2e; border-radius:24px; padding:28px; box-shadow:0 8px 32px rgba(0,0,0,.3); }
    .runner-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; }
    .runner-title { font-family:'Press Start 2P',cursive; font-size:.8rem; color:#ffcb05; }
    .runner-score { font-family:'Press Start 2P',cursive; font-size:.75rem; color:#fff; }
    #gameCanvas { display:block; width:100%; border-radius:14px; cursor:pointer; }
    .runner-instructions { text-align:center; margin-top:14px; color:#aaa; font-size:.82rem; }
    .runner-instructions kbd { background:#333; color:#ffcb05; border-radius:6px; padding:2px 8px; font-size:.78rem; }
    .hi-score { font-family:'Press Start 2P',cursive; font-size:.65rem; color:#ffcb05; }
</style>
@endsection

@section('content')
<div class="runner-wrap">
    <div class="d-flex align-items-center mb-3 gap-2">
        <a href="{{ route('minigames.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
            <i class="bi bi-arrow-left me-1"></i>Minijuegos
        </a>
        <h4 class="fw-700 mb-0 ms-2"><i class="bi bi-controller text-warning me-2"></i>Pokemon Runner</h4>
    </div>

    <div class="runner-card">
        <div class="runner-header">
            <span class="runner-title">POKEMON RUNNER</span>
            <div class="text-end">
                <div class="hi-score">HI <span id="hiScore">0</span></div>
                <div class="runner-score">SCORE <span id="scoreDisplay">0</span></div>
            </div>
        </div>
        <canvas id="gameCanvas" width="780" height="220"></canvas>
        <div class="runner-instructions mt-3">
            <kbd>ESPACIO</kbd> o <kbd>FLECHA ARRIBA</kbd> para saltar &nbsp;|&nbsp; toca la pantalla en movil
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
(function() {
    var canvas  = document.getElementById('gameCanvas');
    var ctx     = canvas.getContext('2d');
    var W       = canvas.width;
    var H       = canvas.height;

    // ── COLORES ──
    var C = {
        bg:      '#1a1a2e',
        ground:  '#e3350d',
        sky:     '#16213e',
        text:    '#ffcb05',
        white:   '#ffffff',
        gray:    '#444466',
        dark:    '#0f0f23',
        red:     '#e3350d',
        yellow:  '#ffcb05',
        green:   '#3CB371',
        blue:    '#1E90FF',
        purple:  '#9400D3',
    };

    // ── ESTADO ──
    var state    = 'idle'; // idle | running | dead
    var score    = 0;
    var hiScore  = 0;
    var frame    = 0;
    var speed    = 5;
    var obstacles= [];
    var clouds   = [];
    var particles= [];
    var groundY  = H - 50;


    // ── AUDIO ENGINE ──
    var runnerAC = null;
    function getAC() {
        if (!runnerAC) runnerAC = new (window.AudioContext || window.webkitAudioContext)();
        return runnerAC;
    }

    function rBeep(freq, dur, type, vol, startTime) {
        try {
            var ac = getAC();
            var t  = startTime !== undefined ? startTime : ac.currentTime;
            var o  = ac.createOscillator();
            var g  = ac.createGain();
            o.connect(g); g.connect(ac.destination);
            o.type = type || 'square';
            o.frequency.setValueAtTime(freq, t);
            g.gain.setValueAtTime(vol || 0.08, t);
            g.gain.exponentialRampToValueAtTime(0.001, t + dur);
            o.start(t); o.stop(t + dur);
        } catch(e) {}
    }

    function soundJump() { rBeep(440, 0.06, 'square', 0.1); setTimeout(function(){ rBeep(550, 0.06, 'square', 0.08); }, 60); }
    function soundDie()  {
        rBeep(400, 0.08, 'sawtooth', 0.12);
        setTimeout(function(){ rBeep(300, 0.08, 'sawtooth', 0.1); }, 100);
        setTimeout(function(){ rBeep(200, 0.2,  'sawtooth', 0.1); }, 200);
    }
    function soundScore() { rBeep(880, 0.04, 'square', 0.06); }

    // Musica de fondo tipo chiptune (loop)
    var bgInterval = null;
    var bgNotes = [262,294,330,349,392,349,330,294, 262,294,330,392,440,392,330,294];
    var bgIdx = 0;
    function playBgNote() {
        if (state !== 'running') return;
        rBeep(bgNotes[bgIdx % bgNotes.length], 0.1, 'square', 0.04);
        bgIdx++;
    }
    function startBgMusic() {
        bgIdx = 0;
        if (bgInterval) clearInterval(bgInterval);
        bgInterval = setInterval(playBgNote, 140);
    }
    function stopBgMusic() {
        if (bgInterval) { clearInterval(bgInterval); bgInterval = null; }
    }

    // ── PIKACHU (jugador) ──
    var pika = {
        x: 80, y: groundY, w: 40, h: 40,
        vy: 0, jumping: false, frame: 0, frameTimer: 0,
        draw: function() {
            var x = this.x, y = this.y;
            // cuerpo
            ctx.fillStyle = '#FFD700';
            ctx.beginPath();
            ctx.ellipse(x+20, y+24, 18, 16, 0, 0, Math.PI*2);
            ctx.fill();
            // cabeza
            ctx.beginPath();
            ctx.ellipse(x+22, y+10, 14, 12, 0, 0, Math.PI*2);
            ctx.fill();
            // orejas izq
            ctx.fillStyle = '#FFD700';
            ctx.beginPath();
            ctx.moveTo(x+8,  y+2);
            ctx.lineTo(x+4,  y-14);
            ctx.lineTo(x+14, y+0);
            ctx.fill();
            ctx.fillStyle = '#1a1a2e';
            ctx.beginPath();
            ctx.moveTo(x+9,  y+1);
            ctx.lineTo(x+6,  y-10);
            ctx.lineTo(x+13, y+0);
            ctx.fill();
            // orejas der
            ctx.fillStyle = '#FFD700';
            ctx.beginPath();
            ctx.moveTo(x+28, y+0);
            ctx.lineTo(x+36, y-14);
            ctx.lineTo(x+32, y+2);
            ctx.fill();
            ctx.fillStyle = '#1a1a2e';
            ctx.beginPath();
            ctx.moveTo(x+29, y+0);
            ctx.lineTo(x+34, y-10);
            ctx.lineTo(x+31, y+1);
            ctx.fill();
            // mejillas
            ctx.fillStyle = '#e3350d';
            ctx.beginPath(); ctx.ellipse(x+10, y+13, 5, 3, 0, 0, Math.PI*2); ctx.fill();
            ctx.beginPath(); ctx.ellipse(x+34, y+13, 5, 3, 0, 0, Math.PI*2); ctx.fill();
            // ojos
            ctx.fillStyle = '#1a1a2e';
            ctx.beginPath(); ctx.ellipse(x+16, y+8, 3, 3, 0, 0, Math.PI*2); ctx.fill();
            ctx.beginPath(); ctx.ellipse(x+28, y+8, 3, 3, 0, 0, Math.PI*2); ctx.fill();
            ctx.fillStyle = '#fff';
            ctx.beginPath(); ctx.ellipse(x+15, y+7, 1, 1, 0, 0, Math.PI*2); ctx.fill();
            ctx.beginPath(); ctx.ellipse(x+27, y+7, 1, 1, 0, 0, Math.PI*2); ctx.fill();
            // cola
            ctx.fillStyle = '#FFD700';
            ctx.beginPath();
            ctx.moveTo(x+36, y+20);
            ctx.lineTo(x+50, y+10);
            ctx.lineTo(x+52, y+18);
            ctx.lineTo(x+42, y+26);
            ctx.fill();
            ctx.fillStyle = '#e3350d';
            ctx.beginPath();
            ctx.moveTo(x+44, y+14);
            ctx.lineTo(x+50, y+10);
            ctx.lineTo(x+52, y+18);
            ctx.lineTo(x+46, y+20);
            ctx.fill();
            // patas (animadas)
            ctx.fillStyle = '#FFD700';
            var legOff = (state === 'running' && !this.jumping) ? Math.sin(frame * 0.3) * 5 : 0;
            ctx.beginPath(); ctx.ellipse(x+14, y+38+legOff,   5, 4, 0, 0, Math.PI*2); ctx.fill();
            ctx.beginPath(); ctx.ellipse(x+26, y+38-legOff,   5, 4, 0, 0, Math.PI*2); ctx.fill();
        },
        jump: function() {
            if (!this.jumping) {
                this.vy = -14;
                this.jumping = true;
                spawnParticles(this.x+20, this.y+40, C.yellow, 5);
                soundJump();
            }
        },
        update: function() {
            this.vy += 0.7;
            this.y  += this.vy;
            if (this.y >= groundY) {
                this.y = groundY;
                this.vy = 0;
                this.jumping = false;
            }
        },
        getBox: function() { return { x: this.x+6, y: this.y+4, w: 28, h: 36 }; }
    };

    // ── TIPOS DE OBSTACULOS ──
    var obstacleTypes = [
        // Gengar
        {
            w: 38, h: 44, color: C.purple,
            draw: function(x, y) {
                // cuerpo
                ctx.fillStyle = '#483D8B';
                ctx.beginPath();
                ctx.ellipse(x+19, y+26, 17, 18, 0, 0, Math.PI*2);
                ctx.fill();
                // cabeza
                ctx.beginPath();
                ctx.ellipse(x+19, y+14, 16, 14, 0, 0, Math.PI*2);
                ctx.fill();
                // puas
                ctx.beginPath();
                ctx.moveTo(x+3,  y+6);
                ctx.lineTo(x+0,  y-4);
                ctx.lineTo(x+10, y+4);
                ctx.fill();
                ctx.beginPath();
                ctx.moveTo(x+18, y+2);
                ctx.lineTo(x+19, y-8);
                ctx.lineTo(x+26, y+2);
                ctx.fill();
                ctx.beginPath();
                ctx.moveTo(x+28, y+4);
                ctx.lineTo(x+36, y-2);
                ctx.lineTo(x+34, y+8);
                ctx.fill();
                // ojos
                ctx.fillStyle = '#e00';
                ctx.beginPath(); ctx.ellipse(x+12, y+12, 5, 5, 0, 0, Math.PI*2); ctx.fill();
                ctx.beginPath(); ctx.ellipse(x+26, y+12, 5, 5, 0, 0, Math.PI*2); ctx.fill();
                ctx.fillStyle = '#fff';
                ctx.beginPath(); ctx.ellipse(x+11, y+11, 2, 2, 0, 0, Math.PI*2); ctx.fill();
                ctx.beginPath(); ctx.ellipse(x+25, y+11, 2, 2, 0, 0, Math.PI*2); ctx.fill();
                // boca
                ctx.fillStyle = '#fff';
                ctx.beginPath();
                ctx.arc(x+19, y+20, 8, 0, Math.PI);
                ctx.fill();
                ctx.fillStyle = '#e00';
                ctx.beginPath(); ctx.ellipse(x+14, y+24, 2, 3, 0, 0, Math.PI*2); ctx.fill();
                ctx.beginPath(); ctx.ellipse(x+19, y+26, 2, 3, 0, 0, Math.PI*2); ctx.fill();
                ctx.beginPath(); ctx.ellipse(x+24, y+24, 2, 3, 0, 0, Math.PI*2); ctx.fill();
            }
        },
        // Geodude (roca)
        {
            w: 36, h: 36, color: '#8B7355',
            draw: function(x, y) {
                ctx.fillStyle = '#8B7355';
                ctx.beginPath();
                ctx.ellipse(x+18, y+20, 16, 16, 0, 0, Math.PI*2);
                ctx.fill();
                // textura roca
                ctx.fillStyle = '#6B5635';
                ctx.beginPath(); ctx.ellipse(x+10, y+14, 5, 4, -0.3, 0, Math.PI*2); ctx.fill();
                ctx.beginPath(); ctx.ellipse(x+24, y+22, 4, 3, 0.2, 0, Math.PI*2); ctx.fill();
                // ojos enojados
                ctx.fillStyle = '#1a1a2e';
                ctx.beginPath(); ctx.ellipse(x+12, y+16, 4, 4, 0, 0, Math.PI*2); ctx.fill();
                ctx.beginPath(); ctx.ellipse(x+24, y+16, 4, 4, 0, 0, Math.PI*2); ctx.fill();
                ctx.fillStyle = '#fff';
                ctx.beginPath(); ctx.ellipse(x+11, y+15, 1.5, 1.5, 0, 0, Math.PI*2); ctx.fill();
                ctx.beginPath(); ctx.ellipse(x+23, y+15, 1.5, 1.5, 0, 0, Math.PI*2); ctx.fill();
                // brazos
                ctx.fillStyle = '#8B7355';
                ctx.beginPath(); ctx.ellipse(x+2,  y+18, 5, 7, -0.4, 0, Math.PI*2); ctx.fill();
                ctx.beginPath(); ctx.ellipse(x+34, y+18, 5, 7,  0.4, 0, Math.PI*2); ctx.fill();
            }
        },
        // Snorlax (gordo bloqueando)
        {
            w: 44, h: 50, color: '#4B8B6B',
            draw: function(x, y) {
                // cuerpo grande
                ctx.fillStyle = '#4B8B6B';
                ctx.beginPath();
                ctx.ellipse(x+22, y+32, 20, 20, 0, 0, Math.PI*2);
                ctx.fill();
                // cabeza
                ctx.fillStyle = '#6BAA8B';
                ctx.beginPath();
                ctx.ellipse(x+22, y+16, 18, 16, 0, 0, Math.PI*2);
                ctx.fill();
                // barriga
                ctx.fillStyle = '#C8A882';
                ctx.beginPath();
                ctx.ellipse(x+22, y+34, 13, 13, 0, 0, Math.PI*2);
                ctx.fill();
                // orejas
                ctx.fillStyle = '#4B8B6B';
                ctx.beginPath(); ctx.ellipse(x+6,  y+6, 6, 5, -0.4, 0, Math.PI*2); ctx.fill();
                ctx.beginPath(); ctx.ellipse(x+38, y+6, 6, 5,  0.4, 0, Math.PI*2); ctx.fill();
                // ojos cerrados (dormido)
                ctx.strokeStyle = '#1a1a2e'; ctx.lineWidth = 2;
                ctx.beginPath(); ctx.arc(x+15, y+14, 4, 0, Math.PI); ctx.stroke();
                ctx.beginPath(); ctx.arc(x+29, y+14, 4, 0, Math.PI); ctx.stroke();
                // ZZZ
                ctx.fillStyle = C.white; ctx.font = 'bold 10px Nunito';
                ctx.fillText('Z', x+38, y+4);
                ctx.fillText('z', x+42, y-2);
            }
        }
    ];

    // ── NUBES ──
    function spawnCloud() {
        clouds.push({ x: W+50, y: 20 + Math.random()*60, w: 60+Math.random()*40, speed: 1+Math.random() });
    }
    function drawCloud(c) {
        ctx.fillStyle = 'rgba(255,255,255,0.08)';
        ctx.beginPath(); ctx.ellipse(c.x,    c.y,    c.w/2, 16, 0, 0, Math.PI*2); ctx.fill();
        ctx.beginPath(); ctx.ellipse(c.x-18, c.y+6,  16,    12, 0, 0, Math.PI*2); ctx.fill();
        ctx.beginPath(); ctx.ellipse(c.x+18, c.y+6,  16,    12, 0, 0, Math.PI*2); ctx.fill();
    }

    // ── PARTICULAS ──
    function spawnParticles(x, y, color, n) {
        for (var i = 0; i < n; i++) {
            particles.push({
                x: x, y: y, color: color,
                vx: (Math.random()-0.5)*6,
                vy: (Math.random()-0.5)*6,
                life: 30
            });
        }
    }

    // ── COLISION ──
    function rectsOverlap(a, b) {
        return a.x < b.x+b.w && a.x+a.w > b.x && a.y < b.y+b.h && a.y+a.h > b.y;
    }

    // ── DIBUJAR SUELO ──
    function drawGround() {
        ctx.fillStyle = C.red;
        ctx.fillRect(0, groundY+40, W, 4);
        // linea de carretera
        ctx.fillStyle = 'rgba(255,255,255,0.15)';
        for (var i = 0; i < W; i += 40) {
            ctx.fillRect((i + frame*speed*0.5) % W, groundY+41, 20, 2);
        }
    }

    // ── PANTALLA INICIO / GAME OVER ──
    function drawOverlay() {
        ctx.fillStyle = 'rgba(26,26,46,0.85)';
        ctx.fillRect(0, 0, W, H);

        if (state === 'idle') {
            ctx.fillStyle = C.yellow;
            ctx.font = 'bold 16px "Press Start 2P"';
            ctx.textAlign = 'center';
            ctx.fillText('POKEMON RUNNER', W/2, H/2-30);
            ctx.fillStyle = C.white;
            ctx.font = '13px "Press Start 2P"';
            ctx.fillText('Presiona ESPACIO para empezar', W/2, H/2+10);
        } else if (state === 'dead') {
            ctx.fillStyle = C.red;
            ctx.font = 'bold 14px "Press Start 2P"';
            ctx.textAlign = 'center';
            ctx.fillText('GAME OVER', W/2, H/2-30);
            ctx.fillStyle = C.white;
            ctx.font = '11px "Press Start 2P"';
            ctx.fillText('SCORE: ' + Math.floor(score), W/2, H/2+5);
            ctx.fillStyle = C.yellow;
            ctx.fillText('Presiona ESPACIO para reiniciar', W/2, H/2+32);
        }
        ctx.textAlign = 'left';
    }

    // ── LOOP PRINCIPAL ──
    function update() {
        if (state !== 'running') return;

        frame++;
        score += 0.1;
        if (Math.floor(score) % 100 === 0 && Math.floor(score) > 0 && Math.floor(score*10) % 10 === 0) soundScore();
        speed = 5 + Math.floor(score / 100) * 0.5;

        // actualizar Pikachu
        pika.update();

        // nubes
        if (frame % 80 === 0) spawnCloud();
        clouds.forEach(function(c) { c.x -= c.speed; });
        clouds = clouds.filter(function(c) { return c.x > -100; });

        // obstaculos
        var minGap = Math.max(60, 120 - Math.floor(score/50)*5);
        if (obstacles.length === 0 || obstacles[obstacles.length-1].x < W - (200 + Math.random()*200)) {
            var type = obstacleTypes[Math.floor(Math.random()*obstacleTypes.length)];
            obstacles.push({ x: W+10, y: groundY+40-type.h, w: type.w, h: type.h, type: type });
        }
        obstacles.forEach(function(o) { o.x -= speed; });
        obstacles = obstacles.filter(function(o) { return o.x > -60; });

        // particulas
        particles.forEach(function(p) { p.x+=p.vx; p.y+=p.vy; p.life--; });
        particles = particles.filter(function(p) { return p.life > 0; });

        // colision
        var pb = pika.getBox();
        for (var i = 0; i < obstacles.length; i++) {
            var ob = { x: obstacles[i].x+4, y: obstacles[i].y+4, w: obstacles[i].w-8, h: obstacles[i].h-8 };
            if (rectsOverlap(pb, ob)) {
                state = 'dead';
                spawnParticles(pika.x+20, pika.y+20, C.yellow, 20);
                soundDie();
                stopBgMusic();
                if (score > hiScore) hiScore = score;
                document.getElementById('hiScore').textContent = Math.floor(hiScore);
                return;
            }
        }

        document.getElementById('scoreDisplay').textContent = Math.floor(score);
    }

    function draw() {
        // fondo
        ctx.fillStyle = C.sky;
        ctx.fillRect(0, 0, W, H);

        // nubes
        clouds.forEach(drawCloud);

        // suelo
        drawGround();

        // obstaculos
        obstacles.forEach(function(o) { o.type.draw(o.x, o.y); });

        // particulas
        particles.forEach(function(p) {
            ctx.globalAlpha = p.life / 30;
            ctx.fillStyle = p.color;
            ctx.beginPath(); ctx.arc(p.x, p.y, 3, 0, Math.PI*2); ctx.fill();
        });
        ctx.globalAlpha = 1;

        // pikachu
        pika.draw();

        if (state !== 'running') drawOverlay();
    }

    function gameLoop() {
        update();
        draw();
        requestAnimationFrame(gameLoop);
    }

    function startGame() {
        if (state === 'idle' || state === 'dead') {
            state     = 'running';
            startBgMusic();
            score     = 0;
            frame     = 0;
            speed     = 5;
            obstacles = [];
            clouds    = [];
            particles = [];
            pika.y    = groundY;
            pika.vy   = 0;
            pika.jumping = false;
            document.getElementById('scoreDisplay').textContent = '0';
        }
    }

    function handleJump() {
        if (state === 'running') {
            pika.jump();
        } else {
            startGame();
        }
    }

    // controles
    document.addEventListener('keydown', function(e) {
        if (e.code === 'Space' || e.code === 'ArrowUp') {
            e.preventDefault();
            handleJump();
        }
    });
    canvas.addEventListener('click', handleJump);
    canvas.addEventListener('touchstart', function(e) { e.preventDefault(); handleJump(); });

    // inicio
    gameLoop();
})();
</script>
@endsection