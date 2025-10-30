<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}
include("config/db.php");
include("includes/header.php");
include("includes/navbar.php");
?>

<main class="dashboard">
    <h1>Bienvenido, <?php echo $_SESSION['nombre']; ?> 👋</h1>
    <div class="cards">
        <a href="modules/mantenimiento.php" class="card">Mantenimientos activos</a>
        <a href="modules/finanzas.php" class="card">Panel financiero</a>
        <a href="modules/tecnicos.php" class="card">Técnicos</a>
        <a href="modules/clientes.php" class="card">Clientes</a>
    </div>
</main>

<?php include("includes/footer.php"); ?>
