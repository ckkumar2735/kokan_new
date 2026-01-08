<?php
// sadguru_sahawaas.php


$amenities = [
    [
        "img" => "images/amenities/1.jpg",
        "title" => "Club House",
        "desc" => "Experience ultimate relaxation and entertainment with luxurious interiors and premium facilities."
    ],
    [
        "img" => "images/amenities/2.png",
        "title" => "Riverside Gazebo",
        "desc" => "Enjoy serene riverside moments surrounded by nature in a peaceful gazebo setting."
    ],
    [
        "img" => "images/amenities/3.jpg",
        "title" => "State-Of-Art Gymnasium",
        "desc" => "Modern fitness equipment to help you stay active and healthy every day."
    ],
    [
        "img" => "images/amenities/4.jpg",
        "title" => "Swimming Pool",
        "desc" => "Dive into crystal clear waters designed for relaxation and recreation."
    ],
    [
        "img" => "images/amenities/5.png",
        "title" => "Indoor Games",
        "desc" => "Enjoy indoor games like snooker and table tennis with friends and family."
    ],
    [
        "img" => "images/amenities/6.jpg",
        "title" => "Landscape Garden",
        "desc" => "Beautifully designed green spaces for peaceful walks and relaxation."
    ],
    [
        "img" => "images/amenities/7.png",
        "title" => "Mini Theatre",
        "desc" => "Private movie experience with premium seating and sound system."
    ],
    [
        "img" => "images/amenities/14.jpg",
        "title" => "Sports Zone",
        "desc" => "Outdoor sports facilities to keep you energetic and entertained."
    ]
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Nirvana Resort Residencies</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5.0.2 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #fff;
        }

        /* ================= Banner ================= */
        .banner-wrapper {
            padding: 40px 0 0;
        }

        .banner-image img {
            width: 100%;
            /* height: 440px; */
            height: 340px;

            object-fit: cover;
            border-radius: 6px;
        }

        /* ================= Overlap Section ================= */
        .content-overlap {
            /* margin-top: -130px !important; */
            padding-bottom: 70px;
            margin-top: -40px !important;

        }

        .total_box {
            background: #fff;
            /* padding: 55px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.08); */
        }

        .content-box {
            background: #fff;
            padding: 55px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.08);
            /* margin-top: 150px; */
        }

        /* ================= Text ================= */
        .location {
            color: #c0392b;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .page-title {
            font-size: 34px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 25px;
        }

        .content-text {
            font-size: 15px;
            line-height: 1.9;
            color: #555;
            margin-bottom: 18px;
        }

        /* ================= Form Card ================= */
        .form-card {
            border: 1px solid #ddd;
            padding: 28px;
            background: #fff;
        }

        .form-card h5 {
            font-weight: 600;
            margin-bottom: 22px;
            border-bottom: 2px solid #c0392b;
            display: inline-block;
            padding-bottom: 6px;
        }

        .form-control {
            border-radius: 0;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .submit-btn {
            width: 100%;
            padding: 11px;
            background: #000;
            color: #fff;
            border: none;
            font-size: 14px;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        .submit-btn:hover {
            background: #c0392b;
        }

        /* ================= Responsive ================= */
        @media (max-width: 991px) {
            .content-overlap {
                margin-top: -80px;
            }

            .content-box {
                padding: 35px;
            }
        }

        @media (max-width: 767px) {
            .banner-image img {
                height: 260px;
            }

            .content-overlap {
                margin-top: -50px;
            }

            .page-title {
                font-size: 26px;
            }
        }


        /* highlights start */


        .highlights-section {
            background: #eaeaea;
            margin-left: 40px;
            width: 95%;

            padding: 55px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.08);

            display: flex;
            justify-content: center;
            align-items: center;
        }



        /* ===== TITLE ===== */
        .highlights-title {
            text-align: center;
            margin-bottom: 70px;
        }

        .highlights-title span {
            font-family: 'Brush Script MT', cursive;
            color: #e11;
            font-size: 34px;
            display: block;
        }

        .highlights-title h2 {
            font-weight: 600;
            letter-spacing: 3px;
        }

        /* ===== CARD ===== */
        .highlight-box {
            background: #fff;
            padding: 45px 30px 50px;
            /* position: relative; */
            height: 100%;
        }

        .highlight-box::after {
            content: '';
            position: absolute;
            right: 20px;
            top: 40px;
            width: 1px;
            height: 120px;
            background: #999;
        }

        /* ===== ICON ===== */
        .icon {
            text-align: center;
            margin-bottom: 20px;
        }

        .icon svg {
            width: 36px;
            height: 36px;
            stroke: #e11;
            fill: none;
            stroke-width: 2;
        }

        /* ===== TEXT ===== */
        .highlight-box h5 {
            text-align: center;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .highlight-box p {
            text-align: center;
            font-size: 14px;
            color: #555;
            line-height: 1.7;
        }

        /* ===== STAGGER EFFECT ===== */
        .mt-custom {
            margin-top: 50px;
        }

        /* ===== RESPONSIVE ===== */
        @media(max-width:991px) {
            .mt-custom {
                margin-top: 0;
            }

            .highlight-box::after {
                display: none;
            }
        }



        /* highlights end */



        /* Amentites start */

        .amenities {
            /* margin-top: 100px; */
            margin-left: 40px;
            width: 95%;

            padding: 55px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.08);

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .amenity-card img {
            height: 220px;
            object-fit: cover;
        }

        .amenity-card {
            transition: all 0.3s ease;
            border-radius: 8px;
        }

        .amenity-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        /* Amentites end */


        /* video start */


        .choice-title {
            font-family: serif;
            font-size: 28px;
            letter-spacing: 1px;
        }

        .location-title {
            font-family: serif;
            font-size: 22px;
            font-weight: 600;
        }

        .location-desc {
            font-size: 14px;
            line-height: 1.8;
            color: #333;
            text-align: justify;
        }

        .location-av {
            font-size: 14px;
            color: #000;
            text-decoration: underline;
        }

        .video-wrapper {
            position: relative;
            padding-bottom: 45%;
            height: 0;
            overflow: hidden;
        }

        .video-wrapper iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }


        /* video end */




        /* carousel_1 start */
        /* Parent height same rahe */
        .form-card {
            /* height: 420px; */
            perspective: 1200px;
            /* 👈 3D depth */
            height: 450px;

        }

        #propertyCarousel,
        #propertyCarousel .carousel-inner,
        #propertyCarousel .carousel-item {
            height: 100%;
        }

        #propertyCarousel img {
            /* height: 100%; */
                        height: 70%;

            object-fit: cover;
            border-radius: 10px;
            transition: transform 0.8s ease, opacity 0.8s ease;
        }

        /* Active slide */
        .carousel-item.active img {
            transform: translateZ(0) scale(1);
            opacity: 1;
            z-index: 2;
        }

        /* Next slide */
        .carousel-item-next img {
            transform: translateX(60px) rotateY(-25deg) scale(0.9);
            opacity: 0.6;
        }

        /* Previous slide */
        .carousel-item-prev img {
            transform: translateX(-60px) rotateY(25deg) scale(0.9);
            opacity: 0.6;
        }

        /* carousel_1 end */


        /* carousel_2 start */

        /* ===== GALLERY WRAPPER (Multiple Support) ===== */
        .gallery {
            margin: 60px 0;
        }

        /* ===== SCENE ===== */
        .scene {
            width: 320px;
            height: 320px;
            perspective: 1400px;
            margin: auto;
        }

        /* ===== CAROUSEL ===== */
        .carousel {
            width: 100%;
            height: 100%;
            position: relative;
            transform-style: preserve-3d;
        }

        /* ===== ITEMS ===== */
        .carousel figure {
            position: absolute;
            width: 240px;
            height: 160px;
            left: 40px;
            top: 80px;
            border-radius: 16px;
            overflow: hidden;
            background: #222;
            box-shadow: 0 25px 50px rgba(0, 0, 0, .45);
            cursor: pointer;
            transition: .4s;
        }

        /* Lazy blur */
        .carousel img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: blur(10px);
            transition: .6s ease;
        }

        .carousel img:not([src=""]) {
            filter: blur(0);
        }


        /* Hover zoom */
        .carousel figure:hover {
            transform: scale(1.08) translateZ(40px);
        }

        /* ===== FULLSCREEN MODAL ===== */
        .gallery-modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .92);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 100;
            touch-action: none;
        }

        .gallery-modal.active {
            display: flex;
        }

        .gallery-modal img {
            max-width: 90%;
            max-height: 90%;
            border-radius: 18px;
            transition: .3s ease;
        }

        /* ===== RESPONSIVE ===== */
        @media(max-width:600px) {
            .scene {
                width: 260px;
                height: 260px;
            }

            .carousel figure {
                width: 200px;
                height: 140px;
                left: 30px;
                top: 60px;
            }
        }

        /* carousel_2 end */
    </style>
