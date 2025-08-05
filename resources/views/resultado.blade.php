<!DOCTYPE html>
<html>
<head>
    <title>Resultado de la Factura</title>
</head>
<body>
    <h1>Resultado de la Factura</h1>
    <p><strong>Cliente:</strong> {{ $cliente }}</p>
    <p><strong>Producto:</strong> {{ $producto }}</p>
    <p><strong>Cantidad:</strong> {{ $cantidad }}</p>
    <p><strong>Precio unitario:</strong> ${{ number_format($precio, 2) }}</p>
    <p><strong>Subtotal:</strong> ${{ number_format($subtotal, 2) }}</p>
    <p><strong>IVA ({{ $iva }}%):</strong> ${{ number_format($valorIva, 2) }}</p>
    <p><strong>Total a pagar:</strong> ${{ number_format($total, 2) }}</p>

    <a href="/factura">Volver</a>
</body>
</html>
