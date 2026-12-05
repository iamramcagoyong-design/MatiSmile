<?php
$title = 'Find clinics';
$head = '<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">';
$scripts = '<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script><script src="' . asset('js/clinics.js') . '"></script>';
?>
<section class="finder">
  <aside>
    <input id="q" type="search" placeholder="Search by clinic name or address" aria-label="Search clinics">
    <button id="locate" class="btn sm" type="button">Find clinics near me</button>
    <p id="route-info" class="muted" role="status"></p>
    <div id="list"></div>
  </aside>
  <div id="map" role="region" aria-label="Map of dental clinics in Mati City"></div>
</section>
