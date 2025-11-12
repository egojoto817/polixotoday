<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PolixoToday - Professional Patio Design & Construction Services</title>
    <meta name="description" content="Transform your outdoor space with PolixoToday's expert patio design and construction services. Custom stonework, landscaping, and outdoor living solutions for your home.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
        }

        .nav-container-px7k {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav-wrapper-mx9j {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo-section-qw3r {
            color: #fff;
            font-size: 1.8rem;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-menu-zt8p {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-link-bv5n {
            color: #fff;
            text-decoration: none;
            transition: color 0.3s ease;
            cursor: pointer;
        }

        .nav-link-bv5n:hover {
            color: #3498db;
        }

        .hero-section-lm4x {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=1200&h=600&fit=crop') center/cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 70px;
        }

        .hero-content-rp2y {
            max-width: 800px;
            padding: 2rem;
        }

        .hero-title-nq6w {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero-subtitle-kj8s {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-button-df7h {
            background: #e74c3c;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: background 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .cta-button-df7h:hover {
            background: #c0392b;
        }

        .section-wrapper-ty9u {
            max-width: 1200px;
            margin: 0 auto;
            padding: 4rem 2rem;
        }

        .section-title-gh3k {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #2c3e50;
        }

        .services-grid-xm5l {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .service-card-vb8n {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .service-card-vb8n:hover {
            transform: translateY(-5px);
        }

        .service-icon-wq4r {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .service-title-pl7x {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #2c3e50;
        }

        .service-desc-mn2k {
            color: #666;
            line-height: 1.6;
        }

        .about-section-rt6y {
            background: white;
            padding: 4rem 0;
        }

        .about-content-zx9m {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .about-text-hj5p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #555;
        }

        .about-image-ck8w {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 10px;
        }

        .history-section-fb3n {
            background: #ecf0f1;
            padding: 4rem 0;
        }

        .timeline-container-qs7r {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
        }

        .timeline-item-lv4k {
            background: white;
            padding: 2rem;
            margin: 2rem 0;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            position: relative;
        }

        .timeline-year-px8j {
            background: #3498db;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 1rem;
        }

        .reviews-section-mt9w {
            padding: 4rem 0;
            background: white;
        }

        .reviews-grid-nk6s {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .review-card-yh7m {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 10px;
            border-left: 4px solid #3498db;
        }

        .review-text-qr5x {
            font-style: italic;
            margin-bottom: 1rem;
            color: #555;
        }

        .reviewer-name-jw8p {
            font-weight: bold;
            color: #2c3e50;
        }

        .contact-section-bm4l {
            background: #2c3e50;
            color: white;
            padding: 4rem 0;
        }

        .contact-grid-vz9k {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .contact-item-hn6r {
            text-align: center;
        }

        .contact-icon-wp3s {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .phone-link-tx7n {
            color: #3498db;
            text-decoration: none;
            font-size: 1.2rem;
        }

        .phone-link-tx7n:hover {
            color: #2980b9;
        }

        .footer-section-kl8m {
            background: #1a252f;
            color: white;
            padding: 2rem 0;
            text-align: center;
        }

        .modal-overlay-rq4j {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 2000;
        }

        .modal-content-sz6w {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 10px;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            width: 90%;
        }

        .modal-close-bt9x {
            position: absolute;
            top: 10px;
            right: 15px;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .process-section-gv5m {
            background: #ecf0f1;
            padding: 4rem 0;
        }

        .process-steps-hy8k {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .process-step-jq3n {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .step-number-wl7r {
            background: #e74c3c;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .gallery-section-mp6t {
            padding: 4rem 0;
            background: white;
        }

        .gallery-grid-xr9s {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
        }

        .gallery-item-nv4w {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 8px;
            transition: transform 0.3s ease;
        }

        .gallery-item-nv4w:hover {
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            .nav-menu-zt8p {
                display: none;
            }
            
            .hero-title-nq6w {
                font-size: 2.5rem;
            }
            
            .about-content-zx9m {
                grid-template-columns: 1fr;
            }
            
            .section-wrapper-ty9u {
                padding: 2rem 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="nav-container-px7k">
        <div class="nav-wrapper-mx9j">
            <a href="#home" class="logo-section-qw3r">PolixoToday</a>
            <ul class="nav-menu-zt8p">
                <li><a href="#home" class="nav-link-bv5n">Home</a></li>
                <li><a href="#services" class="nav-link-bv5n">Services</a></li>
                <li><a href="#about" class="nav-link-bv5n">About</a></li>
                <li><a href="#process" class="nav-link-bv5n">Process</a></li>
                <li><a href="#gallery" class="nav-link-bv5n">Gallery</a></li>
                <li><a href="#history" class="nav-link-bv5n">History</a></li>
                <li><a href="#reviews" class="nav-link-bv5n">Reviews</a></li>
                <li><a href="#contact" class="nav-link-bv5n">Contact</a></li>
                <li><a href="#" class="nav-link-bv5n" onclick="openModal('privacy')">Privacy</a></li>
                <li><a href="#" class="nav-link-bv5n" onclick="openModal('terms')">Terms</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section-lm4x">
        <div class="hero-content-rp2y">
            <h1 class="hero-title-nq6w">Transform Your Outdoor Space</h1>
            <p class="hero-subtitle-kj8s">Expert patio design and construction services that bring your vision to life</p>
            <a href="#contact" class="cta-button-df7h">Get Started Today</a>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="section-wrapper-ty9u">
        <h2 class="section-title-gh3k">Our Services</h2>
        <div class="services-grid-xm5l">
            <div class="service-card-vb8n">
                <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=200&fit=crop" alt="Stone Patio Design" class="service-icon-wq4r">
                <h3 class="service-title-pl7x">Stone Patio Construction</h3>
                <p class="service-desc-mn2k">Custom stone patios crafted with natural materials for lasting beauty and durability. We work with various stone types to match your home's aesthetic.</p>
            </div>
            <div class="service-card-vb8n">
                <img src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=400&h=200&fit=crop" alt="Outdoor Living Spaces" class="service-icon-wq4r">
                <h3 class="service-title-pl7x">Outdoor Living Spaces</h3>
                <p class="service-desc-mn2k">Complete outdoor entertainment areas including fire pits, seating walls, and integrated lighting for year-round enjoyment.</p>
            </div>
            <div class="service-card-vb8n">
                <img src="https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?w=400&h=200&fit=crop" alt="Landscape Integration" class="service-icon-wq4r">
                <h3 class="service-title-pl7x">Landscape Integration</h3>
                <p class="service-desc-mn2k">Seamless integration of hardscape and softscape elements to create cohesive outdoor environments that complement your property.</p>
            </div>
            <div class="service-card-vb8n">
                <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=400&h=200&fit=crop" alt="Patio Restoration" class="service-icon-wq4r">
                <h3 class="service-title-pl7x">Patio Restoration</h3>
                <p class="service-desc-mn2k">Revitalize existing patios with professional cleaning, repair, and enhancement services to restore their original beauty.</p>
            </div>
            <div class="service-card-vb8n">
                <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=400&h=200&fit=crop" alt="Custom Design" class="service-icon-wq4r">
                <h3 class="service-title-pl7x">Custom Design Solutions</h3>
                <p class="service-desc-mn2k">Personalized design consultations and 3D renderings to help you visualize your dream outdoor space before construction begins.</p>
            </div>
            <div class="service-card-vb8n">
                <img src="https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=400&h=200&fit=crop" alt="Maintenance Services" class="service-icon-wq4r">
                <h3 class="service-title-pl7x">Maintenance Services</h3>
                <p class="service-desc-mn2k">Ongoing maintenance programs to keep your patio looking pristine throughout the seasons with professional care and attention.</p>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-section-rt6y">
        <div class="section-wrapper-ty9u">
            <h2 class="section-title-gh3k">About PolixoToday</h2>
            <div class="about-content-zx9m">
                <div>
                    <p class="about-text-hj5p">
                        At PolixoToday, we specialize in creating exceptional outdoor living spaces that enhance your home's value and your family's lifestyle. Our team of experienced craftsmen combines traditional techniques with modern innovation to deliver patios that stand the test of time.
                    </p>
                    <p class="about-text-hj5p">
                        We believe that every outdoor space has the potential to become a personal sanctuary. From initial consultation to final installation, we work closely with our clients to ensure their vision becomes reality. Our commitment to quality materials, attention to detail, and customer satisfaction has made us a trusted name in patio construction.
                    </p>
                    <p class="about-text-hj5p">
                        Whether you're looking to create an intimate gathering space or an expansive entertainment area, we have the expertise and creativity to bring your ideas to life. Let us help you transform your backyard into the outdoor oasis you've always dreamed of.
                    </p>
                </div>
                <img src="https://images.unsplash.com/photo-1600607687644-c7171b42498b?w=500&h=400&fit=crop" alt="Our Team at Work" class="about-image-ck8w">
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section id="process" class="process-section-gv5m">
        <div class="section-wrapper-ty9u">
            <h2 class="section-title-gh3k">Our Process</h2>
            <div class="process-steps-hy8k">
                <div class="process-step-jq3n">
                    <div class="step-number-wl7r">1</div>
                    <h3>Initial Consultation</h3>
                    <p>We meet with you to discuss your vision, assess your space, and understand your specific needs and preferences.</p>
                </div>
                <div class="process-step-jq3n">
                    <div class="step-number-wl7r">2</div>
                    <h3>Design Development</h3>
                    <p>Our designers create detailed plans and 3D renderings to help you visualize the final result before construction begins.</p>
                </div>
                <div class="process-step-jq3n">
                    <div class="step-number-wl7r">3</div>
                    <h3>Material Selection</h3>
                    <p>Choose from our wide range of high-quality materials, including natural stone, pavers, and decorative elements.</p>
                </div>
                <div class="process-step-jq3n">
                    <div class="step-number-wl7r">4</div>
                    <h3>Professional Installation</h3>
                    <p>Our skilled craftsmen bring your design to life with precision and attention to detail, ensuring lasting quality.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="gallery-section-mp6t">
        <div class="section-wrapper-ty9u">
            <h2 class="section-title-gh3k">Project Gallery</h2>
            <div class="gallery-grid-xr9s">
                <img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?w=400&h=250&fit=crop" alt="Completed Patio Project" class="gallery-item-nv4w">
                <img src="https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?w=400&h=250&fit=crop" alt="Stone Patio Design" class="gallery-item-nv4w">
                <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=400&h=250&fit=crop" alt="Outdoor Living Space" class="gallery-item-nv4w">
                <img src="https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=400&h=250&fit=crop" alt="Custom Fire Pit Area" class="gallery-item-nv4w">
                <img src="https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=400&h=250&fit=crop" alt="Integrated Landscaping" class="gallery-item-nv4w">
                <img src="https://images.unsplash.com/photo-1600607687644-c7171b42498b?w=400&h=250&fit=crop" alt="Modern Patio Design" class="gallery-item-nv4w">
            </div>
        </div>
    </section>

    <!-- History Section -->
    <section id="history" class="history-section-fb3n">
        <div class="section-wrapper-ty9u">
            <h2 class="section-title-gh3k">Our Journey</h2>
            <div class="timeline-container-qs7r">
                <div class="timeline-item-lv4k">
                    <span class="timeline-year-px8j">2015</span>
                    <h3>Company Founded</h3>
                    <p>PolixoToday was established with a vision to transform outdoor spaces across the region. Starting with a small team of dedicated craftsmen, we focused on delivering exceptional quality and customer service.</p>
                </div>
                <div class="timeline-item-lv4k">
                    <span class="timeline-year-px8j">2017</span>
                    <h3>Expansion & Growth</h3>
                    <p>Due to increasing demand and positive customer feedback, we expanded our team and began offering comprehensive landscape integration services alongside our core patio construction expertise.</p>
                </div>
                <div class="timeline-item-lv4k">
                    <span class="timeline-year-px8j">2019</span>
                    <h3>Innovation in Design</h3>
                    <p>We introduced 3D design visualization technology, allowing clients to see their projects before construction. This innovation significantly improved customer satisfaction and project accuracy.</p>
                </div>
                <div class="timeline-item-lv4k">
                    <span class="timeline-year-px8j">2021</span>
                    <h3>Sustainable Practices</h3>
                    <p>Committed to environmental responsibility, we began incorporating eco-friendly materials and sustainable construction practices into all our projects, setting new industry standards.</p>
                </div>
                <div class="timeline-item-lv4k">
                    <span class="timeline-year-px8j">2023</span>
                    <h3>Community Recognition</h3>
                    <p>Our dedication to excellence earned us recognition as a leading patio construction company in the region, with hundreds of satisfied customers and numerous successful projects completed.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <section id="reviews" class="reviews-section-mt9w">
        <div class="section-wrapper-ty9u">
            <h2 class="section-title-gh3k">What Our Customers Say</h2>
            <div class="reviews-grid-nk6s">
                <div class="review-card-yh7m">
                    <p class="review-text-qr5x">"The team at PolixoToday exceeded our expectations. Our new stone patio has become the centerpiece of our backyard, and we couldn't be happier with the craftsmanship and attention to detail."</p>
                    <p class="reviewer-name-jw8p">- Sarah Mitchell</p>
                </div>
                <div class="review-card-yh7m">
                    <p class="review-text-qr5x">"From design to completion, the entire process was smooth and professional. The 3D visualization helped us make informed decisions, and the final result was exactly what we envisioned."</p>
                    <p class="reviewer-name-jw8p">- Robert Chen</p>
                </div>
                <div class="review-card-yh7m">
                    <p class="review-text-qr5x">"Outstanding work! The crew was punctual, respectful, and incredibly skilled. Our outdoor living space has transformed how we enjoy our home. Highly recommended!"</p>
                    <p class="reviewer-name-jw8p">- Jennifer Rodriguez</p>
                </div>
                <div class="review-card-yh7m">
                    <p class="review-text-qr5x">"PolixoToday delivered exceptional quality within our timeline and budget. The integrated landscaping perfectly complements the patio design. We love spending time outdoors now!"</p>
                    <p class="reviewer-name-jw8p">- Michael Thompson</p>
                </div>
                <div class="review-card-yh7m">
                    <p class="review-text-qr5x">"The restoration of our old patio was remarkable. They brought it back to life and added modern touches that enhanced its functionality. Great communication throughout the project."</p>
                    <p class="reviewer-name-jw8p">- Lisa Anderson</p>
                </div>
                <div class="review-card-yh7m">
                    <p class="review-text-qr5x">"Professional, reliable, and creative. The custom design solution they provided was perfect for our unique space. The fire pit area has become our favorite gathering spot."</p>
                    <p class="reviewer-name-jw8p">- David Wilson</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section-bm4l">
        <div class="section-wrapper-ty9u">
            <h2 class="section-title-gh3k" style="color: white;">Get In Touch</h2>
            <div class="contact-grid-vz9k">
                <div class="contact-item-hn6r">
                    <div class="contact-icon-wp3s">📞</div>
                    <h3>Call Us</h3>
                    <a href="tel:+15551234567" class="phone-link-tx7n">(555) 123-4567</a>
                </div>
                <div class="contact-item-hn6r">
                    <div class="contact-icon-wp3s">📧</div>
                    <h3>Email</h3>
                    <p>info@polixotoday.com</p>
                </div>
                <div class="contact-item-hn6r">
                    <div class="contact-icon-wp3s">📍</div>
                    <h3>Location</h3>
                    <p>1234 Garden Way<br>Springfield, ST 12345</p>
                </div>
                <div class="contact-item-hn6r">
                    <div class="contact-icon-wp3s">🕒</div>
                    <h3>Hours</h3>
                    <p>Mon-Fri: 8AM-6PM<br>Sat: 9AM-4PM</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-section-kl8m">
        <div class="section-wrapper-ty9u">
            <p>© 2024 PolixoToday. All rights reserved. | Professional Patio Design & Construction Services</p>
        </div>
    </footer>

    <!-- Privacy Policy Modal -->
    <div id="privacy-modal" class="modal-overlay-rq4j">
        <div class="modal-content-sz6w">
            <button class="modal-close-bt9x" onclick="closeModal('privacy')">×</button>
            <h2>Privacy Policy</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Information We Collect</h3>
            <p>We collect information you provide directly to us, such as when you contact us for services, request quotes, or communicate with us. This may include your name, email address, phone number, and project details.</p>
            
            <h3>How We Use Your Information</h3>
            <p>We use the information we collect to provide, maintain, and improve our services, communicate with you about your projects, respond to your inquiries, and send you relevant information about our services.</p>
            
            <h3>Information Sharing</h3>
            <p>We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except as described in this policy or as required by law.</p>
            
            <h3>Data Security</h3>
            <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.</p>
            
            <h3>Contact Information</h3>
            <p>If you have questions about this Privacy Policy, please contact us at info@polixotoday.com or (555) 123-4567.</p>
        </div>
    </div>

    <!-- Terms of Service Modal -->
    <div id="terms-modal" class="modal-overlay-rq4j">
        <div class="modal-content-sz6w">
            <button class="modal-close-bt9x" onclick="closeModal('terms')">×</button>
            <h2>Terms of Service</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Services</h3>
            <p>PolixoToday provides patio design and construction services. All services are subject to availability and our professional assessment of project feasibility.</p>
            
            <h3>Contracts and Agreements</h3>
            <p>All work is performed under written contracts that specify project scope, materials, timeline, and costs. Changes to the original contract must be agreed upon in writing.</p>
            
            <h3>Payment Terms</h3>
            <p>Payment schedules are outlined in individual contracts. We typically require a deposit to begin work, with progress payments due at specified milestones, and final payment upon project completion.</p>
        <h3>Warranties</h3>
        <p>We provide warranties on our workmanship as specified in individual contracts. Material warranties are provided by manufacturers and passed through to customers.</p>
        
        <h3>Liability</h3>
        <p>Our liability is limited to the contract value of services provided. We maintain appropriate insurance coverage for our operations.</p>
        
        <h3>Cancellation</h3>
        <p>Project cancellations must be made in writing. Cancellation terms and any applicable fees are specified in individual service contracts.</p>
        
        <h3>Dispute Resolution</h3>
        <p>Any disputes will be resolved through binding arbitration in accordance with the laws of our operating jurisdiction.</p>
        
        <h3>Contact</h3>
        <p>For questions regarding these terms, contact us at info@polixotoday.com or (555) 123-4567.</p>
    </div>
</div>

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

    // Modal functions
    function openModal(type) {
        const modal = document.getElementById(type + '-modal');
        if (modal) {
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }
    }

    function closeModal(type) {
        const modal = document.getElementById(type + '-modal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }

    // Close modal when clicking outside
    document.querySelectorAll('.modal-overlay-rq4j').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay-rq4j').forEach(modal => {
                modal.style.display = 'none';
            });
            document.body.style.overflow = 'auto';
        }
    });

    // Add scroll effect to navigation
    window.addEventListener('scroll', function() {
        const nav = document.querySelector('.nav-container-px7k');
        if (window.scrollY > 100) {
            nav.style.background = 'linear-gradient(135deg, #1a252f, #2c3e50)';
        } else {
            nav.style.background = 'linear-gradient(135deg, #2c3e50, #34495e)';
        }
    });

    // Animate elements on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe service cards and other elements
    document.querySelectorAll('.service-card-vb8n, .timeline-item-lv4k, .review-card-yh7m, .process-step-jq3n').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });

    // Gallery hover effects
    document.querySelectorAll('.gallery-item-nv4w').forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.filter = 'brightness(1.1)';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.filter = 'brightness(1)';
        });
    });

    // Service card hover effects
    document.querySelectorAll('.service-card-vb8n').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.boxShadow = '0 10px 25px rgba(0,0,0,0.15)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.boxShadow = '0 5px 15px rgba(0,0,0,0.1)';
        });
    });

    // Add loading animation
    window.addEventListener('load', function() {
        document.body.style.opacity = '1';
        document.body.style.transition = 'opacity 0.5s ease';
    });

    // Initialize page
    document.body.style.opacity = '0';

    // Mobile menu toggle (if needed for smaller screens)
    function toggleMobileMenu() {
        const menu = document.querySelector('.nav-menu-zt8p');
        menu.style.display = menu.style.display === 'flex' ? 'none' : 'flex';
    }

    // Add click tracking for analytics (placeholder)
    document.querySelectorAll('.cta-button-df7h, .phone-link-tx7n').forEach(element => {
        element.addEventListener('click', function() {
            // Analytics tracking code would go here
            console.log('CTA clicked:', this.textContent || this.href);
        });
    });

    // Form validation (if forms are added later)
    function validateForm(form) {
        const inputs = form.querySelectorAll('input[required], textarea[required]');
        let isValid = true;
        
        inputs.forEach(input => {
            if (!input.value.trim()) {
                isValid = false;
                input.style.borderColor = '#e74c3c';
            } else {
                input.style.borderColor = '#ddd';
            }
        });
        
        return isValid;
    }

    // Lazy loading for images
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.style.opacity = '1';
                observer.unobserve(img);
            }
        });
    });

    document.querySelectorAll('img').forEach(img => {
        img.style.transition = 'opacity 0.3s ease';
        imageObserver.observe(img);
    });

    // Add dynamic year to footer
    const currentYear = new Date().getFullYear();
    const footerText = document.querySelector('.footer-section-kl8m p');
    if (footerText) {
        footerText.innerHTML = footerText.innerHTML.replace('2024', currentYear);
    }

    // Scroll to top functionality
    let scrollToTopBtn = document.createElement('button');
    scrollToTopBtn.innerHTML = '↑';
    scrollToTopBtn.style.cssText = `
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: #e74c3c;
        color: white;
        border: none;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        font-size: 20px;
        cursor: pointer;
        display: none;
        z-index: 1000;
        transition: all 0.3s ease;
    `;
    
    scrollToTopBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    
    document.body.appendChild(scrollToTopBtn);
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            scrollToTopBtn.style.display = 'block';
        } else {
            scrollToTopBtn.style.display = 'none';
        }
    });

    // Add testimonial rotation
    let currentTestimonial = 0;
    const testimonials = document.querySelectorAll('.review-card-yh7m');
    
    function rotateTestimonials() {
        testimonials.forEach((testimonial, index) => {
            if (index === currentTestimonial) {
                testimonial.style.transform = 'scale(1.05)';
                testimonial.style.boxShadow = '0 5px 20px rgba(52, 152, 219, 0.3)';
            } else {
                testimonial.style.transform = 'scale(1)';
                testimonial.style.boxShadow = 'none';
            }
        });
        
        currentTestimonial = (currentTestimonial + 1) % testimonials.length;
    }

    // Rotate testimonials every 5 seconds
    setInterval(rotateTestimonials, 5000);

    // Add parallax effect to hero section
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const hero = document.querySelector('.hero-section-lm4x');
        if (hero) {
            hero.style.transform = `translateY(${scrolled * 0.5}px)`;
        }
    });

    // Add counter animation for statistics (if needed)
    function animateCounter(element, target, duration = 2000) {
        let start = 0;
        const increment = target / (duration / 16);
        
        const timer = setInterval(() => {
            start += increment;
            element.textContent = Math.floor(start);
            
            if (start >= target) {
                element.textContent = target;
                clearInterval(timer);
            }
        }, 16);
    }

    // Initialize tooltips (if needed)
    function initTooltips() {
        const tooltipElements = document.querySelectorAll('[data-tooltip]');
        
        tooltipElements.forEach(element => {
            element.addEventListener('mouseenter', function() {
                const tooltip = document.createElement('div');
                tooltip.textContent = this.getAttribute('data-tooltip');
                tooltip.style.cssText = `
                    position: absolute;
                    background: #333;
                    color: white;
                    padding: 5px 10px;
                    border-radius: 4px;
                    font-size: 12px;
                    z-index: 1000;
                    pointer-events: none;
                `;
                
                document.body.appendChild(tooltip);
                
                const rect = this.getBoundingClientRect();
                tooltip.style.left = rect.left + 'px';
                tooltip.style.top = (rect.top - tooltip.offsetHeight - 5) + 'px';
                
                this._tooltip = tooltip;
            });
            
            element.addEventListener('mouseleave', function() {
                if (this._tooltip) {
                    document.body.removeChild(this._tooltip);
                    this._tooltip = null;
                }
            });
        });
    }

    initTooltips();
</script>
</body> 
</html>
