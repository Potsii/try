$(document).ready(function() {
    
    $('#togglePassword1').click(function() {
        var loginPasswordInput = $('#Password1');
        if(loginPasswordInput.attr('type') === 'password') {
            loginPasswordInput.attr('type', 'text');
            $(this).removeClass('bi-eye').addClass('bi-eye-slash');
        } else {
            loginPasswordInput.attr('type', 'password');
            $(this).removeClass('bi-eye-slash').addClass('bi-eye');
        }
    });

    $('#loginBtn').click(function(event) {
        event.preventDefault(); // Prevent form submission
        
        // Get form values
        var login = $('#Username').val();
        var password = $('#Password1').val();
        
        console.log("hello im inside the loginBtn");
        $.ajax({
            url: '../controller/main.php', // Update with your PHP script URL
            type: 'POST',
            data: {
                action: "userLogin",
                login: login,
                password: password
            },
            success: function(response) {
                console.log('Login response:', response);
                
                // Parse response if it's JSON
                let responseData = response;
                try {
                    responseData = JSON.parse(response);
                } catch(e) {
                    // Response is not JSON, use as is
                }
                
                if(response == "admin" || responseData == "admin") {
                    window.location.href = "admin.php";
                } else if(response == "customer" || responseData == "customer") {
                    // Trigger loginSuccess event for redirect handling
                    $(document).trigger('loginSuccess');
                    window.location.href = "index.php";
                } else {
                    alert('Invalid username or password. Please try again.');
                }
            },
            error: function(xhr, status, error) {
                // Handle any errors that occur during the request
                console.error('AJAX Error:', status, error);
            }
        });
    });

    
});