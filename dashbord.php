<?php
include("dbconn.php");
session_start();
if(!isset($_SESSION['id']) && !isset($_SESSION['email'])){
    header("Location:login.php");
}

// Check if the search form is submitted
if(isset($_POST['search'])){
    $search_query = $_POST['search'];
    $query = "SELECT * FROM register WHERE username LIKE '%$search_query%'";
    $result = mysqli_query($conn, $query);
} else {
    // If search form is not submitted, retrieve all users
    $query = "SELECT * FROM register";
    $result = mysqli_query($conn, $query);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
	<title>Patemate Dashbord</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
  	<link rel="stylesheet" type="text/css"
        href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
		<link href="css/style.css" rel="stylesheet">
	<style>
        *{
	padding: 0;
	margin: 0;

	box-sizing: border-box;
	list-style-type: none;
	text-decoration: none;
	font-family: 'Montserrat';
}
.sidebar{
	width: 300px;
	position: fixed;
	left: 0;
	top: 0;
	height: 100vh;
	background: #008ea1;
	transition: width 300ms;
}
.sidebar-brand{
	height: 90px;
	padding: 1rem 0rem 1rem 2rem;
	color: #fff;
}
.sidebar-brand span{
	display: inline-block;
	margin-right: 1rem;
}
.sidebar-menu li{
	width: 100%;
	margin-bottom: 2rem;
	padding-left: 10%;
}
.sidebar-menu{
	margin-top: 1rem;
}
.sidebar-menu a{
	padding-left: 1rem;
	display: block;
	color: #fff;
	font-size: 1.1rem;
}
.sidebar-menu a span:first-child{
	padding-right: 1rem;
	font-size: 1.5rem;
}
.sidebar-menu a.active{
	background: #fff;
	padding-top: 1rem;
	padding-bottom: 1rem;
	color: #008ea1;
	border-radius: 15px 0px 0px 15px;
}
.content{
	transition: margin-left 300ms;
	margin-left: 22%;
}
header{
	background-color: #fff;
	display: flex;
	justify-content: space-between;
	padding: 1rem;
	box-shadow: 2px 5px 15px 2px rgb(0 0 0 / 10%);
	position: fixed;
	left: 22%;
	width: calc(100% - 22%);
	top: 0;
	z-index: 100;
	transition: left 300ms;
}


.accueil{
	font-size: 1.5rem;
	padding-right:  1rem;
	margin-left: 15px;
	color: #008ea1;
}
.search-wrapper{
	border: 1px solid #008ea1;
	border-radius: 20px;
	height: 38px;
	display: flex;
	align-items: center;
	overflow-x: hidden;
}
.search-wrapper input{
	height: 100%;
	padding: .5rem;
	border: none;
	outline: none;
}
.search-wrapper span{
	display: inline-block;
	padding: 0rem 1rem;
	font-size: 1.5rem;
	color: #008ea1;
}
.user-wrapper{
	display: flex;
	align-items: center;
}
.user-wrapper img{
	border-radius: 50%;
	margin-right: 5rem;
}
.user-wrapper small{
	color: #ccc;
	display: inline-block;
}
.logo-admin{
	cursor: pointer;
}
#dropdown {
  position: relative;
  display: inline-block;
}

.dropdown-content {
  display: none;
  position: absolute;
  background-color: #f9f9f9;
  min-width: 160px;
  height: 80px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  padding: 5px;
  z-index: 1;
}

#dropdown:hover .dropdown-content {
  display: block;
  cursor: pointer;
}
.dropdown-content p{
	padding: .5rem;
}


