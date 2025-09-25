<!-------------------------------------------------- Add New Concert Modal--------------------------------------------------->

<style>
    #ModalAddNewTalent .modal-content {
    background-image: url('../view/img/addnew.png');
    background-size: cover;
    background-position: center;
    color: white;
    }

    #ModalAddNewTalent .custom-btn {
    border-radius: 10px;
    background-color: #035E87;
    border-color: #035E87;
    color: #fff;
  }
  
    #ModalAddNewTalent .custom-btn:hover {
        background-color: #02456a; 
        border-color: #02456a;
      }

    #ModalAddNewTalent .form-control{
        background-color: rgba(255, 255, 255, 0.25);
        border-radius: 10px ;
        color: #FFFFFF;
    }

    #ModalAddNewTalent .form-control::placeholder{
        color: #f0f0f0;
    }

    #ModalAddNewTalent .input-group-text{
        background-color: rgba(255, 255, 255, 0.3);
        border-radius: 10px;
        color: white;
    }

    #ModalAddNewTalent .btn-close:hover {
        color: #fff;
        background-color: #dc3545; /* Red color */
        border-color: #dc3545; /* Red color */
    }

    #ModalAddNewTalent .btn-close {
        background-color: red; /* Darker shade of red */
        border-color: red; /* Darker shade of red */
    }

    #ModalAddNewTalent .form-select{
        background-color: rgba(255, 255, 255, 0.3);
        border-radius: 10px;
    }
</style>

<div class="modal fade" id="ModalAddNewTalent" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <!-- Add New Concert Form -->
            <form action="" method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Concert</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Name field -->
                    <div class="mb-3">
                        <label for="addConcertName">Concert Name<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="addConcertName" name="addConcertName" required>
                    </div>
                      <!-- Date field -->
                    <div class="mb-3">
                        <label for="addDate">Date<span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="addDate" name="addDate" required>
                    </div>
                     <!-- Venue field -->
                     <div class="mb-3">
                        <label for="addVenueName">Venue<span class="text-danger">*</span></label>
                        <select class="form-select" id="addVenueName" name="addVenueName" required>
                            <!-- Options for venue selection -->
                        </select>
                    </div>
                     <!-- Description field -->
                     <div class="mb-3">
                        <label for="addDescription">Description<span class="text-danger">*</span></label>
                        <textarea class="form-control" id="addDescription" name="addDescription" required></textarea>
                    </div>
                    <!-- Ticket field -->
                    <label>Ticket Pricing<span class="text-danger">*</span></label>
                    <div class="input-group mb-1">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Bronze</span>
                        </div>
                        <input type="number" class="form-control" id="addBronze" name="addBronze" step="0.01" required>
                    </div>
                    <div class="input-group mb-1">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Silver</span>
                        </div>
                        <input type="number" class="form-control" id="addSilver" name="addSilver" step="0.01" required>
                    </div>
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Gold</span>
                        </div>
                        <input type="number" class="form-control" id="addGold" name="addGold" step="0.01" required>
                    </div>
                    <!-- Picture Upload field -->
                    <div class="mb-3">
                        <label for="addConcertPicture">Upload Picture<span class="text-danger">*</span></label>
                        <input type="file" name="picture" class="form-control" id="addConcertPicture" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer pt-4">
                    <button type="submit" class="btn custom-btn mx-auto w-100" id="addNewConcertBtn" name="addNewConcertBtn">Add Concert</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="../includes/addNewConcert.inc.js"></script>