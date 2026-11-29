<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Acceso · Papelería</title>
<style>
  * { box-sizing: border-box; font-family: "Segoe UI", system-ui, sans-serif; }
  body {
    margin: 0; min-height: 100vh; display: grid; place-items: center;
    background: #F3F5FB; padding: 20px; color: #1D2433;
  }
  .card {
    width: min(400px, 100%); background: #fff; border-radius: 16px;
    border: 1px solid #DDE3F1; border-top: 8px solid #15213E;
    padding: 32px; box-shadow: 0 12px 30px rgba(21, 33, 62, 0.1);
  }
  h1 { margin: 0 0 6px; font-size: 1.75rem; color: #15213E; }
  p { margin: 0 0 24px; color: #5E6880; font-size: 0.95rem; }
  .field { margin-bottom: 16px; display: flex; flex-direction: column; gap: 6px; }
  label { font-size: 0.85rem; font-weight: 700; color: #5E6880; }
  input[type="email"], input[type="password"] {
    padding: 10px 14px; border: 2px solid #DDE3F1; border-radius: 10px;
    background: #F7F9FD; font-size: 1rem;
  }
  input:focus { outline: none; border-color: #15213E; background: #fff; }
  .check { display: flex; align-items: center; gap: 8px; font-size: 0.9rem; color: #5E6880; margin-bottom: 20px; }
  .btn {
    width: 100%; padding: 12px; border: none; border-radius: 10px;
    background: #15213E; color: #fff; font-size: 1rem; font-weight: 700; cursor: pointer;
  }
  .btn:hover { background: #22335F; }
  .errors {
    margin: 0 0 16px; padding: 10px 14px; background: #FDECEF;
    border-left: 4px solid #E8466B; border-radius: 6px; color: #B02344; font-size: 0.9rem;
  }
</style>
</head>
<body>
  <main class="card">
    <h1>Papelería</h1>
    <p>Inicia sesión para gestionar el inventario.</p>

    @if ($errors->any())
      <div class="errors">
        @foreach ($errors->all() as $error)
          <div>{{ $error }}</div>
        @endforeach
      </div>
    @endif

    <form method="POST" action="{{ url('/login') }}">
      @csrf
      <div class="field">
        <label for="email">Correo electrónico</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
      </div>
      <div class="field">
        <label for="password">Contraseña</label>
        <input id="password" name="password" type="password" required>
      </div>
      <label class="check">
        <input type="checkbox" name="remember"> Mantener sesión iniciada
      </label>
      <button class="btn" type="submit">Entrar</button>
    </form>
  </main>
</body>
</html>