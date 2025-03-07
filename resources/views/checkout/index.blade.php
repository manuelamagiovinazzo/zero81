<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&family=Sour+Gummy:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/back_button.css') }}">
    
    <style>
        body {
            font-family: 'Lexend', sans-serif;
            background-color: #222;  
            color: #fff;
            margin-top: 100px;        
            overflow-x: hidden; /* Rimuove lo scroll orizzontale */
        }

        .text-center {
            font-family: Sour Gummy;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 1);
            font-size: 5rem;
            border-bottom: 1px solid;
        }

        .section {
            padding-bottom: 50px; /* Adds 20px padding to the top and bottom of each section */
        }

        .time-slot-label {
            width: 100px; /* Adjust width to ensure uniform size */
            display: flex;
            align-items: center;
            padding: 10px;
            border-radius: 10px;
            background-color: #A20021;
            border-color: #A20021;
            color: white;
        }

        .mb-3 {
            font-size: 1rem;
        }

        .form-control {
            background-color: #555;
            color: white;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 5px;
        }

        .btn-success {
            display: block;
            width: 100%;
            padding: 15px;
            font-size: 2rem ;
            font-weight: bold;
            text-transform: uppercase;
        }

        .error-message {
            color: red;
            font-size: 0.9rem;
            display: none;
            margin-top: 5px;
        }

        .error-icon {
            color: red;
            margin-right: 5px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .footer-section {
                text-align: center;
            }
            .social-icons {
                text-align: center;
            }
            .header-section {
                text-align: center;
            }
        }

        .suggested-slot {
            border: 3px solid #28a745 !important;
            background-color: rgba(40, 167, 69, 0.2) !important;
            position: relative;
        }

        .suggested-slot::after {
            content: "orario consigliato";
            position: absolute;
            bottom: -25px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 0.8rem;
            color:rgb(252, 252, 252);
            white-space: nowrap;
            background-color: rgba(0, 0, 0, 0.7);
            padding: 2px 5px;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    @include('/header_footer/header')
    @include('header_footer/back_button')

    <!-- Contenuto Checkout -->
    <div class="container my-5">
    <h1 class="text-center">CHECKOUT</h1>

    <!-- Form di checkout -->
    <form action="{{ route('checkout.confirm') }}" method="POST" class="mt-4" id="checkout-form">
    @csrf

    <div class="section">
        <h4>🕒 Seleziona l'orario di consegna:</h4>
        <div class="mb-3">
            <div class="d-flex flex-wrap gap-2" id="time-slot-container">
                @php
                    $availableTimeSlots = [];
                    $existingOrders = [];
                    
                    // Connect to the database
                    $mysqli = new mysqli("localhost", "huzi", "Ah11974h@1", "Zero81");

                    // Check connection
                    if ($mysqli->connect_error) {
                        die("Connection failed: " . $mysqli->connect_error);
                    }

                    // Get the available time slots and existing orders
                    $sql = "SELECT delivery_time, COUNT(*) as order_count, 
                            GROUP_CONCAT(delivery_address SEPARATOR '|||') as addresses 
                            FROM orders 
                            WHERE DATE(created_at) = CURDATE() 
                            AND status = 'pending'  -- Add this condition
                            GROUP BY delivery_time";

                    $result = $mysqli->query($sql);

                    // Initialize all time slots as available
                    foreach (range(18, 22) as $hour) {
                        foreach ([0, 30] as $minute) {
                            $startTime = sprintf("%02d:%02d", $hour, $minute);
                            $endHour = $hour;
                            $endMinute = $minute + 30;
                            if ($endMinute >= 60) {
                                $endHour += 1;
                                $endMinute = 0;
                            }
                            $endTime = sprintf("%02d:%02d", $endHour, $endMinute);
                            $timeSlot = "$startTime-$endTime";
                            $availableTimeSlots[$timeSlot] = true;
                            $existingOrders[$timeSlot] = [];
                        }
                    }

                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            if ($row['order_count'] >= 4) {
                                $availableTimeSlots[$row['delivery_time']] = false;
                            }
                            if ($row['addresses']) {
                                $existingOrders[$row['delivery_time']] = explode('|||', $row['addresses']);
                            }
                        }
                    }

                    $mysqli->close();
                @endphp
                
                @foreach (range(18, 22) as $hour)
                    @foreach ([0, 30] as $minute)
                        @php
                            // Calculate start time
                            $startTime = sprintf("%02d:%02d", $hour, $minute);

                            // Calculate end time
                            $endHour = $hour;
                            $endMinute = $minute + 30;
                            if ($endMinute >= 60) {
                                $endHour += 1; // Roll over to the next hour
                                $endMinute = 0; // Reset minutes to 00
                            }
                            $endTime = sprintf("%02d:%02d", $endHour, $endMinute);

                            // Format the time slot
                            $timeSlot = "$startTime-$endTime";
                        @endphp
                        <input type="radio" class="btn-check" name="delivery_time" id="delivery_time_{{ $timeSlot }}" value="{{ $timeSlot }}" {{ old('delivery_time') == $timeSlot ? 'checked' : '' }} {{ !$availableTimeSlots[$timeSlot] ? 'disabled' : '' }} required>
                        <label class="btn btn-outline-primary time-slot-label" for="delivery_time_{{ $timeSlot }}">{{ $timeSlot }}{{ !$availableTimeSlots[$timeSlot] ? ' (Non disponibile)' : '' }}</label>
                    @endforeach
                @endforeach
            </div>
        </div>
    </div>

    <div class="section">
        <h4>👤 Informazioni Personali</h4>
        <!-- Nome del cliente -->
        <div class="mb-3">
            <label for="name" class="form-label">Nome e Cognome</label>
            <input type="text" class="form-control" id="name" name="name" placeholder="Mario Rossi" value="{{ old('name', $userData['name'] ?? '') }}" required>
        </div>

        <!-- Numero di telefono -->
        <div class="mb-3 position-relative">
            <label for="phone" class="form-label">📞 Telefono</label>
            <div class="input-group">
                <input type="tel" class="form-control" id="phone" name="phone" pattern="\+39\s\d{2,4}\s\d{6,10}" placeholder="+39 345 6789012" value="{{ old('phone', $userData['phone'] ?? '') }}" required>
                <button class="btn btn-outline-secondary edit-field" type="button" data-field="phone">
                    <i class="fas fa-edit"></i> Modifica
                </button>
            </div>
            <div id="phone-error" class="error-message position-absolute top-100 start-0 translate-middle-x mt-2 p-2 bg-danger text-white rounded" style="display: none;">
                <i class="fas fa-exclamation-circle error-icon"></i> Formato del numero non corretto
            </div>
        </div>

        <!-- Email del cliente -->
        <div class="mb-3 position-relative">
            <label for="email" class="form-label">📧 Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="email@example.com" value="{{ old('email', $userData['email'] ?? '') }}" required>
            <div id="email-error" class="error-message position-absolute top-100 start-0 translate-middle-x mt-2 p-2 bg-danger text-white rounded" style="display: none;">
                <i class="fas fa-exclamation-circle error-icon"></i> Formato dell'email non corretto
            </div>
        </div>

        <!-- Indirizzo di consegna -->
        <div class="mb-3">
            <label for="delivery_address" class="form-label">📍 Indirizzo di Consegna</label>
            <div class="input-group">
                <input type="text" class="form-control" id="delivery_address" name="delivery_address" placeholder="Via Roma, 10, Napoli" value="{{ old('delivery_address', $userData['delivery_address'] ?? '') }}" required>
                <button class="btn btn-outline-secondary edit-field" type="button" data-field="delivery_address">
                    <i class="fas fa-edit"></i> Modifica
                </button>
            </div>
            <div class="invalid-feedback">Inserisci un indirizzo di consegna valido</div>
            <div id="address-error" class="error-message"><i class="fas fa-exclamation-circle error-icon"></i>Indirizzo fuori dall'area di consegna</div>
        </div>
    </div>

    <div class="section">
        <h4>💳 Metodo di Pagamento:</h4>
        <div class="mb-3">
            <label for="payment_method" class="form-label">Metodo di pagamento</label>
            <select class="form-control" id="payment_method" name="payment_method" required>
                <option value="contanti" {{ old('payment_method') == 'contanti' ? 'selected' : '' }}>💵 Contanti</option>
                <option value="pos" {{ old('payment_method') == 'pos' ? 'selected' : '' }}>💳 POS (Carta/Bancomat)</option>
            </select>
        </div>

        <!-- Bottone di conferma -->
        <button type="submit" class="btn btn-success btn-lg">Conferma Ordine</button>
    </div>
