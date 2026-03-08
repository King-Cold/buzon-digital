@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Panel de Administración</h1>
@stop

@section('content')

<div class="row">

<div class="col-lg-4 col-6">
<div class="small-box bg-info">
<div class="inner">
<h3>{{ $total }}</h3>
<p>Total Comentarios</p>
</div>
<div class="icon">
<i class="fas fa-comments"></i>
</div>
</div>
</div>

<div class="col-lg-4 col-6">
<div class="small-box bg-danger">
<div class="inner">
<h3>{{ $quejas }}</h3>
<p>Quejas</p>
</div>
<div class="icon">
<i class="fas fa-exclamation-triangle"></i>
</div>
</div>
</div>

<div class="col-lg-4 col-6">
<div class="small-box bg-success">
<div class="inner">
<h3>{{ $reconocimientos }}</h3>
<p>Reconocimientos</p>
</div>
<div class="icon">
<i class="fas fa-thumbs-up"></i>
</div>
</div>
</div>

</div>


<div class="card">

<div class="card-header">
<h3 class="card-title">Comentarios</h3>
</div>

<div class="card-body">

<table class="table table-bordered table-striped">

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

@stop