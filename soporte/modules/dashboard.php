<?php include("../includes/header.php"); ?>
<?php include("../includes/navbar.php"); ?>

<div class="dashboard">
    <h1>🛠️ Panel de Control Técnico</h1>
    <p class="welcome-text">Sistema de gestión para técnicos y sus servicios</p>

    <div class="cards">
        <a href="mantenimiento.php" class="card">
            <h3>🧰 Mantenimientos</h3>
            <p>Registra y controla los servicios técnicos</p>
        </a>
        <a href="clientes.php" class="card">
            <h3>👥 Clientes</h3>
            <p>Gestiona tu cartera de clientes</p>
        </a>
        <a href="finanzas.php" class="card">
            <h3>💰 Finanzas</h3>
            <p>Control de ingresos y gastos</p>
        </a>
        <a href="tecnicos.php" class="card">
            <h3>👨‍🔧 Técnicos</h3>
            <p>Administra el equipo técnico</p>
        </a>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
