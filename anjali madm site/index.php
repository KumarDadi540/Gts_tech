<?php

if(isset($_POST['btnSubmit']))

{

	

  $nameofcmpny=$_POST['name'];

			  $email=$_POST['email_Id'];

			  $nameofcontact=$_POST['contactname'];

			  $landlaneno=$_POST['landline'];

			  $phoneNumber=$_POST['phoneNumber'];

			  $position=$_POST['position'];

			  $address=$_POST['address'];

			  $description=$_POST['description'];

			  

			$mail_to="info@goldensuntechnology.com";

			  

			$subject="Client from ".$nameofcmpny;

			$headers="From: $email\r\n";

			$headers.="Reply-To: $mail_to \r\n";

			$headers.="Cc: lsrathore@goldensuntechnology.com \r\n";

		//	$headers.="Bcc: santoshkumar@goldensuntechnology.com \r\n";

			$headers.="Content-Type: text/html; charset=UTF-8\r\n";

			

			

			

			//$headers = "From:   $email\r\n";

			//$headers .= "Reply-To:   $email\r\n";

			//$headers .= "X-Mailer: PHP/".phpversion();

            //  $message= " $nameofcontact. $address.$phoneNumber.$description.$position.$landlaneno.$nameofcmpny";

			  

			  

			  

			  

	$message="<table style='border:2px solid orange; border-collapse: collapse;'>

			  <tr>

				<th style='border:2px solid orange; padding: 5px; border-collapse: collapse;text-align: left; '>Name of the Company/Business:</th>

				<td style='border:2px solid orange;padding: 5px; border-collapse: collapse;text-align: left; '>$nameofcmpny</td>

			  </tr>

			  <tr>

				<th style='border:2px solid orange;padding: 5px; border-collapse: collapse;text-align: left; '>E-Mail</th>

				<td style='border:2px solid orange;padding: 5px; border-collapse: collapse;text-align: left; '>$email</td>

			  </tr>

			  <tr>

				<th style='border:2px solid orange;padding: 5px; border-collapse: collapse;text-align: left; '>Name of contact person & Designation</th>

				<td style='border:2px solid orange;padding: 5px; border-collapse: collapse;text-align: left; '>$nameofcontact</td>

			  </tr>

			  <tr>

				<th style='border:2px solid orange;padding: 5px; border-collapse: collapse;text-align: left; '>Phone number (landline)</th>

				<td style='border:2px solid orange;padding: 5px; border-collapse: collapse;text-align: left; '> $landlaneno</td>

			  </tr><tr>

				<th style='border:2px solid orange;padding: 5px; border-collapse: collapse;text-align: left; '>Mobile No</th>

				<td style='border:2px solid orange;padding: 5px; border-collapse: collapse;text-align: left; '> $phoneNumber</td>

			  </tr>

			  <tr>

				<th style='border:2px solid orange;padding: 5px; border-collapse: collapse;text-align: left; '>service</th>

				<td style='border:2px solid orange;padding: 5px; border-collapse: collapse;text-align: left; '>$position</td>

			  </tr>

			  <tr>

				<th style='border:2px solid orange;padding: 5px; border-collapse: collapse;text-align: left; '>Address</th>

				<td style='border:2px solid orange;padding: 5px; border-collapse: collapse;text-align: left; '>$address</td>

			  </tr>

			  <tr>

				<th style='border:2px solid orange;padding: 5px; border-collapse: collapse;text-align: left; '>description of the proposed project</th>

				<td style='border:2px solid orange;padding: 5px; border-collapse: collapse;text-align: left; '>$description</td>

			  </tr>

			  

			</table>";

			  



			if (mail($mail_to, $subject, $message, $headers))



			{

				echo("hai");

			 

			}



			else



			{



				echo "fail";



			}

}

?>
<!doctype html>
<html class="no-js" lang="en">
<head>
  <!-- META DATA -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
   <!-- TITLE OF SITE -->
