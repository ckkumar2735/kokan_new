<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>कोकणवंत व्हा</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/revoulation.css">
    <link rel="stylesheet" href="css/plugins.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/custom.css">
    <link rel="stylesheet" href="custom.css">
    <link rel="stylesheet" href="./new.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Pacifico&family=Dancing+Script:wght@400;600&family=Playfair+Display:wght@400;600&family=Poppins:wght@300;400;500&display=swap"
        rel="stylesheet">
    <style>
        /* hello namste text */

        .section-wrapper {
            text-align: center;
            padding: 60px 20px;
        }

        .hello-text {
            /* font-family: 'Pacifico', cursive; */
            font-family: 'Dancing Script', cursive;

            color: #E50010;
            font-size: 48px;
            margin-bottom: 10px;
            text-align: center !important;
            display: block !important;
            margin-top: 0 !important;
            margin-bottom: 1% !important;
            /* font-size: 2rem !important; */
            line-height: 43px !important;
        }

        .body-text {
            font-family: 'Poppins', sans-serif;
            font-size: 17px;
            color: #444;
            line-height: 1.6;
            max-width: 650px;
            margin: 0 auto 40px auto;

        }

        .experience-text {
            font-family: 'Dancing Script', cursive;
            font-size: 32px;
            color: #9a9a9a;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }

        .second-homes {
            /* font-family: 'Playfair Display', serif; */
            font-family: 'Playfair Display', serif;
            /* font-size: 42px; */
            font-size: 42px;
            line-height: 40PX;
            font-weight: 600;
            /* letter-spacing: 3px; */
            color: #000;
            font-weight: 700;
        }

        /* end hello namste text */


        body {
            padding-top: 80px;
            /* fixed navbar overlap avoid */
        }

        /* .property-card {
            width: 100%;
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .property-card:hover {
            transform: translateY(-4px);
        }

        .card-img img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
        } */

        /* Text Section */
        /* .card-content {
            padding: 18px;
            position: relative;
            transition: all 0.35s ease;
        }

        .property-card:hover .card-content {
            transform: translateY(-10px);
        }

        .hover-extra {
            text-align: center;
            margin-top: 10px;
            opacity: 0;
            transform: translateY(15px);
            transition: all 0.35s ease;
        }

        .property-card:hover .hover-extra {
            opacity: 1;
            transform: translateY(0);
        }

        .hover-extra .line {
            width: 0;
            height: 2px;
            background: #666;
            margin: 5px auto 8px;
            transition: width 0.35s ease;
        }

        .property-card:hover .hover-extra .line {
            width: 60%;
        } */



        /* card  start */

        .pro-content h4 {
            color: #ffffff;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.6);
            font-weight: bold;
        }


        .pro-card {
            position: relative;
            height: 420px;
            border-radius: 22px;
            overflow: hidden;
            background: #000;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.25);
            transition: all 0.45s ease;
        }

        .pro-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 1s ease;
        }

        /* Premium Gradient Overlay */
        .pro-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg,
                    rgba(0, 0, 0, 0.15),
                    rgba(0, 0, 0, 0.85));
            opacity: 0.85;
        }

        /* Glass Content */
        .pro-content {
            position: absolute;
            bottom: 0;
            padding: 26px;
            width: 100%;
            backdrop-filter: blur(8px);
            background: linear-gradient(to top,
                    rgba(0, 0, 0, 0.55),
                    rgba(0, 0, 0, 0.05));
            transform: translateY(45%);
            transition: transform 0.45s ease;
            color: #fff;
        }

        .tag {
            display: inline-block;
            padding: 4px 12px;
            font-size: 12px;
            border-radius: 30px;
            background: linear-gradient(135deg, #ff9f1c, #ffbf69);
            color: #000;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .pro-content h4 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .pro-content h6 {
            font-size: 14px;
            opacity: 0.9;
        }

        .pro-content p {
            font-size: 14px;
            margin: 12px 0 18px;
            opacity: 0.9;
        }

        /* Button */
        .pro-btn {
            display: inline-block;
            padding: 10px 22px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            color: #000;
            background: #fff;
            transition: all 0.35s ease;
        }


        .pro-btn:hover {
            background: #ff9f1c;
            color: #000;
        }

        /* Hover Magic */
        .pro-card:hover img {
            transform: scale(1.15);
        }

        .pro-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.35);
        }

        .pro-card:hover .pro-content {
            transform: translateY(0);
        }


        /* card  end */


        .explore {
            font-size: 13px;
            letter-spacing: 1px;
            font-weight: 600;
            color: #333;
        }


        /* POP UP FORM STYLE */


        .enquiry-card {
            max-width: 480px;
            margin: 40px auto;
            padding: 30px;
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }


        .enquiry-title {
            text-align: center;
            font-weight: 700;
            color: #F27E00;
            margin-bottom: 25px;
        }


        .enquiry-card label {
            color: #F27E00;
            font-weight: 600;
        }


        .enquiry-card input,
        .enquiry-card select {
            border-radius: 8px;
            padding: 10px;
        }


        .enquiry-card button {
            background-color: #F27E00;
            border: none;
            padding: 12px;
            font-size: 16px;
            border-radius: 8px;
            transition: 0.3s;
            font-weight: 600;
        }


        .enquiry-card button:hover {
            background-color: #d96f00;
        }











        .video-responsive {
            position: relative;
            padding-bottom: 56.25%;
            /* 16:9 aspect ratio */
            height: 0;
            overflow: hidden;
            max-width: 100%;
            background: #000;
        }

        .video-responsive iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }



        .whatsapp_float {
            position: fixed;
            bottom: 40px;
            left: 20px;
            background-color: #25D366;
            color: white;
            border-radius: 50%;
            padding: 15px;
            font-size: 24px;
            z-index: 100;
            text-align: center;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
        }

        .whatsapp_float:hover {
            background-color: #128C7E;
        }

        /* Ensure the modal body is centered and has a fixed size */
        .ck_body {
            max-width: 600px;
            /* Set your desired width */
            max-height: 500px;
            /* Set your desired height */
            margin: 0 auto;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        /* Ensure images scale properly within the carousel */
        .carousel-image1 {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* Position the close button at the top-right corner */
        .modal-header .btn-close1 {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 10;
        }




        .gallery img {
            width: 100%;
            height: auto;
            cursor: pointer;
        }

        .carousel-item img.larger-img {
            max-height: calc(95vh - 3rem);
            object-fit: contain;
        }

        .logo {
            max-width: 100%;
            height: auto;
        }

        /* Hide the image on devices larger than mobile */
        .logo1 {
            display: none;
        }

        /* Show the image only on mobile devices */
        @media (max-width: 767px) {
            .logo1 {
                display: block;
            }
        }

        .navbar-nav .nav-link {
            color: #F27E00 !important;
            /* Updated color */
            transition: color 0.3s ease-in-out, background-color 0.3s ease-in-out;
        }

        .navbar-nav .nav-link:hover {
            color: #D97B00 !important;
            /* Darker shade on hover */
            background-color: rgba(0, 0, 0, 0.1);
        }

        .navbar-nav .nav-link.active {
            color: #D97B00 !important;
            /* Darker shade for active link */
            font-weight: bold;
        }

        .navbar-nav .nav-item {
            margin: 0 15px;
            /* Adjust the margin as needed */
        }





        .image-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
        }

        .grid-item {
            width: 23%;
        }

        .grid-item img {
            width: 100%;
            height: auto;
            cursor: pointer;
        }









        .carousel {
            position: relative;
            width: 100%;
            overflow: hidden;
        }

        .carousel-inner {
            display: flex;
            transition: transform 0.5s ease;
        }

        .carousel-item {
            min-width: 100%;
        }

        .carousel-item img {
            width: 100%;
            height: auto;
        }

        .prev,
        .next {
            cursor: pointer;
            position: absolute;
            top: 50%;
            width: auto;
            padding: 16px;
            margin-top: -22px;
            color: white;
            font-weight: bold;
            font-size: 18px;
            border-radius: 0 3px 3px 0;
            user-select: none;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .next {
            right: 0;
            border-radius: 3px 0 0 3px;
        }




        @media (max-width: 768px) {


            .modal-dialog {
                max-width: 95%;
                max-height: 50px;
            }

            .modal-content {
                height: 47vh;
                overflow-y: none;
            }

            .abcd {
                height: 70vh;
            }

            .modal-header {
                display: flex;
                justify-content: center;
                align-items: center;
                text-align: center;
            }

            .modal-title {
                margin-bottom: 0;
            }
        }
    </style>
</head>

<body class="template-color-23 template-font-7 CerebriSans-font">

    <div id="wrapper" class="wrapper">
        <!-- pop start -->
        <section>

            <!-- Enquiry Popup Modal -->
            <div class="modal fade" id="enquiryModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content p-2">

                        <div class="modal-header">
                            <!-- <h5 class="modal-title  enquiry-title">Enquiry Form</h5> -->

                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            <!-- <form method="POST"> -->
                            <div class="enquiry-card">


                                <h1 class="enquiry-title">Enquiry Form</h1>


                                <form method="POST" action="send_enquiry.php">
                                    <div class="mb-3">
                                        <label class="form-label">Name</label>
                                        <input type="text" name="name" class="form-control" required>
                                    </div>


                                    <div class="mb-3">
                                        <label class="form-label">Mobile Number</label>
                                        <input type="text" name="mobile" class="form-control" required>
                                    </div>


                                    <div class="mb-3">
                                        <label class="form-label">Project of Interest</label>
                                        <select name="project" class="form-select" required>
                                            <option value="">Select Project</option>
                                            <option value="Ratnagiri">Sadguru Sahawaas – Ratnagiri</option>
                                            <option value="Guhagar">Chaitanya Sahawaas – Guhagar</option>
                                            <option value="Dapoli">Dapoli – Dapoli</option>
                                        </select>
                                    </div>


                                    <button type="submit" name="submit" class="w-100">Submit</button>
                                </form>
                            </div>



                        </div>

                    </div>
                </div>
            </div>


        </section>



        <nav class="navbar navbar-expand-lg navbar-light bg-light page_nav fixed-top shadow-sm">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php">
                    <img src="images/new img/Gadre Signature Properties logo.png" class="logo" alt="कोकणवंत व्हा Logo"
                        title="कोकणवंत व्हा Logo" height="50px" width="100px">
                </a>
                <img src="images/kokanvant-logo.png" class="logo1" alt="कोकणवंत व्हा Logo" height="50px" width="100px">

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Centered Navbar links -->
                <div class="collapse navbar-collapse justify-content-end " id="navbarNav">

                    <ul class="navbar-nav mb-2 mb-lg-0 mainmenu ">
                        <li class="nav-item">
                            <a class="nav-link  lavel-1" aria-current="page" href="#section-1">आमच्याबद्दल</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link lavel-1" href="#section-2">निवडा तुमच्या आवडीचा पर्याय</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link lavel-1" href="#section-3">कोकणात घर शोधताय का?</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link lavel-1" href="#section-4">सहयोगातून समृद्धी कडे</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link lavel-1" href="#section-5">अभिप्राय</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>



        <div class="fix-social">
            <div class="social-share social--transparent text-white">
                <a href="tel:919833947539"><i class="fa fa-phone"></i></a>
                <a href="#"><i class="fa fa-share-alt"></i></a>
            </div>
        </div>



        <div class="brook-hero-nav-slider-area">
            <div class="brook-element-carousel slick-arrow-center slick-arrow-rounded lr-0" data-slick-options='{ 
            "slidesToShow": 1, 
            "slidesToScroll": 1, 
            "arrows": false, 
            "autoplay": true,
            "infinite": true,
            "dots": true,
            "prevArrow": {"buttonClass": "slick-btn slick-prev", "iconClass": "ion ion-ios-arrow-back" },
            "nextArrow": {"buttonClass": "slick-btn slick-next", "iconClass": "ion ion-ios-arrow-forward" }
        }'>
                <div class="hero-item bg-image" style="background-image: url('images/kokan-ban-1.jpg');">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <div class="hero-content-3 center">
                                    <img src="images/kokanvant-logo.png" class="logo" alt="कोकणवंत व्हा Logo"
                                        title="कोकणवंत व्हा Logo" style="display: none;" कोकणवंत व्हा !>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hero-item bg-image" style="background-image: url('images/kokan-ban-2.jpg');">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <div class="hero-content-3 center" style="display: none;">
                                    <h3>प्रत्येक कोकण प्रेमी व्यक्तीला त्याच्या स्वप्नातलं <br> स्वतःच हक्काच घर
                                        देण्याचा ' गृह संकल्प ' </h3>
                                    <!--  <a class="brook-btn btn-sd-size space-between btn-essential btn" href="#">Learn More</a> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hero-item bg-image" style="background-image: url('images/kokan-ban-3.jpg');">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <div class="hero-content-3 center" style="display: none;">
                                    <h3>या, स्वाभिमानाचा झेंडा हाती घेऊया <br> लवकरात लवकर कोकणवंत होऊया </h3>
                                    <!--   <a class="brook-btn btn-sd-size space-between btn-essential btn" href="#">Learn More</a> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <main class="page-content">


            <!-- card section 3  -->

            <section class="second-homes-section" style="padding:50px 0; text-align:center;">

                <div class="section-wrapper">
                    <div class="hello-text">hello! namaste!

                    </div>

                    <div class="body-text">
                        Welcome to Nirvana Realty,<br>
                        where we take pride in the signature custom-designed homes<br>
                        we build, our seamless purchase experience, and our<br>
                        assurance of guaranteed monthly returns
                    </div>

                    <div class="experience-text mb-3">come experience our

                    </div>

                    <div class="second-homes">SECOND HOMES

                    </div>
                </div>



                <div class="container py-5">
                    <div class="row g-4">

                        <div class="col-md-4">
                            <div class="pro-card">
                                <img src="images/new img/1.jpg" alt="">
                                <div class="pro-overlay"></div>

                                <div class="pro-content">
                                    <span class="tag">रत्नागिरी पानवल</span>
                                    <h4>Sadguru Sahawaas – Ratnagiri</h4>
                                    <!-- <h6>रत्नागिरी पानवल</h6> -->
                                    <p>Type: 1/2/3 BHK Bungalows +NA Plots
                                        Developer: Gadre Signature Properties<br> <br>
                                        रत्नागिरीमध्येआपल्याकुटुंबाचंभविष्यसुरक्षितकरा — घर,
                                        निसर्गआणिमन:शांतीएकाचठिकाणी.”</p>

                                    <div class="pro-btn">
                                        <a href="sadguru_Sahawaas.php">Explore Project</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="pro-card">
                                <img src="images/new img/1.jpg" alt="">
                                <div class="pro-overlay"></div>

                                <div class="pro-content">
                                    <span class="tag">गुहागर | मार्गताम्हणे - हेदवीगणपतीरोड</span>
                                    <h4>Chaitanya Sahawaas – Guhagar</h4>
                                    <!-- <h6>रत्नागिरी पानवल</h6> -->
                                    <p>Type: 1/2/3 BHK Bungalows
                                        PURE HOME Living at Guhagar
                                        Presented by Gadre Signature Properties
                                        <br> <br>
                                        गावासारखंआयुष्यइथेच…
                                        मोठंघर, मोकळीजागाआणिशांतता —
                                        आणितरीहीशहरातल्यासर्वआधुनिकसोयींसह.

                                    </p>

                                    <div class="pro-btn">
                                        <a href="Chaitanya_Sahawaas.php">Explore Project</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="pro-card">
                                <img src="images/new img/1.jpg" alt="">
                                <div class="pro-overlay"></div>

                                <div class="pro-content">
                                    <span class="tag">रत्नागिरी पानवल</span>
                                    <h4>DAPOLINA – CLASS APART HOMES</h4>
                                    <!-- <h6>रत्नागिरी पानवल</h6> -->
                                    <p>**Not all dreams belong to imagination.<br>
Some are meant to become reality.**<br>Retreat. Rejoice. Rejuvenate.

                                        
                                    <div class="pro-btn">
                                        <a href="dapoli.php">Explore Project</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>





            </section>


            <!-- end card section 3 -->

            <section id="section-1" class="ptb--50 ptb-md--80 ptb-sm--40 wow move-up">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="brook-section-title text-center">
                                <h6 class="heading heading-h6 font-16 line-height-1-88 font-medium body-color "
                                    style="font-size: 30px;   color: #ef7c00;"> कोकणवंत व्हा</h6>
                                <section class="paranjape-videos graySection ptb--50 ptb-md--80 ptb-sm--40">
                                    <div class="container">
                                        <div class="row view-centered justify-content-center">
                                            <div class="col-md-12 pb--20">
                                                <div class="video-responsive">
                                                    <iframe
                                                        src="https://www.youtube.com/embed/3UltQw8iE_M?si=F1IIHQxYQms9VorY"
                                                        title="YouTube video player" frameborder="0"
                                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                        referrerpolicy="strict-origin-when-cross-origin"
                                                        allowfullscreen></iframe>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>


                                <!--<h6 class="heading heading-h6 font-16 line-height-1-88 font-medium body-color pb--20 ">-->
                                <!--    Vivek gadre,<br>-->
                                <!--    MD gadre signature properties ratnagiri </h6>-->
                                <h6 class="heading heading-h6 font-16 line-height-1-88 font-medium body-color  ">
                                    प्रत्येक कोकण प्रेमी व्यक्तीला त्याच्या स्वप्नातलं स्वतःच हक्काच घर देण्याचा 'गृह
                                    संकल्प' </h6>
                                <h6 class="heading heading-h6 font-16 line-height-1-88 font-medium body-color ">या,
                                    स्वाभिमानाचा झेंडा हाती घेऊया </h6>
                                <h6 class="heading heading-h6 font-16 line-height-1-88 font-medium body-color ">लवकरात
                                    लवकर कोकणवंत होऊया!</h6>


                            </div>
                        </div>
                    </div>
                </div>
            </section>




            <!-- Start Icon Boxes -->
            <div id="section-2" class="brook-icon-boxes-area ptb--80 ptb-md--80  ptb-sm--40 bg_color--5 wow move-up">

                <div class="head-wrap">
                    <div class="thumb-new">
                        <img class="w-100 d-lg-block d-none" src="images/niwda1.jpg" alt="about images">
                        <img class="w-100 d-lg-none d-block" src="images/head-bg-mob1.jpg" alt="about images">
                    </div>

                    <h3 class="heading heading-h3 font-large"></h3>
                </div>

                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="brook-section-title text-center">


                                <p class="pt--30 mt-3">गद्रे सिग्नेचर प्रॉपर्टीज च्या प्रकल्पातून <strong> निवडा तुमच्या
                                        आवडीचा पर्याय </strong> आणि घ्या
                                    तुम्हाला हवं तसं .. राहायला मस्त आणि प्रशस्त .. गुंतवणुकीसाठी रास्त तुमचं स्वतःच
                                    कोकणातलं हक्काच घर
                                    आणि लवकरात लवकर ' कोकणवंत व्हा ! </p>
                            </div>
                        </div>
                    </div>

                    <!-- caourasal start-->



                    <!-- end carousal -->

                </div>
            </div>
            <!-- End Icon Boxes -->







            <section id="section1991">

                <div class="row  mt-sm--0">

                    <div id="nivda-sec" class="brook-testimonial-area ptb--10 ptb-md--80 ptb-sm--40  slick-arrow-hover">
                        <div class="container gallery-container ">


                            <div class="row  text-left mt--10">
                                <div class="col-lg-12 pb--30">
                                    <div class="brook-element-carousel slick-arrow-center slick-dots-bottom wow move-up"
                                        data-slick-options='{
            "spaceBetween": 10, 
            "slidesToShow": 4, 
            "slidesToScroll": 1, 
            "arrows": true, 
            "infinite": true,
            "dots": true,
            "prevArrow": {"buttonClass": "slick-btn slick-prev", "iconClass": "fas fa-angle-left" },
            "nextArrow": {"buttonClass": "slick-btn slick-next", "iconClass": "fas fa-angle-right" }
        }' data-slick-responsive='[
            {"breakpoint":770, "settings": {"slidesToShow": 2}},
            {"breakpoint":577, "settings": {"slidesToShow": 1}},
            {"breakpoint":481, "settings": {"slidesToShow": 1}}
        ]'>

                                        <!-- Testimonial Section -->
                                        <div class="testimonial testimonial_style--1">
                                            <div class="content">
                                                <div class="thumb">
                                                    <img class="w-100" src="images/new img/1.jpg" alt="Sadguru Sahawas"
                                                        data-toggle="modal" data-target="#modal1">
                                                </div>
                                                <div class="testimonial-con-wrap">
                                                    <div class="client-name text-center">
                                                        <a href="/Sadguru.php" class="">
                                                            <h5 class="heading heading-h5 pt--20">Sadguru Sahawas</h5>
                                                            <!--<h5 class="heading heading-h5 pt--20">1/2/3 BHK Spacious Bungalow</h5>-->
                                                        </a>


                                                        <a href="/Sadguru.php" class="heading heading-h5 pt--20">1/2/3
                                                            BHK Spacious Bungalow</a>


                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="testimonial testimonial_style--1">
                                            <div class="content">
                                                <div class="thumb">
                                                    <img class="w-100" src="images/new img/2.png" alt="Sadguru Ashish-I"
                                                        data-toggle="modal" data-target="#modal2">
                                                </div>
                                                <div class="testimonial-con-wrap">
                                                    <div class="client-name text-center">
                                                        <h5 class="heading heading-h5 pt--20">Sadguru Ashish-I</h5>
                                                        <h5 class="heading heading-h5 pt--20">Completed & Delivered</h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="testimonial testimonial_style--1">
                                            <div class="content">
                                                <div class="thumb">
                                                    <img src="images/new img/3.JPG" alt="Sadguru Ashish-II"
                                                        data-toggle="modal" data-target="#modal3">
                                                </div>
                                                <div class="testimonial-con-wrap">
                                                    <div class="client-name text-center">
                                                        <h5 class="heading heading-h5 pt--20">Sadguru Ashish-II</h5>
                                                        <h5 class="heading heading-h5 pt--20">Completed & Delivered</h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="testimonial testimonial_style--1">
                                            <div class="content">
                                                <div class="thumb">
                                                    <img class="w-100" src="images/new img/4.jpg"
                                                        alt="Sadguru Ashish-III" data-toggle="modal"
                                                        data-target="#modal4">
                                                </div>
                                                <div class="testimonial-con-wrap">
                                                    <div class="client-name text-center">
                                                        <h5 class="heading heading-h5 pt--20">Sadguru Ashish-III</h5>
                                                        <h5 class="heading heading-h5 pt--20">Completed & Delivered</h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="testimonial testimonial_style--1">
                                            <div class="content">
                                                <div class="thumb">
                                                    <img src="images/new img/5.png" alt="Ananya" data-toggle="modal"
                                                        data-target="#modal5">
                                                </div>
                                                <div class="testimonial-con-wrap">
                                                    <div class="client-name text-center">
                                                        <h5 class="heading heading-h5 pt--20">Ananya</h5>
                                                        <h5 class="heading heading-h5 pt--20">Completed & Delivered</h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="testimonial testimonial_style--1">
                                            <div class="content">
                                                <div class="thumb">
                                                    <img class="w-100" src="images/new img/dapolina.jpg" alt="Dapolina"
                                                        data-toggle="modal" data-target="#modal6">
                                                </div>
                                                <div class="testimonial-con-wrap">
                                                    <div class="client-name text-center">
                                                        <h5 class="heading heading-h5 pt--20">Dapolina</h5>
                                                        <h5 class="heading heading-h5 pt--20">Coming Soon</h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="testimonial testimonial_style--1">
                                            <div class="content">
                                                <div class="thumb">
                                                    <img class="w-100" src="images/new img/7.png"
                                                        alt="Chaitanya Srushti" data-toggle="modal"
                                                        data-target="#modal7">
                                                </div>
                                                <div class="testimonial-con-wrap">
                                                    <div class="client-name text-center">
                                                        <h5 class="heading heading-h5 pt--20">Chaitanya Srushti</h5>
                                                        <h5 class="heading heading-h5 pt--20">Coming Soon</h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="testimonial testimonial_style--1">
                                            <div class="content">
                                                <div class="thumb">
                                                    <img class="w-100" src="images/new img/sahvas.jpg"
                                                        alt="Chaitanya Srushti" data-toggle="modal"
                                                        data-target="#modal8">
                                                </div>
                                                <div class="testimonial-con-wrap">
                                                    <div class="client-name text-center">
                                                        <h5 class="heading heading-h5 pt--20">Chaitanya Sahvas</h5>
                                                        <h5 class="heading heading-h5 pt--20">1/2 BHK specious bungalow
                                                        </h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>









                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="pop-up-image">
                        <img src="https://images.unsplash.com/photo-1488190211105-8b0e65b80b4e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwxNDU4OXwwfDF8cmFuZG9tfHx8fHx8fHx8MTYyNzczMjAyNw&ixlib=rb-1.2.1&q=80&w=400" ">
                      <span class=" close">&times;</span>
                    </div>


                </div>
            </section>


            <div class="modal fade" id="modal1" tabindex="-1" role="dialog" aria-labelledby="modal1Label"
                aria-hidden="true" data-backdrop="true" data-keyboard="true">
                <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header">

                            <button type="button" class="btn-close1" aria-label="Close" onclick="closeModal()"
                                style="position: absolute; top: 10px; right: 10px;"></button>


                        </div>
                        <div class="modal-body  ck_body">
                            <div id="carousel1" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img src="images/new img/11.jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 1">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/new img/12.jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 2">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/new img/13.jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 3">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/new img/14.jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 4">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/new img/15.jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 5">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="images/images/1 (1).jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 6">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="images/images/1 (2).jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 61">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="images/images/1 (3).jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 62">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="images/images/1 (4).jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 63">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="images/images/1 (5).jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 64">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="images/images/1 (6).jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 65">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="images/images/1 (7).jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 7">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="images/images/1 (8).jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 8">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="images/images/1 (9).jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 9">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="images/images/1 (10).jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 10">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="images/images/1 (11).jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 11">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="images/images/1 (12).jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 12">
                                    </div>


                                </div>
                                <a class="carousel-control-prev" href="#carousel1" role="button" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </a>
                                <a class="carousel-control-next" href="#carousel1" role="button" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="modal fade" id="modal2" tabindex="-1" role="dialog" aria-labelledby="modal2Label"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                    <div class="modal-content">
                        <button type="button" class="btn-close1" aria-label="Close" onclick="closeModal()"
                            style="position: absolute; top: 10px; right: 10px;"></button>

                        <div class="modal-body ck_body">
                            <div id="carousel2" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner">

                                    <div class="carousel-item active">
                                        <img src="images/new img/21(1).JPG" class="d-block img-fluid carousel-image1"
                                            alt="Image 1">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/new img/21(2).JPG" class="d-block img-fluid carousel-image1"
                                            alt="Image 2">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/new img/21(3).JPG" class="d-block img-fluid carousel-image1"
                                            alt="Image 3">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/new img/21(4).JPG" class="d-block img-fluid carousel-image1"
                                            alt="Image 4">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/new img/21(5).JPG" class="d-block img-fluid carousel-image1"
                                            alt="Image 4">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/new img/21(6).JPG" class="d-block img-fluid carousel-image1"
                                            alt="Image 3">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/new img/21(7).JPG" class="d-block img-fluid carousel-image1"
                                            alt="Image 4">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/new img/21(8).JPG" class="d-block img-fluid carousel-image1"
                                            alt="Image 4">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="images/new img/21(9).JPG" class="d-block img-fluid carousel-image1"
                                            alt="Image 4">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="images/new img/21(10).JPG" class="d-block img-fluid carousel-image1"
                                            alt="Image 4">
                                    </div>



                                </div>
                                <a class="carousel-control-prev" href="#carousel2" role="button" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </a>
                                <a class="carousel-control-next" href="#carousel2" role="button" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modal3" tabindex="-1" role="dialog" aria-labelledby="modal3Label"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                    <div class="modal-content">
                        <button type="button" class="btn-close1" aria-label="Close" onclick="closeModal()"
                            style="position: absolute; top: 10px; right: 10px;"></button>

                        <div class="modal-body ck_body">
                            <div id="carousel3" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img src="images/new img/3 (1).JPG" class="d-block img-fluid carousel-image1"
                                            alt="Image 1">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/new img/3 (2).JPG" class="d-block img-fluid carousel-image1"
                                            alt="Image 2">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/new img/3 (3).JPG" class="d-block img-fluid carousel-image1"
                                            alt="Image 3">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/new img/3 (4).JPG" class="d-block img-fluid carousel-image1"
                                            alt="Image 4">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/new img/3 (5).JPG" class="d-block img-fluid carousel-image1"
                                            alt="Image 4">
                                    </div>
                                </div>
                                <a class="carousel-control-prev" href="#carousel3" role="button" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </a>
                                <a class="carousel-control-next" href="#carousel3" role="button" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modal4" tabindex="-1" role="dialog" aria-labelledby="modal4Label"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                    <div class="modal-content">
                        <button type="button" class="btn-close1" aria-label="Close" onclick="closeModal()"
                            style="position: absolute; top: 10px; right: 10px;"></button>

                        <div class="modal-body ck_body">
                            <div id="carousel4" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img src="images/new img/4(1).jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 1">
                                    </div>
                                    <!-- Add more carousel items if needed -->
                                </div>
                                <a class="carousel-control-prev" href="#carousel4" role="button" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </a>
                                <a class="carousel-control-next" href="#carousel4" role="button" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modal5" tabindex="-1" role="dialog" aria-labelledby="modal5Label"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                    <div class="modal-content">
                        <button type="button" class="btn-close1" aria-label="Close" onclick="closeModal()"></button>

                        <div class="modal-body ck_body">
                            <div id="carousel5" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img src="images/new img/5_1.jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 1">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/new img/5_2.jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 2">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/new img/5_3.jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 3">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/new img/5_4.jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 4">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/new img/5_5.jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 5">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/new img/5_6.jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 6">
                                    </div>
                                </div>
                                <a class="carousel-control-prev" href="#carousel5" role="button" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </a>
                                <a class="carousel-control-next" href="#carousel5" role="button" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modal8" tabindex="-1" role="dialog" aria-labelledby="modal8Label"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                    <div class="modal-content">
                        <button type="button" class="btn-close1" aria-label="Close" onclick="closeModal()"></button>

                        <div class="modal-body ck_body">
                            <div id="carousel5" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img src="images/new img/sahvas_1.jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 1">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/new img/sahvas_2.jpg" class="d-block img-fluid carousel-image1"
                                            alt="Image 2">
                                    </div>

                                </div>
                                <a class="carousel-control-prev" href="#carousel5" role="button" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </a>
                                <a class="carousel-control-next" href="#carousel5" role="button" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>






            <div id="section-3" class="service-area ptb--50 ptb-md--80 ptb-sm--40 my-5">


                <div class="head-wrap">
                    <div class="thumb-new">
                        <img class="w-100 d-lg-block d-none" src="images/kokan.jpg" alt="about images">
                        <img class="w-100 d-lg-none d-block" src="images/kokan-mob.png" alt="about images">
                    </div>

                    <h3 class="heading heading-h3 font-large"></h3>
                </div>

                <div class="container">
                    <div class="row align-content-center">

                        <div class="col-lg-12 col-12 mt_md--30 mt_sm--30 text-center">
                            <div class=" wow move-up  mt--40 mt-sm--0">
                                <p>नमस्कार, </p>
                                <p>चला ...तुम्ही आणि गद्रे सिग्नेचर प्रॉपर्टीज, आपण सोबतीने प्रयत्न करूया कोकणात तुमचं
                                    स्वतःचं हक्काचं एक छानसं स्वप्नातलं घर घेण्याच स्वप्न पूर्ण करण्याचा ते ही ...
                                    तुम्हाला हवं तसं ... </p>
                                <p>खलील लिंक क्लिक करा आणि कोकणात घर घेऊ इच्छिणाऱ्या हजारो कोकण प्रेमींसारखेच <strong>
                                        गद्रे सिग्नेचर प्रॉपर्टीज परिवाराचे सदस्य व्हा आणि लवकरात लवकर 'कोकणवंत
                                        व्हा!'</strong> </p>


                                <div class="contact-form">
                                    <img src="images/form_main_img.png">
                                    <form action="contact.php" method="post" id="contact-form">
                                        <div class="row text-center">
                                            <div class="col-lg-12">
                                                <h4 class="modal-title">हो आम्ही होणार कोकणवंत</h4>
                                            </div>
                                        </div>

                                        <div class="row mt--20">
                                            <div class="col-lg-12 pl-sm-ri-le">
                                                <input name="con_name" type="text" placeholder="Name *" required>
                                            </div>
                                            <div class="col-lg-12 mt--10 pl-sm-ri-le">
                                                <input name="con_address" type="text" placeholder="Address *" required>
                                            </div>
                                            <div class="col-md-12 mt--10 pl-sm-ri-le">
                                                <div class="cust-drop">
                                                    <select class="form-control" name="type" required>
                                                        <option value="" disabled selected>Select Type</option>
                                                        <option value="first home">First home</option>
                                                        <option value="Second home">Second home</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mt--10 pl-sm-ri-le">
                                                <div class="cust-drop">
                                                    <select class="form-control" name="number_of_bedrooms" required>
                                                        <option value="" disabled selected>Number of bedrooms</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mt--10 pl-sm-ri-le">
                                                <div class="cust-drop">
                                                    <select class="form-control" name="location" required>
                                                        <option value="" disabled selected>Location</option>
                                                        <option value="Sangli">Ratnagiri</option>
                                                        <option value="Satara">Guhagar</option>
                                                        <option value="Solapur">Dapoli</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-12 mt--10 pl-sm-ri-le">
                                                <input type="text" name="con_phone" placeholder="Mobile number"
                                                    required>
                                            </div>
                                            <div class="col-12 mt--10 pl-sm-ri-le text-left">
                                                <div class="check-box">
                                                    <input type="checkbox" name="check" id="check" required>
                                                    <label for="check">I agree to the terms and conditions.</label>
                                                </div>
                                            </div>
                                            <div class="col-lg-12 mt--10 pl-sm-ri-le">
                                                <button type="submit"
                                                    class="brook-btn bk-btn-orange btn-sd-size space-between"
                                                    style="color:black">Submit</button>
                                            </div>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </div>



    <section class="popup-s ">

        <div class="col-lg-12  text-center  ">
            <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content modl-text  abcd">
                        <div class="modal-header">
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p class="p-rj">प्रेत्येक कोकण प्रेमी माणसा सारखं तुम्हाला ही वाटत असेलच की कोकणात स्वतःच
                                हक्काच घर
                                असावं. पण योग्य पर्याय मात्र मिळत नाही. कधी प्रोजेक्ट आवडला तर लोकेशन जायला यायला सोप
                                नसतं. जायला यायला सोपं असतं तेव्हा तिथली घर आवडत नाहीत आणि सगळं बरोबर असेल तर किंमत
                                परवडणारी नसते. आणि सगळ्यात महत्वाचं म्हणजे builder ची विश्वासार्हता.</p>

                            <p class="p-rj"> Research असं सांगतो की साधारण 1 % लोकच आपलं सेकंड होम घेण्याच स्वप्न पूर्ण
                                करतात कारण
                                उरलेल्या 99 टक्के लोकांना त्यांच्या दृष्टीने योग्य असा पर्यायच मिळत नाही.</p>

                            <p class="p-rj"> NA प्लॉट घेऊन घर बांधायला घ्याव तर शासकीय कटकटी, सोबत कंत्राटदाराबरोबर
                                रोजचे वाद विवाद
                                या आणि अश्याच अनेक अडचणी. काही वेळा भरपूर पैसे खर्च करून सुदधा निराशा पदरी येते आणि
                                स्वप्न ते स्वप्नच राहात.</p>

                            <p class="p-rj"> पण मित्रानो आता तुम्हाला काळजी करण्याचं कारण नाही. आता तुम्ही तुमचं स्वप्न
                                पूर्ण करू
                                शकता</p>
                        </div>

                    </div>
                </div>
            </div>


        </div>
    </section>

    <div id="section-4" class="brook-icon-boxes-area  bg_color--5 my-5">
        <div class="head-wrap">
            <div class="thumb-new">
                <img class="w-100 d-lg-block d-none" src="images/samrudhi.jpg" alt="about images">
                <img class="w-100 d-lg-none d-block" src="images/samrudhi-mob.jpg" alt="about images">
            </div>

            <h3 class="heading heading-h3 font-large">
                <br>
                <div>
                    <button type="button" class="read-btn mt-3" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                        Read more
                    </button>
                </div>
            </h3>


        </div>

        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="brook-section-title text-center wow move-up mt--20">



                        <h6 class="heading heading-h6 font-16 line-height-1-88 font-medium body-color">अर्थात जमीन तुमची
                        </h6>
                        <h6 class="heading heading-h6 font-16 line-height-1-88 font-medium body-color"> मेहनत ..
                            गुंतवणूक .. जोखीम आमची. </h6>
                        <h6 class="heading heading-h6 font-16 line-height-1-88 font-medium body-color ">आणि सोबत गद्रे
                            सिग्नेचर प्रॉपर्टीज ची विश्वासार्हता </h6>
                        <br>










                        <p class="pt--30">तुमच्या कडे तुमची स्वतःची NA जमीन असेल किंवा NA प्लॉट चा प्रकल्प असेल तर आम्ही
                            तुम्हाला मदत करू ती जागा विकसित करण्या साठी आणि त्याचे योग्य प्रकारे मार्केटिंग करण्यासाठी
                            ते ही तुमचा इकही पैसा खर्च न करता </p>

                    </div>
                </div>
            </div>


            <div class="row" id="section-6">

                <div class="col-lg-3 col-md-6 col-sm-6 col-6  pr_sm--5  wow move-up">
                    <div class="icon-box text-center no-border with-padding mt--20 mt-sm--10">
                        <div class="content">
                            <figcaption> <img src="images/icon1.png">
                                <h5 class="heading heading-h5 pt--30">अभ्यासपूर्ण प्रकल्पाची रूपरेषा (concept) तयार करणे
                                </h5>
                            </figcaption>
                        </div>
                    </div>
                </div>
                <!-- End Single Icon Boxes -->

                <!-- Start Single Icon Boxes -->
                <div class="col-lg-3 col-md-6 col-sm-6 col-6  pl_sm--5 wow move-up">
                    <div class="icon-box text-center no-border with-padding mt--20 mt-sm--10">

                        <div class="content">

                            <figcaption> <img src="images/icon2.png">
                                <h5 class="heading heading-h5 pt--30">सर्व शासकीय <br> परवानग्या घेणे</h5>
                            </figcaption>
                        </div>

                    </div>
                </div>
                <!-- End Single Icon Boxes -->

                <!-- Start Single Icon Boxes -->
                <div class="col-lg-3 col-md-6 col-sm-6 col-6  pr_sm--5  wow move-up">
                    <div class="icon-box text-center no-border with-padding mt--20 mt-sm--10">

                        <div class="content">

                            <figcaption> <img src="images/icon3.png">
                                <h5 class="heading heading-h5 pt--30">प्रकल्पचा सुयोग्य विकास करणे </h5>
                            </figcaption>
                        </div>

                    </div>
                </div>
                <!-- End Single Icon Boxes -->
                <!-- Start Single Icon Boxes -->
                <div class="col-lg-3 col-md-6 col-sm-6 col-6 pl_sm--5 wow move-up">
                    <div class="icon-box text-center no-border with-padding mt--20 mt-sm--10">

                        <div class="content">

                            <figcaption> <img src="images/icon4.png">
                                <h5 class="heading heading-h5 pt--30">प्रभावी पद्धतीने मार्केटिंग व विक्री करणे </h5>
                            </figcaption>
                        </div>

                    </div>
                </div>

            </div>

            <div class="row mt--50 mt-sm--30" id="section-7">
                <div class="col-lg-12 text-center wow move-up">

                    <p>खलील लिंक क्लिक करा आणि मिळवा तुमच्या गुंतवणुकीवर पुरेपूर परतावा सोबत कोकणवंतांचे स्वप्न पूर्ण
                        केल्याचा आनंद. </p>
                </div>
            </div>
        </div>
    </div>
    <div id="section-5" class="brook-testimonial-area ptb--50 ptb-md--80 ptb-sm--40  slick-arrow-hover">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-12 wow move-up">
                    <div class="bk-title--default text-center">
                        <h3 class="heading heading-h3 font-large">अभिप्राय</h3>

                    </div>
                </div>

            </div>

            <div class="row  text-left mt--10">
                <div class="col-lg-12 pb--30">
                    <div class="brook-element-carousel slick-arrow-center slick-dots-bottom wow move-up"
                        data-slick-options='{
                                    "spaceBetween": 15, 
                                    "slidesToShow": 3, 
                                    "slidesToScroll": 1, 
                                    "arrows": true, 
                                    "infinite": true,
                                    "dots": true,
                                    "prevArrow": {"buttonClass": "slick-btn slick-prev", "iconClass": "fas fa-angle-left" },
                                    "nextArrow": {"buttonClass": "slick-btn slick-next", "iconClass": "fas fa-angle-right" }
                                }' data-slick-responsive='[
                                    {"breakpoint":770, "settings": {"slidesToShow": 2}},
                                    {"breakpoint":577, "settings": {"slidesToShow": 1}},
                                    {"breakpoint":481, "settings": {"slidesToShow": 1}}
                                ]'>

                        <!-- Start Single Testimonial -->
                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <!-- <img class="w-100" src="images/test-1.jpg" alt="about images"> -->
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/FRzWziKCLUY?si=jwe121n_CtA5vinU"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5  " style="font-size:17px">Name- Mr. Kiran Shinde</p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">


                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>


                                    </div>
                                </div>

                            </div>
                        </div>
                        <!-- End Single Testimonial -->

                        <!-- Start Single Testimonial -->
                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <!-- <img class="w-100" src="images/test-2.jpg" alt="about images"> -->
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/u_SXji32GzE?si=3-u6GvHe20H2lh4M"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5  " style="font-size:17px">Name- Ms.Rajita Kadam
                                    </p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>

                                    <div class="testimonial-info">


                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        </div>
                        <!-- End Single Testimonial -->

                        <!-- Start Single Testimonial -->
                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <!-- <img class="w-100" src="images/test-3.jpg" alt="about images"> -->
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/JJnRl_xu7Ew?si=NRc7_pGf4q5_tof_"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5 " style="font-size:16px">Name- Mr.& MRS.Suyash
                                        Rajadhyaksha</p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">


                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/zQ9To_mEWMc?si=4BE0mSPKEFanQmgo"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5 " style="font-size:17px">Name- Ms. Neha Todankar</p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">


                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/tJaEVYQNS50?si=eNbpO6xxU_loX832"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5  " style="font-size:17px">Name- Mr.Rajesh Parab</p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">



                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- start new video -->

                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/0UiXIoq6F3U?si=DOwMYUgD8IYVrbuv"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5  " style="font-size:17px">Name-Mr. Dinesh Khatu</p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">



                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>


                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/muA7ozetQcU?si=WypJp9BIJzcOPSVn"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5  " style="font-size:17px">Name- Mr. Omkar Naik</p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">



                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/jrz503JPLQ4?si=Y85YiRUn_aDiVnjl"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5 " style="font-size:17px">Name- Mr & Mrs.Kadam</p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>

                                    <div class="testimonial-info">



                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/DYAeHeNwsYk?si=_eJi2gW0V5WVBbx6"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5 " style="font-size:17px">Name- Ms.Sayli Jadhav
                                    </p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">



                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/u-4lbtqsQPw?si=Hl6jJBpqMH7Pqce8"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5 " style="font-size:17px">Name- Mr.Shashikant Kuwar 
                                    </p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">



                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/TnGHOnfRg00?si=2ovIjJuaSu0GkwC2"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5  " style="font-size:17px">Name- Mr.Fanse </p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">



                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/DCADLeyCNw8?si=7_sJTkg7-IS6c_xc"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5  " style="font-size:17px">Name- Ms.Rajashyaksha</p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">



                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/5A9kTyOaxPE?si=l0DWbUbH7pdG4fQ3"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5  " style="font-size:17px">Name- Mr and Mrs padekar</p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">



                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/_bdELzqnLj8?si=kAsQ7PARbXpkxl87"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5  " style="font-size:17px">Name- Mr and Mrs Shivalkar
                                    </p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">



                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/0xopuqNd4LE?si=gdHQ4BYojq2a9UYJ"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5  " style="font-size:17px">Name- Mr.Deshpande
                                    </p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">



                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/tvfeSe56-Hw?si=6dFy7Faq2H4UTjEd"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5  " style="font-size:17px">Name- Mr.& Mrs.Nalawade

                                    </p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">



                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/1ws9lpO6nps?si=Bjw2uk5vFttOM7v3"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5  " style="font-size:17px">Name- Mr.& Mrs.Sarpotdar

                                    </p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">



                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/iQHlhPzRrZk?si=b5YwTdCq0sqe_hrK"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5  " style="font-size:17px">Name- Mr.& Mrs.Nene

                                    </p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">



                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/pi0__aBBZC8?si=nk8HPFnkA905Ufig"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5  " style="font-size:17px">Name- Mr.& Mrs.Mayekar

                                    </p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">



                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/h0Mt5FudihM?si=BNB4a26bqRITG1Tx"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5  " style="font-size:17px">Name- Mr.& Mrs.Padiyal

                                    </p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">



                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/dlVqFnUQAxw?si=cCm97YHMhaIsbhlo"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5  " style="font-size:17px">Name- Mr.& Mrs.Sawant

                                    </p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">



                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/xEAI9WirHyk?si=4wCS5WZUYRvCdvIr"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5  " style="font-size:17px">Name- Mr.& Mrs.Arekar

                                    </p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">



                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/IRRbyo9hc_8?si=GnHKyypEAA9wOgdX"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5  " style="font-size:17px">Name- Mr.& Mrs.Malap

                                    </p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">



                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/JtMNyxwsv3Y?si=u0X2kW_gCfywoV7t"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5  " style="font-size:17px">Name- Mr.& Mrs.Shinde

                                    </p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">



                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>


                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/gEW3xXLWmNs?si=u58Hd3FMytChCUdC"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5  " style="font-size:17px">Name- Mr.& Mrs.Shitole

                                    </p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">



                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/QmX-WGUEnNI?si=1bEK-HI8bm-X8L5F"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5  " style="font-size:17px">Name- Mr.& Mrs.Jadhav

                                    </p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">



                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/MbqmhPpWrsk?si=Pdp56Snz_X6pbqjC"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5  " style="font-size:17px">Name- Mr.& Mrs.Sharma

                                    </p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">



                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>


                        <div class="testimonial testimonial_style--1">
                            <div class="content">
                                <div class="thumb">
                                    <div class="col-md-12 ">
                                        <iframe width="100%" height="250"
                                            src="https://www.youtube.com/embed/mU08D0YAJl4?si=Nnh5DXUtnCp_fBiU"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="testimonial-con-wrap">

                                    <p class="heading heading-h5 " style="font-size:17px">Name- Mr.Ayre
                                    </p>
                                    <p class="heading heading-h5  " style="font-size:17px">City- Mumbai</p>

                                    <p class="heading heading-h5 mt-3 " style="font-size:17px">होय,आम्ही झालो कोकणवंत
                                    </p>
                                    <p class="bk_pra" style="font-size:22px"></p>
                                    <p class="heading heading-h5 " style="font-size:17px">तुम्ही कधी होताय?</p>
                                    <div class="testimonial-info">



                                        <div class="  text-center ">
                                            <div class="wrapper">
                                                <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                                                    class="icon facebook">
                                                    <div class="tooltip">Facebook</div>
                                                    <span><i class="fab fa-facebook-f"></i></span>
                                                </a>
                                                <a href="https://wa.me/919833947539" class="icon twitter">
                                                    <div class="tooltip">whatsapp</div>
                                                    <span><i class="fab fa-whatsapp"></i></span>
                                                </a>
                                                <a href="#" class="icon instagram">
                                                    <div class="tooltip">Instagram</div>
                                                    <span><i class="fab fa-instagram"></i></span>
                                                </a>

                                                <a href="#" class="icon youtube">
                                                    <div class="tooltip">Youtube</div>
                                                    <span><i class="fab fa-youtube"></i></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="mb-5">
        <div class="container ">
            <div class="row justify-content-center">
                <div class="col-lg-10">

                    <nav class="accordion arrows">
                        <header class="box">
                            <label for="acc-close" class="box-title">* काही महत्वाचे प्रश्न *</label>
                        </header>
                        <input type="radio" name="accordion" id="cb1" />
                        <section class="box">
                            <label class="box-title" for="cb1">कोकणात गुंतवणूक करण्याची योग्य वेळ आहे का?</label>
                            <label class="box-close" for="acc-close"></label>
                            <div class="box-content">घर घेताना कोणत्या गोष्टी पडताळणे गरजेचे आहे ?</div>
                        </section>
                        <input type="radio" name="accordion" id="cb2" />
                        <section class="box">
                            <label class="box-title" for="cb2">कोकणात घर घेताना पर्यायातील योग्य निवड कशी करावी?</label>
                            <label class="box-close" for="acc-close"></label>
                            <div class="box-content">किंमत योग्य की अयोग्य हे कसे ओळखावे ?</div>
                        </section>
                        <input type="radio" name="accordion" id="cb3" />
                        <section class="box">
                            <label class="box-title" for="cb3">फार्म प्लॉट ' आणि ' NA प्लॉट ' कोणता पर्याय निवडावा
                                ?</label>
                            <label class="box-close" for="acc-close"></label>
                            <div class="box-content">घर बांधणी साठी RCC व load bearing यातील कोणता पर्याय निवडावा ?
                            </div>
                        </section>
                        <input type="radio" name="accordion" id="cb4" />
                        <section class="box">
                            <label class="box-title" for="cb4">घराची रचना ( प्लॅनिंग ) कशी असावी </label>
                            <label class="box-close" for="acc-close"></label>
                            <div class="box-content">घर बांधणी साठी RCC व load bearing यातील कोणता पर्याय निवडावा ?
                            </div>
                        </section>

                        <input type="radio" name="accordion" id="acc-close" />
                    </nav>

                </div>

            </div>
        </div>
    </section>






    <div id="section-6" class="brook-icon-boxes-area ptb--50 ptb-md--80  ptb-sm--40  bg_color--5"
        style="display: none;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="brook-section-title text-center wow move-up">
                        <h3 class="heading heading-h3 font-large">मला काय वाटतं ! </h3>
                        <div class="bkseparator--20"></div>

                        <div class="title-separator w--80 color-red"></div>

                        <h6 class="heading heading-h6 font-16 line-height-1-88 font-medium body-color pt--30">मला काय
                            वाटतं ! या माध्यमातून आपणही व्यक्त व्हा. </h6>


                        <p class="pt--20">आपल्या आठवणी , किस्से ,कविता, सूचना share करा पण हो फक्त कोकण हा विषय घेऊनच
                            ज्या मुळे आपल्या मित्रांना प्रेरणा मिळेल पुन्हा कोकणात जाण्याची नव्याने.....
                            कोकणवंत होण्याची ( नियम व अटी लागू ) </p>

                        <a href="javascript:void()" class="brook-btn bk-btn-orange btn-sd-size space-between"
                            href="#">Upload image or video</a>

                    </div>
                </div>
            </div>




        </div>
    </div>

    </main>


    <footer class="w-100 py-4 flex-shrink-0 bg_color--4">
        <div class="container py-4">
            <div class="row gy-4 gx-5">
                <div class="col-lg-4 col-md-6">
                    <div class="logo">
                        <a href="">
                            <img src="images/new img/Gadre Signature Properties logo.png" width="80px" class="logo"
                                alt="कोकणवंत व्हा Logo" title="कोकणवंत व्हा Logo" class="img-fluid">
                        </a>
                    </div>
                    <p class="small text-muted mt-2 mb-0">

                        Gadre Signature Properties</p>
                    <p class="small text-muted mb-0"> ५१२,५१३
                        ' स्वरूप आदित्य अव्हेन्यू ' </p>
                    <p class="small text-muted mb-0">
                        मरोळ पाईप लाइन रोड, जे बी नगर, अंधेरी ( पूर्व ), 
                        मुंबई ४०००४७
                        <a class="text-primary" href="https://www.chaitanyasrushti.co.in/">
                            www.chaitanyasrushti.co.in</a>
                    </p>
                    <p class="small text-muted">T No: 9833947539</p>

                </div>
                <div class="col-lg-2 col-md-6">
                    <h5 class="text-white mb-3">Resources</h5>
                    <ul class="list-unstyled text-muted">
                        <li><a href="#">आमच्याबद्दल</a></li>
                        <li><a href="#">निवडा तुमच्या आवडीचा पर्याय</a></li>
                        <li><a href="#">कोकणात घर शोधताय
                                का?</a></li>
                        <li><a href="#">सहयोगातून समृद्धी कडे</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 txt-cntr col-md-6">
                    <h5 class="text-white  mb-3">Testimonial</h5>
                    <ul class="list-unstyled text-muted">
                        <li><a href="#">अभिप्राय</a></li>

                    </ul>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h5 class="text-white text-center mb-3">Social Media</h5>
                    <div class="wrapper">
                        <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg"
                            class="icon facebook">
                            <div class="tooltip">Facebook</div>
                            <span><i class="fab fa-facebook-f"></i></span>
                        </a>
                        <a href="https://wa.me/919833947539" class="icon twitter">
                            <div class="tooltip">whatsapp</div>
                            <span><i class="fab fa-whatsapp"></i></span>
                        </a>
                        <a href="#" class="icon instagram">
                            <div class="tooltip">Instagram</div>
                            <span><i class="fab fa-instagram"></i></span>
                        </a>

                        <a href="#" class="icon youtube">
                            <div class="tooltip">Youtube</div>
                            <span><i class="fab fa-youtube"></i></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <footer id="page-footer-wrapper" class="page-footer bg_color--4 ">
        <div class="copyright">
            <div class="container ptb--30">
                <div class="row align-items-center">

                    <div class="col-lg-12 col-md-6 col-sm-12 col-12">
                        <div class="copyright-right  text-center">
                            <p>© 2024 कोकणवंत व्हा <a href="#">All Rights Reserved. | Website Develop by Avish Web
                                    Solutions.</a></p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </footer>
    </div>
    <a href="https://wa.me/919833947539" class="whatsapp_float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>




    <!-- script -->

    <!-- <script>
        document.querySelectorAll('.thumb img').forEach((img, index) => {
            img.onclick = () => {
                const carousel = document.querySelector(`#carousel${index + 1}`);
                const carouselInstance = bootstrap.Carousel.getInstance(carousel) || new bootstrap.Carousel(carousel);
                carouselInstance.to(0); // Open the carousel at the first image
            };
        });
    </script>

    <script>
        function hideSpecificModal(modalId) {
    $(modalId).modal('hide');
}

    </script>

    <script>
        document.querySelectorAll('.nav-link').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>

    <script>
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                const navbarToggler = document.querySelector('.navbar-toggler');
                if (navbarToggler) {
                    const bsCollapse = new bootstrap.Collapse(navbarToggler, {
                        toggle: false
                    });
                    bsCollapse.hide();
                }
            });
        });
    </script> -->

    <!-- <script>
    function closeModal() {
        var modalElement = document.getElementById('modal1');
        var modal = bootstrap.Modal.getInstance(modalElement);
        if (modal) {
            modal.hide();
        }
    }
</script> -->

    <script>
        // Initialize the carousel
        var myCarousel = document.querySelector('#carousel1');
        var carousel = new bootstrap.Carousel(myCarousel, {
            interval: 2000, // Adjust the interval time as needed
            wrap: true
        });
    </script>

    <script>


        document.addEventListener("DOMContentLoaded", function () {
            var myModal = new bootstrap.Modal(document.getElementById('enquiryModal'));
            myModal.show();
        });
    </script>







    <script src="js/vendor/jquery.min.js"></script>
    <script src="js/jquery.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/plugins.js"></script>
    <script src="js/main.js"></script>
    <script src="custom.js"></script>
    <script src="./js/vendor/script.js"></script>

    <script src="js/jquery.themepunch.tools.min.js"></script>
    <script src="js/jquery.themepunch.revolution.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
    <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> 
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script> -->

    <!-- script end -->




</body>

</html>