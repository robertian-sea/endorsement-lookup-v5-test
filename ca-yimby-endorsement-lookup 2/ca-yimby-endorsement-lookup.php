<?php
/**
 * Plugin Name: California YIMBY Endorsement Lookup
 * Plugin URI: https://cayimby.org
 * Description: Allows users to find California YIMBY's endorsed candidates in their State Assembly and State Senate districts.
 * Version: 1.0.0
 * Author: California YIMBY
 * License: GPL v2 or later
 * Text Domain: ca-yimby-endorsement-lookup
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class CA_YIMBY_Endorsement_Lookup {
    
    // California's official ArcGIS FeatureServer endpoints
    const ASSEMBLY_LAYER_URL = 'https://services3.arcgis.com/fdvHcZVgB2QSRNkL/arcgis/rest/services/Legislative/FeatureServer/0/query';
    const SENATE_LAYER_URL = 'https://services3.arcgis.com/fdvHcZVgB2QSRNkL/arcgis/rest/services/Legislative/FeatureServer/1/query';
    
    // California YIMBY endorsements data
    private $endorsements = array(
        'senate' => array(
            '2' => array('name' => 'Damon Connolly', 'image' => 'https://cayimby.org/wp-content/uploads/2026/01/2026_Endorsements-SD2-300x300.jpg', 'url' => 'https://www.damonconnolly.com/'),
            '8' => array('name' => 'Angelique Ashby', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-SD8-1-300x300.jpg', 'url' => 'https://ashbyforsenate.com/'),
            '12' => array('name' => 'Nathan Magsig', 'image' => 'https://cayimby.org/wp-content/uploads/2026/01/2026_Endorsements-SD12-300x300.jpg', 'url' => 'https://www.nathanmagsig.com/'),
            '14' => array('name' => 'Esmeralda Soria', 'image' => 'https://cayimby.org/wp-content/uploads/2026/03/2026_Endorsements-SD14-300x300.jpg', 'url' => 'https://soriaforcalifornia.com/'),
            '16' => array('name' => 'Melissa Hurtado', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-SD16-300x300.jpg', 'url' => 'https://www.melissahurtado.com/'),
            '18' => array('name' => 'Steve Padilla', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-SD18-300x300.jpg', 'url' => 'https://www.votestevepadilla.com/'),
            '24' => array('name' => 'John Erickson', 'image' => 'https://cayimby.org/wp-content/uploads/2026/01/2026_Endorsements-SD24-300x300.jpg', 'url' => 'https://www.johnerickson4senate.com/'),
            '26' => array('name' => 'Sara Hernandez', 'image' => 'https://cayimby.org/wp-content/uploads/2026/01/2026_Endorsements-SD26-300x300.jpg', 'url' => 'https://www.sarahernandez.com/'),
            '28' => array('name' => 'Lola Smallwood-Cuevas', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-SD28-300x300.jpg', 'url' => 'https://lolaforca.com/'),
            '34' => array('name' => 'Avelino Valencia', 'image' => 'https://cayimby.org/wp-content/uploads/2026/01/2026_Endorsements-SD34-300x300.jpg', 'url' => 'https://www.avelinovalencia.com/'),
            '38' => array('name' => 'Catherine Blakespear', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-SD38-300x300.jpg', 'url' => 'https://catherineblakespear.com'),
            '40' => array('name' => 'Mara Elliott', 'image' => 'https://cayimby.org/wp-content/uploads/2026/01/2026_Endorsements-SD40-300x300.jpg', 'url' => 'https://maraelliott.com/'),
        ),
        'assembly' => array(
            '1' => array('name' => 'Heather Hadwick', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD1-300x300.jpg', 'url' => 'https://ad01.asmrc.org/'),
            '3' => array('name' => 'Andrew Coolidge', 'image' => 'https://cayimby.org/wp-content/uploads/2026/02/2026_Endorsements-AD3-300x300.jpg', 'url' => 'https://coolidgeforassembly.com/'),
            '4' => array('name' => 'Cecilia Aguiar-Curry', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD4-300x300.jpg', 'url' => 'https://ceciliaforassembly.com/'),
            '5' => array('name' => 'Joe Patterson', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD5-300x300.jpg', 'url' => 'https://joepatterson.com/'),
            '6' => array('name' => 'Maggy Krell', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD6-300x300.jpg', 'url' => 'https://maggykrellforassembly.com/'),
            '7' => array('name' => 'Josh Hoover', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD7-300x300.jpg', 'url' => 'https://hooverforassembly.com/'),
            '8' => array('name' => 'David Tangipa', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD8-300x300.jpg', 'url' => 'https://www.davidtangipaforassembly.com/'),
            '9' => array('name' => 'Heath Flora', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD9-300x300.jpg', 'url' => 'https://heathflora.com/'),
            '11' => array('name' => 'Lori Wilson', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD11-300x300.jpg', 'url' => 'https://www.instagram.com/asmloridwilson/?hl=en'),
            '12' => array('name' => 'Eric Lucan', 'image' => 'https://cayimby.org/wp-content/uploads/2026/02/2026_Endorsements-AD12-300x300.jpg', 'url' => 'https://www.ericlucan.com/'),
            '13' => array('name' => 'Rhodesia Ransom', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD13-300x300.jpg', 'url' => 'https://voteransom.com/'),
            '14' => array('name' => 'Buffy Wicks', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD14-300x300.jpg', 'url' => 'https://buffywicks.com/'),
            '15' => array('name' => 'Anamarie Ávila Farías', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD15-300x300.jpg', 'url' => 'https://anamarieforassembly.com/'),
            '17' => array('name' => 'Matt Haney', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD17-300x300.jpg', 'url' => 'https://www.matthaney.com/'),
            '18' => array('name' => 'Mia Bonta', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD18-300x300.jpg', 'url' => 'https://www.miabonta.com/'),
            '19' => array('name' => 'Catherine Stefani', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD19-300x300.jpg', 'url' => 'https://www.votecatherinestefani.com/'),
            '22' => array('name' => 'Juan Alanis', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD22-300x300.jpg', 'url' => 'https://alanisforassembly.com/'),
            '23' => array('name' => 'Marc Berman', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD23-300x300.jpg', 'url' => 'https://www.voteberman.com/'),
            '24' => array('name' => 'Alex Lee', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD24-300x300.jpg', 'url' => 'https://www.votealexlee.com/'),
            '25' => array('name' => 'Ash Kalra', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD25-300x300.jpg', 'url' => 'https://www.instagram.com/ash_kalra/?hl=en'),
            '26' => array('name' => 'Patrick Ahrens', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD26-300x300.jpg', 'url' => 'https://patrickahrens.com/'),
            '27' => array('name' => 'Brian Pacheco', 'image' => 'https://cayimby.org/wp-content/uploads/2026/02/2026_Endorsements-AD27-300x300.jpg', 'url' => 'https://www.pachecoforca.com/'),
            '29' => array('name' => 'Speaker Robert Rivas', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_Endorsements-AD29-300x300.jpg', 'url' => 'https://rivasca.org/'),
            '31' => array('name' => 'Annalisa Perea', 'image' => 'https://cayimby.org/wp-content/uploads/2026/01/2026_Endorsements-AD31-300x300.jpg', 'url' => 'https://www.pereaforassembly.com/'),
            '35' => array('name' => 'Andrae Gonzales', 'image' => 'https://cayimby.org/wp-content/uploads/2026/01/2026_Endorsements-AD-35-300x300.jpg', 'url' => 'https://www.andraegonzales.com/'),
            '38' => array('name' => 'Steve Bennett', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD38-300x300.jpg', 'url' => 'https://stevebennettforassembly.com/'),
            '39' => array('name' => 'Juan Carrillo', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD39-300x300.jpg', 'url' => 'https://votejuancarrillo.com/'),
            '40' => array('name' => 'Pilar Schiavo', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD40-300x300.jpg', 'url' => 'https://pilar4ca.com/'),
            '41' => array('name' => 'John Harabedian', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD41-300x300.jpg', 'url' => 'https://johnharabedian.com/'),
            '44' => array('name' => 'Nick Schultz', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD44-300x300.jpg', 'url' => 'https://www.instagram.com/votenickschultz/?hl=en'),
            '45' => array('name' => 'James Ramos', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD45-300x300.jpg', 'url' => 'https://www.jamesramos.org/'),
            '46' => array('name' => 'Jesse Gabriel', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD46-300x300.jpg', 'url' => 'https://jessegabriel.com/'),
            '49' => array('name' => 'Mike Fong', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD49-300x300.jpg', 'url' => 'https://mikefong.org/'),
            '50' => array('name' => 'Robert Garcia', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD50-300x300.jpg', 'url' => 'https://robertgarcia4ca.com/'),
            '52' => array('name' => 'Jessica Caloza', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD52-300x300.jpg', 'url' => 'https://www.jessicacaloza.com/'),
            '53' => array('name' => 'Michelle Rodriguez', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD53-300x300.jpg', 'url' => 'https://michelleforassembly.com/'),
            '54' => array('name' => 'Mark González', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD54-300x300.jpg', 'url' => 'https://www.markgonzalezforassembly.com/'),
            '57' => array('name' => 'Sade Elhawary', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD57-300x300.jpg', 'url' => 'https://sadeforassembly.com/'),
            '59' => array('name' => 'Phillip Chen', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD59-300x300.jpg', 'url' => 'https://www.phillipchen.org/'),
            '60' => array('name' => 'Dr. Corey A. Jackson', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD60-300x300.jpg', 'url' => 'https://www.instagram.com/asmcoreyjackson/?hl=en'),
            '61' => array('name' => 'Tina McKinnor', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD61-300x300.jpg', 'url' => 'https://www.tina4ca.com/'),
            '66' => array('name' => 'Sara Deen', 'image' => 'https://cayimby.org/wp-content/uploads/2026/02/2026_Endorsements-AD66-300x300.jpg', 'url' => 'https://www.saradeenforca.com/'),
            '67' => array('name' => 'Ali Taj', 'image' => 'https://cayimby.org/wp-content/uploads/2026/02/2026_Endorsements-AD67-300x300.jpg', 'url' => 'https://ali4assembly.com/'),
            '68' => array('name' => 'David Peñaloza', 'image' => 'https://cayimby.org/wp-content/uploads/2026/02/2026_Endorsements-AD68-300x300.jpg', 'url' => 'https://davidpenaloza.com/'),
            '69' => array('name' => 'Josh Lowenthal', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD69-300x300.jpg', 'url' => 'https://joshlowenthal.com/'),
            '72' => array('name' => 'Chris Kluwe', 'image' => 'https://cayimby.org/wp-content/uploads/2026/02/2026_Endorsements-AD72-300x300.jpg', 'url' => 'https://www.kluweoc.com/'),
            '76' => array('name' => 'Dr. Darshana Patel', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD76-300x300.jpg', 'url' => 'https://patelforassembly.com/'),
            '78' => array('name' => 'Chris Ward', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD78-300x300.jpg', 'url' => 'https://voteforward.com/'),
            '79' => array('name' => 'Dr. Lashae Sharp-Collins', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD79-300x300.jpg', 'url' => 'https://www.lashaeforassembly.com/'),
            '80' => array('name' => 'David Alvarez', 'image' => 'https://cayimby.org/wp-content/uploads/2025/12/2026_endorsement-AD80-300x300.jpg', 'url' => 'https://www.davidalvarez.com/'),
        )
    );
    
    public function __construct() {
        // Add shortcode
        add_shortcode('ca_yimby_endorsements', array($this, 'render_lookup_form'));
        
        // Enqueue scripts and styles
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
        
        // AJAX handler
        add_action('wp_ajax_lookup_endorsements', array($this, 'ajax_lookup_endorsements'));
        add_action('wp_ajax_nopriv_lookup_endorsements', array($this, 'ajax_lookup_endorsements'));
    }
    
    /**
     * Enqueue CSS and JavaScript
     */
    public function enqueue_assets() {
        wp_enqueue_style(
            'ca-yimby-endorsement-css',
            plugin_dir_url(__FILE__) . 'assets/style.css',
            array(),
            '1.0.0'
        );
        
        wp_enqueue_script(
            'ca-yimby-endorsement-js',
            plugin_dir_url(__FILE__) . 'assets/script.js',
            array('jquery'),
            '1.0.0',
            true
        );
        
        // Pass AJAX URL to JavaScript
        wp_localize_script('ca-yimby-endorsement-js', 'caYimbyEndorsement', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('ca_yimby_endorsement_nonce')
        ));
    }
    
    /**
     * Render the lookup form
     */
    public function render_lookup_form($atts) {
        ob_start();
        ?>
        <div class="ca-yimby-endorsement-container">
            <h3>See Who California YIMBY Endorsed in Your District</h3>
            <p>Enter your California address to see our endorsed candidates.</p>
            
            <form id="ca-yimby-form" class="ca-yimby-form">
                <div class="form-group">
                    <label for="ca-address">Street Address</label>
                    <input type="text" id="ca-address" name="address" required placeholder="123 Main St">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="ca-city">City</label>
                        <input type="text" id="ca-city" name="city" required placeholder="Sacramento">
                    </div>
                    
                    <div class="form-group">
                        <label for="ca-zip">ZIP Code</label>
                        <input type="text" id="ca-zip" name="zip" required placeholder="95814" pattern="[0-9]{5}">
                    </div>
                </div>
                
                <button type="submit" class="ca-yimby-button">See who we endorsed</button>
            </form>
            
            <div id="ca-yimby-loading" class="ca-loading" style="display: none;">
                <p>Looking up endorsements...</p>
            </div>
            
            <div id="ca-yimby-error" class="ca-error" style="display: none;"></div>
            
            <div id="ca-yimby-results" class="ca-results" style="display: none;">
                <h4>California YIMBY endorsed:</h4>
                <div id="ca-results-content"></div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
    
    /**
     * AJAX handler for endorsement lookup
     */
    public function ajax_lookup_endorsements() {
        // Verify nonce
        check_ajax_referer('ca_yimby_endorsement_nonce', 'nonce');
        
        // Get and sanitize input
        $address = sanitize_text_field($_POST['address']);
        $city = sanitize_text_field($_POST['city']);
        $zip = sanitize_text_field($_POST['zip']);
        
        // Build full address
        $full_address = $address . ', ' . $city . ', CA ' . $zip;
        
        // Geocode the address
        $geocode_data = $this->geocode_address($full_address);
        
        if (!$geocode_data) {
            wp_send_json_error(array(
                'message' => 'Could not find this address. Please verify the address is correct and in California.'
            ));
            return;
        }
        
        // Query California's official data for districts
        $assembly_district = $this->query_district(self::ASSEMBLY_LAYER_URL, $geocode_data['lat'], $geocode_data['lng']);
        $senate_district = $this->query_district(self::SENATE_LAYER_URL, $geocode_data['lat'], $geocode_data['lng']);
        
        $endorsements = array();
        
        // Check for Assembly endorsement
        if ($assembly_district && isset($assembly_district['GEOID'])) {
            $district_num = $assembly_district['GEOID'];
            // Remove leading zeros for lookup (e.g., "06" becomes "6")
            $district_key = ltrim($district_num, '0');
            
            if (isset($this->endorsements['assembly'][$district_key])) {
                $endorsements['assembly'] = array_merge(
                    $this->endorsements['assembly'][$district_key],
                    array(
                        'district' => $district_num,
                        'district_label' => 'Assembly District ' . $district_key
                    )
                );
            }
        }
        
        // Check for Senate endorsement
        if ($senate_district && isset($senate_district['GEOID'])) {
            $district_num = $senate_district['GEOID'];
            // Remove leading zeros for lookup (e.g., "08" becomes "8")
            $district_key = ltrim($district_num, '0');
            
            if (isset($this->endorsements['senate'][$district_key])) {
                $endorsements['senate'] = array_merge(
                    $this->endorsements['senate'][$district_key],
                    array(
                        'district' => $district_num,
                        'district_label' => 'Senate District ' . $district_key
                    )
                );
            }
        }
        
        if (empty($endorsements)) {
            wp_send_json_error(array(
                'message' => 'California YIMBY has not made an endorsement in either the Assembly or Senate district at this address.'
            ));
            return;
        }
        
        wp_send_json_success(array(
            'endorsements' => $endorsements
        ));
    }
    
    /**
     * Geocode address using U.S. Census Bureau Geocoder with fallback
     */
    private function geocode_address($address) {
        // Extract components from full address
        $parts = explode(',', $address);
        $street = isset($parts[0]) ? trim($parts[0]) : '';
        $city = isset($parts[1]) ? trim($parts[1]) : '';
        $state_zip = isset($parts[2]) ? trim($parts[2]) : '';
        
        // Extract state and ZIP from "CA 92705"
        $state = '';
        $zip = '';
        if (preg_match('/([A-Z]{2})\s+(\d{5})/', $state_zip, $matches)) {
            $state = $matches[1];
            $zip = $matches[2];
        }
        
        // Try Census Bureau geocoder first
        $result = $this->try_census_geocoder($street, $city, $state, $zip);
        if ($result) {
            return $result;
        }
        
        // Fallback to OpenStreetMap Nominatim
        return $this->try_nominatim_geocoder($address);
    }
    
    /**
     * Try U.S. Census Bureau Geocoder
     */
    private function try_census_geocoder($street, $city, $state, $zip) {
        $census_url = 'https://geocoding.geo.census.gov/geocoder/locations/address';
        
        $query_params = array(
            'street' => $street,
            'city' => $city,
            'state' => $state,
            'zip' => $zip,
            'benchmark' => 'Public_AR_Current',
            'format' => 'json'
        );
        
        $query_url = add_query_arg($query_params, $census_url);
        
        $response = wp_remote_get($query_url, array(
            'timeout' => 15,
            'headers' => array(
                'User-Agent' => 'WordPress-CA-YIMBY-Endorsement-Lookup/3.1'
            )
        ));
        
        if (is_wp_error($response)) {
            error_log('Census geocoder error: ' . $response->get_error_message());
            return false;
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        // Check if we got a match
        if (isset($data['result']['addressMatches']) && !empty($data['result']['addressMatches'])) {
            $match = $data['result']['addressMatches'][0];
            
            if (isset($match['coordinates']['x']) && isset($match['coordinates']['y'])) {
                return array(
                    'lat' => floatval($match['coordinates']['y']),
                    'lng' => floatval($match['coordinates']['x'])
                );
            }
        }
        
        error_log('Census geocoder returned no matches for: ' . $street . ', ' . $city . ', ' . $state . ' ' . $zip);
        return false;
    }
    
    /**
     * Fallback: Try OpenStreetMap Nominatim geocoder
     */
    private function try_nominatim_geocoder($address) {
        $geocode_url = add_query_arg(array(
            'q' => urlencode($address),
            'format' => 'json',
            'limit' => 1,
            'countrycodes' => 'us'
        ), 'https://nominatim.openstreetmap.org/search');
        
        $response = wp_remote_get($geocode_url, array(
            'timeout' => 15,
            'headers' => array(
                'User-Agent' => 'WordPress-CA-YIMBY-Endorsement-Lookup/3.1'
            )
        ));
        
        if (is_wp_error($response)) {
            error_log('Nominatim geocoder error: ' . $response->get_error_message());
            return false;
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        if (!empty($data) && isset($data[0]['lat']) && isset($data[0]['lon'])) {
            $lat = floatval($data[0]['lat']);
            $lng = floatval($data[0]['lon']);
            
            // Verify it's in California
            if ($lat >= 32.5 && $lat <= 42.0 && $lng >= -124.5 && $lng <= -114.0) {
                return array(
                    'lat' => $lat,
                    'lng' => $lng
                );
            }
        }
        
        error_log('Nominatim geocoder failed for: ' . $address);
        return false;
    }
    
    /**
     * Query ArcGIS FeatureServer to find which district contains the point
     */
    private function query_district($layer_url, $lat, $lng) {
        $geometry = json_encode(array(
            'x' => $lng,
            'y' => $lat,
            'spatialReference' => array('wkid' => 4326)
        ));
        
        $query_params = array(
            'geometry' => $geometry,
            'geometryType' => 'esriGeometryPoint',
            'inSR' => '4326',
            'spatialRel' => 'esriSpatialRelIntersects',
            'outFields' => '*',
            'returnGeometry' => 'false',
            'f' => 'json'
        );
        
        $query_url = add_query_arg($query_params, $layer_url);
        
        $response = wp_remote_get($query_url, array(
            'timeout' => 15
        ));
        
        if (is_wp_error($response)) {
            return null;
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        if (!isset($data['features']) || empty($data['features'])) {
            return null;
        }
        
        return $data['features'][0]['attributes'];
    }
}

// Initialize the plugin
new CA_YIMBY_Endorsement_Lookup();

// Add settings page
add_action('admin_menu', 'ca_yimby_endorsement_settings_menu');

function ca_yimby_endorsement_settings_menu() {
    add_options_page(
        'CA YIMBY Endorsement Lookup',
        'CA YIMBY Endorsements',
        'manage_options',
        'ca-yimby-endorsement-lookup',
        'ca_yimby_endorsement_settings_page'
    );
}

function ca_yimby_endorsement_settings_page() {
    ?>
    <div class="wrap">
        <h1>California YIMBY Endorsement Lookup</h1>
        
        <div class="card">
            <h2>How to Use</h2>
            <p>Add the following shortcode to any page or post:</p>
            <code>[ca_yimby_endorsements]</code>
            
            <h3 style="margin-top: 20px;">About</h3>
            <p>This plugin shows California YIMBY's endorsed candidates based on the user's address.</p>
            <p>Endorsement data is from: <a href="https://cayimby.org/endorsements-backend/" target="_blank">cayimby.org/endorsements-backend</a></p>
            <p><strong>No API key required</strong> - works immediately!</p>
        </div>
    </div>
    <?php
}
