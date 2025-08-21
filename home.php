<?php include "components/header.php" ?>
<?php
include "components/loader.php"
    ?>

<div class="cursor"></div>
<div class="cursor-ring"></div>

<!-- Navigation -->
<nav class="nav">
    <div class="nav-content">
        <div class="logo font-sifonn">Scraper001</div>
        <div class="nav-links font-main">
            <a href="#work">Work</a>
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <div class="hero-text">
            <h1 class="hero-title font-sifonn">
                <span>Creative Developer</span>
                <span class="text-orange">& Designer</span>
            </h1>
            <p class="hero-desc font-main">I craft digital experiences with clean code and thoughtful design</p>
        </div>
        <div class="hero-stats">
            <div class="stat">
                <span class="stat-number font-sifonn">15+</span>
                <span class="stat-label font-main">Projects</span>
            </div>
            <div class="stat">
                <span class="stat-number font-sifonn">3</span>
                <span class="stat-label font-main">Years</span>
            </div>
            <div class="stat">
                <span class="stat-number font-sifonn">100%</span>
                <span class="stat-label font-main">Quality</span>
            </div>
        </div>
    </div>
</section>

<!-- Work Section -->
<section class="work" id="work">
    <div class="container">
        <h2 class="section-title font-sifonn">Selected Work</h2>
        
        <div class="projects-grid">
            <div class="project-card">
                <div class="project-image">
                    <div class="project-placeholder">
                        <span class="project-icon">💻</span>
                    </div>
                </div>
                <div class="project-info">
                    <h3 class="project-title font-sifonn">E-Commerce Platform</h3>
                    <p class="project-desc font-main">Modern online shopping experience</p>
                    <div class="project-tags">
                        <span class="tag">React</span>
                        <span class="tag">PHP</span>
                        <span class="tag">MySQL</span>
                    </div>
                </div>
            </div>
            
            <div class="project-card">
                <div class="project-image">
                    <div class="project-placeholder">
                        <span class="project-icon">📱</span>
                    </div>
                </div>
                <div class="project-info">
                    <h3 class="project-title font-sifonn">Mobile Banking App</h3>
                    <p class="project-desc font-main">Secure financial mobile interface</p>
                    <div class="project-tags">
                        <span class="tag">UI/UX</span>
                        <span class="tag">Figma</span>
                    </div>
                </div>
            </div>
            
            <div class="project-card">
                <div class="project-image">
                    <div class="project-placeholder">
                        <span class="project-icon">🎨</span>
                    </div>
                </div>
                <div class="project-info">
                    <h3 class="project-title font-sifonn">Brand Identity System</h3>
                    <p class="project-desc font-main">Complete visual identity package</p>
                    <div class="project-tags">
                        <span class="tag">Branding</span>
                        <span class="tag">Design</span>
                    </div>
                </div>
            </div>
            
            <div class="project-card">
                <div class="project-image">
                    <div class="project-placeholder">
                        <span class="project-icon">📊</span>
                    </div>
                </div>
                <div class="project-info">
                    <h3 class="project-title font-sifonn">Analytics Dashboard</h3>
                    <p class="project-desc font-main">Data visualization platform</p>
                    <div class="project-tags">
                        <span class="tag">Vue.js</span>
                        <span class="tag">Node.js</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="about" id="about">
    <div class="container">
        <div class="about-content">
            <div class="about-text">
                <h2 class="section-title font-sifonn">About Me</h2>
                <p class="font-main">I'm a passionate developer and designer who believes in creating meaningful digital experiences. With a focus on clean code and user-centered design, I help businesses bring their ideas to life.</p>
                
                <div class="skills">
                    <h3 class="skills-title font-sifonn">Skills</h3>
                    <div class="skills-list">
                        <span class="skill">Frontend Development</span>
                        <span class="skill">Backend Development</span>
                        <span class="skill">UI/UX Design</span>
                        <span class="skill">Database Design</span>
                        <span class="skill">API Development</span>
                        <span class="skill">DevOps</span>
                    </div>
                </div>
            </div>
            
            <div class="about-visual">
                <div class="profile-card">
                    <div class="profile-avatar">
                        <span class="avatar-placeholder font-sifonn">RP</span>
                    </div>
                    <div class="profile-info">
                        <h3 class="profile-name font-sifonn">Rohan P. Taar</h3>
                        <p class="profile-role font-main">Full-Stack Developer</p>
                        <p class="profile-location font-main">📍 Remote</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="contact" id="contact">
    <div class="container">
        <h2 class="section-title font-sifonn">Let's Connect</h2>
        <p class="contact-desc font-main">Ready to start your next project? Let's discuss how we can work together.</p>
        
        <div class="contact-methods">
            <a href="mailto:rohan@example.com" class="contact-link">
                <span class="contact-icon">📧</span>
                <span class="font-main">rohan@example.com</span>
            </a>
            <a href="#" class="contact-link">
                <span class="contact-icon">💼</span>
                <span class="font-main">LinkedIn</span>
            </a>
            <a href="#" class="contact-link">
                <span class="contact-icon">🐙</span>
                <span class="font-main">GitHub</span>
            </a>
        </div>
    </div>
</section>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background-color: var(--color-main-color);
    color: var(--color-orange);
    overflow-x: hidden;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem;
}

/* Navigation */
.nav {
    position: fixed;
    top: 0;
    width: 100%;
    background: rgba(242, 234, 223, 0.95);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(64, 41, 22, 0.1);
    z-index: 1000;
}