main{
	margin-top: 50px;
	background: #ebf6ff;
	padding: 2rem 1.5rem;
	min-height: calc(100vh);
}
.cards{
	display: grid;
	grid-template-columns: repeat(4, 1fr);
	grid-gap: 2rem;
	margin-top: 1rem;
}
.card-single{
	display: flex;
	background: #fff;
	justify-content: space-between;
	padding: 2rem;
	border-radius: 10px;
	box-shadow: 2px 5px 10px 2px rgb(0 0 0 / 10%);
}
.card-single span:first-child{
	color: #f8e80c;
}
.card-single span:last-child{
	font-size: 2rem;
}
.card-single small{
	color: grey;
}
.card-single:hover{
	background: #008ea1;
	color: #fff;
}
.composant{
	margin-top: 3.5rem;
	grid-gap: 2rem;
	grid-template-columns: 69% auto;
}
.case{
	background: #fff;
	border-radius: 10px;
}
.header-case, .body-case{
	padding: .5rem;
}
.header-case{
	display: flex;
	justify-content: space-between;
	align-items: center;
}
.header-case button{
	background: #008ea1;
	border-radius: 10px;
	color: #fff;
	font-size: .8rem;
	padding: .5rem 1rem;
	border: none;
	cursor: pointer;
}
.btn{
	background: #008ea1;
	border-radius: 10px;
	color: #fff;
	font-size: .8rem;
	padding: .5rem 1rem;
	border: none;
	margin-left: 5px;
	cursor: pointer;
	margin-bottom: 1rem;
}
table{
	border-collapse: collapse;
}
thead tr{
   border-top: 1px solid #ccc;
   border-bottom: 1px solid #ccc;
}
thead td{
	font-weight: 700;
}
td{
	padding: .5rem 1rem;
}
td .status-produit{
	display: inline-block;
	height: 15px;
	width: 15px;
	margin-right: 1rem;
	border-radius: 50%; 
}
.status-produit.color-one{
	background:  #ec1c24;
}
.status-produit.color-two{
	background:  #fff200;
}
.status-produit.color-three{
	background:  #b83dba;
}
.status-produit.color-four{
	background:  #00a8f3;
}
.status-produit.color-five{
	background:  #b83dba;
}
tr td:last-child{
	display: flex;
	align-items: center;
}
.tableau{
	overflow-x: auto;
	width: 100%
}

.all-users{
	display: flex;
	justify-content: space-between;
	align-items: center;
	padding: .5rem .7rem;
}
.infos{
	display: flex;
	align-items: center;
}
.infos img{
	border-radius: 50%;
	margin-right: 1rem;
}
.user-contact span{
	font-size: 1.2rem;
	display: inline-block;
	margin-left: .5rem;
}
.fa-facebook{
	color: #4267B2;
	cursor: pointer;
}
.fa-whatsapp{
	color: #128C7E;
	cursor: pointer;
}
.fa-phone{
	color: #1DB954;
	cursor: pointer;
}
.fa-bars{
	cursor: pointer;
}
.statistique{
	background: #fff;
	display: flex;
	height: 300px;
	align-items: flex-end;
}
.statistique-barre{
	flex-grow: 1;
	border: 1px solid #ccc;
	margin: 6px;
}
.bar1{
	height: 95%;
	background:  #ec1c24;
}
.bar2{
	height: 85%;
	background:  #00a8f3;
}
.bar3{
	height: 56%;
	background:  #ec1c24;
}
.bar4{
	height: 75%;
	background:  #00a8f3;
}
.bar5{
	height: 36%;
	background:  #ec1c24;
}
.bar6{
	height: 98%;
	background:  #00a8f3;
}
.legende{
	background: #fff;
	border-radius: 10px;
}
.legende h4{
	padding: 1rem;
}
td .evolution{
	display: inline-block;
	height: 15px;
	width: 15px;
	margin-right: 1rem;
	border-radius: 50%;
}
.evolution.color-one{
 	background: #ec1c24; 
}
.evolution.color-two{
 	background: #00a8f3; 
}
.txt-deco{
	padding: 1rem;
	font-weight: 500;
	color: grey;
}

#menu:checked ~ .sidebar{
	width: 60px;
}
#menu:checked ~ .sidebar .sidebar-brand, h2 span:last-child,
#menu:checked ~ .sidebar li a span:last-child {
	display: none;
}
#menu:checked ~ .content{
	margin-left: 60px;
}
#menu:checked ~ .content header{
	width: calc(100% - 60px);
	left: 60px;
}

.calendar{
	padding-top: 2rem;
}
ul {
	list-style-type: none;
}


/* mois header */
.mois-annee {
  padding: 70px 25px;
  width: 100%;
  background: #008ea1;
  text-align: center;
}

/* mois list */
.mois-annee ul {
  margin: 0;
  padding: 0;
}

.mois-annee ul li {
  color: white;
  font-size: 20px;
  text-transform: uppercase;
  letter-spacing: 3px;
}

