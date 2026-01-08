<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Professional 3D Image Gallery</title>

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background: radial-gradient(circle at top, #1b1f2a, #0d0f16);
            font-family: system-ui;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #fff;
        }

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
    </style>
</head>

<body>

    <!-- ===== GALLERY 1 ===== -->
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

    <!-- ===== GALLERY 2 (Optional) ===== -->
    <!-- <div class="gallery">
        <div class="scene">
            <div class="carousel">
                <figure> <img src="images/3d_view/9.jpg"></figure>
                <figure> <img src="images/3d_view/10.jpg"></figure>
                <figure><img src="images/3d_view/11.jpg"></figure>
                <figure><img src="images/3d_view/12.jpg"></figure>
                <figure><img src="images/3d_view/13.jpg"></figure>
                <figure><img src="images/3d_view/14.jpg"></figure>
                <figure><img src="images/3d_view/15.jpg"></figure>
                <figure><img src="images/3d_view/16.jpg"></figure>
            </div>
        </div>
    </div> -->

    <!-- ===== FULLSCREEN MODAL ===== -->
    <!-- FULLSCREEN GALLERY MODAL -->
    <div class="gallery-modal" id="galleryModal">
        <img id="galleryModalImg" alt="">
    </div>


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


</body>

</html>