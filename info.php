<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<?php
// FUNCIÓN PARA OBTENER EL ELEMENTO CELESTIAL
function obtenerElemento($anio){
    $residuo = ($anio - 4) % 10;

    if($residuo < 0){
        $residuo += 10;
    }

    if($residuo == 0 || $residuo == 1) return "Madera";
    if($residuo == 2 || $residuo == 3) return "Fuego";
    if($residuo == 4 || $residuo == 5) return "Tierra";
    if($residuo == 6 || $residuo == 7) return "Metal";
    if($residuo == 8 || $residuo == 9) return "Agua";
}

// RECIBIR EL AÑO
$anio = $_GET['anio'];
$elemento = obtenerElemento($anio);
?>

<div class="container">
    <h2 class="mb-3">Elemento del Año</h2>

    <h3>Año: <?php echo $anio; ?></h3>
    <hr>

    <p><strong>Elemento correspondiente:</strong></p>
    <p style="font-size: 22px;">
        <?php echo $elemento; ?>
    </p>

    <a href="index.php" class="btn btn-secondary">Regresar</a>
</div>

<?php include 'footer.php'; ?>