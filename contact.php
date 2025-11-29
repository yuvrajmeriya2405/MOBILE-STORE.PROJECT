<?php
include 'header.php';
?>

<section class="contact-section">
    <canvas id="particle-canvas"></canvas>
    <div class="background-shapes">
        <span class="shape circle"></span>
        <span class="shape square"></span>
        <span class="shape triangle"></span>
    </div>

    <div class="contact-card">
        <h1>Contact Us</h1>
        <p>Have any questions or need assistance? Reach out to us and we'll get back to you promptly.</p>

        <?php if(isset($_GET['success'])){ ?>
            <p style="color:green; text-align:center; font-weight:bold;">Thank you! Your message has been sent.</p>
        <?php } ?>

        <div class="contact-container">
            <form method="POST" action="send-contact.php" class="contact-form">
                <input type="text" name="name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email" required>
                <input type="text" name="subject" placeholder="Subject" required>
                <textarea name="message" placeholder="Message" rows="5" required></textarea>
                <button type="submit">Send Message</button>
            </form>

            <div class="contact-info slide-in">
                <h3>Our Info</h3>
                <p><strong>Address:</strong> 123 Mobile Store Street, City, Country</p>
                <p><strong>Email:</strong> support@mobilestore.com</p>
                <p><strong>Phone:</strong> +91 9876543210</p>
            </div>
        </div>
    </div>
</section>

<style>
/* Section & background */
.contact-section {
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 90vh;
    padding: 50px 20px;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #0d47a1, #1976d2);
    overflow: hidden;
}

#particle-canvas { position: absolute; top:0; left:0; width:100%; height:100%; z-index:0; }

/* Floating shapes */
.background-shapes .shape {
    position: absolute;
    opacity: 0.05;
    z-index:1;
    animation: float 12s infinite linear;
}
.background-shapes .circle { width:150px;height:150px;border-radius:50%;background:#fff;top:10%;left:15%; }
.background-shapes .square { width:120px;height:120px;background:#fff;top:70%;left:80%; }
.background-shapes .triangle { width:0;height:0;border-left:70px solid transparent;border-right:70px solid transparent;border-bottom:120px solid #fff;top:50%;left:40%; }
@keyframes float { 0%{transform:translateY(0) rotate(0);} 50%{transform:translateY(-20px) rotate(180deg);} 100%{transform:translateY(0) rotate(360deg);} }

/* Card */
.contact-card {
    position: relative;
    background:#fff;
    padding:50px 40px;
    border-radius:20px;
    max-width:950px;
    text-align:center;
    box-shadow:0 12px 40px rgba(0,0,0,0.3);
    z-index:2;
    transition: transform 0.3s, box-shadow 0.3s;
}
.contact-card:hover { transform:translateY(-5px) scale(1.02); box-shadow:0 20px 50px rgba(0,0,0,0.35);}
.contact-card h1 { font-size:40px; color:#0d47a1; margin-bottom:25px; text-transform:uppercase; letter-spacing:1px; }
.contact-card p { font-size:18px; color:#333; margin-bottom:40px; line-height:1.7; }

/* Container */
.contact-container { display:flex; gap:30px; flex-wrap:wrap; justify-content:center; }
.contact-form { flex:1; min-width:280px; }
.contact-form input, .contact-form textarea { width:100%; padding:12px; margin-bottom:15px; border-radius:8px; border:1px solid #ccc; font-size:16px; transition:all 0.3s; }
.contact-form input:focus, .contact-form textarea:focus { outline:none; border-color:#1976d2; box-shadow:0 0 8px rgba(25,118,210,0.3); }
.contact-form button { padding:15px 25px; font-size:16px; font-weight:600; border:none; border-radius:8px; background:linear-gradient(135deg,#28a745,#1e7e34); color:#fff; cursor:pointer; transition: transform 0.3s, box-shadow 0.3s; }
.contact-form button:hover { transform:translateY(-3px) scale(1.03); box-shadow:0 10px 25px rgba(0,0,0,0.3); }

/* Contact Info */
.contact-info { flex:1; min-width:250px; text-align:left; background:#f0f8ff; padding:25px; border-radius:15px; box-shadow:0 6px 20px rgba(0,0,0,0.1); opacity:0; transform:translateY(50px); }
.contact-info h3 { font-size:24px; color:#0d47a1; margin-bottom:15px; }
.contact-info p { font-size:16px; color:#555; margin:8px 0; }

/* Slide-in animation */
.slide-in.show { opacity:1; transform:translateY(0); transition:all 0.8s ease-out; }

/* Responsive */
@media(max-width:768px){ .contact-container { flex-direction:column; align-items:center; } }
</style>

<!-- FontAwesome -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<!-- Slide-in Intersection Observer -->
<script>
const slideItems = document.querySelectorAll('.slide-in');
const observer = new IntersectionObserver((entries)=> {
    entries.forEach(entry => { if(entry.isIntersecting){ entry.target.classList.add('show'); } });
},{ threshold:0.3 });
slideItems.forEach(item => observer.observe(item));
</script>

<!-- Particle background animation -->
<script>
const canvas = document.getElementById('particle-canvas');
const ctx = canvas.getContext('2d');
canvas.width = window.innerWidth;
canvas.height = window.innerHeight;

let particlesArray = [];
const colors = ['#ffffff','#bbdefb','#90caf9'];

class Particle {
    constructor(){
        this.x=Math.random()*canvas.width;
        this.y=Math.random()*canvas.height;
        this.size=Math.random()*3+1;
        this.speedX=(Math.random()-0.5)*0.5;
        this.speedY=(Math.random()-0.5)*0.5;
        this.color=colors[Math.floor(Math.random()*colors.length)];
    }
    update(){
        this.x+=this.speedX; this.y+=this.speedY;
        if(this.x<0)this.x=canvas.width; if(this.x>canvas.width)this.x=0;
        if(this.y<0)this.y=canvas.height; if(this.y>canvas.height)this.y=0;
    }
    draw(){ ctx.fillStyle=this.color; ctx.beginPath(); ctx.arc(this.x,this.y,this.size,0,Math.PI*2); ctx.fill(); }
}

function init(){ particlesArray=[]; for(let i=0;i<80;i++){particlesArray.push(new Particle());} }
function animate(){ ctx.clearRect(0,0,canvas.width,canvas.height); particlesArray.forEach(p=>{p.update();p.draw();}); requestAnimationFrame(animate);}
init(); animate();
window.addEventListener('resize', ()=>{ canvas.width=window.innerWidth; canvas.height=window.innerHeight; init(); animate(); });
</script>

<?php
include 'footer.php';
?>
