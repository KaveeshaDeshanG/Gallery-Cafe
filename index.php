<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>The Gallery Café</title>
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

    <style>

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
        .product-scroller {
            display: flex;
            overflow-x: auto;
            scroll-behavior: smooth;
            width: 100%;
        }

        .product-item-container {
            min-width: 33.3333%;
            flex-shrink: 0;
            margin: 0 15px;
        }

        .fixed-size {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        /* Profile container styles */
        #profileContainer {
            display: none;
            position: absolute;
            top: 70px;
            right: 10px;
            width: 250px;
            background-color: #fefefe;
            box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.1);
            padding: 15px;
            z-index: 1000;
        }

        #profileContainer img {
            width: 100%;
            height: auto;
            border-radius: 50%;
            margin-bottom: 10px;
        }
        

        #profileContainer p {
            margin: 5px 0;
            font-size: 14px;
        }
        /* Profile container styles */
#profileContainer {
    display: none;
    position: absolute;
    top: 70px;
    right: 10px;
    width: 250px;
    background-color: #fefefe;
    box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.1);
    padding: 15px;
    z-index: 1000;
    color: black; /* Change text color to black */
}

#profileContainer p {
    margin: 5px 0;
    font-size: 14px;
    color: black; /* Change text color to black */
}

#profileContainer .close-profile {
    text-align: right;
    cursor: pointer;
    color: black; /* Change close button text color to black */
}

        .close-profile {
            text-align: right;
            cursor: pointer;
        }

        .edit-profile-btn {
            display: block;
            margin: 10px 0;
            padding: 10px;
            background-color: #FFD333;
            color: white;
            text-align: center;
            border-radius: 5px;
            text-decoration: none;
        }

        .edit-profile-btn:hover {
            background-color: #0056b3;
        }
        
        .book-table-btn {
        background-color: #FFD333;
        color: white;
        padding: 10px 20px;
        border-radius: 5px;
        text-decoration: none;
        transition: background-color 0.3s ease;
        }

        .book-table-btn:hover {
            background-color: #0056b3;
            color: white;
        }

        .carousel-caption {
            position: relative;
        }
        .carousel-caption::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5); /* Semi-transparent background */
            backdrop-filter: blur(10px); /* Apply blur effect */
            z-index: -1; /* Place it behind the text */
        }
        .carousel-caption h1,
        .carousel-caption p {
            position: relative;
            z-index: 1; /* Ensure text is on top */
        }


         .special-promotions {
            background: linear-gradient(135deg, #f06, #4a90e2); /* Gradient background */
            color: white; /* Ensure text is readable */
            padding: 3rem 0; /* Add some padding for better spacing */
        }
        .special-promotions .section-title {
            color: #fff; /* Ensure the section title text is readable */
        }
        .special-promotions .section-title span {
            background-color: rgba(0, 0, 0, 0.5); /* Semi-transparent background for span */
            padding-right: 1rem;
        }


        .vendor-carousel .bg-light {
    border: 2px solid #ddd; /* Change color and width as needed */
    border-radius: 8px; /* Optional: Add border radius for rounded corners */
    overflow: hidden; /* Ensure that image does not overflow the border */
}

.vendor-carousel img {
    display: block;
    width: 100%;
    height: auto; /* Maintain aspect ratio */
}


.product-offer {
    border: 2px solid #ddd; /* Adjust the color and width as needed */
    border-radius: 8px; /* Optional: Add rounded corners */
    overflow: hidden; /* Ensures the image does not overflow the border */
    display: flex; /* Centers the image if needed */
    align-items: center; /* Centers the image vertically */
    justify-content: center; /* Centers the image horizontally */
}

.product-offer img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* Ensures the image covers the container while maintaining aspect ratio */
}





/* Featured Section Styles */
.feature-item {
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    background-color: #ffffff;
    transition: all 0.3s ease;
}

.feature-item:hover {
    background-color: #f9f9f9;
    transform: scale(1.05);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
}

.feature-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    font-size: 24px;
}

.feature-item .fa {
    font-size: 28px;
}



.text-white {
    color: #ffffff !important;
}
/* Curved frame for the carousel */
#myCarousel {
    border-radius: 20px; /* Adjust this value to change the curvature */
    overflow: hidden;    /* Ensures that the content is clipped to the border */
}

.carousel-inner img {
    border-radius: 20px; /* Apply the same border-radius to images inside the carousel */
}
/* Apply rounded corners to the carousel */
.carousel {
    border-radius: 15px; /* Adjust this value for more or less curvature */
    overflow: hidden; /* Ensures content stays within rounded corners */
}

/* Apply rounded corners to carousel images */
.carousel-item img {
    border-radius: 15px; /* Match the value used in .carousel for consistency */
}

