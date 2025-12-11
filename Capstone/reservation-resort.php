<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Renato's - Reservation</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <!-- Custom Styles -->
  <link rel="stylesheet" href="Css/navbar.css">
  <link rel="stylesheet" href="Css/homeStyle.css">
  <link rel="stylesheet" href="Css/modern-form.css">
  
</head>

<body>
  <?php include 'navbar.php'; ?>

  <!-- main -->
  <main>
    <section class="reservation-section">
      <div class="reservation-form-container">
        <h2>Make a Reservation</h2>
        <form action="submit_reservation.php" method="POST" class="reservation-form">

            <div class="form-group full-width">
            <label  class="help-note"> For us to further accommodate you with your queries and concerns, kindly fill-out the following information below.</label>
                <br>
                <label for="reservation_type">Reservation Type</label>
                <select name="reservation_type" id="reservation_type">
                    <option value="" disabled selected>Select a reservation type</option>
                    <option value="Room">Room</option>
                    <option value="Resort">Resort</option>
                    <option value="Event Package">Events Place</option>
                </select>
            </div>

                <!-- Customer details (common for all types) -->
            <div id="customer-details" class="hidden-fields">
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" name="full_name" id="full_name" placeholder="Enter your full name">
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" placeholder="Enter your email address">
                </div>

            <div class="form-group">
                    <label for="phone">Mobile Number</label>
                    <input type="number"  id="phone" name="phone" placeholder="09XXXXXXXXX" maxlength="11"/>
                    <span class="error-message" id="phone-error"></span>
                </div>

            <div class="form-group">
                    <label for="full_address">Full Address</label>
                    <input type="text" name="full_address" id="full_address" placeholder="Enter your full address" >
                </div>


            <!-- Common fields for Room, Resort, and Event Package -->
            <div id="common-date-time-guests" class="hidden-fields">
                <div class="form-group">
                    <label for="checkin">Check-In Date</label>
                    <input type="date" name="checkin" id="checkin">
                </div>

            <div class="form-group">
                    <label for="resort_package_selection">Resort Pacakge (Optional)</label>
                    <select name="resort_package_selection" id="resort_package_selection_pacakage">
                        <option value="" disabled selected>Select a package</option>
                        <option value="none">None</option>
                        <option value="package1">66k Resort Package</option>
                    </select>
                </div>


                <div class="form-group">
                    <label for="duration">Duration of Stay</label>
                    <select id="duration" name="duration" >
                    <option value="" disabled selected>Select stay duration</option>
                    <option value="daytime_8H">Daytime - 8 Hours (9:00am - 5:00pm)</option>
                    <option value="overnight_12H">Overnight - 12 Hours (7:00pm - 7:00am)</option>
                    <option value="staycation_22H">Staycation - 22 Hours (9:00am - 7:00am)</option>
                    <option value="staycation_12H1">Staycation - 22 Hours (7:00pm - 5:00pm)</option>
                </select>
                </div>

                <div class="form-group">
                    <label for="guests">Number of Guests</label>
                    <input type="number" name="guests" id="guests" min="1" max="50"placeholder="Enter the number of guests">
                    <span id="guests-warning" style="color: black; font-size: 13px; display: none;">
                         Note: Additional Php. 150.00 per head in excess of 25 persons and above.
                    </span>
                    <span id="guests-max" style="color: red; font-size: 13px; display: none;">
                        Maximum of 50 persons only.
                    </span>
                </div>


                            <!-- Resort specific fields -->
                <div class="form-group">
                    <label for="affiliate_selection">Affiliate Caterers Selection (Optional)</label>
                    <select name="affiliate_selection" id="affiliate_selection">
                        <option value="" disabled selected>Select an affiliate</option>
                        <option value="renato-catering">Renato's Catering Services (up to 60 People)</option>
                        <option value="sacB-catering">Sac B. Catering Services</option>
                        <option value="densol-catering">Densol's Catering Services</option>
                        <option value="abraham-catering">Abraham's Event Catering Services</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="resort_package_selection">Room (Optional)</label>
                    <select name="resort_package_selection" id="resort_package_selection_room">
                        <option value="" disabled selected>Select a room</option>
                        <option value="none">None</option>
                        <option value="room1">room 101</option>
                        <option value="room2">room 102</option>
                        <option value="room3">room 103</option>
                        <option value="room4">room 104</option>
                    </select>
                </div>

            </div>
            
            
            
            <div id="final-submission-fields" class="hidden-fields">
                <div class="form-group full-width">
                    <label for="message">Special Requests</label>
                    <textarea name="message" id="message" rows="4" placeholder="Any special requests or notes..."></textarea>
                <br>
                <label>Rest assured that those will be attended to on the following day.</label>
                <label>Thank you & God Bless!</label>
                </div>
                

                <div class="form-group full-width">
                    <button type="submit">Submit Reservation</button>
                </div>
            </div>
        </form>
      </div>

      <!-- Terms and Conditions Modal -->
        <div id="termsModal" class="modal-overlay">
        <div class="modal-content">
            <span class="close-btn" onclick="closeTermsModal()">&times;</span>
            <h3>Terms and Conditions for Private Resort Reservation</h3>
            <div class="terms-text">
            <p><strong>1. Reservation:</strong> Reservations can be made online through our website or by contacting our reservation team via phone or email. A confirmation email will be sent upon successful booking.</p>
            <p><strong>2. Payment:</strong> A deposit of 50% of the total booking cost must be made at the time of reservation. The remaining balance must be paid upon arrival at the resort or at the end of accommodation.</p>
            <p><strong>3. Cancellation/refund Policy:</strong> No Refund, and Cancellations made within 30 days prior to the check-in date will receive a re-schedule options. Cancellations made more than 30 days will result in forfeiture of the reservation.</p>
            <p><strong>4. Guest Responsibilities:</strong> Guests are expected to respect the property and other guests. Any damage to the property caused by the guest will be charged to the guest's account.</p>
            <p><strong>5. Liability:</strong> The resort is not responsible for any loss, damage, or injury sustained by guests during their stay.</p>
            <p><strong>6. Privacy Policy:</strong> We respect your privacy and will not share your personal information with third parties without your consent.</p>
            <p><strong>7. Changes of Terms and Conditions:</strong> We reserve the right to modify these terms and conditions at any time, any changes will be posted on our page.</p>
            <p>By making a reservation at Renato’s Place Private Resort and Events, you agree to abide by these terms and conditions.</p>
            </div>
            <label style="display: block; margin-top: 15px;">
            <input type="checkbox" id="agreeCheckbox"> I agree with the Terms and Conditions
            </label>
            <div class="modal-buttons">
            <button type="button" onclick="submitFinalForm()" id="confirmSubmitBtn" disabled>Agree and Submit</button>
            <button type="button" onclick="closeTermsModal()">Cancel</button>
            </div>
        </div>
        </div>
    </section>
  </main>
  <!-- end main -->


    <script>
        document.addEventListener('DOMContentLoaded', function () {
        const reservationSelect = document.getElementById('reservation_type');
            reservationSelect.value = 'Resort';
            reservationSelect.dispatchEvent(new Event('change'));
        });

    document.addEventListener('DOMContentLoaded', function () {
        const reservationSelect = document.getElementById('reservation_type');

    reservationSelect.addEventListener('change', function () {
      const value = this.value;

      if (value === 'Room') {
                window.location.href = 'reservation-room.php';
            } else if (value === 'Event Package') {
                window.location.href = 'reservation-events.php';
            } 
            });
        });

        

    


