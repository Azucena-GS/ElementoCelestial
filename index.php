<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<link rel="stylesheet" href="estilos.css">

<div class="container">
    <div class="card-custom">
        <h2>Calculadora del Elemento Celestial</h2>

        <form action="info.php" method="GET">
            <label class="fw-bold">Ingresa el año:</label>
            <input type="number" class="form-control mb-3" name="anio" required>

            <button type="submit" class="btn btn-primary">Calcular</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