/* Optional: Curved effect for the carousel controls (prev/next buttons) */
.carousel-control-prev-icon,
.carousel-control-next-icon {
    border-radius: 50%; /* Makes the controls circular */
}

/* Optional: Adjust the size of the carousel controls */
.carousel-control-prev,
.carousel-control-next {
    width: 5%; /* Adjust as needed */
}

/* Optional: Style for carousel caption */
.carousel-caption {
    color: white;
    text-align: center;
    bottom: 20%; /* Position the caption */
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
                        <button type="button" class="btn btn-sm btn-light" data-toggle="dropdown">
                            <?php echo isset($_SESSION['uname']) ? $_SESSION['uname'] : "Login"; ?>
                        </button>
                        <?php if (!isset($_SESSION['uname'])): ?>
                            <div class="dropdown-menu dropdown-menu-right">
                                <button class="dropdown-item" type="button" onclick="window.location.href ='login.php'">Sign in</button>
                                <button class="dropdown-item" type="button" onclick="window.location.href ='register.php'">Sign up</button>
                            </div>
                        <?php else: ?>
                            <div class="dropdown-menu dropdown-menu-right">
                                <button class="dropdown-item" type="button" onclick="showProfile()">Profile</button>
                                <button class="dropdown-item" type="button" onclick="window.location.href ='logout.php'">Log Out</button>
                            </div>
                        <?php endif; ?>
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
    <!-- Topbar End -->

    <!-- Profile Container -->
    <div id="profileContainer">
        <div class="close-profile" onclick="closeProfile()">&times;</div>
        
        <div id="profileDetails"></div>
        
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>

   

    <!-- Navbar Start -->
    <div class="container-fluid bg-dark mb-30">
        <div class="row px-xl-5">
        <div class="col-lg-3 d-none d-lg-block">
                    <a class="btn d-flex align-items-center justify-content-between bg-primary w-100" href="shop.php" style="height: 65px; padding: 0 30px;">
                        <h6 class="text-dark m-0"><i class="fa fa-bars mr-2"></i>Menu</h6>
                        
                    </a>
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


    <!-- Carousel Start -->
<div class="container-fluid mb-3">
    <div class="row px-xl-5">
        <div class="col-lg-8">
            <div id="header-carousel" class="carousel slide carousel-fade mb-30 mb-lg-0" data-ride="carousel">
                <ol class="carousel-indicators">
                    <li data-target="#header-carousel" data-slide-to="0" class="active"></li>
                    <li data-target="#header-carousel" data-slide-to="1"></li>
                    <li data-target="#header-carousel" data-slide-to="2"></li>
                </ol>
                <div class="carousel-inner">
                    <div class="carousel-item position-relative active" style="height: 500px;">
                        <img class="position-absolute w-100 h-100" src="img/in.jpg" style="object-fit: cover; filter: brightness(70%);">
                        <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                            
                                <h1 class="display-4 text-light mb-3 animate__animated animate__fadeInDown animate__delay-1s"><b>We Are Food Masters!</b></h1>
                                <p class="mx-md-4 px-4 text-light animate__animated animate__fadeIn animate__delay-2s">Experience fine dining with exceptional service and a warm, inviting atmosphere. Join us for an unforgettable culinary journey.</p>
                            
                        </div>
                    </div>
                    <div class="carousel-item position-relative" style="height: 500px;">
                        <img class="position-absolute w-100 h-100" src="img/2in.jpg" style="object-fit: cover; filter: brightness(70%);">
                        <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                            
                                <h1 class="display-4 text-light mb-3 animate__animated animate__fadeInDown animate__delay-1s"><b>We Serve Quality Food</b></h1>
                                <p class="mx-md-4 px-4 text-light animate__animated animate__fadeIn animate__delay-2s">Discover our restaurant, bar, and coffee roastery, featuring talented chefs and an array of delectable dishes.</p>
                            
                        </div>
                    </div>
                    <div class="carousel-item position-relative" style="height: 500px;">
                        <img class="position-absolute w-100 h-100" src="img/3in.jpg" style="object-fit: cover; filter: brightness(70%);">
                        <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                            
                                <h1 class="display-4 text-light mb-3 animate__animated animate__fadeInDown animate__delay-1s"><b>Fresh Tasty Meals</b></h1>
                                <p class="mx-md-4 px-4 text-light animate__animated animate__fadeIn animate__delay-2s">Indulge in fresh, flavorful meals prepared with the finest ingredients and served with exceptional care.</p>
                            
                        </div>
                    </div>
                </div>
                <a class="carousel-control-prev" href="#header-carousel" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next" href="#header-carousel" role="button" data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </a>
            </div>
        </div>
    </div>
</div>
<!-- Carousel End -->



    <!-- Featured Start -->
<div class="container-fluid pt-5">
    <div class="row px-xl-5 pb-3">
        <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
            <div class="feature-item d-flex align-items-center bg-light mb-4">
                <div class="feature-icon bg-primary text-white d-flex align-items-center justify-content-center">
                    <i class="fa fa-check"></i>
                </div>
                <h5 class="font-weight-semi-bold m-0 ml-3">Quality Product</h5>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
            <div class="feature-item d-flex align-items-center bg-light mb-4">
                <div class="feature-icon bg-primary text-white d-flex align-items-center justify-content-center">
                    <i class="fa fa-shipping-fast"></i>
                </div>
                <h5 class="font-weight-semi-bold m-0 ml-3">Trust Service</h5>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
            <div class="feature-item d-flex align-items-center bg-light mb-4">
                <div class="feature-icon bg-primary text-white d-flex align-items-center justify-content-center">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h5 class="font-weight-semi-bold m-0 ml-3">Fresh Foods</h5>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
            <div class="feature-item d-flex align-items-center bg-light mb-4">
                <div class="feature-icon bg-primary text-white d-flex align-items-center justify-content-center">
                    <i class="fa fa-phone-volume"></i>
                </div>
                <h5 class="font-weight-semi-bold m-0 ml-3">Hotline <br>+94703025160</br></h5>
            </div>
        </div>
    </div>
</div>
<!-- Featured End -->


    <!-- Products Start -->
  <div class="container-fluid pt-5 pb-3">
        <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4">
            <span class="bg-secondary pr-3">Special Promotions</span>
        </h2>
        
            <?php include 'fetch_promotions.php'; ?>
        
    </div>
    <!-- Products End -->

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function() {
        // Scroll distance can be dynamic based on the container width or item width
        var scrollDistance = 540; 

        // Function to handle scrolling with easing
        function scrollProductScroller(distance) {
            $('#productScroller').animate({
                scrollLeft: '+=' + distance
            }, 800, 'swing'); // Increased duration and added 'swing' easing
        }

        // Button click handlers
        $('#scrollRightButton').click(function() {
            scrollProductScroller(scrollDistance);
        });

        $('#scrollLeftButton').click(function() {
            scrollProductScroller(-scrollDistance);
        });
    });
