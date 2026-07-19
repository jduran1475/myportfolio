<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="description" content="Welcome to Camp of Equisites (Outlaw), observe and join us, F2P and fast pace gearing.">
   <meta name="viewport" content="width=device-width, initial-scale=1">
  
   <script>
    function includeHTML() {
      var z, i, elmnt, file, xhttp;
      /*loop through a collection of all HTML elements:*/
      z = document.getElementsByTagName("*");
      for (i = 0; i < z.length; i++) {
        elmnt = z[i];
        /*search for elements with a certain atrribute:*/
        file = elmnt.getAttribute("w3-include-html");
        if (file) {
          /*make an HTTP request using the attribute value as the file name:*/
          xhttp = new XMLHttpRequest();
          xhttp.onreadystatechange = function() {
            if (this.readyState == 4) {
              if (this.status == 200) {elmnt.innerHTML = this.responseText;}
              if (this.status == 404) {elmnt.innerHTML = "Page not found.";}
              /*remove the attribute, and call this function once more:*/
              elmnt.removeAttribute("w3-include-html");
              includeHTML();
            }
          }      
          xhttp.open("GET", file, true);
          xhttp.send();
          /*exit the function:*/
          return;
        }
      }
    };
    </script>
<!-- Title -->
<title>Camp Of Exquisites</title>

<!-- Favicon -->
<link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">


<!-- CSS Here -->
   <!-- MagnificPopup.css -->
   <link rel="stylesheet" href="assets/css/magnific-popup.css">
   <!-- SlickNav.css -->
   <link rel="stylesheet" href="assets/css/slicknav.min.css">
   <!-- Owl.carousel.css -->
   <link rel="stylesheet" href="assets/css/owl.carousel-2.3.4.min.css">
   <!-- Fontawesome.css -->
   <link rel="stylesheet" href="assets/css/fontawesome-free-5.12.0.min.css">
   <!-- Bootstrap.css -->
   <link rel="stylesheet" href="assets/css/bootstrap-4.3.1.min.css">
   <!-- Default.css -->
   <link rel="stylesheet" href="assets/css/default.css">
   <!-- Style.css -->
   <link rel="stylesheet" href="assets/css/style.css">
   <!-- Responsive.css -->
   <link rel="stylesheet" href="assets/css/responsive.css">

   <!-- ColorNip.css -->
   <link rel="stylesheet" href="assets/css/colornip.min.css">
   <link id="theme" rel="stylesheet" href="assets/css/theme-colors/theme-default.css">

    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css">
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.slim.min.js"></script>
    <script type="text/javascript" src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>

   <!-- Jquery -->
   <script src="assets/js/jquery-3.4.1.min.js"></script>

   <script src="https://www.google.com/recaptcha/api.js"></script>

