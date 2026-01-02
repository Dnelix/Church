<?php include_once('inc/head.php'); ?>

    <body>
        <?php 
        include_once('inc/nav.php');
        include_once('inc/sections/breadcrumb.php');
        ?>
	
		<section class="error-section padding">
            <div class="container">
              <div class="error-content text-center">
                <div style="margin: 0px auto; width:50%">
                    <h2>Donate</h2>
                    <p>Please fill out the form</p>
					<form onSubmit="return false">
					<script src="https://js.paystack.co/v1/inline.js"></script>
					<!--script src="https://ravesandboxapi.flutterwave.com/flwv3-pug/getpaidx/api/flwpbf-inline.js"></script-->
					<script src="https://api.ravepay.co/flwv3-pug/getpaidx/api/flwpbf-inline.js"></script>
						<div class="form-group">
							<input type="text" placeholder="Full Name" id="n" class="form-control"/>
							<input type="email" placeholder="Email" id="e" class="form-control"/>
							<input type="text" placeholder="Phone" id="p" class="form-control"/>
							<input type="number" placeholder="Amount" id="a" class="form-control"/>
						</div>	
						<button onclick="payWithPaystack()" class="default-btn">DONATE with Paystack</button>
						<button onclick="payWithRave()" class="default-btn">DONATE with Flutterwave</button>
					</form>
                </div>
              </div>
            </div>
        </section><!-- /Error Section -->

        <?php include_once('inc/footer.php'); ?>
    </body>

<!-- place below the html form -->
<script>
function payWithPaystack(){
    var handler = PaystackPop.setup({
      //key: 'pk_test_15221301afb7d835a228b154f5f17dd562cb5d08',
      key: 'pk_live_7d8a337cab426efebadfcc204358b2685c45cb4b',
      email: document.getElementById("e").value,
      amount: (document.getElementById("a").value)*100,
      //ref: ''+Math.floor((Math.random() * 1000000000) + 1), // generates a pseudo-unique reference. Please replace with a reference you generated. Or remove the line entirely so our API will generate one for you
      metadata: {
         custom_fields: [
            {
                display_name: "Mobile Number",
                variable_name: "mobile_number",
                value: document.getElementById("p").value
            }
         ]
      },
      callback: function(response){
          window.location.href = "http://www.charityfoundation.net/confirm.php?ref=" + response.reference;
      },
      onClose: function(){
          window.location.href = "http://www.charityfoundation.net/fail.php?ref=" + response.reference;
      }
    });
    handler.openIframe();
  }
</script>
<script>
    const API_publicKey = "FLWPUBK-b6347a1cac24081d4e25b55f3ed57d11-X";
    //const API_publicKey = "FLWPUBK_TEST-e94b95c3357ce3471d21ff168aa2832b-X";

    function payWithRave() {
        var x = getpaidSetup({
            PBFPubKey: API_publicKey,
            customer_email: document.getElementById("e").value,
            amount: document.getElementById("a").value,
            customer_phone: document.getElementById("p").value,
            currency: "NGN",
            txref: "rave-"+document.getElementById("p").value,
            meta: [{
                metaname: "flightID",
                metavalue: "AP1234"
            }],
            onclose: function() {},
            callback: function(response) {
                var txref = response.tx.txRef; // collect txRef returned and pass to a server page to complete status check.
                console.log("This is the response returned after a charge", response);
                if (
                    response.tx.chargeResponseCode == "00" ||
                    response.tx.chargeResponseCode == "0"
                ) {
                    // redirect to a success page
					window.location.href = "http://www.charityfoundation.net/confirm.php?ref=" + txref;
                } else {
                    // redirect to a failure page.
					window.location.href = "http://www.charityfoundation.net/fail.php?ref=" + txref;
                }

                x.close(); // use this to close the modal immediately after payment.
            }
        });
    }
</script>

<?php include_once('inc/foot.php'); ?>