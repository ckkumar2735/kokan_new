


















<?php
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
    ]
];
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Amenities with Modal Popup</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f5f5f5;
}

/* Section */
.amenities-ref{
    background:#fafafa;
}

/* Card */
.amenity-card-ref{
    background:#fff;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    transition:0.4s ease;
    position:relative;
    cursor:pointer;
}

.amenity-card-ref:hover{
    transform:translateY(-10px);
    box-shadow:0 20px 45px rgba(0,0,0,0.15);
}

/* Image */
.amenity-icon{
    width:100%;
    height:220px;
    overflow:hidden;
}

.amenity-icon img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:0.5s ease;
}

.amenity-card-ref:hover img{
    transform:scale(1.12);
}

/* Overlay */
.amenity-overlay{
    position:absolute;
    inset:0;
    background:linear-gradient(to top, rgba(0,0,0,0.85), rgba(0,0,0,0.2));
    display:flex;
    flex-direction:column;
    justify-content:flex-end;
    padding:20px;
    color:#fff;
    opacity:0;
    transition:0.4s ease;
}

.amenity-card-ref:hover .amenity-overlay{
    opacity:1;
}

.amenity-overlay h5{
    font-size:18px;
    font-weight:600;
    margin-bottom:6px;
}

.amenity-overlay p{
    font-size:14px;
    margin:0;
}
</style>
</head>

<body>

<section class="py-5 amenities-ref">
    <div class="container">
        <h2 class="text-center fw-bold mb-2">Our Amenities</h2>
        <p class="text-center text-muted mb-5">Thoughtfully designed for comfortable living</p>

        <div class="row g-4 justify-content-center">
            <?php foreach ($amenities as $item) { ?>
            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="amenity-card-ref"
                     data-bs-toggle="modal"
                     data-bs-target="#amenityModal"
                     data-title="<?php echo $item['title']; ?>"
                     data-desc="<?php echo $item['desc']; ?>"
                     data-img="<?php echo $item['img']; ?>">

                    <div class="amenity-icon">
                        <img src="<?php echo $item['img']; ?>" alt="<?php echo $item['title']; ?>">
                    </div>

                    <div class="amenity-overlay">
                        <h5><?php echo $item['title']; ?></h5>
                        <p><?php echo $item['desc']; ?></p>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<!-- Modal -->
<div class="modal fade" id="amenityModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content rounded-4 overflow-hidden">

      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold" id="amenityTitle"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body p-0">
        <img id="amenityImage" class="w-100" style="height:350px;object-fit:cover;">
        <div class="p-4">
          <p id="amenityDesc" class="text-muted mb-0"></p>
        </div>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.querySelectorAll('.amenity-card-ref').forEach(card => {
    card.addEventListener('click', function () {
        document.getElementById('amenityTitle').innerText = this.dataset.title;
        document.getElementById('amenityDesc').innerText  = this.dataset.desc;
        document.getElementById('amenityImage').src       = this.dataset.img;
    });
});
</script>

</body>
</html>