<title> Golden Sun Technology | Web Development | Mobile App | Digital Marketing | ERP | CRM | </title>
<meta name="description" content="Comprehensive Digital services in Designing and Developing Websites, Applications Development, e-Commerce, Branding, Digital Marketing, ERP and CRM."/>
<meta name="keywords" content=" web development company, website designing company, web design company, web designing companies in Hyderabad, seo companies in Hyderabad, best seo company, seo, seo services, e-commerce website design, best ecommerce websites, ecommerce solutions, erp system, enterprise resource planning, erp solutions, erp implementation, erp packages, 
content marketing agency, video production, video marketing, content marketing, b2b content marketing, app development, mobile app developers, application development,web app development, design apps, ios application development, digital marketing company, online marketing agency, digital marketing services, e commerce website design, content marketing agency, video production,
content marketing plan" >
  <!--font-family-->
  <link href="https://fonts.googleapis.com/css?family=Playfair+Display:400,400i,700,700i,900,900i" rel="stylesheet">

  <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900" rel="stylesheet">

  <link href="https://fonts.googleapis.com/css?family=Lato:100,300,400,700,900" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Raleway" />
	  <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Montserrat" />
 

  <!-- for title img -->
  <link rel="shortcut icon" type="image/icon" href="assets/images/logo/fav.png" />

  <!--font-awesome.min.css-->
  <link rel="stylesheet" href="assets/css/font-awesome.min.css">

  <!--linear icon css-->
  <link rel="stylesheet" href="https://cdn.linearicons.com/free/1.0.0/icon-font.min.css">

  <!--animate.css-->
  <link rel="stylesheet" href="assets/css/animate.css">

  <!--hover.css-->
  <link rel="stylesheet" href="assets/css/hover-min.css">

  <!--vedio player css-->
  <link rel="stylesheet" href="assets/css/magnific-popup.css">

  <!--owl.carousel.css-->
  <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
  <link href="assets/css/owl.theme.default.min.css" rel="stylesheet" />


  <!--bootstrap.min.css-->
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">

  <!-- bootsnav -->
  <link href="assets/css/bootsnav.css" rel="stylesheet" />

  <!--style.css-->
  <link rel="stylesheet" href="assets/css/style.css">

  <!--responsive.css-->
  <link rel="stylesheet" href="assets/css/responsive.css">

  <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

  <!--[if lt IE 9]>
			<script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
			<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
        <![endif]-->
		
<meta name="google-site-verification" content="Gt9EyfyGfCxAjZX3HT8u8DmXOIXsRYfe3TodAaR27Og" />
	
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-120566729-1"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());

gtag('config', 'UA-120566729-1');
</script>

<!-- Ends Global site tag (gtag.js) - Google Analytics-->		
</head>

