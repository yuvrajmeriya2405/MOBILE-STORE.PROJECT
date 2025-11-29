<?php
include 'header.php';
?>

<section class="about-section">
    <canvas id="particle-canvas"></canvas>
    <div class="background-shapes">
        <span class="shape circle"></span>
        <span class="shape square"></span>
        <span class="shape triangle"></span>
    </div>

    <div class="about-card">
        <h1>About Mobile Store</h1>
        <p>
            <strong>Mobile Store</strong> is your ultimate destination for the latest smartphones, accessories, and
            mobile solutions. We provide high-quality products, reliable services, and a seamless shopping experience to
            all our customers.
        </p>

        <div class="features">
            <div class="feature-item slide-in">
                <i class="fas fa-mobile-alt"></i>
                <h3>Latest Mobiles</h3>
                <p>Get the newest smartphones from top brands at the best prices.</p>
            </div>
            <div class="feature-item slide-in">
                <i class="fas fa-shipping-fast"></i>
                <h3>Fast Delivery</h3>
                <p>Quick and safe delivery of your orders right to your doorstep.</p>
            </div>
            <div class="feature-item slide-in">
                <i class="fas fa-headset"></i>
                <h3>Customer Support</h3>
                <p>Friendly support team available to assist you anytime.</p>
            </div>
        </div>
    </div>
</section>

<!-- About Section Styles -->
<style>
    /* Section & background */
    .about-section {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 90vh;
        padding: 50px 20px;
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #0d47a1, #000000ff);
        overflow: hidden;
    }

    #particle-canvas {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 0;
    }

    .background-shapes .shape {
        position: absolute;
        opacity: 0.05;
        z-index: 1;
        animation: float 12s infinite linear;
    }

    .background-shapes .circle {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: #fff;
        top: 10%;
        left: 15%;
    }

    .background-shapes .square {
        width: 120px;
        height: 120px;
        background: #fff;
        top: 70%;
        left: 80%;
    }

    .background-shapes .triangle {
        width: 0;
        height: 0;
        border-left: 70px solid transparent;
        border-right: 70px solid transparent;
        border-bottom: 120px solid #fff;
        top: 50%;
        left: 40%;
    }

    @keyframes float {
        0% {
            transform: translateY(0px) rotate(0deg);
        }

        50% {
            transform: translateY(-20px) rotate(180deg);
        }

        100% {
            transform: translateY(0px) rotate(360deg);
        }
    }

    .about-card {
        position: relative;
        background: #fff;
        padding: 50px 40px;
        border-radius: 20px;
        max-width: 950px;
        text-align: center;
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.3);
        z-index: 2;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .about-card:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
    }

    .about-card h1 {
        font-size: 40px;
        color: #0d47a1;
        margin-bottom: 25px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .about-card p {
        font-size: 18px;
        line-height: 1.7;
        color: #333;
        margin-bottom: 40px;
    }

    .features {
        display: flex;
        justify-content: space-around;
        flex-wrap: wrap;
        gap: 30px;
    }

    .feature-item {
        background: #f0f8ff;
        padding: 25px;
        border-radius: 15px;
        width: 260px;
        transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
        opacity: 0;
        transform: translateY(50px);
        cursor: pointer;
    }

    .feature-item:hover {
        transform: translateY(-12px) scale(1.1);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
        background: linear-gradient(135deg, #e3f2fd, #bbdefb);
    }

    .feature-item i {
        font-size: 50px;
        color: #0d47a1;
        margin-bottom: 15px;
        transition: transform 0.5s, color 0.5s;
    }

    .feature-item:hover i {
        transform: rotate(-20deg) scale(1.4) translateY(-8px);
        color: #1976d2;
    }

    .feature-item h3 {
        font-size: 22px;
        color: #0d47a1;
        margin-bottom: 12px;
    }

    .feature-item p {
        font-size: 16px;
        color: #555;
    }

    .slide-in.show {
        opacity: 1;
        transform: translateY(0);
        transition: all 0.8s ease-out;
    }

    @media (max-width:768px) {
        .features {
            flex-direction: column;
            align-items: center;
        }
    }
</style>

<!-- FontAwesome -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<!-- Slide-in Intersection Observer -->
<script>
    const features = document.querySelectorAll('.slide-in');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => { if (entry.isIntersecting) { entry.target.classList.add('show'); } });
    }, { threshold: 0.3 });
    features.forEach(feature => observer.observe(feature));
</script>

<!-- Particle background -->
<script>
    const canvas = document.getElementById('particle-canvas');
    const ctx = canvas.getContext('2d');
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;

    let particlesArray = [];
    const colors = ['#ffffff', '#bbdefb', '#90caf9'];

    class Particle {
        constructor() {
            this.x = Math.random() * canvas.width;
            this.y = Math.random() * canvas.height;
            this.size = Math.random() * 3 + 1;
            this.speedX = (Math.random() - 0.5) * 0.5;
            this.speedY = (Math.random() - 0.5) * 0.5;
            this.color = colors[Math.floor(Math.random() * colors.length)];
        }
        update() {
            this.x += this.speedX; this.y += this.speedY;
            if (this.x < 0) this.x = canvas.width;
            if (this.x > canvas.width) this.x = 0;
            if (this.y < 0) this.y = canvas.height;
            if (this.y > canvas.height) this.y = 0;
        }
        draw() { ctx.fillStyle = this.color; ctx.beginPath(); ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2); ctx.fill(); }
    }

    function init() { particlesArray = []; for (let i = 0; i < 80; i++) { particlesArray.push(new Particle()); } }
    function animate() { ctx.clearRect(0, 0, canvas.width, canvas.height); particlesArray.forEach(p => { p.update(); p.draw(); }); requestAnimationFrame(animate); }
    init(); animate();

    window.addEventListener('resize', () => { canvas.width = window.innerWidth; canvas.height = window.innerHeight; init(); animate(); });
</script>

<?php
include 'footer.php';
?>