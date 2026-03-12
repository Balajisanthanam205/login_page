$(document).ready(function () {
    if (localStorage.getItem("session_token") && localStorage.getItem("user_id")) {
        window.location.href = "profile.html";
    }
    $("#loginBtn").click(function () {
        var email = $("#email").val().trim();
        var password = $("#password").val();
        if (!email || !password) { showMsg("Email and password are required.", "danger"); return; }
        $.ajax({
            url: "php/login.php", type: "POST",
            data: { email: email, password: password },
            dataType: "json",
            success: function (res) {
                if (res.success) {
                    localStorage.setItem("session_token", res.session_token);
                    localStorage.setItem("user_id", res.user_id);
                    localStorage.setItem("username", res.username);
                    showMsg("Login successful! Redirecting...", "success");
                    setTimeout(function () { window.location.href = "profile.html"; }, 1000);
                } else { showMsg(res.message, "danger"); }
            },
            error: function () { showMsg("Server error. Please try again.", "danger"); }
        });
    });
    function showMsg(msg, type) { $("#msg").html('<div class="alert alert-' + type + '">' + msg + '</div>'); }
});
