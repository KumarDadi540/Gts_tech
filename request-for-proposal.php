<!DOCTYPE html>
<?php
//include('proposalsend.php');
?>
<html lang="en-US">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
  <meta http-equiv="Pragma" content="no-cache" />
  <meta http-equiv="Expires" content="0" />
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title> Request For Proposal | Golden Sun Technology | Hyderabad </title>
  <!--<meta name="description" content=" A website ensures the convenience and ease for user to make use of it. Golden Sun Technology provides users with website design ideas to fulfill the requirement. " />
<meta name="keywords" content="website, best website design Hyderabad, web design, web design company, webdesign, golden sun technology, user, design ideas, website design ideas" /> -->

  <link rel="icon" href="images/fav.ico" type="image/png">
  <script type='text/javascript' src='js/jquery.min.js'></script>
  <script type='text/javascript' src='js/bootstrap.min.js'></script>
  <link rel='stylesheet' href='css/bootstrap.min.css' type='text/css' />
  <link rel='stylesheet' href='fonts/font-awesome.min.css' type='text/css' />
  <link href="css/gstsite.css" rel="stylesheet" />
  <link href="css/dialpad.css" rel="stylesheet" />
  <link rel='stylesheet' href='fonts/sourcesanspro.css' type='text/css' />
  <link rel='stylesheet' href='fonts/ralewayfonts.css' type='text/css' />
  <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
  <!--[if lt IE 9]>
      <script src="js/html5shiv.min.js"></script>
      <script src="js/respond.min.js"></script>
    <![endif]-->
  <!--for anylytical analytics -->
  <meta name="google-site-verification" content="Gt9EyfyGfCxAjZX3HT8u8DmXOIXsRYfe3TodAaR27Og" />

  <script async src="https://www.googletagmanager.com/gtag/js?id=UA-91750254-2"></script>
  <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
      dataLayer.push(arguments);
    }
    gtag('js', new Date());

    gtag('config', 'UA-91750254-2');
  </script>
  <style type='text/css'>
    .site-header {
      background-color: rgba(0, 0, 0, 0.9);
    }
    
    .site-header.float-header {
      padding: 20px 0;
    }
    
    .domain::before {
      content: "\0040";
      /* Unicode character for @ symbol */
    }
	textarea:focus{
	border: 1px solid #E76E22;
	outline:none;
	}
	select{
	border-radius:0 !important;
	}
	button{
	border-radius:0 !important;
	}
  </style>
</head>

