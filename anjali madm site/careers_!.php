<!doctype html>
<?php
if(isset($_POST['btn-submit'])){
$name=$_POST['name'];
$email_Id=$_POST['email_Id'];
$position=$_POST['position'];
$phoneNumber=$_POST['phoneNumber'];
$fileUpload=$_FILES['fileUpload']['name'];
//$target_dir = "./resumes/";
$target_file=basename($_FILES["fileUpload"]["name"]);
/*if(move_uploaded_file($_FILES["fileUpload"]["tmp_name"], $target_file))
{
	echo "Hai";
}
else
{
	echo "Bye";
}*/


$filename=$target_file;
$file=$filename;
$content = file_get_contents($file);
$content = chunk_split(base64_encode($content));
$uid = md5(uniqid(time()));
$name = basename($file);
$from_name="sivajitc@gmail.com";
$from_mail="sivajitc@gmail.com";
$mailto="sivaji@goldensuntechnology.com";
$subject="Hai Every Body!";

// header
$header="From:".$from_name."<".$from_mail.">\r\n";
//$header.="Reply-To: ".$replyto."\r\n";
$header.="MIME-Version: 1.0\r\n";
$header.="Content-Type: multipart/mixed; boundary=\"".$uid."\"\r\n\r\n";
$message="Testing email functionlaity";
// message & attachment
$nmessage="--".$uid."\r\n";
$nmessage.="Content-type:text/plain; charset=iso-8859-1\r\n";
//$nmessage.= "Content-Transfer-Encoding: 7bit\r\n\r\n";
$nmessage .= $message."\r\n\r\n";
$nmessage .= "--".$uid."\r\n";
$nmessage .= "Content-Type: application/octet-stream; name=\"".$filename."\"\r\n";
$nmessage .= "Content-Transfer-Encoding: base64\r\n";
$nmessage .= "Content-Disposition: attachment; filename=\"".$filename."\"\r\n\r\n";
$nmessage .= $content."\r\n\r\n";
$nmessage .= "--".$uid."--";

if (mail($mailto, $subject, $nmessage, $header)) {
    echo 'Mail Sent'; // Or do something here
} else {
  echo 'false';
}
}	
/*$uploadOk=1;
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));



    $check = getimagesize($_FILES["fileUpload"]["tmp_name"]);

if (file_exists($target_file)) {
    echo "Sorry, file already exists.";
    $uploadOk = 0;
}
// Check file size
// if ($_FILES["fileUpload"]["size"] > 500000) {
//     echo "Sorry, your file is too large.";
//     $uploadOk = 0;
// } 

if ($uploadOk == 0) {
    echo "Sorry, your file was not uploaded.";
// if everything is ok, try to upload file
} else {
    if (move_uploaded_file($_FILES["fileUpload"]["tmp_name"], $target_file)) {
     //   echo "The file ". basename( $_FILES["fileUpload"]["name"]). " has been uploaded.";
    } else {
        echo "Sorry, there was an error uploading your file.";
    }
}

			$mail_to="pnani197@gmail.com";

			$subject="Resume of ".$position ."and his/her name is ".$name;

      $body="<table style='border:2px solid orange; border-collapse: collapse;'>

			  <tr>

				<th style='border:2px solid orange; padding: 5px; border-collapse: collapse;text-align: left; '>Name of the Person:</th>

				<td style='border:2px solid orange;padding: 5px; border-collapse: collapse;text-align: left; '>$name</td>

			  </tr>

			  <tr>

				<th style='border:2px solid orange;padding: 5px; border-collapse: collapse;text-align: left; '>E-Mail</th>

				<td style='border:2px solid orange;padding: 5px; border-collapse: collapse;text-align: left; '>$email_Id</td>

			  </tr>

			  <tr>

				<th style='border:2px solid orange;padding: 5px; border-collapse: collapse;text-align: left; '>position</th>

				<td style='border:2px solid orange;padding: 5px; border-collapse: collapse;text-align: left; '>$position</td>

			  </tr>

		<tr>

				<th style='border:2px solid orange;padding: 5px; border-collapse: collapse;text-align: left; '>Mobile No</th>

				<td style='border:2px solid orange;padding: 5px; border-collapse: collapse;text-align: left; '> $phoneNumber</td>

			  </tr>

			 
			  

			</table>";


			// $headers="From: $email\r\n";

			// $headers.="Reply-To: $mail_to \r\n";

			// $headers.="Cc: santoshkumarpotala572@gmail.com \r\n";

			// $headers.="Bcc: santoshkumar@goldensuntechnology.com \r\n";

			$headers.="Content-Type: text/html; charset=UTF-8\r\n";

			$file=$target_dir.$fileUpload;
			$file_size=filesize($file);

			$handle=fopen($file, "r");

			$content=fread($handle, $file_size);

			fclose($handle);



$content = chunk_split(base64_encode($content));

$uid = md5(uniqid(time()));

$name = basename($file);

$eol = PHP_EOL;

// $headers = "From: ".$from_name." <".$from_mail.">".$eol;
// $headers.= "Reply-To: ".$replyto.$eol;
// $headers="From: $email\r\n";

             $headers="From: $email_Id\r\n";

			$headers.="Reply-To: $email_Id \r\n";

			$headers.="Cc: santoshkumarpotala572@goldensuntechnology.com \r\n";

			$headers.="Bcc: santoshkumar@goldensuntechnology.com \r\n";


$headers.= "MIME-Version: 1.0\r\n";

$headers.= "Content-Type: multipart/mixed; boundary=\"".$uid."\"";

// Put everything else in $message

$message = "--".$uid.$eol;

$message .= "Content-Type: text/html; charset=ISO-8859-1".$eol;

$message .= "Content-Transfer-Encoding: 8bit".$eol.$eol;

$message .= $body.$eol;

$message .= "--".$uid.$eol;

$message .= "Content-Type: application/pdf; name=\"".$fileUpload."\"".$eol;

$message .= "Content-Transfer-Encoding: base64".$eol;

$message .= "Content-Disposition: attachment; filename=\"".$fileUpload."\"".$eol;

$message .= $content.$eol;

$message .= "--".$uid."--";

			if (mail($mail_to, $subject, $message, $headers))
			{*/
      ?>

			<!--<script>alert("Thank You..!");
        location.href = "https://goldensuntechnology.com";
      </script>-->
      <?php
		/*}
			else
			{
			echo "fail";
			}
}*/

