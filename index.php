<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Latihan Bootstrap Custom</title>

    <!-- Bootstrap 4.6 -->
    <link rel="stylesheet" href="asset/css/bootstrap.min.css">
    <link rel="stylesheet" href="asset/css/custom-bootstrap.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.google.com/specimen/Niconne?preview.text=Build%20your%20Box&categoryFilters=Feeling:%2FExpressive%2FFancy">
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="asset/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    </script>

</head>




<body>

<!-- NAVBAR -->
<header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <img src="asset/img/logo.png" width="100">
        <a class="navbar-brand" href="#">nomnom</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
            <li class="nav-item active">
                <a class="nav-link" href="#flavour-menu">Our Menu <span class="sr-only">(current)</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#order-cookie">Order Now</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#book-event">Book on Event</a>
            </li>
            <li class="nav-item">
                <a class="nav-link">Contact us</a>
            </li>
            </ul>
   <!-- ACCOUNT & CART -->
                <div class="navbar-account d-flex align-items-center">

                    <a href="#" class="account-item text-center">
                        <i class="fas fa-user"></i>
                        <span>MY ACCOUNT</span>
                    </a>

                    <span class="mx-2 divider">|</span>

                    <a href="#" class="account-item text-center">
                        <i class="fas fa-shopping-cart"></i>
                        <span>CART</span>
                    </a>

                </div>
            
        </div>
        </nav>
</header>


<!-- CAROUSEL -->
<section>
  <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
    <div class="carousel-inner">

      <div class="carousel-item active">
        <img id ="book-event" src="asset/img/b1.jpg" class="d-block w-100" alt="...">

        <!-- CAPTION CUSTOM -->
        <div class="carousel-caption-custom">
          <p class="small-text">Delicious</p>
          <h1>SWEET. RICH. FAMOUS.</h1>
          <a href="#" class="btn btn-pink">BOOK FOR EVENT</a>
        </div>
      </div>

      <div class="carousel-item">
        <img src="asset/img/b2.jpg" class="d-block w-100" alt="...">
        <div class="carousel-caption-custom">
          <p class="small-text">Freshly Baked</p>
          <h1>HOMEMADE COOKIES</h1>
        </div>
      </div>

      <div class="carousel-item">
        <img src="asset/img/b3.jpg" class="d-block w-100" alt="...">
        <div class="carousel-caption-custom">
          <p class="small-text">Best Seller</p>
          <h1>LOVE IN EVERY BITE</h1>
        </div>
      </div>

    </div>

    <a class="carousel-control-prev" href="#carouselExampleIndicators" data-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </a>
    <a class="carousel-control-next" href="#carouselExampleIndicators" data-slide="next">
      <span class="carousel-control-next-icon"></span>
    </a>
  </div>
</section>


<!--SELECTION-->
<!-- FLAVOR SECTION -->
<section id="flavour-menu" class="flavor-section text-center py-5">
    <div class="container">

        

        <!-- Judul -->
        <h2 class="flavor-title mb-4">National flavors</h2>

        <!-- Grid Cookies -->
        <div class="row justify-content-center">

            <div class="col-6 col-md-3 mb-4">
                <img src="asset/img/classic.png" class="img-fluid flavor-img">
                <p class="flavor-name">Classic Chunk<br>Cookie</p>
            </div>

            <div class="col-6 col-md-3 mb-4">
                <img src="asset/img/classicmatcha.png" class="img-fluid flavor-img">
                <p class="flavor-name">Matcha Pistachio<br>Cookie</p>
            </div>

            <div class="col-6 col-md-3 mb-4">
                <img src="asset/img/classicredvelvet.png" class="img-fluid flavor-img">
                <p class="flavor-name">Red Velvet Cookie</p>
            </div>

            <div class="col-6 col-md-3 mb-4">
                <img src="asset/img/browniecookies.png" class="img-fluid flavor-img">
                <p class="flavor-name">Choco Brownie<br>Cookie</p>
            </div>

            <div class="col-6 col-md-3 mb-4">
                <img src="asset/img/berrycheese.png" class="img-fluid flavor-img">
                <p class="flavor-name">Blueberry Cheesecake<br>Cookie</p>
            </div>

            <div class="col-6 col-md-3 mb-4">
                <img src="asset/img/cookiesncream.png" class="img-fluid flavor-img">
                <p class="flavor-name">Cream Oreo Cookie</p>
            </div>

            <div class="col-6 col-md-3 mb-4">
                <img src="asset/img/hazelnutcookies.png" class="img-fluid flavor-img">
                <p class="flavor-name">Chocolate Caramel<br>Cookie</p>
            </div>

        </div>
    </div>
</section>


