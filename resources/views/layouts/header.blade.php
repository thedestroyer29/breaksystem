<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3 shadow-sm sticky-top">
    <div class="container">
        <a href="{{ route('shop.index') }}" class="navbar-brand fw-bold fs-3">
            Shopwise
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                

                @auth
                    @if(Auth::user()->email == 'admin@gmail.com')
                        <li class="nav-item">
                            <a href="{{ route('products.index') }}" class="nav-link {{ Request::is('admin/products*') ? 'active fw-bold' : '' }}">
                                <i class="bi bi-box-seam me-1"></i> Manage Products
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.orders.index') }}" class="nav-link {{ Request::is('admin/orders*') ? 'active fw-bold' : '' }}">
                                <i class="bi bi-cart-check me-1"></i> Manage Orders
                            </a>
                        </li>
                        <li class="nav-item ms-lg-3">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-danger px-4 fw-semibold rounded-pill shadow-sm">Logout Admin</button>
                            </form>
                        </li>
                    @else
                        

                            <a href="{{ route('shop.index') }}" class="nav-link {{ Request::is('/') ? 'active' : '' }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('history') }}" class="nav-link {{ Request::is('history*') ? 'active' : '' }}">History</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('cart') }}" class="nav-link {{ Request::is('cart*') ? 'active' : '' }}">Cart</a>
                        </li>
                        
                        <li class="nav-item ms-lg-3">
                            <span class="nav-link text-white fw-semibold d-inline-block">
                                <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name }}
                            </span>
                        </li>


                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger px-3 rounded-pill ms-lg-2">
                                    Logout
                                </button>
                            </form>
                        </li>
                    @endif
                @else
                    

                    <li class="nav-item mb-3">
                        <a href="{{ route('login') }}" class="btn btn-light px-4 fw-semibold rounded-pill">Sign In</a>
                    </li>
                    <li class="nav-item ms-lg-2 mb-3">
                        <a href="{{ route('register') }}" class="btn btn-outline-light px-4 fw-semibold rounded-pill">Register</a>
                    </li>
                @endauth

            </ul>
        </div>
    </div>
</nav>