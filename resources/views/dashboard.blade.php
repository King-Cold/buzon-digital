@extends('layouts.app')

@section('content')

<div class="container mt-4">

<h2 class="mb-4">📊 Panel de Administración</h2>

<div class="row mb-4">

<div class="col-md-4">
<div class="card text-white bg-success shadow">
<div class="card-body">
<h5>Total Comentarios</h5>
<h2>{{ $total }}</h2>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card text-white bg-danger shadow">
<div class="card-body">
<h5>Quejas</h5>
<h2>{{ $quejas }}</h2>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card text-white bg-primary shadow">
<div class="card-body">
<h5>Reconocimientos</h5>
<h2>{{ $reconocimientos }}</h2>
</div>
</div>
</div>

</div>


<div class="row">

<div class="col-md-6">

<div class="card shadow">
<div class="card-header">
Tipos de Comentarios
</div>

<div class="card-body">
<canvas id="graficaTipos" style="max-height:300px;"></canvas>
</div>

</div>

</div>

<div class="col-md-6">

<div class="card shadow">
<div class="card-header">
Comentarios por Área
</div>

<div class="card-body">
<canvas id="graficaArea"></canvas>
</div>

</div>

</div>

</div>


<div class="card shadow mt-4">

<div class="card-header">
📋 Lista de Comentarios
</div>

<div class="card-body">

<table id="tablaComentarios" class="table table-striped">

<thead>

<tr>
<th>ID</th>
<th>Tipo</th>
<th>Área</th>
<th>Sexo</th>
<th>Comentario</th>
</tr>

</thead>

<tbody>

@foreach($comentarios as $comentario)

<tr>
<td>{{ $comentario->id }}</td>
<td>{{ $comentario->tipo }}</td>
<td>{{ $comentario->area }}</td>
<td>{{ $comentario->sexo }}</td>
<td>{{ $comentario->comentario }}</td>
</tr>

@endforeach

</tbody>

</table>

</div>

</div>

</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>

$(document).ready(function(){

$('#tablaComentarios').DataTable();

});


new Chart(document.getElementById('graficaTipos'), {

type: 'doughnut',

data: {

labels: ['Quejas','Reconocimientos'],

datasets: [{

data: [{{ $quejas }}, {{ $reconocimientos }}],

backgroundColor: [
'#dc3545',
'#0d6efd'
]

}]

}

});


</script>

@endsection