</script>


   <!-- Offer Start -->
<div class="container-fluid pt-5 pb-3">
    <div class="row px-xl-5">
        <div class="col-md-6">
            <div class="product-offer mb-30" style="height: 350px;">
                <img class="img-fluid" src="img/food.jpg" alt="">
            </div>
        </div>
        <div class="col-md-6">
            <div class="product-offer mb-30" style="height: 350px;">
                <img class="img-fluid" src="img/food2.jpg" alt="">
            </div>
        </div>
    </div>
</div>
<!-- Offer End -->



    

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#scrollRightButtonDogs').click(function() {
                $('#productScrollerDogs').animate({
                    scrollLeft: '+=540' // Adjust the scroll amount as needed
                }, 500); // Duration in milliseconds
            });
            $('#scrollLeftButtonDogs').click(function() {
                $('#productScrollerDogs').animate({
                    scrollLeft: '-=540' // Adjust the scroll amount as needed
                }, 500); // Duration in milliseconds
            });

            $('#scrollRightButtonCats').click(function() {
                $('#productScrollerCats').animate({
                    scrollLeft: '+=540' // Adjust the scroll amount as needed
                }, 500); // Duration in milliseconds
            });
            $('#scrollLeftButtonCats').click(function() {
                $('#productScrollerCats').animate({
                    scrollLeft: '-=540' // Adjust the scroll amount as needed
                }, 500); // Duration in milliseconds
            });
        });
    </script>


    <!-- Vendor Start -->
<div class="container-fluid py-5">
    <div class="row px-xl-5">
        <div class="col">
            <div class="owl-carousel vendor-carousel">
                <div class="bg-light p-4">
                    <img src="img/pexels-asadphoto-1449773.jpg" alt="">
                </div>
                
                <div class="bg-light p-4">
                    <img src="img/pexels-chanwalrus-958545.jpg" alt="">
                </div>
                <div class="bg-light p-4">
                    <img src="img/pexels-enginakyurt-2673353.jpg" alt="">
                </div>
                <div class="bg-light p-4">
                    <img src="img/pexels-igor-starkov-233202-1580990.jpg" alt="">
                </div>
                <div class="bg-light p-4">
                    <img src="img/pexels-pixabay-262918.jpg" alt="">
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Vendor End -->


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

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>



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