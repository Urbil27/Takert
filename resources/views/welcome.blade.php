@extends('layouts.app')

@section('imports')
<script src="https://cdn.jsdelivr.net/npm/pselect.js@4.0.1/dist/pselect.min.js" ></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fjalla+One&display=swap" rel="stylesheet">
<style>


    @media(max-width: 766px){
    #fotoApp{
      width:70vw!important;
    }
  }
  @media(min-width: 766px){
    #fotoApp{
      max-height: 500px; 
    max-width: 40vw;
    }
  }
</style>

@endsection
@section('navAttrb')
navbar-dark bg-goodYellow mb-0
@endsection
@section('content')
<div class="container-fluid bg-goodYellow" style="margin-top: -30px; padding-top: 100px;">
  <div class="row">
   <div class="container">
      <div class="row">
        <div class="col-md-3 col-sm-12">
          <h3 class="text-white">Buscar restaurante</h3>
        </div>
        <div class="col-9" style="border-radius: 10px;">
          <form action="/find" method="POST">
          @csrf
            <div class="container">
                <div class="row">
                <select name="provincia" id="ps-prov" class="form-control col-md-4 col-12"></select>
                <select name="municipio" id="ps-mun" class="ml-1 form-control col-md-4 col-12"></select>
                <button class="ml-2 btn btn-light" type="submit">Buscar</button>
                </div>
            </div>
         
          
          </form>
          <script>
            // Crear el selector pasandole los elementos del dom.
            var prov = document.getElementById('ps-prov');
            var mun = document.getElementById('ps-mun');
            new Pselect().create(prov, mun);
          </script>
        </div>
      </div>
   </div>
    
  </div>
</div>
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" style="">
  <path fill="#c78800" fill-opacity="1" d="M0,96L48,90.7C96,85,192,75,288,101.3C384,128,480,192,576,197.3C672,203,768,149,864,133.3C960,117,1056,139,1152,154.7C1248,171,1344,181,1392,186.7L1440,192L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z"></path>
</svg>
<div class="container-fluid bg-lightYellow"style="margin-top: -17vw;margin-bottom: -35px; padding-top: 10vw; padding-bottom: 10vw;">
  <div class="row">
  <div class="container" >
  <div class="row">
    <div class="col-md-6 col-sm-12" style="margin-top: 80px; font-family: 'Fjalla One', sans-serif;">
      <h1 style="font-size: 3em;">¡La solución de carta digital que tu negocio necesita!</h1>
      <p style="font-size: 1em;">Takert es una herramienta que te permite tener todo lo que tiene que ver con las cartas de tu restaurante centralizado en un solo lugar, al cual podrán acceder los clientes mediante código QR.</p>
      <p style="font-size: 1em;">Aparte de esta tiene muchas más funciones, como por ejemplo la de avisar de que productos tenemos agotados o incluso ocultarlos para que el cliente no pueda verlos.</p>
      <p style="font-size: 1em;">Además con Takert puedes tener más de una cárta para el mismo codigo QR pudiendo asi tener tus productos más ordenados</p>
      <p class="text-right " style="font-weight: bold;"><a href="#funciones" style="color: black!important;">Ver más funciones</a></p>
    </div>
    <div class="col-md-6 col-sm-12">
        <img src="img/fotos-landing/EditorLanding.png" alt="Foto applicación" id="fotoApp">
    </div>
  </div>

</div>
</div>
</div>

<div class="container-fluid bg-proDark" style="padding-top: 100px; padding-bottom: 100px;">
  <div class="row">
    <div class="container conl-12">
      <div class="row">
        <h2 class="text-white" id="funciones">
          Funciones diferenciadoras
        </h2>
      </div>
      <div class="row">
        <div class="card col-md-4 col-sm-12">
                <img src="/img/agotado.png" class="card-img-top" alt="...">
                <div class="card-body">
                <h5 class="card-title">Marcar productos como agotados</h5>
                <p class="card-text">
                  Con Takert puedes marcar productos como agotados, así cuando tus clientes accedan a la carta podrán ver que productos pueden pedir y que productos no.
                </p>
              
            </div>
            
        </div>
        <div class="card col-md-4 col-sm-12">
                <img src="/img/tipos-alergenos.png" style="padding-top: 60px; padding-bottom: 50px;" class="card-img-top" alt="...">
                <div class="card-body">
                <h5 class="card-title">¡Informa de los alérgenos!</h5>
                <p class="card-text">Informar de los alérgenos es algo muy importante, ya que tus clientes tienen que saber si un alimento les dará alergia o no, con Takert podrás administrar los alérgenos de una manera muy sencilla.</p>
            
            </div>
            
        </div>
        <div class="card col-md-4 col-sm-12">
          <div class="text-center">
          <img src="/img/nota2.png" class="card-img-top" style=" width:205px; " alt="...">

          </div>
                <div class="card-body">
                <h5 class="card-title">Sección de notas</h5>
                <p class="card-text">En cada carta dispondrás de una sección de notas en la que podrás recomendar platos a tus clientes o escribir lo que quieras.</p>
        
            </div>
        </div>
      </div>
      <div>

      </div>
    </div>
  </div>
</div>
<div class="container-fluid bg-light" style="padding-top: 50px;">
  <div class="row">
    <div class="container conl-12">
      <div class="row">
        <h2 class="text-black col-12">
          ¡Registrate a la beta por 7€ al mes!
        </h2>
      </div>
      <div class="col-12">
        <p>
          Hemos abierto una beta pública, para acceder a ella registrate desde la parte superior de la pagina y una vez estes registrado escribenos un correo con tus datos a <a href="mailto:platform@takert.com">platform@takert.com</a> y te responderemos lo antes posible respondiendo todas tus dudas y especificandote todas las condiciones del servicio.
        </p>
      </div>
    </div>
  </div>
</div>
@endsection