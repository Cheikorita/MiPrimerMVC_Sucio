<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Classes\Carta;

class PedidoController extends Controller
{
    // Aqui creamos la funcion de la ruta
    public function index() {
        return view('pedido.index');
    }

    public function create(Request $request) {
        $datos = $request->validate([
            'codigo' => ['required', 'in:A,B,C,D'],
            'unidades' =>  ['required', 'integer', 'min:1'],
        ]);

        // dd($datos);

        session(['pedido'=>$datos]);

        return redirect()->route('pedido.ok');
    }

    public function ok() {

        $pedido = session('pedido'); // dd($pedido); para ver que lleva

        // redireccion si está vacio (si refrescas que no te muestre la seson anterior)
        if (empty($pedido)) {
            return redirect()->route('pedido');
        }

        // Vaciamos la session por seguridad poque la información que necesito ya la tenemos guardada en la variable
        session()->flush();

        // descomponer pedidos
        $letra = $pedido['codigo'];
        $unidades = $pedido['unidades'];

        // Entra la letra de codigo, y el numero unidades (Calcular coste total)
        $carta = Carta::carta();
        foreach ($carta as $producto) {
            $codigo = $producto['codigo'];

            if ( $letra === $codigo ) {
                $precio = $producto['precio'];
                break;
            }
        }

        $base =  $unidades * $precio;
        // metemos ese precio total en la variable pedido que llega a la vista ok
        $pedido['total'] =  $base;


        return view('pedido.ok', [
            'pedido'=> $pedido
        ]);
    }

}
