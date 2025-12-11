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
                <label for="reservation_type">Reservation Type</label>
                <select name="reservation_type" id="reservation_type">
                    <option value="" disabled selected>Select a reservation type</option>
                    <option value="Room">Room</option>
                    <option value="Resort">Resort</option>
                    <option value="Event Package">Events</option>
                </select>
            </div>

    </section>
  </main>
  <!-- end main -->

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const reservationSelect = document.getElementById('reservation_type');

    reservationSelect.addEventListener('change', function () {
      const value = this.value;

      if (value === 'Room') {
        window.location.href = 'reservation-room.php';
      } else if (value === 'Resort') {
        window.location.href = 'reservation-resort.php';
      } else if (value === 'Event Package') {
        window.location.href = 'reservation-events.php';
      }
    });
  });
</script>
  

  <?php include 'footer.php'; ?>
</body>
</html>