<!--SELECTION-->
<!-- BUILD YOUR BOX SECTION -->
<section id="order-cookie" class="build-box-section">
  <div class="container-fluid build-box-wrapper">

    <h2 class="build-title" >Build your box</h2>

    <div class="row no-gutters align-items-stretch">

      <!-- KIRI : GAMBAR BESAR -->
      <div class="col-md-8 pr-md-3">
        <div class="build-image">
          <img src="asset/img/cookie box.png" alt="Build your box">
        </div>
      </div>

      <!-- KANAN : ASIDE -->
      <div class="col-md-4 pl-md-3">
        <aside class="product-aside">

          <div id="asideCarousel" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">

              <div class="carousel-item active">
                <img src="asset/img/single.jpeg" alt="">
                <h5 class="aside-title">SINGLE</h5>
                 <p class="badge-text">Perfect for your self</p>
                <p class="aside-price">from Rp. 20.000</p>
              </div>

              <div class="carousel-item">
                <img src="asset/img/half dozen.jpeg" alt="">
                <h5 class="aside-title">HALF DOZEN</h5>
                <p class="badge-text">Choose what you like</p>
                <p class="aside-price">from Rp. 100.000</p>
              </div>

              <div class="carousel-item">
                <img src="asset/img/full dozen.jpeg" alt="">
                <h5 class="aside-title">FULL DOZEN</h5>
                <p class="badge-text">Perfect for your party</p>
                <p class="aside-price">from Rp. 220.000</p>
              </div>

            </div>

            <a class="carousel-control-prev" href="#asideCarousel" role="button" data-slide="prev">
              <span class="carousel-control-prev-icon"></span>
            </a>
            <a class="carousel-control-next" href="#asideCarousel" role="button" data-slide="next">
              <span class="carousel-control-next-icon"></span>
            </a>
          </div>

          <a href="#" class="btn btn-outline-pink btn-block mt-4">Shop now</a>

        </aside>
      </div>

    </div>
  </div>
</section>


<!--SELECTION-->
<!-- COOKIE POPULARITY -->
<section class="about-chart py-5" style="background: #fff3e6;">
    <div class="container">
        <div class="row align-items-center">
            
            <div class="col-md-5 mb-5">
                <h2 style="font-weight: bold; font-size: 2.5rem;">About <span style="color: #e09a8c;">nomnom</span></h2>
                <p style="color: #555; margin-bottom: 25px;">
                    nomnom adalah bakery cookies artisan dengan cita rasa premium dan bahan pilihan.
                </p>
                <ul class="list-unstyled" style="line-height: 2;">
                    <li>🍪 Handmade Cookies</li>
                    <li>🌿 Premium Ingredients</li>
                    <li>🎁 Custom Cookie Box</li>
                    <li>❤️ Loved by Thousands</li>
                </ul>
            </div>

            <div class="col-md-7">
                <div class="card shadow border-0" style="border-radius: 20px; padding: 40px; background: #fff;">
                    <h5 class="text-center mb-4" style="font-weight: bold;">🍪 Cookie Flavor Popularity</h5>
                    
                    <div style="height: 300px; margin-bottom: 40px;">
                        <canvas id="cookieChart"></canvas>
                    </div>

                    <h6 class="text-center mb-4" style="font-weight: bold; color: #444;">Most Popular Cookies</h6>
                    
                    <div id="voteContainer">
                        </div>
                </div>
            </div>

        </div>
    </div>
</section>
<script>
    async function loadNomNomChart() {
        try {
            const response = await fetch('datase_chart.php');
            const res = await response.json();

            // Warna batang grafik sesuai gambar
            const chartColors = ['#d6005d', '#0047ab', '#ff6b8d', '#a2ffaf'];

            // 1. Inisialisasi Chart.js
            const ctx = document.getElementById('cookieChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: res.labels,
                    datasets: [{
                        data: res.totals,
                        backgroundColor: chartColors,
                        borderRadius: 0, // Batang kotak sesuai gambar
                        barPercentage: 0.7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, max: 100, ticks: { stepSize: 10 } },
                        x: { grid: { display: false } }
                    }
                }
            });

            // 2. Render List Vote di bawah chart
            const container = document.getElementById('voteContainer');
            res.labels.forEach((label) => {
                const div = document.createElement('div');
                div.className = 'vote-item';
                div.innerHTML = `
                    <span>${label}</span>
                    <a href="#" class="btn-login-vote">Login to Vote</a>
                `;
                container.appendChild(div);
            });

        } catch (e) {
            console.error("Data gagal dimuat. Pastikan database 'nomnom' sudah siap.", e);
        }
    }

    loadNomNomChart();
</script>



<!-- FOOTER -->
<footer class="footer">

    <!-- GARIS KAYU + LOGO CENTER -->
    <div class="footer-wood">
        <div class="footer-logo">
            <img src="asset/img/logo.png">
        </div>
    </div>

    <!-- PANEL PUTIH -->
    <div class="footer-box">
        <h3>VENEZ NOUS RENDRE VISITE !</h3>
        <p>Fine Cookies Shop</p>
        <p>14 rue Thomas More</p>
        <p>75013 Paris</p>
        <p>Tél : 01.02.03.04.05</p>
    </div>

    <!-- TEKS BAWAH -->
    <div class="footer-bottom">
        <p>Fine Cookies 2012 © Copyright Living Arts</p>
        <p>Photoshop & Integration HTML CSS 3</p>
    </div>

</footer>

<?php echo "haloo coba php"; ?>


</body>
</html>
