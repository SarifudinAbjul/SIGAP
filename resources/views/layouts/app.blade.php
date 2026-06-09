<!DOCTYPE html>
<html lang="id" dir="ltr" data-bs-theme="light" data-color-theme="Blue_Theme" data-layout="vertical">

<head>
    <!-- Required meta tags -->
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- Favicon icon-->
    <link rel="shortcut icon" type="image/png" href="{{ asset('build/assets/images/logos/favicon.png') }}" />
    <!-- Core Css -->
    <link rel="stylesheet" href="{{ asset('build/assets/css/styles.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('build/assets/libs/sweetalert2/dist/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('build/assets/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name') . '-' . $title }}</title>

    <style>
        :root {
            --bs-primary: #0F766E;
            --bs-primary-rgb: 15, 118, 110;
            --bs-primary-text-emphasis: #115E59;
            --bs-primary-bg-subtle: #F0FDFA;
            --bs-primary-border-subtle: #99F6E4;
            --bs-secondary: #14B8A6;
            --bs-secondary-rgb: 20, 184, 166;
            --bs-success: #059669;
            --bs-success-rgb: 5, 150, 105;
            --bs-success-text-emphasis: #047857;
            --bs-success-bg-subtle: #ECFDF5;
            --bs-success-border-subtle: #A7F3D0;
            --bs-warning: #D97706;
            --bs-warning-rgb: 217, 119, 6;
            --bs-warning-text-emphasis: #B45309;
            --bs-warning-bg-subtle: #FFFBEB;
            --bs-warning-border-subtle: #FDE68A;
            --bs-danger: #DC2626;
            --bs-danger-rgb: 220, 38, 38;
            --bs-danger-text-emphasis: #B91C1C;
            --bs-danger-bg-subtle: #FEF2F2;
            --bs-danger-border-subtle: #FECACA;
            --bs-info: #14B8A6;
            --bs-info-rgb: 20, 184, 166;
            --bs-info-text-emphasis: #0F766E;
            --bs-info-bg-subtle: #F0FDFA;
            --bs-info-border-subtle: #99F6E4;
            --bs-dark: #115E59;
            --bs-dark-rgb: 17, 94, 89;
        }
        .left-sidebar {
            background-color: #0F766E !important;
        }
        .left-sidebar .brand-logo {
            padding: 20px 20px 10px;
        }
        .left-sidebar .brand-logo .dark-logo {
            filter: brightness(0) invert(1);
        }
        .left-sidebar .nav-small-cap {
            color: rgba(255,255,255,0.6) !important;
            font-weight: 600;
        }
        .left-sidebar .nav-small-cap .nav-small-cap-icon {
            color: rgba(255,255,255,0.4) !important;
        }
        .left-sidebar .sidebar-nav .sidebar-item .sidebar-link {
            color: rgba(255,255,255,0.8) !important;
            font-weight: 500;
            border-radius: 8px;
            margin: 2px 12px;
        }
        .left-sidebar .sidebar-nav .sidebar-item .sidebar-link:hover {
            background-color: rgba(255,255,255,0.12) !important;
            color: #fff !important;
        }
        .left-sidebar .sidebar-nav .sidebar-item .sidebar-link.active {
            background-color: rgba(255,255,255,0.18) !important;
            color: #fff !important;
            font-weight: 600;
        }
        .left-sidebar .sidebar-nav .sidebar-item .sidebar-link .badge {
            background-color: #D97706 !important;
            color: #fff !important;
        }
        .left-sidebar .sidebar-nav .first-level .sidebar-link {
            padding-left: 40px !important;
        }
        .left-sidebar .sidebar-nav .first-level .sidebar-link .round-16 {
            border: 1.5px solid rgba(255,255,255,0.5) !important;
        }
        .left-sidebar .fixed-profile {
            background-color: rgba(255,255,255,0.1) !important;
            border-radius: 12px !important;
            margin: 8px 12px !important;
        }
        .left-sidebar .fixed-profile h6 {
            color: #fff !important;
        }
        .left-sidebar .fixed-profile span {
            color: rgba(255,255,255,0.7) !important;
        }
        .left-sidebar .fixed-profile .btn-outline-danger {
            color: rgba(255,255,255,0.7) !important;
        }
        .left-sidebar .fixed-profile .btn-outline-danger:hover {
            color: #DC2626 !important;
            background-color: rgba(255,255,255,0.15) !important;
        }
        .left-sidebar .sidebar-nav .has-arrow::after {
            border-color: rgba(255,255,255,0.6) !important;
        }
        .topbar .navbar .nav-link:hover,
        .topbar .navbar .nav-link.active {
            color: #0F766E !important;
        }
        .topbar .navbar .nav-icon-hover-bg:hover {
            background-color: rgba(15,118,110,0.08) !important;
        }
        .app-link .dropdown-menu .dropdown-item:hover {
            color: #0F766E !important;
        }
        .btn-primary {
            --bs-btn-bg: #0F766E !important;
            --bs-btn-border-color: #0F766E !important;
            --bs-btn-hover-bg: #115E59 !important;
            --bs-btn-hover-border-color: #115E59 !important;
            --bs-btn-active-bg: #0F766E !important;
            --bs-btn-active-border-color: #0F766E !important;
        }
        .btn-outline-primary {
            --bs-btn-color: #0F766E !important;
            --bs-btn-border-color: #0F766E !important;
            --bs-btn-hover-bg: #0F766E !important;
            --bs-btn-hover-border-color: #0F766E !important;
            --bs-btn-active-bg: #0F766E !important;
            --bs-btn-active-border-color: #0F766E !important;
        }
        .text-bg-primary {
            background-color: #0F766E !important;
        }
        .bg-primary-subtle {
            background-color: #F0FDFA !important;
        }
        .text-primary {
            color: #0F766E !important;
        }
        .border-primary {
            border-color: #0F766E !important;
        }
        .form-check-input:checked {
            background-color: #0F766E !important;
            border-color: #0F766E !important;
        }
        .page-wrapper .page-breadcrumb .breadcrumb .breadcrumb-item.active {
            color: #0F766E !important;
        }
        .customizer-btn {
            background-color: #0F766E !important;
            border-color: #0F766E !important;
        }
        .customizer-btn:hover {
            background-color: #115E59 !important;
        }
        .preloader {
            background-color: #F0FDFA !important;
        }
        .table thead th {
            color: #115E59 !important;
            font-weight: 700 !important;
        }
        .card-title {
            color: #115E59 !important;
        }
        .nav-tabs .nav-link.active {
            color: #0F766E !important;
            border-bottom-color: #0F766E !important;
        }
        .dropdown-item:hover,
        .dropdown-item:focus {
            color: #0F766E !important;
            background-color: #F0FDFA !important;
        }
    </style>

    @livewireStyles
