<?php
/**Daniel Esteban Castillo Espinel
 * DESARROLLO WEB CON PHP
 * Evidencia 4: Taller "Uso de formularios para transferencia"
 */

session_start();

// En esta parte del codigo se crea la matriz de 5x5 la cual represeneta la ocupación del teatro
if (!isset($_SESSION['teatro'])) {
    $_SESSION['teatro'] = array_fill(0, 5, array_fill(0, 5, 'L'));
}

$mensaje = "";

//Esta condicion se ejecuta solo si el usuario envia datos desde el formulario principal
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fila = $_POST['fila'] - 1;
    $puesto = $_POST['puesto'] - 1;
    $accion = $_POST['accion'];
    $estadoActual = $_SESSION['teatro'][$fila][$puesto];

    //Este switch:case valida el estado de las sillas
    switch ($estadoActual) {
        case 'L':
            if ($accion == 'reservar') {
                $_SESSION['teatro'][$fila][$puesto] = 'R';
            } elseif ($accion == 'comprar') {
                $_SESSION['teatro'][$fila][$puesto] = 'V';
            } else {
                $mensaje = "No se puede liberar una silla que ya está libre.";
            }
            break;

        case 'R':
            if ($accion == 'comprar') {
                $_SESSION['teatro'][$fila][$puesto] = 'V';
            } elseif ($accion == 'liberar') {
                $_SESSION['teatro'][$fila][$puesto] = 'L';
            } else {
                $mensaje = "No se puede reservar una silla ya reservada.";
            }
            break;

        case 'V':
            $mensaje = "No se puede modificar una silla ya vendida.";
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Estado del Teatro</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #eef;
      padding: 20px;
    }
    h2 {
      color: #222;
    }
    table {
      border-collapse: collapse;
      margin-top: 20px;
    }
    td {
      width: 40px;
      height: 40px;
      text-align: center;
      font-weight: bold;
      border: 1px solid #999;
    }
    /*En esta parte del codigo se pinta 
    la silla dependiento del estado 
    en el que se encuentra */
    td.L { background-color: #dff0d8; }   /* Libre - verde claro */
    td.R { background-color: #fcf8e3; }   /* Reservado - amarillo claro */
    td.V { background-color: #f2dede; }   /* Vendido - rojo claro */
    a {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 15px;
      background-color: #337ab7;
      color: white;
      text-decoration: none;
      border-radius: 4px;
    }
    a:hover {
      background-color: #286090;
    }
  </style>
  <script>
    /*En esta partes se puede visualizar el pop up generado con JS en el caso que no se cumpla
    ninguan de las condiciones creadas*/
    
    <?php if ($mensaje != ""): ?>
      alert("<?= $mensaje ?>");
    <?php endif; ?>
  </script>
</head>
<body>
  <h2>Estado actual del teatro</h2>
  <table>
    <?php
    for ($i = 0; $i < 5; $i++) {
        echo "<tr>";
        for ($j = 0; $j < 5; $j++) {
            $estado = $_SESSION['teatro'][$i][$j];
            echo "<td class='$estado'>$estado</td>";
        }
        echo "</tr>";
    }
    ?>
  </table>
  <!--En esta linea de codigo esta la configuración en la cual se devuelve al formulario principal -->
  <a href="index.php">Volver al formulario</a>
</body>
</html>