<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<!-- Tell the browser to be responsive to screen width -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="">
	<meta name="author" content="">
	<!-- Favicon icon -->
	<link rel="icon" type="image/png" sizes="16x16" href="<?= base_url();?>assets/images/logo-light-icon.png">
	<title> app - SPPD</title>
	<!-- Bootstrap Core CSS -->
	<link href="<?= base_url();?>assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
	<!-- morris CSS -->
	<link href="<?= base_url();?>assets/plugins/morrisjs/morris.css" rel="stylesheet">
	<!-- Custom CSS -->
	<link href="<?= base_url();?>assets/css/style.css" rel="stylesheet">
	<link href="<?= base_url();?>assets/css/customsss.css" rel="stylesheet">

	<!-- You can change the theme colors from here -->
	<link href="<?= base_url();?>assets/css/colors/megna.css" id="theme" rel="stylesheet"> 
	<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
	<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->
<!-- jquery -->
<script src="<?php echo base_url();?>assets/js/jquery.min.js"></script>
<script src="<?php echo base_url();?>assets/js/jquery-1.9.1.min.js"></script>
<!-- knockout -->
<script src="<?php echo base_url();?>assets/knockout/knockout-3.1.0.js"></script>
<script src="<?php echo base_url();?>assets/knockout/knockout.mapping-latest.js"></script>
<script src="<?php echo base_url();?>assets/knockout/knockout-file-bindings.js"></script>
<link href="<?php echo base_url();?>assets/knockout/knockout-file-bindings.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

<!-- alert -->
<link href="<?= base_url(); ?>assets/alert/sweetalert.css" rel="stylesheet" type="text/css">
<script src="<?= base_url(); ?>assets/alert/sweetalert.min.js"></script>

<!-- token input -->
<link href="<?= base_url();?>assets/token_input/token-input.css" rel="stylesheet">
<link href="<?= base_url();?>assets/token_input/token-input-facebook.css" rel="stylesheet">
<script src="<?= base_url();?>assets/token_input/jquery.tokeninput.js"></script>

<script src="<?= base_url();?>assets/plugins/bootstrap/js/popper.min.js"></script>

<script>
	var model = {
		Processing: ko.observable(true),
		CheckId: ko.observable(false),
	}
</script>

</head>

<body class="fix-header fix-sidebar card-no-border">
	<!-- ============================================================== -->
	<!-- Preloader - style you can find in spinners.css -->
	<!-- ============================================================== -->
	<div class="preloader">
		<svg class="circular" viewBox="25 25 50 50">
			<circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10" /> </svg>
		</div>
		<!-- ============================================================== -->
		<!-- Main wrapper - style you can find in pages.scss -->
		<!-- ============================================================== -->
		<div id="main-wrapper">
