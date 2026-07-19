<!-- Modal -->
<div class="modal fade" id="myModal1" role="dialog"> 
        <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            
            <div class="modal-body">
                <div class="row">
                    <div class="col-12 center">
                        <div class="container-fluid">
                            <div class="row justify-content-center pad-qoute">
                                <div class="col-11 col-sm-11 col-md-11 col-lg-11 col-xl-11 text-center p-2 mt-3 mb-2">
                                    <div class=" px-0 pt-4 pb-0 mt-3 mb-3">
                                        <form id="msform" action="email.php" method="post">
                                            <h1 id="heading blue">Book a call now!</h1>
                                            <h2 id="heading">Great! Whom should we send it to?</h2>
                                                <div class="row">
                                                    <div class="col-6">
                                                        <p>First Name</p>
                                                        <div class="form-card">
                                                            <input type="text" class="fontz form-control center" name="first_name1" style="width:100%; font-family: Arial, Helvetica, sans-serif;"  placeholder="E.g., Jason" required/>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <p>Last Name</p>
                                                        <div class="form-card">
                                                            <input type="text" class="fontz form-control center" name="last_name1" style="width:100%; font-family: Arial, Helvetica, sans-serif;"  placeholder="E.g., David" required/>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-6">
                                                        <p>Email address</p>
                                                        <div class="form-card">
                                                            <input type="email" class="fontz form-control center" name="email1" style="width:100%; font-family: Arial, Helvetica, sans-serif;"  placeholder="Your business email" required/>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <p>Phone number</p>
                                                        <div class="form-card">
                                                            <link href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/8.4.6/css/intlTelInput.css" rel="stylesheet" />   
                                                            <div class="input-group">
                                                                <input type="tel" id="phone1" class="form-control center" name="phone1"  style="width:125%; padding:1rem 1rem 1rem 3rem; font-family: Arial, Helvetica, sans-serif;" required/>
                                                            </div>
                                                            <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
                                                            <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/8.4.7/js/intlTelInput.js"></script>
                                                            <script>
                                                                $("#phone1").intlTelInput({
                                                                    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/8.4.6/js/utils.js"
                                                                });
                                                            </script>
                                                        </div>
                                                    </div>
                                                </div>
                                                <br>
                                                    <button type="button" class="next action-button bg-secondary float-left rounded" data-dismiss="modal">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-box-arrow-left" viewBox="0 0 16 16">
                                                        <path fill-rule="evenodd" d="M6 12.5a.5.5 0 0 0 .5.5h8a.5.5 0 0 0 .5-.5v-9a.5.5 0 0 0-.5-.5h-8a.5.5 0 0 0-.5.5v2a.5.5 0 0 1-1 0v-2A1.5 1.5 0 0 1 6.5 2h8A1.5 1.5 0 0 1 16 3.5v9a1.5 1.5 0 0 1-1.5 1.5h-8A1.5 1.5 0 0 1 5 12.5v-2a.5.5 0 0 1 1 0v2z"/>
                                                        <path fill-rule="evenodd" d="M.146 8.354a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L1.707 7.5H10.5a.5.5 0 0 1 0 1H1.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3z"/>
                                                    </svg>&nbspExit
                                                    </button> 
                                                    <button name="submit_bookcall" class=" action-button rounded">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-send" viewBox="0 0 16 16">
                                                        <path d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 10.07l2.761 4.338L14.13 2.576 6.636 10.07Zm6.787-8.201L1.591 6.602l4.339 2.76 7.494-7.493Z"/>
                                                    </svg>&nbspSend
                                                    </button>
                                        </form>
                                    </div>
                                </div>
                            </div>   
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
        </div>
    </div>
    <!-- end of modal -->

    <script>
        $(document).ready(function(){

        var current_fs, next_fs, previous_fs; //fieldsets
        var opacity;
        var current = 1;
        var steps = $("fieldset").length;

        setProgressBar(current);

        $(".next").click(function(){

        current_fs = $(this).parent();
        next_fs = $(this).parent().next();

        //Add Class Active
        $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");

        //show the next fieldset
        next_fs.show();
        //hide the current fieldset with style
        current_fs.animate({opacity: 0}, {
        step: function(now) {
        // for making fielset appear animation
        opacity = 1 - now;

        current_fs.css({
        'display': 'none',
        'position': 'relative'
        });
        next_fs.css({'opacity': opacity});
        },
        duration: 500
        });
        setProgressBar(++current);
        });

        $(".previous").click(function(){

        current_fs = $(this).parent();
        previous_fs = $(this).parent().prev();

        //Remove class active
        $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");

        //show the previous fieldset
        previous_fs.show();

        //hide the current fieldset with style
        current_fs.animate({opacity: 0}, {
        step: function(now) {
        // for making fielset appear animation
        opacity = 1 - now;

        current_fs.css({
        'display': 'none',
        'position': 'relative'
        });
        previous_fs.css({'opacity': opacity});
        },
        duration: 500
        });
        setProgressBar(--current);
        });

        function setProgressBar(curStep){
        var percent = parseFloat(100 / steps) * curStep;
        percent = percent.toFixed();
        $(".progress-bar")
        .css("width",percent+"%")
        }

        $(".submit").click(function(){
        return false;
        })

        });
    </script>