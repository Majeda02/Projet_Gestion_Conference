<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{asset('assets/img/microphone.png')}}">
    <title>Dashboard - conférence</title>
    <!-- Custom CSS -->
    <link href="{{asset('assets/Admin/assets/extra-libs/c3/c3.min.css')}}" rel="stylesheet">
    <link href="{{asset('assets/Admin/assets/libs/chartist/dist/chartist.min.css')}}" rel="stylesheet">
    <link href="{{asset('assets/Admin/assets/extra-libs/jvector/jquery-jvectormap-2.0.2.css')}}" rel="stylesheet" />
    <!-- Custom CSS -->
    <link href="{{asset('assets/Admin/dist/css/style.min.css')}}" rel="stylesheet">
    <link href="{{asset('assets/css/accountSetting.css')}}" rel="stylesheet">
    

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->
</head>

<body>
    <!-- ============================================================== -->
    <!-- Preloader - style you can find in spinners.css -->
    <!-- ============================================================== -->
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
        <header class="topbar" data-navbarbg="skin6">
            <nav class="navbar top-navbar navbar-expand-md">
                <div class="navbar-header" data-logobg="skin6">
                    <!-- This is for the sidebar toggle which is visible on mobile only -->
                    <a class="nav-toggler waves-effect waves-light d-block d-md-none" href="javascript:void(0)"><i
                            class="ti-menu ti-close"></i></a>
                    <!-- ============================================================== -->
                    <!-- Logo -->
                    <!-- ============================================================== -->
                    <div class="navbar-brand">
                        <!-- Logo icon -->
                        <a href="/dashboard/{{ $admin->id }}">
                            
                            <!--End Logo icon -->
                            <!-- Logo text -->
                            <span class="logo-text">
                                <!-- dark Logo text -->
                                <img src="{{asset('assets/img/logo1.png')}}" alt="homepage" class="dark-logo" />
                                <!-- Light Logo text -->
                                <img src="{{asset('assets/img/logo1.png')}}" class="light-logo" alt="homepage" />
                            </span>
                        </a>
                    </div>
                    <a class="topbartoggler d-block d-md-none waves-effect waves-light" href="javascript:void(0)"
                        data-toggle="collapse" data-target="#navbarSupportedContent"
                        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><i
                            class="ti-more"></i></a>
                </div>
                <!-- ============================================================== -->
                <!-- End Logo -->
                <!-- ============================================================== -->
                <div class="navbar-collapse collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav float-left mr-auto ml-3 pl-1">    
                        <li class="nav-item d-none d-md-block">
                            <a class="nav-link" href="javascript:void(0)">
                                <div class="customize-input">
                                   <h2 style="color: #7B68EE;"> Hello {{$admin->FirstName}}</h2>
                                </div>
                            </a>
                        </li>
                    </ul>
                    <!-- ============================================================== -->
                    <!-- Right side toggle and nav items -->
                    <!-- ============================================================== -->
                    <ul class="navbar-nav float-right">
                        <!-- ============================================================== -->
                        <!-- Search -->
                        <!-- ============================================================== -->
                        <li class="nav-item d-none d-md-block">
                            
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="javascript:void(0)" data-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">
                                <img src="{{asset('assets/Admin/assets/images/users/profile-pic.jpg')}}" alt="user" class="rounded-circle"
                                    width="40">
                               
                            </a>
                            <div class="dropdown-menu dropdown-menu-right user-dd animated flipInY">
                            <a class="dropdown-item" href="/myprofile/{{ $admin->id }}"><i data-feather="user"
                                        class="svg-icon mr-2 ml-1"></i>
                                    My Profile</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="/adminTable/{{ $admin->id }}"><i data-feather="user"
                                        class="svg-icon mr-2 ml-1"></i>
                                    Admi's Table</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" aria-expanded="false" href="{{url('/login/logout')}}/">
                                    <i data-feather="power"class="svg-icon mr-2 ml-1"></i>
                                        Logout
                                </a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>
        <aside class="left-sidebar" data-sidebarbg="skin6">
            <!-- Sidebar scroll-->
            <div class="scroll-sidebar" data-sidebarbg="skin6">
                <!-- Sidebar navigation-->
                <nav class="sidebar-nav">
                    <ul id="sidebarnav">
                        <li class="sidebar-item"> <a class="sidebar-link sidebar-link" href="/dashboard/{{ $admin->id }}"
                                aria-expanded="false"><i data-feather="home" class="feather-icon"></i><span
                                    class="hide-menu">Dashboard</span></a></li>
                        
                        <li class="sidebar-item"> <a class="sidebar-link has-arrow" href="javascript:void(0)"
                                aria-expanded="false"><i data-feather="file-text" class="feather-icon"></i><span
                                    class="hide-menu">Attestation </span></a>
                            <ul aria-expanded="false" class="collapse  first-level base-level-line">
                                <li class="sidebar-item"><a href="/attestation/{{ $admin->id }}" class="sidebar-link"><span
                                            class="hide-menu"> For PhD students
                                        </span></a>
                                </li>
                               
                            </ul>
                        </li>
                        <li class="sidebar-item"> <a class="sidebar-link has-arrow" href="javascript:void(0)"
                                aria-expanded="false"><i data-feather="grid" class="feather-icon"></i><span
                                    class="hide-menu">Tables </span></a>
                            <ul aria-expanded="false" class="collapse  first-level base-level-line">
                                
                                <li class="sidebar-item"><a href="/table/{{ $admin->id }}" class="sidebar-link"><span
                                            class="hide-menu">
                                            Datatables
                                        </span></a>
                                </li>
                            </ul>
                        </li>                   
                        <li class="sidebar-item"> <a class="sidebar-link sidebar-link"  href="{{url('/login/logout')}}/"
                                aria-expanded="false"><i data-feather="log-out" class="feather-icon"></i><span
                                    class="hide-menu">Logout</span></a></li>
                    </ul>
                </nav>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </aside>
        <div class="page-wrapper">
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-7 align-self-center">
                        <div class="d-flex align-items-center">
                            <h4 class="title">Form</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container-fluid">
               
        <section class="registration-container">
        <section class="details-section">
            <form action="{{url('update-data/' .$admin->id) }}" method="post" class="registration-form">
                {{csrf_field()}}
                @method('PUT')
                <!-- Personal Details Section -->
                <section class="personal-details">
                    <div class="three-details-item">
                        <label for="fname">
                            <p>First Name</p>
                            <input type="text" name="firstName" id="fname" >
                        </label>
                        <label for="lname">
                            <p>Last Name </p>
                            <input type="text" name="lastName" id="lname" >
                        </label>
                       
                    </div>

                    <div class="three-details-item">
                    <label for="email">
                            <p>Email</p>
                            <input type="email" name="email" id="email" >
                        </label>

                        <label for="phone">
                            <p>Phone Number</p>
                            <input type="tel" name="number" id="phone" >
                        </label>
                      
                        
                    </div>
                    
                    <div class="three-details-item">
                    <label for="gender">
                            <p>Gender</p>
                            <input type="text" name="Gender" id="gender">
                        </label>

                        <label for="adress">
                            <p>Adress</p>
                            <input type="text" name="adress" id="adress" >
                        </label>

                    </div>
                    <div class="three-details-item">
                        <label for="society">
                            <p> Society</p>
                            <input type="text" name="society" id="society">
                        </label>
                        <label for="role">
                            <p> Role</p>
                            <input type="text" name="role" id="role">
                        </label>   
                    </div>
                    
                </section>

                <hr>

                <button class="submit-btn" type="submit"> Update </button>
            </form>
        </section>
    </section>
        </div>
        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
        <!-- ============================================================== -->
    </div>
    <script src="{{asset('assets/Admin/assets/libs/jquery/dist/jquery.min.js')}}"></script>
    <script src="{{asset('assets/Admin/assets/libs/popper.js/dist/umd/popper.min.js')}}"></script>
    <script src="{{asset('assets/Admin/assets/libs/bootstrap/dist/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('assets/Admin/dist/js/app-style-switcher.js')}}"></script>
    <script src="{{asset('assets/Admin/dist/js/feather.min.js')}}"></script>
    <script src="{{asset('assets/Admin/assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js')}}"></script>
    <script src="{{asset('assets/Admin/dist/js/sidebarmenu.js')}}"></script>
    <script src="{{asset('assets/Admin/dist/js/custom.min.js')}}"></script>
    <script src="{{asset('assets/Admin/assets/extra-libs/c3/d3.min.js')}}"></script>
    <script src="{{asset('assets/Admin/assets/extra-libs/c3/c3.min.js')}}"></script>
    <script src="{{asset('assets/Admin/assets/libs/chartist/dist/chartist.min.js')}}"></script>
    <script src="{{asset('assets/Admin/assets/libs/chartist-plugin-tooltips/dist/chartist-plugin-tooltip.min.js')}}"></script>
    <script src="{{asset('assets/Admin/assets/extra-libs/jvector/jquery-jvectormap-2.0.2.min.js')}}"></script>
    <script src="{{asset('assets/Admin/assets/extra-libs/jvector/jquery-jvectormap-world-mill-en.js')}}"></script>
    <script src="{{asset('assets/js/pages/dashboards/dashboard1.min.js')}}"></script>
    <script src="{{asset('assets/Admin/dist/js/pages/dashboards/dashboard1.min.js')}}"></script>
</body>
</html>