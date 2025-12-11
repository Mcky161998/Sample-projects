<?php
    ini_set('display_errors', 1);
    error_reporting(E_ALL);

    require_once 'validate.php';
    require 'name.php';

    $content_file = '../admin/content_config.json';

    // Function to read content from JSON file
    function readContent($file) {
        if (file_exists($file) && is_readable($file)) {
            $json_content = file_get_contents($file);
            if ($json_content === false) {
                error_log("Failed to read content from $file.");
                return getDefaultContentStructure();
            }
            $data = json_decode($json_content, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                error_log("JSON decoding error in $file: " . json_last_error_msg());
                return getDefaultContentStructure();
            }
            // Merge with default structure to ensure all keys exist
            return array_replace_recursive(getDefaultContentStructure(), $data);
        }
        error_log("Content file $file does not exist or is not readable.");
        return getDefaultContentStructure();
    }

    // Function to write content to JSON file
    function writeContent($file, $data) {
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
    }

    // Function to provide a default, complete content structure
    function getDefaultContentStructure() {
        return [
            "about" => [
                "title" => "About Us",
                "content" => [
                    "Renato's Place Private Resort and Events is a premier destination for relaxation and celebrations. We offer a serene environment with top-notch facilities to make your events memorable and your stays comfortable."
                ],
                "mission" => [
                    "Our mission is to provide an unparalleled resort experience, combining luxurious comfort with exceptional service to create lasting memories for our guests."
                ],
                "vision" => [
                    "To be the leading private resort and events venue, recognized for our exquisite facilities, personalized service, and commitment to guest satisfaction."
                ],
                "image" => "image/about.jpg"
            ],
            "home" => [
                "slides" => [
                    ["image" => "home-slide5.jpg", "text" => "experience the balinese ambiance only at renato's place private resort and events"],
                    ["image" => "home-slide2.jpg", "text" => "experience the balinese ambiance only at renato's place private resort and events"],
                    ["image" => "home-slide3.jpg", "text" => "experience the balinese ambiance only at renato's place private resort and events"],
                    ["image" => "home-slide4.jpg", "text" => "experience the balinese ambiance only at renato's place private resort and events"]
                ],
                "offers" => [
                    ["image" => "offer1.jpg"],
                    ["image" => "offer2.jpg"],
                    ["image" => "offer3.jpg"],
                    ["image" => "offer4.jpg"],
                    ["image" => "offer5.jpg"],
                    ["image" => "offer6.jpg"],
                    ["image" => "offer7.jpg"]
                ],
                "services" => [
                    ["image" => "service1.png", "title" => "swimming pool"],
                    ["image" => "service2.png", "title" => "food & drinks"],
                    ["image" => "service3.png", "title" => "bar"]
                ],
                "affiliates" => [
                    ["image" => "catering.png", "title" => "Affiliate Caterers", "modal_id" => "modal1"],
                    ["image" => "supplier.png", "title" => "LIGHTS AND SOUND", "modal_id" => "modal2"],
                    ["image" => "service3.png", "title" => "Bar", "modal_id" => "modal3"],
                    ["image" => "dessert icon.png", "title" => "Grazing Table", "modal_id" => "modal4"]
                ],
                "affiliate_modals" => [
                    "modal1" => [
                        "title" => "Affiliate Caterers",
                        "content" => [
                            ["name" => "DENSOL'S CATERING", "facebook" => "https://www.facebook.com/densolscatering", "contacts" => ["09656051741", "09983941602", "09361732001", "02-82869256"]],
                            ["name" => "CHEF MARIA'S CATERING", "facebook" => "https://www.facebook.com/chefmariascatering", "contacts" => ["09285211340"]],
                            ["name" => "MADRIAGA CATERING", "facebook" => "https://www.facebook.com/madriagacatering", "contacts" => ["09109477722"]],
                            ["name" => "SAC-B CATERING", "facebook" => "https://www.facebook.com/sacbcateringservice", "contacts" => ["279589260"]],
                            ["name" => "HIZON'S CATERING", "facebook" => "https://www.facebook.com/weddingcateringbyhizons?mibextid=ZbWKwL", "contacts" => ["09665046540"]]
                        ]
                    ],
                    "modal2" => [
                        "title" => "LIGHTS AND SOUND",
                        "content" => [
                            ["name" => "Orange and string studio", "facebook" => "https://www.facebook.com/orangeandstringsstudio?mibextid=ZbWKwL", "contacts" => ["09194184035"]],
                            ["name" => "JGR", "facebook" => "https://www.facebook.com/profile.php?id=100064086667821&mibextid=ZbWKwL", "contacts" => ["09157964743"]],
                            ["name" => "Rave", "facebook" => "https://www.facebook.com/profile.php?id=100083036905420&mibextid=ZbWKwL", "contacts" => ["09455141763"]]
                        ]
                    ],
                    "modal3" => [
                        "title" => "Bar",
                        "content" => [
                            ["name" => "Renato's Cafe", "facebook" => "https://www.facebook.com/Renatoscafefoodandbar?mibextid=ZbWKwL", "contacts" => ["09610203503"]]
                        ]
                    ],
                    "modal4" => [
                        "title" => "Grazing Table",
                        "content" => [
                            ["name" => "Donut wall by hazel", "facebook" => "https://www.facebook.com/donutwallbyhazel?mibextid=ZbWKwL", "contacts" => ["09056671086"]],
                            ["name" => "The Yolk Coffee and Snack Bar", "facebook" => "https://www.facebook.com/TheYolkk?mibextid=ZbWKwL", "contacts" => ["09557496398"]],
                            ["name" => "(Koun Takoyaki)", "facebook" => "https://www.facebook.com/kountakoyaki?mibextid=ZbWKwL", "contacts" => ["09152356078"]]
                        ]
                    ]
                ]
            ],
            "rooms" => [
                "heading" => "Our Rooms",
                "list" => [
                    [
                        "img" => "image/room1.jpg",
                        "title" => "Suite Room (22 Hours)",
                        "desc" => "Experience ultimate comfort with full kitchen amenities and a spacious environment.",
                        "features" => ["2 Rooms", "1 Bathroom", "AC", "WiFi", "TV", "Max 6 Guests"],
                        "price" => "PHP 3,500.00"
                    ],
                    [
                        "img" => "image/room3.jpg",
                        "title" => "Suite Room (12 Hours)",
                        "desc" => "A cozy and comfortable stay, perfect for a relaxing getaway or a productive work session.",
                        "features" => ["2 Rooms", "1 Bathroom", "AC", "WiFi", "TV", "Max 6 Guests"],
                        "price" => "PHP 2,500.00"
                    ]
                ]
            ],
            "venues" => [
                "heading" => "Our Venues",
                "list" => [
                    [
                        "img" => "image/garden1.jpg",
                        "title" => "Garden",
                        "desc" => "A beautiful outdoor space perfect for weddings and special occasions, surrounded by lush greenery.",
                        "modal_content" => "Details for Garden Venue."
                    ],
                    [
                        "img" => "image/MiniF1.jpg",
                        "title" => "Mini Function Hall",
                        "desc" => "An intimate and elegant hall ideal for debuts, parties, and corporate events.",
                        "modal_content" => "Details for Mini Function Hall."
                    ],
                    [
                        "img" => "image/pavilion1.jpg",
                        "title" => "Pavilion",
                        "desc" => "A versatile and spacious pavilion suitable for large gatherings and celebrations.",
                        "modal_content" => "Details for Pavilion."
                    ],
                    [
                        "img" => "image/hall1.jpg",
                        "title" => "Renato's Hall",
                        "desc" => "Our grand hall, perfect for making a statement with its luxurious ambiance and ample space.",
                        "modal_content" => "Details for Renato's Hall."
                    ]
                ]
            ],
            "gallery" => [
                "heading" => "Our Gallery",
                "images_dir" => "admin/image/gallery/",
                "images" => [
                    ["filename" => "event10.jpg", "caption" => "Event 10", "category" => "event"],
                    ["filename" => "event11.jpg", "caption" => "Event 11", "category" => "event"],
                    ["filename" => "event12.jpg", "caption" => "Event 12", "category" => "event"],
                    ["filename" => "event3.jpg", "caption" => "Event 3", "category" => "event"],
                    ["filename" => "event4.jpg", "caption" => "Event 4", "category" => "event"],
                    ["filename" => "event5.jpg", "caption" => "Event 5", "category" => "event"],
                    ["filename" => "event6.jpg", "caption" => "Event 6", "category" => "event"],
                    ["filename" => "event7.jpg", "caption" => "Event 7", "category" => "event"],
                    ["filename" => "event8.jpg", "caption" => "Event 8", "category" => "event"]
                ]
            ]
        ];
    }

    $content_data = readContent($content_file);
    $message = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $current_section_message = '';
        if (isset($_POST['section'])) {
            switch ($_POST['section']) {
                case 'about':                    $content_data['about']['content'] = array_map('trim', explode('\n', $_POST['about_content']));                    $content_data['about']['mission'] = array_map('trim', explode('\n', $_POST['mission_content']));                    $content_data['about']['vision'] = array_map('trim', explode('\n', $_POST['vision_content']));                    $current_section_message = 'About Page content updated successfully!';
                    break;
                case 'home':
                    $upload_dir = '../image/'; // Directory to save uploaded images

                    // Helper function to handle image uploads
                    function handleImageUpload(&$item, $file_key, $upload_dir) {
                        if (isset($_FILES[$file_key]) && $_FILES[$file_key]['error'] === UPLOAD_ERR_OK) {
                            $file_name = basename($_FILES[$file_key]['name']);
                            $target_file = $upload_dir . $file_name;
                            if (move_uploaded_file($_FILES[$file_key]['tmp_name'], $target_file)) {
                                $item['image'] = $file_name;
                            } else {
                                error_log("Failed to upload file: " . $_FILES[$file_key]['name']);
                            }
                        }
                    }

                    // Update Home Slides
                    if (isset($_POST['home_slides']) && is_array($_POST['home_slides'])) {
                        $new_slides = [];
                        foreach ($_POST['home_slides'] as $index => $slide) {
                            $new_slide = [
                                'image' => isset($slide['image']) ? $slide['image'] : '',
                                'text' => isset($slide['text']) ? $slide['text'] : ''
                            ];
                            handleImageUpload($new_slide, 'home_slides_file'.'['.$index.']', $upload_dir);
                            $new_slides[] = $new_slide;
                        }
                        $content_data['home']['slides'] = $new_slides;
                    }

                    // Update Home Offers
                    if (isset($_POST['home_offers']) && is_array($_POST['home_offers'])) {
                        $new_offers = [];
                        foreach ($_POST['home_offers'] as $index => $offer) {
                            $new_offer = [
                                'image' => isset($offer['image']) ? $offer['image'] : ''
                            ];
                            handleImageUpload($new_offer, 'home_offers_file'.'['.$index.']', $upload_dir);
                            $new_offers[] = $new_offer;
                        }
                        $content_data['home']['offers'] = $new_offers;
                    }

                    // Update Home Services
                    if (isset($_POST['home_services']) && is_array($_POST['home_services'])) {
                        $new_services = [];
                        foreach ($_POST['home_services'] as $index => $service) {
                            $new_service = [
                                'image' => isset($service['image']) ? $service['image'] : '',
                                'title' => isset($service['title']) ? $service['title'] : ''
                            ];
                            handleImageUpload($new_service, 'home_services_file'.'['.$index.']', $upload_dir);
                            $new_services[] = $new_service;
                        }
                        $content_data['home']['services'] = $new_services;
                    }

                    // Update Home Affiliates
                    if (isset($_POST['home_affiliates']) && is_array($_POST['home_affiliates'])) {
                        $new_affiliates = [];
                        foreach ($_POST['home_affiliates'] as $index => $affiliate) {
                            $new_affiliate = [
                                'image' => isset($affiliate['image']) ? $affiliate['image'] : '',
                                'title' => isset($affiliate['title']) ? $affiliate['title'] : '',
                                'modal_id' => isset($affiliate['modal_id']) ? $affiliate['modal_id'] : ''
                            ];
                            handleImageUpload($new_affiliate, 'home_affiliates_file'.'['.$index.']', $upload_dir);
                            $new_affiliates[] = $new_affiliate;
                        }
                        $content_data['home']['affiliates'] = $new_affiliates;
                    }

                    // Update Home Affiliate Modals
                    if (isset($_POST['home_affiliate_modals']) && is_array($_POST['home_affiliate_modals'])) {
                        $new_affiliate_modals = [];
                        foreach ($_POST['home_affiliate_modals'] as $modal_id => $modal_data) {
                            $new_modal_content = [];
                            if (isset($modal_data['content']) && is_array($modal_data['content'])) {
                                foreach ($modal_data['content'] as $item_index => $item) {
                                    $new_modal_content[] = [
                                        'name' => isset($item['name']) ? $item['name'] : '',
                                        'facebook' => isset($item['facebook']) ? $item['facebook'] : '',
                                        'contacts' => isset($item['contacts']) ? array_map('trim', explode(',', $item['contacts'])) : []
                                    ];
                                }
                            }
                            $new_affiliate_modals[$modal_id] = [
                                'title' => isset($modal_data['title']) ? $modal_data['title'] : '',
                                'content' => $new_modal_content
                            ];
                        }
                        $content_data['home']['affiliate_modals'] = $new_affiliate_modals;
                    }
                    $current_section_message = 'Home Page content updated successfully!';
                    break;
                case 'rooms':
                    $upload_dir = '../image/'; // Directory to save uploaded images
                    if (isset($_POST['rooms_list']) && is_array($_POST['rooms_list'])) {
                        $new_rooms = [];
                        foreach ($_POST['rooms_list'] as $index => $room) {
                            $new_room = [
                                'img' => isset($room['img']) ? $room['img'] : '',
                                'title' => isset($room['title']) ? $room['title'] : '',
                                'desc' => isset($room['desc']) ? $room['desc'] : '',
                                'features' => isset($room['features']) ? array_map('trim', explode(',', $room['features'])) : [],
                                'price' => isset($room['price']) ? $room['price'] : ''
                            ];
                            handleImageUpload($new_room, 'rooms_list_file'.'['.$index.']', $upload_dir);
                            $new_rooms[] = $new_room;
                        }
                        $content_data['rooms']['list'] = $new_rooms;
                    }
                    $current_section_message = 'Rooms Page content updated successfully!';
                    break;
                case 'venues':
                    $upload_dir = '../image/'; // Directory to save uploaded images
                    if (isset($_POST['venues_list']) && is_array($_POST['venues_list'])) {
                        $new_venues = [];
                        foreach ($_POST['venues_list'] as $index => $venue) {
                            $new_venue = [
                                'img' => isset($venue['img']) ? $venue['img'] : '',
                                'title' => isset($venue['title']) ? $venue['title'] : '',
                                'desc' => isset($venue['desc']) ? $venue['desc'] : '',
                                'modal_content' => isset($venue['modal_content']) ? $venue['modal_content'] : ''
                            ];
                            handleImageUpload($new_venue, 'venues_list_file'.'['.$index.']', $upload_dir);
                            $new_venues[] = $new_venue;
                        }
                        $content_data['venues']['list'] = $new_venues;
                    }
                    $current_section_message = 'Venues Page content updated successfully!';
                    break;
                case 'gallery':
                    // Handle existing image updates
                    if (isset($_POST['gallery_images']) && is_array($_POST['gallery_images'])) {
                        $updated_images = [];
                        foreach ($_POST['gallery_images'] as $image_data) {
                            // Ensure all expected keys exist in $image_data
                            if (isset($image_data['filename'], $image_data['caption'], $image_data['category'])) {
                                $updated_images[] = [
                                    'filename' => $image_data['filename'],
                                    'caption' => $image_data['caption'],
                                    'category' => $image_data['category']
                                ];
                            }
                        }
                        $content_data['gallery']['images'] = $updated_images;
                    }

                    // Handle new image upload
                    if (isset($_FILES['new_gallery_image']) && $_FILES['new_gallery_image']['error'] === UPLOAD_ERR_OK) {
                        $upload_dir = '../admin/image/gallery/';
                        $file_name = basename($_FILES['new_gallery_image']['name']);
                        $target_file = $upload_dir . $file_name;

                        // Ensure the directory exists
                        if (!is_dir($upload_dir)) {
                            mkdir($upload_dir, 0755, true);
                        }

                        if (move_uploaded_file($_FILES['new_gallery_image']['tmp_name'], $target_file)) {
                            $new_image = [
                                'filename' => $file_name,
                                'caption' => isset($_POST['new_gallery_caption']) ? $_POST['new_gallery_caption'] : '',
                                'category' => isset($_POST['new_gallery_category']) ? $_POST['new_gallery_category'] : ''
                            ];
                            $content_data['gallery']['images'][] = $new_image;
                            $current_section_message = 'Gallery image uploaded and content updated successfully!';
                        } else {
                            $current_section_message = 'Failed to upload gallery image.';
                        }
                    } else if (isset($_FILES['new_gallery_image']) && $_FILES['new_gallery_image']['error'] !== UPLOAD_ERR_NO_FILE) {
                        $current_section_message = 'File upload error: ' . $_FILES['new_gallery_image']['error'] . '.';
                    } else {
                        $current_section_message = 'Gallery content updated successfully!';
                    }
                    break;
            }
            writeContent($content_file, $content_data);
            // Only set $message if $current_section_message has content
            if (!empty($current_section_message)) {
                // Check if the message is already an HTML div (e.g., from a file upload error)
                if (strpos($current_section_message, '<div') === 0) {
                    $message = $current_section_message;
                } else {
                    $message = '<div class="alert alert-success">' . $current_section_message . '</div>';
                }
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Website Content</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
    <link rel="stylesheet" type="text/css" href="css/style.css" />
</head>
<body>
    <nav style = "background-color:rgba(0, 0, 0, 0.1);" class = "navbar navbar-default">
		<div  class = "container-fluid">
			<div class = "navbar-header">
				<a class = "navbar-brand" >Renato's Place Private Resort and Events</a>
			</div>
			<ul class = "nav navbar-nav pull-right ">
				<li class = "dropdown">
					<a class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><i class = "glyphicon glyphicon-user"></i> <?php echo $name;?></a>
					<ul class="dropdown-menu">
						<li><a href="logout.php"><i class = "glyphicon glyphicon-off"></i> Logout</a></li>
					</ul>
				</li>
			</ul>
		</div>
	</nav>
	<div class = "container-fluid">	
		<ul class = "nav nav-pills">
			<li><a href = "home.php">Home</a></li>
			<li><a href = "reserve.php">Reservation</a></li>
			<li><a href = "inventory.php">Inventory</a></li>
			<li class ="active"><a href = "settings.php">Settings</a></li>			
		</ul>	
	</div>
    <br />
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-body">
                <div class="alert alert-info">Manage Website Content</div>
                <a class = "btn btn-primary" href = "settings.php"><i class = "glyphicon glyphicon-arrow-left"></i> Back to Settings</a>
                <br>
                <br>
                <?php echo $message; ?>
                <ul class="nav nav-tabs" id="contentTabs" role="tablist">
                    <li class="active">
                        <a id="about-tab" data-toggle="tab" href="#about" role="tab" aria-controls="about" aria-selected="true">About Us</a>
                    </li>
                    <li>
                        <a id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="false">Home Page</a>
                    </li>
                    <li>
                        <a id="rooms-tab" data-toggle="tab" href="#rooms" role="tab" aria-controls="rooms" aria-selected="false">Rooms</a>
                    </li>
                    <li>
                        <a id="venues-tab" data-toggle="tab" href="#venues" role="tab" aria-controls="venues" aria-selected="false">Venues</a>
                    </li>
                    <li>
                        <a id="gallery-tab" data-toggle="tab" href="#gallery" role="tab" aria-controls="gallery" aria-selected="false">Gallery</a>
                    </li>
                </ul>
                <div class="tab-content" id="contentTabsContent">
                    <!-- About Us Tab Content -->
                    <div class="tab-pane fade in active" id="about" role="tabpanel" aria-labelledby="about-tab">
                        <br>
                        <form method="POST" action="">
                            <input type="hidden" name="section" value="about">
                            <div class="form-group">
                                <label for="about_title">About Us Title:</label>
                                <input type="text" class="form-control" id="about_title" name="about_title" value="<?php echo htmlspecialchars($content_data['about']['title']); ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label for="about_content">About Us Content:</label>
                                <textarea class="form-control" id="about_content" name="about_content" rows="5"><?php echo htmlspecialchars(implode("\n", $content_data['about']['content'])); ?></textarea>
                            </div>
                            <div class="form-group">
                                <label for="mission_content">Mission Content:</label>
                                <textarea class="form-control" id="mission_content" name="mission_content" rows="5"><?php echo htmlspecialchars(implode("\n", $content_data['about']['mission'])); ?></textarea>
                            </div>
                            <div class="form-group">
                                <label for="vision_content">Vision Content:</label>
                                <textarea class="form-control" id="vision_content" name="vision_content" rows="5"><?php echo htmlspecialchars(implode("\n", $content_data['about']['vision'])); ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Save About Us Content</button>
                        </form>
                    </div>

                    <!-- Home Page Tab Content -->
                    <div class="tab-pane fade" id="home" role="tabpanel" aria-labelledby="home-tab">
                        <br>
                        <h3>Home Page Content Management</h3>
                        <form method="POST" action="" enctype="multipart/form-data">
                            <input type="hidden" name="section" value="home">

                            <h4>Slides</h4>
                            <div id="home_slides_container">
                                <?php foreach ($content_data['home']['slides'] as $index => $slide): ?>
                                    <div class="form-group slide-item" id="slide-<?php echo $index; ?>">
                                        <label>Slide <?php echo $index + 1; ?></label>
                                        <input type="text" class="form-control" name="home_slides[<?php echo $index; ?>][text]" value="<?php echo htmlspecialchars($slide['text']); ?>" placeholder="Slide Text">
                                        <input type="hidden" name="home_slides[<?php echo $index; ?>][image]" value="<?php echo htmlspecialchars($slide['image']); ?>">
                                        <img src="../image/<?php echo htmlspecialchars($slide['image']); ?>" alt="Slide Image" style="max-width: 100px; max-height: 100px;">
                                        <input type="file" name="home_slides_file[<?php echo $index; ?>]" accept="image/*">
                                        <button type="button" class="btn btn-danger btn-sm remove-slide">Remove</button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button type="button" class="btn btn-success btn-sm" id="add_slide">Add New Slide</button>
                            <hr>

                            <h4>Offers</h4>
                            <div id="home_offers_container">
                                <?php foreach ($content_data['home']['offers'] as $index => $offer): ?>
                                    <div class="form-group offer-item" id="offer-<?php echo $index; ?>">
                                        <label>Offer <?php echo $index + 1; ?></label>
                                        <input type="hidden" name="home_offers[<?php echo $index; ?>][image]" value="<?php echo htmlspecialchars($offer['image']); ?>">
                                        <img src="../image/<?php echo htmlspecialchars($offer['image']); ?>" alt="Offer Image" style="max-width: 100px; max-height: 100px;">
                                        <input type="file" name="home_offers_file[<?php echo $index; ?>]" accept="image/*">
                                        <button type="button" class="btn btn-danger btn-sm remove-offer">Remove</button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button type="button" class="btn btn-success btn-sm" id="add_offer">Add New Offer</button>
                            <hr>

                            <h4>Services</h4>
                            <div id="home_services_container">
                                <?php foreach ($content_data['home']['services'] as $index => $service): ?>
                                    <div class="form-group service-item" id="service-<?php echo $index; ?>">
                                        <label>Service <?php echo $index + 1; ?></label>
                                        <input type="text" class="form-control" name="home_services[<?php echo $index; ?>][title]" value="<?php echo htmlspecialchars($service['title']); ?>" placeholder="Service Title">
                                        <input type="hidden" name="home_services[<?php echo $index; ?>][image]" value="<?php echo htmlspecialchars($service['image']); ?>">
                                        <img src="../image/<?php echo htmlspecialchars($service['image']); ?>" alt="Service Image" style="max-width: 100px; max-height: 100px;">
                                        <input type="file" name="home_services_file[<?php echo $index; ?>]" accept="image/*">
                                        <button type="button" class="btn btn-danger btn-sm remove-service">Remove</button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button type="button" class="btn btn-success btn-sm" id="add_service">Add New Service</button>
                            <hr>

                            <h4>Affiliates</h4>
                            <div id="home_affiliates_container">
                                <?php foreach ($content_data['home']['affiliates'] as $index => $affiliate): ?>
                                    <div class="form-group affiliate-item" id="affiliate-<?php echo $index; ?>">
                                        <label>Affiliate <?php echo $index + 1; ?></label>
                                        <input type="text" class="form-control" name="home_affiliates[<?php echo $index; ?>][title]" value="<?php echo htmlspecialchars($affiliate['title']); ?>" placeholder="Affiliate Title">
                                        <input type="hidden" name="home_affiliates[<?php echo $index; ?>][image]" value="<?php echo htmlspecialchars($affiliate['image']); ?>">
                                        <img src="../image/<?php echo htmlspecialchars($affiliate['image']); ?>" alt="Affiliate Image" style="max-width: 100px; max-height: 100px;">
                                        <input type="file" name="home_affiliates_file[<?php echo $index; ?>]" accept="image/*">
                                        <input type="text" class="form-control" name="home_affiliates[<?php echo $index; ?>][modal_id]" value="<?php echo htmlspecialchars($affiliate['modal_id']); ?>" placeholder="Modal ID">
                                        <button type="button" class="btn btn-danger btn-sm remove-affiliate">Remove</button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button type="button" class="btn btn-success btn-sm" id="add_affiliate">Add New Affiliate</button>
                            <hr>

                            <h4>Affiliate Modals</h4>
                            <div id="home_affiliate_modals_container">
                                <?php foreach ($content_data['home']['affiliate_modals'] as $modal_id => $modal_data): ?>
                                    <div class="form-group affiliate-modal-item" id="affiliate-modal-<?php echo htmlspecialchars($modal_id); ?>">
                                        <label>Modal ID: <?php echo htmlspecialchars($modal_id); ?></label>
                                        <input type="text" class="form-control" name="home_affiliate_modals[<?php echo htmlspecialchars($modal_id); ?>][title]" value="<?php echo htmlspecialchars($modal_data['title']); ?>" placeholder="Modal Title">
                                        <h5>Content for <?php echo htmlspecialchars($modal_data['title']); ?></h5>
                                        <div class="modal-content-items-container">
                                            <?php foreach ($modal_data['content'] as $item_index => $item): ?>
                                                <div class="form-group modal-content-item">
                                                    <input type="text" class="form-control" name="home_affiliate_modals[<?php echo htmlspecialchars($modal_id); ?>][content][<?php echo $item_index; ?>][name]" value="<?php echo htmlspecialchars($item['name']); ?>" placeholder="Name">
                                                    <input type="text" class="form-control" name="home_affiliate_modals[<?php echo htmlspecialchars($modal_id); ?>][content][<?php echo $item_index; ?>][facebook]" value="<?php echo htmlspecialchars($item['facebook']); ?>" placeholder="Facebook URL">
                                                    <input type="text" class="form-control" name="home_affiliate_modals[<?php echo htmlspecialchars($modal_id); ?>][content][<?php echo $item_index; ?>][contacts]" value="<?php echo htmlspecialchars(implode(',', $item['contacts'])); ?>" placeholder="Contacts (comma-separated)">
                                                    <button type="button" class="btn btn-danger btn-sm remove-modal-content-item">Remove Item</button>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <button type="button" class="btn btn-success btn-sm add-modal-content-item" data-modal-id="<?php echo htmlspecialchars($modal_id); ?>">Add Item to Modal</button>
                                        <button type="button" class="btn btn-danger btn-sm remove-affiliate-modal">Remove Modal</button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button type="button" class="btn btn-success btn-sm" id="add_affiliate_modal">Add New Affiliate Modal</button>
                            <hr>

                            <button type="submit" class="btn btn-primary">Save Home Page Content</button>
                        </form>
                    </div>

                    <!-- Rooms Tab Content -->
                    <div class="tab-pane fade" id="rooms" role="tabpanel" aria-labelledby="rooms-tab">
                        <br>
                        <h3>Rooms Content Management</h3>
                        <form method="POST" action="" enctype="multipart/form-data">
                            <input type="hidden" name="section" value="rooms">

                            <div id="rooms_list_container">
                                <?php foreach ($content_data['rooms']['list'] as $index => $room): ?>
                                    <div class="panel panel-default room-item" id="room-<?php echo $index; ?>">
                                        <div class="panel-heading">Room <?php echo $index + 1; ?></div>
                                        <div class="panel-body">
                                            <div class="form-group">
                                                <label>Current Image:</label>
                                                <input type="hidden" name="rooms_list[<?php echo $index; ?>][img]" value="<?php echo htmlspecialchars($room['img']); ?>">
                                                <img src="../<?php echo htmlspecialchars($room['img']); ?>" alt="Room Image" style="max-width: 100px; max-height: 100px;">
                                                <input type="file" name="rooms_list_file[<?php echo $index; ?>]" accept="image/*">
                                            </div>
                                            <div class="form-group">
                                                <label>Title:</label>
                                                <input type="text" class="form-control" name="rooms_list[<?php echo $index; ?>][title]" value="<?php echo htmlspecialchars($room['title']); ?>">
                                            </div>
                                            <div class="form-group">
                                                <label>Description:</label>
                                                <textarea class="form-control" name="rooms_list[<?php echo $index; ?>][desc]" rows="3"><?php echo htmlspecialchars($room['desc']); ?></textarea>
                                            </div>
                                            <div class="form-group">
                                                <label>Features (comma-separated):</label>
                                                <input type="text" class="form-control" name="rooms_list[<?php echo $index; ?>][features]" value="<?php echo htmlspecialchars(implode(',', $room['features'])); ?>">
                                            </div>
                                            <div class="form-group">
                                                <label>Price:</label>
                                                <input type="text" class="form-control" name="rooms_list[<?php echo $index; ?>][price]" value="<?php echo htmlspecialchars($room['price']); ?>">
                                            </div>
                                            <button type="button" class="btn btn-danger btn-sm remove-room">Remove Room</button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button type="button" class="btn btn-success btn-sm" id="add_room">Add New Room</button>
                            <hr>
                            <button type="submit" class="btn btn-primary">Save Rooms Content</button>
                        </form>
                    </div>

                    <!-- Venues Tab Content -->
                    <div class="tab-pane fade" id="venues" role="tabpanel" aria-labelledby="venues-tab">
                        <br>
                        <h3>Venues Content Management</h3>
                        <form method="POST" action="" enctype="multipart/form-data">
                            <input type="hidden" name="section" value="venues">

                            <div id="venues_list_container">
                                <?php foreach ($content_data['venues']['list'] as $index => $venue): ?>
                                    <div class="panel panel-default venue-item" id="venue-<?php echo $index; ?>">
                                        <div class="panel-heading">Venue <?php echo $index + 1; ?></div>
                                        <div class="panel-body">
                                            <div class="form-group">
                                                <label>Current Image:</label>
                                                <input type="hidden" name="venues_list[<?php echo $index; ?>][img]" value="<?php echo htmlspecialchars($venue['img']); ?>">
                                                <img src="../<?php echo htmlspecialchars($venue['img']); ?>" alt="Venue Image" style="max-width: 100px; max-height: 100px;">
                                                <input type="file" name="venues_list_file[<?php echo $index; ?>]" accept="image/*">
                                            </div>
                                            <div class="form-group">
                                                <label>Title:</label>
                                                <input type="text" class="form-control" name="venues_list[<?php echo $index; ?>][title]" value="<?php echo htmlspecialchars($venue['title']); ?>">
                                            </div>
                                            <div class="form-group">
                                                <label>Description:</label>
                                                <textarea class="form-control" name="venues_list[<?php echo $index; ?>][desc]" rows="3"><?php echo htmlspecialchars($venue['desc']); ?></textarea>
                                            </div>
                                            <div class="form-group">
                                                <label>Modal Content:</label>
                                                <textarea class="form-control" name="venues_list[<?php echo $index; ?>][modal_content]" rows="3"><?php echo htmlspecialchars($venue['modal_content']); ?></textarea>
                                            </div>
                                            <button type="button" class="btn btn-danger btn-sm remove-venue">Remove Venue</button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button type="button" class="btn btn-success btn-sm" id="add_venue">Add New Venue</button>
                            <hr>
                            <button type="submit" class="btn btn-primary">Save Venues Content</button>
                        </form>
                    </div>

                    <!-- Gallery Tab Content -->
                    <div class="tab-pane fade" id="gallery" role="tabpanel" aria-labelledby="gallery-tab">
                        <br>
                        <h3>Gallery Content Management</h3>
                        <form method="POST" action="" enctype="multipart/form-data">
                            <input type="hidden" name="section" value="gallery">

                            <h4>Add New Gallery Image</h4>
                            <div class="form-group">
                                <label for="new_gallery_image">Image File:</label>
                                <input type="file" class="form-control" id="new_gallery_image" name="new_gallery_image" accept="image/*">
                            </div>
                            <div class="form-group">
                                <label for="new_gallery_caption">Caption:</label>
                                <input type="text" class="form-control" id="new_gallery_caption" name="new_gallery_caption" placeholder="Enter image caption">
                            </div>
                            <div class="form-group">
                                <label for="new_gallery_category">Category:</label>
                                <input type="text" class="form-control" id="new_gallery_category" name="new_gallery_category" placeholder="Enter image category (e.g., event, garden)">
                            </div>
                            <button type="submit" class="btn btn-success">Upload New Image</button>
                            <hr>

                            <h4>Existing Gallery Images</h4>
                            <div id="gallery_images_container">
                                <?php foreach ($content_data['gallery']['images'] as $index => $image): ?>
                                    <div class="panel panel-default gallery-image-item" id="gallery-image-<?php echo $index; ?>">
                                        <div class="panel-body">
                                            <div class="form-group">
                                                <label>Image:</label>
                                                <input type="hidden" name="gallery_images[<?php echo $index; ?>][filename]" value="<?php echo htmlspecialchars($image['filename']); ?>">
                                                <img src="../<?php echo htmlspecialchars($content_data['gallery']['images_dir'] . $image['filename']); ?>" alt="Gallery Image" style="max-width: 100px; max-height: 100px;">
                                            </div>
                                            <div class="form-group">
                                                <label>Caption:</label>
                                                <input type="text" class="form-control" name="gallery_images[<?php echo $index; ?>][caption]" value="<?php echo htmlspecialchars($image['caption']); ?>">
                                            </div>
                                            <div class="form-group">
                                                <label>Category:</label>
                                                <input type="text" class="form-control" name="gallery_images[<?php echo $index; ?>][category]" value="<?php echo htmlspecialchars($image['category']); ?>">
                                            </div>
                                            <button type="button" class="btn btn-danger btn-sm remove-gallery-image" data-filename="<?php echo htmlspecialchars($image['filename']); ?>">Remove Image</button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <hr>
                            <button type="submit" class="btn btn-primary">Save Gallery Changes</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="../Js/jquery.js"></script>
    <script src="../Js/bootstrap.js"></script>
    <script>
        $(function () {
            $('#contentTabs a').on('click', function (e) {
                e.preventDefault();
                $(this).tab('show');
            });

            // Function to update indices of elements
            function updateIndices($container, namePrefix, itemClass) {
                $container.children(itemClass).each(function(index) {
                    $(this).attr('id', namePrefix + '-' + index);
                    $(this).find('[name^="' + namePrefix + '"]').each(function() {
                        var currentName = $(this).attr('name');
                        var newName = currentName.replace(/\[\d+\]/, '[' + index + ']');
                        $(this).attr('name', newName);
                    });
                    $(this).find('label').text(namePrefix.charAt(0).toUpperCase() + namePrefix.slice(1) + ' ' + (index + 1));
                });
            }

            // Home Slides
            var slideIndex = <?php echo count($content_data['home']['slides']); ?>;
            $('#add_slide').on('click', function() {
                var newSlide = `
                    <div class="form-group slide-item" id="slide-${slideIndex}">
                        <label>Slide ${slideIndex + 1}</label>
                        <input type="text" class="form-control" name="home_slides[${slideIndex}][text]" placeholder="Slide Text">
                        <input type="hidden" name="home_slides[${slideIndex}][image]" value="">
                        <input type="file" name="home_slides_file[${slideIndex}]" accept="image/*">
                        <button type="button" class="btn btn-danger btn-sm remove-slide">Remove</button>
                    </div>
                `;
                $('#home_slides_container').append(newSlide);
                slideIndex++;
            });
            $(document).on('click', '.remove-slide', function() {
                $(this).closest('.slide-item').remove();
                slideIndex--;
                updateIndices($('#home_slides_container'), 'home_slides', '.slide-item');
            });

            // Home Offers
            var offerIndex = <?php echo count($content_data['home']['offers']); ?>;
            $('#add_offer').on('click', function() {
                var newOffer = `
                    <div class="form-group offer-item" id="offer-${offerIndex}">
                        <label>Offer ${offerIndex + 1}</label>
                        <input type="hidden" name="home_offers[${offerIndex}][image]" value="">
                        <input type="file" name="home_offers_file[${offerIndex}]" accept="image/*">
                        <button type="button" class="btn btn-danger btn-sm remove-offer">Remove</button>
                    </div>
                `;
                $('#home_offers_container').append(newOffer);
                offerIndex++;
            });
            $(document).on('click', '.remove-offer', function() {
                $(this).closest('.offer-item').remove();
                offerIndex--;
                updateIndices($('#home_offers_container'), 'home_offers', '.offer-item');
            });

            // Home Services
            var serviceIndex = <?php echo count($content_data['home']['services']); ?>;
            $('#add_service').on('click', function() {
                var newService = `
                    <div class="form-group service-item" id="service-${serviceIndex}">
                        <label>Service ${serviceIndex + 1}</label>
                        <input type="text" class="form-control" name="home_services[${serviceIndex}][title]" placeholder="Service Title">
                        <input type="hidden" name="home_services[${serviceIndex}][image]" value="">
                        <input type="file" name="home_services_file[${serviceIndex}]" accept="image/*">
                        <button type="button" class="btn btn-danger btn-sm remove-service">Remove</button>
                    </div>
                `;
                $('#home_services_container').append(newService);
                serviceIndex++;
            });
            $(document).on('click', '.remove-service', function() {
                $(this).closest('.service-item').remove();
                serviceIndex--;
                updateIndices($('#home_services_container'), 'home_services', '.service-item');
            });

            // Home Affiliates
            var affiliateIndex = <?php echo count($content_data['home']['affiliates']); ?>;
            $('#add_affiliate').on('click', function() {
                var newAffiliate = `
                    <div class="form-group affiliate-item" id="affiliate-${affiliateIndex}">
                        <label>Affiliate ${affiliateIndex + 1}</label>
                        <input type="text" class="form-control" name="home_affiliates[${affiliateIndex}][title]" placeholder="Affiliate Title">
                        <input type="hidden" name="home_affiliates[${affiliateIndex}][image]" value="">
                        <input type="file" name="home_affiliates_file[${affiliateIndex}]" accept="image/*">
                        <input type="text" class="form-control" name="home_affiliates[${affiliateIndex}][modal_id]" placeholder="Modal ID">
                        <button type="button" class="btn btn-danger btn-sm remove-affiliate">Remove</button>
                    </div>
                `;
                $('#home_affiliates_container').append(newAffiliate);
                affiliateIndex++;
            });
            $(document).on('click', '.remove-affiliate', function() {
                $(this).closest('.affiliate-item').remove();
                affiliateIndex--;
                updateIndices($('#home_affiliates_container'), 'home_affiliates', '.affiliate-item');
            });

            // Home Affiliate Modals
            var modalCounter = 0; // To generate unique modal IDs
            $('#add_affiliate_modal').on('click', function() {
                var newModalId = 'newModal' + modalCounter++;
                var newModal = `
                    <div class="form-group affiliate-modal-item" id="affiliate-modal-${newModalId}">
                        <label>Modal ID: ${newModalId}</label>
                        <input type="text" class="form-control" name="home_affiliate_modals[${newModalId}][title]" placeholder="Modal Title">
                        <h5>Content for ${newModalId}</h5>
                        <div class="modal-content-items-container">
                            <div class="form-group modal-content-item">
                                <input type="text" class="form-control" name="home_affiliate_modals[${newModalId}][content][0][name]" placeholder="Name">
                                <input type="text" class="form-control" name="home_affiliate_modals[${newModalId}][content][0][facebook]" placeholder="Facebook URL">
                                <input type="text" class="form-control" name="home_affiliate_modals[${newModalId}][content][0][contacts]" placeholder="Contacts (comma-separated)">
                                <button type="button" class="btn btn-danger btn-sm remove-modal-content-item">Remove Item</button>
                            </div>
                        </div>
                        <button type="button" class="btn btn-success btn-sm add-modal-content-item" data-modal-id="${newModalId}">Add Item to Modal</button>
                        <button type="button" class="btn btn-danger btn-sm remove-affiliate-modal">Remove Modal</button>
                    </div>
                `;
                $('#home_affiliate_modals_container').append(newModal);
            });

            $(document).on('click', '.remove-affiliate-modal', function() {
                $(this).closest('.affiliate-modal-item').remove();
            });

            $(document).on('click', '.add-modal-content-item', function() {
                var modalId = $(this).data('modal-id');
                var $container = $(this).prev('.modal-content-items-container');
                var itemIndex = $container.children('.modal-content-item').length;
                var newItem = `
                    <div class="form-group modal-content-item">
                        <input type="text" class="form-control" name="home_affiliate_modals[${modalId}][content][${itemIndex}][name]" placeholder="Name">
                        <input type="text" class="form-control" name="home_affiliate_modals[${modalId}][content][${itemIndex}][facebook]" placeholder="Facebook URL">
                        <input type="text" class="form-control" name="home_affiliate_modals[${modalId}][content][${itemIndex}][contacts]" placeholder="Contacts (comma-separated)">
                        <button type="button" class="btn btn-danger btn-sm remove-modal-content-item">Remove Item</button>
                    </div>
                `;
                $container.append(newItem);
            });

            $(document).on('click', '.remove-modal-content-item', function() {
                $(this).closest('.modal-content-item').remove();
                // Reindex items within the specific modal content container
                var $container = $(this).closest('.modal-content-items-container');
                var modalId = $(this).closest('.affiliate-modal-item').attr('id').replace('affiliate-modal-', '');
                $container.children('.modal-content-item').each(function(index) {
                    $(this).find('[name^="home_affiliate_modals[' + modalId + '][content]"]').each(function() {
                        var currentName = $(this).attr('name');
                        var newName = currentName.replace(/\[\d+\]/, '[' + index + ']');
                        $(this).attr('name', newName);
                    });
                });
            });

            // Rooms
            var roomIndex = <?php echo count($content_data['rooms']['list']); ?>;
            $('#add_room').on('click', function() {
                var newRoom = `
                    <div class="panel panel-default room-item" id="room-${roomIndex}">
                        <div class="panel-heading">Room ${roomIndex + 1}</div>
                        <div class="panel-body">
                            <div class="form-group">
                                <label>Current Image:</label>
                                <input type="hidden" name="rooms_list[${roomIndex}][img]" value="">
                                <input type="file" name="rooms_list_file[${roomIndex}]" accept="image/*">
                            </div>
                            <div class="form-group">
                                <label>Title:</label>
                                <input type="text" class="form-control" name="rooms_list[${roomIndex}][title]">
                            </div>
                            <div class="form-group">
                                <label>Description:</label>
                                <textarea class="form-control" name="rooms_list[${roomIndex}][desc]" rows="3"></textarea>
                            </div>
                            <div class="form-group">
                                <label>Features (comma-separated):</label>
                                <input type="text" class="form-control" name="rooms_list[${roomIndex}][features]">
                            </div>
                            <div class="form-group">
                                <label>Price:</label>
                                <input type="text" class="form-control" name="rooms_list[${roomIndex}][price]">
                            </div>
                            <button type="button" class="btn btn-danger btn-sm remove-room">Remove Room</button>
                        </div>
                    </div>
                `;
                $('#rooms_list_container').append(newRoom);
                roomIndex++;
            });

            $(document).on('click', '.remove-room', function() {
                $(this).closest('.room-item').remove();
                roomIndex--;
                updateIndices($('#rooms_list_container'), 'rooms_list', '.room-item');
            });

            // Venues
            var venueIndex = <?php echo count($content_data['venues']['list']); ?>;
            $('#add_venue').on('click', function() {
                var newVenue = `
                    <div class="panel panel-default venue-item" id="venue-${venueIndex}">
                        <div class="panel-heading">Venue ${venueIndex + 1}</div>
                        <div class="panel-body">
                            <div class="form-group">
                                <label>Current Image:</label>
                                <input type="hidden" name="venues_list[${venueIndex}][img]" value="">
                                <input type="file" name="venues_list_file[${venueIndex}]" accept="image/*">
                            </div>
                            <div class="form-group">
                                <label>Title:</label>
                                <input type="text" class="form-control" name="venues_list[${venueIndex}][title]">
                            </div>
                            <div class="form-group">
                                <label>Description:</label>
                                <textarea class="form-control" name="venues_list[${venueIndex}][desc]" rows="3"></textarea>
                            </div>
                            <div class="form-group">
                                <label>Modal Content:</label>
                                <textarea class="form-control" name="venues_list[${venueIndex}][modal_content]" rows="3"></textarea>
                            </div>
                            <button type="button" class="btn btn-danger btn-sm remove-venue">Remove Venue</button>
                        </div>
                    </div>
                `;
                $('#venues_list_container').append(newVenue);
                venueIndex++;
            });

            $(document).on('click', '.remove-venue', function() {
                $(this).closest('.venue-item').remove();
                venueIndex--;
                updateIndices($('#venues_list_container'), 'venues_list', '.venue-item');
            });

            // Gallery
            $(document).on('click', '.remove-gallery-image', function() {
                if (confirm('Are you sure you want to remove this image? This action cannot be undone.')) {
                    $(this).closest('.gallery-image-item').remove();
                    // No need to update indices here, as the form submission will re-index
                }
            });
        });
    </script>
</body>
</html>