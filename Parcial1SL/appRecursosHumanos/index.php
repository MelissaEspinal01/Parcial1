<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar Sesión - System Dev</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #1f1c2c, #928dab);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-card {
      max-width: 400px;
      width: 100%;
      padding: 2rem;
      border-radius: 15px;
      background: #fff;
      box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    }
    .login-card h2 {
      font-weight: bold;
      color: #333;
    }
    .btn-custom {
      background: #6c63ff;
      color: white;
      transition: 0.3s;
    }
    .btn-custom:hover {
      background: #574fd6;
    }
  </style>
</head>
<body>

  <div class="login-card text-center">
    <h2 class="mb-4">🔐 Iniciar Sesión</h2>

    <form action="validacion.php" method="POST">
      <div class="mb-3 text-start">
        <label for="email" class="form-label">Correo electrónico</label>
        <input type="email" name="email" id="email" class="form-control" required placeholder="Ingresa tu correo">
      </div>

      <div class="mb-3 text-start">
        <label for="pwd" class="form-label">Contraseña</label>
        <input type="password" name="pwd" id="pwd" class="form-control" required placeholder="********">
      </div>

      <button type="submit" class="btn btn-custom w-100">Ingresar</button>
    </form>

    <hr class="my-4">
    <p class="text-muted">© 2025 System Dev</p>
  </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
