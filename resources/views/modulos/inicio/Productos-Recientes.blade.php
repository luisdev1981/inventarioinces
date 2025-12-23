<div class="box box-primary">
	
	<div class="box-header with-border">
		
		<h3 class="box-title">Productos Agregados Recientemente</h3>

	</div>

	<div class="box-body">
					
		<ul class="products-list product-list-in-box">

			@foreach($productosRecientes as $producto)
			
				<li class="item">
					
					<div class="product-img">

						@if($producto->imagen == " ")
						
							<img src="{{ url('storage/productos/default.png') }}">

						@else

							<img src="{{ url('storage/'.$producto->imagen) }}">

						@endif

					</div>

					<div class="product-info">
						
						<a href="#" class="product-title">
							{{ $producto->descripcion }}
							<span class="label label-warning pull-right">$ {{ number_format($producto->precio_venta, 2) }}</span>
						</a>

					</div>

				</li>

			@endforeach

		</ul>			

	</div>

	<div class="box-footer text-center">
		
		<a href="Productos" class="uppercase">Ver todos los Productos</a>

	</div>

</div>