<?php

namespace App\Http\Controllers;

use App\Models\Ventas;
use App\Models\Sucursales;
use App\Models\Clientes;
use App\Models\Productos;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use TCPDF;

class VentasController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function VerVentas()
    {
        
        $sucursales = Sucursales::where('estado', 1)->get();
        $clientes = Clientes::where('estado', 1)->get();
        $ventas = Ventas::all();

        return view('modulos.ventas.Ventas', compact('sucursales', 'clientes', 'ventas'));

    }

  
   
    public function CrearVenta(Request $request)
    {
        
        $datos = request();

        $UltimaVenta = Ventas::orderBy('id', 'desc')->where('id_sucursal', $datos["id_sucursal"])->first();

        if($UltimaVenta == null){
            $codigo = $datos["id_sucursal"]*10000;
        }else{
            $codigo = $UltimaVenta["codigo"]+ 1;
        }

        Ventas::create([

            'id_sucursal'=>$datos["id_sucursal"],
            'id_vendedor'=>$datos["id_vendedor"],
            'id_cliente'=>$datos["id_cliente"],
            'codigo'=>$codigo,
            'impuesto'=>0,
            'neto'=>0,
            'total'=>0,
            'metodo_pago'=>'',
            'estado'=>'Creada'

        ]);

        $nuevaVenta = Ventas::orderBy('id', 'desc')->first();

        return redirect('Venta/'.$nuevaVenta["id"]);

    }

    
    public function AdministrarVenta($id_venta)
    {
        
        $venta = Ventas::find($id_venta);

        $productos = Productos::leftJoin('venta_productos', function($join) use ($id_venta) {
            $join->on('productos.id', '=', 'venta_productos.id_producto')
            ->where('venta_productos.id_venta', $id_venta);
        })
        ->select('productos.*', 'venta_productos.id as en_venta')
        ->get();


        return view('modulos.ventas.Venta', compact('venta', 'productos'));

    }

   
    public function AgregarProductoVenta(Request $request)
    {
        
        $producto = Productos::find($request->idProducto);

        DB::table('venta_productos')->insert([

            'id_venta'=>$request->idVenta,
            'id_producto'=>$producto->id,
            'cantidad'=> 1,
            'precio'=>$producto->precio_venta

        ]);

        Ventas::find($request->idVenta)->update(['estado'=>'En Proceso']);

        return response()->json([

            'id'=>$producto->id,
            'descripcion'=>$producto->descripcion,
            'stock'=>$producto->stock,
            'cantidad'=>1,
            'precio_venta'=>$producto->precio_venta

        ]);

    }


    public function CargarProductosVenta($id_venta)
    {

        $productos = DB::table('venta_productos')
        ->join('productos', 'venta_productos.id_producto', '=', 'productos.id')
        ->where('venta_productos.id_venta', $id_venta)
        ->get();

        return response()->json(['productos'=>$productos]);

    }

    
    public function QuitarProductoVenta(Request $request)
    {
       
        DB::table('venta_productos')->where('id_venta', $request->idVenta)
        ->where('id_producto', $request->idProducto)->delete();

    }


    public function FinalizarVenta(Request $request)
    {
        
        $idVenta = $request->idVenta;
        $productos = $request->productos;
        $pagos = $request->pago[0];

        foreach ($productos as $productoData) {
            
            $producto = Productos::find($productoData["id"]);

            DB::table('venta_productos')->where('id_venta', $idVenta)
            ->where('id_producto', $productoData["id"])
            ->update([

                'cantidad'=>$productoData["cantidad"],
                'precio'=>$productoData["precio"]

            ]);

            $nuevoStock = $producto->stock - $productoData["cantidad"];

            $producto->stock = $nuevoStock;

            $nuevoProductoVenta = $producto->ventas + 1;

            $producto->ventas = $nuevoProductoVenta;

            $producto->save();

        }


        $venta = Ventas::find($idVenta);
        $venta->impuesto = $pagos["impuesto"];
        $venta->neto = $pagos["neto"];
        $venta->total = $pagos["total"];
        $venta->metodo_pago = $pagos["metodo_pago"];
        $venta->estado = 'Finalizada';

        $venta->save();


    }

    
    public function EliminarVenta($id_venta)
    {
        
        $venta = Ventas::find($id_venta);

        if($venta->estado != 'Finalizada'){

            $venta->delete();
            DB::table('venta_productos')->where('id_venta', $id_venta)->delete();

        }

        return redirect('Ventas');

    }


    public function Factura($id_venta)
    {

        $pdf = new TCPDF();

        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetTitle('System POS');

        $pdf->AddPage();

        $logoPath = public_path('storage/plantilla/logo-negro-bloque.png');

        $venta = Ventas::find($id_venta);

        $html = '<table>

                    <tr>

                        <td style="width:150px"><img src="'.$logoPath.'" width="50"></td>

                        <td style="background-color:white; width:140px">

                            <div style="font-size:8.5px; text-align:right; line-height:15px">

                                <br>
                                NIT: 71.759.963-9
                                <br>
                                Dirección: Calle 3-558

                            </div>

                        </td>

                        <td style="background-color:white; width:140px">

                            <div style="font-size:8.5px; text-align:right; line-height:15px">

                                <br>
                                Teléfono: 300 786 52 49
                                <br>
                                ventas@possystem.com.ar

                            </div>

                        </td>

                        <td style="background-color:white; width:110px; text-align:center; color:red;">
                            <br><br>
                            FACTURA N° '.$venta->codigo.'

                        </td>

                    </tr>

                </table>

                <table>

                    <tr>

                        <td style="width:540px"></td>

                    </tr>

                </table>


                <table style="font-size:10px; padding:5px 10px">

                    <tr>

                        <td style="width:340px; background-color:white; border: 1px solid #666">

                            Cliente: '.$venta->CLIENTE->cliente.'

                        </td>

                        <td style="width:200px; background-color:white; border: 1px solid #666">

                            Fecha: '.$venta->fecha.'

                        </td>

                    </tr>

                    <tr>

                        <td style="width:540px; background-color:white; border: 1px solid #666">

                            Vendedor: '.$venta->VENDEDOR->name.'

                        </td>

                    </tr>

                    <tr>

                        <td style="width:540px; background-color:white; border-bottom: 1px solid #666">
                        </td>

                    </tr>

                </table>

                ';

        $html .= '<table style="font-size:10px; padding: 5px 10px;">

                    <tr>

                        <td style="border: 1px solid #666; background-color:white; width:260p; text-align:center">

                            Producto

                        </td>

                        <td style="border: 1px solid #666; background-color:white; width:80p; text-align:center">

                            Cantidad

                        </td>

                        <td style="border: 1px solid #666; background-color:white; width:100p; text-align:center">

                            Valor Unit.

                        </td>

                        <td style="border: 1px solid #666; background-color:white; width:100p; text-align:center">

                            Valor Total

                        </td>

                    </tr>

                </table>';


                $productosVenta = DB::table('venta_productos')
                ->join('productos', 'venta_productos.id_producto', '=', 'productos.id')
                ->where('venta_productos.id_venta', $id_venta)->get();

                foreach($productosVenta as $producto){

                    $html .= '<table style="font-size:10px; padding: 5px 10px;">

                                <tr>

                                    <td style="border: 1px solid #666; background-color:white; width:260p; text-align:center">

                                        '.$producto->descripcion.'

                                    </td>

                                    <td style="border: 1px solid #666; background-color:white; width:80p; text-align:center">

                                        '.$producto->cantidad.'

                                    </td>

                                    <td style="border: 1px solid #666; background-color:white; width:100p; text-align:center">

                                        '.$producto->precio_venta.'

                                    </td>

                                    <td style="border: 1px solid #666; background-color:white; width:100p; text-align:center">

                                        '.$producto->precio_venta * $producto->cantidad .'

                                    </td>

                                </tr>

                            </table>';


                }

                $html .= '<table style="font-size:10px; padding: 5px 10px;">

                            <tr>

                                <td style="color: #333; background-color:white; width340px; text-align:center"></td>

                                <td style="border-bottom: 1px solid #666; background-color:white; width100px; text-align:center"></td>
                                <td style="border-bottom: 1px solid #666; background-color:white; width100px; text-align:center"></td>

                            </tr>

                            <tr>

                                <td style="border-right: 1px solid #666; color: #333; background-color:white; width340px; text-align:center"></td>

                                <td style="border: 1px solid #666; background-color:white; width100px; text-align:center">
                                    Neto
                                </td>
                                
                                <td style="border: 1px solid #666; background-color:white; width100px; text-align:center">

                                    $ '.number_format($venta->neto, 2, '.', ',').'

                                </td>

                            </tr>

                            <tr>

                                <td style="border-right: 1px solid #666; color: #333; background-color:white; width340px; text-align:center"></td>

                                <td style="border: 1px solid #666; background-color:white; width100px; text-align:center">
                                    Impuesto
                                </td>
                                
                                <td style="border: 1px solid #666; background-color:white; width100px; text-align:center">

                                    % '.$venta->impuesto.'

                                </td>

                            </tr>

                            <tr>

                                <td style="border-right: 1px solid #666; color: #333; background-color:white; width340px; text-align:center"></td>

                                <td style="border: 1px solid #666; background-color:white; width100px; text-align:center">
                                    Total
                                </td>
                                
                                <td style="border: 1px solid #666; background-color:white; width100px; text-align:center">

                                    $ '.number_format($venta->total, 2, '.', ',').'

                                </td>

                            </tr>

                        </table>';




        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->Output('Factura-'.$venta->codigo.'.pdf', 'I');

    }



    public function Reportes()
    {

        if(auth()->user()->rol == 'Administrador'){
            $ventas = Ventas::orderBy('id', 'asc')->get();
        }else{
            $ventas = Ventas::orderBy('id', 'asc')->where('id_sucursal', auth()->user()->id_sucursal)->get();
        }

        // Primer Gráfico
        $arrayFechas = array();
        $sumaPagoMes = array();

        foreach($ventas as $venta){

            $fecha = substr($venta->fecha, 0, 7);

            $arrayFechas[] = $fecha;

            if(!isset($sumaPagoMes[$fecha])){

                $sumaPagoMes[$fecha] = 0;

            }

            $sumaPagoMes[$fecha] += $venta->total;

        }

        $noRepetirFechas = array_unique($arrayFechas);


        // Segundo Gráfico
        if(auth()->user()->rol == 'Administrador'){
            $ventas2 = Ventas::pluck('id')->toArray();
        }else{
            $ventas2 = Ventas::orderBy('id', 'asc')->where('id_sucursal', auth()->user()->id_sucursal)->pluck('id')->toArray();
        }

        $totalVentas = count($ventas2);

        $totalProductosVendidos = db::table('venta_productos')
        ->whereIn('venta_productos.id_venta', $ventas2)
        ->count();

        $productosMasVendidos = DB::table('venta_productos')
        ->join('productos', 'venta_productos.id_producto', '=', 'productos.id')
        ->whereIn('venta_productos.id_venta', $ventas2)
        ->select(

            'venta_productos.id_producto',
            'productos.descripcion',
            'productos.imagen',
            DB::raw('COUNT(*) as ventas'),
            DB::raw('ROUND((COUNT(*) / '.$totalProductosVendidos.') * 100, 2) as porcentaje')

        )
        ->groupBy('venta_productos.id_producto', 'productos.descripcion', 'productos.imagen')
        ->orderByDesc('ventas')
        ->take(10)->get();

        $colores = array( '#f56954', '#00a65a', '#f39c12', '#00c0ef');


        // TERCER GRÁFICO
        $usuarios = User::all();
        $sumaTotalVendedores = [];

        foreach($ventas as $valueVentas){

            foreach($usuarios as $valueUsuarios){

                if($valueUsuarios["id"] == $valueVentas["id_vendedor"]){

                    $nombreVendedor = $valueUsuarios["name"];

                    if(!isset($sumaTotalVendedores[$nombreVendedor])){

                        $sumaTotalVendedores[$nombreVendedor] = 0;

                    }

                    $sumaTotalVendedores[$nombreVendedor] += $valueVentas["neto"];

                }

            }

        }

        $noRepetirNombres = array_keys($sumaTotalVendedores);



        // CUARTO GRÁFICO
        $clientes = Clientes::all();
        $sumaTotalClientes = [];

        foreach($ventas as $valueVentas){

            foreach($clientes as $valueClientes){

                if($valueClientes["id"] == $valueVentas["id_cliente"]){

                    $nombreCliente = $valueClientes["cliente"];

                    if(!isset($sumaTotalClientes[$nombreCliente])){

                        $sumaTotalClientes[$nombreCliente] = 0;

                    }

                    $sumaTotalClientes[$nombreCliente] += $valueVentas["neto"];

                }

            }

        }

        $noRepetirClientes = array_keys($sumaTotalClientes);

        $ruta_PDF = "Reportes-Ventas-PDF";

        $sucursales = Sucursales::where('estado', 1)->get();

        return view('modulos.ventas.Reportes', compact('noRepetirFechas', 'sumaPagoMes', 'productosMasVendidos', 'colores', 'noRepetirNombres', 'sumaTotalVendedores', 'noRepetirClientes', 'sumaTotalClientes', 'ruta_PDF', 'sucursales'));

    }


    public function ReportesPDF()
    {

        $pdf = new TCPDF();
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetTitle('System POS');
        $pdf->AddPage();


        if(auth()->user()->rol == 'Administrador'){
            $ventas = Ventas::orderBy('id', 'asc')->get();
        }else{
            $ventas = Ventas::orderBy('id', 'asc')->where('id_sucursal', auth()->user()->id_sucursal)->get();
        }


        $html = '<h2>Ventas</h2>
                <table style="font-size:10px; padding:5px 10px;">

                    <tr>

                        <td style="border: 1px solid #666; background-color:white; text-align:center">Código</td>

                        <td style="border: 1px solid #666; background-color:white; text-align:center">Cliente</td>

                        <td style="border: 1px solid #666; background-color:white; text-align:center">Vendedor</td>

                        <td style="border: 1px solid #666; background-color:white; text-align:center">Productos</td>

                        <td style="border: 1px solid #666; background-color:white; text-align:center">Total</td>

                        <td style="border: 1px solid #666; background-color:white; text-align:center">Fecha</td>


                    </tr>

                </table>';

                foreach($ventas as $venta){

                    $productosVenta = DB::table('venta_productos')
                    ->join('productos', 'venta_productos.id_producto', '=', 'productos.id')
                    ->where('venta_productos.id_venta', $venta->id)->get();

                    $productos = '';

                    foreach($productosVenta as $productoVenta){

                        $productos .= $productoVenta->descripcion.' x '.$productoVenta->cantidad.'<br>';

                    }


                    $html .= '<table style="font-size:10px; padding:5px 10px;">

                            <tr>

                                <td style="border: 1px solid #666; background-color:white; text-align:center">'.$venta->codigo.'</td>

                                <td style="border: 1px solid #666; background-color:white; text-align:center">'.$venta->CLIENTE->cliente.'</td>

                                <td style="border: 1px solid #666; background-color:white; text-align:center">'.$venta->VENDEDOR->name.'</td>

                                <td style="border: 1px solid #666; background-color:white; text-align:center">'.$productos.'</td>

                                <td style="border: 1px solid #666; background-color:white; text-align:center">'.$venta->total.'</td>

                                <td style="border: 1px solid #666; background-color:white; text-align:center">'.$venta->fecha.'</td>


                            </tr>

                        </table>';

                }


        $html .= '<hr>
            <h2>Productos más Vendidos</h2>
            <table style="font-size:10px; padding:5px 10px;">

                <tr>

                    <td style="border: 1px solid #666; background-color:white; text-align:center">Producto</td>

                    <td style="border: 1px solid #666; background-color:white; text-align:center">Cantidad</td>

                    <td style="border: 1px solid #666; background-color:white; text-align:center">Porcentaje</td>

                </tr>

            </table>';


        if(auth()->user()->rol == 'Administrador'){
            $ventas2 = Ventas::pluck('id')->toArray();
        }else{
            $ventas2 = Ventas::orderBy('id', 'asc')->where('id_sucursal', auth()->user()->id_sucursal)->pluck('id')->toArray();
        }

        $totalVentas = count($ventas2);

        $totalProductosVendidos = db::table('venta_productos')
        ->whereIn('venta_productos.id_venta', $ventas2)
        ->count();

        $productosMasVendidos = DB::table('venta_productos')
        ->join('productos', 'venta_productos.id_producto', '=', 'productos.id')
        ->whereIn('venta_productos.id_venta', $ventas2)
        ->select(

            'venta_productos.id_producto',
            'productos.descripcion',
            'productos.ventas',
            DB::raw('COUNT(*) as ventas'),
            DB::raw('ROUND((COUNT(*) / '.$totalProductosVendidos.') * 100, 2) as porcentaje')

        )
        ->groupBy('venta_productos.id_producto', 'productos.descripcion', 'productos.ventas')
        ->orderByDesc('ventas')
        ->take(10)->get();

        foreach($productosMasVendidos as $producto){

            $html .= '
                <table style="font-size:10px; padding:5px 10px;">

                    <tr>

                        <td style="border: 1px solid #666; background-color:white; text-align:center">'.$producto->descripcion.'</td>

                        <td style="border: 1px solid #666; background-color:white; text-align:center">'.$producto->ventas.'</td>

                        <td style="border: 1px solid #666; background-color:white; text-align:center">'.$producto->porcentaje.' %</td>

                    </tr>

                </table>';

        }



        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->Output('Reportes.pdf', 'I');


    }



    public function ReportesFiltrados($fechaInicial, $fechaFinal, $id_sucursal)
    {

        $fechaInicio = $fechaInicial. ' 00:00';
        $fechaFin = $fechaFinal. ' 23:59';

        if($id_sucursal != 0){
            $ventas = Ventas::orderBy('id', 'asc')
            ->where('id_sucursal', $id_sucursal)
            ->whereBetween('fecha', [$fechaInicio, $fechaFin])
            ->get();
        }else{
            $ventas = Ventas::orderBy('id', 'asc')
            ->whereBetween('fecha', [$fechaInicio, $fechaFin])
            ->get();
        }

        // Primer Gráfico
        $arrayFechas = array();
        $sumaPagoMes = array();

        foreach($ventas as $venta){

            $fecha = substr($venta->fecha, 0, 7);

            $arrayFechas[] = $fecha;

            if(!isset($sumaPagoMes[$fecha])){

                $sumaPagoMes[$fecha] = 0;

            }

            $sumaPagoMes[$fecha] += $venta->total;

        }

        $noRepetirFechas = array_unique($arrayFechas);


        // Segundo Gráfico
        if($id_sucursal != 0){
            $ventas2 = Ventas::where('id_sucursal', $id_sucursal)->whereBetween('fecha', [$fechaInicio, $fechaFin])->pluck('id')->toArray();
        }else{
            $ventas2 = Ventas::whereBetween('fecha', [$fechaInicio, $fechaFin])->orderBy('id', 'asc')->pluck('id')->toArray();
        }

        $totalVentas = count($ventas2);

        $totalProductosVendidos = db::table('venta_productos')
        ->whereIn('venta_productos.id_venta', $ventas2)
        ->count();

        $productosMasVendidos = DB::table('venta_productos')
        ->join('productos', 'venta_productos.id_producto', '=', 'productos.id')
        ->whereIn('venta_productos.id_venta', $ventas2)
        ->select(

            'venta_productos.id_producto',
            'productos.descripcion',
            'productos.imagen',
            DB::raw('COUNT(*) as ventas'),
            DB::raw('ROUND((COUNT(*) / '.$totalProductosVendidos.') * 100, 2) as porcentaje')

        )
        ->groupBy('venta_productos.id_producto', 'productos.descripcion', 'productos.imagen')
        ->orderByDesc('ventas')
        ->take(10)->get();

        $colores = array( '#f56954', '#00a65a', '#f39c12', '#00c0ef');


        // TERCER GRÁFICO
        $usuarios = User::all();
        $sumaTotalVendedores = [];

        foreach($ventas as $valueVentas){

            foreach($usuarios as $valueUsuarios){

                if($valueUsuarios["id"] == $valueVentas["id_vendedor"]){

                    $nombreVendedor = $valueUsuarios["name"];

                    if(!isset($sumaTotalVendedores[$nombreVendedor])){

                        $sumaTotalVendedores[$nombreVendedor] = 0;

                    }

                    $sumaTotalVendedores[$nombreVendedor] += $valueVentas["neto"];

                }

            }

        }

        $noRepetirNombres = array_keys($sumaTotalVendedores);



        // CUARTO GRÁFICO
        $clientes = Clientes::all();
        $sumaTotalClientes = [];

        foreach($ventas as $valueVentas){

            foreach($clientes as $valueClientes){

                if($valueClientes["id"] == $valueVentas["id_cliente"]){

                    $nombreCliente = $valueClientes["cliente"];

                    if(!isset($sumaTotalClientes[$nombreCliente])){

                        $sumaTotalClientes[$nombreCliente] = 0;

                    }

                    $sumaTotalClientes[$nombreCliente] += $valueVentas["neto"];

                }

            }

        }

        $noRepetirClientes = array_keys($sumaTotalClientes);

        $ruta_PDF = "Reportes-Filtrados-Ventas-PDF/".$fechaInicial."/".$fechaFinal."/".$id_sucursal;

        $sucursales = Sucursales::where('estado', 1)->get();

        return view('modulos.ventas.Reportes', compact('noRepetirFechas', 'sumaPagoMes', 'productosMasVendidos', 'colores', 'noRepetirNombres', 'sumaTotalVendedores', 'noRepetirClientes', 'sumaTotalClientes', 'ruta_PDF', 'sucursales'));

    }


    public function ReportesFiltradosPDF($fechaInicial, $fechaFinal, $id_sucursal)
    {

        $pdf = new TCPDF();
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetTitle('System POS');
        $pdf->AddPage();


        $fechaInicio = $fechaInicial. ' 00:00';
        $fechaFin = $fechaFinal. ' 23:59';

        if($id_sucursal != 0){
            $ventas = Ventas::orderBy('id', 'asc')->where('id_sucursal', $id_sucursal)->whereBetween('fecha', [$fechaInicio, $fechaFin])->get();
        }else{
            $ventas = Ventas::orderBy('id', 'asc')->whereBetween('fecha', [$fechaInicio, $fechaFin])->get();
        }


        $html = '<h2>Ventas</h2>
                <table style="font-size:10px; padding:5px 10px;">

                    <tr>

                        <td style="border: 1px solid #666; background-color:white; text-align:center">Código</td>

                        <td style="border: 1px solid #666; background-color:white; text-align:center">Cliente</td>

                        <td style="border: 1px solid #666; background-color:white; text-align:center">Vendedor</td>

                        <td style="border: 1px solid #666; background-color:white; text-align:center">Productos</td>

                        <td style="border: 1px solid #666; background-color:white; text-align:center">Total</td>

                        <td style="border: 1px solid #666; background-color:white; text-align:center">Fecha</td>


                    </tr>

                </table>';

                foreach($ventas as $venta){

                    $productosVenta = DB::table('venta_productos')
                    ->join('productos', 'venta_productos.id_producto', '=', 'productos.id')
                    ->where('venta_productos.id_venta', $venta->id)->get();

                    $productos = '';

                    foreach($productosVenta as $productoVenta){

                        $productos .= $productoVenta->descripcion.' x '.$productoVenta->cantidad.'<br>';

                    }


                    $html .= '<table style="font-size:10px; padding:5px 10px;">

                            <tr>

                                <td style="border: 1px solid #666; background-color:white; text-align:center">'.$venta->codigo.'</td>

                                <td style="border: 1px solid #666; background-color:white; text-align:center">'.$venta->CLIENTE->cliente.'</td>

                                <td style="border: 1px solid #666; background-color:white; text-align:center">'.$venta->VENDEDOR->name.'</td>

                                <td style="border: 1px solid #666; background-color:white; text-align:center">'.$productos.'</td>

                                <td style="border: 1px solid #666; background-color:white; text-align:center">'.$venta->total.'</td>

                                <td style="border: 1px solid #666; background-color:white; text-align:center">'.$venta->fecha.'</td>


                            </tr>

                        </table>';

                }


        $html .= '<hr>
            <h2>Productos más Vendidos</h2>
            <table style="font-size:10px; padding:5px 10px;">

                <tr>

                    <td style="border: 1px solid #666; background-color:white; text-align:center">Producto</td>

                    <td style="border: 1px solid #666; background-color:white; text-align:center">Cantidad</td>

                    <td style="border: 1px solid #666; background-color:white; text-align:center">Porcentaje</td>

                </tr>

            </table>';


        if($id_sucursal != 0){
            $ventas2 = Ventas::where('id_sucursal', $id_sucursal)->whereBetween('fecha', [$fechaInicio, $fechaFin])->pluck('id')->toArray();
        }else{
            $ventas2 = Ventas::orderBy('id', 'asc')->whereBetween('fecha', [$fechaInicio, $fechaFin])->pluck('id')->toArray();
        }

        $totalVentas = count($ventas2);

        $totalProductosVendidos = db::table('venta_productos')
        ->whereIn('venta_productos.id_venta', $ventas2)
        ->count();

        $productosMasVendidos = DB::table('venta_productos')
        ->join('productos', 'venta_productos.id_producto', '=', 'productos.id')
        ->whereIn('venta_productos.id_venta', $ventas2)
        ->select(

            'venta_productos.id_producto',
            'productos.descripcion',
            'productos.ventas',
            DB::raw('COUNT(*) as ventas'),
            DB::raw('ROUND((COUNT(*) / '.$totalProductosVendidos.') * 100, 2) as porcentaje')

        )
        ->groupBy('venta_productos.id_producto', 'productos.descripcion', 'productos.ventas')
        ->orderByDesc('ventas')
        ->take(10)->get();

        foreach($productosMasVendidos as $producto){

            $html .= '
                <table style="font-size:10px; padding:5px 10px;">

                    <tr>

                        <td style="border: 1px solid #666; background-color:white; text-align:center">'.$producto->descripcion.'</td>

                        <td style="border: 1px solid #666; background-color:white; text-align:center">'.$producto->ventas.'</td>

                        <td style="border: 1px solid #666; background-color:white; text-align:center">'.$producto->porcentaje.' %</td>

                    </tr>

                </table>';

        }



        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->Output('Reportes-Filtrados.pdf', 'I');


    }

}
