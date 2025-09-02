<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>gallery cafe</title>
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
 

.section-title {
    font-size: 24px; /* Adjust the title size as needed */
    margin-bottom: 20px; /* Space below the title */
}

.content-wrapper {
    display: flex;
    align-items: flex-start; /* Align items at the start of the container */
    gap: 20px; /* Space between the image and text */
}

.image-container {
    flex: 0 0 150px; /* Fixed width for the image container */
    border-radius: 8px; /* Rounded corners for the image container */
    overflow: hidden; /* Hide overflow for a cleaner look */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Shadow for depth */
}

.image-container img {
    width: 100%; /* Full width of the container */
    height: auto; /* Maintain aspect ratio */
    object-fit: cover; /* Cover the container, preserving aspect ratio */
}

.text-content {
    flex: 1; /* Allow the text content to take up the remaining space */
    max-width: 600px; /* Max width for the text content */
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

    <!-- Navbar End -->

    <!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="#">Home</a>
                    <span class="breadcrumb-item active">About Us</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->


    <!-- Contact Start -->
    <div class="container-fluid">
        <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">About Us</span></h2>
        <div class="row px-xl-5">
            <div class="col-lg-7 mb-5">



            <div class="bg-light p-30 mb-3">
    <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4">
        <!-- Optional Title Here -->
    </h2>
    <div class="content-wrapper">
        <div class="image-container">
            <img src="img/logo.jpg" alt="Description of Image">
        </div>
        <div class="text-content">
            <p>The Gallery Cafe is a charming venue where guests can enjoy a delightful selection of meals and beverages in a visually appealing setting.</p>
            <p>Whether you're here for a casual coffee or a special dining experience, The Gallery Cafe offers a cozy atmosphere with a touch of elegance.</p>
            <p> Perfect for a relaxed meal or a casual catch-up, the cafe combines great food with a warm ambiance.</p>
            
            <p>Thank you for choosing Gallery Café!</p>
        </div>
    </div>
</div>




                <!-- <div class="col-lg-7 mb-5">
                <div class="bg-light p-30 mb-30">
    <img src="img/IMG-20240808-WA0005.jpg" alt="Description of Image" style="width: 100%; height: ; display: block;">
</div>

    </div> -->
            </div>
            <div class="col-lg-5 mb-5">
                <div class="bg-light p-30 mb-30">
                    <iframe style="width: 100%; height: 250px;"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1978.7296414760642!2d80.6351359185052!3d7.302184970431902!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae3676df00217ff%3A0xac59999a6821007e!2sICBT%20Kandy%20Campus!5e0!3m2!1sen!2slk!4v1717658889760!5m2!1sen!2slk"
                    frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
                </div>

                

                <div class="bg-light p-30 mb-3">
                    <p class="mb-2"><i class="fa fa-map-marker-alt text-primary mr-3"></i>30/20, Deth street, Heaven</p>
                    <p class="mb-2"><i class="fa fa-envelope text-primary mr-3"></i>GalleryCafé@test.com</p>
                    <p class="mb-2"><i class="fa fa-phone-alt text-primary mr-3"></i>+94 70–3025–160</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->
    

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