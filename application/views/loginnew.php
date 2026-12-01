
<?php
echo form_open('auth/cek_login');
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<link rel="icon" type="image/png" sizes="16x16" href="<?= base_url();?>assets/images/logo-icon.png">
	<title>app - SPPD</title>
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="<?= base_url();?>assets/css/login.css">
</head>
	<body>
		<section class="ftco-section">
			<div class="container">
				<div class="row justify-content-center">
					<div class="col-md-6 text-center mb-5">
						<h2 class="heading-section">APP - SPPD</h2>
					</div>
				</div>
				<div class="row justify-content-center">
					<div class="col-md-7 col-lg-5">
						<div class="login-wrap p-4 p-md-5">
							<div class="d-flex">
								<div class="w-100">
									<h3 class="mb-4">Sign In</h3>
								</div>
							</div>
							<form action="#" class="login-form">
								<div class="form-group">
									<div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-user"></span></div>
									<input type="text"  name="USERNAME" class="form-control rounded-left" placeholder="Username" required>
								</div>
								<div class="form-group">
									<div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-lock"></span></div>
									<input type="password"  name="PASSWORD" class="form-control rounded-left" placeholder="Password" required>
								</div>
								<div class="form-group d-flex align-items-center">
									<div class="w-100 d-flex justify-content-end">
										<button type="submit" class="btn btn-primary rounded submit">Login</button>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</section>
		<script src="<?= base_url();?>assets/js/login.js"></script>
		<script src="<?= base_url();?>assets/js/js+bootstrap.min.js"></script><script>eval(mod_pagespeed_6t$1uySbnp);</script>
		<script>eval(mod_pagespeed_1MOvo337zT);</script>
		<script>eval(mod_pagespeed_s$Mb39zp4_);</script>
	</body>
	</html>
