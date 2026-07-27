<?php

/* =====================================================
   Módulo de gestión de pedidos.
   Simula el registro de pedidos utilizando un formulario.
   ===================================================== */

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cliente = $_POST["cliente"];
    $producto = $_POST["producto"];
    $cantidad = $_POST["cantidad"];

  $mensaje = "Pedido registrado correctamente. Gracias por su compra.";

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Gestión de pedidos</title>

    <link rel="stylesheet" href="../css/estilos.css">

    <script src="../js/validaciones.js"></script>

</head>

<body>

<div class="contenedor">

    <h1>Tienda Online</h1>

    <p class="subtitulo">
        Gestión de pedidos
    </p>

    <?php

    if ($mensaje != "") {

        echo "<div class='mensaje'>$mensaje</div>";

    }

    ?>

    <form method="POST" onsubmit="return validarFormulario();">

        <label>Cliente</label>

        <input
            type="text"
            id="cliente"
            name="cliente">

        <label>Producto</label>

        <input
            type="text"
            id="producto"
            name="producto">

        <label>Cantidad</label>

        <input
            type="number"
            id="cantidad"
            name="cantidad">

        <input
            type="submit"
            value="Registrar Pedido">

    </form>

    <a class="volver" href="../index.php">
        ← Volver al inicio
    </a>

</div>

</body>

</html>