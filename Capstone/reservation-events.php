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
                    <input type="text"  id="phone" name="phone" placeholder="09XXXXXXXXX" maxlength="11"/>
                    <span class="error-message" id="phone-error"></span>
                </div>

            <div class="form-group">
                    <label for="full_address">Full Address</label>
                    <input type="text" name="full_address" id="full_address" placeholder="Enter your full address" >
                </div>


            <!-- Common fields for Room, Resort, and Event Package -->

            <div id="common-date-time-guests" class="hidden-fields">

                        <div class="form-group">
                    <label for="events_package_selection">Event Pacakge (Optional)</label>
                    <select name="events_package_selection" id="events_package_selection_pacakage">
                        <option value="" disabled selected>Select a package</option>
                        <option value="none">None</option>
                        <option value="package1">Mini Function Hall (Exclusive 12K Package)</option>
                        <option value="package2">Mini Function Hall (Exclusive 25K Package)</option>
                        <option value="package3">Mini Function Hall (Exclusive 30K Package)</option>
                        <option value="package4">Renato's Hall (88K Intimate Package)</option>
                        <option value="package5">Renato's Hall  (Venue + Resort Package)</option>
                        <option value="package6">Renato's Hall  (Venue + Resort + All Rooms Package)</option>
                        <option value="package7">Renato's Pavilion  (Venue + Resort Package)</option>
                        <option value="package8">Renato's Pavilion   (Venue + Resort + All Rooms Package)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="events_venue_selection">Venue</label>
                    <select name="events_venue_selection" id="events_venue_selection">
                        <option value="" disabled selected>Select a Venue</option>
                        <option value="MiniHall">Mini Function Hall</option>
                        <option value="RenatoHall">Renato's Hall</option>
                        <option value="Pavilion">Renato's Pavilion</option>
                    </select>
                </div>
            </div>
                <div class="form-group">
                    <label for="checkin">Check-In Date</label>
                    <input type="date" name="checkin" id="checkin">
                </div>
                
            <div class="form-group">
            <label for="time">Check-in Time</label>
            <select id="time" name="time">
                <option value="" disabled selected>Select check-in time</option>
                <option value="00:00">12:00 AM</option>
                <option value="01:00">1:00 AM</option>
                <option value="02:00">2:00 AM</option>
                <option value="03:00">3:00 AM</option>
                <option value="04:00">4:00 AM</option>
                <option value="05:00">5:00 AM</option>
                <option value="06:00">6:00 AM</option>
                <option value="07:00">7:00 AM</option>
                <option value="08:00">8:00 AM</option>
                <option value="09:00">9:00 AM</option>
                <option value="10:00">10:00 AM</option>
                <option value="11:00">11:00 AM</option>
                <option value="12:00">12:00 PM</option>
                <option value="13:00">1:00 PM</option>
                <option value="14:00">2:00 PM</option>
                <option value="15:00">3:00 PM</option>
                <option value="16:00">4:00 PM</option>
                <option value="17:00">5:00 PM</option>
                <option value="18:00">6:00 PM</option>
                <option value="19:00">7:00 PM</option>
                <option value="20:00">8:00 PM</option>
                <option value="21:00">9:00 PM</option>
                <option value="22:00">10:00 PM</option>
                <option value="23:00">11:00 PM</option>
            </select>
            </div>
            

            <!-- Event Package specific fields -->
            <div id="event-package-fields" class="hidden-fields" style="display: none;">

                <div class="form-group">
                <label>Preferred Duration of Stay</label>
                <div style="display:flex; align-items:center; gap:6px;">
                    <input type="number" id="hours" name="hours" min="0" max="48" placeholder="00" style="width:100px;" oninput="validateStayDuration()">                    
                    <p style="font-size:15px; font-weight:200; line-height:1; margin:0 4px; align-self:center;">Hours</p>
                    <input type="number" id="minutes" name="minutes" min="0" max="59" value="00" placeholder="00" style="width:100px;" oninput="validateStayDuration()">
                    <p style="font-size:15px; font-weight:200; line-height:1; margin:0 4px; align-self:center;">Minutes</p>

                </div>
                  <div id="duration-error-msg" class="error-message" style="display:none;"> This field is required. </div>
                <div id="venue-warning-msg" class="warning-message" style="display:none; color:black; font-size:14px; margin-top:4px;"></div>
                </div>

                <div class="form-group">
                    <label for="guests">Number of Guests</label>
                    <input type="number" name="guests" id="guests" min="1" placeholder="Enter the number of guests">
                      <div id="guest-error-msg" class="error-message" style="display:none;"></div>
                </div>

                <div class="form-group">
                    <label for="event_package_selection">Room</label>
                    <select name="event_package_selection" id="event_package_selection_room">
                        <option value="" disabled selected>Select a room</option>
                        <option value="none">None</option>
                        <option value="room1">room 101</option>
                        <option value="room2">room 102</option>
                        <option value="room3">room 103</option>
                        <option value="room4">room 104</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="event_type">Event Type</label>
                    <input type="text" name="event_type" id="event_type" placeholder="e.g., Wedding, Birthday, Conference">
                </div>
                
                <div class="form-group">
                    <label for="affiliate_selection">Affiliate Caterers Selection (Optional)</label>
                    <select name="affiliate_selection" id="affiliate_selection">
                        <option value="" disabled selected>Select an affiliate</option>
                        <option value="none">None</option>
                        <option value="renato-catering">Renato's Catering Services (up to 60 People)</option>
                        <option value="sacB-catering">Sac B. Catering Services</option>
                        <option value="densol-catering">Densol's Catering Services</option>
                        <option value="abraham-catering">Abraham's Event Catering Services</option>
                    </select>
                </div>

                 <div class="form-group">
                    <label for="additional-fee">Additional Venue Fees (Optional)</label>
                    <select name="additional-fee" id="additional-fee">
                        <option value="" disabled selected>select Additional Venue Fees</option>
                        <option value="none">None</option>
                        <option value="early-ingress">Early Ingress Set-Up (₱ 3,000)</option>
                        <option value="sacB-catering">Use of Garden for Wedding Ceremony (₱ 5,000 for 2 Hours)</option>
                    </select>
                </div>
            </div>
            </div>

            
            <div id="final-submission-fields" class="hidden-fields">
                <div class="form-group full-width">
                    <label for="message">Special Requests</label>
                    <textarea name="message" id="request-message" rows="4" placeholder="Any special requests or notes..."></textarea>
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
            reservationSelect.value = 'Event Package';
            reservationSelect.dispatchEvent(new Event('change'));
        });

    document.addEventListener('DOMContentLoaded', function () {
        const reservationSelect = document.getElementById('reservation_type');

    reservationSelect.addEventListener('change', function () {
      const value = this.value;

      if (value === 'Resort') {
                window.location.href = 'reservation-resort.php';
            } else if (value === 'Room') {
                window.location.href = 'reservation-room.php';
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
            const resortRoomSelection = document.getElementById('resort-room-selection');
            const needRoomCheckbox = document.getElementById('need_room');
            const finalSubmissionFields = document.getElementById('final-submission-fields');

            // Hide all dynamic sections first
            commonFields.style.display = 'none';
            eventPackageFields.style.display = 'none';
            customerDetails.style.display = 'none';
            finalSubmissionFields.style.display = 'none'; // Hide by default

            // Show sections based on reservation type
            if (reservationType === 'Room') {
                commonFields.style.display = 'grid';
                customerDetails.style.display = 'grid';
                finalSubmissionFields.style.display = 'grid'; // Show after selection
            } else if (reservationType === 'Resort') {
                commonFields.style.display = 'grid';
                customerDetails.style.display = 'grid';
                finalSubmissionFields.style.display = 'grid'; // Show after selection
                // Initially hide resort room selection unless checkbox is checked
                if (needRoomCheckbox.checked) {
                    resortRoomSelection.style.display = 'grid';
                }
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

            phoneInput.addEventListener('focus', () => {
                if (phoneInput.value === '') {
                    phoneInput.value = '09';
                }
            });

            phoneInput.addEventListener('input', () => {
                // Remove non-digit characters
                phoneInput.value = phoneInput.value.replace(/\D/g, '');

                // Enforce "09" prefix
                if (!phoneInput.value.startsWith('09')) {
                    phoneInput.value = '09';
                }

                // Limit to 11 digits
                if (phoneInput.value.length > 11) {
                    phoneInput.value = phoneInput.value.slice(0, 11);
                }

                // Red border if not exactly 11 digits
                if (phoneInput.value.length < 11) {
                    phoneInput.style.borderColor = '';
                } else {
                    phoneInput.style.borderColor = '';
                    phoneError.textContent = '';
                }
            });

            phoneInput.addEventListener('keydown', (e) => {
                // Prevent deleting or typing before '09'
                if (phoneInput.selectionStart <= 2 && (e.key === 'Backspace' || e.key === 'Delete')) {
                    e.preventDefault();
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
        const button =  event.target.closest(".custom-dropdown button");
        if (!button && !event.target.closest("#dropdown-content")) {
            dropdown.style.display = "none";
        }
        });

document.getElementById("events_package_selection_pacakage").addEventListener("change", function () {
    const venueSelect = document.getElementById("events_venue_selection");
    const selectedPackage = this.value;

    let venueValue = ""; // default empty

    if (selectedPackage === "none") {
        venueSelect.value = ""; // reset venue selection
        venueSelect.disabled = false; // unlock if no package
        return;
    }

    if (["package1", "package2", "package3"].includes(selectedPackage)) {
        venueValue = "MiniHall";
    } else if (["package4", "package5", "package6"].includes(selectedPackage)) {
        venueValue = "RenatoHall";
    } else if (["package7", "package8"].includes(selectedPackage)) {
        venueValue = "Pavilion";
    }

    // Auto-select and lock venue
    venueSelect.value = venueValue;
    venueSelect.disabled = true;
});

const packageSelect = document.getElementById("events_package_selection_pacakage");
const venueSelect = document.getElementById("events_venue_selection");
const hoursInput = document.getElementById("hours");
const minutesInput = document.getElementById("minutes");

// Function to set default time based on venue
function setDefaultTimeForVenue(venue) {
    if (venue === "MiniHall") {
        hoursInput.value = "03";
        minutesInput.value = "00";
    } else if (venue === "RenatoHall" || venue === "Pavilion") {
        hoursInput.value = "04";
        minutesInput.value = "00";
    } else {
        hoursInput.value = "";
        minutesInput.value = "";
    }
}

// Handle package selection
packageSelect.addEventListener("change", function () {
    const value = this.value;

    // Reset if none
    if (value === "none" || value === "") {
        venueSelect.value = "";
        hoursInput.value = "";
        minutesInput.value = "";
        venueSelect.disabled = false; // allow manual venue selection again
        return;
    }

    // Lock venue selection when a package is chosen
    venueSelect.disabled = true;

    if (["package1", "package2", "package3"].includes(value)) {
        venueSelect.value = "MiniHall";
        setDefaultTimeForVenue("MiniHall");
    } else if (["package4", "package5", "package6"].includes(value)) {
        venueSelect.value = "RenatoHall";
        setDefaultTimeForVenue("RenatoHall");
    } else if (["package7", "package8"].includes(value)) {
        venueSelect.value = "Pavilion";
        setDefaultTimeForVenue("Pavilion");
    }
});

// Handle manual venue selection (only works if no package is selected)
venueSelect.addEventListener("change", function () {
    if (packageSelect.value === "" || packageSelect.value === "none") {
        setDefaultTimeForVenue(this.value);
    }
});

document.addEventListener('DOMContentLoaded', function () {
  const guestsInput = document.getElementById("guests");
  const guestErrorMsg = document.getElementById("guest-error-msg");
  const venueSelect = document.getElementById("events_venue_selection");
  const packageSelect = document.getElementById("events_package_selection_pacakage");

  const venueLimits = {
    MiniHall: 50,
    RenatoHall: 80,
    Pavilion: 250
  };

  // Mapping internal keys to display names
  const venueNames = {
    MiniHall: "Mini Function Hall",
    RenatoHall: "Renato's Hall",
    Pavilion: "Renato's Pavilion"
  };

  // Enable/disable guests input based on venue/package selection
  function toggleGuestsInput() {
    const venue = venueSelect.value;
    const pkg = packageSelect.value;

    if ((venue && venue !== "") || (pkg && pkg !== "" && pkg !== "none")) {
      guestsInput.disabled = false;
    } else {
      guestsInput.disabled = true;
      guestsInput.value = "";
      guestErrorMsg.style.display = "none";
    }
  }

  // Validate guest count
  function validateGuests() {
    const venue = venueSelect.value;
    const maxGuests = venueLimits[venue];
    const currentGuests = parseInt(guestsInput.value, 10);

    if (maxGuests && currentGuests > maxGuests) {
      const displayName = venueNames[venue] || venue;
      guestErrorMsg.textContent = `Maximum allowed for ${displayName} is ${maxGuests} guests.`;
      guestErrorMsg.style.display = "block";
      guestsInput.value = maxGuests; // clamp to max
    } else {
      guestErrorMsg.style.display = "none";
    }
  }

  // Reset guests input when venue/package changes
  function resetGuestsInput() {
    guestsInput.value = "";
    guestErrorMsg.style.display = "none";
    toggleGuestsInput();
  }

  // Event listeners
  venueSelect.addEventListener("change", resetGuestsInput);
  packageSelect.addEventListener("change", resetGuestsInput);
  guestsInput.addEventListener("input", validateGuests);

  // Initial state
  toggleGuestsInput();
});

const guestsInput = document.getElementById("guests");
const affiliateSelect = document.getElementById("affiliate_selection");

guestsInput.addEventListener("input", function () {
    const guests = parseInt(guestsInput.value) || 0;
    const renatoOption = affiliateSelect.querySelector('option[value="renato-catering"]');

    if (guests > 60) {
        renatoOption.disabled = true;

        if (affiliateSelect.value === "renato-catering") {
            affiliateSelect.value = "";
        }
    } else {
        renatoOption.disabled = false;
    }
});





        
const form = document.querySelector('.reservation-form');

form.addEventListener('submit', function (e) {
    e.preventDefault(); // Always stop for custom validation
    let isValid = true;

    // Reset previous error styles/messages
    document.querySelectorAll('.form-group input, .form-group select, .form-group textarea').forEach(field => {
        field.style.borderColor = '';
        const existingError = field.parentElement.querySelector('.field-error');
        if (existingError) existingError.remove();
    });

    // Validate visible required fields (exclude optional ones)
    const visibleFields = document.querySelectorAll(
        '.reservation-form .form-group input:not([type="checkbox"]), ' +
        '.reservation-form .form-group select, ' +
        '.reservation-form .form-group textarea'
    );

    visibleFields.forEach(field => {
        const parent = field.closest('.form-group');
        const isHidden = window.getComputedStyle(parent).display === 'none' || parent.offsetParent === null;

        // exclude optional fields
        if (
            !isHidden &&
            field.id !== 'request-message' &&
            field.id !== 'affiliate_selection' &&
            field.id !== 'events_package_selection_pacakage' &&
            field.id !== 'hours' &&
            field.id !== 'minutes' &&
            field.id !== 'additional-fee' &&
            field.id !== 'event_package_selection_room' &&
            field.value.trim() === ''
        ) {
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

    // ✅ Validate Duration of Stay
    const hours = parseInt(document.getElementById("hours").value) || 0;
    const minutes = parseInt(document.getElementById("minutes").value) || 0;
    const durationError = document.getElementById("duration-error-msg");

    if (hours === 0 && minutes === 0) {
        durationError.style.display = "block";
        isValid = false;
    } else {
        durationError.style.display = "none";
    }

    if (isValid) {
        // Show the modal if all required fields are filled
        document.getElementById('termsModal').style.display = 'flex';
    } else {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
});

// ✅ Live validation when user types hours/minutes
document.getElementById("hours").addEventListener("input", validateStayDuration);
document.getElementById("minutes").addEventListener("input", validateStayDuration);
document.getElementById("events_venue_selection").addEventListener("change", validateStayDuration);


function validateStayDuration() {
    const hoursInput = document.getElementById("hours");
    const minutesInput = document.getElementById("minutes");
    const hrs = parseInt(hoursInput.value) || 0;
    const mins = parseInt(minutesInput.value) || 0;
    const durationError = document.getElementById("duration-error-msg");
    const venueWarning = document.getElementById("venue-warning-msg");
    const venueChoice = document.getElementById("events_venue_selection")?.value;

    // ✅ Required validation
    if (hrs === 0 && mins === 0) {
        durationError.style.display = "block";
        hoursInput.classList.add("input-error");
        minutesInput.classList.add("input-error");
    } else {
        durationError.style.display = "none";
        hoursInput.classList.remove("input-error");
        minutesInput.classList.remove("input-error");
    }

    // ✅ Venue rules
    let allowedHours = 0;
    let extraRate = 0;
    let venueLabel = "";

    switch (venueChoice) {
        case "MiniHall":
            allowedHours = 3; extraRate = 1500; venueLabel = "Mini Function Hall";
            break;
        case "RenatoHall":
            allowedHours = 4; extraRate = 3000; venueLabel = "Renato's Hall";
            break;
        case "Pavilion":
            allowedHours = 4; extraRate = 5000; venueLabel = "Pavilion";
            break;
    }

    if (allowedHours > 0 && hrs > allowedHours) {
        venueWarning.style.display = "block";
        venueWarning.textContent = ` ₱${extraRate.toLocaleString()} per hour will be charged for excess usage (allowed only ${allowedHours} hrs).`;

        clearTimeout(venueWarning._hideTimer); 
    venueWarning._hideTimer = setTimeout(() => {
        venueWarning.style.display = "none";
    }, 5000);
    } else {
        venueWarning.style.display = "none";
            clearTimeout(venueWarning._hideTimer); 

    }
}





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