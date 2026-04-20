# Google Maps Integration Setup Guide

## Overview
The resort booking system now includes Google Maps integration to show the resort location and provide directions to visitors.

## Setup Instructions

### 1. Get Google Maps API Key

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select an existing one
3. Enable the following APIs:
   - **Maps JavaScript API**
   - **Geocoding API**
   - **Directions API** (optional, for directions feature)

4. Go to **Credentials** → **Create Credentials** → **API Key**
5. Copy your API key

### 2. Configure the API Key

Edit the file `config/google-maps.php` and replace `YOUR_API_KEY` with your actual API key:

```php
define('GOOGLE_MAPS_API_KEY', 'your_actual_api_key_here');
```

### 3. Set Your Resort Location

In the same file (`config/google-maps.php`), update the coordinates and information:

```php
// Update these values to match your resort location
define('RESORT_LATITUDE', 13.7565);  // Your latitude
define('RESORT_LONGITUDE', 121.0583); // Your longitude
define('RESORT_ADDRESS', 'Your Resort Address, City, Country');
define('RESORT_PHONE', '+1234567890');
define('RESORT_HOURS', '24/7 Open');
```

### 4. Test the Integration

1. Open your browser and navigate to your resort website
2. Scroll to the "Location desc" section
3. The map should load automatically with your resort location marked

## Features Included

### ✅ Interactive Map
- Custom styled map matching your site theme
- Resort location marker with drop animation
- Nearby points of interest markers
- Responsive design for mobile devices

### ✅ Information Panel
- Resort address, phone, and hours
- Positioned overlay on the map
- Mobile-responsive layout

### ✅ Directions Integration
- "Get Directions" button in info window
- Opens Google Maps with pre-filled destination
- Fallback link if map fails to load

### ✅ Custom Styling
- Purple gradient markers matching site theme
- Clean, modern map appearance
- Smooth animations and transitions

### ✅ Error Handling
- Graceful fallback if API key is invalid
- User-friendly error messages
- Backup link to open in Google Maps

## API Key Security

### 🔒 Recommended Security Measures

1. **Restrict your API key** in Google Cloud Console:
   - Go to API Key settings
   - Under "Application restrictions", select "HTTP referrers"
   - Add your website domain (e.g., `*.yourdomain.com/*`)

2. **Enable API quotas** to prevent abuse:
   - Set daily quotas for Maps JavaScript API
   - Monitor usage in Google Cloud Console

3. **Keep your API key private**:
   - Don't commit it to public repositories
   - Use environment variables in production

## Troubleshooting

### Map Not Loading
- Check if API key is correctly set
- Verify all required APIs are enabled
- Check browser console for error messages

### "Map temporarily unavailable" Message
- API key might be invalid or missing
- Check network connectivity
- Verify API key restrictions

### Styling Issues
- Ensure CSS is properly loaded
- Check for conflicting styles
- Verify responsive breakpoints

## Customization Options

### Change Map Style
Edit the `styles` array in the `initMap()` function in `js/script.php`

### Add More Markers
Update the `nearbyPlaces` array with additional locations

### Modify Info Window
Customize the `infoContent` HTML template in the JavaScript

### Update Colors
Change the gradient colors in the custom SVG icons

## Production Deployment

1. **Use environment variables** for API key:
   ```php
   define('GOOGLE_MAPS_API_KEY', getenv('GOOGLE_MAPS_API_KEY'));
   ```

2. **Enable HTTPS** on your domain (required for Maps API)

3. **Monitor API usage** and set appropriate quotas

4. **Test thoroughly** on different devices and browsers

## Support

For Google Maps API issues:
- [Google Maps Documentation](https://developers.google.com/maps/documentation/javascript)
- [Google Cloud Console](https://console.cloud.google.com/)
- [API Key Help](https://support.google.com/googleapi/answer/6158862)

For resort system issues:
- Check the browser console for JavaScript errors
- Verify PHP error logs
- Ensure all files are properly uploaded and configured
