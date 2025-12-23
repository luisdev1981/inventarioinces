@extends('welcome')

@section('contenido')


<div class="content-wrapper">

<section class="content-header">

<h1>Productos</h1>

</section>

<section class="content">

<div class="box">

<div class="box-header with-border">
	
	<button class="btn btn-primary" data-toggle="modal" data-target="#modalAgregarProducto">Agregar Producto</button>

</div>

<div class="box-body">
	
	<table class="table table-hover table-striped table-bordered dt-responsive">
		
		<thead>
			<tr>
				<th style="width1:10px">#</th>
				<th>Imagen</th>
				<th>Código</th>
				<th>Descripción</th>
				<th>Categoría</th>
				<th>Stock</th>
				<th>Precio de Compra</th>
				<th>Precio de Venta</th>
				<th>Agregado</th>
				<th>Acciones</th>
			</tr>
		</thead>

		<tbody>
			
			@foreach($productos as $key => $producto)

				<tr>
					
					<td>{{ $key+1 }}</td>

					<td>
						
						@if($producto->imagen == " ")

							<img src="{{ url('storage/productos/default.png') }}" class="img-thumbnail" width="40px">

						@else

							<img src="{{ url('storage/'.$producto->imagen) }}" class="img-thumbnail" width="40px">

						@endif

					</td>

					<td>{{ $producto->codigo }}</td>
					<td>{{ $producto->descripcion }}</td>

					<td>{{ $producto->categoria_nombre }}</td>


					<td>
						
						@if($producto->stock <= 10)

							<button class="btn btn-danger">{{ $producto->stock }}</button>

						@elseif($producto->stock >= 11 && $producto->stock <= 15)

							<button class="btn btn-warning">{{ $producto->stock }}</button>

						@else

							<button class="btn btn-success">{{ $producto->stock }}</button>

						@endif

					</td>


					<td>$ {{ number_format($producto->precio_compra, 2, '.', ',') }}</td>

					<td>$ {{ number_format($producto->precio_venta, 2, '.', ',') }}</td>

					<td>{{ $producto->agregado }}</td>

					<td>
						
						<button class="btn btn-warning btnEditarProducto" idProducto="{{ $producto->id }}" data-toggle="modal" data-target="#modalEditarProducto"><i class="fa fa-pencil"></i></button>

						<button class="btn btn-danger btnEliminarProducto" idProducto="{{ $producto->id }}"><i class="fa fa-trash"></i></button>

					</td>

				</tr>

			@endforeach

		</tbody>

	</table>

</div>

</div>

</section>


</div>


<div class="modal fade" id="modalAgregarProducto">

<div class="modal-dialog">

<div class="modal-content">

<form method="post" action="" enctype="multipart/form-data">
	@csrf
	
	<div class="modal-header" style="background: #3c8dbc; color: white;">
		
		<button type="button" class="close" data-dismiss="modal">&times;</button>

		<h4 class="modal-title">Agregar Producto</h4>

	</div>

	<div class="modal-body">
		
		<div class="box-body">
			
			<div class="form-group">

				<div class="input-group">
					
					<span class="input-group-addon"><i class="fa fa-th"></i></span>

					<select name="id_categoria" id="selectCategoria" class="form-control input-lg" required>
						
						<option value="">Seleccionar Categoría</option>

						@foreach($categorias as $categoria)

							<option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>

						@endforeach

					</select>

				</div>
				
			</div>

			<!-- CODIGO -->

			<div class="form-group">

				<div class="input-group">
					
					<span class="input-group-addon"><i class="fa fa-code"></i></span>

					<input type="text" class="form-control input-lg" id="codigoProducto" name="codigo" readonly>

				</div>
				
			</div>

			<!-- Descripcion -->
			<div class="form-group">

				<div class="input-group">
					
					<span class="input-group-addon"><i class="fa fa-product-hunt"></i></span>

					<input type="text" class="form-control input-lg" name="descripcion" required placeholder="Descripción del Producto">

				</div>
				
			</div>

			<!-- Stock -->

			<div class="form-group">

				<div class="input-group">
					
					<span class="input-group-addon"><i class="fa fa-check"></i></span>

					<input type="number" min="0" class="form-control input-lg" name="stock" required placeholder="Stock">

				</div>
				
			</div>

			<!-- PRECIOS -->

			<div class="form-group row">

				<div class="col-xs-6">
					
					<div class="input-group">
					
						<span class="input-group-addon"><i class="fa fa-arrow-up"></i></span>

						<input type="number" class="form-control input-lg" id="precioCompra" name="precio_compra" min="0" required placeholder="Precio de Compra">

					</div>

				</div>


				<div class="col-xs-6">
					
					<div class="input-group">
					
						<span class="input-group-addon"><i class="fa fa-arrow-down"></i></span>

						<input type="number" class="form-control input-lg" id="precioVenta" name="precio_venta" min="0" required placeholder="Precio de Venta">

					</div>


					<br>

					<div class="col-xs-6">
						
						<div class="input-group">
							
							<label>
								<input type="checkbox" class="minimal porcentaje" checked>
								Utilizar porcentaje
							</label>

						</div>

					</div>

					<div class="col-xs-6" style="padding:0">
						
						<div class="input-group">
						
							<input type="number" class="form-control input-lg" id="ValorPorcentaje" min="0" required value="40">

							<span class="input-group-addon"><i class="fa fa-percent"></i></span>

						</div>

					</div>


				</div>

				
				
			</div>


			<!-- Imagen -->
			<div class="form-group">

				<div class="input-group">
					
					<div class="panel">SUBIR IMAGEN</div>

					<input type="file" name="imagen">

					<img src="{{ url('storage/productos/default.png') }}" class="img-thumbnail" width="100px">

				</div>
				
			</div>



		</div>

	</div>


	<div class="modal-footer">
		
		<button class="btn btn-danger pull-left" type="button" data-dismiss="modal">Salir</button>

		<button class="btn btn-primary" type="submit">Agregar Producto</button>

	</div>


