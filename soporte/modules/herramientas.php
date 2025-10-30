<?php include("../includes/header.php"); ?>
<?php include("../includes/navbar.php"); ?>

<h2>Gestión de Herramientas</h2>

<form action="../actions/add_herramienta.php" method="POST">
    <input type="text" name="nombre" placeholder="Nombre de la herramienta" required>
    <input type="number" name="cantidad" placeholder="Cantidad disponible" required>
    <input type="text" name="estado" placeholder="Estado (nuevo, usado, dañado)">
    <button type="submit">Registrar Herramienta</button>
</form>

<section class="lista">
    <h3>Inventario actual</h3>
    <!-- Aquí se listarán las herramientas -->
</section>

<?php include("../includes/footer.php"); ?>