</head>

<body>
    <!-- Preloader -->
    <div class="preloader">
        <img src="{{ asset('build/assets/images/logos/favicon.png') }}" alt="loader" class="lds-ripple img-fluid" />
    </div>
    <div id="main-wrapper">
        @if ($message = session('status'))
            <script>
                document.addEventListener("DOMContentLoaded", () => {
                    Swal.fire({
                        icon: "success",
                        title: "{{ $message }}",
                    })
                });
            </script>
        @endif
        <!-- Sidebar Start -->
        <x-admin.sidebar />
        <!--  Sidebar End -->
        <div class="page-wrapper">
            <!--  Header Start -->
            <header class="topbar">
                <x-admin.navbar />
            </header>
            <!--  Header End -->

            {{-- left-sidebar with-horizontal --}}

            {{-- endleft-sidebar with-horizontal --}}

            {{-- body-wrapper --}}
            <div class="body-wrapper">
                <div class="container-fluid">
                    {{ $slot }}
                </div>
            </div>
            {{-- @yield('content'); --}}
            {{-- end body-wrapper --}}
            <script>
                function handleColorTheme(e) {
                    document.documentElement.setAttribute("data-color-theme", e);
                }
            </script>
            <button
                class="btn btn-primary p-3 rounded-circle d-flex align-items-center justify-content-center customizer-btn"
                type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample"
                aria-controls="offcanvasExample">
                <i class="icon ti ti-settings fs-7"></i>
            </button>

            {{-- setting theme --}}
            <x-admin.setting-theme />
        </div>

        <!--  Search Bar -->
        {{-- <div class="modal fade" id="exampleModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-lg">
                <div class="modal-content rounded-1">
                    <div class="modal-header border-bottom">
                        <input type="search" class="form-control fs-3" placeholder="Search here" id="search" />
                        <a href="javascript:void(0)" data-bs-dismiss="modal" class="lh-1">
                            <i class="ti ti-x fs-5 ms-3"></i>
                        </a>
                    </div>
                    <div class="modal-body message-body" data-simplebar="">
                        <h5 class="mb-0 fs-5 p-1">Quick Page Links</h5>
                        <ul class="list mb-0 py-2">
                            <li class="p-1 mb-1 bg-hover-light-black">
                                <a href="javascript:void(0)">
                                    <span class="d-block">Modern</span>
                                    <span class="text-muted d-block">/dashboards/dashboard1</span>
                                </a>
                            </li>
                            <li class="p-1 mb-1 bg-hover-light-black">
                                <a href="javascript:void(0)">
                                    <span class="d-block">Dashboard</span>
                                    <span class="text-muted d-block">/dashboards/dashboard2</span>
                                </a>
                            </li>
                            <li class="p-1 mb-1 bg-hover-light-black">
                                <a href="javascript:void(0)">
                                    <span class="d-block">Contacts</span>
                                    <span class="text-muted d-block">/apps/contacts</span>
                                </a>
                            </li>
                            <li class="p-1 mb-1 bg-hover-light-black">
                                <a href="javascript:void(0)">
                                    <span class="d-block">Posts</span>
                                    <span class="text-muted d-block">/apps/blog/posts</span>
                                </a>
                            </li>
                            <li class="p-1 mb-1 bg-hover-light-black">
                                <a href="javascript:void(0)">
                                    <span class="d-block">Detail</span>
                                    <span
                                        class="text-muted d-block">/apps/blog/detail/streaming-video-way-before-it-was-cool-go-dark-tomorrow</span>
                                </a>
                            </li>
                            <li class="p-1 mb-1 bg-hover-light-black">
                                <a href="javascript:void(0)">
                                    <span class="d-block">Shop</span>
                                    <span class="text-muted d-block">/apps/ecommerce/shop</span>
                                </a>
                            </li>
                            <li class="p-1 mb-1 bg-hover-light-black">
                                <a href="javascript:void(0)">
                                    <span class="d-block">Modern</span>
                                    <span class="text-muted d-block">/dashboards/dashboard1</span>
                                </a>
                            </li>
                            <li class="p-1 mb-1 bg-hover-light-black">
                                <a href="javascript:void(0)">
                                    <span class="d-block">Dashboard</span>
                                    <span class="text-muted d-block">/dashboards/dashboard2</span>
                                </a>
                            </li>
                            <li class="p-1 mb-1 bg-hover-light-black">
                                <a href="javascript:void(0)">
                                    <span class="d-block">Contacts</span>
                                    <span class="text-muted d-block">/apps/contacts</span>
                                </a>
                            </li>
                            <li class="p-1 mb-1 bg-hover-light-black">
                                <a href="javascript:void(0)">
                                    <span class="d-block">Posts</span>
                                    <span class="text-muted d-block">/apps/blog/posts</span>
                                </a>
                            </li>
                            <li class="p-1 mb-1 bg-hover-light-black">
                                <a href="javascript:void(0)">
                                    <span class="d-block">Detail</span>
                                    <span
                                        class="text-muted d-block">/apps/blog/detail/streaming-video-way-before-it-was-cool-go-dark-tomorrow</span>
                                </a>
                            </li>
                            <li class="p-1 mb-1 bg-hover-light-black">
                                <a href="javascript:void(0)">
                                    <span class="d-block">Shop</span>
                                    <span class="text-muted d-block">/apps/ecommerce/shop</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div> --}}
        <!--  Shopping Cart -->
        {{-- <div class="offcanvas offcanvas-end shopping-cart" tabindex="-1" id="offcanvasRight"
            aria-labelledby="offcanvasRightLabel">
            <div class="offcanvas-header justify-content-between py-4">
                <h5 class="offcanvas-title fs-5 fw-semibold" id="offcanvasRightLabel">
                    Shopping Cart
                </h5>
                <span class="badge bg-primary rounded-4 px-3 py-1 lh-sm">5 new</span>
            </div>
            <div class="offcanvas-body h-100 px-4 pt-0" data-simplebar>
                <ul class="mb-0">
                    <li class="pb-7">
                        <div class="d-flex align-items-center">
                            <img src="../assets/images/products/product-1.jpg" width="95" height="75"
                                class="rounded-1 me-9 flex-shrink-0" alt="modernize-img" />
                            <div>
                                <h6 class="mb-1">Supreme toys cooker</h6>
                                <p class="mb-0 text-muted fs-2">Kitchenware Item</p>
                                <div class="d-flex align-items-center justify-content-between mt-2">
                                    <h6 class="fs-2 fw-semibold mb-0 text-muted">$250</h6>
                                    <div class="input-group input-group-sm w-50">
                                        <button class="btn border-0 round-20 minus p-0 bg-success-subtle text-success"
                                            type="button" id="add1">
                                            -
                                        </button>
                                        <input type="text"
                                            class="form-control round-20 bg-transparent text-muted fs-2 border-0 text-center qty"
                                            placeholder="" aria-label="Example text with button addon"
                                            aria-describedby="add1" value="1" />
                                        <button class="btn text-success bg-success-subtle p-0 round-20 border-0 add"
                                            type="button" id="addo2">
                                            +
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="pb-7">
                        <div class="d-flex align-items-center">
                            <img src="../assets/images/products/product-2.jpg" width="95" height="75"
                                class="rounded-1 me-9 flex-shrink-0" alt="modernize-img" />
                            <div>
                                <h6 class="mb-1">Supreme toys cooker</h6>
                                <p class="mb-0 text-muted fs-2">Kitchenware Item</p>
                                <div class="d-flex align-items-center justify-content-between mt-2">
                                    <h6 class="fs-2 fw-semibold mb-0 text-muted">$250</h6>
                                    <div class="input-group input-group-sm w-50">
                                        <button class="btn border-0 round-20 minus p-0 bg-success-subtle text-success"
                                            type="button" id="add2">
                                            -
                                        </button>
                                        <input type="text"
                                            class="form-control round-20 bg-transparent text-muted fs-2 border-0 text-center qty"
                                            placeholder="" aria-label="Example text with button addon"
                                            aria-describedby="add2" value="1" />
                                        <button class="btn text-success bg-success-subtle p-0 round-20 border-0 add"
                                            type="button" id="addon34">
                                            +
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="pb-7">
                        <div class="d-flex align-items-center">
                            <img src="../assets/images/products/product-3.jpg" width="95" height="75"
                                class="rounded-1 me-9 flex-shrink-0" alt="modernize-img" />
                            <div>
                                <h6 class="mb-1">Supreme toys cooker</h6>
                                <p class="mb-0 text-muted fs-2">Kitchenware Item</p>
                                <div class="d-flex align-items-center justify-content-between mt-2">
                                    <h6 class="fs-2 fw-semibold mb-0 text-muted">$250</h6>
                                    <div class="input-group input-group-sm w-50">
                                        <button class="btn border-0 round-20 minus p-0 bg-success-subtle text-success"
                                            type="button" id="add3">
                                            -
                                        </button>
                                        <input type="text"
                                            class="form-control round-20 bg-transparent text-muted fs-2 border-0 text-center qty"
                                            placeholder="" aria-label="Example text with button addon"
                                            aria-describedby="add3" value="1" />
                                        <button class="btn text-success bg-success-subtle p-0 round-20 border-0 add"
                                            type="button" id="addon3">
                                            +
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
                <div class="align-bottom">
                    <div class="d-flex align-items-center pb-7">
                        <span class="text-dark fs-3">Sub Total</span>
                        <div class="ms-auto">
                            <span class="text-dark fw-semibold fs-3">$2530</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center pb-7">
                        <span class="text-dark fs-3">Total</span>
                        <div class="ms-auto">
                            <span class="text-dark fw-semibold fs-3">$6830</span>
                        </div>
                    </div>
                    <a href="../main/eco-checkout.html" class="btn btn-outline-primary w-100">Go to shopping
                        cart</a>
                </div>
            </div>
        </div> --}}
    </div>
    <div class="dark-transparent sidebartoggler"></div>
    <x-admin.script />
    @livewireScripts
</body>

</html>
