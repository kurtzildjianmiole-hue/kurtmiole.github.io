<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kurt Miole - IT Student</title>
    <style>
        /* Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        
        body {
            background-color: #f8fafc; /* Light blue-gray background for calmness */
            color: #2d3748; /* Dark blue-gray for optimal readability */
            line-height: 1.6;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header */
        header {
            background-color: #1a365d; /* Deep blue for trust and professionalism */
            box-shadow: 0 2px 15px rgba(26, 54, 93, 0.2);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 100;
        }
        
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
        }
        
        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: #ffffff; /* White for high contrast */
        }
        
        .nav-links {
            display: flex;
            list-style: none;
        }
        
        .nav-links li {
            margin-left: 25px;
        }
        
        .nav-links a {
            text-decoration: none;
            color: #e2e8f0; /* Light blue-gray for good contrast */
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .nav-links a:hover {
            color: #63b3ed; /* Light blue for hover state */
        }
        
        /* Hero Section */
        .hero {
            padding: 150px 0 80px;
            text-align: center;
            background: linear-gradient(135deg, #2b6cb0 0%, #1a365d 100%); /* Blue gradient for depth */
            color: white;
        }
        
        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .hero .subtitle {
            font-size: 1.3rem;
            color: #bee3f8; /* Light blue for accent */
            margin-bottom: 10px;
        }
        
        .hero p {
            font-size: 1.1rem;
            color: #e2e8f0; /* Light gray-blue for readability */
            max-width: 600px;
            margin: 0 auto 30px;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 25px;
            background-color: #ed8936; /* Complementary orange for CTAs */
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }
        
        .btn:hover {
            background-color: #dd6b20; /* Darker orange for hover */
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(237, 137, 54, 0.3);
        }
        
        /* About Section */
        .about {
            padding: 80px 0;
            background-color: #ffffff; /* White for clean contrast */
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .section-title h2 {
            font-size: 2rem;
            margin-bottom: 10px;
            color: #2d3748; /* Dark blue-gray */
        }
        
        .section-title p {
            color: #718096; /* Medium gray for secondary text */
        }
        
        .about-content {
            display: flex;
            align-items: center;
            gap: 40px;
        }
        
        .about-text {
            flex: 1;
        }
        
        .about-text p {
            margin-bottom: 15px;
            color: #4a5568; /* Dark gray for body text */
        }
        
        .about-image {
            flex: 1;
            text-align: center;
        }
        
        .profile-img {
            width: 100%;
            max-width: 350px;
            border-radius: 10px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            border: 3px solid #e2e8f0; /* Light border */
        }
        
        /* Skills Section */
        .skills {
            padding: 80px 0;
            background-color: #f7fafc; /* Very light blue-gray background */
        }
        
        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
        }
        
        .skill-card {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            border-top: 4px solid #4299e1; /* Blue accent border */
        }
        
        .skill-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .skill-icon {
            font-size: 2.5rem;
            color: #4299e1; /* Primary blue */
            margin-bottom: 15px;
        }
        
        .skill-card h3 {
            color: #2d3748; /* Dark text for headings */
            margin-bottom: 10px;
        }
        
        .skill-card p {
            color: #718096; /* Gray for descriptions */
        }
        
        /* Contact Section */
        .contact {
            padding: 80px 0;
            background-color: #ffffff;
        }
        
        .contact-form {
            max-width: 600px;
            margin: 0 auto;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #2d3748;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #cbd5e0;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        
        .form-control:focus {
            border-color: #4299e1;
            outline: none;
            box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.2);
        }
        
        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }
        
        /* Footer */
        footer {
            background-color: #1a202c; /* Very dark blue for footer */
            color: white;
            padding: 40px 0;
            text-align: center;
        }
        
        .social-links {
            display: flex;
            justify-content: center;
            list-style: none;
            margin: 20px 0;
        }
        
        .social-links li {
            margin: 0 15px;
        }
        
        .social-links a {
            color: #cbd5e0;
            font-size: 1.2rem;
            transition: color 0.3s;
        }
        
        .social-links a:hover {
            color: #63b3ed; /* Light blue on hover */
        }
        
        .copyright {
            margin-top: 20px;
            color: #a0aec0; /* Light gray for less important text */
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .about-content {
                flex-direction: column;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .nav-links {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <nav>
                <div class="logo">Kurt Miole</div>
                <ul class="nav-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#skills">Skills</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <h1>Kurt Zildjian Miole</h1>
            <div class="subtitle">2nd Year IT Student</div>
            <p>Aspiring developer passionate about creating solutions through code and technology</p>
            <a href="#contact" class="btn">Get In Touch</a>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="container">
            <div class="section-title">
                <h2>About Me</h2>
                <p>Get to know more about my journey in IT</p>
            </div>
            <div class="about-content">
                <div class="about-text">
                    <p>Hello! I'm Kurt, a second-year Information Technology student currently diving deep into the world of programming, networking, and system design. My journey in IT started with curiosity about how websites and applications work, and it has grown into a passion for creating digital solutions.</p>
                    <p>As a student, I'm constantly learning new technologies and methodologies. I've completed coursework in programming fundamentals, database management, and web development. I'm particularly interested in front-end development and user experience design.</p>
                    <p>When I'm not studying or coding, you can find me exploring new tech trends, working on personal projects, or collaborating with classmates on assignments. I believe that the best way to learn is by doing, so I'm always looking for opportunities to apply my knowledge to real-world problems.</p>
                </div>
                <div class="about-image">
                    <img src="https://scontent-mnl3-1.xx.fbcdn.net/v/t39.30808-6/475759006_1153478796119352_4424979990037111649_n.jpg?_nc_cat=104&ccb=1-7&_nc_sid=a5f93a&_nc_eui2=AeHPCrdcEt2H7o6fcBXuJbJxKoduGfil6qYqh24Z-KXqph2vmYGIpGjmBH00FM5n_tvbwnB0l8eKCqOIVFHc8GYy&_nc_ohc=g30f1ugXtrUQ7kNvwH2uk6m&_nc_oc=AdlwX9E67_b2szI2lRYXkOa99Iu_G6ns0r1C4coaBcP7N2Lmy-sUoeJH2aQaKfTHC94&_nc_zt=23&_nc_ht=scontent-mnl3-1.xx&_nc_gid=wV3NutL00cFirQj2KT24Yg&oh=00_AfdMXyo5yuJ-IiLJzjL00x3951rX2ZnX56R_W3NiqeH9tQ&oe=68F12751" alt="Kurt Miole" class="profile-img">
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section class="skills" id="skills">
        <div class="container">
            <div class="section-title">
                <h2>My Skills</h2>
                <p>Technologies and tools I'm learning</p>
            </div>
            <div class="skills-grid">
                <div class="skill-card">
                    <div class="skill-icon">💻</div>
                    <h3>Web Development</h3>
                    <p>HTML, CSS, JavaScript</p>
                </div>
                <div class="skill-card">
                    <div class="skill-icon">📊</div>
                    <h3>Database</h3>
                    <p>MySQL, Database Design</p>
                </div>
                <div class="skill-card">
                    <div class="skill-icon">🖥️</div>
                    <h3>Programming</h3>
                    <p>Java, Python, C++</p>
                </div>
                <div class="skill-card">
                    <div class="skill-icon">🔧</div>
                    <h3>Tools</h3>
                    <p>Git, VS Code, Figma</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="container">
            <div class="section-title">
                <h2>Contact Me</h2>
                <p>Get in touch for collaborations or questions</p>
            </div>
            <form class="contact-form">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" class="form-control" placeholder="Your Name">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" class="form-control" placeholder="Your Email">
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" class="form-control" placeholder="Your Message"></textarea>
                </div>
                <button type="submit" class="btn">Send Message</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="logo">Kurt Miole</div>
            <ul class="social-links">
                <li><a href="#">LinkedIn</a></li>
                <li><a href="#">GitHub</a></li>
                <li><a href="#">Twitter</a></li>
                <li><a href="#">Instagram</a></li>
            </ul>
            <div class="copyright">
                <p>&copy; 2023 Kurt Zildjian Miole. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Simple form submission handler
        document.querySelector('.contact-form').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your message! I will get back to you soon.');
            this.reset();
        });
        
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>