 {{-- $default_title = "MMECLOUD.TECH";
 $default_description = "MMECLOUD.TECH";
 $default_img = "";
 $site_name = "MMECLOUD.TECH";
 $meta_title = isset($meta_title) && !empty($meta_title) ? $meta_title : $default_title ;
 $meta_desc = isset($meta_desc) && !empty($meta_desc) ? $meta_desc : $default_description;
 $current_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
 $canonical_url = strtok($current_url, '?'); --}}


 <!DOCTYPE html>
 <html lang="en">

 <head>
     <!-- Required meta tags -->
     <meta charset="utf-8">
     <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

     <!-- Links Of CSS File -->
     <link rel="stylesheet" href="{{ asset('assets/css/sidebar-menu.css') }}">
     <link rel="stylesheet" href="{{ asset('assets/css/simplebar.css') }}">
     <link rel="stylesheet" href="{{ asset('assets/css/prism.css') }}">
     <link rel="stylesheet" href="{{ asset('assets/css/quill.snow.css') }}">
     <link rel="stylesheet" href="{{ asset('assets/css/remixicon.css') }}">
     <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.min.css') }}">
     <link rel="stylesheet" href="{{ asset('assets/css/jsvectormap.min.css') }}">
     <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
     <!-- jQuery -->
     <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

     <!-- Select2 CSS -->
     <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

     <!-- Select2 JS -->
     <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

     <!-- date picker -->
     <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
     <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

     <!-- Summer note  -->
     <!-- CSS -->
     <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
     <!-- JS -->
     <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>


     <!-- Favicon -->
     <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">

     <!-- Title -->
     <title>@yield('title', 'MMECLOUD')</title>
     <meta name="description" content="MME Cloud" />
     <meta name="robots" content="noindex, nofollow">
 </head>

 <body class="bg-body-bg">

     <!-- Start Preloader Area -->
     <!-- <div class="preloader" id="preloader">
            <div class="preloader">
                <div class="waviy position-relative">
                    <span class="d-inline-block">M</span>
                    <span class="d-inline-block">M</span>
                    <span class="d-inline-block">E</span>
                    <span class="d-inline-block">C</span>
                    <span class="d-inline-block">L</span>
                    <span class="d-inline-block">O</span>
                    <span class="d-inline-block">U</span>
                    <span class="d-inline-block">D</span>
                    <span class="d-inline-block">.</span>
                    <span class="d-inline-block">T</span>
                    <span class="d-inline-block">E</span>
                    <span class="d-inline-block">C</span>
                    <span class="d-inline-block">H</span>

                </div>
            </div>
        </div> -->
     <!-- End Preloader Area -->
     <!-- Start Main Content Area -->
     <div class="container-fluid">
         <div class="main-content d-flex flex-column">
             <!-- Start Header Area -->
             <header class="header-area bg-white mb-4 rounded-10 border border-white" id="header-area"
                 style="    background-color: #1b232d !important;">
                 <div class="row align-items-center">
                     <div class="col-md-6">
                         <div class="left-header-content">
                             <ul
                                 class="d-flex align-items-center ps-0 mb-0 list-unstyled justify-content-center justify-content-md-start">
                                 <li class="d-xl-none">
                                     <button
                                         class="header-burger-menu bg-transparent p-0 border-0 position-relative top-3"
                                         id="header-burger-menu">
                                         <span class="border-1 d-block for-dark-burger"
                                             style="border-bottom: 1px solid #475569; height: 1px; width: 25px;"></span>
                                         <span class="border-1 d-block for-dark-burger"
                                             style="border-bottom: 1px solid #475569; height: 1px; width: 25px; margin: 6px 0;"></span>
                                         <span class="border-1 d-block for-dark-burger"
                                             style="border-bottom: 1px solid #475569; height: 1px; width: 25px;"></span>
                                     </button>
                                 </li>
                                 {{-- <li>
                                     <form class="src-form position-relative">
                                         <input type="text" class="form-control" placeholder="Search here...">
                                         <div
                                             class="src-btn position-absolute top-50 start-0 translate-middle-y bg-transparent p-0 border-0">
                                             <span class="material-symbols-outlined">search</span>
                                         </div>
                                     </form>
                                 </li> --}}
                             </ul>
                         </div>
                     </div>

                     <div class="col-md-6">
                         <div class="right-header-content mt-3 mt-md-0">
                             <ul
                                 class="d-flex align-items-center justify-content-center justify-content-md-end ps-0 mb-0 list-unstyled">

                                 <li class="header-right-item light-dark-item">
                                     <div class="light-dark">
                                         <button class="switch-toggle dark-btn p-0 bg-transparent lh-0 border-0"
                                             id="switch-toggle">
                                             <span class="dark"><i
                                                     class="material-symbols-outlined">dark_mode</i></span>
                                             <span class="light"><i
                                                     class="material-symbols-outlined">light_mode</i></span>
                                         </button>
                                     </div>
                                 </li>

                                 <li class="header-right-item messages-item">
    <livewire:header-chat-notifications />
