<!--<link rel="stylesheet" type="text/css" href="../dist/css/loginmodal.css">!-->

<style>
  #ModalForm .modal-content{
    background-image: url('../view/img/login.png');
    background-size: cover;
  }

  #ModalForm .custom-btn {
      border-radius: 10px;
      background-color: #ff3344;
      border-color: #ff3344;
      color: #fff;
    }

  #ModalForm .custom-btn:hover {
      background-color: #f123; 
      border-color: #f123;
    }

  #ModalForm .form-control{
      background-color: rgba(255, 255, 255, 0.25);
      border-radius: 10px ;
      color: #FFFFFF;
  }

  #ModalForm .form-control::placeholder{
      color: #f0f0f0;
  }

  #ModalForm .input-group-text{
      background-color: rgba(255, 255, 255, 0.3);
      border-radius: 10px;
      color: white;
  }

  #ModalForm .btn-close:hover {
      color: #fff;
      background-color: #dc3545; /* Red color */
      border-color: #dc3545; /* Red color */
  }

  #ModalForm .btn-close {
      background-color: red; /* Darker shade of red */
      border-color: red; /* Darker shade of red */
  }

  #ModalForm .signup-link{
    color: #ffffff !important;
    font-weight: bold;
  }
</style>

<div class="modal fade" id="ModalForm" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form action="javascript:void(0);" onsubmit="return false;">
        <div class="modal-header">
          <h5 class="modal-title" style="color: #FFFFFF">Login</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" >
          <div class="mb-3" style="color: #FFFFFF">
            <label for="Username">Username</span></label>
            <input type="text" name="Username" class="form-control" id="Username" placeholder="Enter Username">
          </div>
          <div class="mb-3 position-relative">
            <label for="Password1" style="color: #FFFFFF">Password</span></label>
            <div class="input-group">
              <input type="password" name="Password1" class="form-control" id="Password1" placeholder="Enter Password">
              <span class="input-group-text bi-eye" id="togglePassword1"></span>
            </div>
          </div>
        </div>
        <div class="modal-footer pt-4">
          <button type="button" class="btn custom-btn mx-auto w-100" id="loginBtn">Login</button>
        </div>
        <p class="text-center" style="color: #FFFFFF">Don't have an account? <a href="#" class="signup-link" data-bs-toggle="modal" data-bs-target="#ModalSignup">Signup</a></p>
      </form>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="../includes/login.inc.js"></script>
