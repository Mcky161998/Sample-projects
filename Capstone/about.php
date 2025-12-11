<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Renatos - About</title>
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="Css/navbar.css">
  <link rel="stylesheet" href="Css/homeStyle.css">
</head>

<body>
    <?php include 'Chatbot.php'; ?>
    <?php include 'navbar.php'; ?>

    <!--about-->

    <?php
    // Enable error reporting
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    // Load content from JSON file with error checking
    $content_config = json_decode(file_get_contents('admin/content_config.json'), true);

    // Check if content is properly loaded, add debug output
    if (!$content_config) {
        echo "Error loading content: " . json_last_error_msg(); // Show JSON error if applicable
        $content_config = [
            'about' => [
                'title' => 'About Us',
                'content' => ['Content not available.'],
                'image' => 'image/about.jpg'
            ],
            'mission' => [
                'title' => 'Mission',
                'content' => ['Content not available.']
            ],
            'vision' => [
                'title' => 'Vision',
                'content' => ['Content not available.']
            ]
        ];
    }
    $about_content = $content_config['about'];
    $mission_content = $content_config['about']['mission'];
    $vision_content = $content_config['about']['vision'];
    ?>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="row">
            <div class="image">
                <img src="<?php echo $about_content['image']; ?>" alt="">
            </div>
            <div class="content">
                <h3><?php echo isset($about_content['title']) ? $about_content['title'] : 'About Us'; ?></h3>
                <?php if (isset($about_content['content']) && is_array($about_content['content'])): ?>
                    <?php foreach ($about_content['content'] as $paragraph): ?>
                        <p><?php echo $paragraph; ?></p>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Content not available.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="mission" id="mission">
        <div class="row1">
            <div class="content1">
                <h5>Mission</h5>
                <?php if (isset($mission_content) && is_array($mission_content)): ?>
                    <?php foreach ($mission_content as $paragraph): ?>
                        <p><?php echo $paragraph; ?></p>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Content not available.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Vision Section -->
    <section class="vision" id="vision">
        <div class="row2">
            <div class="content2">
                <h5>Vision</h5>
                <?php if (isset($vision_content) && is_array($vision_content)): ?>
                    <?php foreach ($vision_content as $paragraph): ?>
                        <p><?php echo $paragraph; ?></p>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Content not available.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!--end-->

    <!-- services -->

    <section class="services">

        <h1 class="heading">services</h1>

        <div class="box-container">

            <div class="box">
                <img src="image/service1.png" alt="">
                <h3>swimming pool</h3>
            </div>

            <div class="box">
                <img src="image/service2.png" alt="">
                <h3>food & drinks</h3>
            </div>
        
            <div class="box">
                <img src="image/service3.png" alt="">
                <h3>bar</h3>
            </div>
        </div>
 
    </section>
    <!--end-->

    <!-- Affiliate Caterers -->
    <section class="affiliates">
        <h1 class="heading">LIST OF ACCREDITED SUPPLIERS CATERING</h1>

        <div class="box-container">

            <div class="box">
                <img src="image/catering.png" alt="">
                <h3 class="modal-trigger" data-modal="modal1">Affiliate Caterers</h3>
                <!-- Box content moved to modal -->
            </div>

            <div class="box">
                <img src="image/supplier.png" alt="">
                <h3 class="modal-trigger" data-modal="modal2">LIGHTS AND SOUND</h3>
                <!-- Box content moved to modal -->
            </div>

            <div class="box">
                <img src="image/service3.png" alt="">
                <h3 class="modal-trigger" data-modal="modal3">Bar</h3>
                <!-- Box content moved to modal -->
            </div>

            <div class="box">
                <img src="image/dessert icon.png" alt="">
                <h3 class="modal-trigger" data-modal="modal4">Grazing Table</h3>
                <!-- Box content moved to modal -->
            </div>
        </div>
    </section>

     <!-- Modal Structure -->
    <div id="myModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div id="modal-body"></div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById("myModal");
            const modalBody = document.getElementById("modal-body");
            const closeButton = document.querySelector(".close");

            // Modal content for each section
            const modalContents = {
                modal1: `
                    <h3><a href="https://www.facebook.com/densolscatering" target="_blank">DENSOL'S CATERING</a></h3>
                    <p>Contact-Number:</p>
                    <p>
                        <a href="tel:09656051741"><i class="fas fa-phone"></i> 09656051741</a><br>
                        <a href="tel:09983941602"><i class="fas fa-phone"></i> 09983941602</a><br>
                        <a href="tel:09361732001"><i class="fas fa-phone"></i> 09361732001</a><br>
                        <a href="tel:0282869256"><i class="fas fa-phone"></i> HOTLINE 02-82869256</a>
                    </p>
                    <h3><a href="https://www.facebook.com/chefmariascatering" target="_blank">CHEF MARIA'S CATERING</a></h3>
                    <p>Contact-Number:</p>
                    <p><a href="tel:09285211340"><i class="fas fa-phone"></i> 0928-5211340</a></p>
                    <h3><a href="https://www.facebook.com/madriagacatering" target="_blank">MADRIAGA CATERING</a></h3>
                    <p>Contact-Number:</p>
                    <p><a href="tel:09109477722"><i class="fas fa-phone"></i> 0910-9477722</a></p>
                    <h3><a href="https://www.facebook.com/sacbcateringservice" target="_blank">SAC-B CATERING</a></h3>
                    <p>Contact-Number:</p>
                    <p><a href="tel:279589260"><i class="fas fa-phone"></i> 279589260</a></p>
                    <h3><a href="https://www.facebook.com/weddingcateringbyhizons?mibextid=ZbWKwL" target="_blank">HIZON'S CATERING</a></h3>
                    <p>Contact-Number:</p>
                    <p><a href="tel:09665046540"><i class="fas fa-phone"></i> 0966-5046540</a></p>
                `,
                modal2: `
                    <h3><a href="https://www.facebook.com/orangeandstringsstudio?mibextid=ZbWKwL" target="_blank">Orange and string studio</a></h3>
                    <p>Contact-Number:</p>
                    <p><a href="tel:09194184035"><i class="fas fa-phone"></i> 09194184035</a></p>
                    <h3><a href="https://www.facebook.com/profile.php?id=100064086667821&mibextid=ZbWKwL" target="_blank">JGR</a></h3>
                    <p>Contact-Number:</p>
                    <p><a href="tel:09194184035"><i class="fas fa-phone"></i> 0915-7964743</a></p>
                    <h3><a href="https://www.facebook.com/profile.php?id=100083036905420&mibextid=ZbWKwL" target="_blank">Rave</a></h3>
                    <p>Contact-Number:</p>
                    <p><a href="tel:09194184035"><i class="fas fa-phone"></i> 0945-5141763</a></p>
                `,
                modal3: `
                    <h3><a href="https://www.facebook.com/Renatoscafefoodandbar?mibextid=ZbWKwL" target="_blank">Renato's Cafe</a></h3>
                    <p>Contact-Number:</p>
                    <p><a href="tel:09194184035"><i class="fas fa-phone"></i> 0961-0203503</a></p>
                `,
                modal4: `
                    <h3><a href="https://www.facebook.com/donutwallbyhazel?mibextid=ZbWKwL" target="_blank">Donut wall by hazel</a></h3>
                    <p>Contact-Number:</p>
                    <p><a href="tel:09194184035"><i class="fas fa-phone"></i> 09056671086</a></p>
                    <h3><a href="https://www.facebook.com/TheYolkk?mibextid=ZbWKwL" target="_blank">The Yolk Coffee and Snack Bar</a></h3>
                    <p>Contact-Number:</p>
                    <p><a href="tel:09194184035"><i class="fas fa-phone"></i> 0955-7496398</a></p>
                    <h3><a href="https://www.facebook.com/kountakoyaki?mibextid=ZbWKwL" target="_blank">(Koun Takoyaki)</a></h3>
                    <p>Contact-Number:</p>
                    <p><a href="tel:09194184035"><i class="fas fa-phone"></i> 0915-2356078</a></p>
                `
            };

            // Event listeners for opening modals
            document.querySelectorAll('.modal-trigger').forEach(trigger => {
                trigger.addEventListener('click', () => {
                    const modalId = trigger.getAttribute('data-modal');
                    modalBody.innerHTML = modalContents[modalId];
                    modal.style.display = "block";
                });
            });

            // Event listener for closing the modal
            closeButton.addEventListener('click', () => {
                modal.style.display = "none";
            });

            // Close the modal when clicking outside of it
            window.addEventListener('click', (event) => {
                if (event.target === modal) {
                    modal.style.display = "none";
                }
            });
        });
    </script>

    <!--end-->

    <!--footer-->

    <section class="footer">

        <div class="box-container">

            <div class="box">
                <h3>contact info</h3>
                <a href="tel:09173270833"><i class="fas fa-phone"></i> 0917-327-0833 - JULS</a>
                <a href="tel:+63285514405"> <i class="fas fa-phone"></i> +63 285514405</a>
                <a href="mailto:reservationrenatosplace@gmail.com">
                    <i class="fas fa-envelope"></i> reservationrenatosplace@gmail.com
                </a>
                <a href="https://www.google.com/maps/search/?api=1&query=Noel's+Village+Cabrera+Road+Brgy+Dolores+Taytay+Rizal+Philippines" 
                target="_blank">
                    <i class="fas fa-map"></i> Noel's Village, Cabrera Road, Brgy. Dolores Taytay, Rizal, Taytay, Philippines
                </a>

            </div>

            <div class="box">
                <h3>quick links</h3>
                <a href="#"> <i class="fas fa-arrow-right"></i> home</a>
                <a href="#"> <i class="fas fa-arrow-right"></i> about</a>
                <a href="#"> <i class="fas fa-arrow-right"></i> rooms</a>
                <a href="#"> <i class="fas fa-arrow-right"></i> gallery</a>
                <a href="#"> <i class="fas fa-arrow-right"></i> reservation</a>
            </div>

            <div class="box">
            <h3>location map</h3>
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3861.467970015322!2d121.14877065747002!3d14.572389786502475!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397c77658906ef5%3A0x1a8766e8bc567d0d!2sRenato&#39;s%20Place%20Private%20Resort%20and%20Events!5e0!3m2!1sen!2sph!4v1724817564370!5m2!1sen!2sph"
                width="300" 
                height="200" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>

        </div>

        <div class="share">
            <a href="https://www.facebook.com/profile.php?id=100063738415086" class="fab fa-facebook-f" target="_blank"></a>
        </div>

        <div class="credit">&copy; copyright @ 2024 <span>renatos events place</span></div>

    </section>

    <!--end-->

    <script>
    const menuBtn = document.querySelector('#menu-btn');
    const navbar = document.querySelector('.navbar');

    menuBtn.onclick = () => {
        navbar.classList.toggle('active');
    };
</script>


    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="Js/script.js"></script>
    
</body>
</html>