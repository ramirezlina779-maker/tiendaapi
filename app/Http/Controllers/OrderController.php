<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    function store(Request $request){
        // 1. Crear la orden
        $orden = new Order();
        $orden->user_id = 1;
        $orden->metodo_pago = 'Tarjeta';
        $orden->save();

        // 2. Recorrer los productos del carrito y guardarlos en oder_product
        $products   = $request->input('product_id');
        $prices     = $request->input('price');
        $cantidades = $request->input('cantidad');

        foreach ($products as $index => $product_id) {
            $orden->products()->attach($product_id, [
                'price'    => $prices[$index],
                'cantidad' => $cantidades[$index],
            ]);
        }

        return redirect('/checkout')->with('success', '¡Orden #' . $orden->id . ' creada correctamente!');
    }
}
