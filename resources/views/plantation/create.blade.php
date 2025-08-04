@extends('user.layout')

@section('content')
<div class="container mt-5">
    <h2>Add New Plantation</h2>
    <div class="row">
        <div class="col-md-6">
            <form id="mapForm" action="{{ route('plantations.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="plantation_name">Plantation Name:</label>
                    <input type="text" class="form-control" id="plantation_name" name="plantation_name" required>
                </div>
                <div class="form-group">
                    <label for="plantation_latitude">Latitude:</label>
                    <input type="text" class="form-control" id="plantation_latitude" name="plantation_latitude" required>
                </div>
                <div class="form-group">
                    <label for="plantation_longitude">Longitude:</label>
                    <input type="text" class="form-control" id="plantation_longitude" name="plantation_longitude" required>
                </div>
                <div class="form-group">
                    <label for="plantation_zoom">Zoom Level: (Please choose the zoom level that can view all your plantation)</label>
                    <input type="number" class="form-control" id="plantation_zoom" name="plantation_zoom" required>
                </div>
                <div class="form-group">
                    <label for="description">Description:</label>
                    <textarea class="form-control" id="description" name="description">{{ old('description', $plantation->description ?? '') }}</textarea>
                </div>                
                <button type="submit" class="btn btn-primary mt-3">Add Plantation</button>
            </form>
        </div>
        <div class="col-md-6">
            <div id="map" style="height: 400px;"></div> <!-- Ensure you set a height for the map -->
        </div>
    </div>
</div>

<script>
    let map, marker, infowindow;

    function initMap() {
        // Initial position set to Kuala Lumpur, Malaysia
        const initialPosition = { lat: 3.216, lng: 101.727 };

        map = new google.maps.Map(document.getElementById('map'), {
            center: initialPosition,
            zoom: 8,
            mapTypeId: 'satellite',
        });

        marker = new google.maps.Marker({
            map: map,
            position: initialPosition,
            draggable: true,
        });

        infowindow = new google.maps.InfoWindow();
        updateInfoWindow(initialPosition.lat, initialPosition.lng);

        // Update form fields when marker drag ends
        marker.addListener('dragend', function () {
            const pos = marker.getPosition();
            updateFormFields(pos.lat(), pos.lng(), map.getZoom());
        });

        // Update form field for zoom when map zoom changes
        map.addListener('zoom_changed', function () {
            document.getElementById('plantation_zoom').value = map.getZoom();
        });

        // Separate listeners for each input field to update the map
        document.getElementById('plantation_latitude').addEventListener('change', updateFromFields);
        document.getElementById('plantation_longitude').addEventListener('change', updateFromFields);
        document.getElementById('plantation_zoom').addEventListener('change', updateFromFields);
    }

    // Updates the latitude, longitude, and zoom input fields
    function updateFormFields(lat, lng, zoom) {
        document.getElementById('plantation_latitude').value = lat;
        document.getElementById('plantation_longitude').value = lng;
        document.getElementById('plantation_zoom').value = zoom;
        updateInfoWindow(lat, lng);
    }

    // Reads input fields and updates map position and zoom
    function updateFromFields() {
        const lat = parseFloat(document.getElementById('plantation_latitude').value);
        const lng = parseFloat(document.getElementById('plantation_longitude').value);
        const zoom = parseInt(document.getElementById('plantation_zoom').value);
        
        updateMapPosition(lat, lng, zoom);
    }

    // Moves the map to new position based on lat, lng, and zoom
    function updateMapPosition(lat, lng, zoom) {
        const newPosition = { lat, lng };
        map.setCenter(newPosition);
        map.setZoom(zoom);
        marker.setPosition(newPosition);
        updateInfoWindow(lat, lng);
    }

    // Updates the info window with the current lat and lng
    function updateInfoWindow(lat, lng) {
        const contentString = `Latitude: ${lat.toFixed(6)}<br>Longitude: ${lng.toFixed(6)}`;
        infowindow.setContent(contentString);
        infowindow.open(map, marker);
    }
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDb73JnePO3pmFBJJhX_8kofpzoC8HAE2o&callback=initMap" async defer></script>
@endsection