.nav-content {
    max-width: 1200px;
    margin: 0 auto;
    padding: 1rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--color-orange);
}

.nav-links {
    display: flex;
    gap: 2rem;
}

.nav-links a {
    color: var(--color-text-main);
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.nav-links a:hover {
    color: var(--color-orange);
}

/* Hero Section */
.hero {
    min-height: 100vh;
    display: flex;
    align-items: center;
    padding-top: 80px;
}

.hero-content {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem;
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 4rem;
    align-items: center;
}

.hero-title {
    font-size: 4rem;
    font-weight: 700;
    line-height: 1.1;
    margin-bottom: 1.5rem;
    color: var(--color-orange);
}

.hero-title span {
    display: block;
}

.hero-desc {
    font-size: 1.2rem;
    color: var(--color-text-main);
    line-height: 1.6;
    max-width: 500px;
}

.hero-stats {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

.stat {
    text-align: center;
    padding: 1.5rem;
    background: rgba(191, 146, 120, 0.1);
    border-radius: 12px;
    border: 1px solid rgba(191, 146, 120, 0.2);
}

.stat-number {
    display: block;
    font-size: 2rem;
    font-weight: 700;
    color: var(--color-orange);
    margin-bottom: 0.5rem;
}

.stat-label {
    font-size: 0.9rem;
    color: var(--color-text-main);
}

/* Work Section */
.work {
    padding: 6rem 0;
}

.section-title {
    font-size: 2.5rem;
    font-weight: 600;
    color: var(--color-orange);
    margin-bottom: 3rem;
    text-align: center;
}

.projects-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.project-card {
    background: rgba(255, 255, 255, 0.5);
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid rgba(191, 146, 120, 0.2);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.project-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(64, 41, 22, 0.1);
}

.project-image {
    height: 200px;
    background: linear-gradient(135deg, var(--color-text-main), var(--color-orange));
    display: flex;
    align-items: center;
    justify-content: center;
}

.project-placeholder {
    background: rgba(255, 255, 255, 0.2);
    border-radius: 12px;
    padding: 2rem;
    backdrop-filter: blur(10px);
}

.project-icon {
    font-size: 2.5rem;
}

.project-info {
    padding: 1.5rem;
}

.project-title {
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--color-orange);
    margin-bottom: 0.5rem;
}

.project-desc {
    color: var(--color-text-main);
    margin-bottom: 1rem;
    line-height: 1.5;
}

.project-tags {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.tag {
    background: rgba(191, 146, 120, 0.2);
    color: var(--color-orange);
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
}

/* About Section */
.about {
    padding: 6rem 0;
    background: rgba(191, 146, 120, 0.05);
}

.about-content {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 4rem;
    align-items: start;
}

.about-text p {
    font-size: 1.1rem;
    color: var(--color-text-main);
    line-height: 1.7;
    margin-bottom: 2rem;
}

.skills-title {
    font-size: 1.3rem;
    color: var(--color-orange);
    margin-bottom: 1rem;
}

.skills-list {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 0.5rem;
}

.skill {
    background: rgba(191, 146, 120, 0.1);
    color: var(--color-text-main);
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-size: 0.9rem;
    text-align: center;
    border: 1px solid rgba(191, 146, 120, 0.2);
}

.profile-card {
    background: rgba(255, 255, 255, 0.7);
    border-radius: 16px;
    padding: 2rem;
    text-align: center;
    border: 1px solid rgba(191, 146, 120, 0.2);
}

.profile-avatar {
    width: 80px;
    height: 80px;
    background: var(--color-orange);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
}

.avatar-placeholder {
    color: white;
    font-size: 1.5rem;
    font-weight: 600;
}

.profile-name {
    font-size: 1.2rem;
    color: var(--color-orange);
    margin-bottom: 0.5rem;
}

.profile-role {
    color: var(--color-text-main);
    margin-bottom: 0.3rem;
}

.profile-location {
    color: var(--color-text-main);
    font-size: 0.9rem;
}

/* Contact Section */
.contact {
    padding: 6rem 0;
    text-align: center;
}

.contact-desc {
    font-size: 1.1rem;
    color: var(--color-text-main);
    margin-bottom: 3rem;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
}

.contact-methods {
    display: flex;
    justify-content: center;
    gap: 2rem;
    flex-wrap: wrap;
}

.contact-link {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    padding: 1rem 1.5rem;
    background: rgba(191, 146, 120, 0.1);
    border-radius: 12px;
    color: var(--color-text-main);
    text-decoration: none;
    border: 1px solid rgba(191, 146, 120, 0.2);
    transition: all 0.3s ease;
}

.contact-link:hover {
    background: rgba(191, 146, 120, 0.2);
    transform: translateY(-2px);
}

.contact-icon {
    font-size: 1.2rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .hero-content {
        grid-template-columns: 1fr;
        text-align: center;
    }
    
    .hero-title {
        font-size: 2.5rem;
    }
    
    .about-content {
        grid-template-columns: 1fr;
    }
    
    .skills-list {
        grid-template-columns: 1fr;
    }
    
    .nav-links {
        gap: 1rem;
    }
    
    .contact-methods {
        flex-direction: column;
        align-items: center;
    }
    
    .hero-stats {
        flex-direction: row;
        justify-content: center;
    }
}
</style>

<script>
// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Simple scroll animations
const observeElements = document.querySelectorAll('.project-card, .about-content, .contact-methods');

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, { threshold: 0.1 });

observeElements.forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    el.style.transition = 'all 0.6s ease';
    observer.observe(el);
});
</script>

<?php include "components/footer.php" ?>