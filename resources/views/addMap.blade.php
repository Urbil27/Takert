@extends('layouts.app')
@section('mainClass', 'workspace-main')
@section('imports')
<script>
   var latitud = 40.4165000;
    var longitud = -3.7025600;
var map;
   var marker;
function deleteMarker(){
        map.removeLayer(marker);
    }
    window.addEventListener('load', function(){

 
		map = L.map('mapid').setView([latitud, longitud], 10);
  

//L.tileLayer('http://b.tilecloudmade.com/e7b61e61295a44a5b319ca0bd3150890/997/256/18/149531/108306.png', {
    L.tileLayer('https://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}',{
    maxZoom: 20,
    subdomains:['mt0','mt1','mt2','mt3']
}).addTo(map);	
var lat, lng;

       marker = new L.Marker([latitud, longitud]).addTo(map);

map.addEventListener('mousemove', function(ev) {
   lat = ev.latlng.lat;
   lng = ev.latlng.lng;
});

document.getElementById("mapid").addEventListener("dblclick", function (event) {
    // Prevent the browser's context menu from appearing
    event.preventDefault();

    // Add marker
    // L.marker([lat, lng], ....).addTo(map);
   // alert(lat + ' - ' + lng);
    deleteMarker();
    marker = new L.Marker([lat, lng]);
  

    marker.addTo(map);
    document.getElementById('latInput').value = lat;
    document.getElementById('longInput').value = lng;
    
    
    return false; // To disable default popup.
   
});

});

</script>
<style>
    #mapid{
        height: 50vh;
    }
</style>
<script>
   
</script>
@endsection
@section('content')
<div class="container-fluid" id="mapid">

</div>
<form action="/add-map" method="post">
    @csrf
    <input type="hidden" name="id" value="{{$establecimiento->id}}">
    <input type="hidden" id="latInput" name="lat">
    <input type="hidden" id="longInput" name="long">
<div class="container-fluid pt-4">
    <a href="/misEstablecimientos/{{$establecimiento->id}}">
        <button class="btn btn-outline-goodYellow" type="button">Cancelar</button>
    </a>

    <button class="btn btn-goodYellow">Guardar localización</button>
</div>
</form>

@endsection