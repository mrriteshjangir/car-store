<?php
session_start();
if (!isset($_SESSION["s_name"])) {
	header("location: login.php");
}
include('./dbconnection.php');

$pay = 0;

// receive all input values from the form
if (isset($_POST['book'])) {
	$model = mysqli_real_escape_string($db, $_POST['model']);
	$invoice = "INV" . floor(microtime(true) * 1000);
	$cust_id = $_SESSION['c_id'];
	$paymod = mysqli_real_escape_string($db, $_POST['paymod']);
	$color = mysqli_real_escape_string($db, $_POST['color']);
	$amount = mysqli_real_escape_string($db, $_POST['amount']);

	if ($model != '' || $invoice != '' || $cust_id != '') {
		$query = "INSERT INTO sale(invoice, customer_id, carmodel, color, paymod, amount, ordertime) VALUES ('$invoice','$cust_id','$model', '$color', '$paymod', $amount, now())";

		if (mysqli_query($db, $query)) {
			$message = "Car Booked";
		} else {
			$message = "Something went wrong ! ";
			echo $db->error;
		}

		echo "<script type='text/javascript'>alert('$message');</script>";
	}
}

?>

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
	<style>
		.model {
			margin: 10px 0 10px 0;
			color: red;
		}
	</style>
</head>

<body>

	<div class="header">
		<div class="wrap">
			<div class="header-bot">
				<div class="logo">
					<a href="index.html"><img src="images/logo.png" alt="" style="width:450px; height: 160px;"></a>
				</div>
				<div class="cart">

					<div>
						<h3> Welcome <?= $_SESSION['s_name']; ?> !! </h3>
					</div>

					<div class="menu-main">

						<ul class="dc_css3_menu">
							<li class="active"><a href="indexlogin.php">Home</a></li>
							<li><a href="services.php">Brands</a></li>
							<li><a href="booking.php">Book</a></li>
							<li><a href="orders.php">Orders</a></li>
							<li><a href="logout.php">Logout</a></li>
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
					<h2>BOOK YOUR CAR !
					</h2>
				</div>

				<div class="container-fluid row">
					<div class="col-md-3"></div>
					<div class="col-md-6">
						<form action="booking.php" method="GET">
							<div>
								<label>Select Your Car Model</label><br>
								<select name="model" class="form-control transparent-input" onchange='this.form.submit()'>
									<?php
									$sql = "SELECT DISTINCT model FROM car";
									$result = $db->query($sql);
									if ($result->num_rows > 0) {
										// output data of each row
										echo '<option>Select Model</option>';
										while ($row = $result->fetch_assoc()) {
									?>
											<option value="<?php echo $row['model']; ?>" <?php if (isset($_GET['model'])) {
																								if ($row['model'] == $_GET['model']) {
																									echo 'selected';
																								}
																							} ?>> <?php echo $row['model']; ?> </option>

									<?php }
									}
									?>
								</select>
							</div>
						</form>
						<?php if (isset($_GET['model'])) {
							echo '<h5 class="model">' . $_GET['model'] . ' is selected.</h5>';
						?>
							<form class="text-center mt-5" action="booking.php" method="GET">
								<div class="mt-5">
									<table class="table">
										<thead>
											<tr>
												<th>Select Color</th>
											</tr>
										</thead>
										<tbody>
											<tr>
												<td class="text-left">
													<?php
													$sql = "SELECT * FROM car WHERE model = '" . $_GET['model'] . "'";
													$result = $db->query($sql);
													if ($result->num_rows > 0) {
														// output data of each row
													?>

														<input type="hidden" value="<?php echo $_GET['model'] ?>" name="model">

														<?php
														while ($row = $result->fetch_assoc()) {
														?>
															<input type='radio' name='color' value='<?php echo $row['color']; ?>' onchange='this.form.submit()' class="ml-5" <?php if (isset($_GET['color'])) {
																																													if ($row['color'] == $_GET['color']) {
																																														echo 'checked';
																																													}
																																												} ?>> <?php echo $row['color']; ?>
													<?php }
													}
													?>
												</td>
											</tr>
										</tbody>
									</table>
								</div>
							</form>
						<?php } ?>
						<form action="booking.php" method="POST">
							<?php if (isset($_GET['model']) && isset($_GET['color'])) { ?>

								<div class="mt-5">
									<table class="table">
										<thead>
											<tr>
												<th>Booking Amount (1% of total cost) </th>
											</tr>
										</thead>
										<tbody>
											<?php

											$sql = "SELECT * FROM car WHERE model = '" . $_GET['model'] . "' AND color = '" . $_GET['color'] . "'";
											$result = $db->query($sql);
											if ($result->num_rows > 0) {
												// output data of each row
											?>

												<input type="hidden" value="<?php echo $_GET['model'] ?>" name="model">
												<input type="hidden" value="<?php echo $_GET['color'] ?>" name="color">

												<?php
												while ($row = $result->fetch_assoc()) {
												?>
													<tr>
														<td class="text-left">
															<input type="hidden" value="<?php echo ($row['price']) / 100 ?>" name="amount">
															<span>INR <?php echo ($row['price']) / 100; ?></span>
														</td>
													</tr>
													<tr>
														<td class="text-left">
															<h5>Select Payment Mode</h5>
															<input type="radio" name="paymod" value="Offline"> Offline (Pay within 2 hrs of booing only)
															<input type="radio" name="paymod" value="Online"> Online
														</td>
													</tr>
											<?php }
											}
											?>


										</tbody>
									</table>
								</div>
								<div class="mt-3">
									<button type="submit" name="book" class="btn btn-warning" value="book">Book</button>
								</div>

							<?php } ?>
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
				<div class="col_1_of_5 span_1_of_5">
					<div class="footer-grid twitts">
						<h3>Our Company</h3>
						<div class="f_menu">
							<ul>
								<li>This is a CAR selling dealer</li>
								<li>Please read our Terms and Conditions </li>
							</ul>
						</div>
					</div>
				</div>

				<div class="col_1_of_5 span_1_of_5">
					<div class="footer-grid twitts">
						<h3>Get in touch</h3>
						<ul class="follow_icon">
							<li><a href="#" style="opacity: 1;"><img src="images/follow_icon.png" alt=""></a></li>
							<li><a href="#" style="opacity: 1;"><img src="images/follow_icon1.png" alt=""></a></li>
							<li><a href="#" style="opacity: 1;"><img src="images/follow_icon2.png" alt=""></a></li>
							<li><a href="#" style="opacity: 1;"><img src="images/follow_icon3.png" alt=""></a></li>
							<li><a href="#" style="opacity: 1;"><img src="images/follow_icon4.png" alt=""></a></li>
							<li><a href="#" style="opacity: 1;"><img src="images/follow_icon5.png" alt=""></a></li>
						</ul>
						<p>+1 111-111-1111</p>
						<span>support@autoexpress.com</span>
					</div>
				</div>
				<div class="clear"></div>
			</div>
		</div>
	</div>

</body>

</html>