</form>

</div>
@include('/header_footer/footer')

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&libraries=places"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gestione della modifica inline dei campi
    const editButtons = document.querySelectorAll('.edit-field');
    
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const field = this.dataset.field;
            const input = document.getElementById(field);
            const originalValue = input.value;
            
            // Abilita l'input per la modifica
            input.removeAttribute('readonly');
            input.focus();
            
            // Cambia il testo del pulsante
            this.innerHTML = '<i class="fas fa-save"></i> Salva';
            
            // Cambia l'handler del click per salvare
            this.onclick = function() {
                saveField(field, input.value, originalValue, this);
            };
        });
    });
    
    function saveField(field, value, originalValue, button) {
        // Mostra un indicatore di caricamento
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        button.disabled = true;
        
        fetch('{{ route('checkout.updateUserInfo') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                field: field,
                value: value
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Aggiorna l'UI per mostrare il successo
                button.innerHTML = '<i class="fas fa-check"></i> Salvato';
                setTimeout(() => {
                    button.innerHTML = '<i class="fas fa-edit"></i> Modifica';
                }, 2000);
                
                // Rendi l'input di nuovo readonly
                document.getElementById(field).setAttribute('readonly', 'readonly');
            } else {
                // Gestisci l'errore
                alert('Errore durante il salvataggio: ' + data.error);
                document.getElementById(field).value = originalValue;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Errore durante il salvataggio');
            document.getElementById(field).value = originalValue;
        })
        .finally(() => {
            button.disabled = false;
        });
    }
});
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const timeSlotLabels = document.querySelectorAll('.time-slot-label');
        const timeSlotContainer = document.getElementById('time-slot-container');

        timeSlotLabels.forEach(label => {
            label.addEventListener('click', function () {
                // Hide all labels except the selected one
                timeSlotLabels.forEach(otherLabel => {
                    if (otherLabel !== label) {
                        otherLabel.style.display = 'none';
                    }
                });

                // Optional: Add a "Change" button to reset the selection
                if (!document.getElementById('change-time-button')) {
                    const changeButton = document.createElement('button');
                    changeButton.id = 'change-time-button';
                    changeButton.className = 'btn btn-secondary mt-2';
                    changeButton.textContent = 'Cambia orario';
                    changeButton.addEventListener('click', function () {
                        // Show all labels again
                        timeSlotLabels.forEach(otherLabel => {
                            otherLabel.style.display = 'inline-block';
                        });
                        // Remove the "Change" button
                        changeButton.remove();
                        // Uncheck the selected radio button
                        document.querySelector('input[name="delivery_time"]:checked').checked = false;
                    });
                    timeSlotContainer.appendChild(changeButton);
                }
            });
        });
    });
