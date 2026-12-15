// Functions for the category pages, the builder page and My Builds.
// Each one uses fetch to call a child PHP page, then puts the response into a div.

// ---------- Category pages ----------

// Called whenever a filter changes. Sends the whole filter form to show_components.php
function showComponents() {
    var form = document.getElementById("filter_form");
    var formData = new FormData(form);

    fetch("show_components.php", {
        method: "POST",
        body: formData
    })
        .then(function (response) {
            if (!response.ok) {
                throw new Error("Network response was not ok");
            }
            return response.text();
        })
        .then(function (data) {
            document.getElementById("component_response").innerHTML = data;
        })
        .catch(function (error) {
            console.error("Error:", error);
        });
}

// Shows the slider's number next to its label (e.g. min_cores -> v_min_cores)
function showSliderValue(slider) {
    document.getElementById("v_" + slider.name).textContent = slider.value;
}

// Puts every filter back to how it started, then reloads the results
function resetFilters() {
    var form = document.getElementById("filter_form");
    form.reset();

    var sliders = form.querySelectorAll("input[type=range]");
    for (var i = 0; i < sliders.length; i++) {
        showSliderValue(sliders[i]);
    }

    showComponents();
}

// Called by the "Add to build" buttons. add_to_build.php replies with JSON.
function addToBuild(componentId) {
    var formData = new FormData();
    formData.append("component_id", componentId);

    fetch("add_to_build.php", {
        method: "POST",
        body: formData
    })
        .then(function (response) {
            return response.json();
        })
        .then(function (data) {
            var messageClass = data.success ? "alert success" : "alert error";
            document.getElementById("build_message").innerHTML =
                "<div class='" + messageClass + "'>" + data.message + " <a href='builder.php' class='link'>View build →</a></div>";
            document.getElementById("build_count").textContent = data.count;
        })
        .catch(function (error) {
            console.error("Error:", error);
        });
}

// ---------- Builder page ----------

// Gets the build table from get_build.php and puts it into build_response
function updateBuild() {
    fetch("get_build.php")
        .then(function (response) {
            return response.text();
        })
        .then(function (data) {
            document.getElementById("build_response").innerHTML = data;
        })
        .catch(function (error) {
            console.error("Error:", error);
        });
}

// Called by the "Remove" buttons in the build table
function removeFromBuild(type) {
    var formData = new FormData();
    formData.append("type", type);

    fetch("remove_from_build.php", {
        method: "POST",
        body: formData
    })
        .then(function (response) {
            return response.text();
        })
        .then(function (data) {
            // Show the build again, without the removed part
            updateBuild();
        })
        .catch(function (error) {
            console.error("Error:", error);
        });
}

// ---------- My Builds page ----------

// Called by the "Delete build" buttons. delete_build.php replies with JSON.
function deleteBuild(buildId) {
    if (!confirm("Delete this saved build? This cannot be undone.")) {
        return;
    }

    var formData = new FormData();
    formData.append("build_id", buildId);

    fetch("delete_build.php", {
        method: "POST",
        body: formData
    })
        .then(function (response) {
            return response.json();
        })
        .then(function (data) {
            if (data.success) {
                // Take the build off the page
                document.getElementById("build_" + buildId).remove();
                document.getElementById("delete_response").innerHTML = "<div class='alert success'>" + data.message + "</div>";
            } else {
                document.getElementById("delete_response").innerHTML = "<div class='alert error'>" + data.message + "</div>";
            }
        })
        .catch(function (error) {
            console.error("Error:", error);
        });
}

// ---------- When a page loads ----------
// Fill in the results straight away, so the page isn't empty
if (document.getElementById("component_response")) {
    showComponents();
}
if (document.getElementById("build_response")) {
    updateBuild();
}
