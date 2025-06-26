<!--[if lte IE 9]>
      <p class="browserupgrade">
        You are using an <strong>outdated</strong> browser. Please
        <a href="https://browsehappy.com/">upgrade your browser</a> to improve
        your experience and security.
      </p>
    <![endif]-->

<div class="preloader">
    <div class="preloader-inner">
        <div class="preloader-icon">
            <span></span>
            <span></span>
        </div>
    </div>
</div>


<header class="header navbar-area">

    <div class="header-middle">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-2 col-md-3 col-7">

                    <a class="navbar-brand" href="{{ route('home') }}">
                        <img src="{{ asset('/website') }}/assets/images/logo/logo.png" alt="Logo">
                    </a>

                </div>
                <!-- Search Box -->
                <div class="col-lg-5 col-md-6 col-12 mt-2 mt-lg-0">
                    <form action="{{ route('search.handle') }}" method="POST" class="d-flex">
                        @csrf
                        <input type="text" name="query" class="form-control me-2" placeholder="Search products..." required>
                        <button class="btn btn-light" type="submit" style="color: #439322; font-weight: bold;">
                            <i class="lni lni-search"></i>
                        </button>
                    </form>
                </div>

                <!-- Hotline / Cart / Account -->
                <div class="col-lg-5 col-md-3 col-6">
                    <div class="middle-right-area">
                        <div class="nav-hotline">
                            <i class="lni lni-phone"></i>
                            <h3>Hotline:
                                <span>+8801921324091</span>
                            </h3>
                        </div>
                        <div class="navbar-cart">
                            
                            <div class="cart-items">
                                <a href="javascript:void(0)" class="main-btn">
                                    <i class="lni lni-cart"></i>
                                    @php
                                        $count = count(ShoppingCart::all());
                                    @endphp
                                    @if($count > 0)
                                        <span class="total-items">{{ $count }}</span>
                                    @endif
                                </a>

                                @if($count > 0)
                                    <div class="shopping-item">
                                        <div class="dropdown-cart-header">
                                            <span>{{ count(ShoppingCart::all()) }} Items</span>
                                            <a href="{{ route('show-cart') }}">View Cart</a>
                                        </div>
                                        <ul class="shopping-list">
                                            @php($sum = 0)
                                            @foreach (ShoppingCart::all() as $item)
                                                <li>
                                                    <a href="{{ route('remove-cart-product', ['id' => $item->__raw_id]) }}" class="remove" title="Remove this item"><i class="lni lni-close"></i></a>
                                                    <div class="cart-img-head">
                                                        <a class="cart-img" href="product-details.html"><img
                                                                src="{{ asset($item->image) }}"
                                                                alt="{{ $item->name }}"></a>
                                                    </div>
                                                    <div class="content">
                                                        <h4><a href="{{ route('product-detail', ['id' => $item->id]) }}">
                                                                {{ $item->name }}</a></h4>
                                                        <p class="quantity">{{ $item->qty }}x - <span
                                                                class="amount">৳. {{ $item->price }}
                                                            </span>
                                                        </p>
                                                    </div>
                                                </li>
                                                @php($sum += $item->price * $item->qty)
                                            @endforeach
                                        </ul>
                                        <div class="bottom">
                                            <div class="total">
                                                <span>Total</span>
                                                <span class="total-amount">৳. {{ $sum }}</span>
                                            </div>
                                            <div class="button">
                                                <a href="{{ route('checkout') }}" class="btn animate">Checkout</a>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                            </div>

                            <div class="account-info">
                                <ul>
                                    @if (Session::get('customer_id'))
                                        <div class="user">
                                            <i class="lni lni-user"></i>
                                            Hello, {{ Session::get('customer_name') }}
                                        </div>
                                        <li class="nav-item">
                                            <a href="{{ route('customer.logout') }}">Logout</a>
                                        </li>
                                    @else
                                        <li class="nav-item">
                                            <a href="{{ route('customer.login') }}">Sign In</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('customer.register') }}">Register</a>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="container">
        <div class="row align-items-center">
            <div class="col-12">
                <div class="nav-inner">
                    <div class="mega-category-menu">
                        <span class="cat-button"><i class="lni lni-menu"></i>All Categories</span>
                        <ul class="sub-category">
                            @foreach ($categories as $category)
                                <li>
                                    <a href="{{ route('product-category', ['id' => $category->id]) }}">
                                        {{ $category->name }}
                                        @if (count($category->subCategories) > 0)
                                            <i class="lni lni-chevron-right"></i>
                                        @endif
                                    </a>
                                    <ul class="{{ count($category->subCategories) > 0 ? 'inner-sub-category' : '' }}">
                                        @foreach ($category->subCategories as $subCategory)
                                            <li><a href="{{ route('product-sub-category', ['id' => $subCategory->id]) }}">{{ $subCategory->name }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                            @endforeach
                        </ul>
                    </div>


                    <nav class="navbar navbar-expand-lg">
                        <button class="navbar-toggler mobile-menu-btn" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-expanded="false" aria-label="Toggle navigation">
                            <span class="toggler-icon"></span>
                            <span class="toggler-icon"></span>
                            <span class="toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
                            <ul id="nav" class="navbar-nav ms-auto">
                                <li class="nav-item">
                                    <a href="{{ route('home') }}" class="{{ Route::currentRouteName() == 'home' ? 'active' : '' }}">Home</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('about') }}" class="{{ Route::currentRouteName() == 'about' ? 'active' : '' }}">About</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('all-products') }}" class="{{ in_array(Route::currentRouteName(), ['all-products', 'product-category', 'product-sub-category', 'product-detail']) ? 'active' : '' }}">
                                        All Products
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('blog') }}" class="{{ Route::currentRouteName() == 'blog' ? 'active' : '' }}">Blog</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('contact') }}" class="{{ Route::currentRouteName() == 'contact' ? 'active' : '' }}">Contact Us</a>
                                </li>
                                @if (Session::get('customer_id'))
                                    <li class="nav-item">
                                        <a href="{{ route('customer.profile') }}" class="{{ Route::currentRouteName() == 'customer.profile' ? 'active' : '' }}">Dashboard</a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </nav>

                </div>
            </div>
            
        </div>
    </div>

</header>
