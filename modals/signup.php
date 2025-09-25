
<!--<link rel="stylesheet" type="text/css" href="../dist/css/signupmodal.css">!-->

<style>
    #ModalSignup .modal-content{
        background-image: url('../view/img/signup.png');
        background-size: cover;
        background-position: center;
    color: white;
    }

    #ModalSignup .custom-btn {
        border-radius: 10px;
        background-color: #035E87;
        border-color: #035E87;
        color: #fff;
      }

    #ModalSignup .custom-btn:hover {
        background-color: #02456a; 
        border-color: #02456a;
      }

    #ModalSignup .form-control{
        background-color: rgba(255, 255, 255, 0.25);
        border-radius: 10px ;
        color: #FFFFFF;
    }

    #ModalSignup .form-control::placeholder{
        color: #f0f0f0;
    }

    #ModalSignup .input-group-text{
        background-color: rgba(255, 255, 255, 0.3);
        border-radius: 10px;
        color: white;
    }

    #ModalSignup .btn-close:hover {
        color: #fff;
        background-color: #dc3545; /* Red color */
        border-color: #dc3545; /* Red color */
    }

    #ModalSignup .btn-close {
        background-color: red; /* Darker shade of red */
        border-color: red; /* Darker shade of red */
    }
</style>

<div class="modal fade" id="ModalSignup" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="">
                <div class="modal-header">
                    <h5 class="modal-title">Create an Account</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="SignupName">Name</label>
                        <input type="text" name="name" class="form-control" id="SignupName" placeholder="Enter Name"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="SignupUsername">Username</label>
                        <input type="text" name="username" class="form-control" id="SignupUsername"
                            placeholder="Enter Username">
                            <div id="username-note" class="text-danger" style="display: none;">
                            Username Already Taken.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="SignupEmail">Email</label>
                        <input type="email" name="email" class="form-control" id="SignupEmail"
                            placeholder="Enter Email">
                        <div id="email-note" class="text-danger" style="display: none;">
                            Email Address Already Taken.
                        </div>
                    </div>

                    <div class="mb-3 position-relative">
                        <label for="SignupPassword">Password</label>
                        <div class="input-group">
                            <input type="password" name="password" class="form-control" id="SignupPassword"
                                placeholder="Enter Password">
                            <span class="input-group-text bi-eye" id="togglePassword"></span>
                        </div>
                    </div>

                    <div class="mb-3 position-relative">
                        <label for="ConfirmPassword">Confirm Password</label>
                        <div class="input-group">
                            <input type="password" name="confirm_password" class="form-control" id="ConfirmPassword"
                                placeholder="Confirm Password">
                            <span class="input-group-text bi-eye" id="toggleConfirmPassword"></span>
                        </div>
                    </div>

                    <div class="mb-3" style="margin-left: 1%;">
                        <input class="form-check-input" type="checkbox" value="" id="signupRemember" required>
                        <label class="form-check-label" for="signupRemember">I agree to the terms and conditions</label>
                    </div>
                </div>
                <div class="modal-footer pt-2">
                    <button type="button" class="btn custom-btn mx-auto w-100" id="signupBtn"
                        name="signupBtn">Signup</button>
                </div>
                <p class="text-center">Already have an account? <a href="#" data-bs-toggle="modal"
                        data-bs-target="#ModalForm">Login</a></p>
            </form>
        </div>
    </div>
</div>

<script src="../includes/signup.inc.js"></script>

<!---------------------------------------------------------------------------------------------------------------------->