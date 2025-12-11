<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Renatos - Home</title>

  <!-- External Libraries -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

  <!-- Custom Styles -->
  <link rel="stylesheet" href="Css/navbar.css">
  <link rel="stylesheet" href="Css/homeStyle.css">
</head>

<body>
  <?php include 'navbar.php'; ?>

  <?php
    // Load content from JSON file with error checking
    $content_config = json_decode(file_get_contents('admin/content_config.json'), true);

    // Check if content is properly loaded
    if (!$content_config) {
        echo "Error loading content: " . json_last_error_msg();
        // Fallback to empty arrays to prevent errors
        $content_config = [
            'home' => [
                'slides' => [],
                'offers' => [],
                'services' => [],
                'affiliates' => [],
                'affiliate_modals' => []
            ]
        ];
    }
    $home_content = $content_config['home'];
  ?>

  <!-- Home Section -->
  <section class="home" id="home">
    <div class="swiper home-slider">
      <div class="swiper-wrapper">
        <!-- Slides -->
        <?php 
          foreach ($home_content['slides'] as $slide) {
            echo "
            <div class='swiper-slide slide' style='background: url(image/{$slide['image']}) no-repeat'>
              <div class='content'>
                <h3>{$slide['text']}</h3>
                <a href='#offer' class='btn'> visit our offer</a>
              </div>
            </div>";
          }
        ?>
      </div>
      <div class="swiper-button-next"></div>
      <div class="swiper-button-prev"></div>
    </div>
  </section>

  <!-- Offer Section -->
  <section class="offer" id="offer">
    <h1 class="heading">our offers</h1>
    <div class="swiper offer-slider">
      <div class="swiper-wrapper">
        <?php 
          foreach ($home_content['offers'] as $offer) {
            echo "
            <div class='swiper-slide slide'>
              <img src='image/{$offer['image']}' alt=''>
              <div class='icon'>
                <i class='fas fa-magnifying-glass-plus' data-image='image/{$offer['image']}'></i>
              </div>
            </div>";
          }
        ?>
      </div>
    </div>
  </section>

  <!-- Modal for Image View -->
  <div id="imageModal" class="image-modal">
    <span class="close-image-modal">&times;</span>
    <img class="modal-content-image" id="modalImage">
  </div>

  <!-- Services Section -->
  <section class="services">
    <h1 class="heading">services</h1>
    <div class="box-container">
      <?php 
        foreach ($home_content['services'] as $service) {
          echo "
          <div class='box'>
            <img src='image/{$service['image']}' alt=''>
            <h3>{$service['title']}</h3>
          </div>";
        }
      ?>
    </div>
  </section>

   <!-- Affiliate Caterers -->
<section class="affiliates">
  <h1 class="heading">LIST OF ACCREDITED SUPPLIERS CATERING</h1>
  <div class="box-container">
    <?php 
      foreach ($home_content['affiliates'] as $affiliate) {
        echo "
        <div class='box'>
          <img src='image/{$affiliate['image']}' alt=''>
          <h3 class='modal-trigger' data-modal='{$affiliate['modal_id']}'>{$affiliate['title']}</h3>
        </div>";
      }
    ?>
  </div>
</section>

<!-- Modal Structure -->
<div id="myModal" class="modal" style="display:none;">
  <div class="modal-content">
    <span class="close" style="cursor:pointer;">&times;</span>
    <div id="modal-body"></div>
  </div>
</div>

<!-- Modal Script -->
<script>
document.addEventListener("DOMContentLoaded", function () {
  const modal = document.getElementById("myModal");
  const modalBody = document.getElementById("modal-body");
  const closeBtn = document.querySelector(".close");

  const affiliateModalsData = <?php echo json_encode($home_content['affiliate_modals']); ?>;

  document.querySelectorAll(".modal-trigger").forEach(trigger => {
    trigger.addEventListener("click", function () {
      const modalId = this.getAttribute("data-modal");
      let modalHtml = `<h2>${affiliateModalsData[modalId].title}</h2>`;
      affiliateModalsData[modalId].content.forEach(item => {
          modalHtml += `<h3><a href="${item.facebook}" target="_blank">${item.name}</a></h3>`;
          modalHtml += `<p>Contact-Number:</p><p>`;
          item.contacts.forEach(contact => {
              modalHtml += `<a href="tel:${contact.replace(/[^0-9]/g, '')}"><i class="fas fa-phone"></i> ${contact}</a><br>`;
          });
          modalHtml += `</p>`;
      });
      modalBody.innerHTML = modalHtml;
      modal.style.display = "flex";
    });
  });

  closeBtn.onclick = function () {
    modal.style.display = "none";
  };

  window.onclick = function (event) {
    if (event.target == modal) {
      modal.style.display = "none";
    }
  };
});
</script>

  <?php include 'Chatbot.php'; ?>
  <?php include 'footer.php'; ?>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script src="Js/script.js"></script>
  
</body>
</html>