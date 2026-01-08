<nav class="navbar navbar-expand-lg navbar-light bg-light page_nav fixed-top shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <img src="images/new img/Gadre Signature Properties logo.png" class="logo" alt="कोकणवंत व्हा Logo" title="कोकणवंत व्हा Logo" height="50px" width="100px">
        </a>

        <img src="images/kokanvant-logo.png" class="logo1" alt="कोकणवंत व्हा Logo" height="50px" width="100px">

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav mb-2 mb-lg-0 mainmenu">
                <li class="nav-item">
                    <a class="nav-link lavel-1" aria-current="page" href="#section-1">आमच्याबद्दल</a>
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

<style>
    body {
        padding-top: 80px; /* fixed navbar overlap avoid */
    }
</style>

<!-- Dynamic, Responsive, Hover-Animated Bootstrap Grid with PHP foreach Loop -->
<?php
$projects = [
    [
        'title' => 'Nirvana Villa PODS',
        'price' => '₹1.14 Crores+',
        'rental' => 'up to ₹45,000/m',
        'location' => 'Khopoli | Wada | Dahanu',
        'desc' => 'Invest in a plot and experience a futuristic living with Nirvana Villa Pods',
        'img' => 'images/cards/villa-pods.jpg'
    ],
    [
        'title' => 'Resort Residencies',
        'price' => '₹39 Lacs+',
        'rental' => 'up to ₹25,000/m',
        'location' => 'Khopoli | Wada',
        'desc' => 'Invest in luxury apartments & indulge in a lifestyle of tranquility...',
        'img' => 'images/cards/resort.jpg'
    ],
    [
        'title' => 'Waterfront Farmhouses',
        'price' => '₹25,000/m Assured Rental',
        'rental' => 'up to ₹25,000/m',
        'location' => 'Wada',
        'desc' => 'Invest in waterfront farmhouses & find your bliss in breathtaking landscapes',
        'img' => 'images/cards/farmhouse.jpg'
    ],
    [
        'title' => 'Premium Villa Plots',
        'price' => 'Starting at ₹Lacs+',
        'rental' => '',
        'location' => 'Khopoli | Wada | Dahanu',
        'desc' => 'Build your life with our premium riverside villa plots…',
        'img' => 'images/cards/villa-plots.jpg'
    ]
];
?>

<style>
.card-custom{
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.35s ease;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.card-custom:hover{
    transform: translateY(-8px);
    box-shadow: 0 8px 22px rgba(0,0,0,0.2);
}
.card-custom img{
    height: 200px;
    object-fit: cover;
    transition: 0.4s ease;
}
.card-custom:hover img{
    transform: scale(1.08);
}
.card-body h5{
    font-weight: 600;
    font-size: 16px;
}
.quote-btn{
    border-radius: 25px;
    padding: 6px 14px;
}
</style>

<section class="second-homes-section" style="padding:50px 0; text-align:center;">
    <h2 style="color:#e63946; font-family:'cursive';">hello! namaste!</h2>
    <p style="max-width:700px; margin:auto;">
        Welcome to Nirvana Realty,<br>
        where we take pride in the signature custom-designed homes we build,
        our seamless purchase experience, and our assurance of guaranteed monthly returns.
    </p>

    <h3 style="margin-top:30px; font-size:28px; font-family:serif;">
        come experience our <br><b>SECOND HOMES</b>
    </h3>

    <div class="container mt-5">
        <div class="row g-4">
            <?php foreach($projects as $proj): ?>
                <div class="col-md-3 col-sm-6">
                    <div class="card card-custom">
                        <img src="<?= $proj['img'] ?>" class="card-img-top" alt="<?= $proj['title'] ?>">
                        <div class="card-body">
                            <h5><?= $proj['title'] ?> <span style="color:red; font-size:14px;"> <?= $proj['price'] ?> </span></h5>
                            <p>Assured Rental: <?= $proj['rental'] ?></p>
                            <p><i class="fa fa-map-marker"></i> <?= $proj['location'] ?></p>
                            <p><?= $proj['desc'] ?></p>
                            <button class="btn btn-dark btn-sm quote-btn">Get Quote</button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Added Lazy-Loading, Fade-In Animation, Button Glow, Swiper Auto-Slider -->

<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<style>
/* Fade-in Animation */
.fade-in{
    opacity:0;
    transform: translateY(20px);
    animation: fadeInMove 0.8s ease-out forwards;
}
@keyframes fadeInMove{
    to{
        opacity:1;
        transform: translateY(0);
    }
}

/* Card Hover Shadow & Scale */
.card-custom{
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.35s ease;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.card-custom:hover{
    transform: translateY(-8px);
    box-shadow: 0 8px 22px rgba(0,0,0,0.25);
}
.card-custom img{
    height: 200px;
    object-fit: cover;
    transition: 0.4s ease;
}
.card-custom:hover img{
    transform: scale(1.08);
}

/* Button Glow */
.quote-btn{
    border-radius: 25px;
    padding: 6px 14px;
    transition: 0.4s ease;
}
.quote-btn:hover{
    box-shadow: 0 0 12px rgba(0,0,0,0.4);
    transform: scale(1.05);
}
</style>

<section class="second-homes-section" style="padding:50px 0; text-align:center;">
    <h2 style="color:#e63946; font-family:'cursive';">hello! namaste!</h2>
    <p style="max-width:700px; margin:auto;">
        Welcome to Nirvana Realty,<br>
        where we take pride in the signature custom-designed homes we build,
        our seamless purchase experience, and our assurance of guaranteed monthly returns.
    </p>

    <h3 style="margin-top:30px; font-size:28px; font-family:serif;">
        come experience our <br><b>SECOND HOMES</b>
    </h3>

    <!-- Swiper Wrapper -->
    <div class="container mt-5 fade-in">
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                <?php foreach($projects as $proj): ?>
                    <div class="swiper-slide">
                        <div class="card card-custom">
                            <img loading="lazy" src="<?= $proj['img'] ?>" class="card-img-top" alt="<?= $proj['title'] ?>">
                            <div class="card-body">
                                <h5><?= $proj['title'] ?> 
                                    <span style="color:red; font-size:14px;"> <?= $proj['price'] ?> </span>
                                </h5>
                                <p>Assured Rental: <?= $proj['rental'] ?></p>
                                <p><i class="fa fa-map-marker"></i> <?= $proj['location'] ?></p>
                                <p><?= $proj['desc'] ?></p>
                                <button class="btn btn-dark btn-sm quote-btn">Get Quote</button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Swiper Navigation Buttons -->
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>

            <!-- Pagination Dots -->
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
var swiper = new Swiper(".mySwiper", {
    slidesPerView: 1,
    spaceBetween: 20,
    loop: true,
    autoplay: {
        delay: 3000,
        disableOnInteraction: false,
    },
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
    breakpoints: {
        576: { slidesPerView: 1 },
        768: { slidesPerView: 2 },
        992: { slidesPerView: 3 },
        1200: { slidesPerView: 4 }
    }
});
</script>