<body>
  <!--header start-->
  <section id="home">


  </section>
  <!--/.header-->
  <!--header end-->

  <!--menu start-->
  <section id="menu">
    <div class="container-fulid">
      <div class="menubar">
        <nav class="navbar navbar-default">

          <!-- Brand and toggle get grouped for better mobile display -->
          <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
              <span class="sr-only">Toggle navigation</span>
              <span class="icon-bar"></span>
              <span class="icon-bar"></span>
              <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="javascript:void(0)" onclick="window.open('https://goldensuntechnology.com/','_self');" style="margin-left: 25px;">
              <img src="assets/images/logo/logo.png" alt="logo">
            </a>
          </div>
          <!--/.navbar-header -->

          <!-- Collect the nav links, forms, and other content for toggling -->
          <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
            <ul class="nav navbar-nav navbar-right">
              <li class="smooth-menu">
                <a href="#home">Home</a>
              </li>
			   <li class="smooth-menu"><a href="#about">
			  Our concept
			  </a>
			  </li>
              <li class="smooth-menu"><a href="#howWework">
			  How we work
			  </a>
			  </li>
              <li class="smooth-menu">
			  <a href="#service">
			  Services
			  </a>
			  </li>
              <li class="smooth-menu">
			  <a href="#clients">
			  Clients
			  </a>
			  </li>
			   <li class="smooth-menu">
			   <a href="javascript:void(0);" onclick="window.open('https://goldensuntechnology.com/careers.php','_self');">
			   Careers
			   </a>
			   </li>             
              <li class="smooth-menu"><a href="javascript:void(0);" onclick="window.open('https://blog.goldensuntechnology.com/','_blank');">Blog</a></li>
            <li class="smooth-menu">
			  <a href="#contact">
			  Contact
			  </a>
			  </li>
		   </ul>
            <!-- / ul -->
          </div>
          <!-- /.navbar-collapse -->
        </nav>
        <!--/nav -->
      </div>
      <!--/.menubar -->
    </div>
    <!-- /.container -->

  </section>
  <!--/#menu-->
  <!--menu end-->

  <!-- header-slider-area start -->
  <section class="header-slider-area">
    <div id="carousel-example-generic" class="carousel slide carousel-fade" data-ride="carousel">

      <!-- Indicators -->


      <!-- Wrapper for slides -->
      <div class="carousel-inner" role="listbox">
        <div class="item active">
          <div class="single-slide-item slide-1">
            <div class="container">
              <div class="row">
                <div class="col-sm-12">
                  <div class="single-slide-item-content">





                  </div>
                  <!-- /.single-slide-item-content-->
                </div>
                <!-- /.col-->
              </div>
              <!-- /.row-->
            </div>
            <!-- /.container-->
          </div>
          <!-- /.single-slide-item-->
        </div>
        <!-- /.item .active-->

      </div>
      <!-- /.carousel-inner-->


    </div>
    <!-- /.carousel-->

  </section>
  <!-- /.header-slider-area-->
  <!-- header-slider-area end -->

  <!--we-do start -->
  <section id="about" class="we-do">
    <div class="container-fulid">
      <div class="section-one">
        <div id="wedoPanel">
          <div class="row wrapper-two">
            <div class="col-md-offset-1 col-lg-4 col-md-4 col-sm-4 col-xs-12 bg-box">
			 <h4 style="text-transform:none;" class="title">The word "kaleidoscope" is made of Greek and English roots. The ending "scope" is English, but "kaleido" comes from two Greek roots. The word is a combination of the Greek words "kalos" meaning "beautiful," and "eidos" meaning "form."</h4><br/>
              <h4 style="text-transform:none;" class="title">With the unlimited canvas space we experiment with different ideas until we arrive at a unique solution. </h4>
              <br/>
			 <h4 style="text-transform:none;" class="title"> Our purpose is to do collaborative work where our process starts with learning what is best for the clients. Our approach is very simple - designing the message with originality.</h4><br>
              
            </div>
            <div class="col-md-offset-1 col-lg-5 col-md-5 col-sm-5 col-xs-12">
              <img src="./assets/images/banner2.png" alt="layer-two" class="banner">

            </div>
          </div>

        </div>

      </div>
	  <div class="container quote_titleDiv">
      <h4 style="text-transform:none;" class="title2"><b>Functional ideas achieve better results.</b></h4>
	  </div>
    </div>
    <!--/.container-->

  </section>
  <!--/.we-do-->
  <!--we-do end-->



  <!--how we work start-->
  <div id="howWework">
 
  <section class="service">
    <div class="service_container">

      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12  col-xs-12">
          <div class="col-lg-3 col-md-3 col-sm-3  col-xs-12">
           <!-- <a href="javascript:void(0)"> -->
              <div class="service_inner" id="service1">

                <h2 class="text-center"><b>Idea.</b></h2>
                <p class="text-center">There is no one way</p>

              </div>
          <!--  </a> -->
          </div>
          <div class="col-lg-3 col-md-3 col-sm-3  col-xs-12">
           <!-- <a href="javascript:void(0)"> -->
              <div class="service_inner" id="service2">

                <h2 class="text-center"><b>Concept.</b></h2>
                <p class="text-center">thats leads to the concept</p>

              </div>
             <!--  </a> -->
          </div>
          <div class="col-lg-3 col-md-3 col-sm-3  col-xs-12">
            <!-- <a href="javascript:void(0)"> -->
              <div class="service_inner" id="service3">

                <h2 class="text-center"><b>Design.</b></h2>
                <p class="text-center">which ends up in design</p>

              </div>
             <!--  </a> -->
          </div>
          <div class="col-lg-3 col-md-3 col-sm-3  col-xs-12">
           <!-- <a href="javascript:void(0)"> -->
              <div class="service_inner" id="service4">

                <h2 class="text-center"><b>Develop.</b></h2>
                <p class="text-center">and is ultimately developed.</p>

              </div>
             <!--  </a> -->
          </div>

        </div>

      </div>

      <br/>
    </div>
  </section>
  <!--/.service-->
  <!--service end-->
 <!--How we work start-->
  <div class="container wework_title">
    <h2>HOW WE WORK</h2>

  </div>
  
  <section class="statistics hidden-xs">
    <div class="container howwework_box">
      <div class="statistics-counter">
        <div class="col-md-4 col-sm-6">
          <div class="single-ststistics-box">

            <div class="statistics-content">

             <!-- <h2>Dextertiy</h2> -->
            </div>
            <!--/.statistics-content-->
          </div>
          <!--/.single-ststistics-box-->
        </div>
        <!--/.col-->
        <div class="col-md-4 col-sm-6 team_box">
          <div class="single-ststistics-box">

            <div class="statistics-content">

            <!--  <h2>Team</h2> -->
            </div>
            <!--/.statistics-content-->
          </div>
          <!--/.single-ststistics-box-->
        </div>
        <!--/.col-->
        <div class="col-md-4 col-sm-6 partnership_box">
          <div class="single-ststistics-box">

            <div class="statistics-content">

             <!-- <h2>Partnership</h2> -->
            </div>
            <!--/.statistics-content-->
          </div>
          <!--/.single-ststistics-box-->
        </div>
        <!--/.col-->

      </div>
      <!--/.statistics-counter-->
    </div>
    <!--/.container-->

  </section>
   <section class="mobile-service hidden-sm hidden-md hidden-lg">
    <div class="container howwework_box">
      <div class="statistics-counter">
        <div class="col-md-4 col-sm-6">
          <div class="single-ststistics-box">

            <div class="statistics-content">

             <!-- <h2>Dextertiy</h2> -->
            </div>
            <!--/.statistics-content-->
          </div>
          <!--/.single-ststistics-box-->
        </div>
        <!--/.col-->
        <div class="col-md-4 col-sm-6 team_box">
          <div class="single-ststistics-box">

            <div class="statistics-content">

            <!--  <h2>Team</h2> -->
            </div>
            <!--/.statistics-content-->
          </div>
          <!--/.single-ststistics-box-->
        </div>
        <!--/.col-->
        <div class="col-md-4 col-sm-6 partnership_box">
          <div class="single-ststistics-box">

            <div class="statistics-content">

             <!-- <h2>Partnership</h2> -->
            </div>
            <!--/.statistics-content-->
          </div>
          <!--/.single-ststistics-box-->
        </div>
        <!--/.col-->

      </div>
      <!--/.statistics-counter-->
    </div>
    <!--/.container-->

  </section>
 <!--/.how we work-->
  </div>
  <!-- Services Start -->
  <div class="container wework_title" id="service">
    <h2>SERVICES</h2>

  </div>
  <section class="service_panel">
    <div>

      <div id="main_area">
        <!-- Slider -->
        <div class="row">
          <div class="col-xs-12" id="slider">
            <!-- Top part of the slider -->
            <div class="row">
              <div class="col-sm-12" id="carousel-bounding-box">
                <div class="carousel slide" id="myCarousel">
                  <!-- Carousel items -->
                  <div class="carousel-inner">
                    <div class="active item image_container" data-slide-number="0">
                      <img src="./assets/images/erp.png" alt="slide-one" class="banner">
					    <button type="button"  class="view_btn btn btn-default btn-sm" onclick="scroll_to_div('contact')">REQUEST FOR PROPOSAL</button>
					  </div>

                    <div class="item image_container" data-slide-number="1">
                      <img src="./assets/images/branding.png" alt="slide-one" class="banner">
					  <button type="button"  class="view_btn btn btn-default btn-sm" onclick="scroll_to_div('contact')">REQUEST FOR PROPOSAL</button>
					  </div>

                    <div class="item image_container" data-slide-number="2">
                      <img src="./assets/images/content.png" alt="slide-one" class="banner">
					  <button type="button"  class="view_btn btn btn-default btn-sm" onclick="scroll_to_div('contact')">REQUEST FOR PROPOSAL</button>
					  </div>

                    <div class="item image_container" data-slide-number="3">
                      <img src="./assets/images/mobileapp.png" alt="slide-one" class="banner">
					   <button type="button"  class="view_btn btn btn-default btn-sm" onclick="scroll_to_div('contact')">REQUEST FOR PROPOSAL</button>
					  </div>

                    <div class="item image_container" data-slide-number="4">
                      <img src="./assets/images/dm.png" alt="slide-one" class="banner">
					  <button type="button"  class="view_btn btn btn-default btn-sm" onclick="scroll_to_div('contact')">REQUEST FOR PROPOSAL</button>
					  </div>


                  </div>
                  <!-- Carousel nav -->
                  <a class="left carousel-control" href="#myCarousel" role="button" data-slide="prev">
                    <span class="glyphicon glyphicon-chevron-left"></span>
                  </a>
                  <a class="right carousel-control" href="#myCarousel" role="button" data-slide="next">
                    <span class="glyphicon glyphicon-chevron-right"></span>
                  </a>
                </div>
              </div>


            </div>
          </div>
        </div>
        <!--/Slider-->
        <div class="container">
          <div class="row hidden-xs" id="slider-thumbs">
            <!-- Bottom switcher of slider -->
            <div class="col-md-offset-3 col-md-9">
              <ul class="hide-bullets">
                <li class="col-sm-2">
                  <a class="thumbnail" id="carousel-selector-0">
				  <img src="./assets/images/erp1.png">				 
				  </a>
				  <p>ERP | CRM | eCommerce & Websites</p>
                </li>

                <li class="col-sm-2">
                  <a class="thumbnail" id="carousel-selector-1"><img src="./assets/images/branding1.png"></a>
				  <p>Branding </p>
                </li>

                <li class="col-sm-2">
                  <a class="thumbnail" id="carousel-selector-2"><img src="./assets/images/content1.png"></a>
				  <p>Content Production</p>
                </li>

                <li class="col-sm-2">
                  <a class="thumbnail" id="carousel-selector-3"><img src="./assets/images/mobileapp1.png"></a>
				  <p>App development</p>
                </li>

               <li class="col-sm-2">
                <a class="thumbnail" id="carousel-selector-4"><img src="./assets/images/dm1.png"></a>
				<p>Digital Marketing</p>
              </li>


              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>

  </section>

  
  <section id="clients">
  <!--clients start-->
  
          <div class="container clients">
		  <div class="wework_title" >
    <h2>CLIENTS</h2>

  </div>
          <div class="row">
            <!-- Bottom switcher of slider -->
            <div class="col-md-offset-1 col-md-11">
              <ul class="">
                <li class="col-sm-3">
                   <a href="#" STYLE="margin-top: 5px;">
              <img src="assets/images/client/smt.png" alt="brand-image" style="width:170px;"/>
            </a>
				
                </li>

                <li class="col-sm-3">
                     <a href="#">
              <img src="assets/images/client/powertex.png" alt="brand-image" />
            </a>
                </li>

                <li class="col-sm-3">
                <a href="#">
              <img src="assets/images/client/mpt.png" alt="brand-image" />
            </a>
                </li>
				<li class="col-sm-3">
                <a href="#" class="pb_image" id="pb_Image">
              <img src="assets/images/client/pb-logo.png" alt="brand-image" />
            </a>
                </li>
               
              </ul>
            </div>
          </div>
        </div>
