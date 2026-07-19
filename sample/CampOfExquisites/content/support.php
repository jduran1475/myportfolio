<!-- support -->
<div class="modal fade" id="support" role="dialog" style="background:url('assets/img/lightning.gif'); background-position: center; background-repeat: no-repeat; background-size: cover;">
        <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
            <h4 class="modal-title" alight="center"><i class="fa fa-ticket"></i>&nbsp&nbspSupport Ticket / Donations</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                    <div class="ibox-content m-b-sm border-bottom text-center">
                        <span>Send us your support / thoughts to the game. Fill out all necessary informations.</span>
                    </div>
                    <form action="email-script.php" method="post" class="form-signin">
                    <div class="form-row">
                        <div class="col-lg-4">
                            <input type="text" class="form-control bg-light" name="ign" id="ign" placeholder="Enter IGN (In Game Name)" name="ign" required>
                        </div>
                        <div class="col-lg-4">
                            <input type="text" class="form-control bg-light" name="disc" id="disc" placeholder="Enter Discord Username#0000" name="disc" required>
                        </div>
                        <div class="col-lg-4">
                            <input type="email" class="form-control bg-light" name="fromEmail" id="fromEmail" placeholder="Enter Email" name="email" required>
                        </div>
                    </div>
                    <br>
                    <div class="form-row">
                        <div class="col-lg-6">
                            Title : &nbsp
                            <select id="subject" name="subject" class="form-control bg-light" onchange="showDiv('hidden_div', this)" required>
                                <option value="Support Ticket">Support Ticket</option>
                                <option value="Donations">Donations</option>
                            </select>
                        </div>
                    </div>
                    <div id="hidden_div"><br>
                    <pre>
                    Donation Coin Package

                    ► DC10 - $10 – 15,300 DSHOP COIN
                    ► DC20 - $20 – 35,000 DSHOP COIN (900 BONUS)
                    ► DC25 - $25 – 42,000 DSHOP COIN (1250 BONUS)
                    ► DC50 - $50 – 75,000 DSHOP COIN (5000 BONUS)
                    ► DC75 - $75 – 95,600 DSHOP COIN (6000 BONUS)
                    ► DC100 - $100 – 130,600 DSHOP COIN (7500 BONUS)

                    Equipment Package

                    ► EQ10 - $10 - Teragrace Belt and Armlet +9 Clean/No Option
                    ► EQ18 - $18 - Teragrace Belt and Armlet +9 Perfect Option
                    ► EQ20 - $20 - Teragrace +10 Clean/No Option (End-Game Set) of choice.
                    ► EQ40 - $40 - Teragrace +10 Perfect Option (End-Game Set) of choice. - (Self Custom Option)

                    Accessories Package

                    ► AC25P - $25 – 3x Parca Tears
                    ► AC25Z - $25 – 3x Zeig Necklace
                    ► ACHP - $10 – Helion’ Protection
                    ► ACHD - $10 – Helion’s Dragon Ring of Choice (Str/Dex/Spr)
                    ► ACF60 - $60 – 3x (Parca Tears Or Zeig Necklace) + (Helion Protector and Helion’s Dragon Ring)

                    Helion Speed Boots V3

                    ► SV315 - $15 - Helion Speed Boots V3 +10 Clean/No Option
                    ► SV325 - $25 - Helion Speed Boots V3 +10 Perfect Option

                    Other Packs

                    ► LVWEP - $30 – Increase level to Max + 1pc 200 Weapon +10 (Full Socket | Clean no Gem)
                    ► LSWEP - $60 – Level Max + Full Teragrace Set +10 Clean | Full Socket & 1pc 200 Weapon +10 Clean(Full
                    Socket | Clean no Gem)
                    ► ACQ - $38 – 3x (Parca Tears or Zeig Necklace) + Perf Teragrace belt and arms full socket no gem
                    ► WEQMX - $100 – Level Max + Full Perfect Teragrace Set +10 Full Socket No gem with 1pc 200 Perf

                    Weapon +10 (Add $5 for Addition Weapon(Clean) | $10 for Perfect (Full Socket No Gem))
                    Add-ons
                    Note: This are some add-on’s that you can add on top of your donated package however it’s not available for
                    individual donation.

                    ► C9 - $5 – 9k dshop worth (costume of choice)
                    ► EM - $5 – Emblem of choice
                    ► WG - $5 – Wing of choice
                    ► C9PLUS - $8 – Any Costume of choice
                    ► D2B -$5 – 2B Worth of Dils
                    ► P2M - $5 – 2M Worth of Purchase Points (PP)
                    </pre>
                    </div>
                    <br>
                    <div class="form-row">
                        <div class="col-lg-12">
                            Message : &nbsp
                            <textarea id="message" name="message" class="form-control bg-light" rows="5" placeholder="Write us a message" id="comment" required></textarea>
                        </div>
                    </div>
                    <br>
                    <div class="g-recaptcha brochure__form__captcha" data-sitekey="6Ldavd8aAAAAALSKXd2m6YsNIRxcBGs1MUcJnx4K"></div>             
                    <br>
                    <div align="center">
                        <button type="submit" name="sendMailBtn" class="btn btn-primary">Submit</button>
                    </div>
                </form>
                
            </div>
            <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-arrow-right"></i>&nbsp&nbspBack</button>
            </div>
        </div>
        </div>
    </div>

    <script>
        function showDiv(divId, element) {
            document.getElementById(divId).style.display = element.value == "Donations" ? 'block' : 'none';
        }
    </script>
    <!-- support End --->