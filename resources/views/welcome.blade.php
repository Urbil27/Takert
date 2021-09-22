@extends('layouts.app')

@section('imports')
<script src="https://cdn.jsdelivr.net/npm/pselect.js@4.0.1/dist/pselect.min.js" ></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fjalla+One&display=swap" rel="stylesheet">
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
                <select name="provincia" id="ps-prov" class="form-control col-md-4 col-sm-12"></select>
                <select name="municipio" id="ps-mun" class="ml-1 form-control col-md-4 col-sm-12"></select>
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
<div class="container-fluid bg-lightYellow"style="margin-top: -17vw;margin-bottom: -35px; padding-top: 10vw; padding-bottom: 35px;">
  <div class="row">
  <div class="container" >
  <div class="row">
    <div class="col-md-6 col-sm-12" style="margin-top: 200px; font-family: 'Fjalla One', sans-serif;">
      <h1 style="font-size: 3em;">¡La solución de carta digital que tu negocio necesita!</h1>
    </div>
    <div class="col-md-6 col-sm-12">
        <img src="img/fotos-landing/EditorLanding.png" alt="altenativa" style="height: 500px;">
    </div>
  </div>
</div>
</div>
</div>

@endsection