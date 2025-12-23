@extends('welcome')

@section('contenido')
<div class="content-wrapper">
    <section class="content-header">
        <h1>Reportes de Ventas</h1>
    </section>

    <section class="content">
        <div class="box">
            <div class="box-header with-border">
                <div class="col-md-2">
                    <h3>Fecha Inicial:</h3>
                    <input type="date" id="fechaI" class="form-control">
                </div>

                <div class="col-md-2">
                    <h3>Fecha Final:</h3>
                    <input type="date" id="fechaF" class="form-control">
                </div>

                @if(auth()->user()->rol == 'Administrador')
                    <div class="col-md-3">
                        <h3>Sucursal:</h3>
                        <select class="form-control" id="id_sucursal">
                            <option value="0">Seleccionar...</option>
                            @foreach($sucursales as $sucursal)
                                <option value="{{ $sucursal->id }}">{{ $sucursal->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <input type="hidden" id="id_sucursal" value="{{ auth()->user()->id_sucursal }}">
                @endif

                <div class="col-md-3 btnFiltrar">
                    <h3>&nbsp;</h3>
                    <button class="btn btn-warning btnFiltrarReportes" url="{{ url('') }}">Filtrar</button>
                </div>
                
                <a href="{{ url('/'.$ruta_PDF) }}" target="_blank">
                    <button class="btn btn-default pull-right" style="margin-top:5px;">Generar Reporte en PDF</button>
                </a>
            </div>

            <div class="box-body">
                <div class="row">
                    <!-- Primer Gráfico -->
                    <div class="col-xs-12">
                        <div class="box box-solid bg-teal-gradient">
                            <div class="box-header">
                                <i class="fa fa-th"></i>
                                <h3 class="box-title">Gráfico de Ventas</h3>
                            </div>
                            <div class="box-body border-radius-none nuevoGraficoVentas">
                                <div class="chart" id="line-chart-ventas" style="height:250px"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Segundo Gráfico -->
                    <div class="col-md-6 col-xs-12">
                        <div class="box box-default">
                            <div class="box-header with-border">
                                <h3 class="box-title">Productos más Vendidos</h3>
                            </div>
                            <div class="box-body">
                                <div class="row">
                                    <div class="col-md-7">
                                        <div class="chart-responsive">
                                            <canvas id="pieChart" height="150"></canvas>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <ul class="chart-legend clearfix">
                                            @foreach($productosMasVendidos as $index => $producto)
                                                @php
                                                    // Solución 1: Usar colores alternativos si no hay suficientes
                                                    $color = isset($colores[$index]) ? $colores[$index] : '#'.substr(md5($producto->descripcion), 0, 6);
                                                @endphp
                                                <li>
                                                    <i class="fa fa-circle-o" style="color:{{ $color }};"></i>
                                                    {{ $producto->descripcion }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="box-footer no-padding">
                                <ul class="nav nav-pills nav-stacked">
                                    @foreach($productosMasVendidos as $index => $producto)
                                        @php
                                            $imagen = ($producto->imagen == ' ') ? "productos/default.png" : $producto->imagen;
                                            // Solución 2: Color por defecto si no existe
                                            $color = isset($colores[$index]) ? $colores[$index] : '#cccccc';
                                        @endphp
                                        <li>
                                            <a>
                                                <img src="{{ url('storage/'.$imagen) }}" class="img-thumbnail" width="60px" style="margin-right: 10px">
                                                <span class="pull-right" style="color:{{ $color }}"> 
                                                    {{ $producto->porcentaje }} %
                                                </span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Tercer Gráfico -->
                    <div class="col-md-6 col-xs-12">
                        <div class="box box-success">
                            <div class="box-header with-border">
                                <h3 class="box-title">Vendedores</h3>
                            </div>
                            <div class="box-body">
                                <div class="chart-responsive">
                                    <div class="chart" id="bar-chart1" style="height:300px"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cuarto Gráfico -->
                    <div class="col-md-6 col-xs-12">
                        <div class="box box-primary">
                            <div class="box-header with-border">
                                <h3 class="box-title">Compradores</h3>
                            </div>
                            <div class="box-body">
                                <div class="chart-responsive">
                                    <div class="chart" id="bar-chart2" style="height:300px"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection