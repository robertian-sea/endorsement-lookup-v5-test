# California YIMBY Endorsement Lookup WordPress Plugin

A WordPress plugin that allows users to find California YIMBY's endorsed candidates in their State Assembly and State Senate districts.

## Features

- Simple address lookup form
- Displays California YIMBY endorsed candidates with photos
- Shows endorsements for both Assembly and Senate districts
- Uses California's official Open Data for district boundaries
- Clean, responsive design
- **No API key required** - works immediately!

## Installation

### Method 1: Upload via WordPress Admin

1. Download and zip the `ca-yimby-endorsement-lookup` folder
2. In WordPress admin, go to **Plugins → Add New → Upload Plugin**
3. Choose the zip file and click **Install Now**
4. Click **Activate Plugin**

### Method 2: FTP Upload

1. Upload the entire `ca-yimby-endorsement-lookup` folder to `/wp-content/plugins/`
2. In WordPress admin, go to **Plugins**
3. Find "California YIMBY Endorsement Lookup" and click **Activate**

## Usage

Add the shortcode to any page or post:

```
[ca_yimby_endorsements]
```

## How It Works

1. User enters their California address (street address, city, and ZIP code only)
2. Plugin automatically appends "CA" and geocodes the address to get coordinates
3. Plugin queries California's official ArcGIS server to find districts
4. Plugin checks endorsement data and displays matching candidates
5. If no endorsements exist in user's districts, appropriate message is shown

The plugin uses a robust multi-strategy geocoding approach:
- First tries the full address
- Falls back to city + ZIP if full address fails
- Falls back to ZIP code if city fails
- Falls back to city only as last resort

## Endorsement Data

Endorsement data is hardcoded in the plugin from California YIMBY's official endorsements page:
https://cayimby.org/endorsements-backend/

To update endorsements, edit the `$endorsements` array in `ca-yimby-endorsement-lookup.php`.

## What Users See

- Candidate photo (from cayimby.org)
- District number and type (e.g., "Assembly District 6")
- Candidate name (e.g., "Maggy Krell")

## Requirements

- WordPress 5.0 or higher
- PHP 7.0 or higher
- Site must be able to make external HTTP requests

## Files Included

- `ca-yimby-endorsement-lookup.php` - Main plugin file with endorsement data
- `assets/style.css` - Styling
- `assets/script.js` - JavaScript for form and display
- `README.md` - This file

## Data Sources

- District boundaries: California Department of Education GIS Services
- Endorsements: California YIMBY (cayimby.org/endorsements)
- Geocoding: OpenStreetMap Nominatim

## License

GPL v2 or later

## Version

1.0.0

## Credits

Built for California YIMBY
Data from cayimby.org/endorsements
