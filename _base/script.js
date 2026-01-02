
function _(selector) {
    if (selector.startsWith(".")) {
        return document.querySelectorAll(selector); //mutliple elements with the same class
    }
    if (selector.startsWith("#")) {
        return document.querySelector(selector); //single element with the specific id
    }
    // If plain word, treat it as ID
    return document.getElementById(selector);

    // USAGE: _("#title") || _(".items") || _("title")
}

function show(selector) {
    const el = _(selector);
    if (el instanceof HTMLCollection || el instanceof NodeList) {
        for (let i of el) i.style.display = "block";
    } else {
        el.style.display = "block";
    }
}

function hide(selector) {
    const el = _(selector);
    if (el instanceof HTMLCollection || el instanceof NodeList) {
        for (let i of el) i.style.display = "none";
    } else {
        el.style.display = "none";
    }
}

function toggle(selector) {
    const el = _(selector);

    if (el instanceof HTMLCollection || el instanceof NodeList) {
        for (let i of el) {
            i.style.display = (i.style.display === "none" || getComputedStyle(i).display === "none")
                ? "block"
                : "none";
        }
    } else {
        el.style.display = (el.style.display === "none" || getComputedStyle(el).display === "none")
            ? "block"
            : "none";
    }
}

function goTo(here){
    window.location.href=here;
}

function toggleAnonymous() {
    const isAnonymous = _("anonymous-toggle").checked;

    if (isAnonymous) {
        hide("personal-details");
        _("name").value = "";
        _("email").value = "";
        _("phone").value = "";
    } else {
        show("personal-details");
    }
}

function getPaymentDetails() {
    const isAnonymous = _("anonymous-toggle").checked;
    
    return {
        name: isAnonymous ? "Anonymous" : _("name").value || "Anonymous",
        email: isAnonymous ? "domainbuy101@gmail.com" : _("email").value,
        phone: isAnonymous ? "08165370642" : _("phone").value,
        amount: _("amount").value,
        purpose: _("purpose").value,
        ref: Math.floor((Math.random() * 1000000000) + 1),
        currency: "NGN"
    };
}

function payWithPaystack(key, responseurl) {
    const payment = getPaymentDetails();

    if (!payment.amount || payment.amount <= 0) {
        alert("Please enter a valid amount.");
        return;
    }

    var handler = PaystackPop.setup({
        key: key, 
        email: payment.email,
        amount: payment.amount * 100, // Convert Naira to Kobo
        ref: 'PS-' + payment.ref, 
        metadata: {
            custom_fields: [
                {
                    display_name: "Mobile Number",
                    variable_name: "mobile_number",
                    value: payment.phone
                },
                {
                    display_name: "Purpose",
                    variable_name: "purpose",
                    value: payment.purpose
                }
            ]
        },
        callback: function(response) {
            window.location.href = responseurl + response.reference;
        },
        onClose: function() {
            //window.location.href = responseurl + "canceled";
            alert("Payment canceled.");
        }
    });

    handler.openIframe();
}

function payWithFlutterwave(key, responseurl, logourl='') {
    const payment = getPaymentDetails();

    if (!payment.amount || payment.amount <= 0) {
        alert("Please enter a valid amount.");
        return;
    }

    var x = FlutterwaveCheckout({
        public_key: key,
        tx_ref: "FLW-" + payment.ref,
        amount: payment.amount,
        currency: payment.currency,
        payment_options: "card, banktransfer, ussd",
        customer: {
            email: payment.email,
            phone_number: payment.phone,
            name: payment.name
        },
        customizations: {
            title: payment.purpose,
            description: "Payment for " + payment.purpose,
            logo: logourl // Optional
        },
        callback: function(response) {
            if (response.status === "successful" || response.status === "completed") {
                window.location.href = responseurl + response.transaction_id;
            } else {
                alert("Payment was not successful. "+ response.status);
            }
        },
        onclose: function() {
            //alert("Payment window closed.");
            window.location.href = responseurl + "canceled";
        }
    });
}

function ajaxSubmit(btn, url, payload, callback) {
    btn.innerHTML = "Sending...";
    btn.disabled = true;

    fetch(url, {
        method: "POST",
        headers: { "Content-Type": "application/json", "Accept": "application/json" },
        body: JSON.stringify(payload)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if(callback) { callback(data); }
            else alert(data.messages.join(", "));
        } else {
            if(callback) { callback(data); }
            else alert("Error: " + data.messages.join(", "));
        }
        console.log(data);
    })
    .catch(error => {
        alert("Error: Network/server error");
        console.error("Error:", error);
    })
    .finally(() => {
        btn.innerHTML = "Send Message";
        btn.disabled = false;
    });

}

function ajaxSubmit2(btn, url, payload) {
    btn.innerHTML = "Sending...";
    btn.disabled = true;

    fetch(url, {
        method: "POST",
        headers: { "Content-Type": "application/json", "Accept": "application/json" },
        body: JSON.stringify(payload)
    })
    .then(async (res) => {
        // If server returns non-JSON (e.g., PHP warning / HTML), this protects you
        const text = await res.text();
        let data;

        try { data = JSON.parse(text); }
        catch { throw new Error("Invalid JSON response: " + text.slice(0, 200)); }

        // If HTTP is not OK, still surface message from API
        if (!res.ok) {
            const msg = (data && data.messages) ? data.messages.join(", ") : ("HTTP " + res.status);
            throw new Error(msg);
        }

        return data;
    })
    .finally(() => {
        btn.innerHTML = "Send Message";
        btn.disabled = false;
    });

}

function displayAlert(el, success, messages, details) {
  const msg = Array.isArray(messages) ? messages.join(", ") : (messages || "");
  el.className = "alert " + (success ? "alert-success" : "alert-danger");
  el.textContent = msg;

  // Optional: log details for debugging
  if (details) console.log("Details:", details);
}