?>
<html class="no-js" lang="en">

<head>
  <!-- META DATA -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
  <!-- TITLE OF SITE -->
  <title> Careers | Job Opportunities | Golden Sun Technology | Hyderabad </title>
  <meta name="description" content=" Find opportunities and search jobs at Golden Sun Technology. View our Careers page for an up to date list of job openings and easy to use online application process. " />
  <meta name="keywords" content=" Golden Sun Technology, opportunities, opportunity, search jobs, careers, job openings, find job, job, job finder, job postings, job search, job vacancies, jobsearch, online application, apply " />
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
<style>
.modal-title{
	font-size: 21px !important;
}
</style>
</head>

<body>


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


          <!--   <div class="collapse navbar-collapse col-sm-6" id="bs-example-navbar-collapse-1">
            <ul class="nav navbar-nav navbar-center" id="menu-main">
              <li class="smooth-menu">
                <a href="index.php">Home</a>
              </li>                  
			             
              <li class="smooth-menu"><a href="javascript:void(0);" onclick="window.open('https://blog.goldensuntechnology.com/','_blank');">Blog</a></li>
            </ul>
           
          </div> -->
          <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
            <ul class="nav navbar-nav navbar-right">
              <li class="smooth-menu">
                <a href="javascript:void(0)" onclick="window.open('https://goldensuntechnology.com/index.php#home','_self');">Home</a>
              </li>
			   <li class="smooth-menu"> 
			   <a href="javascript:void(0)" onclick="window.open('https://goldensuntechnology.com/index.php#about','_self')">
			  Our concept
			  </a>
			  </li>
              <li class="smooth-menu">
                <a href="javascript:void(0)" onclick="window.open('https://goldensuntechnology.com/index.php#howWework','_self');">
			  How we work
			  </a>
              </li>
              <li class="smooth-menu">
                <a href="javascript:void(0)" onclick="window.open('https://goldensuntechnology.com/index.php#service','_self');">
			  Services
			  </a>
              </li>
              <li class="smooth-menu">
                <a href="javascript:void(0)" onclick="window.open('https://goldensuntechnology.com/index.php#clients','_self');">
			  Clients
			  </a>
              </li>
              <li class="smooth-menu">
                <a href="javascript:void(0)" onclick="window.open('https://goldensuntechnology.com/careers.php','_self');">
			   Careers
			   </a>
              </li>

              <li class="smooth-menu"><a href="javascript:void(0);" onclick="window.open('https://blog.goldensuntechnology.com/','_blank');">Blog</a></li>
              <li class="smooth-menu">

                <a href="javascript:void(0)" onclick="window.open('https://goldensuntechnology.com/index.php#contact','_self');">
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

  <div class="container wework_title" id="career_title">

    <div class="row">
      <h2> Grow Personally and Professionally</h2>
      <br>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="careerDesc">
        <h4 class="title">As an employee of Golden Sun Technology, you will become a leading professional to emerge and surpass all the modes of life. Apart from work, you will hold bunch of friends and many notable times in life being an employee here. Unlimited energy and support can be witnessed at every instance that will drive to travel miles to achieve goals and discover new things.</h4>
        <br/>
      </div>

    </div>
  </div>
  <div class="container wework_title">

    <h2 class="text-center">Job Openings</h2>
    <div class="col-lg-12 col-md-12 col-sm-12">
      <div class="container demo">
        <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">

          <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingOne">
              <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        <i class="more-less glyphicon glyphicon-plus"></i>
                        Business Analyst - Experience : 3+ years
                    </a>
                </h4>
            </div>
            <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
              <div class="panel-body">
                <div class="panel-body">
                  <ul>

                    <li>Ensure accurate conversion of the functional specifications into technical design and be the subject matter expert on the requirements, prepare UAT scenarios, provide input into test scripts preparation and also provide guidance to
                      end users through the same process</li>

                    <li>Develop user training guides by combining understanding on the functional specification and knowledge of business usage of the product, support developers to develop and customize the user requirements, system workflow and database
                      structures to meet new and changed business requirements</li>

                    <li>Perform Requirement Analysis for bank priority programs in Middle to Back office space like rates and equity derivatives settlements, brokerage and funding, understand the business needs, identify business solutions and validate the
                      pros and cons of technical solution options</li>

                    <li>Participate and Lead requirements workshops, sometimes including a large number of business SMEs who are geographically distributed, provide full and comprehensive documentation of all changed and new components so that they can be
                      successfully promoted from Development to UAT and ultimately into Production</li>

                    <li>Liaise with Development Team consisting of PHP/Python/QA/Marketing developers to integrate application solutions into the end to end systems environment as directed Skills you need</li>

                    <li>Knowledge of Middle to Back office space like rates &amp; equity derivatives settlements, brokerage and funding, reconciliation, transaction reporting across multiple asset classes, good knowledge of technical architecture and functionality
                      of applications used to support the business</li>

                    <li>A strong analytical and logical approach to systems design and development, requirements gathering and analysis through usage of techniques such as process modeling, use cases, obtain, capture, validate and document business requirements
                      to ensure completeness, relevance, and accuracy</li>

                    <li>Ability to plan, prepare, and facilitate UAT test cycles, managing defects and issues to resolution</li>

                    <li>Working knowledge of common techniques, tools, and languages used for enterprise analysis and business modeling such as BPMN, UML, SSADM, MS Project and Visio</li>

                  </ul>
                </div>
              </div>
            </div>
          </div>

          <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingTwo">
              <h4 class="panel-title">
                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                        <i class="more-less glyphicon glyphicon-plus"></i>
                        Chartered Accountant - Experience : 2+ years
                    </a>
                </h4>
            </div>
            <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
              <div class="panel-body">
                 <div class="panel-body">
                <ul>

                  <li>Management of the&nbsp;Manufacturing Dept finances &amp; assets.</li>

                  <li>Maintenance of standard Book of&nbsp;Accounts, Managing daily treasury functions of the&nbsp;Manufacturing Unit.</li>

                  <li>Develop, implement, and ensure compliance with internal financial &amp;&nbsp;accounting&nbsp;policies &amp; procedures Ensure that all statutory requirements of the organization are met</li>

                  <li>Prepare all supporting information for the annual audit and liaise with the Board's Audit Committee and the external auditors as necessary</li>

                  <li>Develop and maintain financial&nbsp;accounting&nbsp;systems for cash management,&nbsp;accounts&nbsp;payable,&nbsp;accounts receivable, credit control, and petty cash</li>

                  <li>Reconcile bank and investment&nbsp;accounts</li>

                  <li>Manage the cash flow and prepare cash flow forecasts in accordance with policy</li>

                  <li>Oversee the bookkeeping function including maintenance of the general ledger,&nbsp;accounts&nbsp;payable,&nbsp;accounts&nbsp;receivable and payroll</li>

                  <li>Manage the acquisition of capital assets &amp; ensure that assets are properly recorded, amortized &amp; disposed of as appropriate</li>

                  <li>Process and submit statutory and benefits remittances on time and Budget preparation, Proactively participate in the operational planning process by the Unit Head</li>

                  <li>Assist the Finance head in setting up of business processes, procedures, work flow, formats, manuals etc.</li>

                  <li>Build and expand relationships with internal managers within the Unit / Corporate.</li>

                  <li>Compilation of Revenue and Capital Budget based on inputs provided by the Heads.</li>

                  <li>Maintenance of Standard set of&nbsp;Accounting&nbsp;records / Books (including the Fixed Asset Register)</li>

                  <li>Complying with standard&nbsp;Accounting&nbsp;requirements such as Bank reconciliation, confirmation of Debtors / Creditors /Inter-Unit Balances etc.</li>

                  <li>Monitor fee collection and follow up for outstanding payments</li>

                  <li>Organize preparation of payroll, other allowances and final settlements</li>

                  <li>Monitoring the authorization and approvals. Also verify Fixed Assets and reconcile the same with the books</li>

                  <li>Keep on record copies of leave agreements, partnership / sponsorship agreements and trade license, MOE approval, other relevant contracts which have a bearing in the compliance with the society/school.</li>

                  <li>Supervising and overseeing the function of School accountant and ZAM</li>

                  <li>Controlling, supervising and assisting to&nbsp;accounts&nbsp;officer activity based out at schools</li>

                  <li>Effective monitoring of working capital assets such as receivables, stocks etc. and ensuring that they are within pre-defined limits.</li>

                  <li>Establish and maintain relationships with suppliers and customers (partners) of the company. Management of the Units bank balances and keeping track of PDCs and bank position; initiate funds requisitions whenever necessary.</li>

                </ul>
              </div>
            </div>
            </div>
          </div>
          <!-- three -->
          <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingThree">
              <h4 class="panel-title">
                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                        <i class="more-less glyphicon glyphicon-plus"></i>
                        Sr. Accountant - Experience : 5+ years
                    </a>
                </h4>
            </div>
            <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
              <div class="panel-body">
                <p><strong>Education: CA/MCOM/ MBA(Finance).</strong></p>
                <p><strong>Skills: Costing, Balance sheet, Annual Budgeting, GST Registration, In way Bills etc.</strong></p>
                <p><strong><u>Responsibilities</u></strong><strong>&nbsp;</strong></p>
                <div class="panel-body">
                  <ul>
                    <li>Post and process journal entries to ensure all business transactions are recorded.</li>
                    <li>Assist with reviewing of expenses, payroll records etc. as assigned.</li>

                    <li>Update financial data in databases to ensure that information will be accurate and immediately available when needed</li>

                    <li>Prepare and submit weekly/monthly reports</li>

                    <li>Assist senior accountants in the preparation of monthly/yearly closings</li>

                    <li>Assist with other accounting projects.</li>

                    <li>Advise management regarding the tax impact of corporate strategies.</li>

                    <li>Documents financial transactions by entering account information.</li>

                    <li>Recommends financial actions by analyzing accounting options.</li>

                    <li>Maintains accounting controls by preparing and recommending policies and procedures.</li>
                  </ul>

                </div>

              </div>
            </div>
          </div>
          <!-- /.three -->
          <!-- four -->
          <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingFour">
              <h4 class="panel-title">
                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFour" aria-expanded="false" aria-controls="collapseThree">
                        <i class="more-less glyphicon glyphicon-plus"></i>
                        Angular JS Developer - Experience : 2+ years
                    </a>
                </h4>
            </div>
            <div id="collapseFour" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingFour">
              <div class="panel-body">
                <p><strong>Education:BE/ Btech or equivalent Degree.</strong></p>
                <p><strong>Skills: Java script, Jquery, ANGULAR JS and ASP.NET with MVC </strong></p>
                <p><strong><u>Responsibilities</u></strong><strong>&nbsp;</strong></p>
                <div class="panel-body">
                  <ul>
                    <li>Strong knowledge of .NET web framework .</li>

                    <li>Familiarity with the Mono framework {{if needed}} .</li>

                    <li>Strong understanding of object-oriented programming </li>

                    <li>Skill for writing reusable libraries </li>

                    <li>Familiar with various design and architectural patterns </li>

                    <li>Knowledge of concurrency patterns</li>

                    <li>Familiarity with Microsoft SQL Server </li>

                    <li>Technical proficiency in Java script, J query, ANGULAR JS and ASP.NET with MVC is must.</li>

                    <li>Should have real time experience of at-least two live projects .</li>
                  </ul>

                </div>
              </div>
            </div>
          </div>
          <!-- /. four -->
          <!-- five -->

          <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingFive">
              <h4 class="panel-title">
                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFive" aria-expanded="false" aria-controls="collapseThree">
                        <i class="more-less glyphicon glyphicon-plus"></i>
                        Copy writer - Experience : 2+ years
                    </a>
                </h4>
            </div>
            <div id="collapseFive" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingFive">
              <div class="panel-body">
                <div class="panel-body">
                <ul>
                  <li> Excellent overall writing skills in a number of different styles/tones</li>
                  <li> Impeccable spelling and grammar.</li>
                  <li> A deep understanding of consumers and what motivates them online.</li>
                  <li> Great research, organizational, and learning skills.</li>
                  <li> High comprehension of software like Microsoft Word and Google Docs.</li>
                  <li> Minimum of 6 months experience with online marketing.</li>
                  <li> An understanding of formatting articles on the web.</li>
                  <li> Write clear marketing copy to promote our products/services.</li>
                  <li> Come up concepts and write copy for Brochures, Catalogues, Creating Marketing Campaigns</li>
                  <li> Proofread and edit blog posts before publication.</li>
                  <li> Submit work to editors for input and approval.</li>
                  <li> Coordinate with marketing and design teams to illustrate articles.</li>
                  <li> Promotional content on social media.</li>
                  <li> Identify customers’ needs and gaps in our content and recommend new topics.</li>
                  <li> Ensure all-around consistency (style, fonts, images and tone).</li>
                  <li> Update website content as needed.</li>
                  <li> Proven work experience as a Content Writer, Copywriter or similar role.</li>
                  <li> Portfolio of published articles.</li>
                  <li> Experience doing research using multiple sources.</li>
                  <li> Excellent writing and editing skills in English.</li>
                  <li> Ability to meet deadlines.</li>
                </ul>
              </div>
              </div>
            </div>
          </div>
          <!-- /. five -->
          <!-- six -->
          <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingSix">
              <h4 class="panel-title">
                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseSix" aria-expanded="false" aria-controls="collapseThree">
                        <i class="more-less glyphicon glyphicon-plus"></i>
                        Digital Marketing Manager - Experience : 4+ years
                    </a>
                </h4>
            </div>
            <div id="collapseSix" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingSix">
              <div class="panel-body">
                <p><strong>No. of open Positions: 1 </strong></p>
                <p><strong><u>Responsibilities</u></strong><strong>&nbsp;</strong></p>
                <div class="panel-body">
                <ul>
                  <li> Maintaining our social media presence across all digital channels</li>
                  <li> Measuring and reporting on the performance of all digital marketing campaigns.</li>
                  <li> Plan and execute all digital marketing, including SEO/SEM, marketing database, email, social media and display advertising campaigns</li>
                  <li> Design, build and maintain our social media presence</li>
                  <li> Measure and report performance of all digital marketing campaigns, and assess against goals (ROI and KPIs)</li>
                  <li> Identify trends and insights, and optimize spend and performance based on the insights</li>
                  <li> Brainstorm new and creative growth strategies</li>
                  <li> Plan, execute, and measure experiments and conversion tests</li>
                  <li> Collaborate with internal teams to create landing pages and optimize user experience</li>
                  <li> Utilize strong analytical ability to evaluate end-to-end customer experience across multiple channels and customer touch points</li>
                  <li> Instrument conversion points and optimize user funnels</li>
                  <li> BS/MS degree in marketing or a related field</li>
                  <li> Proven working experience in digital marketing</li>
                  <li> Demonstrable experience leading and managing SEO/SEM, marketing database, email, social media and/or display advertising campaigns</li>
                  <li> Highly creative with experience in identifying target audiences and devising digital campaigns that engage, inform and motivate</li>
                  <li> Experience in optimizing landing pages and user funnels</li>
                  <li> Solid knowledge of website analytics tools (e.g., Google Analytics, NetInsight, Omniture, WebTrends)</li>
                  <li> Working knowledge of ad serving tools (e.g., DART, Atlas)</li>
                  <li> Up-to-date with the latest trends and best practices in online marketing and measurement.</li>
                </ul>
              </div>
              </div>
            </div>
          </div>
          <!-- /. six -->
          <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingSeven">
              <h4 class="panel-title">
                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseSeven" aria-expanded="false" aria-controls="collapseThree">
                        <i class="more-less glyphicon glyphicon-plus"></i>
                        Graphic Designer - Experience : 2+ years
                    </a>
                </h4>
            </div>
            <div id="collapseSeven" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingSeven">
              <div class="panel-body">
                <p><strong>Any Graduate/ B.Tech/M.Tech</strong></p>
                <p><strong>Skills: Photoshop, Illustrator, User interface designing, UX, UXI, Website template designing, Corel draw, Illustrator, Indesign.</strong></p>
                <p><strong>No. of open Positions: 1</strong></p>
                <p><strong><u>Responsibilities</u></strong><strong>&nbsp;</strong></p>
                <div class="panel-body">
                <ul>
                  <li> Strong portfolio to be presented and defended during interview.</li>
                  <li> Hands-on experience creating wireframes, prototypes, storyboards, user flows, etc.</li>
                  <li> Experience using tools such as Photoshop, Sketch, Illustrator, Corel draw etc.</li>
                  <li> Strong Experience in Print Media, Brochure Designing, Template Designing, Flyers etc.</li>
                  <li> UI and UX designing, Graphic Designing, Product/Web Designing.</li>
                  <li> Creative ideas with problem solving mindset.</li>
                  <li> Previous experience in Ecommerce in UX design for Content Management System and if possible product information management tools.</li>
                </ul>
                </div>
              </div>
            </div>
          </div>
          <!-- /. seven -->
          <!-- eight -->
          <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingEight">
              <h4 class="panel-title">
                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseEight" aria-expanded="false" aria-controls="collapseThree">
                        <i class="more-less glyphicon glyphicon-plus"></i>
                       Recruiter - Experience : 2+ years
                    </a>
                </h4>
            </div>
            <div id="collapseEight" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
              <div class="panel-body">
                <p><strong>Any Graduate/ B.Tech/M.Tech</strong></p>
                <p><strong>Skills: Recruitment, Technical Recruitment, Talent Sourcing, Mass Mailing, Bulk SMS.</strong></p>
                <p><strong>No. of open Positions: 1 </strong></p>
                <p><strong><u>Responsibilities</u></strong><strong>&nbsp;</strong></p>
                <div class="panel-body">
                  <ul>
                    <li> Experience with recruiting, technical recruiting a plus.</li>
                    <li> Proven candidate sourcing and relationship building skills.</li>
                    <li> Excellent computer skills in a Microsoft Windows environment.</li>
                    <li> Effective oral and written communication skills.</li>
                    <li> Ability to work independently with minimal supervision.</li>
                    <li> Design and implement overall recruiting strategy.</li>
                    <li> Develop and update job descriptions and job specifications.</li>
                    <li> Perform job and task analysis to document job requirements and objectives.</li>
                    <li> Prepare recruitment materials and post jobs to appropriate job board/newspapers/colleges etc.</li>
                    <li> Source and recruit candidates by using databases, social media etc.</li>
                    <li> Screen candidates resumes and job applications.</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
          <!-- /. eight -->
        </div>
		<div class="row">
                <!--<div class="col-sm-12 col-xs-12">

                <a href="#" class="gst-button button-slider career-btn login" data-toggle="modal" data-target="#resumepopup">Apply For Job &gt;&gt;</a>

                <a href="#"></a>

              </div> -->

                <div class="col-sm-12 col-xs-12 col-sm-12">
                 
                  <button class="gst-button btn btn-default" data-target="#resumepopup" data-toggle="modal">Apply For Job &gt;&gt;</button>

                </div>

              </div>
      </div>
      <!-- panel -->
	  

    </div>
    <!-- container -->
  </div>
          <div class="modal fade in" id="resumepopup" role="dialog">

          <div class="modal-dialog">

            <!-- modal content-->

            <div class="modal-content row">

              <!-- modal-header -->

              <div class="modal-header custom-modal-header">

                <button class="close" data-dismiss="modal" type="button">×</button>

                <h5 class="modal-title text-center">Enter Details</h5>

              </div>

              <!-- /modal-header -->

              <!-- modal-body -->

              <div class="modal-body">

                <!-- form -->

                 <form  id="info_form" name="info_form" role="form" action="#" method="post" enctype="multipart/form-data">

                  <div class="form-group col-sm-12">

                    <label class="control-label"><span class="glyphicon glyphicon-asterisk required-error"></span>Name</label>

                    <input class="form-control alphabets nameval" required="required" id="name" name="name" placeholder="Enter Name" type="text"> <span class="error_Msg" id="spnname">Please enter Name</span>

                  </div>

                  <div class="form-group col-sm-12">

                    <label class="control-label"><span class="glyphicon glyphicon-asterisk required-error"></span>E-Mail</label>

                    <input class="form-control email_Id" id="email_Id" required="required" name="email_Id" placeholder="abc@abcde.com" type="email"> <span class="error_Msg" id="spnemail_Id">Please enter E-mail ID</span>

                  </div>

                  <div class="form-group col-sm-12">

                    <label class="control-label"><span class="glyphicon glyphicon-asterisk required-error"></span>Position Applying For</label>

                    <!--<input type="text" class="form-control alphabets" name="position" id="position" placeholder="Job Title" required> -->

                    <select class="form-control position" required="required" name="position" id="position">

                      <option>

                        Select Position

                      </option>

                      <option value=" Accountant Executive">

                        Accountant Executive

                      </option>

                      <option value="  Brand Marketing">

                        Brand Marketing

                      </option>

                      <option value="Business Analyst">

                        Business Analyst

                      </option>

                      <option value="Chartered Accountant">

                        Chartered Accountant

                      </option>

                      <option value="  Creative Head">

                        Creative Head

                      </option>

                      <option value="  Digital Marketing">

                        Digital Marketing

                      </option>

                      <option value=" Hybrid Mobile Developer">

                        Hybrid Mobile Developer

                      </option>

                      <option value=" Magento Developer">

                        Magento Developer

                      </option>

                      <option value="Mongo DBA">

                        Mongo DBA

                      </option>

                      <option value=" Purchase Executive">

                        Purchase Executive

                      </option>

                      <option value="Python Developer">

                        Python Developer

                      </option>

                      <option value=" Sales Executive">

                        Sales Executive

                      </option>

                      <option value="Tele Marketing Executive">

                        Tele Marketing Executive

                      </option>

                      <option value="   UI Developer">

                        UI Developer

                      </option>

                    </select> <span class="error_Msg" id="spnposition">Please select Position</span>

                  </div>

                  <div class="form-group col-sm-12">

                    <label class="control-label"><span class="glyphicon glyphicon-asterisk required-error"></span>Mobile No</label>

                    <input class="form-control phoneNumber" id="phoneNumber" required="required" name="phoneNumber" placeholder="Mobile No" type="text"> <span class="error_Msg" id="spnphoneNumber">Please enter Mobile No</span>

                  </div>

                  <div class="form-group col-sm-12">

                    <label class="control-label"><span class="glyphicon glyphicon-asterisk required-error"></span>Please Upload Resume</label>

                    <input class="form-control fileupload" id="fileUpload" name="fileUpload" required="required" type="file"> <span class="error_Msg" id="spnfileUpload">Please Select Upload Resume</span>

                  </div>

                  <div class="form-group col-sm-12">
					<div class="col-sm-offset-5 col-sm-4">
                    <button class="gst-button sendBtn btn btn-default" name="btn-submit" id="btn-submit" type="submit">Submit &nbsp;&nbsp;<span class="glyphicon glyphicon-send"></span></button>

                  </div>

                </form>

                <!-- /form -->

              </div>

              <!-- /modal-body -->

            </div>

            <!-- /modal content-->

          </div>

          <!-- /modal-dialog -->

        </div>

</div>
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
    function scroll_to_div(div_id) {
      $('html,body').animate({
          scrollTop: $("#" + div_id).offset().top
        },
        'slow');
    }
    $(document).ready(function() {
      function toggleIcon(e) {
        $(e.target)
          .prev('.panel-heading')
          .find(".more-less")
          .toggleClass('glyphicon-plus glyphicon-minus');
      }
      $('.panel-group').on('hidden.bs.collapse', toggleIcon);
      $('.panel-group').on('shown.bs.collapse', toggleIcon);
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