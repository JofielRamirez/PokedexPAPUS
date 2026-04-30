<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PokePAPUS — Iniciar Sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family:'Nunito',sans-serif; background:linear-gradient(135deg,#1a1a2e,#16213e,#0f3460); min-height:100vh; display:flex; align-items:center; justify-content:center; }
        .auth-card { background:#fff; border-radius:24px; padding:40px 36px; width:100%; max-width:420px; box-shadow:0 20px 60px rgba(0,0,0,.4); }
        .auth-title { font-family:'Press Start 2P',cursive; font-size:1rem; color:#e3350d; text-align:center; margin-bottom:6px; }
        .auth-sub { text-align:center; color:#888; margin-bottom:28px; font-size:.9rem; }
        .pokeball-big { width:60px;height:60px;border-radius:50%;background:linear-gradient(to bottom,#e3350d 50%,#fff 50%);border:5px solid #333;position:relative;margin:0 auto 20px; }
        .pokeball-big::after { content:'';position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:16px;height:16px;border-radius:50%;background:#fff;border:3px solid #333; }
        .btn-poke { background:linear-gradient(135deg,#e3350d,#b71c1c);color:#fff;font-weight:700;border:none;border-radius:30px;padding:10px;width:100%; }
        .btn-poke:hover { background:linear-gradient(135deg,#b71c1c,#7f0000);color:#fff; }
        .form-control { border-radius:12px; border:2px solid #e0e0e0; padding:10px 14px; }
        .form-control:focus { border-color:#e3350d; box-shadow:0 0 0 3px rgba(227,53,13,.15); }
    </style>
</head>
<body>
<div class="auth-card">
    <div class="pokeball-big"></div>
    <h1 class="auth-title">PokePAPUS</h1>
    <p class="auth-sub">Inicia sesión para continuar</p>

    @if($errors->any())
        <div class="alert alert-danger rounded-3 py-2">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-700">Correo electrónico</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                   placeholder="correo@ejemplo.com" required autofocus>
        </div>
        <div class="mb-4">
            <label class="form-label fw-700">Contraseña</label>
            <input type="password" name="password" class="form-control" placeholder="••••••" required>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" name="remember" id="remember">
            <label class="form-check-label" for="remember">Recordarme</label>
        </div>
        <button type="submit" class="btn btn-poke">
            <i class="bi bi-box-arrow-in-right me-2"></i>Iniciar Sesión
        </button>
    </form>

    <hr class="my-3">
    <p class="text-center mb-0 text-muted" style="font-size:.9rem;">
        ¿No tienes cuenta?
        <a href="{{ route('register') }}" class="text-danger fw-700">Regístrate aquí</a>
    </p>
</div>
</body>
</html>