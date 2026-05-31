 <!-- ======= Header ======= -->
  <header id="header" class="fixed-top">
    <div class="container d-flex align-items-center justify-content-between">

      <h1 class="logo"><a href="index.html">APM</a></h1>
      <!-- Uncomment below if you prefer to use an image logo -->
      <!-- <a href="index.html" class="logo"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->

      <nav id="navbar" class="navbar">
        <ul>
          <li><a href="{{ url('/pengaduanku') }}" class="nav-link {{ Request::is('pengaduanku*') ? 'active' :''}}" >Pengaduanku</a></li>
          <li><a href="{{ url('/profileuser') }}" class="nav-link {{ Request::is('profileuser*') ? 'active' :''}}" >Profile</a></li>
          <li><a class="nav-link scrollto" href="#team">Signout</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->

    </div>
  </header><!-- End Header -->