<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Outsourcing Rated is a free outsourcing guide directories for our aspiring business owners.">
    <meta name="author" content="Inovatik">

    <!-- OG Meta Tags to improve the way the post looks when you share the page on LinkedIn, Facebook, Google+ -->
	<meta property="og:site_name" content="" /> <!-- website name -->
	<meta property="og:site" content="" /> <!-- website link -->
	<meta property="og:title" content=""/> <!-- title shown in the actual shared post -->
	<meta property="og:description" content="" /> <!-- description shown in the actual shared post -->
	<meta property="og:image" content="" /> <!-- image link, make sure it's jpg -->
	<meta property="og:url" content="" /> <!-- where do you want your post to link to -->
	<meta property="og:type" content="article" />

    <!-- Website Title -->
    <title>Outsourcing Directory - Top Outsoucing Companies</title>
    
    <!-- Styles -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,400i,700&display=swap&subset=latin-ext" rel="stylesheet">
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/fontawesome-all.css" rel="stylesheet">
    <link href="css/swiper.css" rel="stylesheet">
	<link href="css/magnific-popup.css" rel="stylesheet">
	<link href="css/styles.css" rel="stylesheet">
    <link href="css/styles_2.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    
	
	<!-- Favicon  -->
    <link rel="icon" href="images/favicon.png">
