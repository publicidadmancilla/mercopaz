$(function(){
	if ($('.alert-response').length) {
		$(".alert-response").fadeTo(2000, 500).slideUp(500, function() {
			$(".alert-response").slideUp(500);
		});
	}

	$('table.table-list tbody').on('click', 'button.btn-remove-item', function(e){
		e.preventDefault();
		var $this = $(this);
		// console.log('eliminar..');
		Swal.fire({
			title: 'Estas seguro?',
			text: "Borrar registro el registro de: " + $this.data('name'),
			type: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#4e73df',
			cancelButtonColor: '#ccc',
			confirmButtonText: 'Borrar',
			cancelButtonText: 'Cancelar',
		}).then((result) => {
			if (result.value) {
				$(e.target).closest('form').submit();
			}
		})
	});

	$('button.browse').on("click", function() {
		var file = $(this).parents().find(".file");
		file.trigger("click");
	});
	$('input[name="img-icon"]').change(function(e) {
		var fileName = e.target.files[0].name;
		$("#file-name").val(fileName);

		var reader = new FileReader();
		reader.onload = function(e) {
			// get loaded data and render thumbnail.
			document.getElementById("img-preview").src = e.target.result;
		};
		// read the image file as a data URL.
		reader.readAsDataURL(this.files[0]);

		if ($(this).val() != '') {
            var img = this;

            var form_data = new FormData();
			form_data.append('file', img.files[0]);
			form_data.append('_token', $('form.with-files').data('csrf-token'));
			// $('#loading').css('display', 'block');
			$.ajax({
				url: $('form.with-files').data('storage-icon'),
				data: form_data,
				type: 'POST',
				contentType: false,
				processData: false,
				success: function (data) {
					if (data.fail) {
						// $('#preview_image').attr('src', '{{asset('images/noimage.jpg')}}');
						// alert(data.errors['file']);
					}
					else {
						$('[name="icono"]').val(data);
						// $('#file_name').val(data);
						// $('#preview_image').attr('src', '{{asset('uploads')}}/' + data);
					}
					// $('#loading').css('display', 'none');
				}
				// error: function (xhr, status, error) {
				// 	alert(xhr.responseText);
				// 	$('#preview_image').attr('src', '{{asset('images/noimage.jpg')}}');
				// }
			});

        }

		
	});

	// boton "subir logo"
	$('button.browse-icon').on("click", function() {
		var file = $(this).parents().find(".file-icon");
		file.trigger("click");
	});

	$('input[name="img_logo"]').change(function(e) {
		var fileName = e.target.files[0].name;
		$("#file-name-logo").val(fileName);

		var reader = new FileReader();
		reader.onload = function(e) {
			// get loaded data and render thumbnail.
			document.getElementById("img-preview-logo").src = e.target.result;
		};
		// read the image file as a data URL.
		reader.readAsDataURL(this.files[0]);

		if ($(this).val() != '') {
            var img = this;

            var form_data = new FormData();
			form_data.append('file', img.files[0]);
			form_data.append('_token', $('form.with-files').data('csrf-token'));
			// $('#loading').css('display', 'block');
			$.ajax({
				url: $('form.with-files').data('storage-logo'),
				data: form_data,
				type: 'POST',
				contentType: false,
				processData: false,
				success: function (data) {
					if (!data.fail) {
						$('[name="logo"]').val(data);
					}
				}
			});
        }		
	});

	// boton "subir imagen de fondo" 
	$('button.browse-background').on("click", function() {
		var file = $(this).parents().find(".file-background");
		file.trigger("click");
	});

	$('input[name="img_background"]').change(function(e) {
		var fileName = e.target.files[0].name;
		$("#file-name-background").val(fileName);

		var reader = new FileReader();
		reader.onload = function(e) {
			// get loaded data and render thumbnail.
			document.getElementById("img-preview-background").src = e.target.result;
		};
		// read the image file as a data URL.
		reader.readAsDataURL(this.files[0]);

		if ($(this).val() != '') {
            var img = this;

            var form_data = new FormData();
			form_data.append('file', img.files[0]);
			form_data.append('_token', $('form.with-files').data('csrf-token'));
			// $('#loading').css('display', 'block');
			$.ajax({
				url: $('form.with-files').data('storage-background'),
				data: form_data,
				type: 'POST',
				contentType: false,
				processData: false,
				success: function (data) {
					if (!data.fail) {
						$('[name="background"]').val(data);
					}
				}
			});
        }		
	});

	/*
	* boton "subir QR de pago" 
	*********/
	$('button.browse-qr_pago').on("click", function() {
		var file = $(this).parents().find(".file-qr_pago");
		file.trigger("click");
	});

	$('input[name="img_qr_pago"]').change(function(e) {
		var fileName = e.target.files[0].name;
		$("#file-name-qr_pago").val(fileName);

		var reader = new FileReader();
		reader.onload = function(e) {
			// get loaded data and render thumbnail.
			document.getElementById("img-preview-qr_pago").src = e.target.result;
		};
		// read the image file as a data URL.
		reader.readAsDataURL(this.files[0]);

		if ($(this).val() != '') {
            var img = this;

            var form_data = new FormData();
			form_data.append('file', img.files[0]);
			form_data.append('_token', $('form.with-files').data('csrf-token'));
			// $('#loading').css('display', 'block');
			$.ajax({
				url: $('form.with-files').data('storage-qr-pago'),
				data: form_data,
				type: 'POST',
				contentType: false,
				processData: false,
				success: function (data) {
					if (!data.fail) {
						$('[name="qr_pago"]').val(data);
					}
				}
			});
        }		
	});

	/*
	* producto
	*********/
	$('button.browse-product').on("click", function() {
		var file = $(this).parents().find(".file-product");
		file.trigger("click");
	});

	$('input[name="img_product"]').change(function(e) {
		var fileName = e.target.files[0].name;
		$("#file-name-product").val(fileName);

		var reader = new FileReader();
		reader.onload = function(e) {
			// get loaded data and render thumbnail.
			document.getElementById("img-preview-product").src = e.target.result;
		};
		// read the image file as a data URL.
		reader.readAsDataURL(this.files[0]);

		if ($(this).val() != '') {
            var img = this;

            var form_data = new FormData();
			form_data.append('file', img.files[0]);
			form_data.append('_token', $('form.with-files').data('csrf-token'));
			// $('#loading').css('display', 'block');
			$.ajax({
				url: $('form.with-files').data('storage-product'),
				data: form_data,
				type: 'POST',
				contentType: false,
				processData: false,
				success: function (data) {
					if (!data.fail) {
						$('[name="_product"]').val(data);
					}
				}
			});
        }		
	});

	$('button.btn-agregar-producto').on('click', function(e){
		e.preventDefault();
		var _contador_producto = $('[name="_contador_producto"]').val();
		var _business_id = $('[name="_business_id"]').val();
		var _producto_id = $('[name="_producto_id"]').val();
		var _estado = $('[name="_estado"]').val();
		var _registrado = $('[name="_registrado"]').val();
		var _producto = $('[name="_producto"]').val();
		var _descripcion = $('[name="_descripcion"]').val();
		var _img = $('[name="_product"]').val();
		var _precio = $('[name="_precio"]').val();
		var _url_view_img = $('form.with-files').data('view-product');

		if ( _producto != '') {
			var fila = '' +
				'<tr>' + 
					'<td>' + 
						'<input type="hidden" name="contadorProducto[]" value="' + _contador_producto + '"/>' + 
						'<input type="hidden" name="business_id[]" value="' + _business_id + '"/>' + 
						'<input type="hidden" name="producto_id[]" value="' + _producto_id + '"/>' +
						'<input type="hidden" name="estado[]" value="' + _estado + '"/>' +
						'<input type="hidden" name="registrado[]" value="' + _registrado + '"/>' + 
					'</td>' +
					'<td>' + 
						'<input type="hidden" name="producto[]" value="' + _producto + '"/>' + _producto +
					'</td>' +
					'<td>' + 
						'<input type="hidden" name="imagen[]" value="' + _img + '"/>' +
						'<img src="' + _url_view_img + '/' + _img + '" style="max-width: 200px;" alt="" />' +
					'</td>' +
					'<td>' + 
						'<input type="hidden" name="descripcion[]" value="' + _descripcion + '"/>' + _descripcion +
					'</td>' +
					'<td>' + 
						'<input type="hidden" name="precio[]" value="' + _precio + '"/>' + _precio +
					'</td>' +
					'<td>' + 
						'<button type="button" class="btn btn-sm btn-danger btn-quitar-producto"><i class="fa fa-times"></i></button>' +
					'</td>' +
				'</tr>' +
			'';

			$('#table-products tbody').append(fila);
		}
	});

	$('#table-products tbody').on('click', 'button.btn-quitar-producto', function(e){
		e.preventDefault();
		var fila = $(this).parents('tr');
		fila.remove();
	});

	/*
	* sucursal
	*********/
	$('button.btn-agregar-sucursal').on('click', function(e){
		e.preventDefault();
		var _sucursal = $('[name="_sucursal"]').val();
		var _direccion = $('[name="_direccion"]').val();
		var _descripcion = $('[name="_descripcion"]').val();
		var _ciudad = $('[name="_ciudad"]').val();
		var _nombre_ciudad = $('[name="_ciudad"] option:selected').text();
		var _latitud = $('[name="_latitud"]').val();
		var _longitud = $('[name="_longitud"]').val();


		if ( _sucursal != '') {
			var fila = '' +
				'<tr>' + 
					'<td>' + 
						'<input type="hidden" name="latitud[]" value="' + _latitud + '"/>' +
						'<input type="hidden" name="longitud[]" value="' + _longitud + '"/>' +
						'<input type="hidden" name="sucursal[]" value="' + _sucursal + '"/>' + _sucursal +
					'</td>' +
					'<td>' + 
						'<input type="hidden" name="ciudad[]" value="' + _ciudad + '"/>' + _nombre_ciudad +
					'</td>' +
					'<td>' + 
						'<input type="hidden" name="direccion[]" value="' + _direccion + '"/>' + _direccion +
					'</td>' +
					'<td>' + 
						'<input type="hidden" name="descripcion[]" value="' + _descripcion + '"/>' + _descripcion +
					'</td>' +
					'<td>' + 
						'<button type="button" class="btn btn-sm btn-danger btn-quitar-sucursal"><i class="fa fa-times"></i></button>' +
					'</td>' +
				'</tr>' +
			'';

			$('#table-branches tbody').append(fila);
		}
	});

	$('#table-branches tbody').on('click', 'button.btn-quitar-sucursal', function(e){
		e.preventDefault();
		var fila = $(this).parents('tr');
		fila.remove();
	});

	$('button.browse-advertisement').on("click", function() {
		var file = $(this).parents().find(".file-advertisement");
		file.trigger("click");
	});

	$('input[name="img_advertisement"]').change(function(e) {
		var fileName = e.target.files[0].name;
		$("#file-name-advertisement").val(fileName);

		var reader = new FileReader();
		reader.onload = function(e) {
			// get loaded data and render thumbnail.
			document.getElementById("img-preview-advertisement").src = e.target.result;
		};
		// read the image file as a data URL.
		reader.readAsDataURL(this.files[0]);

		if ($(this).val() != '') {
            var img = this;

            var form_data = new FormData();
			form_data.append('file', img.files[0]);
			form_data.append('_token', $('form.with-files').data('csrf-token'));
			// $('#loading').css('display', 'block');
			$.ajax({
				url: $('form.with-files').data('storage-advertisement'),
				data: form_data,
				type: 'POST',
				contentType: false,
				processData: false,
				success: function (data) {
					if (!data.fail) {
						$('[name="_advertisement"]').val(data);
					}
				}
			});
        }		
	});


	$('button.browse-usuario').on("click", function() {
		var file = $(this).parents().find(".file-usuario");
		file.trigger("click");
	});

	$('input[name="img_usuario"]').change(function(e) {
		var fileName = e.target.files[0].name;
		$("#file-name-usuario").val(fileName);

		var reader = new FileReader();
		reader.onload = function(e) {
			// get loaded data and render thumbnail.
			document.getElementById("img-preview-usuario").src = e.target.result;
		};
		// read the image file as a data URL.
		reader.readAsDataURL(this.files[0]);

		if ($(this).val() != '') {
            var img = this;

            var form_data = new FormData();
			form_data.append('file', img.files[0]);
			form_data.append('_token', $('form.with-files').data('csrf-token'));
			// $('#loading').css('display', 'block');
			$.ajax({
				url: $('form.with-files').data('storage-user'),
				data: form_data,
				type: 'POST',
				contentType: false,
				processData: false,
				success: function (data) {
					if (!data.fail) {
						$('[name="imagen_usuario"]').val(data);
					}
				}
			});
        }		
	});

	$('button.btn-agregar-anuncio').on('click', function(e){
		e.preventDefault();
		var _titulo = $('[name="_titulo"]').val();
		var _descripcion = $('[name="_descripcion"]').val();
		var _tipo = $('[name="_tipo"]:checked').val();
		var _estado = $('[name="_estado"]:checked').val();
		var _img = $('[name="_advertisement"]').val();
		var _url_view_img = $('form.with-files').data('view-advertisement');

		if ( _titulo != '') {
			var fila = '' +
				'<tr>' + 
					'<td>' + 
						'<input type="hidden" name="titulo[]" value="' + _titulo + '"/>' + _titulo +
					'</td>' +
					'<td>' + 
						'<input type="hidden" name="imagen[]" value="' + _img + '"/>' +
						'<img src="' + _url_view_img + '/' + _img + '" style="max-width: 200px;" alt="" />' +
					'</td>' +
					'<td>' + 
						'<input type="hidden" name="descripcion[]" value="' + _descripcion + '"/>' + _descripcion +
					'</td>' +
					'<td>' + 
						'<input type="hidden" name="tipo[]" value="' + _tipo + '"/>' + ((_tipo==1) ? 'Institucional' : 'Para Anunciar') +
					'</td>' +
					'<td>' + 
						'<input type="hidden" name="estado[]" value="' + _estado + '"/>' + ((_estado==1) ? 'Habilitado' : 'Deshabilitado') +
					'</td>' +
					'<td>' + 
						'<button type="button" class="btn btn-sm btn-danger btn-quitar-anuncio"><i class="fa fa-times"></i></button>' +
					'</td>' +
				'</tr>' +
			'';

			$('#table-advertisements tbody').append(fila);
		}
	});

	$('#table-advertisements tbody').on('click', 'button.btn-quitar-anuncio', function(e){
		e.preventDefault();
		var fila = $(this).parents('tr');
		fila.remove();
	});

	/*
	* banner
	*********/
	$('button.browse-banner').on("click", function() {
		var file = $(this).parents().find(".file-banner");
		file.trigger("click");
	});

	$('input[name="img_banner"]').change(function(e) {
		var fileName = e.target.files[0].name;
		$("#file-name-banner").val(fileName);

		var reader = new FileReader();
		reader.onload = function(e) {
			// get loaded data and render thumbnail.
			document.getElementById("img-preview-banner").src = e.target.result;
		};
		// read the image file as a data URL.
		reader.readAsDataURL(this.files[0]);

		if ($(this).val() != '') {
            var img = this;

            var form_data = new FormData();
			form_data.append('file', img.files[0]);
			form_data.append('_token', $('form.with-files').data('csrf-token'));
			// $('#loading').css('display', 'block');
			$.ajax({
				url: $('form.with-files').data('storage-banner'),
				data: form_data,
				type: 'POST',
				contentType: false,
				processData: false,
				success: function (data) {
					if (!data.fail) {
						$('[name="imagen_banner"]').val(data);
					}
				}
			});
        }		
	});



});