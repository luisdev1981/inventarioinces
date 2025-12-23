@extends('welcome')

@section('contenido')


	<div class="content-wrapper">
		
		<section class="content-header">
			
			<h1>Categorías</h1>

		</section>

		<section class="content">
			
			<div class="box">
				
				<div class="box-header with-border">
					
					<button class="btn btn-primary" data-toggle="modal" data-target="#modalAgregarCategoria">Agregar Categoría</button>

				</div>

				<div class="box-body">
					
					<table class="table table-hover table-striped table-bordered dt-responsive">
						
						<thead>
							<tr>
								<th>#</th>
								<th>Categoría</th>
								<th>Acciones</th>
							</tr>
						</thead>

						<tbody>
							
							@foreach($categorias as $key => $categoria)

								<tr>
									
									<td>{{ $key + 1 }}</td>
									<td>{{ $categoria->nombre }}</td>

									<td>
										
										<button class="btn btn-warning btnEditarCategoria" idCategoria="{{ $categoria->id }}" data-toggle="modal" data-target="#modalEditarCategoria"><i class="fa fa-pencil"></i></button>

										<button class="btn btn-danger btnEliminarCategoria" categoria="{{ $categoria->nombre }}" idCategoria="{{ $categoria->id }}"><i class="fa fa-trash"></i></button>

									</td>

								</tr>

							@endforeach

						</tbody>

					</table>

				</div>

			</div>

		</section>


	</div>


	<div class="modal fade" id="modalAgregarCategoria">
		
		<div class="modal-dialog">
			
			<div class="modal-content">
				
				<form method="post" action="">
					@csrf
					
					<div class="modal-header" style="background: #3c8dbc; color: white;">
						
						<button type="button" class="close" data-dismiss="modal">&times;</button>

						<h4 class="modal-title">Agregar Categoría</h4>

					</div>

					<div class="modal-body">
						
						<div class="box-body">
							
							<div class="form-group">

								<div class="input-group">
									
									<span class="input-group-addon"><i class="fa fa-th"></i></span>

									<input type="text" class="form-control input-lg" name="nombre" placeholder="Ingresar Categoría" required>

								</div>
								
							</div>

						</div>

					</div>


					<div class="modal-footer">
						
						<button class="btn btn-danger pull-left" type="button" data-dismiss="modal">Salir</button>

						<button class="btn btn-primary" type="submit">Agregar Categoría</button>

					</div>


				</form>

			</div>

		</div>

	</div>

	<div class="modal fade" id="modalEditarCategoria">
		
		<div class="modal-dialog">
			
			<div class="modal-content">
				
				<form method="post" action="Actualizar-Categoria">
					@csrf
					@method('put')
					
					<div class="modal-header" style="background: #ddc107; color: black;">
						
						<button type="button" class="close" data-dismiss="modal">&times;</button>

						<h4 class="modal-title">Editar Categoría</h4>

					</div>

					<div class="modal-body">
						
						<div class="box-body">
							
							<div class="form-group">

								<div class="input-group">
									
									<span class="input-group-addon"><i class="fa fa-th"></i></span>

									<input type="text" class="form-control input-lg" id="nombreEditar" name="nombre" placeholder="Ingresar Categoría" required>

									<input type="hidden" class="form-control input-lg" id="idEditar" name="id" required>

								</div>
								
							</div>

						</div>

					</div>


					<div class="modal-footer">
						
						<button class="btn btn-danger pull-left" type="button" data-dismiss="modal">Cancelar</button>

						<button class="btn btn-warning" type="submit">Guardar Categoría</button>

					</div>


				</form>

			</div>

		</div>

	</div>

@endsection