</section>
  



  <!--contact start-->
  <div id="contact">
   <div class="container wework_title">
    <h2>CONTACT</h2>
  </div>
    <section class="contact">          
      <div class="container">
	  <h3>Come! Let’s work on the best together!</h3>
        <div class="test panel-widget-style" style="text-align: left;">
          <h3 class="widget-title text-center" style="margin-top: 64px;"></h3>
          <div class="row">
		    <div class="col-sm-12">
            <div class="panel panel-default">
              <!-- panel-body -->
              <div class="panel-body">
                <!-- form -->

                <form  name="rfp-form" role="form" action="" method="post">

                  <div class="row">

                    <div class="col-sm-4">
                      <div class="form-group col-sm-12">
                        <label class="control-label"><span class="glyphicon glyphicon-asterisk required-error"></span>Name of the Company/Business</label>
                        <input class="form-control alphabets nameval" required="required" id="name" name="name" placeholder="Enter Name" type="text"> <span class="error_Msg" id="spnname">Enter Name of the Company/Business</span>
                      </div>
                      <div class="form-group col-sm-12">
                        <label class="control-label"><span class="glyphicon glyphicon-asterisk required-error"></span>E-Mail</label>
                        <input class="form-control email_Id" id="email_Id" required="required" name="email_Id" placeholder="abc@abcde.com" type="email"> <span class="error_Msg" id="spnemail_Id">Enter E-mail ID</span>
                      </div>
                      <div class="form-group col-sm-12">
                        <label class="control-label"><span class="glyphicon glyphicon-asterisk required-error"></span>Name of contact person & Designation</label>
                        <input class="form-control alphabets nameval" required="required" id="contactname" name="contactname" placeholder="Enter Name" type="text"> <span class="error_Msg" id="spncontactName">Enter Name of of contact person & Designation</span>
                      </div>
                      <div class="form-group col-sm-12">
                        <label class="control-label">Phone number (landline)</label>
                        <input class="form-control landline" id="landline" name="landline" placeholder="Phone number (landline)" type="text" maxlength="18"> 
						<span class="error_Msg" id="spnlandline">Enter Phone number </span>
                      </div>
                      <div class="form-group col-sm-12">
                        <label class="control-label"><span class="glyphicon glyphicon-asterisk required-error"></span>Mobile No</label>
                        <input class="form-control phoneNumber" id="phoneNumber" required="required" name="phoneNumber" placeholder="Mobile No" type="text"> 
						<span class="error_Msg" id="spnphoneNumber">Enter Mobile No</span>
                      </div>
					  <div class="form-group col-sm-12">
                        <label class="control-label"><span class="glyphicon glyphicon-asterisk required-error"></span>Please choose the service you are looking for </label>                    
                        <select class="form-control position" required="required" id="position" name="position" required="required">
                          <option value="">
                            Select Service
                          </option>
                          <option value="Branding">
                           Branding 
                          </option>
                          <option value="Branding & Marketing Support - Offline only">
                           Branding & Marketing Support - Offline only
                          </option>
                          <option value="Branding & Marketing Support - Online only">
                           Branding & Marketing Support - Online only
                          </option>
                          <option value="Branding & Marketing Support - Both offline and online">
                            Branding & Marketing Support - Both offline and online
                          </option>
						 <option value="CMS">
                          CMS
                          </option>
                          <option value="Creative Services – Print only">
                            Creative Services – Print only
                          </option>
                          <option value="Creative Services – Digital Marketing">
                            Creative Services – Digital Marketing
                          </option>
                          <option value="Creative Services – Both Print and Social Media">
                            Creative Services – Both Print and Social Media
                          </option>
                          <option value="Digital Marketing ">
                            Digital Marketing 
                          </option>
						    <option value="Ecommerce Portal">
                           Ecommerce Portal
                          </option>
						  <option value="Ecommerce Portal + Mobile application ">
                            Ecommerce Portal + Mobile apps
                          </option>
                          <option value="ERP">
                           ERP
                          </option>
						   <option value="Mobile application">
                           Mobile apps Development
                          </option>
						   <option value="Website">
                           Website Development
                          </option>
                          <option value="Website + Digital Marketing">
                           Website + Digital Marketing
                          </option>                                                                           						
                        </select> 
						<span class="error_Msg" id="spnposition">Select Position</span>
                      </div>					 
                      <div class="form-group col-sm-12">
                        <label class="control-label"><span class="glyphicon glyphicon-asterisk required-error"></span>Address</label>
                         <textarea id="address" class="address form-control"  name="address" rows=3 maxlength="250" required="required"></textarea>                     
                        <span class="error_Msg" id="spnaddress">Enter Address</span>
                      </diV>
                      <div class="form-group col-sm-12">
                        <label class="control-label"><span class="glyphicon glyphicon-asterisk required-error"></span>A brief description of the proposed project (Max. 250 words)</label>
                        <textarea id="descript" class="description form-control"  name="description" rows=3 maxlength="250" required="required"></textarea>                      
                        <span class="error_Msg" id="spndescript">Enter project description</span>
                      </div>
					  <div class="col-sm-12">
                    <div class="form-group col-sm-offset-3 col-sm-3">
                      <button class="gst-button sendBtn gst-button btn btn-default" id="btnSubmit" name="btnSubmit" type="submit">Submit &nbsp;&nbsp;<span class="glyphicon glyphicon-send"></span></button>
                    </div>

					</div>
                    </div>             
                     <div class="col-sm-7 col-sm-offset-1 map_box">
							<div class="row">
							  <div class="map">
								<figure>
								  <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3806.232424362803!2d78.361021914732!3d17.448586205630154!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bcb93c0c18e6139%3A0x8c2dec464310a408!2sGolden+Sun+Technology+Pvt+Ltd!5e0!3m2!1sen!2sin!4v1488785796466"
								  width="100%" height="350" frameborder="0" style="border:0" allowfullscreen></iframe>
								</figure>
							  </div>
							</div>
                    </div>
			
					

                  </div>





                </form>


                <!-- /form -->

              </div>

              <!-- /modal-body -->

            </div>
			</div>
          </div>
        </div>
      </div>
    </section>
  </div>
  <!--/.contact-->


  <!-- footer-copyright start -->
  <footer class="footer-copyright fixed-bottom">
    <!-- /services -->

    <div class="container">
      <div class="image-container">
        <img src="assets/images/logo/gstlogo-bottom.png" alt="logo" />
        <p class="text-center Copyright">Copyright © 2018 - All rights reserved by Golden Sun Technology </p>
      </div>
      <div id="scroll-Top">
        <i class="fa fa-angle-double-up return-to-top" id="scroll-top" data-toggle="tooltip" data-placement="top" title="" data-original-title="Back to Top" aria-hidden="true"></i>
      </div>
      <!--/.scroll-Top-->
    </div>

    <!-- /.container-->

  </footer>
  <!-- /.footer-copyright-->
  <!-- footer-copyright end -->

