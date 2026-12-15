// Pop ups (log in, create account, colour theme) used on every page.

// ---------- Opening and closing the pop ups ----------

function showLogin() {
    closeModals();
    document.getElementById("register_box").style.display = "none";
    document.getElementById("login_box").style.display = "block";
    document.getElementById("login_modal").style.display = "block";
    document.getElementById("backdrop").style.display = "block";
}

function showRegister() {
    document.getElementById("login_box").style.display = "none";
    document.getElementById("register_box").style.display = "block";
    document.getElementById("login_modal").style.display = "block";
    document.getElementById("backdrop").style.display = "block";
}

function showThemeModal() {
    document.getElementById("theme_modal").style.display = "block";
    document.getElementById("backdrop").style.display = "block";
}

function closeModals() {
    document.getElementById("login_modal").style.display = "none";
    document.getElementById("theme_modal").style.display = "none";
    document.getElementById("backdrop").style.display = "none";
}

// ---------- Log in and create account ----------

// login.php replies with JSON: data.success and data.message
// "return false" stops the form reloading the page
function loginUser() {
    var formData = new FormData(document.getElementById("login_form"));

    fetch("login.php", {
        method: "POST",
        body: formData
    })
        .then(function (response) {
            return response.json();
        })
        .then(function (data) {
            if (data.success) {
                // Reload so the whole page knows the user is logged in
                location.reload();
            } else {
                document.getElementById("login_response").innerHTML = "<div class='alert error'>" + data.message + "</div>";
            }
        })
        .catch(function (error) {
            console.error("Error:", error);
        });

    return false;
}

// register.php replies with a text (HTML) message
function createUser() {
    var formData = new FormData(document.getElementById("register_form"));

    fetch("register.php", {
        method: "POST",
        body: formData
    })
        .then(function (response) {
            return response.text();
        })
        .then(function (data) {
            document.getElementById("register_response").innerHTML = data;
        })
        .catch(function (error) {
            console.error("Error:", error);
        });

    return false;
}

// ---------- Colour theme ($_COOKIE) ----------

// set_theme.php saves the cookie, then we swap the theme style sheet without reloading the page
function setTheme(theme) {
    var formData = new FormData();
    formData.append("theme", theme);

    fetch("set_theme.php", {
        method: "POST",
        body: formData
    })
        .then(function (response) {
            return response.text();
        })
        .then(function (data) {
            var themeLink = document.getElementById("theme_css");
            if (data == "dark") {
                themeLink.href = "css/theme_dark.css";
            } else {
                // Light is the default in style.css, so remove the dark style sheet
                themeLink.removeAttribute("href");
            }
        })
        .catch(function (error) {
            console.error("Error:", error);
        });
}
