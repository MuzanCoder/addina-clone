<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Addina Clone</title>
    

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    
</head>

<body>

    <!-- GLOBAL PARTS -->
    @include('partials.topbar')
    @include('partials.navbar')

    <!-- PAGE CONTENT -->
    @yield('content')

    <!-- ALL SCRIPTS -->
    <script>

        /* =========================
           HERO SLIDER
        ========================= */
        let currentHero = 0;

        function changeSlide(index) {
            const slides = document.querySelectorAll('.hero-slide');
            const dots = document.querySelectorAll('.dot');

            slides.forEach((slide, i) => {
                slide.classList.remove('active');
                if (dots[i]) dots[i].classList.remove('active');
            });

            if (slides[index]) slides[index].classList.add('active');
            if (dots[index]) dots[index].classList.add('active');

            currentHero = index;
        }

        // AUTO HERO SLIDE
        setInterval(() => {
            const slides = document.querySelectorAll('.hero-slide');
            const dots = document.querySelectorAll('.dot');

            if (slides.length === 0) return;

            slides[currentHero].classList.remove('active');
            if (dots[currentHero]) dots[currentHero].classList.remove('active');

            currentHero = (currentHero + 1) % slides.length;

            slides[currentHero].classList.add('active');
            if (dots[currentHero]) dots[currentHero].classList.add('active');
        }, 3000);



        /* =========================
           TESTIMONIAL SLIDER
        ========================= */
        let currentTestimonial = 1;

        function updateTestimonial() {
            const cards = document.querySelectorAll('.testimonial-card');

            cards.forEach((card, i) => {
                card.classList.remove('active');

                if (i === currentTestimonial) {
                    card.classList.add('active');
                }
            });
        }

        function slideLeft() {
            const cards = document.querySelectorAll('.testimonial-card');

            if (cards.length === 0) return;

            currentTestimonial =
                (currentTestimonial - 1 + cards.length) % cards.length;

            updateTestimonial();
        }

        function slideRight() {
            const cards = document.querySelectorAll('.testimonial-card');

            if (cards.length === 0) return;

            currentTestimonial =
                (currentTestimonial + 1) % cards.length;

            updateTestimonial();
        }

        // AUTO TESTIMONIAL SLIDE
        setInterval(() => {
            slideRight();
        }, 4000);

    </script>

</body>
</html>