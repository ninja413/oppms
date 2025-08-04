@extends('manager.layout')

@section('content')
<div class="container">
    <h3 class="mb-3">Plantation Location</h3>
    <!-- The div element for the map -->
    <div id="map" style="height: 400px; width: 100%;background-color:aqua;"></div>
    <button id="resetMap" class="btn btn-primary mt-3 mb-3">Reset Map View</button>
    <hr>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $plantation->plantation_name }}</h5>
            <p class="card-text">Longitude: {{ $plantation->plantation_longitude }}</p>
            <p class="card-text">Latitude: {{ $plantation->plantation_latitude }}</p>
            <p class="card-text">Description: {{ \Illuminate\Support\Str::limit($plantation->description, 50, '...') }}</p>
        </div>
    </div>

    <script>
        let map, marker, infowindow;
        const defaultLocation = {
            lat: parseFloat('{{ $plantation->plantation_latitude }}'), 
            lng: parseFloat('{{ $plantation->plantation_longitude }}')
        };
        const defaultZoom = parseInt('{{ $plantation->plantation_zoom }}');
    
        function initMap() {
            map = new google.maps.Map(document.getElementById('map'), {
                center: defaultLocation,
                zoom: defaultZoom,
                mapTypeId: 'satellite',
            });
    
            marker = new google.maps.Marker({
                position: defaultLocation,
                map: map
            });
    
            infowindow = new google.maps.InfoWindow({
                content: `Latitude: ${defaultLocation.lat}<br>Longitude: ${defaultLocation.lng}`
            });
            infowindow.open(map, marker);
    
            document.getElementById('resetMap').addEventListener('click', resetMapView);
        }
    
        function resetMapView() {
            map.setCenter(defaultLocation);
            map.setZoom(defaultZoom);
            infowindow.open(map, marker);
        }
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDb73JnePO3pmFBJJhX_8kofpzoC8HAE2o&callback=initMap" async defer></script>
</div>
@endsection
