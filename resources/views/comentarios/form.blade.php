<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Formulario</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Poppins -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<!-- Busqueda en select -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">

<style>

body{
background:linear-gradient(135deg,#f4f6f9,#e9f2ff);
font-family:'Poppins',sans-serif;
font-weight:600;
color:#212529;
}

.card-form{
max-width:1000px;
margin:auto;
margin-top:40px;
border-radius:15px;
box-shadow:0 6px 20px rgba(0,0,0,0.1);
padding:30px;
background:white;
}

h3{
font-weight:700;
}

.section-title{
font-weight:700;
margin-top:15px;
}

label{
font-weight:600;
}

.form-control,
.form-select{
border-radius:8px;
}

.btn-primary{
border:none;
}

.btn-primary:hover{
}

.btn-outline-secondary{
border-radius:8px;
}

</style>

</head>

<body>

<div class="container">

<div class="card-form">

<h3 class="mb-4">Formulario de {{ $tipo }}</h3>

<form method="POST" action="{{ route('comentario.store') }}">

@csrf
<input type="hidden" name="tipo" value="{{ $tipo }}">

<!-- DATOS GENERALES -->

<p class="section-title">Datos Generales</p>

<div class="row mb-3">

<div class="col-md-6">
<label>Nombre</label>
<input type="text" class="form-control" id="nombre" name="nombre">
</div>

<div class="col-md-6">
<label>Sexo</label>
<select class="form-select" name="sexo">
<option>Masculino</option>
<option>Femenino</option>
<option>Prefiero no decirlo</option>
</select>
</div>

</div>

<div class="form-check mb-3">

<input class="form-check-input" type="checkbox" id="anonimo">

<label class="form-check-label">
Enviar comentario anónimo
</label>

</div>

<hr>

<!-- INFORMACION -->

<p class="section-title">Información</p>

<div class="row mb-2">

<div class="col-md-6">

<label>Área o servicio</label>

<select id="areaSelect" name="area">

<option value="">Seleccione un área</option>
<option>Urgencias</option>
<option>Laboratorio</option>
<option>Farmacia</option>
<option>Consulta externa</option>
<option>Rayos X</option>
<option>Pediatría</option>
<option>Medicina general</option>
<option>Enfermería</option>

</select>

</div>

<div class="col-md-4">

<label>Turno</label>

<select class="form-select" name="turno">

<option value="">Seleccione</option>
<option>Mañana</option>
<option>Tarde</option>
<option>Noche</option>

</select>

</div>


</div>

<hr>

<!-- COMENTARIO -->

<p class="section-title">Comentario</p>

<div class="mb-4">

<label>Escriba su comentario</label>

<textarea class="form-control" name="comentario" rows="4" placeholder="Escriba aquí su comentario"></textarea>

</div>

<!-- BOTONES -->

<div class="d-flex justify-content-end gap-2">

<a href="/" class="btn btn-outline-secondary">
Cancelar
</a>

<button type="submit" class="btn btn-primary">
Enviar
</button>

</div>

</form>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

new TomSelect("#areaSelect",{
create:false,
sortField:{
field:"text",
direction:"asc"
}
});

document.getElementById("anonimo").addEventListener("change",function(){

let nombre=document.getElementById("nombre");

if(this.checked){

nombre.value="Anónimo";
nombre.disabled=true;

}else{

nombre.value="";
nombre.disabled=false;

}

});

</script>

@if(session('success'))

<script>

Swal.fire({

icon:'success',
title:'Mensaje enviado',
text:'Tu comentario fue enviado correctamente',
showConfirmButton:true,
timer:3000

}).then(()=>{
window.location.href="/";
});

</script>

@endif




</body>
</html>