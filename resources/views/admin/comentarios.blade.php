@extends('layouts.app')

@section('content')

<div class="container">

<h2 class="mb-4">Comentarios</h2>

<table id="tablaComentarios" class="table table-striped">

<thead>

<tr>

<th>Nombre</th>
<th>Sexo</th>
<th>Área</th>
<th>Tipo</th>
<th>Comentario</th>
<th>Fecha</th>

</tr>

</thead>

<tbody>

@foreach($comentarios as $c)

<tr>

<td>{{ $c->nombre }}</td>
<td>{{ $c->sexo }}</td>
<td>{{ $c->area }}</td>
<td>{{ $c->tipo }}</td>
<td>{{ $c->comentario }}</td>
<td>{{ $c->created_at }}</td>

</tr>

@endforeach

</tbody>

</table>

</div>


<link rel="stylesheet"
href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

<script>

$(document).ready(function(){

$('#tablaComentarios').DataTable();

});

</script>

@endsection