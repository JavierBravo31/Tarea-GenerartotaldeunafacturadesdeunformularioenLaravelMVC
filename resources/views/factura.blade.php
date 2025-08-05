<!DOCTYPE html>
<html>
<head>
    <title>Factura</title>
</head>
<body>
    <h1>Ingrese los datos de la factura</h1>
    <form method="POST" action="/factura">
        @csrf
        <label>Nombre del cliente:</label>
        <input type="text" name="cliente" required><br><br>

        <label>Producto:</label>
        <input type="text" name="producto" required><br><br>

        <label>Cantidad:</label>
        <input type="number" name="cantidad" required><br><br>

        <label>Precio unitario:</label>
        <input type="number" name="precio" step="0.01" required><br><br>

        <label>IVA (%):</label>
        <input type="number" name="iva" step="0.01" placeholder="Ej. 12"><br><br>

        <button type="submit">Calcular</button>
    </form>
</body>
</html>
