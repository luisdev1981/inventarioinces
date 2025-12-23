$('[data-mask]').inputmask();


$('#datemask').inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' });

$.ajaxSetup({

	headers: {
		'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
	}

});

$("#nuevoDocumento").change(function(){

	$(".alert").remove();

	var documento = $(this).val(); 

	$.ajax({

		url: 'Validar-Documento',
		type: 'POST',
		data: {documento: documento, id: 0},
		success: function(respuesta){

			if(respuesta == false){
				$("#nuevoDocumento").parent().after('<div class="alert alert-danger">Este Documento ya se Encuentra Registrado.</div>');
			}

		}

	})

})


$(".table").on('click', '.btnEditarCliente', function(){

	var Cid = $(this).attr('idCliente');

	$.ajax({

		url: 'Editar-Cliente/'+Cid,
		type: 'GET',
		success: function(respuesta){

			$("#idEditar").val(respuesta.id);
			$("#nombreEditar").val(respuesta.cliente);
			$("#emailEditar").val(respuesta.email);
			$("#nuevoDocumentoEditar").val(respuesta.documento);
			$("#telefonoEditar").val(respuesta.telefono);
			$("#direccionEditar").val(respuesta.direccion);
			$("#fecha_nacEditar").val(respuesta.fecha_nac);

		}

	})

});


$("#nuevoDocumentoEditar").change(function(){

	$(".alert").remove();

	var documento = $(this).val();
	var Cid = $("#idEditar").val();

	$.ajax({

		url: 'Validar-Documento',
		type: 'POST',
		data: {documento: documento, id: Cid},
		success: function(respuesta){

			if(respuesta == false){
				$("#nuevoDocumentoEditar").parent().after('<div class="alert alert-danger">Este Documento ya se Encuentra Registrado.</div>');

				$("#nuevoDocumentoEditar").val("");
			}

		}

	})

})

$(".table").on('click', '.btnEliminarCliente', function(){

	var Cid = $(this).attr('idCliente');
	var cliente = $(this).attr('cliente');

	Swal.fire({

		title: '¿Seguro qué desea Eliminar el Cliente: '+cliente+'?',
		icon: 'warning',
		showCancelButton: true,
		cancelButtonText: 'Cancelar',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Eliminar',
		confirmButtonColor: '#3085d6'

	}).then((result)=> {

		if(result.isConfirmed){

			window.location = "Eliminar-Cliente/"+Cid;

		}

	})

})