<script>

function fun1()
{
$("#service1").addClass("test123");
$("#service2").removeClass("test123");
$("#service3").removeClass("test123");
$("#service4").removeClass("test123");
//alert("first");
setInterval(fun2,5000);
}

function fun2()
{
	$("#service2").addClass("test123");
	$("#service1").removeClass("test123");
	$("#service3").removeClass("test123");
	$("#service4").removeClass("test123");
	//alert("second");
	setInterval(fun3,5000);
}

function fun3()
{
	//alert("third");
	$("#service3").addClass("test123");
	$("#service1").removeClass("test123");
	$("#service2").removeClass("test123");
	$("#service4").removeClass("test123");
	setInterval(fun4,5000);
}

function fun4()
{
	//alert("four");
	$("#service4").addClass("test123");
	$("#service1").removeClass("test123");
	$("#service2").removeClass("test123");
	$("#service3").removeClass("test123");
	
	setInterval(fun1,5000);
}
</script>

  <!-- jaquery link -->

  <script src="assets/js/jquery.js"></script>
  <!-- Include all compiled plugins (below), or include individual files as needed -->

  <!--modernizr.min.js-->
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/modernizr/2.8.3/modernizr.min.js"></script>


  <!--bootstrap.min.js-->
  <script type="text/javascript" src="assets/js/bootstrap.min.js"></script>

  <!-- bootsnav js -->
  <script src="assets/js/bootsnav.js"></script>

  <!-- for manu -->
  <script src="assets/js/jquery.hc-sticky.min.js" type="text/javascript"></script>


  <!-- vedio player js -->
  <script src="assets/js/jquery.magnific-popup.min.js"></script>


  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>

  <!-- isotope js -->
  <!-- <script src="assets/js/masonry.min.js"></script>
		<script src="assets/js/isotop-custom.js"></script> -->

  <!--owl.carousel.js-->
  <script type="text/javascript" src="assets/js/owl.carousel.min.js"></script>

  <!-- counter js -->
  <script src="assets/js/jquery.counterup.min.js"></script>
  <script src="assets/js/waypoints.min.js"></script>

  <!--Custom JS-->
  <script type="text/javascript" src="assets/js/jak-menusearch.js"></script>
  <script type="text/javascript" src="assets/js/custom.js"></script>

  <script>
  var index = 0;
		var total = $(".service_inner").length;
		function listChangeEvents(){
			$(".service_inner").removeClass("bg_image");
		  $(".service_inner").eq(index).addClass("bg_image"); 
		  index = (index+1) % total;
		}
			
		setInterval(function(){ listChangeEvents(); }, 3000);
  
  function scroll_to_div(div_id)
{
	$('html,body').animate(
	{
        scrollTop: $("#"+div_id).offset().top
	},
    'slow');
}
    $(document).ready(function() {
$(".navbar-nav li a").click(function (event) {
// check if window is small enough so dropdown is created
var toggle = $(".navbar-toggle").is(":visible");
if (toggle) {
$(".navbar-collapse").collapse('hide');
}
});
      $('#myCarousel').carousel({
       interval: false
      });

      $('#carousel-text').html($('#slide-content-0').html());

      //Handles the carousel thumbnails
      $('[id^=carousel-selector-]').click(function() {
        var id = this.id.substr(this.id.lastIndexOf("-") + 1);
        var id = parseInt(id);
        $('#myCarousel').carousel(id);
      });


      // When the carousel slides, auto update the text
      $('#myCarousel').on('slid.bs.carousel', function(e) {
        var id = $('.item.active').data('slide-number');
        $('#carousel-text').html($('#slide-content-' + id).html());
      });
      $("a[href^='#']").click(function(e) {
        e.preventDefault();

        var position = $($(this).attr("href")).offset().top;

        /* $("body, html").animate({
           scrollTop: position
         }, 1000); */
      });

      /* $('a[href^="#"]').click(function() {
              var target = $(this.hash);
              target = target.length ? target : $('[name=' + this.hash.substr(1) +']');
              if (target.length) {
                  $('html,body').animate({
                    scrollTop: target.offset().top
                  }, 1000);
                  return false;
              }
          }); */

    });
  </script>
</body>

</html>