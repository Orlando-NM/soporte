<?php include("../includes/header.php"); ?>
<?php include("../includes/navbar.php"); ?>

<h2>Control Financiero</h2>

<form action="../actions/add_finanza.php" method="POST">
    <input type="text" name="descripcion" placeholder="Descripción" required>
    <input type="number" name="monto" placeholder="Monto (S/.)" required>
    <select name="tipo">
        <option value="Ingreso">Ingreso</option>
        <option value="Gasto">Gasto</option>
    </select>
    <button type="submit">Guardar</button>
</form>

<section class="resumen">
    <h3>Resumen de Ganancias</h3>
    <p>Total Ingresos: S/. 0.00</p>
    <p>Total Gastos: S/. 0.00</p>
    <p>Balance: S/. 0.00</p>
</section>

<?php include("../includes/footer.php"); ?>