</li>
                                 <li class="header-right-item">
                                     <livewire:header-notifications />
                                 </li>
                                 <li class="header-right-item">
                                     <div class="dropdown admin-profile">
                                         <div class="d-xxl-flex align-items-center bg-transparent border-0 text-start p-0 cursor dropdown-toggle"
                                             data-bs-toggle="dropdown">
                                             <div class="flex-shrink-0 position-relative">
                                                 <img class="rounded-circle admin-img-width-for-mobile"
                                                     style="width: 40px; height: 40px;"
                                                     src="{{ Auth::user()->profile_image_url }}" alt="admin">
                                                 <span
                                                     class="d-block bg-success-60 border border-2 border-white rounded-circle position-absolute end-0 bottom-0"
                                                     style="width: 11px; height: 11px;"></span>
                                             </div>
                                         </div>

                                         <div class="dropdown-menu border-0 bg-white dropdown-menu-end">
                                             <div class="d-flex align-items-center info">
                                                 <div class="flex-shrink-0">
                                                     <img class="rounded-circle admin-img-width-for-mobile"
                                                         style="width: 40px; height: 40px;"
                                                         src="{{ Auth::user()->profile_image_url }}" alt="admin">
                                                 </div>
                                                 <div class="flex-grow-1 ms-10">
                                                     <h3 class="fw-medium fs-17 mb-0">{{ Auth::user()->username }}
                                                     </h3>
                                                     <span class="fs-15 fw-medium">{{ Auth::user()->email }}</span>
                                                     {{ Auth::user()->primaryRole->name }}
                                                 </div>
                                             </div>
                                             <ul class="admin-link mb-0 list-unstyled">
                                                 <li>
                                                     <a class="dropdown-item admin-item-link d-flex align-items-center text-body"
                                                         href="{{ route('profile.edit') }}">
                                                         <i class="material-symbols-outlined">person</i>
                                                         <span class="ms-2">My Profile</span>
                                                     </a>
                                                 </li>
                                                 <li>
                                                     <a class="dropdown-item admin-item-link d-flex align-items-center text-body"
                                                         href="settings.php">
                                                         <i class="material-symbols-outlined">settings</i>
                                                         <span class="ms-2">Settings</span>
                                                     </a>
                                                 </li>
                                                 <li>
                                                     <a class="dropdown-item admin-item-link d-flex align-items-center text-body"
                                                         href="tickets.php">
                                                         <i class="material-symbols-outlined">info</i>
                                                         <span class="ms-2">Support</span>
                                                     </a>
                                                 </li>
                                                 <li>
                                                     <form method="POST" action="{{ route('logout') }}">
                                                         @csrf
                                                         <button type="submit"
                                                             class="dropdown-item admin-item-link d-flex align-items-center text-body">
                                                             <i class="material-symbols-outlined">logout</i>
                                                             <span class="ms-2">Logout</span>
                                                         </button>
                                                     </form>
                                                 </li>
                                             </ul>
                                         </div>
                                     </div>
                                 </li>
                             </ul>
                         </div>
                     </div>
                 </div>

                 @livewireStyles
             </header>
             <!-- End Header Area -->
