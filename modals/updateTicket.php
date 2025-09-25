<style>
    #updateModalTicket .modal-content {
    background-image: url('../view/img/addnew.png');
    background-size: cover;
    background-position: center;
    color: white;
    }

    #updateModalTicket .custom-btn {
    border-radius: 10px;
    background-color: #035E87;
    border-color: #035E87;
    color: #fff;
  }
  
    #updateModalTicket .custom-btn:hover {
        background-color: #02456a; 
        border-color: #02456a;
      }

    #updateModalTicket .form-control{
        background-color: rgba(255, 255, 255, 0.25);
        border-radius: 10px ;
        color: #FFFFFF;
    }

    #updateModalTicket .form-control::placeholder{
        color: #f0f0f0;
    }

    #updateModalTicket .input-group-text{
        background-color: rgba(255, 255, 255, 0.3);
        border-radius: 10px;
        color: white;
    }

    #updateModalTicket .btn-close:hover {
        color: #fff;
        background-color: #dc3545; /* Red color */
        border-color: #dc3545; /* Red color */
    }

    #updateModalTicket .btn-close {
        background-color: red; /* Darker shade of red */
        border-color: red; /* Darker shade of red */
    }

    #updateModalTicket .form-select{
        background-color: rgba(255, 255, 255, 0.3);
        border-radius: 10px;
    }
</style>

<div class="modal fade" id="updateModalTicket" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <!-- Update Ticket Form -->
            <form id="updateForm" action="" method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Update Ticket Price Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="ticketID" name="ticketID">
                    <!-- Movie Name -->
                    <div class="mb-3">
                        <label for="ticketMovieName">Movie</label>
                        <input type="text" class="form-control" id="ticketMovieName" name="ticketMovieName" readonly>
                    </div>
                    <!-- Regular field -->
                    <div class="mb-3">
                        <label for="regular">Regular</label>
                        <input type="number" class="form-control" id="regular" name="regular" step="0.01">
                    </div>
                    <!-- Premium field -->
                    <div class="mb-3">
                        <label for="premium">Premium</label>
                        <input type="number" class="form-control" id="premium" name="premium" step="0.01">
                    </div>                    
                    <!-- VIP field -->
                    <div class="mb-3">
                        <label for="vip">VIP</label>
                        <input type="number" class="form-control" id="vip" name="vip" step="0.01">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="custom-btn btn" id="updateTicketButton">Update Ticket</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="../includes/updateTicket.inc.js"></script>