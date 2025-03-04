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
                    // Connect to the database
                    $mysqli = new mysqli("localhost", "riccardo", "", "zero81");

                    // Check connection
                    if ($mysqli->connect_error) {
                        die("Connection failed: " . $mysqli->connect_error);
                    }

                    // Get the available time slots
                    $sql = "SELECT delivery_time, COUNT(*) as order_count
                            FROM orders
                            WHERE DATE(created_at) = CURDATE()
                            GROUP BY delivery_time";

                    $result = $mysqli->query($sql);

                    // Initialize all time slots as available
                    foreach (range(18, 22) as $hour) {
                        foreach ([0, 30] as $minute) {
                            $startTime = sprintf("%02d:%02d", $hour, $minute);
                            $endHour = $hour;
                            $endMinute = $minute + 30;
                            if ($endMinute >= 60) {
                                $endHour += 1; // Roll over to the next hour
                                $endMinute = 0; // Reset minutes to 00
                            }
                            $endTime = sprintf("%02d:%02d", $endHour, $endMinute);
                            $timeSlot = "$startTime-$endTime";
                            $availableTimeSlots[$timeSlot] = true;
                        }
                    }

                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            if ($row['order_count'] >= 4) {
                                $availableTimeSlots[$row['delivery_time']] = false;
                            }
                        }
                    }

                    // Close the connection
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
        <div class="mb-3">
            <label for="phone" class="form-label">📞 Telefono</label>
            <div class="input-group">
                <input type="tel" class="form-control" id="phone" name="phone" pattern="[0-9]{10,15}" placeholder="3456789012" value="{{ old('phone', $userData['phone'] ?? '') }}" required>
                <button class="btn btn-outline-secondary edit-field" type="button" data-field="phone">
                    <i class="fas fa-edit"></i> Modifica
                </button>
            </div>
            <div class="invalid-feedback">Inserisci un numero di telefono valido</div>
        </div>

        <!-- Email del cliente -->
        <div class="mb-3">
            <label for="email" class="form-label">📧 Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="email@example.com" value="{{ old('email', $userData['email'] ?? '') }}" required>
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
        types: ['address']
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

    form.addEventListener('submit', function(event) {
        const address = addressInput.value;
        const postalCode = address.match(/\b\d{5}\b/);
        const houseNumber = address.match(/\b\d+\b/);

        if (!postalCode || !allowedPostalCodes.includes(postalCode[0])) {
            event.preventDefault();
            addressError.innerHTML = '<i class="fas fa-exclamation-circle error-icon"></i>Indirizzo fuori dall\'area di consegna';
            addressError.style.display = 'block';
        } else if (!houseNumber) {
            event.preventDefault();
            addressError.innerHTML = '<i class="fas fa-exclamation-circle error-icon"></i>Numero civico mancante nell\'indirizzo di consegna';
            addressError.style.display = 'block';
        } else {
            addressError.style.display = 'none';
        }
    });
});
</script>

</body>
</html>
