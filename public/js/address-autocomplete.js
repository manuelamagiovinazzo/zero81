document.addEventListener('DOMContentLoaded', function() {
    const addressInput = document.getElementById('delivery_address');
    if (!addressInput) return;

    const autocomplete = new google.maps.places.Autocomplete(addressInput, {
        componentRestrictions: { country: 'IT' },
        fields: ['address_components', 'formatted_address', 'geometry'],
        types: ['address']
    });

    autocomplete.addListener('place_changed', function() {
        const place = autocomplete.getPlace();
        if (!place.geometry) {
            console.error("Nessun dato di localizzazione disponibile");
            return;
        }

        addressInput.value = place.formatted_address;
    });

    addressInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && document.querySelector('.pac-container:visible')) {
            e.preventDefault();
        }
    });
});