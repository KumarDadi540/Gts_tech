<!DOCTYPE html>
<?php 
//print_r($_SERVER);
//require_once('./includes/config.php'); 
//echo "Hai123";
	include_once("config.php");
	$sql="SELECT postID, postTitle, postDesc,postImage, postDate FROM blog_posts where postID=".$_REQUEST['id'];
	$res=mysqli_query($con,$sql);
	$arr=mysqli_fetch_array($res);
?>
<html lang="en-US">
<head>
  <link rel="canonical" href="<?php echo $_SERVER['REQUEST_URI'];?>" />
<meta charset="UTF-8">
<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
<meta http-equiv="Pragma" content="no-cache" />
<meta http-equiv="Expires" content="0" />
  <title> Blog | Golden Sun Technology </title>
  <meta name="description" content="<?php echo $arr['postDesc'];?>" />
  <meta name="keywords" content="Golden Sun Technology Culture,Big surprise for employees,Full of entertainment, The fun filled journey  - goldensuntechnology.com " />
  <meta property="og:title" content="<?php echo $arr['postTitle'];?>" />
  <meta property="og:site_name" content="http://goldensuntechnology.com" />
  <meta property="og:type" content="website" />
  <meta property="og:url" content="<?php echo $_SERVER['REQUEST_URI'];?>" />
  <meta property="og:image" content="<?php echo $_SERVER['SERVER_NAME'];?>/admin/uploads/<?php echo $arr['postImage'];?>" alt="dream-valley img" />
  <meta property="og:description" content="<?php echo $arr['postDesc'];?>"/>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="images/fav.ico" type="image/png">
  <script type='text/javascript' src='js/jquery.min.js'></script>
  <script type='text/javascript' src='js/bootstrap.min.js'></script>
   <script type='text/javascript' src="js/formvalidation.js"></script>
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
  <script src="https://apis.google.com/js/platform.js" async defer></script>
  <script src="http://platform.linkedin.com/in.js" type="text/javascript"></script>
  <script>
      window.___gcfg = {
        lang: 'en-US',
        parsetags: 'onload'
      };
  </script>
  <script async src="https://www.googletagmanager.com/gtag/js?id=UA-91750254-2"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-91750254-2');
</script>
  <style>
    .site-header {
      background-color: rgba(0, 0, 0, 0.9);
    }
    .site-header.float-header {
      padding: 20px 0;
    }
    .gst-pagewrap .head-title:after {
      background-color: #ff762d;
    }
    .gst-pagewrap {
      padding: 51px 0 100px !important;
      clear: both;
    }
    .gst-pagewrap .head-title {
      padding: 2px;
      margin-bottom: 42px;
    }    
    .gst-pagewrap .head-title:after {
      content: "";
      position: absolute;
      left: 49%;
      /* top: 0; */
      width: 30px;
      height: 1px;
    }
    .entry-header .entry-title {
      font-size: 27px;
      margin-bottom: 20px;
    }
    .content-area .hentry:after {
      background-color: #fff !important;
    }
    .content-area .hentry:after {
      content: "";
      position: absolute;
      left: 0;
      top: 0;
      width: 0;
      height: 0;
    }
	ul.social-network {
	list-style: none;
	display: inline;
	margin-left:30% !important;
	padding: 0;
}
ul.social-network li {
	display: inline;
	margin: 0 5px;
}
.social-network a.icoPintrest {
	background-color: #bd081c;
}
.social-network a.icoFacebook {
	background-color:#3B5998;
}
.social-network a.icoTwitter{
	background-color:#33ccff;
}
.social-network a.icoGoogle{
	background-color:#BD3518;
}
.social-network a.icoVimeo{
	background-color:#0590B8;
}
.social-network a.icoLinkedin{
	background-color:#007bb7;
}
/* footer social icons */
.social-network a.icoPintrest:hover {
	background-color: #bd081c;
}
.social-network a.icoFacebook:hover {
	background-color:#3B5998;
}
.social-network a.icoTwitter:hover {
	background-color:#33ccff;
}
.social-network a.icoGoogle:hover {
	background-color:#BD3518;
}
.social-network a.icoVimeo:hover {
	background-color:#0590B8;
}
.social-network a.icoLinkedin:hover {
	background-color:#007bb7;
}
.social-network a.icoPintrest:hover i, .social-network a.icoFacebook:hover i, .social-network a.icoTwitter:hover i,
.social-network a.icoGoogle:hover i, .social-network a.icoVimeo:hover i, .social-network a.icoLinkedin:hover i {
	color:#fff;
}
a.socialIcon:hover, .socialHoverClass {
	color:#44BCDD;
}
.social-circle li a {
	display:inline-block;
	position:relative;
	margin:0 auto 0 auto;
	-moz-border-radius:50%;
	-webkit-border-radius:50%;
	border-radius:50%;
	text-align:center;
	width: 35px;
	height: 35px;
	font-size:20px;
}
.social-circle li i {
	margin:0;
	line-height:35px;
	text-align: center;
}
.social-circle li a:hover i, .triggeredHover {
	-moz-transform: rotate(360deg);
	-webkit-transform: rotate(360deg);
	-ms--transform: rotate(360deg);
	transform: rotate(360deg);
	-webkit-transition: all 0.2s;
	-moz-transition: all 0.2s;
	-o-transition: all 0.2s;
	-ms-transition: all 0.2s;
	transition: all 0.2s;
}
.social-circle i {
	color: #fff;
	-webkit-transition: all 0.8s;
	-moz-transition: all 0.8s;
	-o-transition: all 0.8s;
	-ms-transition: all 0.8s;
	transition: all 0.8s;
}
.domain::before {
    content: "\0040";    /* Unicode character for @ symbol */
  }
