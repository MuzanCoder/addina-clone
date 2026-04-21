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

        const grid = document.querySelector('.tp-grid');
const leftBtn = document.querySelector('.tp-arrow.left');
const rightBtn = document.querySelector('.tp-arrow.right');

rightBtn.onclick = () => {
    grid.scrollBy({ left: 250, behavior: 'smooth' });
};

leftBtn.onclick = () => {
    grid.scrollBy({ left: -250, behavior: 'smooth' });
};

// 🔥 Set your target date (change this)
    const targetDate = new Date("2026-05-01 00:00:00").getTime();

    const timer = setInterval(() => {
        const now = new Date().getTime();
        const distance = targetDate - now;

        // Time calculations
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance / (1000 * 60 * 60)) % 24);
        const minutes = Math.floor((distance / (1000 * 60)) % 60);
        const seconds = Math.floor((distance / 1000) % 60);

        // Update UI
        document.getElementById("days").innerText = days;
        const format = (num) => num < 10 ? "0" + num : num;

document.getElementById("days").innerText = format(days);
document.getElementById("hours").innerText = format(hours);
document.getElementById("minutes").innerText = format(minutes);
document.getElementById("seconds").innerText = format(seconds);
        document.getElementById("minutes").innerText = minutes;
        document.getElementById("seconds").innerText = seconds;

        // Stop when finished
        if (distance < 0) {
            clearInterval(timer);
            document.querySelector(".timer").innerHTML = "EXPIRED";
        }
    }, 1000);

    </script>

</body>
</html>