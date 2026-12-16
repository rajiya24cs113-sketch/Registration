// Wait until the document is fully loaded
$(document).ready(function() {

    // Handle form submission
    $("#registrationForm").submit(function(event) {

        let name = $("input[name='name']").val();
        let phone = $("input[name='phone']").val();

        // Validate name
        if (name.trim() === "") {
            alert("Please enter your name");
            event.preventDefault();
            return;
        }

        // Validate phone number
        if (!/^[0-9]{10}$/.test(phone)) {
            alert("Please enter a valid 10-digit phone number");
            event.preventDefault();
            return;
        }

        // Show success message
        alert("Your registration form is being submitted!");

    });

});