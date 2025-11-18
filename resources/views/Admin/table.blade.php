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
    <link rel="icon" type="image/png" sizes="16x16" href="{{asset('assets/Admin/assets/images/microphone.png')}}">
    <title>Table | Conference</title>
     <!-- This page plugin CSS -->
     <link href="{{asset('assets/Admin/assets/extra-libs/datatables.net-bs4/css/dataTables.bootstrap4.css')}}" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{asset('assets/Admin/dist/css/style.min.css')}}" rel="stylesheet">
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
    <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">
        <header class="topbar" data-navbarbg="skin6">
            <nav class="navbar top-navbar navbar-expand-md">
                <div class="navbar-header" data-logobg="skin6">
                    <!-- This is for the sidebar toggle which is visible on mobile only -->
                    <a class="nav-toggler waves-effect waves-light d-block d-md-none" href="javascript:void(0)"><i
                            class="ti-menu ti-close"></i></a>
                    <div class="navbar-brand">
                        <!-- Logo icon -->
                        <a href="/dashboard/{{ $admin->id }}">
                            <b class="logo-icon">
                                <!-- Dark Logo icon -->
                                <img src="{{asset('assets/Admin/assets/images/logo.png')}}" alt="homepage" class="dark-logo" />
                                <!-- Light Logo icon -->
                                <img src="{{asset('assets/Admin/assets/images/logo.png')}}" alt="homepage" class="light-logo" />
                            </b>             
                        </a>
                    </div>
                    <a class="topbartoggler d-block d-md-none waves-effect waves-light" href="javascript:void(0)"
                        data-toggle="collapse" data-target="#navbarSupportedContent"
                        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><i
                            class="ti-more"></i></a>
                </div>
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
                    <ul class="navbar-nav float-right">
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
            </div>
        </aside>
        <div class="page-wrapper">
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-10 align-self-center">
                        <h4 class="page-title text-truncate text-dark font-weight-medium mb-1"> Tables</h4>
                    </div>
                </div>
            </div>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Visitor's Table</h4>
                                
                                <div class="table-responsive">
                                    <table id="zero_config" class="table table-striped table-bordered no-wrap">
                                            <tr>
                                              
                                                <th>First Name</th>
                                                <th>Last Name</th>
                                                <th>Age</th>
                                                <th>Gender</th>
                                                <th>Phone number</th>
                                                <th>Email</th>
                                                <th>Thematic</th>
                                                <th>Axe</th>
                                                <th>Action</th>
                                            </tr>
                                            @foreach($visiteur as $v)
                                            <tr>
                                                
                                                <td>{{$v -> firstName}}</td>
                                                <td>{{$v -> lastName}}</td>
                                                <td>{{$v -> age}}</td>
                                                <td>{{$v -> Gender}}</td>
                                                <td>{{$v -> number}}</td>
                                                <td>{{$v -> email}}</td>
                                                <td>{{$v -> thematic}}</td>
                                                <td>{{$v -> axe}}</td>
                                                <td> 

                                                <a href="{{ url('delete/'.$v->id.'/'.$admin->id) }}" class="btn btn-danger">Delete</a>
                                                </td>
                                            </tr>
                                            @endforeach
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                
                <!-- order table -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Participant's Table</h4>
                                <div class="table-responsive">
                                    <table id="default_order" class="table table-striped table-bordered display no-wrap"
                                        style="width:100%">
                                        <tr>
                                               
                                                <th>First Name</th>
                                                <th>Last Name</th>
                                                <th>Age</th>
                                                <th>Gender</th>
                                                <th>Phone number</th>
                                                <th>Email</th>
                                                <th>Thematic</th>
                                                <th>Axe</th>
                                                <th>PhD File</th>
                                                <th>Action</th>

                                            </tr>
                                            @foreach($participant as $p)
                                            <tr>
                                             
                                                <td>{{$p -> firstName}}</td>
                                                <td>{{$p -> lastName}}</td>
                                                <td>{{$p -> age}}</td>
                                                <td>{{$p -> Gender}}</td>
                                                <td>{{$p -> number}}</td>
                                                <td>{{$p -> email}}</td>
                                                <td>{{$p -> thematic}}</td>
                                                <td>{{$p -> axe}}</td>
                                                <td>{{$p -> phdFile}}</td>
                                                <td> 

                                                     <a href="{{url('remove/'.$p->id. '/'.$admin->id)}}" class="btn btn-danger">Delete</a>
                                                </td>
                                            </tr>
                                            @endforeach
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </div>
    <script src="{{asset('assets/Admin/assets/libs/jquery/dist/jquery.min.js')}}"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="{{asset('assets/Admin/assets/libs/popper.js/dist/umd/popper.min.js')}}"></script>
    <script src="{{asset('assets/Admin/assets/libs/bootstrap/dist/js/bootstrap.min.js')}}"></script>
    <!-- apps -->
    <!-- apps -->
    <script src="{{asset('assets/Admin/dist/js/app-style-switcher.js')}}"></script>
    <script src="{{asset('assets/Admin/dist/js/feather.min.js')}}"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="{{asset('assets/Admin/assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js')}}"></script>
    <script src="{{asset('assets/Admin/assets/extra-libs/sparkline/sparkline.js')}}"></script>
    <!--Wave Effects -->
    <!-- themejs -->
    <!--Menu sidebar -->
    <script src="{{asset('assets/Admin/dist/js/sidebarmenu.js')}}"></script>
    <!--Custom JavaScript -->
    <script src="{{asset('assets/Admin/dist/js/custom.min.js')}}"></script>
    <!--This page plugins -->
    <script src="{{asset('assets/Admin/assets/extra-libs/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('assets/Admin/dist/js/pages/datatable/datatable-basic.init.js')}}"></script>
</body>

</html>