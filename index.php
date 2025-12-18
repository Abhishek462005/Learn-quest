<?php
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnQuest - Professional MCQ Assessment Platform for Modern Education</title>
    <meta name="description" content="Transform your classroom with LearnQuest - AI-powered MCQ assessment platform for teachers and students. Create, manage, and analyze assessments in real-time.">
    <meta name="keywords" content="MCQ platform, classroom assessment, AI question generator, student analytics, educational technology">
    <meta name="author" content="LearnQuest">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="LearnQuest - Professional MCQ Assessment Platform">
    <meta property="og:description" content="Transform your classroom with AI-powered MCQ assessments. Create, manage, and analyze student performance in real-time.">
    <meta property="og:image" content="assets/images/og-image.jpg">
    <meta property="og:url" content="https://learnquest.com">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="LearnQuest - Professional MCQ Assessment Platform">
    <meta name="twitter:description" content="AI-powered MCQ platform for modern classrooms">
    
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/home-enhanced.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <i class="fas fa-graduation-cap"></i>
                <span>LearnQuest</span>
            </div>
            <ul class="nav-menu" id="nav-menu">
                <li><a href="#home" class="nav-link">Home</a></li>
                <li><a href="#about" class="nav-link">About</a></li>
                <li><a href="#features" class="nav-link">Features</a></li>
                <li><a href="#contact" class="nav-link">Contact</a></li>
                <li><a href="teacher/login.php" class="nav-link">Teacher Login</a></li>
                <li><a href="student/login.php" class="nav-link">Student Login</a></li>
                <li class="nav-cta">
                    <a href="teacher/register.php" class="btn btn-primary">Get Started</a>
                </li>
            </ul>
            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-background">
            <div class="hero-particles" id="particles-js"></div>
        </div>
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-sparkles"></i>
                <span>AI-Powered Education Platform</span>
            </div>
            <h1 class="hero-title">
                Transform Your Classroom with 
                <span class="gradient-text">Smart MCQ Assessments</span>
            </h1>
            <p class="hero-description">
                Create, manage, and analyze multiple-choice questions in real-time. 
                Empower teachers with AI-powered question generation and comprehensive 
                student analytics. Join 10,000+ educators worldwide.
            </p>
            <div class="hero-stats">
                <div class="stat">
                    <span class="stat-number" data-count="10000">0</span>
                    <span class="stat-label">Active Teachers</span>
                </div>
                <div class="stat">
                    <span class="stat-number" data-count="500000">0</span>
                    <span class="stat-label">Students Assessed</span>
                </div>
                <div class="stat">
                    <span class="stat-number" data-count="1000000">0</span>
                    <span class="stat-label">Questions Generated</span>
                </div>
            </div>
            <div class="hero-buttons">
                <a href="teacher/register.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-rocket"></i>
                    Start Free Trial
                </a>
                <a href="#demo" class="btn btn-secondary btn-lg">
                    <i class="fas fa-play"></i>
                    Watch Demo
                </a>
            </div>
            <div class="hero-trust">
                <p>Trusted by leading educational institutions worldwide</p>
                <div class="trust-logos">
                    <i class="fas fa-university"></i>
                    <i class="fas fa-school"></i>
                    <i class="fas fa-chalkboard-teacher"></i>
                    <i class="fas fa-graduation-cap"></i>
                </div>
            </div>
        </div>
        <div class="hero-visual">
            <div class="hero-dashboard-preview">
                <div class="dashboard-mockup">
                    <div class="mockup-header">
                        <div class="mockup-dots">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                        <div class="mockup-title">Live Assessment Dashboard</div>
                    </div>
                    <div class="mockup-content">
                        <div class="mockup-stats">
                            <div class="mockup-stat">
                                <div class="stat-icon"><i class="fas fa-users"></i></div>
                                <div class="stat-info">
                                    <div class="stat-value">247</div>
                                    <div class="stat-label">Active Students</div>
                                </div>
                            </div>
                            <div class="mockup-stat">
                                <div class="stat-icon"><i class="fas fa-question-circle"></i></div>
                                <div class="stat-info">
                                    <div class="stat-value">1,234</div>
                                    <div class="stat-label">Questions Created</div>
                                </div>
                            </div>
                            <div class="mockup-chart">
                                <div class="chart-bar" style="height: 60%"></div>
                                <div class="chart-bar" style="height: 80%"></div>
                                <div class="chart-bar" style="height: 45%"></div>
                                <div class="chart-bar" style="height: 90%"></div>
                                <div class="chart-bar" style="height: 75%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <div class="section-header">
                <h2>About LearnQuest</h2>
                <p>Revolutionizing education through technology</p>
            </div>
            <div class="about-content">
                <div class="about-text">
                    <h3>Our Mission</h3>
                    <p>We believe every student deserves personalized learning experiences. Our AI-powered platform helps teachers create engaging assessments while providing detailed insights into student performance.</p>
                    
                    <h3>Our Vision</h3>
                    <p>To become the world's most trusted educational assessment platform, making quality education accessible to every student regardless of their location or background.</p>
                    
                    <div class="about-values">
                        <div class="value">
                            <i class="fas fa-heart"></i>
                            <h4>Student-Centered</h4>
                            <p>Every feature is designed with student success in mind</p>
                        </div>
                        <div class="value">
                            <i class="fas fa-lightbulb"></i>
                            <h4>Innovation</h4>
                            <p>Constantly pushing the boundaries of educational technology</p>
                        </div>
                        <div class="value">
                            <i class="fas fa-shield-alt"></i>
                            <h4>Trust</h4>
                            <p>Secure, reliable, and transparent in everything we do</p>
                        </div>
                    </div>
                </div>
                <div class="about-visual">
                    <div class="about-image">
                        <img src="quest.png" alt="LearnQuest Platform">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Enhanced Features Section -->
    <section id="features" class="features">
        <div class="container">
            <div class="section-header">
                <h2>Powerful Features for Modern Education</h2>
                <p>Everything you need to create engaging assessments</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-robot"></i>
                    </div>
                    <h3>AI Question Generation</h3>
                    <p>Generate MCQs automatically from any text or paragraph using advanced AI technology. Save hours of manual work.</p>
                    <ul class="feature-list">
                        <li>Smart context understanding</li>
                        <li>Multiple difficulty levels</li>
                        <li>Customizable question types</li>
                        <li>Instant generation</li>
                    </ul>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Real-time Analytics</h3>
                    <p>Track student performance with detailed reports and visual analytics dashboards. Make data-driven decisions.</p>
                    <ul class="feature-list">
                        <li>Individual student insights</li>
                        <li>Class performance trends</li>
                        <li>Question difficulty analysis</li>
                        <li>Exportable reports</li>
                    </ul>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-edit"></i>
                    </div>
                    <h3>Manual Question Creation</h3>
                    <p>Create custom MCQs with rich text editing and multimedia support. Add images, videos, and audio.</p>
                    <ul class="feature-list">
                        <li>Rich text editor</li>
                        <li>Multimedia support</li>
                        <li>Question banks</li>
                        <li>Version control</li>
                    </ul>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Live Assessments</h3>
                    <p>Conduct real-time assessments during classroom sessions with instant results and feedback.</p>
                    <ul class="feature-list">
                        <li>Live progress tracking</li>
                        <li>Instant feedback</li>
                        <li>Time management tools</li>
                        <li>Anti-cheating measures</li>
                    </ul>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Class Management</h3>
                    <p>Organize students by classes and track individual and group performance with detailed analytics.</p>
                    <ul class="feature-list">
                        <li>Student grouping</li>
                        <li>Performance tracking</li>
                        <li>Parent communication</li>
                        <li>Progress reports</li>
                    </ul>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-file-export"></i>
                    </div>
                    <h3>Export Reports</h3>
                    <p>Generate comprehensive semester reports in PDF and Excel formats. Share with parents and administrators.</p>
                    <ul class="feature-list">
                        <li>Customizable templates</li>
                        <li>PDF & Excel export</li>
                        <li>Automated generation</li>
                        <li>Branded reports</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <div class="section-header">
                <h2>Get In Touch</h2>
                <p>We're here to help you succeed</p>
            </div>
            <div class="contact-content">
                <div class="contact-info">
                    <h3>Let's Start a Conversation</h3>
                    <p>Have questions about LearnQuest? Our team is here to help you find the perfect solution for your classroom.</p>
                    
                    <div class="contact-methods">
                        <div class="contact-method">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <h4>Email Us</h4>
                                <p>support@learnquest.com</p>
                            </div>
                        </div>
                        
                        <div class="contact-method">
                            <i class="fas fa-phone"></i>
                            <div>
                                <h4>Call Us</h4>
                                <p>+91 9427288148</p>
                            </div>
                        </div>
                        
                        <div class="contact-method">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <h4>Visit Us</h4>
                                <p>Airport Road<br>Rajkruti Complex ,Rajkot,360007</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="contact-form">
                    <form id="contactForm" novalidate>
                        <div class="form-group">
                            <input type="text" id="name" name="name" placeholder="Your Name" required maxlength="100">
                        </div>
                        
                        <div class="form-group">
                            <input type="email" id="email" name="email" placeholder="Your Email" required maxlength="100">
                        </div>
                        
                        <div class="form-group">
                            <select id="subject" name="subject" required>
                                <option value="">Select Subject</option>
                                <option value="demo">Request Demo</option>
                                <option value="support">Support Question</option>
                                <option value="pricing">Pricing Inquiry</option>
                                <option value="partnership">Partnership</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <textarea id="message" name="message" placeholder="Your Message" rows="5" required maxlength="5000"></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i>
                            <span class="btn-text">Send Message</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq">
        <div class="container">
            <div class="section-header">
                <h2>Frequently Asked Questions</h2>
                <p>Everything you need to know about LearnQuest</p>
            </div>
            <div class="faq-grid">
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>How does the AI question generation work?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Our AI analyzes your text or paragraph and generates relevant multiple-choice questions based on the content. You can customize difficulty levels and question types to match your curriculum.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Is my student data secure?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Absolutely! We use enterprise-grade security with end-to-end encryption. All data is stored in secure, GDPR-compliant servers with regular backups.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Can I export my data?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes! You can export all your data including questions, student responses, and analytics in multiple formats (PDF, Excel, CSV) at any time.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Do you offer training for teachers?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes! We provide comprehensive training including video tutorials, live webinars, and one-on-one onboarding sessions for all new users.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter">
        <div class="container">
            <div class="newsletter-content">
                <h2>Stay Updated</h2>
                <p>Get the latest educational tips and product updates</p>
                <form id="newsletterForm" class="newsletter-form">
                    <div class="newsletter-input">
                        <input type="email" placeholder="Enter your email" required>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i>
                            Subscribe
                        </button>
                    </div>
                    <p class="newsletter-disclaimer">No spam, unsubscribe at any time</p>
                </form>
            </div>
        </div>
    </section>

    <!-- Enhanced Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <i class="fas fa-graduation-cap"></i>
                        <span>LearnQuest</span>
                    </div>
                    <p>Transforming education through AI-powered assessment tools. Empowering teachers and inspiring students worldwide.</p>
                    <div class="footer-social">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h4>Product</h4>
                    <ul>
                        <li><a href="#features">Features</a></li>
                        <li><a href="#contact">Contact</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="teacher/register.php">Get Started</a></li>
                    </ul>
                </div>
        </div>
</footer>
    <!-- <script src="assets/js/home-enhanced.js"></script>
    <script src="assets/js/contact-form.js"></script> -->
</body>
</html>