</head>
<body>
    <!--Splash Screen-->
    <div id="overlayz" align="center" style="background:url('assets/img/lightning.gif'); background-position: center; background-repeat: no-repeat; background-size: cover;">
        <img src="assets/img/dko_new_logo.png" alt="Camp of Exquisites">
    </div>

    <div w3-include-html="content/navbar.html"></div> 

    <!-- Start Slider Area -->
    <div class="slider-area">
        <div class="container-fluid p-0">
            <div class="row no-gutters">
                <div class="col-12">
                    <div class="slider-carousel owl-carousel">
                        <div class="single-slider slider-bg-2 text-center">
                            <div class="slider-inner">
                                <h1>Tournaments</h1>
                                <h5>Weekly PVP's,  Siege War,  DKSQ, Party Matches,  Battle Royale  and  PK's.</h5>                                
                                <a class="btn get-started-btn text-light" data-toggle="modal" data-target="#downloads">Join Us Now</a>
                            </div>
                        </div>
                        <div class="single-slider slider-bg-1 text-center">
                            <div class="slider-inner">
                                <h1>Active Server</h1>
                                <h5>High Drop Rates,  High upgrade chance,  Farmable Dshops,  Grand Meister Skills  and  Many more ..</h5>
                                <a class="btn get-started-btn text-light" data-toggle="modal" data-target="#patches">View Latest Patch Notes</a>
                            </div>
                        </div>
                        <div class="single-slider slider-bg-5 text-center">
                            <div class="slider-inner">
                                <h1>&nbsp&nbspDownload</h1>
                                <h5>Download,  Install  and  Play Dekaron Outlaw Now !</h5>
                                <a class="btn get-started-btn text-light" data-toggle="modal" data-target="#downloads">Download Now</a>
                            </div>
                        </div>
                        <div class="single-slider slider-bg-3 text-center">
                            <div class="slider-inner">
                                <h1>Vote for us on XtremeTop100</h1>
                                <h5>Free 500 dshop for every 50 votes accumulated from xtremetop100 .</h5>
                                <a class="btn get-started-btn" href="https://www.xtremetop100.com/in.php?site=1132370503" target="_blank">Vote Now</a>
                            </div>
                        </div>
                        <div class="single-slider slider-bg-4 text-center">
                            <div class="slider-inner">
                                <h1><i class="fab fa-discord"></i>&nbsp&nbspDiscord</h1>
                                <h5>Join our discord community to notify non-web topics.</h5>
                                <a class="btn get-started-btn" href="https://discord.gg/XxyVCNhf7d" target="_blank">Join Discord Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Slider Area -->

    <div style=" background:url('assets/img/lightning.gif'); background-position: center; background-repeat: no-repeat; background-size: cover;">
        
        <!-- Start Server Time and Status Area -->
        <div class="hire-us-area  js--sticky-menu">
            <div class="container">
                <div class="row" align="center">
                    <div class="col-lg-4 col-md-9 col-12">
                        <div class="hire-us-content" style="color:white;">
                            Server Time<br><br>
                            <iframe style="pointer-events: none" src="https://free.timeanddate.com/clock/i7t7qu11/n4214/fs18/fcfff/tct/pct/pa8/tt0/tw1/th2/ta1/tb4" frameborder="0" width="226" height="58" allowtransparency="true"></iframe>

                        </div>  
                    </div>
                    <div class="col-lg-4 col-md-9 col-12">
                        <div class="hire-us-content" style="color:white;">
                            Server Status<br> 
                            <i class="fa fa-circle" style="color:rgb(56, 192, 3);"></i>&nbspOnline
                            <br><br>
                            Server Location<br>
                            Singapore<br><br>
                        </div>  
                    </div>
                    <div class="col-lg-4 col-md-9 col-12">
                        <div class="hire-us-content" style="color:white;">
                            Local Time<br><br>
                            <iframe style="pointer-events: none" src="https://free.timeanddate.com/clock/i7t7qu11/n236/fs18/fcfff/tct/pct/pa8/tt0/tw1/th2/ta1/tb4" frameborder="0" width="226" height="58" allowtransparency="true"></iframe>
                        </div>  
                    </div>
                </div>
            </div>
        </div>
        <!-- End Server Time and Status Area -->
        <div w3-include-html="content/patch_gallery.html"></div>

    </div>
    
    <!-- Start Mini Gallery Area -->
    <div class="latest-project-area maroon-bg pt-70 pb-70" id="portfolio">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-70">
                    <div class="section-title">
                        <h4>Events and Memories</h4>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="project-carousel owl-carousel text-center">
                        <div class="single-project gal-bg-1">
                        </div>
                        <div class="single-project gal-bg-2">
                        </div>
                        <div class="single-project gal-bg-3">
                        </div>
                        <div class="single-project gal-bg-4">
                        </div>
                        <div class="single-project gal-bg-5">
                        </div>
                        <div class="single-project gal-bg-6">
                        </div>
                        <div class="single-project gal-bg-7">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Mini Gallery Area -->

    <div w3-include-html="content/whyplayoutlaw.html"></div>

    <div w3-include-html="content/footer.html"></div>

    <div w3-include-html="content/copyrights/copyrights.html"></div> 

    <!--Start Modals-->
    <div w3-include-html="content/game_guide.html"></div> 

    <div w3-include-html="content/download.html"></div> 

    <div w3-include-html="content/patch.html"></div> 

    <div w3-include-html="content/screenshots.html"></div> 

    <?php 
        include "content/support.php";
    ?>
    
    <!--End Modals-->
    <script>
    includeHTML();
    </script>

<!-- JS -->
   <!-- Popper.js -->
   <script src="assets/js/popper.min.js"></script>
   <!-- Bootstrap.js -->
   <script src="assets/js/bootstrap-4.3.1.min.js"></script>
   <!-- Modernizr.js -->
   <script src="assets/js/vendor/modernizr-3.5.0.min.js"></script>
   <!-- Owl.Carousel.js -->
   <script src="assets/js/vendor/owl.carousel-2.3.4.min.js"></script>
   <script src="assets/js/vendor/owl.carousel2.thumbs.min.js"></script>
   <!-- Waypoints.js -->
   <script src="assets/js/vendor/waypoints-4.0.1.min.js"></script>
   <!-- ColorNip.js -->
   <script src="assets/js/vendor/colornip.min.js"></script>
   <!-- SlickNav.js -->
   <script src="assets/js/vendor/slicknav.min.js"></script>
   <!-- ScrollUp.js -->
   <script src="assets/js/vendor/jquery.scrollUp.min.js"></script>
   <!-- MagnificPopup.js -->
   <script src="assets/js/vendor/magnific-popup.min.js"></script>

   <!-- Main.js -->
   <script src="assets/js/main.js"></script>
   <script>
    $.fn.center = function () {
    this.css("position","absolute");
    this.css("top", Math.max(0, (
        ($(window).height() - $(this).outerHeight()) / 2) + 
        $(window).scrollTop()) + "px"
    );
    this.css("left", Math.max(0, (
        ($(window).width() - $(this).outerWidth()) / 2) + 
        $(window).scrollLeft()) + "px"
    );
    return this;
    }

    $("#overlayz").show();
    $("#overlayz-content").show().center();

    setTimeout(function(){    
    $("#overlayz").fadeOut();
    }, 5000);
   </script>
</body>
</html>
