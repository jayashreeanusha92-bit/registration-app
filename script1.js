$(document).ready(function () {

    $("#registrationForm").on("submit", function (event) {
        event.preventDefault();

        $(".error").text("");

        let fullName = $("#fullName").val().trim();
        let email = $("#email").val().trim();
        let phone = $("#phone").val().trim();
        let dob = $("#dob").val();
        let gender = $("input[name='gender']:checked").val();
        let course = $("#course").val();
        let address = $("#address").val().trim();

        let isValid = true;

        if (fullName === "") {
            $("#fullNameError").text("Full name is required.");
            isValid = false;
        }

        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (email === "") {
            $("#emailError").text("Email address is required.");
            isValid = false;
        } else if (!emailPattern.test(email)) {
            $("#emailError").text("Please enter a valid email address.");
            isValid = false;
        }

        let phonePattern = /^[0-9]{10}$/;
        if (phone === "") {
            $("#phoneError").text("Mobile number is required.");
            isValid = false;
        } else if (!phonePattern.test(phone)) {
            $("#phoneError").text("Mobile number must contain exactly 10 digits.");
            isValid = false;
        }

        if (dob === "") {
            $("#dobError").text("Date of birth is required.");
            isValid = false;
        }

        if (!gender) {
            $("#genderError").text("Please select your gender.");
            isValid = false;
        }

        if (course === "") {
            $("#courseError").text("Please select a course.");
            isValid = false;
        }

        if (address === "") {
            $("#addressError").text("Address is required.");
            isValid = false;
        }

        if (!isValid) {
            return;
        }

        $("#submitBtn").prop("disabled", true).text("Submitting...");

        $.ajax({
            url: "submit.php",
            type: "POST",
            data: $("#registrationForm").serialize(),
            success: function (response) {
                $("#result").html(response);
                $("#registrationForm")[0].reset();
            },
            error: function () {
                $("#result").html(
                    "<div class='success-box'><h2>Error</h2><p>Unable to submit the form. Please try again.</p></div>"
                );
            },
            complete: function () {
                $("#submitBtn").prop("disabled", false).text("Register");
            }
        });
    });

    $("#resetBtn").on("click", function () {
        $(".error").text("");
        $("#result").empty();
    });
});
