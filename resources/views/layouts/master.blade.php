<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Responsive Bootstrap4 Shop Template, Created by Imran Hossain from https://imransdesign.com/">

    <!-- title -->
    <title>@yield('title')</title>

    <!-- cart model -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- favicon -->
    <link rel="shortcut icon" type="image/png" href="{{ url('assets/img/favicon.png') }}">
    <!-- google font -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
    <!-- fontawesome -->
    <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">
    <!-- bootstrap -->
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
    <!-- owl carousel -->
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.css') }}">
    <!-- magnific popup -->
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
    <!-- animate css -->
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <!-- mean menu css -->
    <link rel="stylesheet" href="{{ asset('assets/css/meanmenu.min.css') }}">
    <!-- main style -->
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <!-- responsive -->
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">

    <style>
        /* تحسينات التصميم العام */
        .custom-search-bar {
            max-width: 250px;
            margin-left: 15px;
        }

        .custom-search-bar .input-group {
            background: #fff;
            border-radius: 30px;
            /* حواف دائرية انسيابية */
            border: 1px solid #ddd;
            overflow: hidden;
            transition: 0.3s;
        }

        .custom-search-bar .input-group:focus-within {
            border-color: #F28123;
            box-shadow: 0 0 8px rgba(242, 129, 35, 0.2);
        }

        .search-input {
            height: 35px !important;
            font-size: 13px;
            padding-left: 15px;
            border: none !important;
        }

        .btn-search {
            background-color: #F28123 !important;
            color: #fff !important;
            border: none;
            padding: 0 15px;
            height: 35px;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-search:hover {
            background-color: #051922 !important;
        }

        /* تعديلات خاصة بالجوال لتفادي تداخل العناصر */
        @media (max-width: 576px) {
            .custom-search-bar {
                margin: 10px auto;
                max-width: 90%;
            }

            .main-menu-wrap {
                flex-wrap: wrap;
            }
        }

        /* تنسيق التظليل (Ctrl+F) */
        .highlight-text {
            background-color: #F28123;
            /* تظليل بلون الموقع البرتقالي */
            color: white;
            padding: 2px;
            border-radius: 2px;
            font-weight: bold;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }
    </style>

</head>

<body>
    <!--PreLoader-->
    <div class="loader">
        <div class="loader-inner">
            <div class="circle"></div>
        </div>
    </div>
    <!--PreLoader Ends-->

    <!-- header -->
    <div class="top-header-area" id="sticker">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-sm-12 text-center">
                    <div class="main-menu-wrap">
                        <!-- logo -->
                        <div class="site-logo">
                            <a href="{{ route('welcome') }}">
                                <img src="{{ asset('assets/img/logo.png') }}" alt="">
                            </a>
                        </div>
                        <!-- logo -->

                        <!-- menu start -->
                        <nav class="main-menu">
                            <ul>
                                <li class="{{ Request::routeIs('welcome') ? 'current-list-item' : '' }}">
                                    <a href="{{ route('welcome') }}">Home</a>
                                    <ul class="sub-menu">
                                        <li><a href="{{ route('welcome') }}">Static Home</a></li>
                                        <li><a href="{{ route('welcome', 'slider') }}">Slider Home</a></li>
                                    </ul>
                                </li>

                                <li class="{{ Request::routeIs('products.*') ? 'current-list-item' : '' }}">
                                    <a href="{{ route('products.index') }}">Products</a>
                                </li>

                                @php
                                    $pagesActive = Request::routeIs('404') || Request::routeIs('checkout');
                                @endphp

                                <li class="{{ $pagesActive ? 'current-list-item' : '' }}">
                                    <a href="">Pages</a>
                                    <ul class="sub-menu">
                                        {{-- <li><a href="{{ route('404') }}">404 page</a></li> --}}
                                        <li><a href="{{ route('products.index') }}">Products</a></li>
                                        <li><a href="{{ route('my-orders') }}">My Orders</a></li>
                                        <li><a data-bs-toggle="modal" data-bs-target="#cartModal">Cart</a></li>
                                        <li><a href="{{ route('checkout') }}">Check Out</a></li>
                                        <li><a href="{{ route('reviews.create') }}">Contact</a></li>
                                        <li><a href="{{ route('categories.index') }}">Shop</a></li>
                                    </ul>
                                </li>

                                <li class="{{ Request::routeIs('reviews.create') ? 'current-list-item' : '' }}">
                                    <a href="{{ route('reviews.create') }}">Contact</a>
                                </li>

                                <li class="{{ Request::routeIs('categories.*') ? 'current-list-item' : '' }}">
                                    <a href="{{ route('categories.index') }}">Shop</a>
                                    <ul class="sub-menu">
                                        <li><a href="{{ route('categories.index') }}">Shop</a></li>
                                        <li><a href="{{ route('checkout') }}">Check Out</a></li>
                                        <li><a data-bs-toggle="modal" data-bs-target="#cartModal">Cart</a></li>
                                    </ul>
                                </li>
                                @if (session('user'))
                                    <li class="{{ Request::routeIs('profile') ? 'current-list-item' : '' }}">
                                        <a href="{{ session('user')['is_admin'] ? route('dashboard') : '#' }}">
                                            {{ session('user')['name'] }}</a>
                                        <ul class="sub-menu">
                                            <li><a href="{{ route('profile') }}">Profile</a></li>
                                            <li>
                                                <form method="POST" action="{{ route('logout') }}" id="logout_form">
                                                    @csrf
                                                </form>
                                                <a
                                                    onclick="event.preventDefault(); document.getElementById('logout_form').submit();">Logout</a>
                                            </li>
                                        </ul>
                                    </li>
                                @else
                                    <li><a href="{{ route('login.form') }}">Log in</a></li>
                                    <li><a href="{{ route('register.form') }}">Register</a></li>
                                @endif
                                <li>
                                    <div class="header-icons">
                                        <a class="shopping-cart" onclick="renderCart()" data-bs-toggle="modal"
                                            data-bs-target="#cartModal">
                                            <i class="fas fa-shopping-cart"></i>
                                            <sup class="badge badge-success badge-counter" id="count-item"></sup>
                                        </a>
                                        <!-- Topbar Search -->
                                        <form
                                            class="d-none d-sm-inline-block form-inline ml-md-3 my-2 my-md-0 mw-100 navbar-search custom-search-bar">
                                            <div class="input-group">
                                                <input id="pageSearch" type="text"
                                                    class="form-control border-0 small search-input"
                                                    placeholder="Search within page..." aria-label="Search">
                                                <div class="input-group-append">
                                                    <button id="butSearch" class="btn btn-search" type="button">
                                                        <i class="fas fa-search"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </li>

                            </ul>

                        </nav>
                        <a class="mobile-show search-bar-icon" href="#"><i class="fas fa-search"></i></a>

                        <div class="mobile-menu"></div>
                        <!-- menu end -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end header -->

    @include('carts.index')

    @if (Request::routeIs('welcome'))
        @include(Request::has('slider') ? 'home.slider' : 'home.static')
        @include('home.features')
    @else
        @include('home.other')
    @endif

    <div class="container mt-4">
        <div class="container mt-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3 d-flex align-items-center auto-dismiss"
                    role="alert">
                    <i class="fas fa-check-circle me-2 fs-5"></i>
                    <div class="flex-grow-1">{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-warning alert-dismissible fade show shadow-sm rounded-3 d-flex align-items-center auto-dismiss"
                    role="alert">
                    <i class="fas fa-exclamation-triangle me-2 fs-5"></i>
                    <div class="flex-grow-1">{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>
    </div>

    @yield('content')

    <!-- logo carousel -->
    <div class="logo-carousel-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="logo-carousel-inner">
                        <div class="single-logo-item">
                            <img src="assets/img/company-logos/1.png" alt="">
                        </div>
                        <div class="single-logo-item">
                            <img src="assets/img/company-logos/2.png" alt="">
                        </div>
                        <div class="single-logo-item">
                            <img src="assets/img/company-logos/3.png" alt="">
                        </div>
                        <div class="single-logo-item">
                            <img src="assets/img/company-logos/4.png" alt="">
                        </div>
                        <div class="single-logo-item">
                            <img src="assets/img/company-logos/5.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end logo carousel -->

    <!-- footer -->
    <div class="footer-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="footer-box about-widget">
                        <h2 class="widget-title">About us</h2>
                        <p>Ut enim ad minim veniam perspiciatis unde omnis iste natus error sit voluptatem
                            accusantium
                            doloremque laudantium, totam rem aperiam, eaque ipsa quae.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-box get-in-touch">
                        <h2 class="widget-title">Get in Touch</h2>
                        <ul>
                            <li>Syria, Damascus</li>
                            <li>support@fruitkha.com</li>
                            <li>+963 994 334 351</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-box pages">
                        <h2 class="widget-title">Pages</h2>
                        <ul>
                            <li><a href="{{ route('welcome') }}">Home</a></li>
                            <li><a href="{{ route('products.index') }}">Products</a></li>
                            <li><a href="{{ route('categories.index') }}">Shop</a></li>
                            <li><a href="{{ route('reviews.create') }}">Contact</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-box subscribe">
                        <h2 class="widget-title">Subscribe</h2>
                        <p>Subscribe to our mailing list to get the latest updates.</p>
                        <form action="index.html">
                            <input type="email" placeholder="Email">
                            <button type="submit"><i class="fas fa-paper-plane"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end footer -->

    <!-- copyright -->
    <div class="copyright">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <p>Copyrights &copy; 2025 - {{ date('Y') }} <a href=""> Eng.Fayez Younes</a>, All
                        Rights Reserved.<br>
                        Template design: <a href="https://imransdesign.com/">Imran Hussein</a><br>
                        Customization &amp; full development: <a href="">Eng.Fayez Younes</a><br>
                        Distributed By - <a href="https://themewagon.com/">Themewagon</a>
                    </p>
                </div>
                <div class="col-lg-6 text-right col-md-12">
                    <div class="social-icons">
                        <ul>
                            <li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="#" target="_blank"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="#" target="_blank"><i class="fab fa-instagram"></i></a></li>
                            <li><a href="#" target="_blank"><i class="fab fa-linkedin"></i></a></li>
                            <li><a href="#" target="_blank"><i class="fab fa-dribbble"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end copyright -->

    <!-- jquery -->
    <script src="{{ asset('assets/js/jquery-1.11.3.min.js') }}"></script>
    <!-- bootstrap -->
    <script src="{{ asset('assets/bootstrap/js/bootstrap.min.js') }}"></script>
    <!-- count down -->
    <script src="{{ asset('assets/js/jquery.countdown.js') }}"></script>
    <!-- isotope -->
    <script src="{{ asset('assets/js/jquery.isotope-3.0.6.min.js') }}"></script>
    <!-- waypoints -->
    <script src="{{ asset('assets/js/waypoints.js') }}"></script>
    <!-- owl carousel -->
    <script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
    <!-- magnific popup -->
    <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
    <!-- mean menu -->
    <script src="{{ asset('assets/js/jquery.meanmenu.min.js') }}"></script>
    <!-- sticker js -->
    <script src="{{ asset('assets/js/sticker.js') }}"></script>
    <!-- main js -->
    <script src="{{ asset('assets/js/main.js') }}"></script>
    {{-- model cart --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('js/cart.js') }}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const alerts = document.querySelectorAll('.auto-dismiss');

            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.classList.remove('show');
                    alert.addEventListener('transitionend', () => alert.remove());
                }, 10000);
            });

        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const searchInput = document.getElementById('pageSearch');
            const searchBtn = document.getElementById('butSearch');

            const contentArea = document.body;

            function performHighlight() {
                const searchText = searchInput.value.trim(); // النص المراد البحث عنه

                // 1. إزالة التظليل القديم أولاً (تنظيف الصفحة)
                removeHighlights();

                if (searchText.length < 2) return; // لا تبحث إذا كان الحرف أقل من 2

                // 2. البحث والتظليل (باستخدام TreeWalker لتجنب تدمير الأحداث في الصفحة)
                highlightTextNodes(contentArea, searchText);

                // 3. التمرير (Scroll) إلى أول نتيجة تم إيجادها
                const firstMatch = document.querySelector('.highlight-text');
                if (firstMatch) {
                    firstMatch.scrollIntoView({
                        behavior: "smooth",
                        block: "center"
                    });
                }
            }

            // دالة لإزالة التظليل السابق واسترجاع النص لأصله
            function removeHighlights() {
                const highlights = document.querySelectorAll('.highlight-text');
                highlights.forEach(span => {
                    const parent = span.parentNode;
                    parent.replaceChild(document.createTextNode(span.textContent), span);
                    parent.normalize(); // دمج النصوص المجاورة
                });
            }

            // دالة البحث المتكرر داخل العناصر
            function highlightTextNodes(element, text) {
                if (element.nodeName === "SCRIPT" || element.nodeName === "STYLE" || element.classList.contains(
                        "navbar-search")) {
                    return; // تجاهل السكربتات والستايل ومربع البحث نفسه
                }

                const regex = new RegExp(`(${text})`, "gi"); // بحث غير حساس لحالة الأحرف

                for (let node of element.childNodes) {
                    if (node.nodeType === 3) { // إذا كان عنصر نصي (Text Node)
                        const nodeText = node.nodeValue;
                        if (regex.test(nodeText)) {
                            const frag = document.createDocumentFragment();
                            let lastIdx = 0;
                            nodeText.replace(regex, (match, p1, offset) => {
                                const before = nodeText.slice(lastIdx, offset);
                                lastIdx = offset + match.length;

                                if (before) frag.appendChild(document.createTextNode(before));

                                const span = document.createElement('span');
                                span.className = 'highlight-text';
                                span.textContent = match;
                                frag.appendChild(span);
                            });

                            const after = nodeText.slice(lastIdx);
                            if (after) frag.appendChild(document.createTextNode(after));

                            node.parentNode.replaceChild(frag, node);
                        }
                    } else if (node.nodeType === 1 && node.childNodes && !/(script|style)/i.test(node.tagName)) {
                        highlightTextNodes(node, text); // بحث داخل العناصر الفرعية
                    }
                }
            }

            // تشغيل البحث عند الكتابة (Real-time)
            searchInput.addEventListener('input', performHighlight);

            // تشغيل البحث عند الضغط على الزر (اختياري)
            searchBtn.addEventListener('click', function(e) {
                e.preventDefault();
                performHighlight();
            });
        });
    </script>
</body>

</html>
