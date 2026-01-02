
<div class="contact-form">
    <h3>Giving with Ease</h3>
    <p>Fill out the form and select a payment option. It's secure and easy!</p>
    
    <!-- Anonymous Toggle -->
    <div class="form-group row">
        <div class="col-md-12">
            <input type="checkbox" style="transform:scale(2); margin:10px" id="anonymous-toggle" onchange="toggleAnonymous()">
            <label for="anonymous-toggle" class="form-check-label">Give Anonymously</label>
        </div>
    </div>

    <form onsubmit="return false;" id="pay_form" class="form-horizontal">
        
        <!-- Personal Details (Hidden when Anonymous) -->
        <div id="personal-details">
            <div class="form-group colum-row row">
                <div class="col-sm-6">
                    <input type="text" id="name" name="name" class="form-control" placeholder="Name">
                </div>
                <div class="col-sm-6">
                    <input type="email" id="email" name="email" class="form-control" placeholder="Email">
                </div>
            </div>
            <div class="form-group row">
                <div class="col-sm-12">
                    <input type="tel" id="phone" name="phone" class="form-control" placeholder="Phone">
                </div>
            </div>
        </div>

        <!-- Purpose Selection -->
        <div class="form-group row">
            <div class="col-md-12">
                <select id="purpose" name="purpose" class="form-control" required>
                    <option value="offering" selected>Offering</option>
                    <option value="tithe">Tithe</option>
                    <option value="donation">Donation</option>
                    <option value="others">Others</option>
                </select>
            </div>
        </div>

        <!-- Amount Input -->
        <div class="form-group row">
            <div class="col-md-12">
                <input type="number" id="amount" name="amount" class="form-control" placeholder="Amount (₦)" required min="1">
            </div>
        </div>

        <!-- Payment Buttons -->
        <div class="form-group row">
            <div class="col-md-6">
                <button id="paystack-btn" class="default-btn" type="button" onclick="payWithPaystack('<?= $paystackTest; ?>','<?= $payRespURL; ?>')">Pay with Paystack</button>
            </div>
            <div class="col-md-6">
                <button id="flutterwave-btn" class="default-btn" type="button" onclick="payWithFlutterwave('<?= $flutterTest; ?>','<?= $payRespURL; ?>', '<?= $c_logo; ?>')">Pay with Flutterwave</button>
            </div>
        </div>

        <div id="form-messages" class="alert" role="alert"></div>
    </form>
</div>
