<?php include("../includes/header.php"); ?>
<?php include("../includes/navbar.php"); ?>

<h2>Gestión de Técnicos</h2>

<form action="../actions/add_tecnico.php" method="POST">
    <input type="text" name="nombre" placeholder="Nombre del técnico" required>
    <input type="text" name="especialidad" placeholder="Especialidad (Hardware, Software, Red)">
    <input type="number" name="telefono" placeholder="Teléfono">
    <button type="submit">Registrar Técnico</button>
</form>

<section class="lista">
    <h3>Listado de técnicos</h3>
    <!-- Aquí se mostrarán los técnicos -->
</section>

<?php include("../includes/footer.php"); ?>
