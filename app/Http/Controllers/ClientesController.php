<?php

namespace App\Http\Controllers;

use App\Models\Clientes;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ClientesController extends Controller
{
    

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        
        // $clientes = Clientes::where('estado', 1)->get();

        $clientes = Clientes::where('clientes.estado', 1)->leftJoin('ventas', 'clientes.id', '=', 'ventas.id_cliente')
        ->select('clientes.id', 'clientes.cliente', 'clientes.email', 'clientes.telefono', 'clientes.documento', 'clientes.direccion', 'clientes.fecha_nac', 'clientes.estado', \DB::raw('MAX(ventas.fecha) as ultima_compra'), \DB::raw('COUNT(ventas.id) as cantidad_compras'))
        ->groupBy('clientes.id', 'clientes.cliente', 'clientes.email', 'clientes.telefono', 'clientes.documento', 'clientes.direccion', 'clientes.fecha_nac', 'clientes.estado')
        ->get();

        return view('modulos.ventas.Clientes', compact('clientes'));

    }


    
    public function store(Request $request)
    {
        
        $validarDocumento = request()->validate([

            'documento'=> ['unique:clientes']

        ]);

        $datos = request();

        Clientes::create([

            'cliente'=>$datos["nombre"],
            'email'=>$datos["email"],
            'direccion'=>$datos["direccion"],
            'fecha_nac'=>$datos["fecha_nac"],
            'telefono'=>$datos["telefono"],
            'documento'=>$validarDocumento["documento"],
            'estado'=>1

        ]);

        return redirect('Clientes')->with('success', 'El Cliente ha sido Agregado Correctamente');

    }


    public function ValidarDocumento(Request $request)
    {


        if($request->id == 0){

            $cliente = Clientes::where('documento', $request->documento)->exists();

            if($cliente == null){
                $respuesta = true;
            }else{
                $respuesta = false;
            }

        }else{

            $cliente = Clientes::find($request->id);

            if($cliente->documento != $request->documento){

                $documentoExiste = Clientes::where('documento', $request->documento)->exists();

                if($documentoExiste == null){
                    $respuesta = true;
                }else{
                    $respuesta = false;
                }

            }else{

                $respuesta = false;

            }


        }
        

        return response()->json($respuesta);

    }

   
    public function edit($id_cliente)
    {
        
        $cliente = Clientes::find($id_cliente);

        return response()->json($cliente);

    }

    
    public function update(Request $request)
    {
        
        $datos = request();

        $Cliente = Clientes::find($datos["id"]);

        $Cliente->cliente = $datos["nombre"];
        $Cliente->documento = $datos["documento"];
        $Cliente->email = $datos["email"];
        $Cliente->telefono = $datos["telefono"];
        $Cliente->direccion = $datos["direccion"];
        $Cliente->fecha_nac = $datos["fecha_nac"];

        $Cliente->save();

        return redirect('Clientes')->with('success', 'El Cliente ha sido Actualizado Correctamente');

    }

    

    public function destroy($id_cliente)
    {
        
        Clientes::find($id_cliente)->update(['estado'=>0]);

        return redirect('Clientes');

    }
}
