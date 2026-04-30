¿@extends("layouts.app")
@section("title", "Trivia Pokemon")

@section("styles")
<style>
    .trivia-wrap { max-width:680px;margin:0 auto; }
    .trivia-card { background:#fff;border-radius:24px;box-shadow:0 8px 32px rgba(0,0,0,.1);padding:36px; }
    .life { display:inline-block;width:28px;height:28px;border-radius:50%;background:#e3350d;margin:2px;transition:background .3s; }
    .life.lost { background:#e0e0e0; }
    .q-number { font-family:"Press Start 2P",cursive;font-size:.65rem;color:#aaa;margin-bottom:8px; }
    .q-text { font-size:1.2rem;font-weight:700;color:#1a1a2e;margin-bottom:28px;line-height:1.5; }
    .opt-btn {
        display:block;width:100%;text-align:left;padding:14px 20px;margin-bottom:10px;
        border:2px solid #e0e0e0;border-radius:14px;background:#fff;font-size:.95rem;
        font-weight:600;color:#1a1a2e;cursor:pointer;transition:all .2s;
    }
    .opt-btn:hover:not(:disabled) { border-color:#3b4cca;background:#f0f4ff; }
    .opt-btn.correct { border-color:#4CAF50;background:#e8f5e9;color:#2e7d32; }
    .opt-btn.wrong   { border-color:#e3350d;background:#fce4ec;color:#b71c1c; }
    .opt-btn.reveal  { border-color:#4CAF50;background:#e8f5e9;color:#2e7d32; }
    .opt-btn:disabled { cursor:default; }
    .feedback { border-radius:14px;padding:14px 20px;margin-top:8px;font-weight:700;font-size:.95rem; }
    .feedback.ok  { background:#e8f5e9;color:#2e7d32; }
    .feedback.bad { background:#fce4ec;color:#b71c1c; }
    .score-bar { height:8px;border-radius:8px;background:#e9ecef;margin-bottom:24px; }
    .score-fill { height:8px;border-radius:8px;background:linear-gradient(90deg,#e3350d,#ff9800);transition:width .4s; }
    .result-icon { font-size:4rem;margin-bottom:12px; }
</style>
@endsection

@section("content")
<div class="trivia-wrap">
    <div class="d-flex align-items-center mb-3 gap-2">
        <a href="{{ route("minigames.index") }}" class="btn btn-sm btn-outline-secondary rounded-pill">
            <i class="bi bi-arrow-left me-1"></i>Minijuegos
        </a>
        <h4 class="fw-700 mb-0 ms-2"><i class="bi bi-patch-question-fill text-danger me-2"></i>Trivia Pokemon</h4>
    </div>

    <div class="trivia-card">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div id="livesDisplay">
                <span class="life" id="l1"></span>
                <span class="life" id="l2"></span>
                <span class="life" id="l3"></span>
            </div>
            <div class="text-muted small fw-700">Puntos: <span id="scoreVal">0</span></div>
        </div>

        <div class="score-bar mb-1"><div class="score-fill" id="progressFill" style="width:0%"></div></div>
        <p class="q-number" id="qNumber">Pregunta 1 de 10</p>

        <div id="gameScreen">
            <p class="q-text" id="questionText"></p>
            <div id="optionsContainer"></div>
            <div id="feedbackBox" style="display:none;" class="feedback"></div>
            <button class="btn btn-danger rounded-pill px-4 fw-700 mt-3" id="nextBtn" style="display:none;">
                Siguiente <i class="bi bi-arrow-right ms-1"></i>
            </button>
        </div>

        <div id="resultScreen" style="display:none;text-align:center;">
            <div class="result-icon" id="resultIcon"></div>
            <h3 class="fw-700" id="resultTitle"></h3>
            <p class="text-muted" id="resultMsg"></p>
            <p class="fs-4 fw-700 text-danger" id="resultScore"></p>
            <button class="btn btn-danger rounded-pill px-5 fw-700 mt-2" id="restartBtn">
                <i class="bi bi-arrow-repeat me-2"></i>Jugar de nuevo
            </button>
        </div>
    </div>
</div>
@endsection

@section("scripts")
<script>
(function() {
    var triviaQuestions = [
        { q:"Cual es el Pokemon inicial de tipo fuego en la primera generacion?", opts:["Charmander","Squirtle","Bulbasaur","Pikachu"], a:0 },
        { q:"De que tipo es Gengar?", opts:["Psiquico / Veneno","Fantasma / Veneno","Oscuro / Fantasma","Fantasma / Psiquico"], a:1 },
        { q:"Cuantos Pokemon hay en la primera generacion?", opts:["100","150","151","152"], a:2 },
        { q:"Que Pokemon evoluciona de Magikarp?", opts:["Dragonite","Gyarados","Lapras","Vaporeon"], a:1 },
        { q:"Cual es el Pokemon mas pesado de los originales?", opts:["Snorlax","Golem","Onix","Rhydon"], a:0 },
        { q:"De que juego es el soundtrack de Ciudad Lavanda?", opts:["Gold/Silver","Ruby/Sapphire","Red/Blue","Diamond/Pearl"], a:2 },
        { q:"Que tipo tiene ventaja sobre el tipo Agua?", opts:["Fuego","Planta","Electrico","Hielo"], a:1 },
        { q:"Como se llama el rival del protagonista en Pokemon Rojo/Azul?", opts:["Gary","Silver","Barry","Brendan"], a:0 },
        { q:"Cual es el numero de Pokedex de Pikachu?", opts:["#024","#025","#026","#035"], a:1 },
        { q:"Que objeto se necesita para evolucionar a Eevee en Vaporeon?", opts:["Piedra Fuego","Piedra Trueno","Piedra Agua","Piedra Hoja"], a:2 },
        { q:"En que generacion aparece por primera vez el tipo Acero?", opts:["Primera","Segunda","Tercera","Cuarta"], a:1 },
        { q:"Cual es el Pokemon legendario de Pokemon Rojo?", opts:["Zapdos","Moltres","Articuno","Mewtwo"], a:3 },
        { q:"Cuantas insignias hay que ganar en Kanto?", opts:["6","7","8","9"], a:2 },
        { q:"De que tipo es Clefairy?", opts:["Normal","Hada","Normal/Hada","Psiquico"], a:0 },
        { q:"Que ciudad alberga el Gimnasio de tipo Fantasma en Kanto?", opts:["Ciudad Azulona","Ciudad Lavanda","Ciudad Carmin","Ciudad Plateada"], a:0 },
    ];

    var TOTAL = 10;
    var MAX_LIVES = 3;
    var triviaQuestionList = [];
    var triviaIndex = 0;
    var triviaLives = MAX_LIVES;
    var triviaScore = 0;
    var triviaAnswered = false;

    function shuffleArr(arr) { return arr.sort(function() { return Math.random() - .5; }); }

    function startGame() {
        triviaQuestionList = shuffleArr(triviaQuestions.slice()).slice(0, TOTAL);
        triviaIndex = 0;
        triviaLives = MAX_LIVES;
        triviaScore = 0;
        triviaAnswered = false;
        document.getElementById("gameScreen").style.display = "";
        document.getElementById("resultScreen").style.display = "none";
        updateLives();
        showQuestion();
    }

    function updateLives() {
        for (var i = 1; i <= 3; i++) {
            document.getElementById("l" + i).className = "life" + (i > triviaLives ? " lost" : "");
        }
    }

    function showQuestion() {
        triviaAnswered = false;
        var q = triviaQuestionList[triviaIndex];
        document.getElementById("qNumber").textContent = "Pregunta " + (triviaIndex + 1) + " de " + TOTAL;
        document.getElementById("progressFill").style.width = (triviaIndex / TOTAL * 100) + "%";
        document.getElementById("questionText").textContent = q.q;
        document.getElementById("feedbackBox").style.display = "none";
        document.getElementById("nextBtn").style.display = "none";
        document.getElementById("scoreVal").textContent = triviaScore;

        var container = document.getElementById("optionsContainer");
        container.innerHTML = "";
        q.opts.forEach(function(opt, i) {
            var btn = document.createElement("button");
            btn.className = "opt-btn";
            btn.textContent = opt;
            btn.addEventListener("click", function() { selectAnswer(i); });
            container.appendChild(btn);
        });
    }

    function selectAnswer(idx) {
        if (triviaAnswered) return;
        triviaAnswered = true;
        var q = triviaQuestionList[triviaIndex];
        var btns = document.querySelectorAll(".opt-btn");
        btns.forEach(function(b) { b.disabled = true; });

        var fb = document.getElementById("feedbackBox");
        fb.style.display = "block";

        if (idx === q.a) {
            btns[idx].classList.add("correct");
            fb.className = "feedback ok";
            fb.innerHTML = "<i class='bi bi-check-circle-fill me-2'></i>Correcto!";
            soundCorrect();
            triviaScore += 10;
        } else {
            btns[idx].classList.add("wrong");
            btns[q.a].classList.add("reveal");
            fb.className = "feedback bad";
            fb.innerHTML = "<i class='bi bi-x-circle-fill me-2'></i>Incorrecto. La respuesta era: <strong>" + q.opts[q.a] + "</strong>";
            soundWrong();
            triviaLives--;
            updateLives();
        }

        document.getElementById("scoreVal").textContent = triviaScore;

        if (triviaLives === 0 || triviaIndex + 1 >= TOTAL) {
            setTimeout(showResult, 1200);
            return;
        }
        document.getElementById("nextBtn").style.display = "inline-block";
    }

    function showResult() {
        document.getElementById("gameScreen").style.display = "none";
        document.getElementById("resultScreen").style.display = "block";
        document.getElementById("progressFill").style.width = "100%";

        var pct = triviaScore / (TOTAL * 10) * 100;
        var icon, title, msg;
        if (triviaLives === 0) {
            icon = "<i class='bi bi-heartbreak-fill text-danger' style='font-size:4rem;'></i>";
            title = "Game Over";
            msg = "Te quedaste sin vidas. Sigue practicando!";
        } else if (pct >= 80) {
            icon = "<i class='bi bi-trophy-fill text-warning' style='font-size:4rem;'></i>";
            title = "Maestro Pokemon!";
            msg = "Impresionante, tienes un conocimiento excepcional.";
        } else if (pct >= 50) {
            icon = "<i class='bi bi-star-fill text-warning' style='font-size:4rem;'></i>";
            title = "Buen trabajo!";
            msg = "Vas por buen camino, Entrenador.";
        } else {
            icon = "<i class='bi bi-emoji-neutral-fill text-secondary' style='font-size:4rem;'></i>";
            title = "Puedes mejorar";
            msg = "Sigue entrenando y vuelve a intentarlo.";
        }

        document.getElementById("resultIcon").innerHTML = icon;
        document.getElementById("resultTitle").textContent = title;
        document.getElementById("resultMsg").textContent = msg;
        document.getElementById("resultScore").textContent = "Puntuacion: " + triviaScore + " / " + (TOTAL * 10);
        document.getElementById("qNumber").textContent = "Resultado final";
    }


// ── SONIDOS TRIVIA ──
var triviaAudio = null;
function getTriviaAudio() {
    if (!triviaAudio) triviaAudio = new (window.AudioContext || window.webkitAudioContext)();
    return triviaAudio;
}

function playBeep(freq, duration, type, vol) {
    try {
        var ac = getTriviaAudio();
        var osc = ac.createOscillator();
        var gain = ac.createGain();
        osc.connect(gain);
        gain.connect(ac.destination);
        osc.type = type || 'square';
        osc.frequency.setValueAtTime(freq, ac.currentTime);
        gain.gain.setValueAtTime((vol || 0.15), ac.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.001, ac.currentTime + duration);
        osc.start(ac.currentTime);
        osc.stop(ac.currentTime + duration);
    } catch(e) {}
}

function playMelody(notes) {
    var t = 0;
    notes.forEach(function(n) {
        setTimeout(function() { playBeep(n[0], n[1], n[2] || 'square', n[3] || 0.12); }, t);
        t += n[1] * 1000 + 20;
    });
}

function soundCorrect() {
    playMelody([
        [523, 0.1], [659, 0.1], [784, 0.15]
    ]);
}

function soundWrong() {
    playMelody([
        [300, 0.08, 'sawtooth'], [200, 0.15, 'sawtooth']
    ]);
}

function soundStart() {
    playMelody([
        [262, 0.08], [330, 0.08], [392, 0.08], [523, 0.15]
    ]);
}

function soundGameOver() {
    playMelody([
        [392, 0.1], [330, 0.1], [262, 0.1], [196, 0.25, 'sawtooth']
    ]);
}

function soundVictory() {
    playMelody([
        [523, 0.08], [659, 0.08], [784, 0.08], [1047, 0.08],
        [784, 0.08], [1047, 0.2]
    ]);
}

    document.getElementById("nextBtn").addEventListener("click", function() {
        triviaIndex++;
        showQuestion();
    });
    document.getElementById("restartBtn").addEventListener("click", startGame);

    startGame();
    soundStart();
})();
</script>
@endsection