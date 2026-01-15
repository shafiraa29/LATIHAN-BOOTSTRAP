<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Product - NomNom Cookies</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="asset/css/custom-contact.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Birthstone+Bounce:wght@400;500&display=swap" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>

<header class="sticky-top">
    <nav class="navbar navbar-expand-lg navbar-light shadow-sm bg-white">
        <div class="container"> 
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="asset/img/logo.png" width="50" class="mr-2" alt="Logo">
                <span >nomnom</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item"><a class="nav-link" href="#">Our Menu</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Order Now</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Book on Event</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Contact us</a></li>
                </ul>

                <div class="navbar-account d-flex align-items-center">
                    <a href="#" class="account-item text-dark">
                        <i class="fas fa-user"></i>
                        <span class="d-block small font-weight-bold">MY ACCOUNT</span>
                    </a>
                    <span class="mx-2 text-muted">|</span>
                    <a href="#" class="account-item text-dark">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="d-block small font-weight-bold">CART</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>

<main class="container my-5"> 
    <div class="row">
        <div class="col-md-5 mb-4">
            <div class="product-image-main border rounded bg-white overflow-hidden">
                <img src="asset/img/half dozen.jpeg" class="img-fluid w-100" alt="Cookies Box">
            </div>
            <div class="product-thumbnails d-flex mt-3">
                <div class="thumb border rounded active mr-2 p-1 bg-white">
                    <img src="asset/img/half dozen.jpeg" width="60" alt="thumb">
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <span class="badge badge-success border mb-2 py-2 px-3">
                <i class="fas fa-check-circle"></i> 
            </span>
            <h2 class="product-title mt-2">Box of 6 Signature Cookies</h2>
            <p class="product-description small text-muted">
                Pilih 6 varian cookies favoritmu! Dibuat segar setiap hari dengan bahan premium untuk memastikan tekstur yang lembut di dalam dan renyah di luar.
            </p>
            <p class="small font-weight-bold mb-1 text-uppercase">Hardbox included.</p>
            
            <div class="price-section my-4">
                <h3 class="current-price text-dark mb-0">Rp 100.000</h3>
            </div>

            <div class="option-group">
                <h6 class="small font-weight-bold mb-3">Choose Your 6 Cookies <span class="text-muted font-weight-normal ml-1">(Click + to add)</span></h6>
                
                <div class="cookie-list" style="max-height: 450px; overflow-y: auto; padding-right: 5px;">
                    
                    <div class="option-item border rounded p-3 d-flex justify-content-between align-items-center mb-2 bg-white">
                        <span class="small font-weight-bold">Classic Chunk <br> <small class="text-muted">Rp 20.000 (Individual)</small></span>
                        <div class="counter d-flex align-items-center">
                            <i class="fas fa-minus-circle text-muted mr-2"></i>
                            <span class="small font-weight-bold">0</span>
                            <i class="fas fa-plus-circle ml-2" style="color: #e09a8c;"></i>
                        </div>
                    </div>

                    <div class="option-item border rounded p-3 d-flex justify-content-between align-items-center mb-2 bg-white">
                        <span class="small font-weight-bold">Matcha Pistachio <br> <small class="text-muted">Rp 27.000 (Individual)</small></span>
                        <div class="counter d-flex align-items-center">
                            <i class="fas fa-minus-circle text-muted mr-2"></i>
                            <span class="small font-weight-bold">0</span>
                            <i class="fas fa-plus-circle ml-2" style="color: #e09a8c;"></i>
                        </div>
                    </div>

                    <div class="option-item border rounded p-3 d-flex justify-content-between align-items-center mb-2 bg-white">
                        <span class="small font-weight-bold">Red Velvet <br> <small class="text-muted">Rp 25.000 (Individual)</small></span>
                        <div class="counter d-flex align-items-center">
                            <i class="fas fa-minus-circle text-muted mr-2"></i>
                            <span class="small font-weight-bold">0</span>
                            <i class="fas fa-plus-circle ml-2" style="color: #e09a8c;"></i>
                        </div>
                    </div>

                    <div class="option-item border rounded p-3 d-flex justify-content-between align-items-center mb-2 bg-white">
                        <span class="small font-weight-bold">Cream Oreo <br> <small class="text-muted">Rp 26.000 (Individual)</small></span>
                        <div class="counter d-flex align-items-center">
                            <i class="fas fa-minus-circle text-muted mr-2"></i>
                            <span class="small font-weight-bold">0</span>
                            <i class="fas fa-plus-circle ml-2" style="color: #e09a8c;"></i>
                        </div>
                    </div>

                    <div class="option-item border rounded p-3 d-flex justify-content-between align-items-center mb-2 bg-white">
                        <span class="small font-weight-bold">Choco Brownie <br> <small class="text-muted">Rp 30.000 (Individual)</small></span>
                        <div class="counter d-flex align-items-center">
                            <i class="fas fa-minus-circle text-muted mr-2"></i>
                            <span class="small font-weight-bold">0</span>
                            <i class="fas fa-plus-circle ml-2" style="color: #e09a8c;"></i>
                        </div>
                    </div>

                    <div class="option-item border rounded p-3 d-flex justify-content-between align-items-center mb-2 bg-white">
                        <span class="small font-weight-bold">Blueberry Cheesecake <br> <small class="text-muted">Rp 33.000 (Individual)</small></span>
                        <div class="counter d-flex align-items-center">
                            <i class="fas fa-minus-circle text-muted mr-2"></i>
                            <span class="small font-weight-bold">0</span>
                            <i class="fas fa-plus-circle ml-2" style="color: #e09a8c;"></i>
                        </div>
                    </div>

                    <div class="option-item border rounded p-3 d-flex justify-content-between align-items-center mb-2 bg-white">
                        <span class="small font-weight-bold">Chocolate Caramel <br> <small class="text-muted">Rp 29.000 (Individual)</small></span>
                        <div class="counter d-flex align-items-center">
                            <i class="fas fa-minus-circle text-muted mr-2"></i>
                            <span class="small font-weight-bold">0</span>
                            <i class="fas fa-plus-circle ml-2" style="color: #e09a8c;"></i>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="cart-sidebar border rounded p-4 shadow-sm sticky-top bg-white" style="top: 100px; z-index: 10;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="quantity-control border rounded d-flex align-items-center">
                        <button class="btn btn-sm px-3">-</button>
                        <span class="px-2 font-weight-bold">1</span>
                        <button class="btn btn-sm px-3">+</button>
                    </div>
                    <span class="font-weight-bold text-dark">Rp 100.000</span>
                </div>
                <p class="small text-muted mb-3 text-center">Total cookies: 0/6</p>
                <button class="btn btn-block btn-secondary disabled mb-2 py-2" disabled style="background-color: #e09a8c; border: none;">Add to Cart</button>
                <button class="btn btn-block btn-outline-secondary py-2">Buy Now</button>
            </div>
        </div>
    </div>
</main>

</body>
</html>