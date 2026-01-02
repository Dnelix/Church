
    <div class="container">
        <div class="row contact-wrap">
            <div class="col-md-6 xs-padding">
                <div class="contact-info">
                    <h3>Get in touch</h3>
                    <p><?= $church->motto; ?></p>
                    <p><?= limit_text($church->about, 20); ?></p>
                    <ul>
                        <li><i class="ti-location-pin"></i> <?= $church->address.', '.$church->city.', '.$church->state.', '.$church->country; ?></li>
                        <li><i class="ti-mobile"></i> <?= $church->phone; ?></li>
                        <li><i class="ti-email"></i> <?= $church->email; ?></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6 xs-padding">
                <div class="contact-form">
                    <h3>Drop us a line</h3>
                    <p>Contact us for enquries, prayers, or counselling. We are always glad to hear from you.</p>

                    <form id="ajax_form" class="form-horizontal" onsubmit="return false;">
                        <div class="form-group colum-row row">
                            <div class="col-sm-6">
                                <input type="text" id="name" name="name" class="form-control" placeholder="Name"
                                    required="">
                            </div>
                            <div class="col-sm-6">
                                <input type="email" id="email" name="email" class="form-control" placeholder="Email"
                                    required="">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-12">
                                <textarea id="message" name="message" cols="30" rows="5" class="form-control message"
                                    placeholder="Message" required=""></textarea>
                            </div>
                        </div>
                        
                        <div id="response" role="alert"></div>

                        <div class="form-group row">
                            <div class="col-md-12">
                                <button id="submitbtn" class="default-btn" type="submit" onclick="contact('submitbtn')">Send Message</button>
                            </div>
                        </div>
                        
                    </form>
                </div>
            </div>
        </div>
    </div>

<script>
    function contact(btnid){
        const btn = _(btnid);
        const form = _("ajax_form");
        const resp = _("response");
        const app = "<?= $appURL; ?>";
        const cid = "<?= $church->id; ?>";

        var name = _("name").value.trim();
        var email = _("email").value.trim();
        var message = _("message").value.trim();
        if(name === "" || email === "" || message === ""){
            displayAlert(resp, false, ["Please fill all fields."]);
            return;
        }

        const payload = {
            cid: cid,
            name: name,
            email: email,
            message: message
        };

        var url = app + "controllers/messages.php?cid=" + cid;
        //alert(app); console.log(JSON.stringify(payload)); 

        ajaxSubmit(btn, url, payload, function(response){
            if(response){
                var status = (response.success) ? true : false;
                displayAlert(resp, status, response.messages.join(", "));
                form.reset();
            }
        });
    }
</script>