</script>
<script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&libraries=places"></script><script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&libraries=places"></script><script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&libraries=places"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const addressInput = document.getElementById('delivery_address');
    if (!addressInput) return;

    // Inizializza l'autocomplete di Google Places
    const autocomplete = new google.maps.places.Autocomplete(addressInput, {
        componentRestrictions: { country: 'IT' },
        fields: ['address_components', 'formatted_address'],
        types: ['address'],
        // Force the format we want
        formatAddressComponents: [
            { type: 'route', format: 'long_name' },
            { type: 'street_number' },
            { type: 'postal_code' },
            { type: 'locality' },
            { type: 'administrative_area_level_2' },
            { type: 'country' }
        ]
    });
    
    autocomplete.addListener('place_changed', function() {
        const place = autocomplete.getPlace();
        if (place.formatted_address) {
            addressInput.value = place.formatted_address;
        }
    });
    
    // Previeni l'invio del form durante la selezione
    addressInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && document.querySelector('.pac-container:visible')) {
            e.preventDefault();
        }
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const allowedPostalCodes = ['44042', '40066', '40050'];
    const form = document.getElementById('checkout-form');
    const addressInput = document.getElementById('delivery_address');
    const addressError = document.getElementById('address-error');
    const phoneInput = document.getElementById('phone');
    const phoneError = document.getElementById('phone-error');

    form.addEventListener('submit', function(event) {
        event.preventDefault(); // Always prevent default first
        const address = addressInput.value;
        
        // Updated regex patterns for Italian addresses
        const streetNumberPattern = /(?:,\s*|\s+)(\d+(?:\/?\d*)?(?:[A-Za-z])?)\s*(?:,|$)/;
        const postalCode = address.match(/\b\d{5}\b/);
        const houseNumber = address.match(streetNumberPattern);

        console.log("Address:", address);
        console.log("Nr civico:", houseNumber ? houseNumber[1] : "non trovato");
        console.log("CAP:", postalCode ? postalCode[0] : "non trovato");

        // Check postal code first
        if (!postalCode || !allowedPostalCodes.includes(postalCode[0])) {
            addressError.innerHTML = '<i class="fas fa-exclamation-circle error-icon"></i>Indirizzo fuori dall\'area di consegna';
            addressError.style.display = 'block';
            return;
        }

        // Check house number
        if (!houseNumber || !houseNumber[1]) {
            addressError.innerHTML = '<i class="fas fa-exclamation-circle error-icon"></i>Numero civico mancante nell\'indirizzo di consegna';
            addressError.style.display = 'block';
            return;
        }

        // Check if the house number appears before the postal code (invalid format)
        const addressParts = address.split(',');
        const houseNumberIndex = addressParts.findIndex(part => part.trim().match(/^\d+/));
        const postalCodeIndex = addressParts.findIndex(part => part.trim().match(/^\d{5}/));
        
        if (houseNumberIndex === -1 || postalCodeIndex === -1 || houseNumberIndex > postalCodeIndex) {
            addressError.innerHTML = '<i class="fas fa-exclamation-circle error-icon"></i>Formato indirizzo non valido. Inserire: Via/Piazza, Numero civico, CAP, Città';
            addressError.style.display = 'block';
            return;
        }

        // Check phone number format
        const phonePattern = /^\+39\s\d{2,4}\s\d{6,10}$/;
        if (!phonePattern.test(phoneInput.value)) {
            phoneError.style.display = 'block';
            return;
        } else {
            phoneError.style.display = 'none';
        }

        // If all validations pass
        addressError.style.display = 'none';
        form.submit();
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const addressInput = document.getElementById('delivery_address');
    const timeSlotLabels = document.querySelectorAll('.time-slot-label');
    const existingOrders = @json($existingOrders);
    
    function calculateDistance(origin, destination) {
        return new Promise((resolve, reject) => {
            const service = new google.maps.DistanceMatrixService();
            service.getDistanceMatrix({
                origins: [origin],
                destinations: [destination],
                travelMode: google.maps.TravelMode.DRIVING,
                unitSystem: google.maps.UnitSystem.METRIC
            }, (response, status) => {
                if (status === 'OK' && response.rows[0].elements[0].status === 'OK') {
                    resolve(response.rows[0].elements[0].distance.value);
                } else {
                    reject(status);
                }
            });
        });
    }

    async function suggestTimeSlots(address) {
        console.log('Checking address:', address);
        
        for (const [timeSlot, addresses] of Object.entries(existingOrders)) {
            if (addresses.length > 0) {
                for (const existingAddress of addresses) {
                    try {
                        console.log(`Calculating distance between ${address} and ${existingAddress}`);
                        const distance = await calculateDistance(address, existingAddress);
                        console.log(`Distance: ${distance} meters`);
                        // If within 2km (2000 meters)
                        if (distance <= 2000) {
                            const label = document.querySelector(`label[for="delivery_time_${timeSlot}"]`);
                            if (label) {
                                label.classList.add('suggested-slot');
                            }
                            break;
                        }
                    } catch (error) {
                        console.error('Error calculating distance:', error);
                    }
                }
            }
        }
    }

    // Initialize Google Places Autocomplete
    const autocomplete = new google.maps.places.Autocomplete(addressInput, {
        componentRestrictions: { country: 'IT' },
        fields: ['formatted_address'],
        types: ['address']
    });

    // Add event listener for address changes
    autocomplete.addListener('place_changed', function() {
        const place = autocomplete.getPlace();
        if (place.formatted_address) {
            // Reset all suggestions first
            timeSlotLabels.forEach(label => {
                label.classList.remove('suggested-slot');
            });
            
            // Update address input and trigger suggestions
            addressInput.value = place.formatted_address;
            suggestTimeSlots(place.formatted_address);
        }
    });

    // Add event listener for manual address input
    addressInput.addEventListener('input', function() {
        const address = this.value;
        if (address.length > 10) { // Only calculate if address is long enough
            // Reset all suggestions first
            timeSlotLabels.forEach(label => {
                label.classList.remove('suggested-slot');
            });
            
            suggestTimeSlots(address);
        }
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('checkout-form');
    const phoneInput = document.getElementById('phone');
    const phoneError = document.getElementById('phone-error');
    const emailInput = document.getElementById('email');
    const emailError = document.getElementById('email-error');

    form.addEventListener('submit', function(event) {
        const phonePattern = /^\+39\s\d{2,4}\s\d{6,10}$/;
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        let valid = true;

        if (!phonePattern.test(phoneInput.value)) {
            phoneError.style.display = 'block';
            valid = false;
        } else {
            phoneError.style.display = 'none';
        }

        if (!emailPattern.test(emailInput.value)) {
            emailError.style.display = 'block';
            valid = false;
        } else {
            emailError.style.display = 'none';
        }

        if (!valid) {
            event.preventDefault();
        }
    });

    phoneInput.addEventListener('input', function() {
        phoneError.style.display = 'none';
    });

    emailInput.addEventListener('input', function() {
        emailError.style.display = 'none';
    });
});
</script>

</body>
</html>
