jQuery(document).ready(function($) {
    
    console.log('CA YIMBY Endorsement Lookup script loaded');
    console.log('Form element:', $('#ca-yimby-form').length);
    
    $('#ca-yimby-form').on('submit', function(e) {
        e.preventDefault();
        
        console.log('Form submitted');
        
        var $form = $(this);
        
        // Get form values using the form context
        var address = $form.find('input[name="address"]').val();
        var city = $form.find('input[name="city"]').val();
        var zip = $form.find('input[name="zip"]').val();
        
        console.log('Form values:', {address: address, city: city, zip: zip});
        
        // Trim values
        address = address ? address.trim() : '';
        city = city ? city.trim() : '';
        zip = zip ? zip.trim() : '';
        
        console.log('Trimmed values:', {address: address, city: city, zip: zip});
        
        // Validate
        if (!address || !city || !zip) {
            console.log('Validation failed - empty fields');
            showError('Please fill in all fields.');
            return false;
        }
        
        // Validate ZIP code
        if (!/^\d{5}$/.test(zip)) {
            console.log('Validation failed - invalid ZIP');
            showError('Please enter a valid 5-digit ZIP code.');
            return false;
        }
        
        console.log('Validation passed, making AJAX call');
        
        // Show loading, hide results and errors
        $('#ca-yimby-loading').show();
        $('#ca-yimby-results').hide();
        $('#ca-yimby-error').hide();
        $('.ca-yimby-button').prop('disabled', true);
        
        // Make AJAX request
        $.ajax({
            url: caYimbyEndorsement.ajaxUrl,
            type: 'POST',
            data: {
                action: 'lookup_endorsements',
                nonce: caYimbyEndorsement.nonce,
                address: address,
                city: city,
                zip: zip
            },
            success: function(response) {
                console.log('AJAX response received:', response);
                
                $('#ca-yimby-loading').hide();
                $('.ca-yimby-button').prop('disabled', false);
                
                if (response.success) {
                    displayResults(response.data.endorsements);
                } else {
                    showError(response.data.message || 'An error occurred. Please try again.');
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX error:', status, error);
                console.error('Response:', xhr.responseText);
                
                $('#ca-yimby-loading').hide();
                $('.ca-yimby-button').prop('disabled', false);
                showError('A network error occurred. Please check your connection and try again.');
            }
        });
        
        return false;
    });
    
    function displayResults(endorsements) {
        var html = '';
        
        // Display Assembly endorsement
        if (endorsements.assembly) {
            html += createEndorsementCard(endorsements.assembly);
        }
        
        // Display Senate endorsement
        if (endorsements.senate) {
            html += createEndorsementCard(endorsements.senate);
        }
        
        $('#ca-results-content').html(html);
        $('#ca-yimby-results').slideDown();
    }
    
    function createEndorsementCard(endorsement) {
        var html = '<div class="legislator-card">';
        html += '<div class="legislator-header">';
        
        // Add candidate photo
        if (endorsement.image) {
            html += '<img src="' + escapeHtml(endorsement.image) + '" alt="' + escapeHtml(endorsement.name) + '" class="endorsement-photo">';
        }
        
        html += '<div class="legislator-title">';
        html += '<p class="office-title">' + escapeHtml(endorsement.district_label) + '</p>';
        
        // Make candidate name a clickable link
        if (endorsement.url) {
            html += '<h5><a href="' + escapeHtml(endorsement.url) + '" target="_blank" rel="noopener noreferrer">' + escapeHtml(endorsement.name) + '</a></h5>';
        } else {
            html += '<h5>' + escapeHtml(endorsement.name) + '</h5>';
        }
        
        html += '</div>';
        html += '</div>';
        html += '</div>';
        
        return html;
    }
    
    function showError(message) {
        $('#ca-yimby-error').html(message).slideDown();
        $('#ca-yimby-results').hide();
    }
    
    function escapeHtml(text) {
        var map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return String(text).replace(/[&<>"']/g, function(m) { return map[m]; });
    }
});
