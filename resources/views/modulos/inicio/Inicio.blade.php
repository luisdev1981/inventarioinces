@extends('welcome')

@section('contenido')


	<div class="content-wrapper">
		
		<section class="content-header">
			
			<h1>Inicio</h1>

		</section>

		<section class="content">
			
			<div class="row">
				
				@include('modulos.inicio.Cajas-Superiores')

			</div>

			@if(auth()->user()->rol != 'Vendedor')

				<div class="row">
					
					<div class="col-lg-12">
						
						@include('modulos.inicio.Grafico-Ventas')

					</div>

					<div class="col-lg-6">
						
						@include('modulos.inicio.Grafico-Productos-Mas-Vendidos')

					</div>

					<div class="col-lg-6">
						
						@include('modulos.inicio.Productos-Recientes')

					</div>

				</div>

			@else

				@include('modulos.inicio.Mis-Ventas')

			@endif

		</section>


	</div>


@endsection