<!-- breadcrumb-section -->
<div class="breadcrumb-section breadcrumb-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="breadcrumb-text">
                    <p>
                        @if (Request::routeIs('products.index'))
                            We sale fresh fruits
                        @elseif (Request::routeIs('products.show'))
                            Single Product
                        @elseif (Request::routeIs('reviews.create'))
                            Get 24/7 Support
                        @elseif (Request::routeIs('categories.index'))
                            Fresh and Organic
                        @elseif (Request::routeIs('404'))
                            Fresh and Organic
                        @else
                            Welcome to Our Website
                        @endif
                    </p>

                    <h1>
                        @if (Request::routeIs('products.index'))
                            Products
                        @elseif (Request::routeIs('products.show'))
                            Single Product
                        @elseif (Request::routeIs('reviews.create'))
                            Contact us
                        @elseif (Request::routeIs('categories.index'))
                            Shop
                        @elseif (Request::routeIs('checkout'))
                            Check Out
                        @elseif (Request::routeIs('404'))
                            404 - Not Found
                        @elseif (Request::routeIs('my-orders'))
                            My Orders
                        @elseif (Request::routeIs('profile'))
                            Profile
                        @else
                            Home
                        @endif
                    </h1>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end breadcrumb section -->
