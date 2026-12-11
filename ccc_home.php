<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Coast City Computers</title>
	<link rel="stylesheet" href="ccc_styles.css">
</head>
<body>
	<!-- Include header here -->
	<?php include "ccc_header.php"; ?>

	<section class="banner banner-sale">
		<div class="container">
			<h1 class="store-sign">Coast City Computers</h1>
			<h2>Holiday Sale 2026</h2>
			<p class="lead">Holiday prices on laptops, printers, monitors, and memory.</p>
		</div>
	</section>

	<main class="container">
		<ul class="sale-list">
			<li>
				<span class="item-icon" aria-hidden="true">
					<!-- Laptop -->
					<svg viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="11" rx="1"/><path d="M2 19h20"/></svg>
				</span>
				<span class="item-name">Alienware 16 Aurora Laptop</span>
				<strong class="item-price">$1,399.99</strong>
			</li>
			<li>
				<span class="item-icon" aria-hidden="true">
					<!-- Printer -->
					<svg viewBox="0 0 24 24"><path d="M7 9V4h10v5"/><rect x="4" y="9" width="16" height="8" rx="1"/><rect x="7" y="14" width="10" height="6"/></svg>
				</span>
				<span class="item-name">HP OfficeJet Pro Color Printer</span>
				<strong class="item-price">$150.00</strong>
			</li>
			<li>
				<span class="item-icon" aria-hidden="true">
					<!-- Monitor -->
					<svg viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="13" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
				</span>
				<span class="item-name">Samsung 27 inch Curved Monitor</span>
				<strong class="item-price">$119.99</strong>
			</li>
			<li>
				<span class="item-icon" aria-hidden="true">
					<!-- Memory (RAM) -->
					<svg viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="9" rx="1"/><path d="M6 16v3M10 16v3M14 16v3M18 16v3M6 10.5h2M11 10.5h2M16 10.5h2"/></svg>
				</span>
				<span class="item-name">Corsair Vengeance DDR5 32GB RAM</span>
				<strong class="item-price">$455.00</strong>
			</li>
		</ul>
	</main>

	<!-- Include footer here -->
	<?php include "ccc_footer.php"; ?>
</body>
</html>
