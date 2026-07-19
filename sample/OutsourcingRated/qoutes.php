<!-- Modal -->
<div class="modal fade" id="myModal" role="dialog"> 
        <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            
            <div class="modal-body">
                <!-- <div class="row">
                    <div class="col-6">
                        <img src="img/qoute_banner.png" class="rounded" style="width:100%;height:auto;">
                    </div> -->
                    <div class="col-12 center">
                        <div class="container-fluid">
                            <div class="row justify-content-center pad-qoute">
                                <div class="col-11 col-sm-11 col-md-11 col-lg-11 col-xl-11 text-center p-2 mt-3 mb-2">
                                    <div class=" px-0 pt-4 pb-0 mt-3 mb-3">
                                        <form id="msform" action="email.php" method="post">
                                            <fieldset>
                                                <h1 id="heading blue">Get your free qoutes now!</h1>
                                                <h1 id="heading">Let’s get started!</h1>
                                                <p>How many staff do you need to outsource?</p>
                                                <div class="form-card bg-transparent">
                                                    <div class="radio-tile-group">
                                                        <div class="input-container">
                                                        <input id="staff1" class="radio-button" name="staff1" type="radio" value="1-2 staff" required/>
                                                        <div class="radio-tile">
                                                            <div class="icon staff1-icon">
                                                            </div>
                                                            <label for="staff1" class="radio-tile-label">1-2 staff</label>
                                                        </div>
                                                        </div>

                                                        <div class="input-container">
                                                        <input id="staff2" class="radio-button" name="staff1" type="radio" value="3-10 staff" required/>
                                                        <div class="radio-tile">
                                                            <div class="icon staff2-icon">
                                                            </div>
                                                            <label for="staff2" class="radio-tile-label">3-10 staff</label>
                                                        </div>
                                                        </div>

                                                        <div class="input-container">
                                                        <input id="staff2\3" class="radio-button" name="staff1" type="radio" value="11-20 staff" required/>
                                                        <div class="radio-tile">
                                                            <div class="icon staff3-icon">
                                                            </div>
                                                            <label for="staff3" class="radio-tile-label">11-20 staff</label>
                                                        </div>
                                                        </div>

                                                        <div class="input-container">
                                                        <input id="staff4" class="radio-button" name="staff1" type="radio" value="21-50 staff" required/>
                                                        <div class="radio-tile">
                                                            <div class="icon staff4-icon">
                                                            </div>
                                                            <label for="staff4" class="radio-tile-label">21-50 staff</label>
                                                        </div>
                                                        </div>

                                                        <div class="input-container">
                                                        <input id="staff5" class="radio-button" name="staff1" type="radio" value="50+ staff" required/>
                                                        <div class="radio-tile">
                                                            <div class="icon staff5-icon">
                                                            </div>
                                                            <label for="staff5" class="radio-tile-label">50+ staff</label>
                                                        </div>
                                                        </div>

                                                        <div class="input-container">
                                                        <input id="staff6" class="radio-button" name="staff1" type="radio" value="Other staff" required/>
                                                        <div class="radio-tile">
                                                            <div class="icon staff6-icon">
                                                            </div>
                                                            <label for="staff6" class="radio-tile-label">Other staff</label>
                                                        </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                    <button type="button" class="next action-button bg-secondary float-left rounded" data-dismiss="modal">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-box-arrow-left" viewBox="0 0 16 16">
                                                        <path fill-rule="evenodd" d="M6 12.5a.5.5 0 0 0 .5.5h8a.5.5 0 0 0 .5-.5v-9a.5.5 0 0 0-.5-.5h-8a.5.5 0 0 0-.5.5v2a.5.5 0 0 1-1 0v-2A1.5 1.5 0 0 1 6.5 2h8A1.5 1.5 0 0 1 16 3.5v9a1.5 1.5 0 0 1-1.5 1.5h-8A1.5 1.5 0 0 1 5 12.5v-2a.5.5 0 0 1 1 0v2z"/>
                                                        <path fill-rule="evenodd" d="M.146 8.354a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L1.707 7.5H10.5a.5.5 0 0 1 0 1H1.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3z"/>
                                                    </svg>&nbspExit
                                                    </button> 
                                                    <button type="button" name="next" class="next action-button rounded">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-arrow-right-circle" viewBox="0 0 16 16">
                                                        <path fill-rule="evenodd" d="M1 8a7 7 0 1 0 14 0A7 7 0 0 0 1 8zm15 0A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H4.5z"/>
                                                        </svg>&nbspNext
                                                    </button>
                                            </fieldset>
                                            <fieldset>
                                                <h2 id="heading">Let’s get to know each other</h2>
                                                <p>How big is your company?</p>
                                                <div class="form-card bg-transparent">
                                                    <div class="radio-tile-group">
                                                        <div class="input-container">
                                                        <input id="staff1" class="radio-button" type="radio" name="staff2" value="1-2 staff" required/>
                                                        <div class="radio-tile">
                                                            <div class="icon staff1-icon">
                                                            </div>
                                                            <label for="staff1" class="radio-tile-label">1-2 staff</label>
                                                        </div>
                                                        </div>

                                                        <div class="input-container">
                                                        <input id="staff2" class="radio-button" type="radio" name="staff2" value="3-10 staff" required/>
                                                        <div class="radio-tile">
                                                            <div class="icon staff2-icon">
                                                            </div>
                                                            <label for="staff2" class="radio-tile-label">3-10 staff</label>
                                                        </div>
                                                        </div>

                                                        <div class="input-container">
                                                        <input id="staff3" class="radio-button" type="radio" name="staff2" value="11-20 staff" required/>
                                                        <div class="radio-tile">
                                                            <div class="icon staff3-icon">
                                                            </div>
                                                            <label for="staff3" class="radio-tile-label">11-20 staff</label>
                                                        </div>
                                                        </div>

                                                        <div class="input-container">
                                                        <input id="staff4" class="radio-button" type="radio" name="staff2" value="11-50 staff" required/>
                                                        <div class="radio-tile">
                                                            <div class="icon staff4-icon">
                                                            </div>
                                                            <label for="staff4" class="radio-tile-label">21-50 staff</label>
                                                        </div>
                                                        </div>

                                                        <div class="input-container">
                                                        <input id="staff5" class="radio-button" type="radio" name="staff2" value="50-100 staff" required/>
                                                        <div class="radio-tile">
                                                            <div class="icon staff5-icon">
                                                            </div>
                                                            <label for="staff5" class="radio-tile-label">50-100 staff</label>
                                                        </div>
                                                        </div>

                                                        <div class="input-container">
                                                        <input id="staff6" class="radio-button" type="radio" name="staff2" value="100+ staff" required/>
                                                        <div class="radio-tile">
                                                            <div class="icon staff6-icon">
                                                            </div>
                                                            <label for="staff6" class="radio-tile-label">100+ staff</label>
                                                        </div>
                                                        </div>
                                                    </div>
                                                </div><br>
                                                <p>What sector is your business in?</p>
                                                <div class="form-card bg-transparent">
                                                    <select class="form-control center" style="width:100%;" name="bus_in" aria-label="Default select example" required>
                                                        <option disabled="disabled" selected="selected" value="">Select sector...</option>
                                                        <option value="advertising-and-pr">Advertising &amp; PR</option>
                                                        <option value="construction-renovation">Construction Renovation</option>
                                                        <option value="digital-marketing">Digital Marketing</option>
                                                        <option value="ecommerce">Ecommerce</option>
                                                        <option value="education">Education</option>
                                                        <option value="energy">Energy</option>
                                                        <option value="entertainment">Entertainment</option>
                                                        <option value="financial-services">Financial Services</option>
                                                        <option value="food-beverage">Food &amp; Beverage</option>
                                                        <option value="game-dev-support">Game Dev &amp; Support</option>
                                                        <option value="government">Government</option>
                                                        <option value="hardware-tech-it">Hardware Tech/IT</option>
                                                        <option value="health-care">Healthcare</option>
                                                        <option value="hospitality">Hospitality</option>
                                                        <option value="legal">Legal</option>
                                                        <option value="manufacturing">Manufacturing</option>
                                                        <option value="media-publishing">Media Publishing</option>
                                                        <option value="non-profit">Non Profit</option>
                                                        <option value="pharmaceutical">Pharmaceutical</option>
                                                        <option value="public-utilities">Public Utilities</option>
                                                        <option value="real-estate">Real Estate</option>
                                                        <option value="recruiting-staffing">Recruiting Staffing</option>
                                                        <option value="retail">Retail</option>
                                                        <option value="software-tech-it">Software Tech/IT</option>
                                                        <option value="telecoms">Telecoms</option>
                                                        <option value="transportation">Transportation</option>
                                                        <option value="travel">Travel</option>
                                                        <option value="other">Other sector</option>
                                                    </select>
                                                </div><br>

                                                    <button type="button" class="next action-button bg-secondary float-left rounded" data-dismiss="modal">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-box-arrow-left" viewBox="0 0 16 16">
                                                        <path fill-rule="evenodd" d="M6 12.5a.5.5 0 0 0 .5.5h8a.5.5 0 0 0 .5-.5v-9a.5.5 0 0 0-.5-.5h-8a.5.5 0 0 0-.5.5v2a.5.5 0 0 1-1 0v-2A1.5 1.5 0 0 1 6.5 2h8A1.5 1.5 0 0 1 16 3.5v9a1.5 1.5 0 0 1-1.5 1.5h-8A1.5 1.5 0 0 1 5 12.5v-2a.5.5 0 0 1 1 0v2z"/>
                                                        <path fill-rule="evenodd" d="M.146 8.354a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L1.707 7.5H10.5a.5.5 0 0 1 0 1H1.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3z"/>
                                                    </svg>&nbspExit
                                                    </button> 
                                                    <button type="button" name="next" class="next action-button rounded">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-arrow-right-circle" viewBox="0 0 16 16">
                                                        <path fill-rule="evenodd" d="M1 8a7 7 0 1 0 14 0A7 7 0 0 0 1 8zm15 0A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H4.5z"/>
                                                        </svg>&nbspNext
                                                    </button>
                                                    <button type="button" name="previous" class="previous bg-secondary action-button-previous rounded"> 
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-arrow-left-circle" viewBox="0 0 16 16">
                                                        <path fill-rule="evenodd" d="M1 8a7 7 0 1 0 14 0A7 7 0 0 0 1 8zm15 0A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-4.5-.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5z"/>
                                                        </svg>&nbspBack
                                                    </button>
                                            </fieldset>
                                            <fieldset>
                                                <h2 id="heading">About your needs</h2>
                                                <p>What roles are you looking to outsource?</p>
                                                <div class="form-card bg-transparent">
                                                    <input type="text" class="fontz form-control center" name="out1" style="width:100%; font-family: Arial, Helvetica, sans-serif;"  placeholder="E.g., customer support, graphic design, etc." required/>
                                                </div>
                                                <p>What’s one question you want to be answered?</p>
                                                <div class="form-card bg-transparent">
                                                    <input type="text" class="fontz form-control center" name="out2" style="width:100%; font-family: Arial, Helvetica, sans-serif;"  placeholder="E.g., I need staff that can work on our timezone.." required/>
                                                </div>
                                                <p>Anything else you’d like to discuss?</p>
                                                <div class="form-card bg-transparent">
                                                    <textarea class="fontz form-control center" name="out3" style="width:100%; font-family: Arial, Helvetica, sans-serif;" required></textarea>
                                                </div><br>
                                                    <button type="button" class="next action-button bg-secondary float-left rounded" data-dismiss="modal">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-box-arrow-left" viewBox="0 0 16 16">
                                                        <path fill-rule="evenodd" d="M6 12.5a.5.5 0 0 0 .5.5h8a.5.5 0 0 0 .5-.5v-9a.5.5 0 0 0-.5-.5h-8a.5.5 0 0 0-.5.5v2a.5.5 0 0 1-1 0v-2A1.5 1.5 0 0 1 6.5 2h8A1.5 1.5 0 0 1 16 3.5v9a1.5 1.5 0 0 1-1.5 1.5h-8A1.5 1.5 0 0 1 5 12.5v-2a.5.5 0 0 1 1 0v2z"/>
                                                        <path fill-rule="evenodd" d="M.146 8.354a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L1.707 7.5H10.5a.5.5 0 0 1 0 1H1.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3z"/>
                                                    </svg>&nbspExit
                                                    </button> 
                                                    <button type="button" name="next" class="next action-button rounded">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-arrow-right-circle" viewBox="0 0 16 16">
                                                        <path fill-rule="evenodd" d="M1 8a7 7 0 1 0 14 0A7 7 0 0 0 1 8zm15 0A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H4.5z"/>
                                                        </svg>&nbspNext
                                                    </button>
                                                    <button type="button" name="previous" class="previous bg-secondary action-button-previous rounded"> 
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-arrow-left-circle" viewBox="0 0 16 16">
                                                        <path fill-rule="evenodd" d="M1 8a7 7 0 1 0 14 0A7 7 0 0 0 1 8zm15 0A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-4.5-.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5z"/>
                                                        </svg>&nbspBack
                                                    </button>
                                            </fieldset>
                                            <fieldset>
                                                <h2 id="heading">Great! Whom should we send it to?</h2>
                                                <div class="row">
                                                    <div class="col-6">
                                                        <p>First Name</p>
                                                        <div class="form-card bg-transparent">
                                                            <input type="text" class="fontz form-control center" name="first_name" style="width:100%; font-family: Arial, Helvetica, sans-serif;"  placeholder="E.g., Jason" required/>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <p>Last Name</p>
                                                        <div class="form-card bg-transparent">
                                                            <input type="text" class="fontz form-control center" name="last_name" style="width:100%; font-family: Arial, Helvetica, sans-serif;"  placeholder="E.g., David" required/>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-6">
                                                        <p>Email address</p>
                                                        <div class="form-card bg-transparent">
                                                            <input type="email" class="fontz form-control center" name="email" style="width:100%; font-family: Arial, Helvetica, sans-serif;"  placeholder="Your business email" required/>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <p>Phone number</p>
                                                        <div class="form-card bg-transparent">
                                                            <link href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/8.4.6/css/intlTelInput.css" rel="stylesheet" />   
                                                            <div class="input-group">
                                                                <input type="tel" id="phone" class="form-control center" name="phone"  style="width:120%; padding:1rem 1rem 1rem 3rem; font-family: Arial, Helvetica, sans-serif;" required/>
                                                            </div>
                                                            <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
                                                            <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/8.4.7/js/intlTelInput.js"></script>
                                                            <script>
                                                                $("#phone").intlTelInput({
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
                                                    <button name="submit_qoutes" class=" action-button rounded">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-send" viewBox="0 0 16 16">
                                                        <path d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 10.07l2.761 4.338L14.13 2.576 6.636 10.07Zm6.787-8.201L1.591 6.602l4.339 2.76 7.494-7.493Z"/>
                                                    </svg>&nbspSend
                                                    </button>
                                                    <button type="button" name="previous" class="previous bg-secondary action-button-previous rounded"> 
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-arrow-left-circle" viewBox="0 0 16 16">
                                                        <path fill-rule="evenodd" d="M1 8a7 7 0 1 0 14 0A7 7 0 0 0 1 8zm15 0A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-4.5-.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5z"/>
                                                        </svg>&nbspBack
                                                    </button>
                                            </fieldset>
                                            
                                            <div class="progress">
                                                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>  <!-- fieldsets -->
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