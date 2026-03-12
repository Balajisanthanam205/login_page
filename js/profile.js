$(document).ready(function () {
    var token = localStorage.getItem("session_token");
    var userId = localStorage.getItem("user_id");
    if (!token || !userId) { window.location.href = "login.html"; return; }

    $.ajax({
        url: "php/profile.php", type: "POST",
        data: { action: "get", session_token: token, user_id: userId },
        dataType: "json",
        success: function (res) {
            if (res.success && res.profile) {
                var p = res.profile;
                $("#full_name").val(p.full_name || "");
                $("#age").val(p.age || "");
                $("#dob").val(p.dob || "");
                $("#contact").val(p.contact || "");
                $("#address").val(p.address || "");
                $("#bio").val(p.bio || "");
            } else if (!res.success && res.message === "Invalid session") {
                localStorage.clear(); window.location.href = "login.html";
            }
        }
    });

    $("#saveBtn").click(function () {
        $.ajax({
            url: "php/profile.php", type: "POST",
            data: {
                action: "update", session_token: token, user_id: userId,
                full_name: $("#full_name").val().trim(),
                age: $("#age").val().trim(),
                dob: $("#dob").val(),
                contact: $("#contact").val().trim(),
                address: $("#address").val().trim(),
                bio: $("#bio").val().trim()
            },
            dataType: "json",
            success: function (res) {
                if (res.success) { showMsg("Profile saved successfully!", "success"); }
                else { showMsg(res.message || "Failed to save.", "danger"); }
            },
            error: function () { showMsg("Server error.", "danger"); }
        });
    });

    $("#logoutBtn").click(function () {
        $.ajax({
            url: "php/login.php", type: "POST",
            data: { action: "logout", session_token: token },
            dataType: "json",
            complete: function () { localStorage.clear(); window.location.href = "login.html"; }
        });
    });

    function showMsg(msg, type) {
        $("#msg").html('<div class="alert alert-' + type + '">' + msg + '</div>');
        setTimeout(function () { $("#msg").html(""); }, 3000);
    }
});
