$(document).ready(function () {
    $("#registerBtn").click(function () {
        var username = $("#username").val().trim();
        var email = $("#email").val().trim();
        var password = $("#password").val();
        var confirm_password = $("#confirm_password").val();
        if (!username || !email || !password || !confirm_password) { showMsg("All fields are required.", "danger"); return; }
        if (password !== confirm_password) { showMsg("Passwords do not match.", "danger"); return; }
        if (password.length < 6) { showMsg("Password must be at least 6 characters.", "danger"); return; }
        $.ajax({
            url: "php/register.php", type: "POST",
            data: { username: username, email: email, password: password },
            dataType: "json",
            success: function (res) {
                if (res.success) {
                    showMsg("Registration successful! Redirecting...", "success");
                    setTimeout(function () { window.location.href = "login.html"; }, 1500);
                } else { showMsg(res.message, "danger"); }
            },
            error: function () { showMsg("Server error. Please try again.", "danger"); }
        });
    });
    function showMsg(msg, type) { $("#msg").html('<div class="alert alert-' + type + '">' + msg + '</div>'); }
});
