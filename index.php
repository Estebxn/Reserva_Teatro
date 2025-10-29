<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Sillas - Teatro</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      padding: 20px;
    }
    h2 {
      color: #333;
    }
    form {
      background-color: #fff;
      padding: 15px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      max-width: 300px;
      margin-bottom: 20px;
    }
    label {
      display: block;
      margin-top: 10px;
    }
    input, select {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    input[type="submit"], .estado-btn {
      background-color: #4CAF50;
      color: white;
      border: none;
      margin-top: 15px;
      cursor: pointer;
      padding: 10px;
      width: 100%;
      border-radius: 4px;
      text-align: center;
      text-decoration: none;
      display: block;
    }
    input[type="submit"]:hover, .estado-btn:hover {
      background-color: #45a049;
    }
  </style>
</head>
<body>
  <h2>Reserva de Sillas</h2>

  <!-- Formulario de transacción -->
  <form method="post" action="logica.php">
    <label>Fila (1-5):</label>
    <input type="number" name="fila" min="1" max="5" required>

    <label>Puesto (1-5):</label>
    <input type="number" name="puesto" min="1" max="5" required>

    <label>Acción:</label>
    <select name="accion" required>
      <option value="reservar">Reservar</option>
      <option value="comprar">Comprar</option>
      <option value="liberar">Liberar</option>
    </select>

    <input type="submit" value="Ejecutar">
  </form>

  <!-- Botón para ver estado actual -->
  <form method="get" action="logica.php">
    <input type="submit" class="estado-btn" value="Ver estado actual del teatro">
  </form>
</body>
</html>