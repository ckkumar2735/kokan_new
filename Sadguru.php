<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>कोकणवंत व्हा</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

        <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/revoulation.css">
    <link rel="stylesheet" href="css/plugins.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/custom.css">
    <link rel="stylesheet" href="custom.css">
    <link rel="stylesheet" href="./new.css">
    <style>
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
        
       .ptb--50 {
    padding: 0 0 !important;
}

    </style>
</head>

<body class="template-color-23 template-font-7 CerebriSans-font">
    <div id="wrapper" class="wrapper">



        <nav class="navbar navbar-expand-lg navbar-light bg-light page_nav">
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
                            <a class="nav-link  lavel-1" aria-current="page" href="index.php">आमच्याबद्दल</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link lavel-1" href="index.php">निवडा तुमच्या आवडीचा पर्याय</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link lavel-1" href="index.php">कोकणात घर शोधताय का?</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link lavel-1" href="index.php">सहयोगातून समृद्धी कडे</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link lavel-1" href="index.php">अभिप्राय</a>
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
            "dots": false,
            "prevArrow": {"buttonClass": "slick-btn slick-prev", "iconClass": "ion ion-ios-arrow-back" },
            "nextArrow": {"buttonClass": "slick-btn slick-next", "iconClass": "ion ion-ios-arrow-forward" }
        }'>
                <div class="hero-item bg-image" style="background-image: url('images/new img/sadguruck_123.jpg'); background-size: 100%; background-position: center top; background-repeat: no-repeat;">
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
<div class="hero-item bg-image" style="background-image: url('images/new img/sadguruck_1234.png'); background-size: 100%; background-position: center top; background-repeat: no-repeat;">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="hero-content-3 center" style="display: none;">
                    <h3>प्रत्येक कोकण प्रेमी व्यक्तीला त्याच्या स्वप्नातलं <br> स्वतःच हक्काच घर देण्याचा ' गृह संकल्प ' </h3>
                </div>
            </div>
        </div>
    </div>
</div>



               <div class="hero-item bg-image" style="background-image: url('images/new img/sadguruck_12345.jpg'); background-size: 100%; background-position: center top; background-repeat: no-repeat;">
                    <div class="container">
                        <div class="row">
                            <div class="col-8">
                                <div class="hero-content-3 center" style="display: none;">
                                    <h3>या, स्वाभिमानाचा झेंडा हाती घेऊया <br> लवकरात लवकर कोकणवंत होऊया </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
                
        <main class="page-content">
            <section id="section-1" class="ptb--50 ptb-md--80 ptb-sm--40 wow move-up">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 ">
                            <div class="brook-section-title text-center">
                                <a href="">
                            <img src="images/sadguru sahawas - jpeg (2).jpg" width="150" class="logo" alt="कोकणवंत व्हा Logo" title="कोकणवंत व्हा Logo" class="img-fluid">
                        </a>
                    </div>
                                <h6 class="heading heading-h6 font-16 line-height-1-88 font-medium body-color p-2  ">
                                    रत्नागिरी स्टेशन पासून फक्त १५ मिनिटांवर साकारत आहे
                                    १/२/३ BHK बंगलो चा टुमदार प्रकल्प. </h6>
                                <h6 class="heading heading-h6 font-16 line-height-1-88 font-medium body-color p-2 ">ठळक
                                    वैशष्ट्ये </h6>
                              
                                <div class=" text-left">
                                <h6 class="heading heading-h6 font-16 line-height-1-88 font-medium body-color ">
                                    * रत्नागिरी स्टेशन व मूलभूत सुविधा फक्त १५ मिनिटांवर
                                </h6>
                                    <h6 class="heading heading-h6 font-16 line-height-1-88 font-medium body-color ">

                                        * स्वतंत्र ७/१२
                                    </h6>
                                    <h6 class="heading heading-h6 font-16 line-height-1-88 font-medium body-color ">

                                        * तुमच्या पसंती प्रमाणे बंगल्याची रचना
                                    </h6>
                                    <h6 class="heading heading-h6 font-16 line-height-1-88 font-medium body-color ">

                                        * आधुनिक बांधकाम
                                    </h6>
                                    <h6 class="heading heading-h6 font-16 line-height-1-88 font-medium body-color ">
                                        * मुबलक पाणी
                                    </h6>
                                     <h6 class="heading heading-h6 font-16 line-height-1-88 font-medium body-color ">
                                        * भरपूर मोकळी जागा
                                    </h6>
                                    <h6 class="heading heading-h6 font-16 line-height-1-88 font-medium body-color ">
                                        * प्रशस्थ गार्डन (सदगुरू समर्थ वाटिका )
                                    </h6>
                                    <h6 class="heading heading-h6 font-16 line-height-1-88 font-medium body-color ">

                                        * गद्रे सिग्नेचर प्रॉपर्टीज ची विश्वासार्हता
                                    </h6>
                                    <h6 class="heading heading-h6 font-16 line-height-1-88 font-medium body-color ">


                                        * नियमित देखभालीसाठी विशेष व्यवस्था
                                    </h6>
                                </div>
                                <!--<h6 class="heading heading-h6 font-16 line-height-1-88 font-medium body-color p-3 ">-->
                                <!--    [ अधिक माहिती साठी क्लिक करा ] </h6>-->
                                   <!--<button class="heading heading-h6 font-16 line-height-1-88 font-medium body-color p-3 " style="background-color:#D97B00;">-->
                                   <!-- अधिक माहिती साठी क्लिक करा  </button>-->
<a href="https://docs.google.com/forms/d/e/1FAIpQLSeBLK8PI1bqL-8WyrokcaZKC-MTyGMmZrykaG_xAK7xMjz4mA/viewform?usp=sf_link" target="_blank">
    <button class="my-5 heading heading-h6 font-16 line-height-1-88 font-medium body-color p-3" style="background-color:#D97B00;">
        अधिक माहिती साठी संपर्क करा <br>
        9833947539 / 9820594094
    </button>
</a>


                            </div>
                        </div>
                    </div>
                </div>
            </section>



    </div>
    <footer class="w-100 py-4 flex-shrink-0 bg_color--4">
        <div class="container py-4">
            <div class="row gy-4 gx-5">
                <div class="col-lg-4 col-md-6">
                    <div class="logo">
                        <a href="">
                            <img src="images/new img/Gadre Signature Properties logo.png" width="80px" class="logo" alt="कोकणवंत व्हा Logo" title="कोकणवंत व्हा Logo" class="img-fluid">
                        </a>
                    </div>
                    <p class="small text-muted mt-2 mb-0">

                        Gadre Signature Properties
                        Solitarie Hotel | 311 |</p>
                    <p class="small text-muted mb-0">Opp. Airport Colony | Parsiwada |
                        Sahar Road |
                        Andheri(East) | Mumbai- 400099<a class="text-primary" href="https://www.chaitanyasrushti.co.in/"> www.chaitanyasrushti.co.in</a></p>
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
                        <a href="https://www.facebook.com/share/UJkx5KgYkzqeaeSf/?mibextid=qi2Omg" class="icon facebook">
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
    <a href="https://wa.me/919833947539" class="whatsapp_float" target="_blank">
    <i class="fab fa-whatsapp"></i>
</a>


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
</body>

</html>