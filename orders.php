<?php
session_start();
if (!isset($_SESSION["s_name"])) {
    header("location: login.php");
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
                    <h2>Your order details
                    </h2>
                </div>

                <div class="container-fluid row">

                    <div class="col-md-3"></div>
                    <div class="s">
                        <table class="table table-bordered table-responsive table-striped table-hover table-condensed">
                            <tr>
                                <th>INVOICE NO.</th>
                                <th>CAR MODEL</th>
                                <th>CAR COLOR</th>
                                <th>Booking Amount</th>
                                <th>DATE-TIME-OF-BOOK</th>
                            </tr>
                            <?php
                            include('./dbconnection.php');

                            $sql = "SELECT * FROM sale WHERE customer_id = ".$_SESSION['c_id']."";
                            $result = $db->query($sql);
                            if ($result->num_rows > 0) {
                                // output data of each row
                                while ($row = $result->fetch_assoc()) {
                            ?>
                                    <tr>
                                        <td><?php echo $row['invoice']; ?></td>
                                        <td><?php echo $row['carmodel']; ?></td>
                                        <td><?php echo $row['color']; ?></td>
                                        <td><?php echo $row['amount']; ?></td>
                                        <td><?php echo $row['ordertime']; ?></td>
                                    </tr>
                            <?php
                                }
                            } else {
                                echo '<tr><td colspan="5" class="text-center text-danger">No Orders</td></tr>';
                                $message = "You have no orders in your name yet ! !";
                                echo "<script type='text/javascript'>alert('$message');</script>";
                            }

                            ?>
                        </table>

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