<!DOCTYPE HTML>
<html>

<head>
	<title></title>
	<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>

<body>

	<div class="header">
		<div class="wrap">
			<div class="header-bot">
				<div class="logo">
					<a href="index.html"><img src="images/logo.png" alt="" style="width:450px; height: 160px;"></a>
				</div>
				<div class="cart">
					<div class="menu-main">
						<ul class="dc_css3_menu">
							<li class="active"><a href="admin.php">Home</a></li>
							<li><a href="admincars.php">cars</a></li>
							<li><a href="adminaddcar.php">Car++</a></li>
							<li><a href="adminorders.php">Orders</a></li>
							<li><a href="adminlogout.php">Logout</a></li>
						</ul>
						<div class="clear"></div>
					</div>

				</div>
				<div class="clear"></div>
			</div>
		</div>
	</div>
	<div class="header-bottom">
		<div class="wrap">
			<div class="page-not-found">
				<div class="text-center">
					<h2>Add a car
					</h2>
				</div>

				<div class="container-fluid row">
					<div class="col-md-3"></div>
					<div class="col-md-6">
						<form class="text-center" action="adminaddcar.php" method="post">
							<div>
								<label>Select Your Car Model</label><br>

								<select name="model" class="form-control transparent-input">
									<optgroup label="mahindra">
										<option value="Bolero">Bolero</option>
										<option value="Scarpio">Scarpio</option>
										<option value="Thar">Thar</option>
										<option value="Marazzo">Marazzo</option>
										<option value="Bolero Neo">Bolero Neo</option>
									</optgroup>

									<optgroup label="Tata">
										<option value="Tiago">Tiago</option>
										<option value="Nano">Nano </option>
										<option value="Harrier">Harrier </option>
										<option value="Altroz">Altroz</option>
										<option value="Nexon">Nexon</option>
									</optgroup>

									<optgroup label="Maruti Suzuki">

										<option value="Swift"> Swift </option>
										<option value="Celerio"> Celerio X</option>
										<option value="Wagon R"> Wagon R</option>
										<option value="Eeco">Eeco</option>
										<option value="Altto">Alto </option>
									</optgroup>

									<optgroup label="Renault">
										<option value="Kwid">Kwid </option>
										<option value="Duster">Duster</option>
										<option value="Koleos">Koleos</option>
										<option value="Kiger">Kiger</option>
										<option value="Capture">Captur</option>
									</optgroup>
									<optgroup label="Toyota">

										<option value="Innova">Innova </option>
										<option value="Fortuner<">Fortuner</option>
										<option value="Camryy">Camryy</option>
										<option value="Avalon">Avalon </option>
										<option value="Alphard<">Alphard</option>
									</optgroup>
									<optgroup label="Hyundai">
										<option value="Creta">Creta </option>
										<option value="Venue<">Venue</option>
										<option value="Azera">Azera</option>
										<option value="Sonata ">Sonata </option>
										<option value="Accent">Accent</option>
									</optgroup>
								</select>
							</div>

							<div><br />
								<label>Price of Car</label>
								<input type="number" class="form-control transparent-input" placeholder="Car Price" name="price">
							</div>


							<div><br />
								<label>Car Stock</label>
								<input type="number" class="form-control transparent-input" placeholder="Car Stock" name="stock">
							</div>

							<div><br />
								<label>Color</label>
								<input type="text" class="form-control transparent-input" size="50" placeholder="color" name="color">
							</div>


							<div><br />
								<button type="submit" name="add" class="btn btn-warning" value="add">Add car</button>
							</div>
						</form>
					</div>

					<div class="col-md-3"></div>

				</div>
			</div>
		</div>
	</div>

	<div class="footer">
		<div class="wrap">
			<div class="footer-top">

			</div>
		</div>
	</div>

</body>

</html>

<?php

include('../dbconnection.php');

// REGISTER USER
if (isset($_POST['add'])) {

	$model = $_POST['model'];	// receive all input values from the form
	$price = $_POST['price'];
	$color = $_POST['color'];
	$stock = $_POST['stock'];

	$query = "INSERT into car(model,color,price,stock)	values ('$model','$color',$price,$stock)";

	if(mysqli_query($db, $query)){

		$msg ='Car added to the Database';
	} else {
		$msg='Something went wrong';
		echo $db->error;
	}

	echo '<script>alert("'.$msg.'")</script>';
}

?>