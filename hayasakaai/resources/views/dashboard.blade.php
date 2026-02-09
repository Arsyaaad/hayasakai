<!DOCTYPE html>
<html lang="en">
<!-- Basic -->

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Site Metas -->
    <title>PyroCom | Situs Jual Kebutuhan Elektronik</title>
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- Site Icons -->
    <link rel="shortcut icon" href="images/pyro.png" type="icon">
    <link rel="apple-touch-icon" href="images/pyro.png">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Site CSS -->
    <link rel="stylesheet" href="css/style.css">
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="css/responsive.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/custom.css">

    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>

<body>
    <!-- Start Main Top -->
    @guest
                        @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                        </li>
                        @endif

                        @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                        </li>
                        @endif
                        @else
    <div class="main-top">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
					<div class="custom-select-box"> 
                    </div>
                    <div class="right-phone-box">
                    <li class="dropdown ">
                            <a href="#" class="fa fa-user s_color" data-toggle="dropdown"> {{ Auth::user()->name }}</a>
                            <ul class="dropdown-menu">
								<li><a href="{{ route('show_profile') }}">Profile</a></li>
                @if (Auth::user()->is_admin)
                                @else
                                @endif
                                <li><a href="{{ route('create_product') }}">ADD PRODUCT</a></li>
								<li><a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                    {{ __('Logout') }}
                                </a>
                            </div>
                        </li>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                            </form>
                                </a>
                            </div>
                        </li>
                    </div>
                    <div class="our-link">
                        <ul>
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
    @endguest
    <!-- End Main Top -->

    <!-- Start Main Top -->
    <header class="main-header">
        <!-- Start Navigation -->
        <nav class="navbar navbar-expand-lg navbar-light bg-light navbar-default bootsnav">
            <div class="container">
                <!-- Start Header Navigation -->
                <div class="navbar-header">
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-menu" aria-controls="navbars-rs-food" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fa fa-bars"></i>
                </button>
                    <a class="navbar-brand" href="index.html"><img src="images/logo.png" class="logo" alt=""></a>
                </div>
                <!-- End Header Navigation -->

                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse" id="navbar-menu">
                    <ul class="nav navbar-nav ml-auto" data-in="fadeInDown" data-out="fadeOutUp">
                        <li class="nav-item active"><a class="nav-link" href="{{('dashboard')}}">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{('product')}}">Belanja</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{('order')}}">Order</a></li>


                    
                </div>
                <!-- /.navbar-collapse -->

                <!-- Start Atribute Navigation -->
                <div class="attr-nav">
                    <ul>
                        <li class="side-menu">
							<a href="{{('cart')}}">
								<i class="fa fa-shopping-bag"></i>
								<span class="badge"></span>
								<p>My Cart</p>
							</a>
						</li>
                    </ul>
                </div>
                <!-- End Atribute Navigation -->
            </div>
            <!-- Start Side Menu -->
         
            <!-- End Side Menu -->
        </nav>
        <!-- End Navigation -->
    </header>
    <!-- End Main Top -->

    <!-- Start Top Search -->
    <div class="top-search">
        <div class="container">
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control" placeholder="Search">
                <span class="input-group-addon close-search"><i class="fa fa-times"></i></span>
            </div>
        </div>
    </div>
    <!-- End Top Search -->

    <!-- Start Slider -->
   <div id="slides-shop" class="cover-slides">
        <ul class="slides-container">
            <li class="text-center">
                <img src="images/all-bg-title.jpg" alt="">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <h1 class="m-b-20"><strong>Selamat Datang Di <br> PyroCom</strong></h1>
                            <p class="m-b-40">Menjual Kebutuhan Elektronik, Seperti <br> Komputer, PC Rakitan, Ram, DSB.</p>
                            <p><a class="btn hvr-hover" href="{{('product')}}">Belanja Sekarang</a></p>
                        </div>
                    </div>
                </div>
            </li>
            <li class="text-center">
                <img src="images/fontaine.png" alt="">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                        <h1 class="m-b-20"><strong>Selamat Datang Di <br> PyroCom</strong></h1>
                            <p class="m-b-40">Menjual Kebutuhan Elektronik, Seperti <br> Komputer, PC Rakitan, Ram, DSB.</p>
                            <p><a class="btn hvr-hover" href="{{('product')}}">Belanja Sekarang</a></p>
                        </div>
                    </div>
                </div>
            </li>
            <li class="text-center">
                <img src="images/liyue.png" alt="">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                        <h1 class="m-b-20"><strong>Selamat Datang Di <br> PyroCom</strong></h1>
                            <p class="m-b-40">Menjual Kebutuhan Elektronik, Seperti <br> Komputer, PC Rakitan, Ram, DSB.</p>
                            <p><a class="btn hvr-hover" href="{{('product')}}">Belanja Sekarang</a></p>
                        </div>
                    </div>
                </div>
            </li>
        </ul>
    </div>
            </li>
          
                    </div>
                </div>
            </li>
        </ul>
        
    </div>
    <!-- End Slider -->

    <!-- Start Categories  -->
    
    <!-- End Categories -->
	

    <!-- Start Products  -->
    <div class="products-box">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="title-all text-center">
                        <h1>Produk Terbaru</h1>
                    </div>
                </div>
            </div>
            
    <div class="product-categorie-box">
                            <div class="tab-content">
                                <div role="tabpanel" class="tab-pane fade show active" id="grid-view">
                                    <div class="row">
            @foreach ($products as $product)
                                                    <div class="card m-3" style="width: 18rem;">
                            <img class="card-img-top" src="{{ asset('images/'.$product->image) }}" alt="Card image cap" />
                            <div class="badge bg-dark text-white position-absolute" style="top: 0.5rem; right: 0.5rem">Sale</div>
                            <div class="card-body">
                            <div class="text-center">
                            <h5 class="fw-bolder">{{ $product->name }}</h5>
                                    Rp{{ $product->price }}
                                    <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                <div class="text-center"><a class="btn btn-outline-dark mt-auto" href="{{ route('show_product', $product) }}">Show Detail</a></div>
                            </div>                                                             
                        </div>
                            @if (Auth::check() && Auth::user()->is_admin)
                                <div class="text-center">
                                <form action="{{ route('delete_product', $product) }}" method="post">
                                @method('delete')
                                @csrf
                                <button type="submit" class="btn btn-danger mt-2">Delete product</button>
                                </form>                      
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
        </div>
    </div>
    
    <!-- End Products  -->

    <!-- Start Blog  -->
   
    <!-- End Blog  -->


    <!-- Start Instagram Feed  -->
   
    <!-- End Instagram Feed  -->


    <!-- Start Footer  -->
    <footer>
        <div class="footer-main">
            <div class="container">
				<div class="row">
					<div class="col-lg-4 col-md-12 col-sm-12">
						<div class="footer-top-box">
							
					</div>
				</div>
				<hr>
                <div class="row">
                    <div class="col-lg-4 col-md-12 col-sm-12">
                        <div class="footer-widget">
                            <h4>About PyroCom</h4>
                            <p>Menjual Kebutuhan Elektronik seperti Komputer, PC Rakitan, Processsor, RAM, DSB. </p> 							
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12 col-sm-12">
                        <div class="footer-link">
                            <h4></h4>
                            <ul>
                               
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12 col-sm-12">
                        <div class="footer-link-contact">
                            <h4>Contact Us</h4>
                            <ul>
                                <li>
                                    <p><i class="fas fa-map-marker-alt"></i>By: Arsyad FM <br>Solokan Jeruk,<br>  </p>
                                </li>
                                <li>
                                    <p><i class="fas fa-phone-square"></i>Phone: <a href="">+62 8612 6120 1212</a></p>
                                </li>
                                <li>
                                    <p><i class="fas fa-envelope"></i>Email: <a href="">arsyadfm@gmail.comm</a></p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- End Footer  -->

    <!-- Start copyright  -->
    <div class="footer-copyright">
        <p class="footer-company">All Rights Reserved. &copy; 2023 <a href="#">PyroCom</a> Design By :
            <a href="">Arsyad FM</a></p>
    </div>
    <!-- End copyright  -->

    <a href="#" id="back-to-top" title="Back to top" style="display: none;">&uarr;</a>

    <!-- ALL JS FILES -->
    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <!-- ALL PLUGINS -->
    <script src="js/jquery.superslides.min.js"></script>
    <script src="js/bootstrap-select.js"></script>
    <script src="js/inewsticker.js"></script>
    <script src="js/bootsnav.js."></script>
    <script src="js/images-loded.min.js"></script>
    <script src="js/isotope.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/baguetteBox.min.js"></script>
    <script src="js/form-validator.min.js"></script>
    <script src="js/contact-form-script.js"></script>
    <script src="js/custom.js"></script>
</body>

</html>