const guestsInput = document.getElementById('guests');
const guestsWarning = document.getElementById('guests-warning');
let warningTimeout;

guestsInput.addEventListener('input', function () {
    const numGuests = parseInt(this.value, 10);

    // Clear any existing timer so it resets if they type again
    clearTimeout(warningTimeout);

    if (!isNaN(numGuests) && numGuests >= 25) {
        guestsWarning.style.display = 'block';

        warningTimeout = setTimeout(() => {
            guestsWarning.style.display = 'none';
        }, 5000);
    } else {
        guestsWarning.style.display = 'none';
    }
});

const guestsInput1 = document.getElementById('guests');
const guestsmax = document.getElementById('guests-max');
let maxTimeout;

guestsInput1.addEventListener('input', function () {
    let numGuests = parseInt(this.value, 10);

    clearTimeout(maxTimeout);

    if (!isNaN(numGuests) && numGuests >= 51) {
        // Show error message first
        guestsmax.style.display = 'block';
        guestsWarning.style.display = 'block';


        // Hide after 5 seconds
        maxTimeout = setTimeout(() => {
            guestsmax.style.display = 'none';
        }, 1000);
                

        // Clamp the value after a short delay (so message shows first)
        setTimeout(() => {
            this.value = 50;
        }, 500); // 300ms feels instant but still lets message flash first
    } else {
        guestsmax.style.display = 'none';
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const packageSelect = document.getElementById('resort_package_selection_room'); // ✅ matches HTML
    const durationSelect = document.getElementById('duration');

    if (packageSelect && durationSelect) {
        const daytimeOption = durationSelect.querySelector('option[value="daytime_8H"]');
        const overnightOption = durationSelect.querySelector('option[value="overnight_12H"]');

        packageSelect.addEventListener('change', function () {
            if (this.value === 'package1') { // 66k Resort Package
                daytimeOption.disabled = true;
                overnightOption.disabled = true;

                // Reset selection if disabled option is chosen
                if (durationSelect.value === 'daytime_8H' || durationSelect.value === 'overnight_12H') {
                    durationSelect.value = '';
                }
            } else {
                daytimeOption.disabled = false;
                overnightOption.disabled = false;
            }
        });
    }
});


        document.addEventListener("DOMContentLoaded", function () {
        const packageSelect = document.getElementById("resort_package_selection_pacakage");
        const durationSelect = document.getElementById("duration");

        packageSelect.addEventListener("change", function () {
            const selectedPackage = this.value;

            // Reset all options to enabled first
            Array.from(durationSelect.options).forEach(option => {
            option.disabled = false;
            });

            if (selectedPackage === "package1") {
            // Disable Daytime (8H) and Overnight (12H)
            durationSelect.querySelector('option[value="daytime_8H"]').disabled = true;
            durationSelect.querySelector('option[value="overnight_12H"]').disabled = true;

            // If user had one of the disabled options selected, reset to default
            if (durationSelect.value === "daytime_8H" || durationSelect.value === "overnight_12H") {
                durationSelect.value = "";
            }
            }
        });
        });


        document.getElementById("reservation_type").addEventListener("change", function () {
        const selectedType = this.value;

        // Clear all input, select, and textarea fields EXCEPT the reservation type
        document.querySelectorAll("input, select, textarea").forEach(el => {
            if (el.id !== "reservation_type") {
            if (el.type === "checkbox" || el.type === "radio") {
                el.checked = false;
            } else if (el.tagName.toLowerCase() === "select") {
                el.selectedIndex = 0;
            } else {
                el.value = "";
            }
            }
        });

        // Hide all conditional sections
        document.querySelectorAll(".type-room, .type-resort, .type-events").forEach(el => {
            el.style.display = "none";
        });

        // Show only selected type
        if (selectedType === "room") {
            document.querySelectorAll(".type-room").forEach(el => el.style.display = "block");
        } else if (selectedType === "resort") {
            document.querySelectorAll(".type-resort").forEach(el => el.style.display = "block");
        } else if (selectedType === "events") {
            document.querySelectorAll(".type-events").forEach(el => el.style.display = "block");
        }
        });


        // Set minimum dates to today
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('checkin').setAttribute('min', today);
        
        // Optional: Automatically set checkout to match or follow checkin
         document.getElementById('checkin').addEventListener('change', function() {
          const checkinDate = this.value;
        });

        // Show/hide fields based on reservation type
        document.getElementById('reservation_type').addEventListener('change', function() {
            const reservationType = this.value;
            const commonFields = document.getElementById('common-date-time-guests');
            const roomSpecificFields = document.getElementById('room-specific-fields');
            const resortSpecificFields = document.getElementById('resort-specific-fields');
            const eventPackageFields = document.getElementById('event-package-fields');
            const customerDetails = document.getElementById('customer-details');
            const finalSubmissionFields = document.getElementById('final-submission-fields');

            // Hide all dynamic sections first
            commonFields.style.display = 'none';
            customerDetails.style.display = 'none';
            finalSubmissionFields.style.display = 'none'; // Hide by default

            // Show sections based on reservation type
            if (reservationType === 'Room') {
                commonFields.style.display = 'grid';
                roomSpecificFields.style.display = 'grid';
                customerDetails.style.display = 'grid';
                finalSubmissionFields.style.display = 'grid'; // Show after selection
            } else if (reservationType === 'Resort') {
                commonFields.style.display = 'grid';
                customerDetails.style.display = 'grid';
                finalSubmissionFields.style.display = 'grid'; // Show after selection
            } else if (reservationType === 'Event Package') {
                commonFields.style.display = 'grid';
                eventPackageFields.style.display = 'grid';
                customerDetails.style.display = 'grid';
                finalSubmissionFields.style.display = 'grid'; // Show after selection
            }
        });

document.addEventListener('DOMContentLoaded', function () {
    const phoneInput = document.getElementById('phone');
    const phoneError = document.getElementById('phone-error');

    // Always start with "09" when empty
    phoneInput.addEventListener('focus', () => {
        if (phoneInput.value === '') {
            phoneInput.value = '09';
        }
    });

    // Allow normal backspace but stop if user tries to delete past "09"
    phoneInput.addEventListener('keydown', (e) => {
        if (e.key === 'Backspace') {
            // If only "09" is left, block deletion
            if (phoneInput.value === '09') {
                e.preventDefault();
            }
        }
    });

    // Input validation
    phoneInput.addEventListener('input', () => {
        // Remove non-digits
        phoneInput.value = phoneInput.value.replace(/\D/g, '');

        // Ensure prefix stays
        if (!phoneInput.value.startsWith('09')) {
            phoneInput.value = '09' + phoneInput.value.replace(/^0+/, '');
        }

        // Limit to 11 digits
        if (phoneInput.value.length > 11) {
            phoneInput.value = phoneInput.value.slice(0, 11);
        }

        // Show error if not 11 digits
        if (phoneInput.value.length !== 11) {
            phoneError.textContent = 'Mobile number must be exactly 11 digits.';
            phoneError.style.display = 'inline';
            phoneInput.style.borderColor = 'red';
        } else {
            phoneError.textContent = '';
            phoneError.style.display = 'none';
            phoneInput.style.borderColor = '';
        }
    });
});



        // Initial state on page load
        document.getElementById('reservation_type').dispatchEvent(new Event('change'));

        function toggleDropdown() {
        const dropdown = document.getElementById("dropdown-content");
        dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
        }

        // Close dropdown if clicking outside
        document.addEventListener("click", function(event) {
        const dropdown = document.getElementById("dropdown-content");
        const button = event.target.closest(".custom-dropdown button");
        if (!button && !event.target.closest("#dropdown-content")) {
            dropdown.style.display = "none";
        }
        });

    
        


        
const form = document.querySelector('.reservation-form');

form.addEventListener('submit', function (e) {
    e.preventDefault(); // Stop submission for custom validation
    let isValid = true;

    // Reset previous error styles/messages
    document.querySelectorAll('.form-group input, .form-group select, .form-group textarea').forEach(field => {
        field.style.borderColor = '';
        const existingError = field.parentElement.querySelector('.field-error');
        if (existingError) existingError.remove();
    });

    // Validate visible required fields
    const visibleFields = document.querySelectorAll(
        '.reservation-form .form-group input:not([type="checkbox"]), .reservation-form .form-group select, .reservation-form .form-group textarea'
    );

    visibleFields.forEach(field => {
        const parent = field.closest('.form-group');
        const isHidden =
            window.getComputedStyle(parent).display === 'none' ||
            parent.offsetParent === null;

        // Skip optional package & room selects
        if (
            field.id === 'resort_package_selection_food' ||
            field.id === 'resort_package_selection_room' ||
            field.id === 'affiliate_selection' ||
            field.id === 'resort_package_selection_pacakage'
        ) {
            return;
        }

        if (!isHidden && field.id !== 'message' && field.value.trim() === '') {
            isValid = false;
            field.style.borderColor = 'red';

            const errorMsg = document.createElement('div');
            errorMsg.classList.add('field-error');
            errorMsg.style.color = 'red';
            errorMsg.style.fontSize = '13px';
            errorMsg.textContent = 'This field is required.';
            field.parentElement.appendChild(errorMsg);
        }
    });

    // 📌 Extra check: Mobile number must be exactly 11 digits
    const phoneInput = document.getElementById('phone');
    const phoneValue = phoneInput.value.trim();
    if (!/^\d{11}$/.test(phoneValue)) {
        isValid = false;
        phoneInput.style.borderColor = 'red';

        const phoneErrorMsg = document.createElement('div');
        phoneErrorMsg.classList.add('field-error');
        phoneErrorMsg.style.color = 'red';
        phoneErrorMsg.style.fontSize = '13px';
        phoneErrorMsg.textContent = 'Mobile number must be exactly 11 digits.';
        phoneInput.parentElement.appendChild(phoneErrorMsg);
    }

    // If valid, show Terms modal, otherwise scroll to top
    if (isValid) {
        document.getElementById('termsModal').style.display = 'flex';
    } else {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
});




// Remove error styling on user focus
document.querySelectorAll('.reservation-form .form-group input, .reservation-form .form-group select, .reservation-form .form-group textarea').forEach(field => {
    field.addEventListener('focus', function () {
        this.style.borderColor = '';
        const errorMsg = this.parentElement.querySelector('.field-error');
        if (errorMsg) {
            errorMsg.remove();
        }
    });
});

function closeTermsModal() {
    document.getElementById('termsModal').style.display = 'none';
    document.getElementById('agreeCheckbox').checked = false;
    document.getElementById('confirmSubmitBtn').disabled = true;
}

function submitFinalForm() {
    form.submit(); // Actually submit the form now
}

// Enable/disable confirm button
document.getElementById('agreeCheckbox').addEventListener('change', function () {
    document.getElementById('confirmSubmitBtn').disabled = !this.checked;
});



    </script>

  <?php include 'footer.php'; ?>
</body>
</html>