/*.social-circle li a {
 background-color: #e86e22;   
} */
  </style>
</head>
<body class="blog">
  <!-- page loader -->
  <div class="preloader">
    <div class="spinner">
      <div class="pre-bounce1"></div>
      <div class="pre-bounce2"></div>
    </div>
  </div>
  <!-- /page loader -->
  <!-- page -->
  <div id="page" class="site">
    <div class="header-clone headerclone"></div>
    <!-- gst- header -->
    <header id="gst-header" class="site-header" role="banner">
      <div class="header-content">
        <div class="container">
          <div class="row">
              <div class="col-md-4 col-sm-8 col-xs-12">
                <h1 class="site-title">
                                <a href="home.html" rel="home"><img src="images/gst-logo.png" alt="gst logo"  class="gstLogo"/></a>
                            </h1>
                <h2 class="site-description"></h2>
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
                   <!-- <li><a href="goldensun-family.html">Golden Sun Family</a></li>-->
                  </ul>
                </div>
              </nav>
              <!-- #site-navigation -->
            </div>
            </div>
        </div>
      </div>
    </header>
    <!-- /gst-header -->
    <!-- gst-pagewrap -->
    <div class="container">
      <div id="content" class="gst-pagewrap">
        <div class="head-title">
          <h1 class="text-center">GST CULTURE</h1>
        </div>
        <div class="container gstcontent-wrapper">
          <div class="row">
            <div id="primary" class="content-area classic">
              <main id="main" class="post-wrap" role="main">
                <div class="posts-layout">
                  <div class="col-sm-12 col-md-12 col-lg-12">
				   <!-- #post -->				   				   				  			
					<?php
					try
					{			
						$linkurl="http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
					//print_r($arr);
					?>
				<!--<img src="admin/uploads/<?php// echo $arr[postImage];?>">-->
                    <article class="post type-post status-publish format-standard has-post-thumbnail hentry category-uncategorized">
                      <div class="row">
                        <header class="entry-header">
                          <h2 class="title-post entry-title text-center"><a href="javascript:void(0);" rel="bookmark"><?php echo $arr['postTitle'];?></a></h2>
                          <!-- .entry-meta -->
                        </header>
                        <!-- .entry-header -->
                        <div class="col-md-6">
                          <div class="entry-thumb">
                            <a href="javascript:void(0);" title="<?php echo $arr['postTitle'];?>">
							<img src="./admin/uploads/<?php echo $arr['postImage'];?>" class="attachment-gst-large-thumb size-gst-large-thumb wp-post-image img-responsive" alt="dream-valley img" ></a>
                          </div>			
							<ul class="social-network social-circle">
								<li>								
									<a onClick="window.open('http://www.facebook.com/sharer.php?u=<?php echo $_SERVER['SERVER_NAME'].
									$_SERVER['REQUEST_URI'];?>', 'sharer', 'toolbar=0,status=0,width=548,height=325');" 
									target="_parent" href="javascript: void(0)" class="icoFacebook" title="Facebook"><i class="fa fa-facebook"></i></a>
									<!--<a href="#" class="icoFacebook" title="Facebook">/a></li>-->
								</li>								
								<li>
									<a onClick="window.open('https://twitter.com/share?u=<?php echo $_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];?>', 'toolbar=0,status=0,width=548,height=325');" 
									target="_parent" href="javascript: void(0)"  class="icoTwitter" title="Twitter">
									<i class="fa fa-twitter"></i></a>
								</li>
								<li>		
									<!--<a href="https://www.linkedin.com/cws/share?isFramed=false&url=<?php //echo urlencode($_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI']);?>" class="icoLinkedin" title="Linkedin"><i class="fa fa-linkedin"></i></a></li>-->
									<!--<li><a href="#" class="icoPintrest" title="Pintrest"><i class="fa fa-pinterest"></i></a></li>-->
									 <!--<script src="//platform.linkedin.com/in.js" type="text/javascript"> lang: en_US</script>
									<script type="IN/Share" data-url="<?php// echo $linkurl;?>" data-counter="top"></script>-->																																											
									 <a href="https://www.linkedin.com/shareArticle?mini=true&;url=<?php echo $linkurl;?>&;
									 media=PHP Login with OTP Authentication" 	 class="icoLinkedin" title="Linkedin">
								<i class="fa fa-linkedin"></i>
									</a>
									 </li>							
									<!--<li>
									<a href="https://www.pinterest.com/pin/create/button/">Share on  Pintrest</a>
											<!--<a href="#" class="icoPintrest" title="Pintrest"><i class="fa fa-pinterest"></i></a>-->
									<!--	<a href="https://www.linkedin.com/shareArticle?mini=true&;url=http://goldensuntechnology.com/blog_detailed_page.php?id=19/&;
									 media=PHP Login with OTP Authentication">
									 <img src="http://phppot.com/wp-content/themes/solandra/images/linkedin-social.png" title="Share on Linkedin"></a>
									 </li>	
											-->																																																				
								</li>								
								 <li>
        <!-- Place this tag where you want the share button to render. -->
									<a target="_blank" class="icoGoogle" href="https://plus.google.com/share?url=<?php echo $linkurl;?>" onclick="javascript:window.open(this.href,'', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=600,width=600');return false;"><i class="fa fa-google-plus"></i></a>
								</li>																														
								<li>
								<!--<a class="icoPintrest" target="_blank" href="http://pinterest.com/pin/create/button/?url=<?php echo $linkurl;?>&amp;description=Make+dynamic+url+based+social+share+buttons+for+any+website&amp;media=<?php echo $_SERVER['SERVER_NAME'];?>/admin/uploads/<?php echo $arr['postImage'];?>"><i class="fa fa-pinterest"></i></a></li>
								-->																
						<!--	<a  data-pin-do="buttonBookmark" data-pin-tall="true" data-pin-round="true" data-pin-save="false" href="https://www.pinterest.com/pin/create/button/"><i class="fa fa-pinterest"></i></a>
							<script async defer src="//assets.pinterest.com/js/pinit.js"></script>		-->
					<!--<li>
					<a class="fa fa-reddit" target="_blank" href="http://reddit.com/submit?url=<?php //echo $linkurl;?>;title=Make dynamic url based social share buttons for any website"><i class="fa fa-reddit"></i></a></li>
-->								
							</ul>								
                        </div>
                        <div class="col-md-6">
                          <div class="entry-post">
                            <p class="text-justify">                           
									<?php echo $arr['postDesc'];?>
                            </p>
                          </div>
                          <!-- .entry-post -->
                        </div>
                        <footer class="entry-footer"></footer>
                      </div>
                      <!-- .entry-footer -->
                    </article>
					<?php
					}
					catch(Exceptin $e)
					{
						echo $e->getMessage();
					}
					?>                                              			
                  </div>
                </div>
              </main>
              <!-- #main -->
            </div>
            <!-- #primary -->
          </div>
        </div>
      </div>
      <!-- #content -->
    </div>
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
              <p class="text-justify">
                Team GST strives for the world-class standards for its products by coloring up with all the tech flavors like Web Development, Mobile Apps, POS, E-Commerce, ERP and Digital Marketing. We furnished the outcome with utmost concern and diversified technological
                assets that we are accompanied with and which matters a lot for our customers. We come up with futuristic idea of providing hassle-free digital services.
              </p>
            </div>
          </aside>
        </div>
        <div class="sidebar-column col-md-4">
          <aside id="goldensun_contact_info-2" class="widget goldensun_contact_info_widget">
            <h3 class="widget-title">Get In Touch</h3>
            <div class="contact-address"><p  style="float:left;"><span><i class="fa fa-home"></i></span></p><p class="text-justify">A-201,&nbsp;&nbsp;'The Platina',&nbsp;&nbsp; 2nd Floor,
