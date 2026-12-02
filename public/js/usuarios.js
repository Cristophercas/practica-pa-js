$(document).ready(function(){

	listar();
	$('#modal').modal();
	$('#modalEditar').modal();
})

// -------------------------------------------------------------------------------------------------
//				listar
//--------------------------------------------------------------------------------------------------


function listar(){

	$.ajax({
		url: 'app/controllers/usuarios.php',
		type: 'POST',
		data: {action: 'listar'},
		dataType: 'json',
	})
	.done(function(data) {

		console.log( data )

		if ( data.success ) {

			let html = '';

				$.each(data.data.datos, function(index, val) {

			        html += `
			          <tr>
				        <td> ${val.id}</td>
			        	<td> ${val.cedula}</td>
			        	<td> ${val.nombre}</td>
			        	<td> ${val.apellido}</td>
				          <td>
				            <div class="d-flex gap-2">
								<button type="button" class="btn bg-deep-orange btn-circle waves-effect waves-circle waves-float boton-update" id="${val.id}">
									<i class="material-icons">mode_edit</i>
								</button>
				            	<button type="button" class="btn bg-red btn-circle waves-effect waves-circle waves-float boton-borrar" id="${val.id}">
									<i class="material-icons">delete</i>
								</button>
				            </div>
				          </td>
			          </tr>
			        `;
			      });

	      $('table tbody').html(html);

		} else {
			console.log( data )
			alert( data.msj )
		}
	})
}

// -------------------------------------------------------------------------------------------------
//				Crear
//--------------------------------------------------------------------------------------------------

$('#guardar').click(function() {

	crear();
})

function crear(event) {

	var cedula = $('#cedula').val()
	var nombre = $('#nombre').val()
	var apellido = $('#apellido').val()

	$.ajax({
		url: 'app/controllers/usuarios.php',
		type: 'POST',
		dataType: 'json',
		data: {action: 'crear',
				cedula: cedula,
				nombre: nombre,
				apellido: apellido},
	})
	.done(function(data) {

		if (data.success == true) {

			listar();
			$('#cerrar').click();

			$('#cedula').val("");
			$('#nombre').val("");
			$('#apellido').val("");

			alert( 'Su registro ha sido guardado con exito' )
		} else {

			alert( data.msj )
		}
	})
}

// -------------------------------------------------------------------------------------------------
//				Modificar
//--------------------------------------------------------------------------------------------------


$("body").on("click","button.boton-update",function(){

	var id = $(this).attr("id")

	$.ajax({
		url: 'app/controllers/usuarios.php',
		type: 'POST',
		dataType: 'json',
		data: {action: 'consultar',
				id: id,},
	})
	.done(function(data) {

		console.log( data.data.datos )

		if (data.success == true) {

			$('#idUsuario').val( data.data.datos[0].id )
			$('#cedulaEditar').val( data.data.datos[0].cedula )
			$('#nombreEditar').val( data.data.datos[0].nombre )
			$('#apellidoEditar').val( data.data.datos[0].apellido )
			$('#passwordEditar').val( data.data.datos[0].password )
			$('select#estatus  option[value="'+data.data.datos[0].estatus+'"]').prop("selected", true)

			$('#abrirModalEditar').click();
			// $('#modalEditar').modal('open');
			// const myModalAlternative = new bootstrap.Modal('#modalEditar', options)

		} else {

			alert( data.msj )
		}
	})
})


$('#editar').click(function() {

	editar();

})

function editar() {

	var id = $('#idUsuario').val()
	var cedula = $('#cedulaEditar').val()
	var nombre = $('#nombreEditar').val()
	var apellido = $('#apellidoEditar').val()
	var password = $('#passwordEditar').val()
	var estatus = $('#estatus').val()

	$.ajax({
		url: 'app/controllers/usuarios.php',
		type: 'POST',
		dataType: 'json',
		data: {action: 'editar',
				id:id,
				cedula: cedula,
				nombre: nombre,
				apellido: apellido,
				password: password,
				estatus: estatus},
	})
	.done(function(data) {

		if (data.success == true) {

			listar();
			$('#cerrarEditar').click();

			alert( 'Su registro ha sido actualizado con exito' )

		} else {

			alert( data.msj )
		}


	})
}
// -------------------------------------------------------------------------------------------------
//				Eliminar
//--------------------------------------------------------------------------------------------------

$("body").on("click","button.boton-borrar",function(){

    var id = $(this).attr("id")

	let resultado = confirm("¿Estás seguro de eliminar este usuario?");

	if (resultado) {

		eliminar(id)
	} else {

		alert("Operación cancelada.");
	}
})

function eliminar(id) {

	$.ajax({
		url: 'app/controllers/usuarios.php',
		type: 'POST',
		dataType: 'json',
		data: {action: 'eliminar',
				id: id},
	})
	.done(function(data) {

			if ( data.success ) {

				listar();

				alert( 'Usuario eliminado' )
			} else {

				alert( data.msj )
			}
	})
}