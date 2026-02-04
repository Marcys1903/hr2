<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR2 | Talent Competency & Career Pathing Platform</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #1a4b8c;
            --secondary-blue: #2c6cb0;
            --accent-teal: #00a8a8;
            --light-blue: #e8f1f9;
            --light-gray: #f5f7fa;
            --medium-gray: #e6e9ef;
            --dark-gray: #333;
            --white: #ffffff;
            --shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            line-height: 1.6;
            color: var(--dark-gray);
            background-color: var(--white);
        }

        h1, h2, h3, h4, h5 {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            line-height: 1.3;
            margin-bottom: 1rem;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header & Navigation */
        header {
            background-color: var(--white);
            box-shadow: var(--shadow);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo h2 {
            color: var(--primary-blue);
            margin-bottom: 0;
            font-size: 1.8rem;
        }

        .logo span {
            color: var(--accent-teal);
        }

        .nav-links {
            display: flex;
            list-style: none;
            align-items: center;
        }

        .nav-links li {
            margin-left: 30px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--dark-gray);
            font-weight: 500;
            transition: var(--transition);
        }

        .nav-links a:hover {
            color: var(--primary-blue);
        }

        .login-btn {
            background-color: transparent;
            color: var(--primary-blue);
            border: 2px solid var(--primary-blue);
            padding: 6px 18px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            cursor: pointer;
        }

        .login-btn:hover {
            background-color: var(--primary-blue);
            color: white;
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--primary-blue);
            cursor: pointer;
        }

        /* Hero Section */
        .hero {
            padding: 150px 0 80px;
            background: linear-gradient(135deg, var(--light-blue) 0%, var(--white) 100%);
        }

        .hero-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
        }

        .hero-text h1 {
            font-size: 2.8rem;
            color: var(--primary-blue);
            margin-bottom: 1.5rem;
        }

        .hero-text p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            color: #555;
        }

        .cta-button {
            display: inline-block;
            background-color: var(--accent-teal);
            color: white;
            padding: 14px 32px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: var(--transition);
            border: none;
            cursor: pointer;
        }

        .cta-button:hover {
            background-color: #008b8b;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 168, 168, 0.2);
        }

        .hero-image {
            text-align: center;
        }

        .hero-image img {
            max-width: 100%;
            border-radius: 8px;
            box-shadow: var(--shadow);
        }

        /* Platform Stats */
        .platform-stats {
            padding: 40px 0;
            background-color: var(--white);
        }

        .stats-container {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            text-align: center;
        }

        .stat-item {
            padding: 20px;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-blue);
            display: block;
            margin-bottom: 10px;
        }

        .stat-text {
            color: #666;
            font-weight: 500;
        }

        /* Features Section */
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-title h2 {
            font-size: 2.2rem;
            color: var(--primary-blue);
            position: relative;
            display: inline-block;
        }

        .section-title h2:after {
            content: '';
            position: absolute;
            width: 70px;
            height: 4px;
            background-color: var(--accent-teal);
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }

        .features {
            padding: 80px 0;
            background-color: var(--light-gray);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .feature-card {
            background-color: var(--white);
            border-radius: 8px;
            padding: 30px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            text-align: center;
        }

        .feature-card:hover {
            transform: translateY(-10px);
        }

        .feature-icon {
            background-color: var(--light-blue);
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .feature-icon i {
            font-size: 1.8rem;
            color: var(--primary-blue);
        }

        .feature-card h3 {
            color: var(--primary-blue);
            margin-bottom: 15px;
        }

        /* How It Works */
        .how-it-works {
            padding: 80px 0;
        }

        .steps {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
            position: relative;
        }

        .step {
            text-align: center;
            flex: 1;
            padding: 0 15px;
            position: relative;
        }

        .step-number {
            width: 50px;
            height: 50px;
            background-color: var(--accent-teal);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0 auto 20px;
        }

        .step h3 {
            color: var(--primary-blue);
        }

        .steps:before {
            content: '';
            position: absolute;
            top: 25px;
            left: 10%;
            right: 10%;
            height: 2px;
            background-color: var(--medium-gray);
            z-index: -1;
        }

        /* Platform Showcase */
        .platform-showcase {
            padding: 80px 0;
            background-color: var(--light-gray);
        }

        .showcase-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .showcase-text h2 {
            color: var(--primary-blue);
            margin-bottom: 20px;
        }

        .showcase-text ul {
            list-style: none;
            margin-top: 20px;
        }

        .showcase-text li {
            margin-bottom: 15px;
            padding-left: 30px;
            position: relative;
        }

        .showcase-text li:before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--accent-teal);
            font-weight: bold;
        }

        .showcase-image img {
            max-width: 100%;
            border-radius: 8px;
            box-shadow: var(--shadow);
        }

        /* Pricing */
        .pricing {
            padding: 80px 0;
        }

        .pricing-plans {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 40px;
        }

        .plan-card {
            background-color: var(--white);
            border-radius: 8px;
            padding: 40px 30px;
            box-shadow: var(--shadow);
            text-align: center;
            flex: 1;
            max-width: 350px;
            transition: var(--transition);
        }

        .plan-card.featured {
            border-top: 4px solid var(--accent-teal);
            transform: scale(1.05);
        }

        .plan-card:hover {
            transform: translateY(-10px);
        }

        .plan-card.featured:hover {
            transform: scale(1.05) translateY(-10px);
        }

        .plan-name {
            font-size: 1.5rem;
            color: var(--primary-blue);
            margin-bottom: 10px;
        }

        .plan-price {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 20px;
        }

        .plan-price span {
            font-size: 1rem;
            color: #777;
        }

        .plan-features {
            list-style: none;
            margin-bottom: 30px;
        }

        .plan-features li {
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--medium-gray);
        }

        .plan-features li:last-child {
            border-bottom: none;
        }

        /* Testimonials */
        .testimonials {
            padding: 80px 0;
            background-color: var(--light-gray);
        }

        .testimonial-slider {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            overflow: hidden;
        }

        .testimonial {
            background-color: var(--white);
            padding: 40px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            text-align: center;
            display: none;
        }

        .testimonial.active {
            display: block;
            animation: fadeIn 0.8s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .testimonial-text {
            font-size: 1.1rem;
            font-style: italic;
            margin-bottom: 30px;
            color: #555;
        }

        .testimonial-author {
            font-weight: 600;
            color: var(--primary-blue);
        }

        .testimonial-role {
            color: #777;
            font-size: 0.9rem;
        }

        .testimonial-nav {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }

        .testimonial-dot {
            width: 12px;
            height: 12px;
            background-color: var(--medium-gray);
            border-radius: 50%;
            margin: 0 5px;
            cursor: pointer;
            transition: var(--transition);
        }

        .testimonial-dot.active {
            background-color: var(--accent-teal);
        }

        /* CTA Section */
        .cta-section {
            padding: 80px 0;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: white;
            text-align: center;
        }

        .cta-section h2 {
            color: white;
            font-size: 2.2rem;
            margin-bottom: 1.5rem;
        }

        .cta-section p {
            max-width: 700px;
            margin: 0 auto 2rem;
            font-size: 1.1rem;
        }

        .cta-button.light {
            background-color: white;
            color: var(--primary-blue);
        }

        .cta-button.light:hover {
            background-color: var(--light-gray);
        }

        /* Footer */
        footer {
            background-color: #1a1f36;
            color: white;
            padding: 60px 0 30px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-column h3 {
            color: white;
            margin-bottom: 25px;
            font-size: 1.2rem;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: #b0b7c3;
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: white;
            padding-left: 5px;
        }

        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid #2a3142;
            color: #b0b7c3;
            font-size: 0.9rem;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .hero-content, .showcase-content {
                grid-template-columns: 1fr;
            }
            
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .pricing-plans {
                flex-direction: column;
                align-items: center;
            }
            
            .plan-card.featured {
                transform: none;
            }
            
            .plan-card.featured:hover {
                transform: translateY(-10px);
            }
            
            .footer-content {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .steps:before {
                display: none;
            }
            
            .steps {
                flex-direction: column;
                gap: 40px;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
                position: absolute;
                top: 70px;
                left: 0;
                width: 100%;
                background-color: var(--white);
                flex-direction: column;
                padding: 20px;
                box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
                align-items: flex-start;
            }
            
            .nav-links.active {
                display: flex;
            }
            
            .nav-links li {
                margin: 10px 0;
            }
            
            .mobile-menu-btn {
                display: block;
            }
            
            .hero-text h1 {
                font-size: 2.2rem;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .hero {
                padding: 130px 0 50px;
            }
            
            .section-title h2 {
                font-size: 1.8rem;
            }
            
            .stats-container {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Header & Navigation -->
    <header>
        <div class="container header-container">
            <div class="logo">
                <h2>HR<span>2</span></h2>
            </div>
            
            <button class="mobile-menu-btn" id="mobileMenuBtn">
                <i class="fas fa-bars"></i>
            </button>
            
            <ul class="nav-links" id="navLinks">
                <li><a href="#features">Features</a></li>
                <li><a href="#how-it-works">How It Works</a></li>
                <li><a href="#showcase">Platform</a></li>
                <li><a href="#pricing">Pricing</a></li>
                <li><a href="#testimonials">Testimonials</a></li>
                <li>
                    <a href="auth/login.php" class="login-btn">Login</a>
                </li>
            </ul>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container hero-content">
            <div class="hero-text">
                <h1>Empower Your Workforce with Intelligent Career Pathing</h1>
                <p>HR2 is the complete talent competency platform that helps organizations assess skills, identify gaps, and create clear career pathways for employee growth and retention.</p>
                <a href="#pricing" class="cta-button">Start Your Free Trial</a>
            </div>
            <div class="hero-image">
                <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="HR2 Talent Competency Platform">
            </div>
        </div>
    </section>

    <!-- Platform Stats -->
    <section class="platform-stats">
        <div class="container stats-container">
            <div class="stat-item">
                <span class="stat-number">500+</span>
                <span class="stat-text">Companies Trust HR2</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">85%</span>
                <span class="stat-text">Increased Retention</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">2.5x</span>
                <span class="stat-text">Faster Promotions</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">24/7</span>
                <span class="stat-text">Platform Support</span>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
            <div class="section-title">
                <h2>Comprehensive Talent Competency Platform</h2>
                <p>Everything you need to build, assess, and develop talent in one platform</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Competency Assessment</h3>
                    <p>Comprehensive evaluation tools to measure employee skills, knowledge, and behaviors against role requirements with detailed analytics.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-road"></i>
                    </div>
                    <h3>Career Path Mapping</h3>
                    <p>Visualize clear progression paths for each role, showing required competencies for advancement and lateral moves.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h3>Skill Gap Analysis</h3>
                    <p>Automatically identify development needs by comparing current competencies with target role requirements.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3>Personalized Development</h3>
                    <p>Tailored learning recommendations and development plans to help employees bridge skill gaps.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3>Succession Planning</h3>
                    <p>Identify and develop internal talent for key positions to ensure business continuity and growth.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3>Advanced Analytics</h3>
                    <p>Gain deep insights into organizational talent readiness and development program effectiveness.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works" id="how-it-works">
        <div class="container">
            <div class="section-title">
                <h2>How HR2 Works</h2>
                <p>Transform your talent development in four simple steps</p>
            </div>
            
            <div class="steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <h3>Define Competencies</h3>
                    <p>Establish competency frameworks for each role in your organization using our library or custom definitions.</p>
                </div>
                
                <div class="step">
                    <div class="step-number">2</div>
                    <h3>Assess Talent</h3>
                    <p>Evaluate employee competencies through self-assessments, manager reviews, and objective skill tests.</p>
                </div>
                
                <div class="step">
                    <div class="step-number">3</div>
                    <h3>Map Career Paths</h3>
                    <p>Create visual career progression maps showing required competencies for each advancement step.</p>
                </div>
                
                <div class="step">
                    <div class="step-number">4</div>
                    <h3>Develop & Advance</h3>
                    <p>Provide targeted development plans, track progress, and facilitate career advancement decisions.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Platform Showcase -->
    <section class="platform-showcase" id="showcase">
        <div class="container showcase-content">
            <div class="showcase-text">
                <h2>Intuitive Dashboard & Analytics</h2>
                <p>HR2 provides a clean, user-friendly interface that makes talent management simple and effective for HR teams and employees alike.</p>
                <ul>
                    <li>Real-time competency dashboards</li>
                    <li>Interactive career path visualizations</li>
                    <li>Automated development recommendations</li>
                    <li>Compliance and reporting tools</li>
                    <li>Integration with existing HR systems</li>
                    <li>Mobile-responsive design</li>
                </ul>
            </div>
            <div class="showcase-image">
                <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="HR2 Dashboard Interface">
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="pricing" id="pricing">
        <div class="container">
            <div class="section-title">
                <h2>Simple, Transparent Pricing</h2>
                <p>Choose the plan that fits your organization's needs</p>
            </div>
            
            <div class="pricing-plans">
                <div class="plan-card">
                    <div class="plan-name">Starter</div>
                    <div class="plan-price">$49<span>/month</span></div>
                    <ul class="plan-features">
                        <li>Up to 50 employees</li>
                        <li>Basic competency assessments</li>
                        <li>Standard career path templates</li>
                        <li>Email support</li>
                        <li>Basic reporting</li>
                    </ul>
                    <button class="cta-button">Start Free Trial</button>
                </div>
                
                <div class="plan-card featured">
                    <div class="plan-name">Professional</div>
                    <div class="plan-price">$99<span>/month</span></div>
                    <ul class="plan-features">
                        <li>Up to 200 employees</li>
                        <li>Advanced competency assessments</li>
                        <li>Custom career path building</li>
                        <li>Priority support</li>
                        <li>Advanced analytics & reporting</li>
                        <li>Succession planning tools</li>
                    </ul>
                    <button class="cta-button">Most Popular</button>
                </div>
                
                <div class="plan-card">
                    <div class="plan-name">Enterprise</div>
                    <div class="plan-price">Custom</div>
                    <ul class="plan-features">
                        <li>Unlimited employees</li>
                        <li>Full platform customization</li>
                        <li>API & system integration</li>
                        <li>Dedicated account manager</li>
                        <li>On-site training</li>
                        <li>Custom development</li>
                    </ul>
                    <button class="cta-button">Contact Sales</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials" id="testimonials">
        <div class="container">
            <div class="section-title">
                <h2>Trusted by HR Leaders</h2>
                <p>See what our customers say about HR2</p>
            </div>
            
            <div class="testimonial-slider">
                <div class="testimonial active" id="testimonial1">
                    <div class="testimonial-text">
                        "HR2 has transformed how we approach talent development. Our employee retention has increased by 35% since implementing their career pathing platform. The competency assessment tools are incredibly intuitive."
                    </div>
                    <div class="testimonial-author">Sarah Johnson</div>
                    <div class="testimonial-role">VP of HR, TechForward Inc.</div>
                </div>
                
                <div class="testimonial" id="testimonial2">
                    <div class="testimonial-text">
                        "The ROI on HR2 was almost immediate. We reduced time-to-promotion by 40% and our employees now have clear visibility into their growth paths. The platform pays for itself in improved retention alone."
                    </div>
                    <div class="testimonial-author">Michael Chen</div>
                    <div class="testimonial-role">Director of Talent, Global Finance Corp</div>
                </div>
                
                <div class="testimonial" id="testimonial3">
                    <div class="testimonial-text">
                        "Our employees love the transparency HR2 provides. They can now see clear paths for advancement and understand exactly what they need to get there. Implementation was seamless and support has been exceptional."
                    </div>
                    <div class="testimonial-author">Jessica Williams</div>
                    <div class="testimonial-role">Head of People, InnovateCo</div>
                </div>
            </div>
            
            <div class="testimonial-nav">
                <div class="testimonial-dot active" data-slide="0"></div>
                <div class="testimonial-dot" data-slide="1"></div>
                <div class="testimonial-dot" data-slide="2"></div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2>Ready to Transform Your Talent Strategy?</h2>
            <p>Join over 500 companies that use HR2 to develop their employees and build future-ready organizations. Start your free 14-day trial today.</p>
            <a href="#pricing" class="cta-button light">Start Free Trial</a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>HR2 Platform</h3>
                    <p>The complete talent competency and career pathing solution for modern organizations.</p>
                    <p style="margin-top: 15px;"><i class="fas fa-envelope"></i> contact@hr2platform.com</p>
                    <p><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
                </div>
                
                <div class="footer-column">
                    <h3>Platform</h3>
                    <ul class="footer-links">
                        <li><a href="#features">Features</a></li>
                        <li><a href="#how-it-works">How It Works</a></li>
                        <li><a href="#pricing">Pricing</a></li>
                        <li><a href="#showcase">Demo</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Company</h3>
                    <ul class="footer-links">
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Careers</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Press</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Resources</h3>
                    <ul class="footer-links">
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">API Documentation</a></li>
                        <li><a href="#">Compliance</a></li>
                        <li><a href="#">Contact Support</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; 2023 HR2 Talent Competency Platform. All rights reserved. | <a href="#" style="color: #b0b7c3;">Privacy Policy</a> | <a href="#" style="color: #b0b7c3;">Terms of Service</a></p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobileMenuBtn').addEventListener('click', function() {
            document.getElementById('navLinks').classList.toggle('active');
        });
        
        // Close mobile menu when clicking a link
        const navLinks = document.querySelectorAll('.nav-links a');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                document.getElementById('navLinks').classList.remove('active');
            });
        });
        
        // Testimonial slider functionality
        const testimonialDots = document.querySelectorAll('.testimonial-dot');
        const testimonials = document.querySelectorAll('.testimonial');
        let currentTestimonial = 0;
        
        function showTestimonial(index) {
            // Hide all testimonials
            testimonials.forEach(testimonial => {
                testimonial.classList.remove('active');
            });
            
            // Remove active class from all dots
            testimonialDots.forEach(dot => {
                dot.classList.remove('active');
            });
            
            // Show selected testimonial and activate corresponding dot
            testimonials[index].classList.add('active');
            testimonialDots[index].classList.add('active');
            currentTestimonial = index;
        }
        
        // Add click events to dots
        testimonialDots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                showTestimonial(index);
            });
        });
        
        // Auto-rotate testimonials every 5 seconds
        setInterval(() => {
            currentTestimonial = (currentTestimonial + 1) % testimonials.length;
            showTestimonial(currentTestimonial);
        }, 5000);
        
        // Pricing plan button functionality
        const pricingButtons = document.querySelectorAll('.plan-card .cta-button');
        pricingButtons.forEach(button => {
            button.addEventListener('click', function() {
                const planName = this.closest('.plan-card').querySelector('.plan-name').textContent;
                
                if(planName === 'Enterprise') {
                    alert(`Thank you for your interest in our Enterprise plan! Our sales team will contact you shortly to discuss your organization's needs.`);
                } else if (planName === 'Professional') {
                    alert(`Starting your free trial for the ${planName} plan! You'll be redirected to the signup process. This is a demo - in a real application, you would proceed to create an account.`);
                } else {
                    alert(`Starting your free trial for the ${planName} plan! You'll be redirected to the signup process.`);
                }
            });
        });
        
        // CTA button functionality
        document.querySelector('.cta-section .cta-button').addEventListener('click', function(e) {
            e.preventDefault();
            alert('Starting your free 14-day trial! You will be redirected to the signup page. This is a demo - in a real application, you would proceed to create an account.');
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if(targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if(targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Add scroll effect to header
        window.addEventListener('scroll', function() {
            const header = document.querySelector('header');
            if(window.scrollY > 100) {
                header.style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.1)';
            } else {
                header.style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.08)';
            }
        });
    </script>
</body>
</html>