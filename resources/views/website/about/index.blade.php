@extends('website.master')

@section('title')
    About us
@endsection

@section('body')
    <section class="about-us section">
        <div class="container">
            <div class="row align-items-center">
                <!-- Image and Video -->
                <div class="col-lg-6 col-md-12 col-12">
                    <div class="content-left">
                        <img src="{{ asset('/website') }}/assets/images/about/about-img.jpg" alt="About Us">
                        <a href=""
                        class="glightbox video">
                            <i class="lni lni-play"></i>
                        </a>
                    </div>
                </div>

                <!-- About Content -->
                <div class="col-lg-6 col-md-12 col-12">
                    <div class="content-right">
                        <h2>Empowering Sustainable Choices with AI</h2>
                        <p>Our platform is Bangladesh's first AI-integrated eco-friendly e-commerce website that promotes sustainable shopping. We combine cutting-edge machine learning with real-time product analysis to help you make smarter, greener purchases. From eco-ratings to intelligent product suggestions, we offer a personalized and planet-conscious shopping experience.</p>
                        <p>Each product on our site is analyzed based on its environmental impact—considering factors like recyclability, biodegradability, packaging, and carbon footprint. Through this innovation, we aim to support local vendors who offer sustainable goods and empower consumers to choose what’s best for the Earth.</p>
                        <p>Join us in building a greener future—one product at a time.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="features section">
        <div class="container">
            <div class="section-title">
                <h2>Our Key Features</h2>
                <p>Empowering eco-friendly shopping with AI-driven insights.</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 col-12">
                    <div class="single-feature">
                        <i class="lni lni-leaf"></i>
                        <h3>Eco-Friendly Products</h3>
                        <p>All products are sustainably sourced to reduce environmental impact.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-12">
                    <div class="single-feature">
                        <i class="lni lni-bolt"></i>
                        <h3>AI Powered Insights</h3>
                        <p>Connected with an AI model that evaluates products based on 6 parameters like sustainability, energy efficiency, recyclability, and more.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-12">
                    <div class="single-feature">
                        <i class="lni lni-package"></i>
                        <h3>Smart Recommendations</h3>
                        <p>Our AI suggests products that align with your eco-friendly goals and lifestyle.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-12">
                    <div class="single-feature">
                        <i class="lni lni-protection"></i>
                        <h3>Secure & Transparent</h3>
                        <p>Full transparency about the eco-impact of each product, ensuring trust and reliability.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-12">
                    <div class="single-feature">
                        <i class="lni lni-cart-full"></i>
                        <h3>Seamless Shopping</h3>
                        <p>User-friendly, fast, and secure e-commerce experience with real-time eco impact tracking.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-12">
                    <div class="single-feature">
                        <i class="lni lni-stats-up"></i>
                        <h3>Data-Driven Decisions</h3>
                        <p>Leverage AI-based analytics to make better sustainable choices.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="mission-vision section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6 col-12">
                    <div class="single-box">
                        <h2>Our Mission</h2>
                        <p>
                            To empower conscious consumers with eco-friendly products and AI-driven insights, fostering a sustainable lifestyle. Our mission is to create a positive environmental impact by simplifying the way people shop sustainably.
                        </p>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="single-box">
                        <h2>Our Vision</h2>
                        <p>
                            To become the leading eco-conscious e-commerce platform where technology and sustainability go hand in hand. We envision a future where every purchase contributes to a greener, cleaner, and healthier planet.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <section class="team section">
        <div class="container">
            <div class="section-title text-center">
                <h2 class="wow fadeInUp" data-wow-delay=".4s">Meet the Developer</h2>
                <p class="wow fadeInUp" data-wow-delay=".6s">
                    I am the sole developer of this AI-Integrated Eco-Friendly E-Commerce Platform. My goal is to merge technology with sustainability for a better future.
                </p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-6 col-12">
                    <div class="single-team">
                        <div class="image">
                            <img src="{{ asset('/website') }}/assets/images/me.jpg" alt="G.M. Zesan">
                        </div>
                        <div class="content">
                            <div class="info">
                                <h3>G.M. Zesan</h3>
                                <h5>Web Developer</h5>
                                <p>
                                    I specialize in full-stack web development, backend architecture, AI integrations, and system automation. This platform is designed and developed solely by me to promote eco-friendly shopping experiences powered by AI.
                                </p>
                                <ul class="social">
                                    <li><a href="https://www.facebook.com/Zesan.xyz/" target="_blank"><i class="lni lni-facebook-filled"></i></a></li>
                                    <li><a href="https://www.linkedin.com/in/gm-zesan-5a2a16184/" target="_blank"><i class="lni lni-linkedin-original"></i></a></li>
                                    <li><a href="https://github.com/gm-zesan" target="_blank"><i class="lni lni-github-original"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



@endsection