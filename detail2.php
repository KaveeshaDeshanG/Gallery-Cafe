<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Pate Mate</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">  

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    <link href="css/styleF.css" rel="stylesheet">
    <link href="css/styleF.css" rel="stylesheet">

    <style>
        .bg-light {
    background-color: black !important; /* Set background color to black */
    color: white; /* Optional: change text color to white for better readability */
}
.breadcrumb-item {
    color: white !important; /* Set text color to white */
}

.breadcrumb-item a {
    color: white !important; /* Set link text color to white */
}

.breadcrumb-item.active {
    color: white !important; /* Ensure the active breadcrumb item is also white */
}

body {
    background-color: #212529;
    color: white; /* Optional: change text color to white for better readability */
}
.font-weight-semi-bold.m-0.ml-3 {
    color: white;
}
.row.bg-secondary.py-1.px-xl-5 {
    background-color: black !important;
    color: white; /* Optional: change text color to white for better readability */
}
.row.align-items-center.bg-light.py-3.px-xl-5.d-none.d-lg-flex {
    background-color: #212529 !important;
    color: white; /* Optional: change text color to white for better readability */
}
.bg-secondary.pr-3 {
    background-color: #FFD333 !important;
}
.btn-light{
    background-color: #ffc107 !important;
    color: white; /* Optional: change text color to white for better readability */
}
.bg-light.p-4{
    background-color: black !important;
    color: white; /* Optional: change text color to white for better readability */
}
/* Targeting all header elements and their equivalent classes */
h1, h2, h3, h4, h5, h6, 
.h1, .h2, .h3, .h4, .h5, .h6 {
    color: white; /* Set text color to white */
}
.carousel-item.active {
    border: 5px solid #000; /* Adjust border width, style, and color as needed */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5); /* Optional shadow for a 3D effect */
    padding: 10px; /* Optional space between border and content */
    background-color: #000; /* Optional background color to enhance the border effect */
    /* Optional: Adjust the box model if necessary */
    box-sizing: border-box; /* Ensure padding and border are included in the total width and height */
}


        </style>

</head>

