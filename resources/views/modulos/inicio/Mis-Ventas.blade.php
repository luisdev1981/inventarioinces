<div class="box box-primary">
	
	<div class="box-header with-border">
		
		<h3 class="box-title">Mis Ventas</h3>

	</div>

	<div class="box-body">
					
		<table class="table table-bordered table-hover table-striped dt-responsive">
			
			<thead>
				<tr>
					<th style="width:10px">#</th>
					<th>Código Factura</th>
					<th>Cliente</th>
					<th>Vendedor</th>
					<th>Forma de Pago</th>
					<th>Neto</th>
					<th>Total</th>
					<th>Fecha</th>
					<th>Acciones</th>
				</tr>
			</thead>

			<tbody>
				
				@foreach($ventasVendedor as $key => $venta)

					<tr>
						
						<td>{{ $key+1 }}</td>
						<td>{{ $venta->codigo }}</td>
						<td>{{ $venta->VENDEDOR->name }}</td>
						<td>{{ $venta->CLIENTE->cliente }}</td>
						<td>{{ $venta->metodo_pago }}</td>
						<td>$ {{ number_format($venta->neto , 2, '.', ',')}}</td>
						<td>$ {{ number_format($venta->total, 2, '.', ',') }}</td>
						<td>{{ $venta->fecha }}</td>

						<td>
							
							@if($venta->estado != 'Finalizada')

								<button class="btn btn-danger btnEliminarVenta" idVenta="{{ $venta->id }}"><i class="fa fa-trash"></i></button>

							@else

								<a href="{{ url('Factura/'.$venta->id) }}" target="_blank">
									<button class="btn btn-info"><i class="fa fa-print"></i></button>
								</a>

							@endif

							<a href="{{ url('Venta/'. $venta->id ) }}">
								<button class="btn btn-primary">Administrar</button>
							</a>

						</td>

					</tr>

				@endforeach

			</tbody>

		</table>

	</div>


</div>