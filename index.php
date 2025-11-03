<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SafeExToday Pizzeria - Authentic Italian Pizza & Fresh Ingredients</title>
    <meta name="description" content="SafeExToday Pizzeria serves authentic Italian pizza made with fresh ingredients and traditional recipes. Family-owned restaurant offering dine-in, takeout, and delivery services in the heart of the city.">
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
        }

        .nav-container-8x9z {
            background: #d32f2f;
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .nav-wrapper-4k7m {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo-section-3p9q {
            color: white;
            font-size: 1.8rem;
            font-weight: bold;
        }

        .nav-links-7w2e {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-links-7w2e a {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
        }

        .nav-links-7w2e a:hover {
            color: #ffeb3b;
        }

        .hero-section-5n8r {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.pexels.com/photos/315755/pexels-photo-315755.jpeg');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 70px;
        }

        .hero-content-9m4t {
            max-width: 600px;
            padding: 2rem;
        }

        .hero-title-6j3s {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.7);
        }

        .hero-subtitle-2l8v {
            font-size: 1.3rem;
            margin-bottom: 2rem;
        }

        .cta-button-8k5n {
            background: #ff5722;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: background 0.3s;
        }

        .cta-button-8k5n:hover {
            background: #e64a19;
        }

        .about-section-4r7x {
            padding: 80px 0;
            background: #f5f5f5;
        }

        .container-9p2w {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .section-title-3m9k {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #d32f2f;
        }

        .about-grid-7n4q {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .about-text-5w8j {
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .about-image-2k6m {
            text-align: center;
        }

        .about-image-2k6m img {
            max-width: 100%;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .menu-section-6t3y {
            padding: 80px 0;
            background: white;
        }

        .menu-grid-8r5p {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .menu-card-4j9n {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.3s;
        }

        .menu-card-4j9n:hover {
            transform: translateY(-5px);
        }

        .menu-card-image-7m2s {
            height: 200px;
            background-size: cover;
            background-position: center;
        }

        .menu-card-content-3k8w {
            padding: 1.5rem;
        }

        .menu-card-title-9p4r {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: #d32f2f;
        }

        .history-section-5x7c {
            padding: 80px 0;
            background: #2c2c2c;
            color: white;
        }

        .history-timeline-8n3q {
            max-width: 800px;
            margin: 0 auto;
        }

        .timeline-item-4w9r {
            display: flex;
            margin-bottom: 3rem;
            align-items: center;
        }

        .timeline-year-7k2m {
            background: #ff5722;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: bold;
            margin-right: 2rem;
            min-width: 80px;
            text-align: center;
        }

        .timeline-content-3j8p {
            flex: 1;
        }

        .ingredients-section-9m5t {
            padding: 80px 0;
            background: #f9f9f9;
        }

        .ingredients-grid-6r4n {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .ingredient-card-2w7k {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .ingredient-icon-8p3s {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .reviews-section-4n8x {
            padding: 80px 0;
            background: white;
        }

        .reviews-grid-7j2q {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .review-card-5m9w {
            background: #f5f5f5;
            padding: 2rem;
            border-radius: 10px;
            border-left: 4px solid #ff5722;
        }

        .review-stars-3k7r {
            color: #ffc107;
            margin-bottom: 1rem;
        }

        .review-text-8n4p {
            font-style: italic;
            margin-bottom: 1rem;
        }

        .review-author-2w6m {
            font-weight: bold;
            color: #d32f2f;
        }

        .location-section-9r5t {
            padding: 80px 0;
            background: #f0f0f0;
        }

        .location-grid-4k8n {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .location-info-7m3q {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .footer-section-6p9w {
            background: #2c2c2c;
            color: white;
            padding: 50px 0 20px;
        }

        .footer-grid-3n7k {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-column-8j4r {
            padding: 1rem;
        }

        .footer-title-5w2m {
            font-size: 1.2rem;
            margin-bottom: 1rem;
            color: #ff5722;
        }

        .contact-link-9k6p {
            color: #ff5722;
            text-decoration: none;
        }

        .contact-link-9k6p:hover {
            text-decoration: underline;
        }

        .modal-overlay-7x3n {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
        }

        .modal-content-4m8q {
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

        .modal-close-2k9r {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 2rem;
            cursor: pointer;
            color: #999;
        }

        .modal-close-2k9r:hover {
            color: #333;
        }

        @media (max-width: 768px) {
            .nav-links-7w2e {
                display: none;
            }
            
            .hero-title-6j3s {
                font-size: 2.5rem;
            }
            
            .about-grid-7n4q,
            .location-grid-4k8n {
                grid-template-columns: 1fr;
            }
            
            .timeline-item-4w9r {
                flex-direction: column;
                text-align: center;
            }
            
            .timeline-year-7k2m {
                margin-right: 0;
                margin-bottom: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="nav-container-8x9z">
        <div class="nav-wrapper-4k7m">
            <div class="logo-section-3p9q">SafeExToday Pizzeria</div>
            <ul class="nav-links-7w2e">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#menu">Menu</a></li>
                <li><a href="#history">History</a></li>
                <li><a href="#ingredients">Ingredients</a></li>
                <li><a href="#reviews">Reviews</a></li>
                <li><a href="#location">Location</a></li>
                <li><a href="#" onclick="openModal('privacy')">Privacy</a></li>
                <li><a href="#" onclick="openModal('terms')">Terms</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section-5n8r">
        <div class="hero-content-9m4t">
            <h1 class="hero-title-6j3s">SafeExToday Pizzeria</h1>
            <p class="hero-subtitle-2l8v">Authentic Italian Pizza Made with Love and Fresh Ingredients</p>
            <button class="cta-button-8k5n" onclick="document.getElementById('menu').scrollIntoView()">View Our Menu</button>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-section-4r7x">
        <div class="container-9p2w">
            <h2 class="section-title-3m9k">About SafeExToday</h2>
            <div class="about-grid-7n4q">
                <div class="about-text-5w8j">
                    <p>Welcome to SafeExToday Pizzeria, where tradition meets innovation in every slice. Our family-owned restaurant has been serving the community with authentic Italian pizza recipes passed down through generations.</p>
                    <br>
                    <p>We believe in using only the freshest ingredients, from our hand-tossed dough made daily to our signature tomato sauce crafted from vine-ripened tomatoes. Every pizza is a masterpiece created with passion and attention to detail.</p>
                    <br>
                    <p>Our commitment to quality and customer satisfaction has made us a beloved destination for pizza lovers throughout the city. Come experience the difference that authentic Italian cooking makes.</p>
                </div>
                <div class="about-image-2k6m">
                    <img src="https://images.pexels.com/photos/1566837/pexels-photo-1566837.jpeg" alt="Pizza chef preparing fresh dough">
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section id="menu" class="menu-section-6t3y">
        <div class="container-9p2w">
            <h2 class="section-title-3m9k">Our Signature Pizzas</h2>
            <div class="menu-grid-8r5p">
                <div class="menu-card-4j9n">
                    <div class="menu-card-image-7m2s" style="background-image: url('https://images.pexels.com/photos/2147491/pexels-photo-2147491.jpeg')"></div>
                    <div class="menu-card-content-3k8w">
                        <h3 class="menu-card-title-9p4r">Classic Margherita</h3>
                        <p>Fresh mozzarella, basil, and our signature tomato sauce on hand-tossed dough</p>
                    </div>
                </div>
                <div class="menu-card-4j9n">
                    <div class="menu-card-image-7m2s" style="background-image: url('https://images.pexels.com/photos/1146760/pexels-photo-1146760.jpeg')"></div>
                    <div class="menu-card-content-3k8w">
                        <h3 class="menu-card-title-9p4r">Pepperoni Supreme</h3>
                        <p>Generous pepperoni slices with melted cheese and herbs</p>
                    </div>
                </div>
                <div class="menu-card-4j9n">
                    <div class="menu-card-image-7m2s" style="background-image: url('https://images.pexels.com/photos/708587/pexels-photo-708587.jpeg')"></div>
                    <div class="menu-card-content-3k8w">
                        <h3 class="menu-card-title-9p4r">Vegetarian Garden</h3>
                        <p>Fresh vegetables, bell peppers, mushrooms, and olives</p>
                    </div>
                </div>
                <div class="menu-card-4j9n">
                    <div class="menu-card-image-7m2s" style="background-image: url('https://images.pexels.com/photos/365459/pexels-photo-365459.jpeg')"></div>
                    <div class="menu-card-content-3k8w">
                        <h3 class="menu-card-title-9p4r">Meat Lovers</h3>
                        <p>Pepperoni, sausage, ham, and bacon with extra cheese</p>
                    </div>
                </div>
                <div class="menu-card-4j9n">
                    <div class="menu-card-image-7m2s" style="background-image: url('https://images.pexels.com/photos/1653877/pexels-photo-1653877.jpeg')"></div>
                    <div class="menu-card-content-3k8w">
                        <h3 class="menu-card-title-9p4r">Hawaiian Delight</h3>
                        <p>Ham and pineapple with mozzarella cheese</p>
                    </div>
                </div>
                <div class="menu-card-4j9n">
                    <div class="menu-card-image-7m2s" style="background-image: url('https://images.pexels.com/photos/2619970/pexels-photo-2619970.jpeg')"></div>
                    <div class="menu-card-content-3k8w">
                        <h3 class="menu-card-title-9p4r">BBQ Chicken</h3>
                        <p>Grilled chicken with BBQ sauce, red onions, and cilantro</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- History Section -->
    <section id="history" class="history-section-5x7c">
        <div class="container-9p2w">
            <h2 class="section-title-3m9k" style="color: white;">Our Journey</h2>
            <div class="history-timeline-8n3q">
                <div class="timeline-item-4w9r">
                    <div class="timeline-year-7k2m">1985</div>
                    <div class="timeline-content-3j8p">
                        <h3>The Beginning</h3>
                        <p>Giuseppe and Maria SafeEx opened the first small pizzeria with just four tables and a dream to bring authentic Italian flavors to the community.</p>
                    </div>
                </div>
                <div class="timeline-item-4w9r">
                    <div class="timeline-year-7k2m">1992</div>
                    <div class="timeline-content-3j8p">
                        <h3>Expansion</h3>
                        <p>Due to growing popularity, we expanded our dining area and introduced delivery services to reach more pizza lovers in the neighborhood.</p>
                    </div>
                </div>
                <div class="timeline-item-4w9r">
                    <div class="timeline-year-7k2m">2001</div>
                    <div class="timeline-content-3j8p">
                        <h3>Family Tradition</h3>
                        <p>The second generation joined the business, bringing fresh ideas while maintaining the traditional recipes and quality standards.</p>
                    </div>
                </div>
                <div class="timeline-item-4w9r">
                    <div class="timeline-year-7k2m">2015</div>
                    <div class="timeline-content-3j8p">
                        <h3>Modern Era</h3>
                        <p>We embraced technology with online ordering while staying true to our roots of handcrafted pizzas and exceptional customer service.</p>
                    </div>
                </div>
                <div class="timeline-item-4w9r">
                    <div class="timeline-year-7k2m">2023</div>
                    <div class="timeline-content-3j8p">
                        <h3>Today</h3>
                        <p>SafeExToday continues to serve the community with the same passion and commitment to quality that started nearly four decades ago.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Ingredients Section -->
    <section id="ingredients" class="ingredients-section-9m5t">
        <div class="container-9p2w">
            <h2 class="section-title-3m9k">Quality Ingredients</h2>
            <div class="ingredients-grid-6r4n">
                <div class="ingredient-card-2w7k">
                    <div class="ingredient-icon-8p3s">🍅</div>
                    <h3>Fresh Tomatoes</h3>
                    <p>Vine-ripened tomatoes sourced from local farms, creating our signature sauce with authentic Italian herbs and spices.</p>
                </div>
                <div class="ingredient-card-2w7k">
                    <div class="ingredient-icon-8p3s">🧀</div>
                    <h3>Artisan Cheese</h3>
                    <p>Hand-selected mozzarella and parmesan cheeses from trusted dairy suppliers, ensuring perfect melt and flavor in every bite.</p>
                </div>
                <div class="ingredient-card-2w7k">
                    <div class="ingredient-icon-8p3s">🌾</div>
                    <h3>Stone-Ground Flour</h3>
                    <p>Traditional stone-ground flour creates our signature dough texture, hand-tossed daily for the perfect crust consistency.</p>
                </div>
                <div class="ingredient-card-2w7k">
                    <div class="ingredient-icon-8p3s">🌿</div>
                    <h3>Fresh Herbs</h3>
                    <p>Basil, oregano, and rosemary grown in our herb garden, adding authentic Mediterranean flavors to every pizza.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <section id="reviews" class="reviews-section-4n8x">
        <div class="container-9p2w">
            <h2 class="section-title-3m9k">What Our Customers Say</h2>
            <div class="reviews-grid-7j2q">
                <div class="review-card-5m9w">
                    <div class="review-stars-3k7r">★★★★★</div>
                    <p class="review-text-8n4p">"The best pizza in town! The crust is perfectly crispy and the ingredients taste incredibly fresh. SafeExToday has become our family's go-to place for pizza night."</p>
                    <p class="review-author-2w6m">- Sarah Johnson</p>
                </div>
                <div class="review-card-5m9w">
                    <div class="review-stars-3k7r">★★★★★</div>
                    <p class="review-text-8n4p">"I've been coming here for over 10 years and the quality never disappoints. The staff is friendly and the atmosphere is warm and welcoming. Highly recommended!"</p>
                    <p class="review-author-2w6m">- Michael Chen</p>
                </div>
                <div class="review-card-5m9w">
                    <div class="review-stars-3k7r">★★★★★</div>
                    <p class="review-text-8n4p">"Authentic Italian flavors that remind me of my trip to Naples. The Margherita pizza is absolutely perfect - simple ingredients done right!"</p>
                    <p class="review-author-2w6m">- Emma Rodriguez</p>
                </div>
                <div class="review-card-5m9w">
                    <div class="review-stars-3k7r">★★★★★</div>
                    <p class="review-text-8n4p">"Fast delivery and the pizza arrived hot and delicious. The vegetarian options are fantastic and full of flavor. Will definitely order again!"</p>
                    <p class="review-author-2w6m">- David Thompson</p>
                </div>
                <div class="review-card-5m9w">
                    <div class="review-stars-3k7r">★★★★★</div>
                    <p class="review-text-8n4p">"SafeExToday caters all our office events and they never fail to impress. Great variety, excellent taste, and professional service every time."</p>
                    <p class="review-author-2w6m">- Lisa Park</p>
                </div>
                <div class="review-card-5m9w">
                    <div class="review-stars-3k7r">★★★★★</div>
                    <p class="review-text-8n4p">"The meat lovers pizza is incredible! Generous toppings and the perfect balance of flavors. This place knows how to make real pizza!"</p>
                    <p class="review-author-2w6m">- Robert Wilson</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Location Section -->
    <section id="location" class="location-section-9r5t">
        <div class="container-9p2w">
            <h2 class="section-title-3m9k">Visit Us Today</h2>
            <div class="location-grid-4k8n">
                <div class="location-info-7m3q">
                    <h3>Restaurant Information</h3>
                    <p><strong>Address:</strong> 1247 Oak Street, Downtown District</p>
                    <p><strong>Phone:</strong> <a href="tel:+15551234567" class="contact-link-9k6p">(555) 123-4567</a></p>
                    <p><strong>Email:</strong> info@safeextoday.com</p>
                    <br>
                    <h4>Hours of Operation:</h4>
                    <p>Monday - Thursday: 11:00 AM - 10:00 PM</p>
                    <p>Friday - Saturday: 11:00 AM - 11:00 PM</p>
                    <p>Sunday: 12:00 PM - 9:00 PM</p>
                    <br>
                    <p>We offer dine-in, takeout, and delivery services. Free delivery within 5 miles with minimum order.</p>
                </div>
                <div>
                    <img src="https://images.pexels.com/photos/1581384/pexels-photo-1581384.jpeg" alt="SafeExToday Pizzeria exterior" style="width: 100%; border-radius: 10px;">
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-section-6p9w">
        <div class="container-9p2w">
            <div class="footer-grid-3n7k">
                <div class="footer-column-8j4r">
                    <h3 class="footer-title-5w2m">SafeExToday Pizzeria</h3>
                    <p>Serving authentic Italian pizza with fresh ingredients and traditional recipes since 1985.</p>
                </div>
                <div class="footer-column-8j4r">
                    <h3 class="footer-title-5w2m">Contact Info</h3>
                    <p>1247 Oak Street, Downtown District</p>
                    <p>Phone: <a href="tel:+15551234567" class="contact-link-9k6p">(555) 123-4567</a></p>
                    <p>Email: info@safeextoday.com</p>
                </div>
                <div class="footer-column-8j4r">
                    <h3 class="footer-title-5w2m">Hours</h3>
                    <p>Mon-Thu: 11 AM - 10 PM</p>
                    <p>Fri-Sat: 11 AM - 11 PM</p>
                    <p>Sunday: 12 PM - 9 PM</p>
                </div>
                <div class="footer-column-8j4r">
                    <h3 class="footer-title-5w2m">Services</h3>
                    <p>Dine-in • Takeout • Delivery</p>
                    <p>Catering • Private Events</p>
                    <p>Online Ordering Available</p>
                </div>
            </div>
            <div style="text-align: center; padding-top: 2rem; border-top: 1px solid #555;">
                <p>© 2023 SafeExToday Pizzeria. All rights reserved. | 
                <a href="#" onclick="openModal('privacy')" class="contact-link-9k6p">Privacy Policy</a> | 
                <a href="#" onclick="openModal('terms')" class="contact-link-9k6p">Terms of Service</a></p>
            </div>
        </div>
    </footer>

    <!-- Privacy Policy Modal -->
    <div id="privacy-modal" class="modal-overlay-7x3n">
        <div class="modal-content-4m8q">
            <span class="modal-close-2k9r" onclick="closeModal('privacy')">×</span>
            <h2>Privacy Policy</h2>
            <p><strong>Last updated: December 2023</strong></p>
            
            <h3>Information We Collect</h3>
            <p>SafeExToday Pizzeria collects information you provide directly to us, such as when you place an order, create an account, or contact us for customer service.</p>
            
            <h3>How We Use Your Information</h3>
            <p>We use the information we collect to process orders, provide customer service, send promotional communications, and improve our services.</p>
            
            <h3>Information Sharing</h3>
            <p>We do not sell, trade, or otherwise transfer your personal information to third parties except as described in this policy or with your consent.</p>
            
            <h3>Data Security</h3>
            <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.</p>
            
            <h3>Contact Information</h3>
            <p>If you have questions about this Privacy Policy, please contact us at info@safeextoday.com or (555) 123-4567.</p>
        </div>
    </div>

    <!-- Terms of Service Modal -->
    <div id="terms-modal" class="modal-overlay-7x3n">
        <div class="modal-content-4m8q">
            <span class="modal-close-2k9r" onclick="closeModal('terms')">×</span>
            <h2>Terms of Service</h2>
            <p><strong>Last updated: December 2023</strong></p>
            
            <h3>Acceptance of Terms</h3>
            <p>By accessing and using SafeExToday Pizzeria's services, you accept and agree to be bound by the terms and provision of this agreement.</p>
            
            <h3>Use License</h3>
            <p>Permission is granted to temporarily download one copy of the materials on SafeExToday Pizzeria's website for personal, non-commercial transitory viewing only.</p>
            
            <h3>Disclaimer</h3>
            <p>The materials on SafeExToday Pizzeria's website are provided on an 'as is' basis. SafeExToday Pizzeria makes no warranties, expressed or implied, and hereby disclaims and negates all other warranties including without limitation, implied warranties or conditions of merchantability, fitness for a particular purpose, or non-infringement of intellectual property or other violation of rights.</p>
            
            <h3>Limitations</h3>
            <p>In no event shall SafeExToday Pizzeria or its suppliers be liable for any damages (including, without limitation, damages for loss of data or profit, or due to business interruption) arising out of the use or inability to use the materials on SafeExToday Pizzeria's website.</p>
            
            <h3>Order Terms</h3>
            <p>All orders are subject to availability and confirmation of the order price. We reserve the right to refuse any order placed through our website or by phone.</p>
            
            <h3>Payment Terms</h3>
            <p>Payment is due at the time of order placement. We accept cash, credit cards, and approved payment methods. Prices are subject to change without notice.</p>
            
            <h3>Delivery Policy</h3>
            <p>Delivery times are estimates and may vary based on location, weather conditions, and order volume. Delivery fees apply to orders outside our immediate area.</p>
            
            <h3>Cancellation Policy</h3>
            <p>Orders may be cancelled within 5 minutes of placement. Once food preparation begins, orders cannot be cancelled but may be modified subject to additional charges.</p>
            
            <h3>Contact Information</h3>
            <p>For questions regarding these Terms of Service, please contact us at info@safeextoday.com or (555) 123-4567.</p>
        </div>
    </div>

    <script>
        function openModal(type) {
            document.getElementById(type + '-modal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeModal(type) {
            document.getElementById(type + '-modal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close modal when clicking outside of it
        window.onclick = function(event) {
            if (event.target.classList.contains('modal-overlay-7x3n')) {
                event.target.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                if (this.getAttribute('href').startsWith('#') && this.getAttribute('href').length > 1) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });

        // Add scroll effect to navigation
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('.nav-container-8x9z');
            if (window.scrollY > 100) {
                nav.style.background = 'rgba(211, 47, 47, 0.95)';
            } else {
                nav.style.background = '#d32f2f';
            }
        });

        // Add animation to menu cards on scroll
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

        // Observe menu cards and other elements for animation
        document.addEventListener('DOMContentLoaded', function() {
            const animatedElements = document.querySelectorAll('.menu-card-4j9n, .ingredient-card-2w7k, .review-card-5m9w');
            animatedElements.forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(el);
            });
        });

        // Add loading animation
        window.addEventListener('load', function() {
            document.body.style.opacity = '1';
            document.body.style.transition = 'opacity 0.5s ease';
        });

        // Initialize page
        document.body.style.opacity = '0';
    </script>
</body>
</html>

