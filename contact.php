<!DOCTYPE html>
<html lang="en">
<head >
    <meta charset="UTF-8">
    <title>Latihan Bootstrap Custom</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="asset/css/custom-contact.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Birthstone+Bounce:wght@400;500&display=swap" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>



<body>

<!-- NAVBAR -->
<header class="sticky-top"> <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container-fluid"> <img src="asset/img/logo.png" width="80" class="mr-2">
            <a class="navbar-brand" href="index.php">nomnom</a>
            
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mr-auto"> <li class="nav-item active">
                        <a class="nav-link" href="index.php">Our Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Order Now</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Book on Event</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact us</a>
                    </li>
                </ul>

                <div class="navbar-account d-flex align-items-center">
                    <a href="#" class="account-item text-center mx-2 text-dark">
                        <i class="fas fa-user"></i>
                        <span class="d-block small font-weight-bold">MY ACCOUNT</span>
                    </a>
                    <span class="mx-2 text-muted">|</span>
                    <a href="#" class="account-item text-center mx-2 text-dark">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="d-block small font-weight-bold">CART</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>

<section class="contact-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            
            <div class="col-md-4">
                <div class="contact-info-card shadow-sm p-4">
                    <div class="info-item mb-4">
                        <i class="fas fa-headset float-left mr-3"></i>
                        <p class="mb-0 small text-muted">Hotline</p>
                        <h5 class="font-weight-bold">1500581</h5>
                    </div>

                    <div class="info-item mb-4">
                        <i class="fab fa-whatsapp float-left mr-3"></i>
                        <p class="mb-0 small text-muted">Whatsapp</p>
                        <h6 class="font-weight-bold">+62812 1314 1500</h6>
                    </div>

                    <div class="info-item mb-4">
                        <i class="far fa-envelope float-left mr-3"></i>
                        <p class="mb-0 small text-muted">Email</p>
                        <p class="small font-weight-bold mb-0">marketing@nomnom.com</p>
                        <p class="small font-weight-bold text-muted">(For Corporate Order)</p>
                    </div>

                    <hr>

                    <div class="social-links">
                        <p class="small text-muted mb-2">Find Us On</p>
                        <div class="mb-2">
                            <i class="fab fa-instagram mr-2"></i> <span class="small font-weight-bold">@nomnomid</span>
                        </div>
                        <div>
                            <i class="fab fa-tiktok mr-2"></i> <span class="small font-weight-bold">nomnomid</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="contact-form-wrapper p-4 border rounded shadow-sm bg-white">
                    <h2 class="mb-2">Contact Us</h2>
                    <p class="text-muted small mb-4">We value your inputs and have provided multiple channels of communication to fit your dynamic lifestyle.</p>

                    <form action="process_contact.php" method="POST">

    <div class="form-group row">
        <label class="col-sm-3 col-form-label font-weight-bold small">
            Your Name
        </label>
        <div class="col-sm-9">
            <input type="text" name="name" class="form-control"
                   placeholder="Masukkan Nama Anda" required>
        </div>
    </div>

    <div class="form-group row">
        <label class="col-sm-3 col-form-label font-weight-bold small">
            Mobile Number
        </label>
        <div class="col-sm-9">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-light">+62</span>
                </div>
                <input type="text" name="mobile" class="form-control"
                       placeholder="812xxxxxxx" required>
            </div>
        </div>
    </div>

    <div class="form-group row">
        <label class="col-sm-3 col-form-label font-weight-bold small">
            Email (Optional)
        </label>
        <div class="col-sm-9">
            <input type="email" name="email" class="form-control"
                   placeholder="Masukkan Email Anda">
        </div>
    </div>

    <div class="form-group row">
        <label class="col-sm-3 col-form-label font-weight-bold small">
            Subject
        </label>
        <div class="col-sm-9">
            <input type="text" name="subject" class="form-control"
                   placeholder="Masukkan Subjek">
        </div>
    </div>

    <div class="form-group row">
        <label class="col-sm-3 col-form-label font-weight-bold small">
            Message
        </label>
        <div class="col-sm-9">
            <textarea name="message" class="form-control"
                      rows="5" placeholder="Masukkan Pesan"></textarea>
        </div>
    </div>

    <div class="form-group row">
        <div class="col-sm-3"></div>
        <div class="col-sm-9">
            <button type="submit" name="send"
                    class="btn btn-pink px-5">
                Send
            </button>
        </div>
    </div>

</form>
                </div>
            </div>

        </div>
    </div>
</section>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
</body>
</html>