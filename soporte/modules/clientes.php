<?php include("../includes/header.php"); ?>
<?php include("../includes/navbar.php"); ?>

<h2>Gestión de Clientes</h2>
<form action="../actions/add_cliente.php" method="POST">
    <input type="text" name="nombre" placeholder="Nombre del Cliente" required>
    <input type="text" name="telefono" placeholder="Teléfono o WhatsApp">
    <input type="email" name="correo" placeholder="Correo Electrónico">
    <button type="submit">Registrar Cliente</button>
</form>

<?php include("../includes/footer.php"); ?>