<body>
   <!-- Topbar Start -->
   <div class="container-fluid">
        <div class="row bg-secondary py-1 px-xl-5">
            <div class="col-lg-6 d-none d-lg-block">
                
    
            </div>
            <div class="col-lg-6 text-center text-lg-right">
        <div class="d-inline-flex align-items-center">
            <div class="btn-group">   
        &nbsp&nbsp&nbsp  <button class="btn btn-sm btn-light" type="button" onclick="window.location.href ='logout.php'">Log Out</button>
            </div>
        </div>
    </div>
            </div>
        </div>
        <div class="row align-items-center bg-light py-3 px-xl-5 d-none d-lg-flex">
            <div class="col-lg-4">
                
                <a href="index.php" class="text-decoration-none">
                <span class="h1 text-uppercase text-primary bg-dark px-2">The </span>
                    <span class="h1 text-uppercase text-dark bg-primary px-2 ml-n1">Gallery</span>
                    <span class="h1 text-uppercase text-primary bg-dark px-2">Café </span>
                </a>
            </div>
            
        </div>
    </div>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    
        <script>
        document.getElementById("ContactUsLink").addEventListener("click", function(event) {
          event.preventDefault(); // Prevent default link behavior
          
          // Scroll to the footer
          document.getElementById("footer-2-cols").scrollIntoView({ behavior: "smooth" });
      })
      
      </script>
        <!-- Topbar End -->


   <!-- Navbar Start -->
   <div class="container-fluid bg-dark mb-30">
        <div class="row px-xl-5">
            <div class="col-lg-3 d-none d-lg-block">
            <a class="btn d-flex align-items-center justify-content-between bg-primary w-100" href="shop.php" style="height: 65px; padding: 0 30px;">
            <h6 class="text-dark m-0"><i class="fa fa-bars mr-2"></i>Menu</h6>
                </a>
                <nav class="collapse position-absolute navbar navbar-vertical navbar-light align-items-start p-0 bg-light" id="navbar-vertical" style="width: calc(100% - 30px); z-index: 999;">
                    <div class="navbar-nav w-100">
                        
                        <a href="shop.php" class="nav-item nav-link">Sri Lankan</a>
                        <a href="shop.php" class="nav-item nav-link">Chinese</a>
                        <a href="shop.php" class="nav-item nav-link">Italian</a> 
                        
                        
                    </div>
                </nav>
                
            </div>
            <div class="col-lg-9">
                <nav class="navbar navbar-expand-lg bg-dark navbar-dark py-3 py-lg-0 px-0">
                    <a href="" class="text-decoration-none d-block d-lg-none">
                    <span class="h1 text-uppercase text-dark bg-primary px-2 ml-n1">The</span>
                        <span class="h1 text-uppercase text-dark bg-light px-2">Gallery</span>
                        <span class="h1 text-uppercase text-light bg-primary px-2 ml-n1">Café</span>
                    </a>
                    <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                        <div class="navbar-nav mr-auto py-0">
                            <a href="index.php" class="nav-item nav-link active">Home</a>
                            <!-- <a href="Car Parking.php" class="nav-item nav-link">Car Parking</a> -->
                            <a class="nav-item nav-link" id="ContactUsLink" href="">Contact us</a>
                            <a href="about.php" class="nav-item nav-link">About Us</a>
                        </div>
                        <div class="navbar-nav ml-auto py-0">
                            <a href="Car Parking.php" class="btn btn-primary book-table-btn">Car Parking</a>&nbsp;&nbsp;
                            <a href="Table Booking.php" class="btn btn-primary book-table-btn">Book a Table</a>
                        </div>
                    </div>

                        
                </nav>
            </div>
        </div>
    </div>
    <script>
        document.getElementById("ContactUsLink").addEventListener("click", function(event) {
            event.preventDefault(); // Prevent default link behavior

            // Scroll to the footer
            document.getElementById("footer-2-cols").scrollIntoView({
                behavior: "smooth"
            });
        });

        function showProfile() {
            fetch('fetch_profile.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        
                        document.getElementById('profileDetails').innerHTML = `
                            <p><strong>Username:</strong> ${data.user.username}</p>
                            <p><strong>Email:</strong> ${data.user.email}</p>
                            <p><strong>Phone:</strong> ${data.user.phone}</p>
                        `;
                        document.getElementById('profileContainer').style.display = 'block';
                    } else {
                        alert('Failed to fetch profile details.');
                    }
                })
                .catch(error => {
                    console.error('Error fetching profile:', error);
                    alert('An error occurred while fetching profile details.');
                });
        }

        function closeProfile() {
            document.getElementById('profileContainer').style.display = 'none';
        }

        window.onclick = function(event) {
            var profileContainer = document.getElementById('profileContainer');
            if (event.target == profileContainer) {
                profileContainer.style.display = 'none';
            }
        }
    </script>

    <!-- Navbar End -->


    <!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="#">Home</a>
                    <a class="breadcrumb-item text-dark" href="#">Shop</a>
                    <span class="breadcrumb-item active">Shop Detail</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->


    <!-- Shop Detail Start -->
    <div class="container-fluid pb-5">
        <div class="row px-xl-5">
            <div class="col-lg-5 mb-30">


                

                <div id="product-carousel" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner bg-light">
                        <div class="carousel-item active">
                            <img class="w-100 h-100" <?php include 'shop-details.php'; ?>>
                        </div>
                        
                    </div>
                    <a class="carousel-control-prev" href="#product-carousel" data-slide="prev">
                        <i class="fa fa-2x fa-angle-left text-dark"></i>
                    </a>
                    <a class="carousel-control-next" href="#product-carousel" data-slide="next">
                        <i class="fa fa-2x fa-angle-right text-dark"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-7 h-auto mb-30">
                <div class="h-100 bg-light p-30">
                
                <?php include 'shop-details2.php'; ?>
                    
                    
                    
                    <div class="d-flex pt-2">
                        <strong class="text-dark mr-2">Share on:</strong>
                        <div class="d-inline-flex">
                            <a class="text-dark px-2" href="">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a class="text-dark px-2" href="">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a class="text-dark px-2" href="">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a class="text-dark px-2" href="">
                                <i class="fab fa-pinterest"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row px-xl-5">
            <div class="col">
               
                    
                        
                               
                        
                               
                                    
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Shop Detail End -->


    

     <!-- Footer Start -->
     <footer id="footer-2-cols" class="site-footer">
        <div id="footer-container">
            <div id="footer-grid">
            <div id="left-footer-section" class="footer-section">
                    <div id="footer-search">
                        
                    </div>
                <div class="footer-information">
                    <p><img src="https://img.icons8.com/ios-filled/12/999999/marker.png">30/20, Deth street, Heaven</p>
                    <p><img src="https://img.icons8.com/ios-filled/12/999999/phone.png">+94 70–3025–160</p>
                    <p><img src="https://img.icons8.com/ios-filled/12/999999/mail.png">Gallery Café@reply.io</p>
                    
                </div>
            </div>
            <div id="right-footer-section" class="footer-section">
                <div class="footer-links">
                    <ul>
                        <li role="menuitem"><a href="index.php">Home</a></li>
                        <li role="menuitem"><a href="shop.php">Menu</a></li>
                        <li role="menuitem"><a href="Car Parking.php">Car Parking</a></li>
                        <li role="menuitem"><a href="Table Booking.php">Book a Table</a></li>
                        <li role="menuitem"><a href="about.php">About Us</a></li>
                        
                        
                    </ul>
                </div>
            </div>
        </div>
            <div id="copyright-information">
                <div id="footer-logo-section">
                    <div id="footer-logo">
                        <img src="img/gosty2-removebg-preview.png" alt="">
                    </div>
                </div>
                <div id="copyright-text">
                    &copy; The Gallery Café. 2024. All rights reserved.
                </div>
                <div id="social-buttons">
                    <img src="https://img.icons8.com/ios-filled/25/999999/facebook--v1.png"/><img src="https://img.icons8.com/ios-filled/25/999999/telegram-app.png"/><img src="https://img.icons8.com/ios-filled/25/999999/pinterest--v1.png"/><img src="https://img.icons8.com/ios-filled/25/999999/instagram--v1.png"/>
                </div>
            </div>
    </div>
</footer>

    <!-- Footer End -->
    <a href="#" class="btn btn-primary back-to-top"><i class="fa fa-angle-double-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Contact Javascript File -->
    <script src="mail/jqBootstrapValidation.min.js"></script>
    <script src="mail/contact.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>