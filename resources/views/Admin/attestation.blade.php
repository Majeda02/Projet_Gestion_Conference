<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <style type='text/css'>
         .button-34 {
            background: #7B68EE;
            border-radius: 999px;
            box-shadow: #7B68EE 0 10px 20px -10px;
            color: #FFFFFF;
            cursor: pointer;
            font-family: Inter,sans-serif;
            font-size: 16px;
            opacity: 1;
            padding: 8px 18px;
            border: 0;
        }
        .row {
            color: black;
            display: table;
            font-family: Georgia, serif;
            font-size: 24px;
            text-align: center;
        }

        .container {
            border: 8px solid #7B68EE;
            width: 750px;
            height: 563px;
            display: table-cell;
            vertical-align: middle;
            margin: 0 auto;
            text-align: center;
        }

        .logo {
            color: #000000;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo img {
            margin-right: 10px;
        }

        .marquee {
            color: #000000;
            font-size: 48px;
            margin: 20px;
        }

        .assignment {
            margin: 20px;
        }

        .person {
            border-bottom: 2px solid black;
            font-size: 32px;
            font-style: italic;
            margin: 20px auto;
            width: 400px;
        }

        .reason {
            margin: 20px;
        }

        .name {
            font-size: 80px;
        }

        .name input {
            font-size: 48px;
            width: 100%;
            text-align: center;
            color: #7B68EE;
            border: none; /* Supprime la bordure par défaut */
            outline: none; /* Supprime la mise en surbrillance par défaut */
            border-bottom: 1px solid black; /* Ajoute une bordure en bas par défaut */
        }
    </style>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{asset('assets/Admin/assets/images/microphone.png')}}">
    <title>Attestation | Conference</title>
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
    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">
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
                            <b class="logo-icon">
                                <!-- Dark Logo icon -->
                                <img src="{{asset('assets/Admin/assets/images/logo.png')}}" alt="homepage" class="dark-logo" />
                                <!-- Light Logo icon -->
                                <img src="{{asset('assets/Admin/assets/images/logo.png')}}" alt="homepage" class="light-logo" />
                            </b>
                            <!--End Logo icon --> 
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
            <div class="scroll-sidebar" data-sidebarbg="skin6">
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
            </div>
            <div class="container-fluid">
                <div class="row" id="attestationContent">
                    <div class="container">
                        <div class="logo"><br>
                            <i class="fa fa-microphone" style="font-size:25px;color:#7B68EE; margin-right: 5px;"></i> Conference
                        </div>
                        <div class="marquee">
                            Conference Attendance Certificate
                        </div>
            
                        <div class="assignment">
                            Presented to the attendees of:
                        </div>
                        <form id="attestationForm" class="name">
                           <label>
                              <input type="text" placeholder="Participant's Name" name="Name">
                          </label>
                       </form>
                        <div class="reason">
                            For valuable contributions to the discussions <br/>and exchange of ideas during our conference<br/>    
                        </div>
                    </div>
                </div><br>
               
<button class="button-34" id="download-pdf" role="button">Download PDF</button>
                    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js">
                    </script>
                    <script type="text/javascript">
                        window.onload = function () {
                            var nameInput = document.querySelector('input[name="Name"]');

                            // Écoutez l'événement input sur le champ de saisie du nom
                            nameInput.addEventListener('input', function () {
                                // Vérifiez si le champ de saisie du nom est vide
                                if (nameInput.value === 'Participant\'s Name') {
                                    // Si le champ est vide, ajoutez la bordure
                                    nameInput.style.border = '2px solid black';
                                } else {
                                    // Sinon, supprimez la bordure
                                    nameInput.style.border = 'none';
                                }
                            });
                        };
                        document.getElementById('download-pdf').addEventListener('click', function () {
                            var element = document.querySelector('.container'); // Sélectionnez l'élément contenant le contenu que vous voulez convertir en PDF
                            html2pdf(element);
                        });
                    </script>
            </div>  
        </div>
    <div class="chat-windows "></div>


    <script src="{{asset('assets/Admin/assets/libs/jquery/dist/jquery.min.js ')}}"></script>
    <script src="{{asset('assets/Admin/assets/libs/popper.js/dist/umd/popper.min.js')}} "></script>
    <script src="{{asset('assets/Admin/assets/libs/bootstrap/dist/js/bootstrap.min.js')}} "></script>
    <script src="{{asset('assets/Admin/dist/js/app.min.js')}} "></script>
    <script src="{{asset('assets/Admin/dist/js/app.init-menusidebar.js')}}"></script>
    <script src="{{asset('assets/Admin/dist/js/app-style-switcher.js')}} "></script>
    <script src="{{asset('assets/Admin/dist/js/feather.min.js')}}"></script>
    <script src="{{asset('assets/Admin/assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js')}} "></script>
    <script src="{{asset('assets/Admin/assets/extra-libs/sparkline/sparkline.js')}} "></script>
    <script src="{{asset('assets/Admin/dist/js/sidebarmenu.js')}} "></script>
    <script src="{{asset('assets/Admin/dist/js/custom.min.js ')}}"></script>
</body>
</html>