/* Previous button inside mois header */
.mois-annee .prev {
  float: left;
  padding-top: 10px;
}

/* Next button */
.mois-annee .next {
  float: right;
  padding-top: 10px;
}

.button1{
	background: #8d89ef;
	border-radius: 10px;
    font-size: .8rem;
    padding: .5rem 1rem;
    border: none;
    cursor: pointer;

}

.button2{
	background: #86e6d0;
	border-radius: 10px;
    font-size: .8rem;
    padding: .5rem 1rem;
    border: none;
    cursor: pointer;
}

/* mois (Mon-Sun) */
.mois {
  margin: 0;
  padding: 10px 0;
  background-color:#ddd;
}

.mois li {
  display: inline-block;
  width: 13.6%;
  color: #666;
  text-align: center;
}

/* jours (1-31) */
.jours {
  padding: 10px 0;
  background: #eee;
  margin: 0;
}

.jours li {
  list-style-type: none;
  display: inline-block;
  width: 13.6%;
  text-align: center;
  margin-bottom: 5px;
  font-size:12px;
  color: #777;
}

/* Highlight the "current" day */
.jours li .active {
  padding: 5px;
  background: #008ea1;
  color: white !important
}




@media only screen and (max-width: 960px){
	.cards {
    grid-template-columns: repeat(3, 1fr);
    
}
	.recent-grid{
		grid-template-columns: 60% 40%;
	}
}
@media only screen and (max-width: 768px){
	.cards {
		grid-template-columns: 100%;
	}
	.composant{
		grid-template-columns: repeat(1, 1fr);
	}
	.search-wrapper{
		display: none;
	}
	 .sidebar{
		left: -100% !important;
	}
	header p{
		display: flex;
		align-items: center;
	}
	header p label{
		display: flex;
		padding-right: 0rem;
		margin-right: 1rem;
		height: 40px;
		width: 40px;
		border-radius: 50%;
		color: #fff;
		align-items: center;
		justify-content: center !important;
		background: #008ea1;
	}
	header p span{
		text-align: center;
		padding-right: 0rem;
	}
	.content{
		width: 100%;
		margin-left: 0rem !important;

	}
	header{
		width: 100% !important;
		left: 0 !important;
	}
	#menu:checked ~ .sidebar{
			left: 0 !important;
			z-index: 100;
			width: 45%;
	}
	#menu:checked ~ .sidebar li a {
		padding-left: 1rem;
	}
	#menu:checked ~ .sidebar .sidebar-brand,
	#menu:checked ~ .sidebar li {
		padding-left: 2rem;
		text-align: left;
	}
	#menu:checked ~ .sidebar .sidebar-brand, h2 span:last-child,
	#menu:checked ~ .sidebar li a span:last-child {
		display: inline;
	}
	#menu:checked ~ .content{
		margin-left: 0rem !important;
	}

}
@media only screen and (max-width: 560px){
	 .cards{
		grid-template-columns: 100%;
	}
}
@media only screen and (max-width: 1200px){
	 .sidebar{
		width: 60px;
	}
	.sidebar .sidebar-brand, h2 span:last-child,
	.sidebar li a span:last-child {
		display: none;
	}
	 .content{
		margin-left: 60px;
	}
	 .content header{
		width: calc(100% - 60px);
		left: 60px;
	}
	}
	.button:hover {
            background-color: #42adad; 
        }

	.button1:hover {
        background-color: #8763bf; 
    }
	.button2:hover {
        background-color: #42adad; 
    }

		.logout-btn {
    padding: 8px 12px;
    background-color: #ff6347;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}

.logout-btn:hover {
    background-color: #e74c3c;
}
	
    </style>
</head>
<body>
    <input type="checkbox" id="menu" name="">
    <div class="sidebar">
        <div class="sidebar-brand">
            <h2><span class="fa fa-user-o"></span>Admin Dashboard</h2>
        </div>

        <div class="sidebar-menu">
            <ul>
                <li>
                    <a href="#" class="active" id="userManageBtn"><span class="fa fa-home"></span><span>Users Manage</span></a>
                </li>
                
                <li>
                    <a href="#" id="productManageBtn"><span class="fa fa-tasks"></span><span>Product Manager</span></a>
                </li>
                <li>
                    <a href="#" id="promotionsManageBtn"><span class="fa fa-tasks"></span><span>promotions Manager</span></a>
                </li>
                
                <!-- Other menu items -->
            </ul>
        </div>
    </div>

    <div class="content">
        <header>
            <p><label for="menu"><span class="fa fa-bars"></span></label><span class="accueil" id="contentTitle">Users Manage</span></p>

            <div class="search-wrapper">
                <form method="POST" action="">
                    <span class="fa fa-search"></span>
                    <input type="text" id="searchInput" name="search" placeholder="Search Users" />
                </form>
            </div>

            <div class="user-wrapper">
                <div>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <div>
                    <h4>Gallery Café</h4>
                    <small>Admin</small>
                </div>

                <img src="img/gosty2-removebg-preview.png" width="30" height="30" class="logo-admin">
            </div>
        </header>

         <!-- Modal Structure for Add Product -->
         <div id="addAdModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Product</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="adForm">
                    <div class="form-group">
                        <label for="productName">Product Name</label>
                        <input type="text" class="form-control" id="productName" name="productName">
                    </div>
                    <div class="form-group">
                        <label for="details">Details</label>
                        <textarea class="form-control" id="details" name="details"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="price">Price (LKR)</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">LKR</span>
                            </div>
                            <input type="number" class="form-control" id="price" name="price" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="category">Category</label>
                        <select class="form-control" id="category" name="category">
                            <option value="">Select Category</option>
                            <option value="sri_lankan">Sri Lankan</option>
                            <option value="chinese">Chinese</option>
                            <option value="italian">Italian</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="image">Image</label>
                        <input type="file" class="form-control" id="image" name="image">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="saveAdBtn">Save</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


        
        <!-- Modal Structure for Special Promotions -->
<div id="addPromotionModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Special Promotion</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="promotionForm" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="promotionName">Promotion Name</label>
                        <input type="text" class="form-control" id="promotionName" name="promotionName" required>
                    </div>
                    <div class="form-group">
                        <label for="promotionDetails">Details</label>
                        <textarea class="form-control" id="promotionDetails" name="promotionDetails" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="discount">Discount (%)</label>
                        <input type="number" class="form-control" id="discount" name="discount" min="0" max="100" required>
                    </div>
                    <div class="form-group">
                                <label for="price">Price (LKR)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">LKR</span>
                                    </div>
                                    
                                </div>
                                <input type="text" class="form-control" name="promotionprice" id="promotionprice" required>
                            </div>
                    <div class="form-group">
                        <label for="promotionImage">Image</label>
                        <input type="file" class="form-control" id="promotionImage" name="promotionImage" accept="image/*">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="savePromotionBtn">Save</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


        <main id="mainContent">
        
            <!-- Users Manage Content -->
            <div class="composant">
                <div class="ventes">
                    <div class="case">
                        <div class="header-case">
                            <h2>Users</h2>
                            <button class="button" onclick="redirectToRegister()">
                                Add User &nbsp;<span class="fa fa-plus"></span>
                            </button>
                        </div>
                        <div class="body-case">
                            <div class="tableau">
                                <table width="100%">
                                    <thead>
                                        <tr>
                                            <td>ID</td>
                                            <td>User Name</td>
                                            <td>Mobile Number</td>
                                            <td>Email</td>
                                            <td>Password</td>
                                            <td></td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($row = mysqli_fetch_assoc($result)) { ?> 
                                            <tr>
                                                <td><?php echo $row['id'] ?></td>
                                                <td><?php echo $row['username'] ?></td>
                                                <td><?php echo $row['phone'] ?></td>
                                                <td><?php echo $row['email'] ?></td>
                                                <td><?php echo $row['password'] ?></td>
                                                <td>
                                                    <button class="button1" onclick="window.location.href='update.php?id=<?php echo $row['id'] ?>'">Edit&nbsp;<span class="fa fa-pencil-square-o"></span></button>&nbsp;&nbsp;
                                                    <button class="button2" onclick="window.location.href='delete.php?id=<?php echo $row['id'] ?>'">Delete&nbsp;<span class="fa fa-trash" aria-hidden="true"></span></button>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- jQuery and Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

   <!-- Custom Scripts -->
<script>
    document.querySelectorAll('.sidebar-menu li a').forEach(item => {
        item.addEventListener('click', function(event) {
            event.preventDefault();
            document.querySelectorAll('.sidebar-menu li a').forEach(el => {
                el.classList.remove('active');
            });
            this.classList.add('active');
        });
    });

    document.getElementById('userManageBtn').addEventListener('click', function() {
        document.getElementById('contentTitle').innerText = 'Users Manage';
        fetchData('users');
    });



    document.getElementById('productManageBtn').addEventListener('click', function() {
        document.getElementById('contentTitle').innerText = 'Product Manager';
        fetchData('products');
    });

    document.getElementById('promotionsManageBtn').addEventListener('click', function() {
        document.getElementById('contentTitle').innerText = 'promotions Manager';
        fetchData('promotions');
    });

    
    

    function fetchData(type) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'fetch_data.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
        if (xhr.status === 200) {
            const data = JSON.parse(xhr.responseText);
            let tableRows = '';

            if (type === 'users') {
                data.forEach(row => {
                    tableRows += `
                        <tr>
                            <td>${row.id}</td>
                            <td>${row.username}</td>
                            <td>${row.phone}</td>
                            <td>${row.email}</td>
                            <td>${row.password}</td>
                            <td>
                                <button class="button1" onclick="window.location.href='update.php?id=${row.id}'">Edit <span class="fa fa-pencil-square-o"></span></button>&nbsp;&nbsp;
                                <button class="button2" onclick="window.location.href='delete.php?id=${row.id}'">Delete <span class="fa fa-trash" aria-hidden="true"></span></button>
                            </td>
                        </tr>
                    `;
                });
                document.getElementById('mainContent').innerHTML = `
                    <div class="cards">
                        <!-- Your existing user manage content -->
                    </div>
                    <div class="composant">
                        <div class="ventes">
                            <div class="case">
                                <div class="header-case">
                                    <h2>Users</h2>
                                    <button class="button" onclick="redirectToRegister()">
                                        Add User <span class="fa fa-plus"></span>
                                    </button>
                                </div>
                                <div class="body-case">
                                    <div class="tableau">
                                        <table width="100%">
                                            <thead>
                                                <tr>
                                                    <td>ID</td>
                                                    <td>User Name</td>
                                                    <td>Mobile Number</td>
                                                    <td>Email</td>
                                                    <td>Password</td>
                                                    <td></td>
                                                </tr>
                                            </thead>
                                            <tbody>${tableRows}</tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            } else if (type === 'products') {
                data.forEach(row => {
                    tableRows += `
                        <tr>
                            <td>${row.id}</td>
                            <td><img src="uploads/${row.image}" alt="Product Image" style="width: 50px; height: 50px;"></td>
                            <td>${row.productName}</td>
                            <td>${row.category}</td>
                            <td>${row.price}</td>
                            <td>${row.details}</td>
                            <td>
                                <button class="button1" onclick="window.location.href='edit_product.php?id=${row.id}'">Edit <span class="fa fa-pencil-square-o"></span></button>&nbsp;&nbsp;
                                <button class="button2" onclick="window.location.href='delete_product.php?id=${row.id}'">Delete <span class="fa fa-trash" aria-hidden="true"></span></button>
                            </td>
                        </tr>
                    `;
                });
                document.getElementById('mainContent').innerHTML = `
                    <div class="cards">
                        <!-- Product manager specific cards -->
                    </div>
                    <div class="composant">
                        <div class="ventes">
                            <div class="case">
                                <div class="header-case">
                                    <h2>Products</h2>
                                    <button class="button" id="addAdBtn" data-toggle="modal" data-target="#addAdModal">Add Product <span class="fa fa-plus"></span></button>
                                </div>
                                <div class="body-case">
                                    <div class="tableau">
                                        <table width="100%">
                                            <thead>
                                                <tr>
                                                    <td>ID</td>
                                                    <td>Image</td>
                                                    <td>Product Name</td>
                                                    <td>Category</td>
                                                    <td>Price (LKR)</td>
                                                    <td>Details</td>
                                                    <td></td>
                                                </tr>
                                            </thead>
                                            <tbody>${tableRows}</tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            } else if (type === 'promotions') {
            data.forEach(row => {
        tableRows += `
            <tr>
                <td>${row.id}</td>
                <td><img src="uploads/${row.promotion_image}" alt="Promotion Image" style="width: 50px; height: 50px;"></td>
                <td>${row.promotion_name}</td>
                <td>${row.discount}%</td>
                 <td>${row.price}</td>
                <td>${row.promotion_details}</td>
                <td>
                    <button class="button1" onclick="window.location.href='edit_promotion.php?id=${row.id}'">Edit <span class="fa fa-pencil-square-o"></span></button>&nbsp;&nbsp;
                    <button class="button2" onclick="window.location.href='delete_promotion.php?id=${row.id}'">Delete <span class="fa fa-trash" aria-hidden="true"></span></button>
                </td>
            </tr>
        `;
    });
    document.getElementById('mainContent').innerHTML = `
        <div class="cards">
            <!-- Promotion manager specific cards -->
        </div>
        <div class="composant">
            <div class="ventes">
                <div class="case">
                    <div class="header-case">
                        <h2>Special Promotions</h2>
                        <button class="button" id="addPromotionBtn" data-toggle="modal" data-target="#addPromotionModal">Add Promotion <span class="fa fa-plus"></span></button>
                    </div>
                    <div class="body-case">
                        <div class="tableau">
                            <table width="100%">
                                <thead>
                                    <tr>
                                        <td>ID</td>
                                        <td>Image</td>
                                        <td>Promotion Name</td>
                                        <td>Discount (%)</td>
                                        <td>Price (LKR)</td>
                                        <td>Details</td>
                                        <td></td>
                                    </tr>
                                </thead>
                                <tbody>${tableRows}</tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
            
            
            }
        } else {
            console.error('Request failed. Status:', xhr.status);
        }
    };
    xhr.onerror = function() {
        console.error('Request error');
    };
    xhr.send('type=' + type);
}

function redirectToRegister() {
    window.location.href = "register.php";
}

document.addEventListener('DOMContentLoaded', function() {
    // Event listener for saving a product
    document.getElementById('saveAdBtn').addEventListener('click', function() {
        let productName = document.getElementById('productName').value;
        let details = document.getElementById('details').value;
        let price = document.getElementById('price').value;
        let category = document.getElementById('category').value; // Add this line
        let image = document.getElementById('image').files[0];

        let formData = new FormData();
        formData.append('productName', productName);
        formData.append('details', details);
        formData.append('price', price);
        formData.append('category', category); // Add this line
        formData.append('image', image);

        let xhr = new XMLHttpRequest();
        xhr.open('POST', 'save_product.php', true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                console.log(xhr.responseText);
                $('#addAdModal').modal('hide');
                document.getElementById('adForm').reset();
            } else {
                console.error('Error:', xhr.responseText);
            }
        };
        xhr.onerror = function() {
            console.error('Request failed');
        };
        xhr.send(formData);
    });

    document.getElementById('savePromotionBtn').addEventListener('click', function() {
    // Get form values
    let promotionName = document.getElementById('promotionName').value;
    let promotionDetails = document.getElementById('promotionDetails').value;
    let discount = parseFloat(document.getElementById('discount').value); // Ensure discount is a number
    let price = parseFloat(document.getElementById('promotionprice').value); // Ensure price is a number
    let promotionImage = document.getElementById('promotionImage').files[0];

    // Calculate the discounted price
    let discountedPrice = price - (price * (discount / 100));

    // Create FormData object
    let formData = new FormData();
    formData.append('promotionName', promotionName);
    formData.append('promotionDetails', promotionDetails);
    formData.append('discount', discount);
    formData.append('price', discountedPrice); // Use the discounted price
    formData.append('promotionImage', promotionImage);

    // Create XMLHttpRequest object
    let xhr = new XMLHttpRequest();
    xhr.open('POST', 'save_promotions.php', true);
    xhr.onload = function() {
        if (xhr.status === 200) {
            console.log(xhr.responseText);
            $('#addPromotionModal').modal('hide');
            document.getElementById('promotionForm').reset();
        } else {
            console.error('Error:', xhr.responseText);
        }
    };
    xhr.onerror = function() {
        console.error('Request failed');
    };
    xhr.send(formData);
});


});

</script>

</body>
</html>