<br/> Survey No 136,&nbsp; Gachibowli Miyapur Road,
<br/>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  Gachibowli,&nbsp; Hyderabad-500032.</p></div>
            <div class="contact-phone"><a href="#modal-tel" data-toggle="modal" data-target=".modal-tel"><span><i class="fa fa-phone"></i></span>040-40501234</a></div>
            <div class="contact-email"><a href="#modal-mail" data-toggle="modal" data-target=".modal-mail"><span><i class="fa fa-envelope"></i></span>info<span class="domain">goldensuntechnology.com</span></a></div>
            <div class="contact-more"><a href="contact.html"><span><i class="fa fa-address-card"></i></span>For Queries....</a></div>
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
                    <div class="row phone-box">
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
                                    5 <span class="small"></span>
                                  </div>
                                </div>
                              </div>
                              <div class="span4">
                                <div class="num">
                                  <div class="txt">
                                    6 <span class="small"></span>
                                  </div>
                                </div>
                              </div>
                              <div class="span4">
                                <div class="num">
                                  <div class="txt">
                                    7 <span class="small"></span>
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
                                    9<span class="small"></span>
                                  </div>
                                </div>
                              </div>
                              <div class="span4">
                                <div class="num">
                                  <div class="txt">
                                    < <span class="small"></span>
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
                                    C <span class="small"></span>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="clearfix">
                            </div>
                            <a href="javascript:void(0);" class="btn btn-success btn-block flatbtn">CALL</a>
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
                      <input class="form-control alphabets nameval" id="inputSubject" placeholder="subject" required type="text"  maxlength="50" min="3" max="50"> <span class="error_Msg" id="spninputSubject">Please enter subject</span>
                    </div>
					 <span id="spninputSubject" class="error_Msg">Please enter subject</span>
                  </div>
                  <div class="form-group">
                    <label class="col-sm-12" for="messageId"><span class="glyphicon glyphicon-asterisk required-error"></span>Message</label>
                    <div class="col-sm-12">
                      <textarea class="form-control alphabets" id="messageId" maxlength="140" placeholder="Message" required="" rows="2"  min="3"></textarea>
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
    <footer id="colophon" class="site-footer" role="contentinfo">
      <div class="site-info container">
        <div class="row">
         <div class="col-md-5">
		   <ul class="nav navbar-nav navbar-left footer-ul">
            <li>  Copyright &copy;2017 <span class="sep"> | </span> GoldenSun Technology Pvt Ltd </li>
			</ul>
          </div>
          <div class="col-md-7" id="nav-footer">
              <ul class="nav navbar-nav navbar-right">
                <li><a href="what-we-do.html">What We Do</a></li>               
                <li><a href="who-we-are.html">Who We Are</a></li>
				<li><a href="careers.php">Careers</a></li>				
                <li><a href="http://blog.goldensuntechnology.com/"  target="_blank">Blog</a></li>
                <li><a href="goldensun-family.html">Golden Sun Family</a></li>
				<li><a href="sitemap.html">Sitemap</a></li>
              </ul>
            </div>
        </div>
      </div>
      <!-- .site-info -->
    </footer>
    <!-- site-footer -->
  </div>
  <!-- /page -->
  <script src="js/theme.js"></script>
  <script src="js/site.min.js"></script>
  <script src="js/theme-styling.js"></script>
    <script type='text/javascript' src="js/formvalidation.js"></script>
  <script>
  $("document).ready(function(){
  $("span").removeClass("IN-top IN-empty");
  $("span").removeClass("IN-top");
  });
  </script>
</body>
</html>