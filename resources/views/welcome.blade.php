<!DOCTYPE html>

<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Buzón de Quejas y Reconocimientos</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

@import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap');

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:"Montserrat", sans-serif;
}

body{
min-height:100vh;
display:flex;
flex-direction:column;
}

/* HEADER */

header{
height:80px;
background:#F7F7F7;
display:flex;
align-items:center;
justify-content:space-between;
padding:0 30px;
}

.logo{
height:45px;
}

/* MAIN */

main{
flex:1;
display:flex;
}

/* IMAGEN IZQUIERDA */

.izquierda{
flex:1;
background:url("{{ asset('images/1.png') }}") center/cover no-repeat;
}

/* CONTENIDO DERECHO */

.derecha{
flex:1;
display:flex;
flex-direction:column;
justify-content:center;
padding:60px;
gap:25px;
max-width:600px;
}

/* TITULO */

h1{
font-size:36px;
color:#0b5ed7;
text-align:center;
}

/* TEXTO */

.descripcion{
font-size:18px;
color:#374151;
line-height:1.6;
}

/* BOTONES */

.botones{
display:flex;
gap:20px;
margin-top:20px;
margin: ;
}

/* TARJETAS */

.card{
width:200px;
border-radius:10px;
overflow:hidden;
cursor:pointer;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
transition:.3s;
text-decoration:none;
}

.card:hover{
transform:translateY(-5px);
}

/* PARTE SUPERIOR */

.card-top{
height:120px;
display:flex;
align-items:center;
justify-content:center;
color:white;
font-size:50px;
}

/* PARTE INFERIOR */

.card-bottom{
padding:15px;
display:flex;
align-items:center;
justify-content:center;
gap:10px;
font-weight:600;
font-size:14px;
color:#000;
}

/* COLORES */

.reconocimiento-top{
background:#0b5ed7;
}

.queja-top{
background:#DC143C;
}

/* RESPONSIVE */

@media (max-width:900px){

main{
flex-direction:column;
}

.izquierda{
height:50vh;
background-size:contain;
background-position:center;
background-repeat:no-repeat;
}

.derecha{
padding:35px 20px;
max-width:100%;
align-items:center;
text-align:center;
}

.botones{
flex-direction:row;
justify-content:center;
width:100%;
gap:15px;
}

.card{
width:48%;
max-width:none;
}

h1{
font-size:28px;
}

.descripcion{
font-size:16px;
}

}

</style>

</head>

<body>

<header>

<img src="{{ asset('images/logo-imss.png') }}" class="logo">

<img src="{{ asset('images/logo-gobierno.jpeg') }}" class="logo">

</header>

<main>

<div class="izquierda"></div>

<div class="derecha">

<h1>BUZÓN DE QUEJAS Y RECONOCIMIENTOS</h1>

<p class="descripcion">
Este espacio ha sido creado para que los pacientes, familiares y visitantes
puedan compartir sus experiencias dentro del hospital.
</p>

<div class="botones">

<!-- RECONOCIMIENTO -->

<a href="{{ route('reconocimiento') }}" class="card">

<div class="card-top reconocimiento-top">
<i class="fa-solid fa-thumbs-up"></i>
</div>

<div class="card-bottom">
<i class="fa-solid fa-paper-plane"></i>
ENVIAR RECONOCIMIENTO
</div>

</a>

<!-- QUEJA -->

<a href="{{ route('queja') }}" class="card">

<div class="card-top queja-top">
<i class="fa-solid fa-triangle-exclamation"></i>
</div>

<div class="card-bottom">
<i class="fa-solid fa-paper-plane"></i>
ENVIAR QUEJA
</div>

</a>

</div>

</div>

</main>

</body>
</html>
