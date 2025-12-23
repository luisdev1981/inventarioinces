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
                    <?php
                    foreach($productosMasVendidos as $index => $producto){
                        // Verificar si el índice existe en $colores, si no usar color por defecto
                        $color = isset($colores[$index]) ? $colores[$index] : '#CCCCCC';
                        
                        echo '<li>
                            <i class="fa fa-circle-o" style="color:'.$color.';"></i>
                            '.$producto->descripcion.'
                        </li>';
                    }
                    ?>
                </ul>
            </div>
        </div>
    </div>

    <div class="box-footer no-padding">
        <ul class="nav nav-pills nav-stacked">
            <?php
            foreach($productosMasVendidos as $index => $producto){
                // Verificar si el índice existe en $colores, si no usar color por defecto
                $color = isset($colores[$index]) ? $colores[$index] : '#CCCCCC';
                
                if($producto->imagen == ' '){
                    $imagen = "productos/default.png";
                }else{
                    $imagen = $producto->imagen;
                }

                echo '<li>
                    <a>
                        <img src="'.url("storage/".$imagen).'" class="img-thumbnail" width="60px" style="margin-right: 10px">
                        <span class="pull-right" style="color:'.$color.'"> 
                            '.$producto->porcentaje.' %
                        </span>
                    </a>
                </li>';
            }
            ?>
        </ul>
    </div>
</div>