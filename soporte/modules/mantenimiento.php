<?php include("../includes/header.php"); ?>
<?php include("../includes/navbar.php"); ?>

<h2>🔧 Registro de Mantenimientos</h2>

<div class="form-container">
    <form action="../actions/add_mantenimiento.php" method="POST">
        <div class="form-group">
            <label for="equipo">📱 Equipo</label>
            <input type="text" id="equipo" name="equipo" placeholder="Ej: Laptop HP, Impresora Epson" required>
        </div>
        
        <div class="form-group">
            <label for="problema">⚠️ Problema Reportado</label>
            <textarea id="problema" name="problema" placeholder="Describe el problema del equipo" required></textarea>
        </div>
        
        <div class="form-group">
            <label for="precio">💵 Costo del Servicio</label>
            <input type="number" id="precio" name="precio" placeholder="S/." required>
        </div>
        
        <div class="form-group">
            <label for="cliente">👤 Cliente</label>
            <input type="text" id="cliente" name="cliente" placeholder="Nombre del cliente" required>
        </div>
        
        <div class="form-group">
            <label for="estado">🔄 Estado del Servicio</label>
            <select id="estado" name="estado" required>
                <option value="Pendiente">⏳ Pendiente</option>
                <option value="En Proceso">🔄 En Proceso</option>
                <option value="Finalizado">✅ Finalizado</option>
            </select>
        </div>
        
        <button type="submit">📝 Registrar Mantenimiento</button>
    </form>
</div>

<section class="lista">
    <h3>Listado de mantenimientos</h3>
    <!-- Aquí se mostrarán los mantenimientos registrados -->
</section>

<?php include("../includes/footer.php"); ?>
