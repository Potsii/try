<!-------------------------------------------------- Add New Concert Modal--------------------------------------------------->

<style>
    #ModalAddNewBlog .modal-content {
    background-image: url('../view/img/addnew.png');
    background-size: cover;
    background-position: center;
    color: white;
    }

    #ModalAddNewBlog .custom-btn {
    border-radius: 10px;
    background-color: #035E87;
    border-color: #035E87;
    color: #fff;
  }
  
    #ModalAddNewBlog .custom-btn:hover {
        background-color: #02456a; 
        border-color: #02456a;
      }

    #ModalAddNewBlog .form-control{
        background-color: rgba(255, 255, 255, 0.25);
        border-radius: 10px ;
        color: #FFFFFF;
    }

    #ModalAddNewBlog .form-control::placeholder{
        color: #f0f0f0;
    }

    #ModalAddNewBlog .input-group-text{
        background-color: rgba(255, 255, 255, 0.3);
        border-radius: 10px;
        color: white;
    }

    #ModalAddNewBlog .btn-close:hover {
        color: #fff;
        background-color: #dc3545; /* Red color */
        border-color: #dc3545; /* Red color */
    }

    #ModalAddNewBlog .btn-close {
        background-color: red; /* Darker shade of red */
        border-color: red; /* Darker shade of red */
    }

    #ModalAddNewBlog .form-select{
        background-color: rgba(255, 255, 255, 0.3);
        border-radius: 10px;
    }
</style>

<div class="modal fade" id="ModalAddNewBlog" tabindex="-1" aria-hidden="true">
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
                        <label for="addtitle">Title<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="addtitle" name="addtitle" required>
                    </div>
                    <div class="mb-3">
                        <label for="addcontent">Content<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="addcontent" name="addcontent" required>
                    </div>
                    <div class="mb-3">
                        <label for="addauthor">Author<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="addauthor" name="addauthor" required>
                    </div>
                      <!-- Date field -->
                    <div class="mb-3">
                        <label for="adddate">Date<span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="adddate" name="adddate" required>
                    <div class="mb-3">
                        <label for="addConcertName">Category<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="addcategory" name="addcategory" required>
                    </div>
                    <!-- Picture Upload field -->
                    <div class="mb-3">
                        <label for="addblogimage">Upload Picture<span class="text-danger">*</span></label>
                        <input type="file" name="picture" class="form-control" id="addblogimage" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer pt-4">
                    <button type="submit" class="btn custom-btn mx-auto w-100" id="addNewConcertBtn" name="addNewConcertBtn">Add Concert</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="../includes/addNewBlog.inc.js"></script>