</head>
<body data-spy="scroll" data-target=".fixed-top">
    
    <!-- Preloader -->
	<div class="spinner-wrapper">
        <div class="spinner">
            <div class="bounce1"></div>
            <div class="bounce2"></div>
            <div class="bounce3"></div>
        </div>
    </div>
    <!-- end of preloader -->
    

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">
        <div class="container">

            <!-- Text Logo - Use this if you don't have a graphic logo -->
            <!-- <a class="navbar-brand logo-text page-scroll" href="index.html">Tivo</a> -->

            <!-- Image Logo -->
            <a class="navbar-brand logo-image " href="index"><img style="height:70px;width:auto;" src="img/OR_logo.png"></img></a> 
            
            <!-- Mobile Menu Toggle Button -->
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExampleDefault" aria-controls="navbarsExampleDefault" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-awesome fas fa-bars"></span>
                <span class="navbar-toggler-awesome fas fa-times"></span>
            </button>
            <!-- end of mobile menu toggle button -->

            <div class="collapse navbar-collapse" id="navbarsExampleDefault">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link page-scroll" href="index">HOME <span class="sr-only">(current)</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link page-scroll" href="directory">DIRECTORIES</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link page-scroll" href="index#details">ABOUT US</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link page-scroll" data-toggle="modal" data-target="#myModal1" href="#"><b>BOOK A CALL</b></a>
                    </li>
                    <li class="nav-item">
                    <button type="button" class="btn-outlinez page-scroll" style="outline:none;" data-toggle="modal" data-target="#myModal"><b>Get Free Qoutes</b></button>
                    </li>
            </div>
        </div> <!-- end of container -->
    </nav> <!-- end of navbar -->
    <!-- end of navigation -->


    <!-- Header -->
    <header id="header" class="ex-headeri">
        <div class="container">
            <div class="row">
                <div class="col-12 col-12 col-xs-12 col-sm-12 col-md-6 col-lg-6">
                    <div class="image-container">
                        <div class="img-wrapper">
                            <img class="img-fluid" style="border-radius:5%; opacity:0.8;" src="img/hdr_4.jpg" alt="alternative">
                        </div> <!-- end of img-wrapper -->
                    </div> <!-- end of image-container -->
                </div> <!-- end of col -->
                <div class="col-12 col-12 col-xs-12 col-sm-12 col-md-6 col-lg-6" style="margin:auto;">
                    <div class="text-container">
                        <h1>Outsourcing Directory</h1>
                        <p class="p-large text-white">Your top reliable source for global outsourcing firms.</p>
                    </div> <!-- end of text-container -->
                </div> <!-- end of col -->
            </div> <!-- end of row -->
        </div> <!-- end of container -->
    </header> <!-- end of ex-header -->
    <!-- end of header -->


    <!-- Breadcrumbs -->
    <div class="ex-basic-1">
        <div class="container" style="max-width: 80rem;">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumbs">
                        <a href="index">Home</a><i class="fa fa-angle-double-right"></i><span>Outsourcing Directory</span>
                    </div> <!-- end of breadcrumbs -->
                </div> <!-- end of col -->
            </div> <!-- end of row -->
        </div> <!-- end of container -->
    </div> <!-- end of ex-basic-1 -->
    <!-- end of breadcrumbs -->

    <?php include 'qoutes.php';?>
    <?php include 'book_call.php';?>

    <!-- Terms Content -->
    <div class="ex-basic-2">
        <div class="container change-mob" style="max-width: 100rem;">
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-10">
                    <table id="example" class="table">
                        <thead>
                            <tr id="header_tb" class="hide_header">
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php include 'dir_list.php'; ?>
                        </tbody>
                        <tfoot>
                            <tr class="hide_header">
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-2 change-mob2">
                    <?php include 'filter_list.php';?>
                </div>
                
            </div>
        </div>
    
    </div> <!-- end of ex-basic -->
        <!-- end of terms content -->

    

      <!-- Footer -->
    <svg class="footer-frame" data-name="Layer 2" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" viewBox="0 0 1920 79"><defs><style>.cls-2{fill:#5f4def;}</style></defs><title>footer-frame</title><path class="cls-2" d="M0,72.427C143,12.138,255.5,4.577,328.644,7.943c147.721,6.8,183.881,60.242,320.83,53.737,143-6.793,167.826-68.128,293-60.9,109.095,6.3,115.68,54.364,225.251,57.319,113.58,3.064,138.8-47.711,251.189-41.8,104.012,5.474,109.713,50.4,197.369,46.572,89.549-3.91,124.375-52.563,227.622-50.155A338.646,338.646,0,0,1,1920,23.467V79.75H0V72.427Z" transform="translate(0 -0.188)"/></svg>
    <div class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="footer-col first">
                        <h4>About Outsourcing Companies</h4>
                        <p class="p-small">We're passionate about designing and developing one of the best marketing apps in the market</p>
                    </div>
                </div> <!-- end of col -->
                <div class="col-md-4">
                    <div class="footer-col middle">
                        <h4>Important Links</h4>
                        <ul class="list-unstyled li-space-lg p-small">
                            <li class="media">
                                <i class="fas fa-square"></i>
                                <div class="media-body">Our business partners <a class="white" href="#your-link">startupguide.com</a></div>
                            </li>
                            <li class="media">
                                <i class="fas fa-square"></i>
                                <div class="media-body">Read our <a class="white" href="terms-conditions.html">Terms & Conditions</a>, <a class="white" href="privacy-policy.html">Privacy Policy</a></div>
                            </li>
                        </ul>
                    </div>
                </div> <!-- end of col -->
                <div class="col-md-4">
                    <div class="footer-col last">
                        <h4>Contact</h4>
                        <ul class="list-unstyled li-space-lg p-small">
                            <li class="media">
                                <i class="fas fa-map-marker-alt"></i>
                                <div class="media-body">22 Innovative, San Francisco, CA 94043, US</div>
                            </li>
                            <li class="media">
                                <i class="fas fa-envelope"></i>
                                <div class="media-body"><a class="white" href="mailto:contact@tivo.com">info@outsourcingrated.com</a></div>
                            </li>
                            <li class="media">
                                <i class="fa fa-globe" style="margin:auto;" aria-hidden="true"></i>
                                <div class="media-body"><a class="white" href="#your-link">www.outsourcingrated.com</a></div>
                            </li>
                        </ul>
                    </div> 
                </div> <!-- end of col -->
            </div> <!-- end of row -->
        </div> <!-- end of container -->
    </div> <!-- end of footer -->  
    <!-- end of footer -->


    <!-- Copyright -->
    <div class="copyright">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <p class="p-small">Outsourcing Companies © 2021, <a href="https://inovatik.com">Source: Inovatik</a></p>
                </div> <!-- end of col -->
            </div> <!-- enf of row -->
        </div> <!-- end of container -->
    </div> <!-- end of copyright --> 
    <!-- end of copyright -->
    
    	
    <!-- Scripts -->
    <script src="js/jquery.min.js"></script> <!-- jQuery for Bootstrap's JavaScript plugins -->
    <script src="js/popper.min.js"></script> <!-- Popper tooltip library for Bootstrap -->
    <script src="js/bootstrap.min.js"></script> <!-- Bootstrap framework -->
    <script src="js/jquery.easing.min.js"></script> <!-- jQuery Easing for smooth scrolling between anchors -->
    <script src="js/swiper.min.js"></script> <!-- Swiper for image and text sliders -->
    <script src="js/jquery.magnific-popup.js"></script> <!-- Magnific Popup for lightboxes -->
    <script src="js/validator.min.js"></script> <!-- Validator.js - Bootstrap plugin that validates forms -->
    <script src="js/scripts.js"></script> <!-- Custom scripts -->
    <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#example').DataTable({
                "pagingType": "full_numbers", // "simple" option for 'Previous' and 'Next' buttons only
                "lengthMenu": [[ 10, 25, 50, -1 ], [ 10, 25, 50, "All"]]
            });
        } );

        $(document).ready(function(){
            $(".name").on("click", function() {
            name_list = []
            $("#example tr").hide()
            var flag = 1
            $("input:checkbox[name=name]:checked").each(function(){
                    flag = 0;
                    var value = $(this).val().toLowerCase();
                    $("#example tr").filter(function() {
                        if($(this).text().toLowerCase().indexOf(value) > -1)
                            $(this).show()
                            $("#header_tb").hide()
                    });
                });
                if(flag == 1)
                    $("#example tr").show()
                    $("#header_tb").hide()
                //document.getElementsByName('example_length')[0].selectedIndex = 3; 
            });
        });

        var isAllCheck = false;
        function togglecheckboxes(name){
            var cbarray = document.getElementsByName(name);

            for(var i = 0; i < cbarray.length; i++){

                cbarray[i].checked = isAllCheck
            }   
            isAllCheck = isAllCheck;   
            $("#example tr").show()
            $("#header_tb").hide()
            document.getElementsByName('example_length')[0].selectedIndex = 0;
        }
    </script>
    
</body>
</html>