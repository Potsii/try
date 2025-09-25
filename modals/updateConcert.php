<style>
    #updateModalConcert .modal-content {
    background-image: url('../view/img/addnew.png');
    background-size: cover;
    background-position: center;
    color: white;
    }

    #updateModalConcert .custom-btn {
    border-radius: 10px;
    background-color: #035E87;
    border-color: #035E87;
    color: #fff;
  }
  
    #updateModalConcert .custom-btn:hover {
        background-color: #02456a; 
        border-color: #02456a;
      }

    #updateModalConcert .form-control{
        background-color: rgba(255, 255, 255, 0.25);
        border-radius: 10px ;
        color: #FFFFFF;
    }

    #updateModalConcert .form-control::placeholder{
        color: #f0f0f0;
    }

    #updateModalConcert .input-group-text{
        background-color: rgba(255, 255, 255, 0.3);
        border-radius: 10px;
        color: white;
    }

    #updateModalConcert .btn-close:hover {
        color: #fff;
        background-color: #dc3545; /* Red color */
        border-color: #dc3545; /* Red color */
    }

    #updateModalConcert .btn-close {
        background-color: red; /* Darker shade of red */
        border-color: red; /* Darker shade of red */
    }

    #updateModalConcert .form-select{
        background-color: rgba(255, 255, 255, 0.3);
        border-radius: 10px;
    }
</style>

<div class="modal fade" id="updateModalConcert" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <!-- Add New Concert Form -->
            <form id="updateForm" action="" method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Update Concert Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="concertID" name="concertID">
                    <input type="hidden" id="oldConcertPicture" name="oldConcertPicture">
                    <div class="mb-3">
                        <label for="updateConcertName">Concert Name</label>
                        <input type="text" class="form-control" id="updateConcertName" name="updateConcertName">
                    </div>
                    <!-- Date field -->
                    <div class="mb-3">
                        <label for="updateDate">Date</label>
                        <input type="date" class="form-control" id="updateDate" name="updateDate">
                    </div>
                    <!-- Venue field -->
                    <div class="mb-3">
                        <label for="updateVenueName">Venue</label>
                        <select class="form-control" id="updateVenueName" name="updateVenueName">
                            <!-- Options for venue selection -->
                        </select>
                    </div>
                    <!-- Description field -->
                    <div class="mb-3">
                        <label for="updateDescription">Description</label>
                        <textarea class="form-control" id="updateDescription" name="description"></textarea>
                    </div>
                    <!-- Picture Upload field -->
                    <div class="mb-3">
                        <label for="updateConcertPicture">Upload Picture<span class="text-danger">*</span></label>
                        <input type="file" name="picture" class="form-control" id="updateConcertPicture" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="custom-btn btn" id="updateConcertBtn">Update Concert</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="../includes/updateConcert.inc.js"></script>