</form>

</div>

</div>

</div>



<div class="modal fade" id="modalEditarProducto">

<div class="modal-dialog">

<div class="modal-content">

<form method="post" action="Actualizar-Producto" enctype="multipart/form-data">
	@csrf
	@method('put')
	
	<div class="modal-header" style="background: #ffc107; color: balck;">
		
		<button type="button" class="close" data-dismiss="modal">&times;</button>

		<h4 class="modal-title">Editar Producto</h4>

	</div>

	<div class="modal-body">
		
		<div class="box-body">
			
			<div class="form-group">

				<div class="input-group">
					
					<span class="input-group-addon"><i class="fa fa-th"></i></span>

					<select name="id_categoria" id="selectCategoriaEditar" class="form-control input-lg" required>
						
						<option value="">Seleccionar Categoría</option>

						@foreach($categorias as $categoria)

							<option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>

						@endforeach

					</select>

				</div>
				
			</div>

			<!-- CODIGO -->

			<div class="form-group">

				<div class="input-group">
					
					<span class="input-group-addon"><i class="fa fa-code"></i></span>

					<input type="text" class="form-control input-lg" id="codigoProductoEditar" name="codigo" readonly>

					<input type="hidden" class="form-control input-lg" id="idEditar" name="id" readonly>

				</div>
				
			</div>

			<!-- Descripcion -->
			<div class="form-group">

				<div class="input-group">
					
					<span class="input-group-addon"><i class="fa fa-product-hunt"></i></span>

					<input type="text" class="form-control input-lg" id="descripcionEditar" name="descripcion" required placeholder="Descripción del Producto">

				</div>
				
			</div>

			<!-- Stock -->

			<div class="form-group">

				<div class="input-group">
					
					<span class="input-group-addon"><i class="fa fa-check"></i></span>

					<input type="number" min="0" class="form-control input-lg" id="stockEditar" name="stock" required placeholder="Stock">

				</div>
				
			</div>

			<!-- PRECIOS -->

			<div class="form-group row">

				<div class="col-xs-6">
					
					<div class="input-group">
					
						<span class="input-group-addon"><i class="fa fa-arrow-up"></i></span>

						<input type="number" class="form-control input-lg" id="precioCompraEditar" name="precio_compra" min="0" required placeholder="Precio de Compra">

					</div>

				</div>


				<div class="col-xs-6">
					
					<div class="input-group">
					
						<span class="input-group-addon"><i class="fa fa-arrow-down"></i></span>

						<input type="number" class="form-control input-lg" id="precioVentaEditar" name="precio_venta" min="0" required placeholder="Precio de Venta">

					</div>


					<br>

					<div class="col-xs-6">
						
						<div class="input-group">
							
							<label>
								<input type="checkbox" class="minimal porcentajeEditar" checked>
								Utilizar porcentaje
							</label>

						</div>

					</div>

					<div class="col-xs-6" style="padding:0">
						
						<div class="input-group">
						
							<input type="number" class="form-control input-lg" id="ValorPorcentajeEditar" min="0" required value="40">

							<span class="input-group-addon"><i class="fa fa-percent"></i></span>

						</div>

					</div>


				</div>

				
				
			</div>


			<!-- Imagen -->
			<div class="form-group">

				<div class="input-group">
					
					<div class="panel">SUBIR IMAGEN</div>

					<input type="file" name="imagen">

					<img src="{{ url('storage/productos/default.png') }}" class="img-thumbnail" width="100px" id="imagenEditar">

				</div>
				
			</div>



		</div>

	</div>


	<div class="modal-footer">
		
		<button class="btn btn-danger pull-left" type="button" data-dismiss="modal">Cancelar</button>

		<button class="btn btn-success" type="submit">Guardar Producto</button>

	</div>


</form>

</div>

</div>

</div>


@endsection