</head>

<body>

    <!-- ================= Header (Optional) ================= -->
    <?php // include 'header.php'; ?>

    <!-- ================= Banner ================= -->
    <section class="banner-wrapper d-flex justify-content-center">
        <div class="container">
            <div class="banner-image">
                <img src="images/3d_view/1 (3).jpg" alt="Nirvana Resort Residencies">
            </div>
        </div>
    </section>

    <div class="container  total_box">
        <div class="row">

            <!-- ================= Content ================= -->
            <section class="content-overlap d-flex justify-content-center">
                <div class="container">
                    <div class="content-box">
                        <div class="row g-5">

                            <!-- Left Content -->
                            <div class="col-lg-7">
                                <div class="location">
                                    📍 J.B. Nagar, Andheri (East)| Wada
                                </div>

                                <h1 class="page-title">
                                    गावचीभावना, नियोजनबद्धघरआणिनिवांतआयुष्य — कोकणात.
                                </h1>

                                <p class="content-text">
                                    कोकणातस्वतःचंघर…
                                    जिथेसकाळशांतअसते,
                                    अंगणमोकळंअसतं
                                    आणिघरखरंच “आपलं” वाटतं.
                                    Chaitanya Sahawaas हाप्रोजेक्टखासत्यांच्यासाठीतयारकरण्यातआलाआहे,
                                    ज्यांनाफ्लॅटनाहीतरगावातलंस्वतंत्रघरहवंआहे.
                                    मुंबई–पुण्याच्याधावपळीतराहताना
                                    मनातकुठेतरीशांतगावाचंघर,
                                    मोठंअंगण, झाडं, मोकळाश्वास
                                    हीइच्छाप्रत्येकाचीचअसते.
                                    Guhagarच्यामध्यवर्तीपरिसरात,
                                    मार्गताम्हणेयासर्वातमोठ्याबाजारपेठेजवळून- हेदवीगणपतीकडेजाणाऱ्यामुख्यरस्त्यावर
                                    हाप्रोजेक्टवसलेलाआहे.
                                    इथे2500 sq.ft. पासून 6000 sq.ft. पर्यंतमोठे plots,
                                    त्यावर1/2/3 BHK चिरेबंदीबंगलो,
                                    आणिघराभोवतीभरपूर open space देण्यातआलीआहे.
                                    पाणी, लाईट, इंटरनेटसारख्यासर्वमूलभूतसुविधाउपलब्धअसल्यामुळे
                                    मुंबई–पुण्यातराहतअसतानाही
                                    इथलंघरसांभाळणंसोपं, सुरक्षितआणिकाळजीविरहितराहतं.

                                </p>

                                <!-- <p class="content-text">
                                    Each apartment for sale boasts exquisite craftsmanship and attention to
                                    detail, reflecting a perfect blend of sophistication and natural beauty.
                                    The amenities provided are nothing short of extraordinary, catering to
                                    every need and desire.
                                </p>

                                <p class="content-text">
                                    From indulgent spa facilities to state-of-the-art fitness centers, residents
                                    can enjoy a holistic and rejuvenating lifestyle surrounded by lush greenery
                                    and peaceful ambience.
                                </p> -->
                            </div>

                            <!-- Right Form -->
                            <!-- <div class="col-lg-5">
                                <div class="form-card">
                                    <h5>Schedule Site Visit</h5>

                                    <form method="post" action="submit-form.php">
                                        <input type="text" name="name" class="form-control" placeholder="Your Name"
                                            required>
                                        <input type="email" name="email" class="form-control"
                                            placeholder="Email Address" required>
                                        <input type="text" name="phone" class="form-control" placeholder="Phone Number"
                                            required>
                                        <textarea name="message" class="form-control" rows="4"
                                            placeholder="Your Message"></textarea>

                                        <button type="submit" class="submit-btn mt-2">
                                            SUBMIT
                                        </button>
                                    </form>
                                </div>
                            </div> -->

                            <!-- Carousel start-->

                            <div class="col-lg-5">
                                <div class="form-card">

                                    <h5>Property Gallery</h5>

                                    <div id="propertyCarousel" class="carousel slide" data-bs-ride="carousel"
                                        data-bs-interval="3000" data-bs-pause="false">

                                        <!-- Indicators -->
                                        <div class="carousel-indicators">
                                            <button type="button" data-bs-target="#propertyCarousel"
                                                data-bs-slide-to="0" class="active"></button>
                                            <button type="button" data-bs-target="#propertyCarousel"
                                                data-bs-slide-to="1"></button>
                                            <button type="button" data-bs-target="#propertyCarousel"
                                                data-bs-slide-to="2"></button>
                                        </div>

                                        <!-- Images -->
                                        <div class="carousel-inner">
                                            <div class="carousel-item active">
                                                <img src="images/3d_view/1 (1).jpg" class="d-block w-100" alt="Image 1">
                                            </div>
                                            <div class="carousel-item">
                                                <img src="images/3d_view/1 (2).jpg" class="d-block w-100" alt="Image 2">
                                            </div>
                                            <div class="carousel-item">
                                                <img src="images/3d_view/1 (3).jpg" class="d-block w-100" alt="Image 3">
                                            </div>
                                        </div>

                                        <!-- Controls -->
                                        <button class="carousel-control-prev" type="button"
                                            data-bs-target="#propertyCarousel" data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon"></span>
                                        </button>

                                        <button class="carousel-control-next" type="button"
                                            data-bs-target="#propertyCarousel" data-bs-slide="next">
                                            <span class="carousel-control-next-icon"></span>
                                        </button>

                                    </div>

                                </div>
                            </div>



                            <!-- Carousel END-->



                        </div>
                    </div>
                </div>
            </section>

            <!-- highlights  stsrt -->
            <section class="highlights-section d-flex justify-content-center">
                <div class="container">


                    <div class="highlights-title ">
                        <span>features</span>
                        <h2>HIGHLIGHTS</h2>
                    </div>

                    <div class="row g-5 align-items-start">

                        <!-- Card 1 -->
                        <div class="col-lg-3 col-md-6">
                            <div class="highlight-box">
                                <div class="icon">
                                    <!-- target icon -->
                                    <svg viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="10" />
                                        <circle cx="12" cy="12" r="4" />
                                    </svg>
                                </div>
                                <!-- <h5>Alag Lag Locations Par<br>Har Din Chutti</h5>
                                <p>
                                    By investing in a Nirvana property, you're not just limited to one location.
                                    With our MyNirvana Club
                                </p> -->

                                <ul>
                                    <li>Guhagarमधीलसर्वातमोठ्या Marg Tamhane बाजारपेठेजवळ</li>
                                    <li>Hedvi Ganpati Road वर prime location</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Card 2 (DOWN) -->
                        <!-- <div class="col-lg-3 col-md-6 mt-custom "> -->
                        <div class="col-lg-3 col-md-6 mt-custom ">

                            <div class="highlight-box mt-5">
                                <div class="icon">
                                    <!-- rupee -->
                                    <svg viewBox="0 0 24 24">
                                        <path d="M6 4h12M6 8h12M9 4c4 0 6 2 6 5s-2 5-6 5H6l8 6" />
                                    </svg>
                                </div>
                                <!-- <h5>Kamao Har Month Rent<br>Manaao Har Din Chutti</h5>
                                <p>
                                    Guarantee yourself a consistent monthly rental income
                                    with your Nirvana Second Home and free
                                </p> -->

                                <ul>
                                    <li>एकूणफक्त 35 Bungalows – Low Density Living</li>
                                    <li>1/2/3 BHK चिरेबंदीबंगलो</li>
                                    <li>Second Home + Retired Living साठीआदर्श</li>

                                </ul>

                            </div>
                        </div>

                        <!-- Card 3 -->
                        <div class="col-lg-3 col-md-6">
                            <div class="highlight-box">
                                <div class="icon">
                                    <!-- home -->
                                    <svg viewBox="0 0 24 24">
                                        <path d="M3 10L12 3l9 7" />
                                        <path d="M5 10v10h14V10" />
                                    </svg>
                                </div>
                                <!-- <h5>Maintenance Se<br>Har Din Chutti</h5>
                                <p>
                                    Rely on our in-house property management team for your
                                    Nirvana Second Home, and let go of all your property
                                </p> -->
                                <ul>
                                    <li>Plot Size: 2500 sq.ft. ते 6000 sq.ft.</li>
                                    <li>मोठी open space आणि garden area</li>
                                </ul>

                            </div>
                        </div>

                        <!-- Card 4 (DOWN) -->
                        <div class="col-lg-3 col-md-6 mt-custom">
                            <div class="highlight-box mt-5">
                                <div class="icon">
                                    <!-- calendar -->
                                    <svg viewBox="0 0 24 24">
                                        <rect x="3" y="5" width="18" height="16" />
                                        <line x1="3" y1="9" x2="21" y2="9" />
                                        <line x1="8" y1="3" x2="8" y2="7" />
                                        <line x1="16" y1="3" x2="16" y2="7" />
                                    </svg>
                                </div>
                                <!-- <h5>Under Construction &<br>Ready to Move Units </h5>
                                <p>
                                    Experience the joy of immediate possession with ready-to-move-in
                                    properties and plan your investment
                                </p> -->

                                <ul>
                                    <li>झाडंलावण्यासाठीभरपूरजागा (Plantation provided)</li>
                                    <li>PURE HOME Concept आधारितनियोजन</li>
                                    <li>Mumbai–Pune buyers साठी perfect village retreat</li>
                                </ul>
                            </div>
                        </div>


                    </div>
                </div>
            </section>


            <!-- hightlights  end  -->

            <!-- Amenities start -->

            <section class="py-5 bg-light mt-5 amenities">
                <div class="container">
                    <h2 class="text-center mb-5 fw-bold">AMENITIES</h2>

                    <div class="row g-4">
                        <?php foreach ($amenities as $item) { ?>
                            <div class="col-lg-3 col-md-6 col-sm-12">
                                <div class="card h-100 border-0 shadow-sm amenity-card">
                                    <img src="<?php echo $item['img']; ?>" class="card-img-top"
                                        alt="<?php echo $item['title']; ?>">
                                    <div class="card-body text-center">
                                        <h5 class="fw-semibold"><?php echo $item['title']; ?></h5>
                                        <p class="text-muted small"><?php echo $item['desc']; ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </section>

            <!-- Amenities end -->


            <!-- video start -->
            <section class="py-5">
                <div class="container">

                    <!-- Heading -->
                    <div class="text-center mb-4">
                        <h2 class="choice-title">गावासारखंवाटणारंतुमचंभविष्याचंघर — Chaitanya Sahawaas Walkthrough </h2>
                    </div>

                    <!-- Location Name -->
                    <!-- <div class="mb-3">
                        <h4 class="location-title"> मोठंघर, मोकळीजागाआणि PURE HOME experience — Guhagar</h4>
                    </div> -->

                    <!-- Description -->
                    <!-- <div class="mb-3">
            <p class="location-desc">
                The emerging Real estate destination Khopoli, a small town situated in the Raigad district
                of Maharashtra, is emerging as one of the most sought-after real estate destinations in the
                state. Located on the Mumbai-Pune expressway, Khopoli is just a 90-minute drive from Mumbai,
                making it an attractive location for investors and homebuyers. Nestled amidst the scenic
                beauty of the Sahyadri Mountains and blessed with abundant greenery, Khopoli exudes a serene
                and tranquil aura that touches the hearts of all who visit.
            </p>
        </div> -->

                    <!-- Location AV -->
                    <!-- <div class="mb-4">
            <a href="#" class="location-av">Location AV</a>
        </div> -->

                    <!-- Video -->
                    <div class="video-wrapper mb-4">
                        <!-- <iframe src="https://www.youtube.com/embed/YOUR_VIDEO_ID" title="Location Video" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen>
                        </iframe> -->

                        <!-- <iframe src="https://www.youtube.com/embed/P6PRNdX81AQ?si=ijTxD_jCe-aZSYB6"
                            title="YouTube video player" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe> -->


                        <iframe src="https://www.youtube.com/embed/bors36p1FCU?si=2V_4y5DmfuBA7HTd"
                            title="YouTube video player" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>

                    <!-- Button -->
                    <!-- <div class="text-center">
            <a href="#" class="btn btn-dark px-4 py-2">Get Location</a>
        </div> -->

                </div>
            </section>

            <section class="mb-5">
                <div>
                    <h1 class="text-center">Chaitanya Sahawaas by Gadre Signature Properties —</h1>
                    <p class="text-center">गुहागरमध्येमार्गताम्हणे बाजार पेठे जवळ, हेदवीगणपतीमार्गावरविकसितहोत असलेला
                        35 Bungalows चा PURE HOME Concept आधारितप्रोजेक्ट
                    </p>


                    <div class="gallery">
                        <div class="scene">
                            <div class="carousel">
                                <figure> <img src="images/3d_view/1.jpg"></figure>
                                <figure> <img src="images/3d_view/2.jpg"></figure>
                                <figure><img src="images/3d_view/3.jpg"></figure>
                                <figure><img src="images/3d_view/4.jpg"></figure>
                                <figure><img src="images/3d_view/5.jpg"></figure>
                                <figure><img src="images/3d_view/6.jpg"></figure>
                                <figure><img src="images/3d_view/7.jpg"></figure>
                                <figure><img src="images/3d_view/8.jpg"></figure>
                            </div>
                        </div>
                    </div>

                    <!-- POPUP MODAL -->
                    <div class="gallery-modal" id="galleryModal">
                        <img id="galleryModalImg" alt="">
                    </div>
                </div>

            </section>

            <!-- video start -->


        </div>
    </div>



    <!-- ================= Footer (Optional) ================= -->
    <?php include 'footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- carasoul_2 start -->

    <script>
        document.querySelectorAll('.carousel').forEach(initGallery);

        function initGallery(carousel) {
            const figures = carousel.querySelectorAll('figure');
            let angle = 0, velocity = 0, radius = 420;
            let paused = false, isDown = false, startX;

            function position() {
                const deg = 360 / figures.length;
                figures.forEach((fig, i) => {
                    fig.style.transform = `rotateY(${deg * i}deg) translateZ(${radius}px)`;
                });
            }
            position();

            function animate() {
                if (!paused) {
                    angle += 0.15 + velocity;
                    velocity *= 0.95;
                    carousel.style.transform = `rotateY(${angle}deg)`;
                }
                requestAnimationFrame(animate);
            }
            animate();

            carousel.onmouseenter = () => paused = true;
            carousel.onmouseleave = () => paused = false;

            carousel.onmousedown = e => {
                isDown = true;
                startX = e.clientX;
            };
            window.onmouseup = () => isDown = false;
            window.onmousemove = e => {
                if (!isDown) return;
                velocity = (e.clientX - startX) * 0.02;
                startX = e.clientX;
            };

            carousel.ontouchstart = e => startX = e.touches[0].clientX;
            carousel.ontouchmove = e => {
                velocity = (e.touches[0].clientX - startX) * 0.02;
                startX = e.touches[0].clientX;
            };

            window.addEventListener('wheel', e => {
                radius += e.deltaY * 0.3;
                radius = Math.max(280, Math.min(650, radius));
                position();
            });

            /* ✅ MODAL OPEN FIX */
            figures.forEach(fig => {
                fig.addEventListener('click', () => {
                    const img = fig.querySelector('img');
                    modalImg.src = img.src;
                    modal.classList.add('active');
                });
            });
        }
        const modal = document.getElementById('galleryModal');
        const modalImg = document.getElementById('galleryModalImg');

        let scale = 1;

        modal.addEventListener('touchmove', e => {
            if (e.touches.length === 2) {
                scale = Math.min(3, scale + 0.02);
                modalImg.style.transform = `scale(${scale})`;
            }
        });

        modal.onclick = () => {
            modal.classList.remove('active');
            modalImg.style.transform = 'scale(1)';
            scale = 1;
        };
    </script>


    <!-- carasoul_2 END -->


</body>

</html>