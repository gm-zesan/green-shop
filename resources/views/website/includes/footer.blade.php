
    <footer class="footer">
        <div class="footer-middle">
            <div class="container">
                <div class="bottom-inner">
                    <div class="row">
                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="single-footer our-app">
                                <img src="{{ asset('/website') }}/assets/images/logo/logo.png" alt="#" style="max-width: 250px;">
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="single-footer f-contact">
                                <h3>Get In Touch With Us</h3>
                                <p class="phone">Phone: +8801921324091</p>
                                <p class="address">Address: House # 42, Road # 10, Nikunja 2, Dhaka-1229, Bangladesh</p>
                                <p class="email">Email: <a href="mailto:gmzesan7767@gmail.com">gmzesan7767@gmail.com</a></p>
                            </div>
                        </div>
                        
                        <div class="col-lg-2 col-md-6 col-12">

                            <div class="single-footer f-link">
                                <h3>Pages</h3>
                                <ul>
                                    <li class="nav-item">
                                        <a href="{{ route('about') }}">About</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('all-products') }}">All Products</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('blog') }}">Blog</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('contact') }}">Contact Us</a>
                                    </li>
                                    @if (Session::get('customer_id'))
                                        <li class="nav-item">
                                            <a href="{{ route('customer.dashboard') }}">Dashboard</a>
                                        </li>
                                    @endif
                                </ul>
                            </div>

                        </div>

                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="single-footer f-link">
                                <h3>Our Categories</h3>
                                <ul style="column-count: 2;">
                                    @foreach ($categories as $category)
                                        <li>
                                            <a href="{{ route('product-category', ['id' => $category->id]) }}">
                                                {{ $category->name }} 
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="footer-bottom">
            <div class="container">
                <div class="inner-content">
                    <div class="row align-items-center">
                        <div class="col-md-6 col-12">
                            <div class="copyright">
                                <p>Copyright &copy; {{ date('Y - m - d') }} Developed by<a href="https://gm-zesan.deshicreative.com/">G.M. Zesan</a></p>
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <ul class="socila">
                                <li>
                                    <span>Follow Us On:</span>
                                </li>
                                <li><a href="javascript:void(0)"><i class="lni lni-facebook-filled"></i></a></li>
                                <li><a href="javascript:void(0)"><i class="lni lni-twitter-original"></i></a></li>
                                <li><a href="javascript:void(0)"><i class="lni lni-instagram"></i></a></li>
                                <li><a href="javascript:void(0)"><i class="lni lni-google"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </footer>


    <a href="#" class="scroll-top">
        <i class="lni lni-chevron-up"></i>
    </a>