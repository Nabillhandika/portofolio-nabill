<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio | NH</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        /* --- CORE STYLES --- */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Poppins', sans-serif;
            background: #0f0c29;
            color: #ffffff;
            overflow-x: hidden;
        }

        /* --- BACKGROUND & PARTICLES --- */
        .bg-animate {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(-45deg, #0f0c29, #302b63, #24243e, #00d2ff);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            z-index: -2;
        }
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        #particles-js { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1; }

        /* --- NAVBAR --- */
        .navbar {
            position: fixed; top: 0; width: 100%; padding: 20px 8%;
            display: flex; justify-content: space-between; align-items: center;
            z-index: 9999; background: rgba(15, 12, 41, 0.2); backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .nav-logo { text-decoration: none; }
        .logo-box {
            width: 45px; height: 45px; border: 2px solid rgba(255, 255, 255, 0.2);
            display: flex; justify-content: center; align-items: center;
            font-weight: 800; font-size: 1.2rem; color: #fff; position: relative;
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .logo-box span { color: #00d2ff; }
        .logo-box::before {
            content: ''; position: absolute; top: -5px; right: -5px;
            width: 10px; height: 10px; border-top: 2px solid #00d2ff; border-right: 2px solid #00d2ff;
        }
        .nav-logo:hover .logo-box { border-color: #00d2ff; transform: rotate(10deg); box-shadow: 0 0 20px rgba(0, 210, 255, 0.3); }

        .nav-links { display: flex; list-style: none; gap: 30px; align-items: center; }
        .nav-links a { text-decoration: none; color: #fff; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 2px; transition: 0.3s; opacity: 0.6; }
        .nav-links a:hover { opacity: 1; color: #00d2ff; }

        /* --- SOCIAL SIDEBAR --- */
        .social-sidebar { position: fixed; left: 40px; bottom: 0; display: flex; flex-direction: column; gap: 20px; align-items: center; z-index: 999; }
        .social-sidebar a { color: #fff; font-size: 1.2rem; opacity: 0.4; transition: 0.3s; }
        .social-sidebar a:hover { opacity: 1; color: #00d2ff; transform: translateY(-5px); }
        .vertical-line { width: 1px; height: 100px; background: linear-gradient(to bottom, #00d2ff, transparent); }

        /* --- CONTENT CARDS --- */
        section { min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 100px 20px; }
        .content-card {
            background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1); padding: 60px 50px; border-radius: 40px;
            box-shadow: 0 40px 100px rgba(0,0,0,0.4); width: 100%; max-width: 900px;
        }
        .hero-card { text-align: center; max-width: 500px; }
        .profile-img {
            width: 150px; height: 150px; border-radius: 50%; border: 4px solid #00d2ff;
            margin-bottom: 30px; box-shadow: 0 0 40px rgba(0, 210, 255, 0.3); object-fit: cover;
        }

        /* --- GRID & LISTS --- */
        .about-grid { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 50px; }
        h2 { color: #00d2ff; margin-bottom: 30px; font-size: 2.2rem; font-weight: 800; }
        .about-text p { line-height: 1.9; opacity: 0.7; margin-bottom: 20px; }
        .contact-item { display: flex; align-items: center; gap: 15px; margin-bottom: 15px; font-size: 0.9rem; }
        .contact-item i { color: #00d2ff; width: 20px; font-size: 1.1rem; }

        .skill-item { margin-bottom: 30px; }
        .skill-bar { height: 8px; background: rgba(255,255,255,0.05); border-radius: 10px; overflow: hidden; margin-top: 12px; }
        .skill-progress { height: 100%; background: linear-gradient(90deg, #00d2ff, #0072ff); width: 0; transition: width 2s cubic-bezier(0.22, 1, 0.36, 1); }

        /* --- PROJECT ANIMATION --- */
        .project-item { 
            display: flex; background: rgba(255,255,255,0.05); border-radius: 25px; 
            overflow: hidden; align-items: center; border: 1px solid rgba(255,255,255,0.1); 
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
        }
        .project-item:hover { 
            border-color: #00d2ff; transform: translateY(-10px); 
            box-shadow: 0 20px 40px rgba(0, 210, 255, 0.2); 
            background: rgba(255, 255, 255, 0.08); 
        }

        /* --- FAQ STYLES --- */
        .faq-item {
            background: rgba(255, 255, 255, 0.05); border-radius: 15px;
            margin-bottom: 15px; overflow: hidden; border: 1px solid rgba(255, 255, 255, 0.1);
            transition: 0.3s;
        }
        .faq-question {
            padding: 20px; cursor: pointer; display: flex;
            justify-content: space-between; align-items: center;
            font-weight: 600; transition: 0.3s;
        }
        .faq-question:hover { background: rgba(0, 210, 255, 0.1); }
        .faq-answer {
            padding: 0 20px; max-height: 0; overflow: hidden;
            transition: 0.3s ease-out; opacity: 0;
            font-size: 0.9rem; line-height: 1.6; color: rgba(255,255,255,0.7);
        }
        .faq-item.active .faq-answer { padding: 0 20px 20px 20px; max-height: 200px; opacity: 1; }
        .faq-item.active i { transform: rotate(180deg); color: #00d2ff; }

        /* --- FORM STYLES --- */
        .contact-form input, .contact-form textarea {
            width: 100%; padding: 15px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1);
            background: rgba(255,255,255,0.05); color: white; outline: none; transition: 0.3s;
        }
        .btn-link {
            display: inline-block; width: 100%; background: #00d2ff; color: #000; text-decoration: none;
            padding: 18px; border-radius: 20px; font-weight: 800; transition: 0.4s; text-align: center;
            margin-top: 20px; text-transform: uppercase; letter-spacing: 1px; border: none; cursor: pointer;
        }
        .btn-link:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0, 210, 255, 0.4); }

        @media (max-width: 768px) { 
            .navbar, .social-sidebar { display: none; } 
            .about-grid { grid-template-columns: 1fr; } 
            .project-item { flex-direction: column; text-align: center; }
        }
        /* ===== TRANSISI HALUS HOME → ABOUT ===== */
#home {
    position: relative;
}

#home::after {
    content: '';
    position: absolute;
    bottom: -1px;
    left: 0;
    width: 100%;
    height: 120px;
    background: linear-gradient(
        to bottom,
        rgba(15,12,41,0),
        rgba(15,12,41,0.6),
        #0f0c29
    );
    pointer-events: none;
}
/* ===== END TRANSISI ===== */

    </style>
</head>
<body>

    <!-- SCROLL SIDE NAVIGATION -->
    <div class="scroll-nav">
        <a href="#home" data-label="Home"></a>
        <a href="#about" data-label="About"></a>
        <a href="#skills" data-label="Skills"></a>
        <a href="#projects" data-label="Projects"></a>
        <a href="#faq" data-label="FAQ"></a>
        <a href="#contact" data-label="Contact"></a>
    </div>
    <!-- END SCROLL NAVIGATION -->

    <nav class="navbar">


        <a href="#" class="nav-logo"><div class="logo-box">N<span>H</span></div></a>
        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#skills">Skills</a></li>
            <li><a href="#projects">Projects</a></li>
            <li><a href="#faq">FAQ</a></li>
            <li><a href="#contact">Contact</a></li>
            <li><a href="/" style="color: #ff4d4d; font-weight: 800; opacity: 1;">LOGOUT</a></li>
        </ul>
    </nav>

    <div class="social-sidebar" data-aos="fade-up" data-aos-delay="1000">
        <a href="https://instagram.com/nabill.hndk" target="_blank"><i class="fab fa-instagram"></i></a>
        <a href="https://github.com/nabillhandika" target="_blank"><i class="fab fa-github"></i></a>
        <a href="https://www.tiktok.com/@gar44444?is_from_webapp=1&sender_device=pc" target="_blank"><i class="fab fa-tiktok"></i></a>
        <div class="vertical-line"></div>
    </div>

    <div class="bg-animate"></div>
    <div id="particles-js"></div>

    <section id="home">
        <div class="content-card hero-card" data-aos="zoom-in" id="tilt-card">
            <img src="{{ asset('img/profil.jpg') }}" class="profile-img" alt="Nabill Handika">
            <h1 id="typing-text" style="font-size: 2.5rem; min-height: 45px;"></h1>
            <p style="opacity: 0.5; letter-spacing: 4px; text-transform: uppercase; font-size: 0.75rem; margin: 20px 0;">Digital Developer & Creator</p>
            <a href="#about" class="btn-link">View My Profile <i class="fas fa-arrow-right" style="margin-left:10px"></i></a>
        </div>
    </section>

    <section id="about">
        <div class="content-card" data-aos="fade-up">
            <div class="about-grid">
                <div class="about-text">
                    <h2>Tentang Saya</h2>
                    <p>Halo! Saya <strong>Nabill Handika</strong>. Pengembang yang fokus pada estetika minimalis.</p>
                    <p>Saya percaya bahwa desain yang bersih (clean) adalah kunci dari pengalaman pengguna yang profesional.</p>
                </div>
                <div class="about-contact">
                    <h3 style="color:#00d2ff; margin-bottom:25px; font-weight:800;">Get In Touch</h3>
                    <div class="contact-list">
                        <div class="contact-item"><i class="fas fa-envelope"></i> <span>nabillhandika57@gmail.com</span></div>
                        <div class="contact-item"><i class="fas fa-map-marker-alt"></i> <span>Indonesia</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="skills">
        <div class="content-card" data-aos="fade-right">
            <h2>Keahlian</h2>
            <div class="skill-item">
                <p style="font-weight:700; opacity:0.9">Web Development <span style="float:right; color:#00d2ff">85%</span></p>
                <div class="skill-bar"><div class="skill-progress" data-width="85%"></div></div>
            </div>
            <div class="skill-item">
                <p style="font-weight:700; opacity:0.9">UI/UX Design <span style="float:right; color:#00d2ff">90%</span></p>
                <div class="skill-bar"><div class="skill-progress" data-width="90%"></div></div>
            </div>
        </div>
    </section>

    <section id="projects">
        <div class="content-card" data-aos="zoom-in">
            <h2>Projek Terbaru</h2>
            <div style="margin-top: 30px; display: grid; gap: 20px;">
                <div class="project-item">
                    <div style="width: 100px; height: 100px; background: linear-gradient(45deg, #00d2ff, #0072ff); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fas fa-rocket" style="font-size: 2rem; color: #fff;"></i>
                    </div>
                    <div style="padding: 20px;">
                        <h3 style="font-size: 1rem;">Personal Brand Web</h3>
                        <p style="font-size: 0.75rem; opacity: 0.6;">Website portofolio interaktif yang sedang kita bangun ini.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="faq">
        <div class="content-card" data-aos="fade-up">
            <h2>FAQ</h2>
            <div style="margin-top: 30px;">
                <div class="faq-item">
                    <div class="faq-question">Berapa lama pengerjaan satu website? <i class="fas fa-chevron-down"></i></div>
                    <div class="faq-answer">Tergantung tingkat kesulitan, biasanya sekitar 3-7 hari kerja untuk landing page yang responsif.</div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">Apakah desain bisa request sesuai keinginan? <i class="fas fa-chevron-down"></i></div>
                    <div class="faq-answer">Tentu! Saya bekerja berdasarkan brief dari klien agar hasil akhirnya sesuai dengan identitas brand kamu.</div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">Metode pembayaran apa yang tersedia? <i class="fas fa-chevron-down"></i></div>
                    <div class="faq-answer">Saya menerima transfer bank, e-wallet (Dana/OVO/GoPay), atau metode lain yang disepakati bersama.</div>
                </div>
            </div>
        </div>
    </section>

    <section id="contact">
        <div class="content-card" data-aos="fade-up">
            <h2>Kontak</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 40px; margin-top: 30px;">
                <div>
                    <p style="opacity: 0.7; margin-bottom: 30px;">Ada projek menarik? Ayo diskusikan bersama!</p>
                    <div class="contact-item"><i class="fab fa-whatsapp"></i> <span>+62 812 XXXX XXXX</span></div>
                    <div class="contact-item"><i class="fas fa-envelope"></i> <span>nabillhandika57@gmail.com</span></div>
                </div>
                <form class="contact-form" id="mainContactForm">
                    <input type="text" id="senderName" placeholder="Nama" style="margin-bottom: 15px;" required>
                    <input type="email" id="senderEmail" placeholder="Email" style="margin-bottom: 15px;" required>
                    <textarea id="senderMessage" placeholder="Pesan Anda" rows="4" style="margin-bottom: 15px; resize: none;" required></textarea>
                    <button type="submit" class="btn-link">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </section>

    <footer style="padding: 50px 20px; text-align: center; opacity: 0.5; font-size: 0.8rem;">
        <p>&copy; 2026 Nabill Handika. All Rights Reserved.</p>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.7.0/vanilla-tilt.min.js"></script>

    <script>
        AOS.init({ duration: 1200, once: false });
        const nameText = "Nabill Handika";
        let i = 0;
        function typing() {
            if (i < nameText.length) {
                const el = document.getElementById("typing-text");
                if(el) { el.innerHTML += nameText.charAt(i); i++; setTimeout(typing, 150); }
            }
        }

        // LOGIKA KONTAK KE BACKEND
        document.getElementById('mainContactForm')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const dataForm = {
                nama: document.getElementById('senderName').value,
                email: document.getElementById('senderEmail').value,
                pesan: document.getElementById('senderMessage').value
            };
            try {
                const response = await fetch('http://localhost:5000/api/kontak', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(dataForm)
                });
                const hasil = await response.json();
                alert(hasil.message);
                e.target.reset();
            } catch (err) {
                alert("Gagal konek ke server!");
            }
        });

        // FAQ LOGIC
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const item = question.parentElement;
                item.classList.toggle('active');
            });
        });

        window.onload = function() {
            typing();
            particlesJS("particles-js", {
                "particles": {
                    "number": { "value": 50 },
                    "color": { "value": "#00d2ff" },
                    "opacity": { "value": 0.3 },
                    "line_linked": { "enable": true, "color": "#00d2ff", "opacity": 0.2 }
                }
            });
            VanillaTilt.init(document.querySelector("#tilt-card"), { max: 10, speed: 400, glare: true, "max-glare": 0.2 });
        };
        window.addEventListener('scroll', () => {
            document.querySelectorAll('.skill-progress').forEach(bar => {
                const pos = bar.getBoundingClientRect().top;
                if(pos < window.innerHeight - 100) { bar.style.width = bar.getAttribute('data-width'); }
            });
        });
    </script>
</body>
</html>