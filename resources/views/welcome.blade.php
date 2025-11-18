<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Manup Template">
    <meta name="keywords" content="Manup, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <title> Conference | home</title>
    <link rel="shortcut icon" type="image/x-icon" href="asset{{('assets/img/microphone.png')}}">

    <!-- Google Font -->
    <link href="{{asset('assets/css/css1')}}" type="text/css" rel="stylesheet">
    <link href="{{asset('assets/css/css2')}}" type="text/css" rel="stylesheet">


    <!-- Css Styles -->
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}" type="text/css">
    <link rel="stylesheet" href="{{asset('assets/css/font-awesome.min.css')}}" type="text/css">
    <link rel="stylesheet" href="{{asset('assets/css/elegant-icons.css')}}" type="text/css">
    <link rel="stylesheet" href="{{asset('assets/css/owl.carousel.min.css')}}" type="text/css">
    <link rel="stylesheet" href="{{asset('assets/css/magnific-popup.css')}}" type="text/css">
    <link rel="stylesheet" href="{{asset('assets/css/slicknav.min.css')}}" type="text/css">
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}" type="text/css">
</head>

<body>
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <!-- Header Section Begin -->
    <header class="header-section">
        <div class="container">
            <div class="logo">
                <a href="/index">
                    <img src="{{asset('assets/img/logo1.png')}}" alt="" >
                </a>
            </div>
            <div class="nav-menu">
                <nav class="mainmenu mobile-menu">
                   
                   <ul>
                        <li class="active"><a href="{{ url('/') }}">home</a></li>
                        <li><a href="{{ url('/about-us') }}">About</a></li>
                        <li><a href="{{ url('/speaker') }}">Speakers</a>
                            <ul class="dropdown">
                                <li><a href="#boubouh">Aymane BOUBOUH</a></li>
                                <li><a href="#ghita">Ghita MIZDID</a></li>
                                <li><a href="#hilal">Oubeid HLAL</a></li>
                                <li><a href="#gera">Geraldine VEDRENNE</a></li>
                                <li><a href="#saad">Saad BENJELLOUN</a></li>
                                <li><a href="#afaf">Afaf SMAIL</a></li>

                            </ul>
                        </li>
                        <li><a href= "{{ url('/program') }}">Program</a></li>
                        <li><a href= "{{ url('/contact') }}">Contacts</a></li>
                    </ul>
                </nav>
                <a href="{{ url('/register') }}" class="primary-btn top-btn"><i class="fa fa-ticket"></i> Register</a>
            </div>
            <div id="mobile-menu-wrap"></div>
        </div>
    </header>
    <!-- Header End -->

    <!-- Hero Section Begin -->
    <section class="hero-section set-bg" data-setbg="{{asset('assets/img/hero.jpg')}}">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="hero-text">
                        <span>23 to 25 May 2024, Mövenpick hotel, Marrakech</span>
                        <h2>18th Spring <br /> of Cardiology</h2>
                        <a href="/register" class="primary-btn">Register</a><br><br><br><br><br>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Hero Section End -->

   <!-- Counter Section Begin -->
   <section class="counter-section bg-gradient">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="counter-text">
                    <span>Conference Date</span>
                    <h3>Count Every Second <br />Until the Event</h3>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="cd-timer">
                    <div class="cd-item">
                        <div class="cd-number days"></div>
                        <div class="cd-label">days</div>
                    </div>
                    <div class="cd-item">
                        <div class="cd-number hours"></div>
                        <div class="cd-label">hrs</div>
                    </div>
                    <div class="cd-item">
                        <div class="cd-number minutes"></div>
                        <div class="cd-label">mins</div>
                    </div>
                    <div class="cd-item">
                        <div class="cd-number seconds"></div>
                        <div class="cd-label">secs</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
    <!-- Counter Section End -->
    <br><br><br><br><br>
    <!-- Team Member Section Begin -->
    <section class="team-member-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h2>Who’s speaking</h2>
                        <p>These are our communicators, you can see each person information</p>
                    </div>
                </div>
            </div>
        </div>
        <table width="85%">
            <tr>
                <td>
                    <div class="member-item set-bg" data-setbg="{{asset('assets/img/team-member/member-1.jpeg')}}">
                        <div class="mi-social">
                            <div class="mi-social-inner bg-gradient" id="boubouh">
                                <a href="https://www.facebook.com/drboubouh/"  target="_blank"><i class="fa fa-facebook"></i></a>
                                <a href="https://www.instagram.com/drboubouh/?hl=fr"  target="_blank"><i class="fa fa-instagram"></i></a>
                                <a href="https://twitter.com/boubouhaymane?ref_src=twsrc%5Egoogle%7Ctwcamp%5Eserp%7Ctwgr%5Eauthor"  target="_blank"><i class="fa fa-twitter"></i></a>
                                <a href="https://www.linkedin.com/in/ghita-mizdid-4b5b00216/"  target="_blank"><i class="fa fa-linkedin"></i></a>
                            </div>
                        </div>
                        <div class="mi-text">
                            <h5>DR.Aymane BOUBOUH</h5>
                            <span>Speaker</span>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="member-item set-bg" data-setbg="{{asset('assets/img/team-member/member-2.jpeg')}}">
                        <div class="mi-social">
                            <div class="mi-social-inner bg-gradient" id="ghita">
                                <a href="https://www.facebook.com/ghitamiz/?locale=fr_FR"  target="_blank"><i class="fa fa-facebook"></i></a>
                                <a href="https://www.instagram.com/ghitamiz/"  target="_blank"><i class="fa fa-instagram"></i></a>
                                <a href="https://twitter.com/gmizdid?lang=fr"  target="_blank"><i class="fa fa-twitter"></i></a>
                                <a href="https://www.linkedin.com/in/ghita-mizdid-4b5b00216/"  target="_blank"><i class="fa fa-linkedin"></i></a>
                            </div>
                        </div>
                        <div class="mi-text">
                            <h5> DR.Ghita MIZDID</h5>
                            <span>Speaker</span>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="member-item set-bg" data-setbg="{{asset('assets/img/team-member/member-3.jpeg')}}">
                        <div class="mi-social">
                            <div class="mi-social-inner bg-gradient" id="hilal">
                                <a href="https://www.facebook.com/p/Oubeid-Hilal-100087151995284/"  target="_blank"><i class="fa fa-facebook"></i></a>
                                <a href="https://www.instagram.com/droubeidallah/"  target="_blank"><i class="fa fa-instagram"></i></a>
                                <a href="https://twitter.com/droubeidallah?lang=fr"  target="_blank"><i class="fa fa-twitter"></i></a>
                                <a href="https://www.linkedin.com/in/dr-oubeid-allah-hlal-31b22a182/"  target="_blank"><i class="fa fa-linkedin"></i></a>
                            </div>
                        </div>
                        <div class="mi-text">
                            <h5>DR.Oubeid HLAL</h5>
                            <span>Speaker</span>
                        </div>
                    </div>
                </td>
            </tr>
            <tr>
               
                <td>
                    <div class="member-item set-bg" data-setbg="{{asset('assets/img/team-member/member-5.jpeg')}}">
                        <div class="mi-social">
                            <div class="mi-social-inner bg-gradient" id="gera">
                                <a href="{{url('https://www.facebook.com/profile.php?id=100089908573633')}}"  target="_blank"><i class="fa fa-facebook"></i></a>
                                <a href="https://www.instagram.com/dr_geraldine_vedrenne/"  target="_blank"><i class="fa fa-instagram"></i></a>
                                <a href="https://twitter.com/VedrenneGraldi1"  target="_blank"><i class="fa fa-twitter"></i></a>
                                <a href="https://www.linkedin.com/in/geraldine-vedrenne-a0066863/?originalSubdomain=fr"  target="_blank"><i class="fa fa-linkedin"></i></a>
                            </div>
                        </div>
                        <div class="mi-text">
                            <h5> DR.Geraldine VEDRENNE</h5>
                            <span>Speaker</span>
                        </div>
                    </div> 
                </td>
                <td>
                    <div class="member-item set-bg" data-setbg="{{asset('assets/img/team-member/member-4.jpeg')}}">
                        <div class="mi-social">
                            <div class="mi-social-inner bg-gradient" id="saad">
                                <a href="https://www.facebook.com/dr.saadbenjelloun/?locale=fr_FR"  target="_blank"><i class="fa fa-facebook"></i></a>
                                <a href="https://www.instagram.com/dr.saadbenjelloun/?hl=fr"  target="_blank"><i class="fa fa-instagram"></i></a>
                                <a href="#"><i class="fa fa-twitter"  target="_blank"></i></a>
                                <a href="https://www.linkedin.com/in/dr-saad-benjelloun/"  target="_blank"><i class="fa fa-linkedin"></i></a>
                            </div>
                        </div>
                        <div class="mi-text">
                            <h5> DR.Saad BENJELLOUN</h5>
                            <span>Speaker</span>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="member-item set-bg" data-setbg="{{asset('assets/img/team-member/member-6.jpeg')}}">
                        <div class="mi-social">
                            <div class="mi-social-inner bg-gradient" id="afaf">
                                <a href="https://www.facebook.com/drsmailafaf/?locale=fr_FR"  target="_blank"><i class="fa fa-facebook"></i></a>
                                <a href="https://www.instagram.com/dr_smail_afaf_/"  target="_blank"><i class="fa fa-instagram"></i></a>
                                <a href="#"><i class="fa fa-twitter"  target="_blank"></i></a>
                                <a href="https://www.linkedin.com/in/afaf-smail-807277182/"  target="_blank"><i class="fa fa-linkedin"></i></a>
                            </div>
                        </div>
                        <div class="mi-text">
                            <h5>DR.Afaf SMAIL</h5>
                            <span>Speaker</span>
                        </div>
                    </div>
                </td>
            </tr>
        </table>    
    </section>
    <!-- Team Member Section End -->

    <!-- Schedule Section Begin -->
    <section class="schedule-section spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h2>Our Program </h2>
                        <p>Do not miss anything topic about the event</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="schedule-tab">
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#tabs-1" role="tab">
                                    <h5>Day 1</h5>
                                    <p>May 23, 2024</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tabs-2" role="tab">
                                    <h5>Day 2</h5>
                                    <p>May 24, 2024</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tabs-3" role="tab">
                                    <h5>Day 3</h5>
                                    <p>May 25, 2024</p>
                                </a>
                            </li>
                            
                        </ul><!-- Tab panes -->
                        <div class="tab-content">
                            <div class="tab-pane active" id="tabs-1" role="tabpanel">
                                <div class="st-content">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <div class="sc-pic">
                                                    <img src="{{asset('assets/img/schedule/schedule-1.jpg')}}" alt="">
                                                </div>
                                            </div>
                                            <div class="col-lg-5">
                                                <div class="sc-text">
                                                    <h4>Oral Communications</h4>
                                                    <ul>
                                                        <li><i class="fa fa-user"></i> Oussama Benchekroun</li>
                                                        <li><i class="fa fa-envelope"></i> benchekroun@gmail.com
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <ul class="sc-widget">
                                                    <li><i class="fa fa-clock-o"></i> 08:00 AM - 10:00 AM</li>
                                                    <li><i class="fa fa-map-marker"></i> MÖVENPICK hotel, MARRAKECH
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="st-content">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <div class="sc-pic">
                                                    <img src="{{asset('assets/img/schedule/schedule-2.jpg')}}" alt="">
                                                </div>
                                            </div>
                                            <div class="col-lg-5">
                                                <div class="sc-text">
                                                    <h4>Atelier Holter ECG I.</h4>
                                                    <ul>
                                                        <li><i class="fa fa-user"></i> Mouad Karboubi</li>
                                                        <li><i class="fa fa-envelope"></i> karboubi@gmail.com
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <ul class="sc-widget">
                                                    <li><i class="fa fa-clock-o"></i> 10:00 AM - 12:00 PM</li>
                                                    <li><i class="fa fa-map-marker"></i> MÖVENPICK hotel, MARRAKECH
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="st-content">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <div class="sc-pic">
                                                    <img src="{{asset('assets/img/schedule/schedule-3.jfif')}}" alt="">
                                                </div>
                                            </div>
                                            <div class="col-lg-5">
                                                <div class="sc-text">
                                                    <h4>arterial hypertension</h4>
                                                    <ul>
                                                        <li><i class="fa fa-user"></i> Leila Tazi</li>
                                                        <li><i class="fa fa-envelope"></i> tazi@gmail.com
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <ul class="sc-widget">
                                                    <li><i class="fa fa-clock-o"></i> 14:00 PM - 16:00 PM</li>
                                                    <li><i class="fa fa-map-marker"></i> MÖVENPICK hotel, MARRAKECH
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="st-content">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <div class="sc-pic">
                                                    <img src="{{asset('assets/img/schedule/schedule-4.jpg')}}" alt="">

                                                </div>
                                            </div>
                                            <div class="col-lg-5">
                                                <div class="sc-text">
                                                    <h4>Lipids-Cardiovascular risk</h4>
                                                    <ul>
                                                        <li><i class="fa fa-user"></i> Imane Oukheir</li>
                                                        <li><i class="fa fa-envelope"></i> oukheir@gmail.com
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <ul class="sc-widget">
                                                    <li><i class="fa fa-clock-o"></i> 16:00 PM - 18:00 PM</li>
                                                    <li><i class="fa fa-map-marker"></i> MÖVENPICK hotel, MARRAKECH
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="tabs-2" role="tabpanel">
                                <div class="st-content">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <div class="sc-pic">
                                                    <img src="{{asset('assets/img/schedule/schedule-3.jfif')}}" alt="">
                                                </div>
                                            </div>
                                            <div class="col-lg-5">
                                                <div class="sc-text">
                                                    <h4>Heart failure session</h4>
                                                    <ul>
                                                        <li><i class="fa fa-user"></i> Leila Tazi</li>
                                                        <li><i class="fa fa-envelope"></i> tazi@gmail.com
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <ul class="sc-widget">
                                                    <li><i class="fa fa-clock-o"></i> 08:00 AM - 10:00 AM</li>
                                                    <li><i class="fa fa-map-marker"></i> MÖVENPICK hotel, MARRAKECH
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="st-content">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <div class="sc-pic">
                                                    <img src="{{asset('assets/img/schedule/schedule-4.jpg')}}" alt="">
                                                </div>
                                            </div>
                                            <div class="col-lg-5">
                                                <div class="sc-text">
                                                    <h4>Training in electrophysiology Stimuprat II
                                                    </h4>
                                                    <ul>
                                                        <li><i class="fa fa-user"></i> Imane Oukheir</li>
                                                        <li><i class="fa fa-envelope"></i> oukheir@gmail.com
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <ul class="sc-widget">
                                                    <li><i class="fa fa-clock-o"></i> 10:00 AM - 12:00 PM</li>
                                                    <li><i class="fa fa-map-marker"></i> MÖVENPICK hotel, MARRAKECH
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="st-content">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <div class="sc-pic">
                                                    <img src="{{asset('assets/img/schedule/schedule-2.jpg')}}" alt="">
                                                </div>
                                            </div>
                                            <div class="col-lg-5">
                                                <div class="sc-text">
                                                    <h4>reading in collaboration with the Hikma laboratory</h4>
                                                    <ul>
                                                        <li><i class="fa fa-user"></i> Mouad Karboubi</li>
                                                        <li><i class="fa fa-envelope"></i> karboubi@gmail.com
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <ul class="sc-widget">
                                                    <li><i class="fa fa-clock-o"></i> 14:00 PM - 16:00 PM</li>
                                                    <li><i class="fa fa-map-marker"></i> MÖVENPICK hotel, MARRAKECH
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="st-content">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <div class="sc-pic">
                                                    <img src="{{asset('assets/img/schedule/schedule-1.jpg')}}" alt="">
                                                </div>
                                            </div>
                                            <div class="col-lg-5">
                                                <div class="sc-text">
                                                    <h4>Coronary syndrome Chronicle</h4>
                                                    <ul>
                                                        <li><i class="fa fa-user"></i> Oussama Benchekroun </li>
                                                        <li><i class="fa fa-envelope"></i>  benchekroun@gmail.com
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <ul class="sc-widget">
                                                    <li><i class="fa fa-clock-o"></i> 16:00 PM - 18:00 PM</li>
                                                    <li><i class="fa fa-map-marker"></i> MÖVENPICK hotel, MARRAKECH
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="tabs-3" role="tabpanel">
                                <div class="st-content">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <div class="sc-pic">
                                                    <img src="{{asset('assets/img/schedule/schedule-2.jpg')}}" alt="">
                                                </div>
                                            </div>
                                            <div class="col-lg-5">
                                                <div class="sc-text">
                                                    <h4>Chronic coronary</h4>
                                                    <ul>
                                                        <li><i class="fa fa-user"></i> Mouad Karboubi</li>
                                                        <li><i class="fa fa-envelope"></i> karboubi@gmail.com
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <ul class="sc-widget">
                                                    <li><i class="fa fa-clock-o"></i> 08:00 AM - 10:00 AM</li>
                                                    <li><i class="fa fa-map-marker"></i> MÖVENPICK hotel, MARRAKECH
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="st-content">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <div class="sc-pic">
                                                    <img src="{{asset('assets/img/schedule/schedule-3.jfif')}}" alt="">
                                                </div>
                                            </div>
                                            <div class="col-lg-5">
                                                <div class="sc-text">
                                                    <h4>Diabetic ischemia</h4>
                                                    <ul>
                                                        <li><i class="fa fa-user"></i>Leila Tazi</li>
                                                        <li><i class="fa fa-envelope"></i> tazi@gmail.com
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <ul class="sc-widget">
                                                    <li><i class="fa fa-clock-o"></i> 10:00 AM - 12:00 PM</li>
                                                    <li><i class="fa fa-map-marker"></i>MÖVENPICK hotel, MARRAKECH
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="st-content">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <div class="sc-pic">
                                                    <img src="{{asset('assets/img/schedule/schedule-1.jpg')}}" alt="">
                                                </div>
                                            </div>
                                            <div class="col-lg-5">
                                                <div class="sc-text">
                                                    <h4>cardiomyopathy</h4>
                                                    <ul>
                                                        <li><i class="fa fa-user"></i>Oussama Benchekroun</li>
                                                        <li><i class="fa fa-envelope"></i> benchekroun@gmail.com
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <ul class="sc-widget">
                                                    <li><i class="fa fa-clock-o"></i> 14:00 PM - 16:00 PM</li>
                                                    <li><i class="fa fa-map-marker"></i>MÖVENPICK hotel, MARRAKECH
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="st-content">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <div class="sc-pic">
                                                    <img src="{{asset('assets/img/schedule/schedule-4.jpg')}}" alt="">
                                                </div>
                                            </div>
                                            <div class="col-lg-5">
                                                <div class="sc-text">
                                                    <h4>Echocardiography</h4>
                                                    <ul>
                                                        <li><i class="fa fa-user"></i> Imane Oukheir</li>
                                                        <li><i class="fa fa-envelope"></i> oukheir@gmail.com
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <ul class="sc-widget">
                                                    <li><i class="fa fa-clock-o"></i> 16:00 PM - 18:00 PM</li>
                                                    <li><i class="fa fa-map-marker"></i> MÖVENPICK hotel, MARRAKECH
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                     
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Schedule Section End -->


    <br>

   <!-- Contact Section Begin -->
    <section class="contact-section spad">
     <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="section-title">
                    <h2>Location</h2>
                    <p>Get directions to our event center</p>
                </div>
                <div class="cs-text">
                    <div class="ct-address">
                        <span>Address:</span>
                        <p>Bd Mohamed VI, Marrakech 40000 <br />Morocco</p>
                    </div>
                    <ul>
                        <li>
                            <span>Phone:</span>
                            +212 522 755 756
                        </li>
                        <li>
                            <span>Email:</span>
                            info.cardiologie@gmail.com
                        </li>
                    </ul>
                    <div class="ct-links">
                        <span>Website:</span>
                        <p>https://www.printempsdecardiologie.ma</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="cs-map">
                    <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3397.3642599143345!2d-8.016998290344791!3d31.623875541915982!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xdafeef852ae1371%3A0x3980affbcd88bf87!2sM%C3%B6venpick%20Marrakech!5e0!3m2!1sfr!2sma!4v1711466994465!5m2!1sfr!2sma"
                        height="400" style="border:0;" allowfullscreen=""></iframe>
                </div>
            </div>
        </div>
      </div>
    </section>
    <!-- Contact Section End -->

    <!-- Footer Section Begin -->
    <footer class="footer-section">
        <div class="container">
            <div class="partner-logo owl-carousel">
                <a href="#" class="pl-table">
                    <div class="pl-tablecell">
                        <img src="{{asset('assets/img/partner-logo/logo-1.png')}}" alt="">
                    </div>
                </a>
                <a href="#" class="pl-table">
                    <div class="pl-tablecell">
                        <img src="{{asset('assets/img/partner-logo/logo-2.png')}}" alt="">
                    </div>
                </a>
                <a href="#" class="pl-table">
                    <div class="pl-tablecell">
                        <img src="{{asset('assets/img/partner-logo/logo-3.png')}}" alt="">
                    </div>
                </a>
                <a href="#" class="pl-table">
                    <div class="pl-tablecell">
                        <img src="{{asset('assets/img/partner-logo/logo-4.png')}}" alt="">
                    </div>
                </a>
                <a href="#" class="pl-table">
                    <div class="pl-tablecell">
                        <img src="{{asset('assets/img/partner-logo/logo-5.png')}}" alt="">
                    </div>
                </a>
                <a href="#" class="pl-table">
                    <div class="pl-tablecell">
                        <img src="{{asset('assets/img/partner-logo/logo-6.png')}}" alt="">
                    </div>
                </a>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="footer-text">
                        <div class="ft-logo">
                            <img src="{{asset('assets/img/microphone.png')}}" ><p>Conference</p>
                        </div>
                        <ul>
                            <li><a href="{{ url('/') }}">Dashboard</a></li>
                            <li><a href="{{ url('/speaker') }}">Speakers</a></li>
                            <li><a href="{{ url('/program') }}">Program</a></li>
                            <li><a href="{{ url('/contact') }}">Contact</a></li>
                        </ul>
                        <div class="copyright-text">
                            <p>Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved 
                            </p></div>
                        <div class="ft-social">
                            <a href="#"><i class="fa fa-facebook"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                            <a href="#"><i class="fa fa-linkedin"></i></a>
                            <a href="#"><i class="fa fa-instagram"></i></a>
                            <a href="#"><i class="fa fa-youtube-play"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer Section End -->

    <!-- Js Plugins -->
    <script src="{{asset('assets/js/jquery-3.3.1.min.js')}}"></script>
    <script src="{{asset('assets/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('assets/js/jquery.magnific-popup.min.js')}}"></script>
    <script src="{{asset('assets/js/jquery.countdown.min.js')}}"></script>
    <script src="{{asset('assets/js/jquery.slicknav.js')}}"></script>
    <script src="{{asset('assets/js/owl.carousel.min.js')}}"></script>
    <script src="{{asset('assets/js/main.js')}}"></script>
</body>

</html>