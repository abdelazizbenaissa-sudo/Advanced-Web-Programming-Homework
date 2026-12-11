
// TD 3 - Exercise 7
// Question 2 - jQuery
// Implemented by: Mehdi assoula

$(document).ready(function() {
    $("#username").on("blur", function() {

        let username = $(this).val();

        $.ajax({
            url: "check_username.php",
            type: "POST",
            data: {username: username},
            success: function(response) {
                $("#usernameMessage").text(response);
            }
        });

    });
});
