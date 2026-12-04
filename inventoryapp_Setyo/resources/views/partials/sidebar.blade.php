<aside class="left-sidebar">
    <!-- Sidebar scroll -->
    <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
            <a href="/" class="text-nowrap logo-img">
                <h4 class="fw-bold mb-0">Inventory App</h4>
            </a>

            <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                <i class="ti ti-x fs-8"></i>
            </div>
        </div>

        <!-- Sidebar navigation -->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
            <ul id="sidebarnav">

                @auth
                    <li class="nav-small-cap">
                        <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
                        <span class="hide-menu">Home</span>
                    </li>

                    <li class="sidebar-item">
                        <a class="sidebar-link {{ request()->is('/') ? 'active' : '' }}"
                            href="/" aria-expanded="false">
                            <span>
                                <iconify-icon icon="solar:home-smile-bold-duotone" class="fs-6"></iconify-icon>
                            </span>
                            <span class="hide-menu">Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-small-cap">
                        <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
                        <span class="hide-menu">Inventory</span>
                    </li>

                    @if (Auth::user()->role === 'admin')
                        <li class="sidebar-item">
                            <a class="sidebar-link {{ request()->is('category*') ? 'active' : '' }}"
                                href="/category" aria-expanded="false">
                                <span>
                                    <iconify-icon icon="solar:layers-minimalistic-bold-duotone" class="fs-6"></iconify-icon>
                                </span>
                                <span class="hide-menu">Category</span>
                            </a>
                        </li>
                    @endif

                    <li class="sidebar-item">
                        <a class="sidebar-link {{ request()->is('product*') ? 'active' : '' }}"
                            href="/product" aria-expanded="false">
                            <span>
                                <iconify-icon icon="solar:box-bold-duotone" class="fs-6"></iconify-icon>
                            </span>
                            <span class="hide-menu">Product</span>
                        </a>
                    </li>
                    
                    <li class="sidebar-item">
                        <a class="sidebar-link {{ request()->is('transaction*', 'product/*/transaction') ? 'active' : '' }}"
                            href="{{ route('transaction.index') }}" aria-expanded="false">
                            <span>
                                <iconify-icon icon="solar:transfer-horizontal-bold-duotone" class="fs-6"></iconify-icon>
                            </span>
                            <span class="hide-menu">Transaction</span>
                        </a>
                    </li>

                    <li class="nav-small-cap">
                        <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
                        <span class="hide-menu">Account</span>
                    </li>

                    <li class="sidebar-item">
                        <a class="sidebar-link {{ request()->is('profile*') ? 'active' : '' }}"
                            href="/profile" aria-expanded="false">
                            <span>
                                <iconify-icon icon="solar:user-circle-bold-duotone" class="fs-6"></iconify-icon>
                            </span>
                            <span class="hide-menu">Profile</span>
                        </a>
                    </li>
                    
                    <li class="sidebar-item">
                        <form action="/logout" method="POST">
                            @csrf

                            <button type="submit"
                                class="sidebar-link border-0 bg-transparent w-100"
                                onclick="return confirm('Apakah Anda yakin ingin logout?')">
                                <span>
                                    <iconify-icon icon="solar:logout-bold-duotone" class="fs-6"></iconify-icon>
                                </span>
                                <span class="hide-menu">Logout</span>
                            </button>
                        </form>
                    </li>
                    @endauth

                @guest
                    <li class="nav-small-cap">
                        <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
                        <span class="hide-menu">Authentication</span>
                    </li>

                    <li class="sidebar-item">
                        <a class="sidebar-link {{ request()->is('login') ? 'active' : '' }}"
                            href="/login" aria-expanded="false">
                            <span>
                                <iconify-icon icon="solar:login-bold-duotone" class="fs-6"></iconify-icon>
                            </span>
                            <span class="hide-menu">Login</span>
                        </a>
                    </li>

                    <li class="sidebar-item">
                        <a class="sidebar-link {{ request()->is('register') ? 'active' : '' }}"
                            href="/register" aria-expanded="false">
                            <span>
                                <iconify-icon icon="solar:user-plus-bold-duotone" class="fs-6"></iconify-icon>
                            </span>
                            <span class="hide-menu">Register</span>
                        </a>
                    </li>
                @endguest

            </ul>
        </nav>
        <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll -->
</aside>
