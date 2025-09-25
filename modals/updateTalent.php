<style>
    #updateModal .modal-content {
    background-image: url('../view/img/addnew.png');
    background-size: cover;
    background-position: center;
    color: white;
    }

    #updateModal .custom-btn {
    border-radius: 10px;
    background-color: #035E87;
    border-color: #035E87;
    color: #fff;
  }
  
    #updateModal .custom-btn:hover {
        background-color: #02456a; 
        border-color: #02456a;
      }

    #updateModal .form-control{
        background-color: rgba(255, 255, 255, 0.25);
        border-radius: 10px ;
        color: #FFFFFF;
    }

    #updateModal .form-control::placeholder{
        color: #f0f0f0;
    }

    #updateModal .input-group-text{
        background-color: rgba(255, 255, 255, 0.3);
        border-radius: 10px;
        color: white;
    }

    #updateModal .btn-close:hover {
        color: #fff;
        background-color: #dc3545; /* Red color */
        border-color: #dc3545; /* Red color */
    }

    #updateModal .btn-close {
        background-color: red; /* Darker shade of red */
        border-color: red; /* Darker shade of red */
    }

    #updateModal .form-select{
        background-color: rgba(255, 255, 255, 0.3);
        border-radius: 10px;
    }
</style>

<div class="modal fade" id="updateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <!-- Update Talent Form -->
            <form id="updateForm" action="" method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Update Talent Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="talentID" name="talentID">
                    <input type="hidden" id="oldTalentPicture" name="oldTalentPicture">
                    <div class="mb-3">
                        <label for="updateTalentName">Talent Name</label>
                        <input type="text" class="form-control" id="updateTalentName" name="updateTalentName">
                    </div>
                    <!-- Type field -->
                    <div class="mb-3">
                        <label for="type">Type</label>
                        <select class="form-control" id="type" name="type">
                            <option value="Solo">Solo</option>
                            <option value="Group">Group</option>
                            <option value="Band">Band</option>
                        </select>
                    </div>
                    <!-- Genre Name field -->
                    <div class="mb-3">
                        <label for="genreName">Genre</label>
                        <select class="form-control" id="genreName" name="genreName">

                        </select>
                    </div>
                    <!-- Description field -->
                    <div class="mb-3">
                        <label for="updateTalentDescription">Description</label>
                        <textarea class="form-control" id="updateTalentDescription" name="updateTalentDescription"></textarea>
                    </div>
                    <!-- Picture Upload field -->
                    <div class="mb-3">
                        <label for="updateTalentPicture">Change Picture</label>
                        <input type="file" name="picture" class="form-control" id="updateTalentPicture" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="custom-btn btn" id="updateTalentBtn">Update Talent</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="../includes/updateTalent.inc.js"></script>
