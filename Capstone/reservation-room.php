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
                    <option value="Room" selected>Room</option>
                    <option value="Resort">Resort</option>
                    <option value="Event Package">Events Place</option>
                </select>
            </div>

                <!-- Customer details (common for all types) -->
            <div id="customer-details" class="hidden-fields">
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" name="full_name" id="full_name" placeholder="Enter your full name" >
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" placeholder="Enter your email address" >
                </div>

            <div class="form-group">
                    <label for="phone">Mobile Number</label>
                    <input type="number"  id="phone" name="phone" placeholder="09XXXXXXXXX" maxlength="11"  />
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
                    <input type="date" name="checkin" id="checkin" >
                </div>

                <div class="form-group">
                    <label for="check_in_time">Preferred duration of stay</label>
                    <select id="check_in_time" name="check_in_time" >
                    <option value="" disabled selected>Select duration of stay</option>
                    <option value="12:00">12 Hours</option>
                    <option value="22:00">22 Hours</option>
                </select>
                </div>

                <div class="form-group">
                    <label for="time">Check-in Time</label>
                    <input type="time" name="time" id="time" >
                </div>

                <div class="form-group">
                    <label for="guests">Number of Guests</label>
                    <input type="number" name="guests" id="guests" min="1" placeholder="Enter the number of guests" >
                    <div id="guest-error-msg" class="error-message" style="display: none;">Maximum 24 guests is allowed </div>
                </div>

                
                <div class="form-group room-below-guests" id="room-checkbox-group">
                <label class="room-number-label">Room Number</label>
                <div id="room-specific-fields" class="hidden-fields">
                <div class="custom-dropdown">
                <button type="button" id="select-room-btn" onclick="toggleDropdown()">Select Rooms</button>
                    <div id="dropdown-content" class="dropdown-content">
                    <label><input type="checkbox" class="room-checkbox" name="room_number[]" value="101"> Room 101</label><br>
                    <label><input type="checkbox" class="room-checkbox" name="room_number[]" value="102"> Room 102</label><br>
                    <label><input type="checkbox" class="room-checkbox" name="room_number[]" value="103"> Room 103</label><br>
                    <label><input type="checkbox" class="room-checkbox" name="room_number[]" value="104"> Room 104</label>
                    </div>
                <div id="room--msg" class="error-message" style="display: none;"></div>
                <div id="checkbox-limit-msg" class="error-message" style="display: none;">Number of rooms must match number of guests (maximum of 6 guests per room).</div>
                </div>
            </div>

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
            reservationSelect.value = 'Room';
            reservationSelect.dispatchEvent(new Event('change'));
        });

    document.addEventListener('DOMContentLoaded', function () {
        const reservationSelect = document.getElementById('reservation_type');

    reservationSelect.addEventListener('change', function () {
      const value = this.value;

      if (value === 'Resort') {
                window.location.href = 'reservation-resort.php';
            } else if (value === 'Event Package') {
                window.location.href = 'reservation-events.php';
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
        document.querySelectorAll(".type-room").forEach(el => {
            el.style.display = "none";
        });

        // Show only selected type
        if (selectedType === "room") {
            document.querySelectorAll(".type-room").forEach(el => el.style.display = "block");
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
            const customerDetails = document.getElementById('customer-details');
            const finalSubmissionFields = document.getElementById('final-submission-fields');

            // Hide all dynamic sections first
            commonFields.style.display = 'none';
            roomSpecificFields.style.display = 'none';
            customerDetails.style.display = 'none';
            finalSubmissionFields.style.display = 'none'; // Hide by default

            // Show sections based on reservation type
            if (reservationType === 'Room') {
                commonFields.style.display = 'grid';
                roomSpecificFields.style.display = 'grid';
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


    document.getElementById('guests').addEventListener('input', function () {
        const error = document.getElementById('guest-error-msg');
        let value = parseInt(this.value, 10);

        if (value > 24) {
            error.textContent = "Maximum 24 guests is allowed";
            error.style.display = 'inline';
            this.value = ''; 

            setTimeout(() => {
                error.style.display = 'none';
            }, 1500);
        } else {
            error.style.display = 'none';
        }
    });




    function toggleDropdown() {
        const dropdown = document.getElementById('dropdown-content');
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    }


        // Close dropdown if clicking outside
        document.addEventListener("click", function(event) {
        const dropdown = document.getElementById("dropdown-content");
        const button = event.target.closest(".custom-dropdown button");
        if (!button && !event.target.closest("#dropdown-content")) {
            dropdown.style.display = "none";
        }
        });


    document.addEventListener('DOMContentLoaded', function () {
    const guestsInput = document.getElementById('guests');
    const roomCheckboxes = document.querySelectorAll('.room-checkbox');
    const selectRoomBtn = document.getElementById('select-room-btn');
    const checkboxLimitMsg = document.getElementById('checkbox-limit-msg');
    const roomRequiredMsg = document.getElementById('room--msg');
    const form = document.querySelector('.reservation-form');

    let Rooms = 0;

    // Disable selection at first
    setRoomSelectionEnabled(false);

    // When guests input changes
    guestsInput.addEventListener('input', function () {
        const guests = parseInt(this.value, 10) || 0;

        if (guests <= 0 || guests > 24) {
            Rooms = 0;
            uncheckAllRooms();
            setRoomSelectionEnabled(false);
            return;
        }

        setRoomSelectionEnabled(true);

        // Determine  rooms
        Rooms = Math.ceil(guests / 6);

        // Clear messages
        checkboxLimitMsg.style.display = 'none';
        roomRequiredMsg.style.display = 'none';

        enforceRoomRequirement();
    });

    // Check on every room selection
    roomCheckboxes.forEach(checkbox => {
    checkbox.addEventListener('change', (e) => enforceRoomRequirement(e));
    });

    function enforceRoomRequirement(e) {
    const selectedCount = document.querySelectorAll('.room-checkbox:checked').length;

    if (selectedCount > Rooms) {
        checkboxLimitMsg.textContent =
        `You can only select ${Rooms} room${Rooms > 1 ? 's' : ''} for ${guestsInput.value} guests.`;
        checkboxLimitMsg.style.display = 'block';

        // Retract the last selection (the checkbox just clicked)
        if (e && e.target && e.target.classList.contains('room-checkbox')) {
        e.target.checked = false;
        } else {
        uncheckAllRooms();
        }

            setTimeout(() => {
        checkboxLimitMsg.style.display = 'none';
        }, 900);

        // Briefly hide the dropdown content (only if it's currently open)
        const dropdown = document.getElementById('dropdown-content');
        if (dropdown) {
        const wasOpen = getComputedStyle(dropdown).display !== 'none';
        if (wasOpen) {
            dropdown.style.display = 'none';
            setTimeout(() => {
            // Restore only if it was open before
            dropdown.style.display = 'block';
            }, 900); // hide for 500ms
        }
        }
    } else {
        checkboxLimitMsg.style.display = 'none';
    }
    }
        function setRoomSelectionEnabled(enabled) {
            selectRoomBtn.disabled = !enabled;
            roomCheckboxes.forEach(cb => cb.disabled = !enabled);
        }

        function uncheckAllRooms() {
            roomCheckboxes.forEach(cb => cb.checked = false);
        }
    });


    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector('.reservation-form'); // adjust selector to your form
        const roomCheckboxes = document.querySelectorAll('.room-checkbox');
        const roomRequiredMsg = document.getElementById('room--msg');

        form.addEventListener('submit', function (e) {
            const checkedCount = document.querySelectorAll('.room-checkbox:checked').length;

            if (checkedCount === 0) {
                e.preventDefault();
                roomRequiredMsg.textContent = "Please select a room.";
                roomRequiredMsg.style.display = 'block';

                document.getElementById('dropdown-content').scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }
        });

        // Hide message if user selects at least one room
        roomCheckboxes.forEach(cb => {
            cb.addEventListener('change', function () {
                if (document.querySelectorAll('.room-checkbox:checked').length > 0) {
                    roomRequiredMsg.style.display = 'none';
                }
            });
        });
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

    // Extra check: Mobile number must be exactly 11 digits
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