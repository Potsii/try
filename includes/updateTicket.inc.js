$(document).ready(function () {
  $("#updateTicketButton").click(function (event) {
    event.preventDefault();

    // Reset any previous validation styles
    resetValidationStyles();

    var isValid = true;

    // Get form values
    var id = $("#ticketID").val();
    var regular = $("#regular").val().trim();
    var premium = $("#premium").val().trim();
    var vip = $("#vip").val().trim();

    // Check bronze
    if (regular === "") {
      $("#regular").addClass("is-invalid");
      $("#regular").siblings("label").css("color", "red");
      isValid = false;
    }

    // Check silver
    if (premium === "") {
      $("#premium").addClass("is-invalid");
      $("#premium").siblings("label").css("color", "red");
      isValid = false;
    }

    // Check gold
    if (vip === "") {
      $("#vip").addClass("is-invalid");
      $("#vip").siblings("label").css("color", "red");
      isValid = false;
    }

    console.log(isValid);

    // If all validations pass, process the form data
    if (isValid) {
      var formData = new FormData();
      formData.append("action", "adminUpdateDataTicket");
      formData.append("id", id);
      formData.append("regular", regular);
      formData.append("premium", premium);
      formData.append("vip", vip);

      console.log("Form data:", formData);

      $.ajax({
        url: "../controller/main.php", // Update this with the URL to your PHP script
        method: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
          console.log("Server response:", response);
          resetValidationStyles();
          $("#updateModalTicket").modal("hide");
          Swal.fire({
            title: "Updated!",
            text: "Ticket has been updated.",
            icon: "success",
          }).then((result) => {
            if (result.isConfirmed) {
              location.reload();
            }
          });
        },
        error: function (xhr, status, error) {
          // Handle errors from the AJAX request
          console.error("AJAX update ticket error:", status, error);
          alert("An error occurred. Please try again.");
        },
      });
      console.log(
        "Form is valid. You can proceed with form submission or further processing."
      );
    } else {
      console.log("Form is invalid. Please correct the highlighted fields.");
    }
  });

  function resetValidationStyles() {
    $(".form-control").removeClass("is-invalid");
    $("label").css("color", "");
  }
});
