$(".table").on('click', '.btnEditarCategoria', function(){

	var Cid = $(this).attr('idCategoria'); 

	$.ajax({

		url: 'Editar-Categoria/'+Cid,
		type: 'GET',
		success: function(respuesta){

			$("#idEditar").val(respuesta["id"]);
			$("#nombreEditar").val(respuesta["nombre"]);

		} 

	})

})

$('.table').on('click', '.btnEliminarCategoria', function(){

	var Cid = $(this).attr('idCategoria');
	var categoria = $(this).attr('categoria');

	Swal.fire({

		title: '¿Seguro qué desea Eliminar la Categoría: '+categoria+'?',
		icon: 'warning',
		showCancelButton: true,
		cancelButtonText: 'Cancelar',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Eliminar',
		confirmButtonColor: '#3085d6'

	}).then((result)=> {

		if(result.isConfirmed){

			window.location = "Eliminar-Categoria/"+Cid;

		}

	})

})


$("#selectCategoria").change(function(){

	var idCategoria = $(this).val();

	$.ajax({

		url: 'Generar-Codigo-Producto/'+idCategoria,
		type: 'GET',
		success: function(respuesta){

			if(respuesta == 0){
				var nuevoCodigo = idCategoria+"01";
			}else{
				var nuevoCodigo = Number(respuesta["codigo"])+1;
			}

			$("#codigoProducto").val(nuevoCodigo);

		}

	})

})


$("#selectCategoriaEditar").change(function(){

	var idCategoria = $(this).val();

	$.ajax({

		url: 'Generar-Codigo-Producto/'+idCategoria,
		type: 'GET',
		success: function(respuesta){

			if(respuesta == 0){
				var nuevoCodigo = idCategoria+"01";
			}else{
				var nuevoCodigo = Number(respuesta["codigo"])+1;
			}

			$("#codigoProductoEditar").val(nuevoCodigo);

		}

	})

})


$('input[type="checkbox"].minimal').iCheck({

	checkboxClass: 'icheckbox_minimal-blue'

})


$("#precioCompra").change(function(){

	if($(".porcentaje").prop('checked')){

		var valorPorcentaje = $("#ValorPorcentaje").val();

		var porcentaje = Number(($("#precioCompra").val() * valorPorcentaje / 100)) + Number($("#precioCompra").val());

		$("#precioVenta").val(porcentaje);
		$("#precioVenta").prop("readonly", true);

	}

})


$("#ValorPorcentaje").change(function(){

	if($(".porcentaje").prop('checked')){

		var valorPorcentaje = $("#ValorPorcentaje").val();

		var porcentaje = Number(($("#precioCompra").val() * valorPorcentaje / 100)) + Number($("#precioCompra").val());

		$("#precioVenta").val(porcentaje);
		$("#precioVenta").prop("readonly", true);

		console.log(valorPorcentaje);

	}

})


$(".porcentaje").on('ifUnchecked', function(){

	$("#precioVenta").prop("readonly", false);

})


// Editar Productos ==============================================

$(".table").on('click', '.btnEditarProducto', function(){

	var Pid = $(this).attr('idProducto');

	$.ajax({

		url: 'Editar-Producto/'+Pid,
		type: 'GET',
		success: function(respuesta){

			$("#idEditar").val(respuesta.id);
			$("#selectCategoriaEditar").val(respuesta.id_categoria);
			$("#codigoProductoEditar").val(respuesta.codigo);
			$("#descripcionEditar").val(respuesta.descripcion);
			$("#stockEditar").val(respuesta.stock);
			$("#precioCompraEditar").val(respuesta.precio_compra);
			$("#precioVentaEditar").val(respuesta.precio_venta);

			if(respuesta.imagen != ' '){

				$("#imagenEditar").attr('src', 'storage/'+respuesta.imagen);

			}else{

				$("#imagenEditar").attr('src', 'storage/productos/default.png');

			}

		}

	})

})


$("#precioCompraEditar").change(function(){

	if($(".porcentajeEditar").prop('checked')){

		var valorPorcentaje = $("#ValorPorcentajeEditar").val();

		var porcentaje = Number(($("#precioCompraEditar").val() * valorPorcentaje / 100)) + Number($("#precioCompraEditar").val());

		$("#precioVentaEditar").val(porcentaje);
		$("#precioVentaEditar").prop("readonly", true);

	}

})


$("#ValorPorcentajeEditar").change(function(){

	if($(".porcentajeEditar").prop('checked')){

		var valorPorcentaje = $("#ValorPorcentajeEditar").val();

		var porcentaje = Number(($("#precioCompraEditar").val() * valorPorcentaje / 100)) + Number($("#precioCompraEditar").val());

		$("#precioVentaEditar").val(porcentaje);
		$("#precioVentaEditar").prop("readonly", true);

	}

})


$(".porcentajeEditar").on('ifUnchecked', function(){

	$("#precioVentaEditar").prop("readonly", false);

})


$(".table").on('click', '.btnEliminarProducto', function(){

	var Pid = $(this).attr('idProducto');

	Swal.fire({

		title: '¿Seguro qué desea Eliminar el Producto?',
		icon: 'warning',
		showCancelButton: true,
		cancelButtonText: 'Cancelar',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Eliminar',
		confirmButtonColor: '#3085d6'

	}).then((result)=> {

		if(result.isConfirmed){

			window.location = "Eliminar-Producto/"+Pid;

		}

	})

})