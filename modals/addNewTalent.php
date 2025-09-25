<!-------------------------------------------------- Add New Talent Modal--------------------------------------------------->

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
            <!-- Add New Talent Form -->
            <form action="" method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Talent</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <!-- Name field -->
                    <div class="mb-3">
                        <label for="TalentName">Name<span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" id="TalentName" placeholder="Enter Name" required>
                    </div>

                    <!-- Type field (select list) -->
                    <div class="mb-3">
                        <label for="TalentType">Type<span class="text-danger">*</span></label>
                        <select name="type" class="form-control" id="TalentType" required>
                            <option value="" disabled selected>Select Type</option>
                            <option value="solo">Solo</option>
                            <option value="band">Band</option>
                            <option value="group">Group</option>
                        </select>
                    </div>

                    <!-- Genre field (select list) -->
                    <div class="mb-3">
                        <label for="TalentGenre">Genre<span class="text-danger">*</span></label>
                        <select name="genre" class="form-control" id="TalentGenre" required>
         
                            <!-- Add more genres as needed -->
                        </select>
                    </div>

                    <!-- Description field -->
                    <div class="mb-3">
                        <label for="TalentDescription">Description<span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" id="TalentDescription" placeholder="Enter Description" rows="4" required></textarea>
                    </div>

                    <!-- Upload picture field -->
                    <div class="mb-3">
                        <label for="TalentPicture">Upload Picture<span class="text-danger">*</span></label>
                        <input type="file" name="picture" class="form-control" id="TalentPicture" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer pt-4">
                    <button type="submit" class="btn custom-btn mx-auto w-100" id="addNewTalentBtn" name="addNewTalentBtn">Add Talent</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="../includes/addNewTalent.inc.js"></script>
