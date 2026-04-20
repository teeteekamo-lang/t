<?php
/**
 * Google Maps Configuration
 */

// Google Maps API Key
// Replace 'YOUR_API_KEY' with your actual Google Maps API key
// Get your free API key from: https://developers.google.com/maps/documentation/javascript/get-api-key
define('GOOGLE_MAPS_API_KEY', 'YOUR_API_KEY');

// Default resort location (Batangas, Philippines area)
define('RESORT_LATITUDE', 13.7565);
define('RESORT_LONGITUDE', 121.0583);

// Resort information
define('RESORT_NAME', 'Resort Paradise');
define('RESORT_ADDRESS', 'Paradise Beach Road, Batangas, Philippines');
define('RESORT_PHONE', '+1234567890');
define('RESORT_HOURS', '24/7 Open');

// Map settings
define('MAP_ZOOM_LEVEL', 15);
define('MAP_WIDTH', '100%');
define('MAP_HEIGHT', '400px');

// Generate Google Maps URL
function getGoogleMapsUrl() {
    return "https://maps.googleapis.com/maps/api/js?key=" . GOOGLE_MAPS_API_KEY . "&callback=initMap";
}

// Generate directions URL
function getDirectionsUrl() {
    return "https://www.google.com/maps/dir/?api=1&destination=" . RESORT_LATITUDE . "," . RESORT_LONGITUDE;
}

// Generate static map URL (for fallback)
function getStaticMapUrl() {
    return "https://maps.googleapis.com/maps/api/staticmap?" . http_build_query([
        'center' => RESORT_LATITUDE . ',' . RESORT_LONGITUDE,
        'zoom' => MAP_ZOOM_LEVEL,
        'size' => '800x400',
        'markers' => 'color:purple|' . RESORT_LATITUDE . ',' . RESORT_LONGITUDE,
        'key' => GOOGLE_MAPS_API_KEY
    ]);
}
?>
