@extends('user.layout')

@section('content')

<div class="container mt-5">
    <h2>Edit Plantation</h2>
    <div class="row">
        <div class="col-md-6">
            <form id="mapForm" action="{{ route('plantations.update', $plantation->id) }}" method="POST">
                @csrf
                @method('PUT') {{-- Spoofing a PUT request --}}
                <div class="form-group">
                    <label for="plantation_name">Plantation Name:</label>
                    <input type="text" class="form-control" id="plantation_name" name="plantation_name" value="{{ $plantation->plantation_name }}" required>
                </div>
                <div class="form-group">
                    <label for="plantation_longitude">Longitude:</label>
                    <input type="text" class="form-control" id="plantation_longitude" name="plantation_longitude" value="{{ $plantation->plantation_longitude }}" required>
                </div>
                <div class="form-group">
                    <label for="plantation_latitude">Latitude:</label>
                    <input type="text" class="form-control" id="plantation_latitude" name="plantation_latitude" value="{{ $plantation->plantation_latitude }}" required>
                </div>
                <div class="form-group">
                    <label for="plantation_zoom">Zoom Level: (Please choose the zoom level that can view all your plantation)</label>
                    <input type="number" class="form-control" id="plantation_zoom" name="plantation_zoom" value="{{ $plantation->plantation_zoom }}" required>
                </div>
                <div class="form-group">
                    <label for="description">Description:</label>
                    <textarea class="form-control" id="description" name="description">{{$plantation->description}}</textarea>
                </div>       
                <button type="submit" class="btn btn-primary mt-3">Update Plantation</button>
            </form>
        </div>
        <div class="col-md-6">
            <div id="map" style="height: 400px; width: 100%;background-color:aqua;"></div>
        </div>
    </div>
</div>

<script>
    let map, marker, infowindow;

    function initMap() {
        // Use PHP to inject latitude, longitude, and zoom level from the database
        const initialPosition = {
            lat: parseFloat('{{ $plantation->plantation_latitude }}'),
            lng: parseFloat('{{ $plantation->plantation_longitude }}')
        };

        // Use the zoom level from the database, or default to 8 if it's not set
        const initialZoom = parseInt('{{ $plantation->plantation_zoom ?? 8 }}');

        map = new google.maps.Map(document.getElementById('map'), {
            center: initialPosition,
            zoom: initialZoom,
            mapTypeId: 'satellite'
        });

        marker = new google.maps.Marker({
            map: map,
            position: initialPosition,
            draggable: true
        });

        infowindow = new google.maps.InfoWindow();
        updateInfoWindow(initialPosition.lat, initialPosition.lng);

        marker.addListener('dragend', function() {
            const pos = marker.getPosition();
            document.getElementById('plantation_latitude').value = pos.lat();
            document.getElementById('plantation_longitude').value = pos.lng();
            document.getElementById('plantation_zoom').value = map.getZoom();
            updateInfoWindow(pos.lat(), pos.lng());
        });

        map.addListener('zoom_changed', function() {
            document.getElementById('plantation_zoom').value = map.getZoom();
        });
    }

    function updateMapPosition(lat, lng, zoom = map.getZoom()) {
        const newPosition = {lat, lng};
        map.setCenter(newPosition);
        map.setZoom(zoom);
        marker.setPosition(newPosition);
        updateInfoWindow(lat, lng);
    }

    function updateInfoWindow(lat, lng) {
        const contentString = `Latitude: ${lat.toFixed(6)}<br>Longitude: ${lng.toFixed(6)}`;
        infowindow.setContent(contentString);
        infowindow.open(map, marker);
    }
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDb73JnePO3pmFBJJhX_8kofpzoC8HAE2o&callback=initMap" async defer></script>
@endsection
