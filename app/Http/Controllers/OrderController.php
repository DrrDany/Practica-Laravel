<?php

namespace App\Http\Controllers;

use App\Helpers\OrderHelper;  // Importar el helper

class OrderController extends Controller
{
    // Método para mostrar el resumen del pedido
    public function showOrderSummary()
    {
        // Arreglo de productos con precios y cantidades
        $products = [
            ['price' => 100, 'quantity' => 2],  // Producto 1
            ['price' => 50, 'quantity' => 3],   // Producto 2
        ];

        // Llamamos a la función calculateTotal del helper OrderHelper
        // Aquí estamos pasando el arreglo de productos, el descuento (10%), y los impuestos (15%)
        $total = OrderHelper::calculateTotal($products, 10, 15); 

        // Pasamos el total a la vista
        return view('order.summary', compact('total')); // Pasa el total a la vista
        
        // Este es un comentario para forzar un cambio y hacer commit
    }
}
