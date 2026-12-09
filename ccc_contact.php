<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Contact Us</title>
	<link rel="stylesheet" href="ccc_styles.css">
</head>
<body>
	<!-- Include header here -->
	<?php include "ccc_header.php"; ?>

	<section class="banner">
		<div class="container">
			<h2>Contact Us Today!</h2>
			<p class="lead">Questions about a holiday order? Send us a note.</p>
		</div>
	</section>

	<main class="container">
		<!-- Demo only: onsubmit stops the page from reloading since there is no form handler -->
		<form class="contact-form" onsubmit="return false;">
			<div class="field">
				<label for="cust_name">Please tell us your name:</label>
				<input type="text" id="cust_name" name="cust_name" placeholder="First and Last name" autofocus>
			</div>

			<div class="field">
				<label for="cust_email">What is your email?</label>
				<input type="email" id="cust_email" name="cust_email">
			</div>

			<input type="submit" name="submit" value="Submit Now!">
		</form>
	</main>

	<!-- Include footer here -->
	<?php include "ccc_footer.php"; ?>
</body>
</html>
