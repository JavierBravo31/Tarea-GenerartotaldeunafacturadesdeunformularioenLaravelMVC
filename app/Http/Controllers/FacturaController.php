<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FacturaController extends Controller
{
    public function index()
    {
        return view('factura');
    }

    public function calcular(Request $request)
    {
        $validated = $request->validate([
            'cliente' => 'required|string',
            'producto' => 'required|string',
            'cantidad' => 'required|numeric|min:1',
            'precio' => 'required|numeric|min:0',
            'iva' => 'nullable|numeric|min:0'
        ]);

        $cliente = $request->cliente;
        $producto = $request->producto;
        $cantidad = $request->cantidad;
        $precio = $request->precio;
        $iva = $request->iva ?? 12;

        $subtotal = $cantidad * $precio;
        $valorIva = $subtotal * ($iva / 100);
        $total = $subtotal + $valorIva;

        return view('resultado', compact(
            'cliente', 'producto', 'cantidad', 'precio', 'iva', 'subtotal', 'valorIva', 'total'
        ));
    }
}
