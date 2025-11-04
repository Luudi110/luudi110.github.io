<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Luudi_110 - FiveM Server & Website Udvikler. Portfolio med projekter, færdigheder og kontakt information.">
    <meta name="keywords" content="FiveM, Lua, Web Development, PHP, JavaScript, 3D Development">
    <meta name="author" content="Luudi_110">
    <title>Luudi_110 | FiveM & Web Developer</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Sticky Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <h2>Luudi_110</h2>
            </div>
            <ul class="nav-menu">
                <li><a href="#home" class="nav-link">Hjem</a></li>
                <li><a href="#about" class="nav-link">Om Mig</a></li>
                <li><a href="#skills" class="nav-link">Færdigheder</a></li>
                <li><a href="#projects" class="nav-link">Projekter</a></li>
                <li><a href="#contact" class="nav-link">Kontakt</a></li>
            </ul>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Header / Hero Section -->
    <header id="home" class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Hej, jeg er <span class="highlight">Luudi_110</span></h1>
            <p class="hero-subtitle">FiveM Server & Website Udvikler</p>
            <p class="hero-description">
                Jeg specialiserer mig i udvikling af FiveM servere, custom scripts i Lua, 
                moderne websites og 3D assets til gaming communities.
            </p>
            <div class="hero-buttons">
                <a href="#projects" class="btn btn-primary">Se Projekter</a>
                <a href="#contact" class="btn btn-secondary">Kontakt Mig</a>
            </div>
        </div>
        <div class="hero-scroll">
            <a href="#about" class="scroll-down">
                <i class="fas fa-chevron-down"></i>
            </a>
        </div>
    </header>

    <!-- Om Mig Section -->
    <section id="about" class="about">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Om Mig</h2>
                <div class="section-divider"></div>
            </div>
            <div class="about-content">
                <div class="about-image">
                    <div class="image-placeholder">
                        <i class="fas fa-user-circle"></i>
                    </div>
                </div>
                <div class="about-text">
                    <h3>Udvikler & Kreativ Problemløser</h3>
                    <p>
                        Jeg er en passioneret udvikler med fokus på FiveM server udvikling og web-teknologier. 
                        Med flere års erfaring i at skabe custom scripts, servers og websites, hjælper jeg 
                        gaming communities med at realisere deres visioner.
                    </p>
                    <p>
                        Min ekspertise spænder fra Lua scripting til FiveM, frontend og backend web development, 
                        samt 3D asset udvikling. Jeg elsker at arbejde med komplekse udfordringer og skabe 
                        løsninger der både er funktionelle og æstetisk tiltalende.
                    </p>
                    <div class="about-stats">
                        <div class="stat-item">
                            <h4>3+</h4>
                            <p>Års Erfaring</p>
                        </div>
                        <div class="stat-item">
                            <h4>20+</h4>
                            <p>Projekter</p>
                        </div>
                        <div class="stat-item">
                            <h4>15+</h4>
                            <p>Tilfredse Kunder</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Færdigheder Section -->
    <section id="skills" class="skills">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Mine Færdigheder</h2>
                <div class="section-divider"></div>
                <p class="section-description">De teknologier og værktøjer jeg arbejder med</p>
            </div>
            <div class="skills-grid">
                <!-- Skill Item: HTML -->
                <div class="skill-item">
                    <div class="skill-icon">
                        <i class="fab fa-html5"></i>
                    </div>
                    <h3>HTML5</h3>
                    <div class="skill-bar">
                        <div class="skill-progress" data-progress="95"></div>
                    </div>
                    <span class="skill-percentage">95%</span>
                </div>

                <!-- Skill Item: CSS -->
                <div class="skill-item">
                    <div class="skill-icon">
                        <i class="fab fa-css3-alt"></i>
                    </div>
                    <h3>CSS3</h3>
                    <div class="skill-bar">
                        <div class="skill-progress" data-progress="90"></div>
                    </div>
                    <span class="skill-percentage">90%</span>
                </div>

                <!-- Skill Item: JavaScript -->
                <div class="skill-item">
                    <div class="skill-icon">
                        <i class="fab fa-js"></i>
                    </div>
                    <h3>JavaScript</h3>
                    <div class="skill-bar">
                        <div class="skill-progress" data-progress="85"></div>
                    </div>
                    <span class="skill-percentage">85%</span>
                </div>

                <!-- Skill Item: Lua -->
                <div class="skill-item">
                    <div class="skill-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3>Lua (FiveM)</h3>
                    <div class="skill-bar">
                        <div class="skill-progress" data-progress="92"></div>
                    </div>
                    <span class="skill-percentage">92%</span>
                </div>

                <!-- Skill Item: PHP -->
                <div class="skill-item">
                    <div class="skill-icon">
                        <i class="fab fa-php"></i>
                    </div>
                    <h3>PHP</h3>
                    <div class="skill-bar">
                        <div class="skill-progress" data-progress="80"></div>
                    </div>
                    <span class="skill-percentage">80%</span>
                </div>

                <!-- Skill Item: 3D Development -->
                <div class="skill-item">
                    <div class="skill-icon">
                        <i class="fas fa-cube"></i>
                    </div>
                    <h3>3D Development</h3>
                    <div class="skill-bar">
                        <div class="skill-progress" data-progress="75"></div>
                    </div>
                    <span class="skill-percentage">75%</span>
                </div>
            </div>

            <!-- Teknologi Badges -->
            <div class="tech-badges">
                <h3>Værktøjer & Frameworks</h3>
                <div class="badges-container">
                    <span class="badge">FiveM</span>
                    <span class="badge">ESX Framework</span>
                    <span class="badge">QBCore</span>
                    <span class="badge">MySQL</span>
                    <span class="badge">Git</span>
                    <span class="badge">Node.js</span>
                    <span class="badge">Blender</span>
                    <span class="badge">Photoshop</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Projekter Section -->
    <section id="projects" class="projects">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Mine Projekter</h2>
                <div class="section-divider"></div>
                <p class="section-description">Udvalgte projekter jeg har arbejdet på</p>
            </div>
            <div class="projects-grid">
                <!-- Projekt 1: FiveM RP Server -->
                <div class="project-card">
                    <div class="project-image">
                        <img src="images/project-fivem-rp.jpg" alt="FiveM RP Server" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="project-placeholder">
                            <i class="fas fa-server"></i>
                        </div>
                    </div>
                    <div class="project-content">
                        <h3>FiveM Roleplay Server</h3>
                        <p class="project-description">
                            Komplet custom RP server med advanced job system, economy, housing, 
                            og mange custom scripts. Bygget med ESX framework og optimeret til 64+ spillere.
                        </p>
                        <div class="project-tags">
                            <span class="tag">Lua</span>
                            <span class="tag">FiveM</span>
                            <span class="tag">ESX</span>
                            <span class="tag">MySQL</span>
                        </div>
                        <div class="project-links">
                            <a href="#" class="project-link" title="Demo">
                                <i class="fas fa-external-link-alt"></i> Demo
                            </a>
                            <a href="#" class="project-link" title="GitHub">
                                <i class="fab fa-github"></i> GitHub
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Projekt 2: Custom Vehicle Shop -->
                <div class="project-card">
                    <div class="project-image">
                        <img src="images/project-vehicle-shop.jpg" alt="Vehicle Shop Script" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="project-placeholder">
                            <i class="fas fa-car"></i>
                        </div>
                    </div>
                    <div class="project-content">
                        <h3>Advanced Vehicle Shop</h3>
                        <p class="project-description">
                            Interaktivt køretøjs shop system med 3D preview, custom UI, 
                            test drive funktionalitet og fuldt integreret betalingssystem.
                        </p>
                        <div class="project-tags">
                            <span class="tag">Lua</span>
                            <span class="tag">JavaScript</span>
                            <span class="tag">HTML/CSS</span>
                            <span class="tag">NUI</span>
                        </div>
                        <div class="project-links">
                            <a href="#" class="project-link" title="Demo">
                                <i class="fas fa-external-link-alt"></i> Demo
                            </a>
                            <a href="#" class="project-link" title="GitHub">
                                <i class="fab fa-github"></i> GitHub
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Projekt 3: Gaming Community Website -->
                <div class="project-card">
                    <div class="project-image">
                        <img src="images/project-website.jpg" alt="Gaming Community Website" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="project-placeholder">
                            <i class="fas fa-globe"></i>
                        </div>
                    </div>
                    <div class="project-content">
                        <h3>Gaming Community Website</h3>
                        <p class="project-description">
                            Moderne website til gaming community med forum, medlemsstyring, 
                            event kalender og Discord integration. Responsivt design og admin panel.
                        </p>
                        <div class="project-tags">
                            <span class="tag">PHP</span>
                            <span class="tag">MySQL</span>
                            <span class="tag">JavaScript</span>
                            <span class="tag">CSS3</span>
                        </div>
                        <div class="project-links">
                            <a href="#" class="project-link" title="Besøg Website">
                                <i class="fas fa-external-link-alt"></i> Live Site
                            </a>
                            <a href="#" class="project-link" title="GitHub">
                                <i class="fab fa-github"></i> GitHub
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Projekt 4: Custom 3D Assets -->
                <div class="project-card">
                    <div class="project-image">
                        <img src="images/project-3d-assets.jpg" alt="3D Assets" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="project-placeholder">
                            <i class="fas fa-cube"></i>
                        </div>
                    </div>
                    <div class="project-content">
                        <h3>Custom 3D Assets Pack</h3>
                        <p class="project-description">
                            Samling af custom 3D modeller og teksturer til FiveM. Inkluderer 
                            bygninger, props, køretøjer og characters. Optimeret til performance.
                        </p>
                        <div class="project-tags">
                            <span class="tag">Blender</span>
                            <span class="tag">3D Modeling</span>
                            <span class="tag">FiveM</span>
                            <span class="tag">Texturing</span>
                        </div>
                        <div class="project-links">
                            <a href="#" class="project-link" title="Galleri">
                                <i class="fas fa-images"></i> Galleri
                            </a>
                            <a href="#" class="project-link" title="Download">
                                <i class="fas fa-download"></i> Download
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kontakt Section -->
    <section id="contact" class="contact">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Kontakt Mig</h2>
                <div class="section-divider"></div>
                <p class="section-description">Har du et projekt i tankerne? Lad os tale sammen!</p>
            </div>
            <div class="contact-content">
                <div class="contact-info">
                    <h3>Lad os arbejde sammen</h3>
                    <p>
                        Jeg er altid interesseret i nye projekter og samarbejder. 
                        Uanset om det er en FiveM server, custom scripts, eller et website, 
                        så kontakt mig gerne!
                    </p>
                    <div class="contact-items">
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <h4>Email</h4>
                                <p>kontakt@luudi110.dk</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fab fa-discord"></i>
                            <div>
                                <h4>Discord</h4>
                                <p>Luudi_110#0000</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-clock"></i>
                            <div>
                                <h4>Responstid</h4>
                                <p>Inden for 24 timer</p>
                            </div>
                        </div>
                    </div>
                    <div class="social-links">
                        <a href="https://github.com/Luudi110" target="_blank" class="social-link" title="GitHub">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="https://twitter.com/luudi110" target="_blank" class="social-link" title="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://discord.gg/your-server" target="_blank" class="social-link" title="Discord">
                            <i class="fab fa-discord"></i>
                        </a>
                    </div>
                </div>

                <!-- Kontaktformular -->
                <div class="contact-form-container">
                    <?php
                    // Vis besked hvis formularen er submitted
                    if (isset($_GET['status'])) {
                        if ($_GET['status'] == 'success') {
                            echo '<div class="alert alert-success">
                                    <i class="fas fa-check-circle"></i>
                                    Tak for din besked! Jeg vender tilbage hurtigst muligt.
                                  </div>';
                        } elseif ($_GET['status'] == 'error') {
                            echo '<div class="alert alert-error">
                                    <i class="fas fa-exclamation-circle"></i>
                                    Der opstod en fejl. Prøv venligst igen.
                                  </div>';
                        }
                    }
                    ?>
                    <form action="contact.php" method="POST" class="contact-form" id="contactForm">
                        <div class="form-group">
                            <label for="name">Dit Navn</label>
                            <input type="text" id="name" name="name" required placeholder="Indtast dit fulde navn">
                        </div>
                        <div class="form-group">
                            <label for="email">Din Email</label>
                            <input type="email" id="email" name="email" required placeholder="din@email.dk">
                        </div>
                        <div class="form-group">
                            <label for="subject">Emne</label>
                            <input type="text" id="subject" name="subject" required placeholder="Hvad drejer det sig om?">
                        </div>
                        <div class="form-group">
                            <label for="message">Besked</label>
                            <textarea id="message" name="message" rows="6" required placeholder="Fortæl mig om dit projekt..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-submit">
                            <i class="fas fa-paper-plane"></i> Send Besked
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Luudi_110</h3>
                    <p>FiveM Server & Website Udvikler</p>
                    <p class="footer-tagline">Skaber løsninger til gaming communities</p>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="#home">Hjem</a></li>
                        <li><a href="#about">Om Mig</a></li>
                        <li><a href="#skills">Færdigheder</a></li>
                        <li><a href="#projects">Projekter</a></li>
                        <li><a href="#contact">Kontakt</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Sociale Medier</h4>
                    <div class="footer-social">
                        <a href="https://github.com/Luudi110" target="_blank" title="GitHub">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="https://twitter.com/luudi110" target="_blank" title="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://discord.gg/your-server" target="_blank" title="Discord">
                            <i class="fab fa-discord"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Luudi_110. Alle rettigheder forbeholdes.</p>
                <p>Lavet med <i class="fas fa-heart"></i> til gaming communities</p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="backToTop" class="back-to-top" title="Tilbage til toppen">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- JavaScript -->
    <script src="js/script.js"></script>
</body>
</html>
