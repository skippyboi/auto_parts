<!doctype html>
<html lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<!-- Meta, title, CSS, favicons, etc. -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title><?php echo $this->layout->pagename; ?></title>
	
	<base href="<?php echo base_url(); ?>" />
	
	<!-- Bootstrap -->
    <link href="<?php echo base_url(); ?>vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="<?php echo base_url(); ?>vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <!-- NProgress -->
    <link href="<?php echo base_url(); ?>vendors/nprogress/nprogress.css" rel="stylesheet">
    <!-- iCheck -->
    <link href="<?php echo base_url(); ?>vendors/iCheck/skins/flat/green.css" rel="stylesheet">
	
    <!-- bootstrap-progressbar -->
    <link href="<?php echo base_url(); ?>vendors/bootstrap-progressbar/css/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet">
    <!-- JQVMap -->
    <link href="<?php echo base_url(); ?>vendors/jqvmap/dist/jqvmap.min.css" rel="stylesheet"/>
    <!-- bootstrap-daterangepicker -->
    <link href="<?php echo base_url(); ?>vendors/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
	
	<!-- FancyBox Style -->
	<link href="<?php echo base_url(); ?>vendors/fancybox/jquery.fancybox.css" rel="stylesheet" />
	
	<!-- select2 -->
    <link href="<?php echo site_url('vendors/select2-old/select2.css');?>" rel="stylesheet">

    <!-- datatables -->
    <link href="<?php echo site_url('vendors/datatables.net-bs/css/dataTables.bootstrap.min.css');?>" rel="stylesheet">
    <link href="<?php echo site_url('vendors/datatables.net-buttons-bs/css/buttons.bootstrap.min.css');?>" rel="stylesheet">
    <link href="<?php echo site_url('vendors/datatables.net-fixedheader-bs/css/fixedHeader.bootstrap.min.css');?>" rel="stylesheet">
    <link href="<?php echo site_url('vendors/datatables.net-responsive-bs/css/responsive.bootstrap.min.css');?>" rel="stylesheet">
    <link href="<?php echo site_url('vendors/datatables.net-scroller-bs/css/scroller.bootstrap.min.css');?>" rel="stylesheet">
    <!-- <link href="<?php echo site_url('vendors/dropzone/dist/dropzone.css');?>" rel="stylesheet"> -->
	
	<!-- JQUERY UI 1.12.1 Style -->
	<link href="<?php echo base_url(); ?>vendors/jquery-ui-1.12.1/jquery-ui.min.css" rel="stylesheet" />
	
    <!-- Custom Theme Style -->
    <link href="<?php echo base_url(); ?>build/css/custom.min.css" rel="stylesheet" />
	
	<!-- custom url -->
    <!--<script src="<?php echo base_url(); ?>build/js/constant-vars-js.js"></script>-->

    <script type="text/javascript" src="<?php echo base_url(); ?>vendors/jsqrcode-master/src/grid.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>vendors/jsqrcode-master/src/version.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>vendors/jsqrcode-master/src/detector.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>vendors/jsqrcode-master/src/formatinf.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>vendors/jsqrcode-master/src/errorlevel.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>vendors/jsqrcode-master/src/bitmat.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>vendors/jsqrcode-master/src/datablock.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>vendors/jsqrcode-master/src/bmparser.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>vendors/jsqrcode-master/src/datamask.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>vendors/jsqrcode-master/src/rsdecoder.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>vendors/jsqrcode-master/src/gf256poly.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>vendors/jsqrcode-master/src/gf256.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>vendors/jsqrcode-master/src/decoder.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>vendors/jsqrcode-master/src/qrcode.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>vendors/jsqrcode-master/src/findpat.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>vendors/jsqrcode-master/src/alignpat.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>vendors/jsqrcode-master/src/databr.js"></script>
   <!--  <script type="text/javascript" src="<?php echo base_url(); ?>vendors/dropzone/dist/dropzone.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>build/js/file_upload.js"></script> -->

    <script type="text/javascript">
        var base_url = '<?php echo base_url() . 'index.php/'; ?>';
        var site_url = '<?php echo base_url().'index.php/'; ?>';
    </script>
	
	<!-- custom -->
    <script src="<?php echo base_url(); ?>build/js/custom_made.js"></script>
    
</head>
<body class="nav-md">
    <div class="container body">
      	<div class="main_container">