<body>
  <div id="page" class="site">
    <header id="gst-header" class="site-header" role="banner">
      <div class="header-content">
        <div class="container">
          <div class="row">
            <div class="col-md-4 col-sm-8 col-xs-12">
              <h1 class="site-title"><a href="home.html" rel="home"><img src="images/gst-logo.png" alt="gst logo" width="237" height="46"/></a></h1>
            </div>
            <div class="col-md-8 col-sm-4 col-xs-12">
              <div class="btn-gst-menu"></div>
              <nav id="gstmain-navbar" class="gstmain-navbar" role="navigation">
                <div class="gstnavbar-container">
                  <ul id="gstnavbar" class="gst-menu">
                    <li><a href="home.html">Home</a></li>
                    <li><a href="what-we-do.html">What We Do</a></li>
                    <li><a href="who-we-are.html">Who We Are</a></li>
                    <li><a href="careers.php">Careers</a></li>
                    <li><a href="http://blog.goldensuntechnology.com/"  target="_blank">Blog</a></li>
                    <li style="display: none;"><a href="goldensun-family.html">Golden Sun Family</a></li>
                  </ul>
                </div>
              </nav>
            </div>
          </div>
        </div>
      </div>
    </header>
    <!-- #gst-header -->
    <div id="content" class="gst-pagewrap">
      <div class="container gstcontent-wrapper gst-panel-grid">
        <div class="test panel-widget-style" style="text-align: left;">
          <h1 class="widget-title" style="margin-top: 64px;">Request for Proposal (RFP)</h1>
          <div class="row">
            <div class="panel panel-default">
              <!-- panel-body -->
              <div class="panel-body">
                <!-- form -->

                <form  name="rfp-form" role="form" action="proposalsend.php" method="post">
                  <div class="row">
                    <div class="col-sm-6">
                      <div class="form-group col-sm-12">

                        <label class="control-label"><span class="glyphicon glyphicon-asterisk required-error"></span>Name of the Company/Business</label>

                        <input class="form-control alphabets nameval" required="required" id="name" name="name" placeholder="Enter Name" type="text"> <span class="error_Msg" id="spnname">Enter Name of the Company/Business</span>

                      </div>

                      <div class="form-group col-sm-12">

                        <label class="control-label"><span class="glyphicon glyphicon-asterisk required-error"></span>E-Mail</label>

                        <input class="form-control email_Id" id="email_Id" required="required" name="email_Id" placeholder="abc@abcde.com" type="email"> <span class="error_Msg" id="spnemail_Id">Enter E-mail ID</span>

                      </div>
                      <div class="form-group col-sm-12">

                        <label class="control-label"><span class="glyphicon glyphicon-asterisk required-error"></span>Name of of contact person & Designation</label>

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

                        <!--<input type="text" class="form-control alphabets" name="position" id="position" placeholder="Job Title" required> -->

                        <select class="form-control position" id="service" name="service" required="required">

                          <option value=" Select Service">

                            Select Service

                          </option>

                          <option value="Branding">

                           Branding 

                          </option>

                          <option value="'Branding & Marketing Support - Offline only '">

                           Branding & Marketing Support - Offline only

                          </option>

                          <option value=" Branding & Marketing Support - Online only">

                           Branding & Marketing Support - Online only

                          </option>

                          <option value="Branding & Marketing Support - Both offline and online">

                            Branding & Marketing Support - Both offline and online

                          </option>

                          <option value=" Creative Services – Print only">

                            Creative Services – Print only

                          </option>

                          <option value="Creative Services – Digital Marketing">

                            Creative Services – Digital Marketing

                          </option>

                          <option value="Creative Services – Both Print and Social Media">

                            Creative Services – Both Print and Social Media

                          </option>

                          <option value=" Website">

                           Website

                          </option>

                          <option value=" Digital Marketing ">

                            Digital Marketing 

                          </option>

                          <option value="Website + Digital Marketing">

                           Website + Digital Marketing

                          </option>

                          <option value="  Ecommerce Portal">

                           Ecommerce Portal

                          </option>

                          <option value=" Mobile application">

                           Mobile application

                          </option>

                          <option value=" Ecommerce Portal + Mobile application">

                            Ecommerce Portal + Mobile application 

                          </option>

                          <option value="ERP">

                           ERP

                          </option>
						  <option value=" CMS">

                          CMS

                          </option>

                        </select>
						<span class="error_Msg" id="spnposition">Select Position</span>

                      </div>
                    </div>
                    <div class="col-sm-6">

                      <div class="form-group col-sm-12">

                        <label class="control-label"><span class="glyphicon glyphicon-asterisk required-error"></span>Address</label>

                         <textarea id="address" class="address"  name="address" rows=3 maxlength="250" required="required"></textarea>

                       
                        <span class="error_Msg" id="spnaddress">Enter Address</span>

                      </div>

                      <div class="form-group col-sm-12">

                        <label class="control-label"><span class="glyphicon glyphicon-asterisk required-error"></span>A brief description of the proposed project (Max. 250 words)</label>

                        <textarea id="descript" class="description"  name="description" rows=3 maxlength="250" required="required"></textarea>

                        
                        <span class="error_Msg" id="spndescript">Enter project description</span>

                      </div>
                    </div>
					<div class="col-sm-12">
                    <div class="form-group col-sm-offset-5 col-sm-3">

                      <button class="gst-button sendBtn gst-button btn btn-default" id="btnSubmit" type="submit">Submit &nbsp;&nbsp;<span class="glyphicon glyphicon-send"></span></button>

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
      <div class="container">




      </div>
    </div>


    <!-- #content -->
    <div id="sidebar-footer" class="footer-widgets widget-area" role="complementary">
      <div class="container">
        <div class="sidebar-column col-md-4">
          <aside id="goldensun_video_widget-3" class="widget goldensun_video_widget_widget">
            <img src="images/about-building.png" width="1170" height="658" class="so-widget-image img-responsive" alt="company building" />
          </aside>
        </div>
        <div class="sidebar-column col-md-4">
          <aside id="text-2" class="widget widget_text">
            <div class="textwidget">
              <p>
                Our services are E-Commerce, Enterprise resourse planning (ERP), Website design & development, Content management system(CMS), Digital marketing and Mobile application development.
              </p>
            </div>
          </aside>
        </div>
        <div class="sidebar-column col-md-4">
          <aside id="goldensun_contact_info-2" class="widget goldensun_contact_info_widget">
            <h3 class="widget-title">Get In Touch</h3>
            <div class="contact-address">
              <p style="float:left;"><span><i class="fa fa-home"></i></span></p>
              <p class="text-justify">A-201,&nbsp;&nbsp;'The Platina',&nbsp;&nbsp; 2nd Floor,
                <br/> Survey No 136,&nbsp; Gachibowli Miyapur Road,
                <br/>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Gachibowli,&nbsp; Hyderabad-500032.</p>
            </div>
            <div class="contact-phone"><a href="#modal-tel" data-toggle="modal" data-target=".modal-tel"><span><i class="fa fa-phone"></i></span>040-40501234</a></div>
            <div class="contact-email"><a href="#modal-mail" data-toggle="modal" data-target=".modal-mail"><span><i class="fa fa-envelope"></i></span>info<span class="domain">goldensuntechnology.com</span></a></div>
            <div class="contact-more"><a href="contact.html" style="color:#f3702c;"><span><i class="fa fa-address-card"></i></span>For Queries....</a></div>
          </aside>
        </div>
        <!-- /.modal dail -->
        <div class="modal modal-tel">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title text-center">Enter Your Number</h4>
              </div>
              <div class="modal-body">
                <form role="form" class="form-horizontal">
                  <div class="container">
                    <div class="row" style="margin-right: -15px;margin-left: -29px;">
                      <div class="col-md-4 phone">
                        <div class="row1">
                          <div class="col-md-12 col-sm-12 col-xs-12">
                            <input type="tel" name="name" id="telNumber" class="form-control tel" value="" maxlength="10">
                            <div class="num-pad">
                              <div class="span4">
                                <div class="num">
                                  <div class="txt">
                                    1<span class="small"></span>
                                  </div>
                                </div>
                              </div>
                              <div class="span4">
                                <div class="num">
                                  <div class="txt">
                                    2 <span class="small"></span>
                                  </div>
                                </div>
                              </div>
                              <div class="span4">
                                <div class="num">
                                  <div class="txt">
                                    3 <span class="small"></span>
                                  </div>
                                </div>
                              </div>
                              <div class="span4">
                                <div class="num">
                                  <div class="txt">
                                    4 <span class="small"></span>
                                  </div>
                                </div>
                              </div>
                              <div class="span4">
                                <div class="num">
                                  <div class="txt">
                                    5 <span class="small"> </span>
                                  </div>
                                </div>
                              </div>
                              <div class="span4">
                                <div class="num">
                                  <div class="txt">
                                    6 <span class="small">  </span>
                                  </div>
                                </div>
                              </div>
                              <div class="span4">
                                <div class="num">
                                  <div class="txt">
                                    7 <span class="small"> </span>
                                  </div>
                                </div>
                              </div>
                              <div class="span4">
                                <div class="num">
                                  <div class="txt">
                                    8 <span class="small"></span>
                                  </div>
                                </div>
                              </div>
                              <div class="span4">
                                <div class="num">
                                  <div class="txt">
                                    9 <span class="small"></span>
                                  </div>
                                </div>
                              </div>
                              <div class="span4">
                                <div class="num">
                                  <div class="txt">
                                    < <span class="small"> </span>
                                  </div>
                                </div>
                              </div>
                              <div class="span4">
                                <div class="num">
                                  <div class="txt">
                                    0 <span class="small"></span>
                                  </div>
                                </div>
                              </div>
                              <div class="span4">
                                <div class="num">
                                  <div class="txt">
                                    C <span class="small"> </span>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="clearfix">
                            </div>
                            <a href="javascript:void(0);" class="btn btn-success btn-block flatbtn" style="color:#fff;">CALL</a>
                          </div>
                        </div>
                        <div class="clearfix">
                        </div>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
        </div>
        <!-- /.modal  dail -->
        <!-- /.modal compose message -->
        <div class="modal modal-mail">
          <div class="modal-dialog">
            <div class="modal-content">
              <form class="form-horizontal" role="form">
                <div class="modal-header">
                  <button aria-hidden="true" class="close" data-dismiss="modal" type="button">×</button>
                  <h4 class="modal-title">Compose Mail</h4>
                </div>
                <div class="modal-body mail-body">
                  <div class="form-group">
                    <label class="control-label toLabel" for="email_Id"><span class="glyphicon glyphicon-asterisk required-error"></span>To</label>
                    <div class="col-sm-12">
                      <input type="email" class="form-control email_Id" id="emailId" value="info@goldensuntechnology.com" readonly>
                      <!-- <span id="spnemailId" class="error_Msg">Please enter E-mail ID</span>-->
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="control-label toLabel" for="email"><span class="glyphicon glyphicon-asterisk required-error"></span>From:</label>
                    <div class="col-sm-12">
                      <input type="email" class="form-control email_Id" name="email_Id" id="email-Id" placeholder="abc@abc.com" required>
                      <span id="spnemail-Id" class="error_Msg">Please enter Your E-mail ID</span>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="control-label toLabel" for="userName"><span class="glyphicon glyphicon-asterisk required-error"></span>Name</label>
                    <div class="col-sm-12">
                      <input type="text" class="form-control alphabets nameval" id="userName" name="name" placeholder="Name" required maxlength="50" min="3" max="50">
                      <span id="spnuserName" class="error_Msg">Please enter Name</span>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-sm-12" for="inputSubject"><span class="glyphicon glyphicon-asterisk required-error"></span>Subject</label>
                    <div class="col-sm-12">
                      <input class="form-control alphabets" id="inputSubject" placeholder="subject" required type="text" maxlength="50" min="3" max="50"> <span class="error_Msg" id="spninputSubject">Please enter subject</span>
                    </div>
                    <span id="spninputSubject" class="error_Msg">Please enter subject</span>
                  </div>
                  <div class="form-group">
                    <label class="col-sm-12" for="messageId"><span class="glyphicon glyphicon-asterisk required-error"></span>Message</label>
                    <div class="col-sm-12">
                      <textarea class="form-control alphabets" id="messageId" maxlength="140" placeholder="Message" required min="3" rows="2"></textarea>
                      <!-- <span class="help-block"><p id="characterLeft " class="help-block">You have reached the limit</p></span> -->
                      <span class="error_Msg" id="spnmessageId">Please enter message</span>
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button class="btn-size gst-button pull-left" data-dismiss="modal" type="button">Cancel</button>
                  <button class="btn-size gst-button" id="btn-submit" name="submit" type="submit">Send <i class="fa fa-arrow-circle-right fa-lg"></i></button>
                </div>
              </form>
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
        </div>
        <!-- /.modal compose message -->
      </div>
    </div>
    <a class="go-top"><i class="fa fa-angle-up"></i></a>
    <!-- site-footer -->
    <footer id="colophon" class="site-footer" role="contentinfo">
      <div class="site-info container">
        <div class="row">
          <div class="col-md-5">
            <ul class="nav navbar-nav navbar-left" style="padding:8px;">
              <li> Copyright &copy;2017 <span class="sep"> | </span> GoldenSun Technology Pvt Ltd </li>
            </ul>
          </div>
          <div class="col-md-7" id="nav-footer">
            <ul class="nav navbar-nav navbar-right">
              <li><a href="what-we-do.html">What We Do</a></li>
              <li><a href="who-we-are.html">Who We Are</a></li>
              <li><a href="careers.php">Careers</a></li>
              <li><a href="http://blog.goldensuntechnology.com/"  target="_blank">Blog</a></li>
              <li style="display: none;"><a href="goldensun-family.html">Golden Sun Family</a></li>
              <li><a href="sitemap.html">Sitemap</a></li>
            </ul>
          </div>
        </div>
      </div>
      <!-- .site-info -->
    </footer>
    <!-- site-footer -->
  </div>
  <!-- #page -->
  <script src="js/theme.js"></script>
  <script src="js/site.min.js"></script>
  <script src="js/theme-styling.js"></script>
  <script type='text/javascript' src="js/formvalidation.js"></script>
</body>

</html>