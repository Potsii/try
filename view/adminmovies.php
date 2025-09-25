<?php
require dirname(__FILE__) . '/components/header.php';

?>

<link rel="stylesheet" type="text/css" href="../dist/css/admin.css">

<main class="img-container container-fluid px-0">
    <?php if (isset($_SESSION["role"]) && $_SESSION["role"] == "admin"): ?>
        <div class="d-flex" id="wrapper">
            <?php require dirname(__FILE__) . '/components/adminheader.php'; ?>
            <div class="title container-fluid min-vh-100 justify-content-center">
                <div class="row d-flex flex-column flex-sm-row p-3 mt-3" style="--bs-bg-opacity: .2;">
                    <div class="col-md-10">
                        <h4>Movie Dashboard</h4>
                        <small>List of all movies.</small>
                    </div>
                    <div class="col-md-2 d-flex">
                        <a type="button" class="btn btn-success m-2 p-2 w-50" name="addBtn" id="addBtn"
                            data-bs-toggle="modal" data-bs-target="#ModalAddNewMovie">Add</a>
                    </div>
                </div>
                <div class="row m-3 border rounded-4 shadow p-2 ">
                    <div class="table-responsive">
                        <table class="table" id="myTable" class="display" cellspacing="0" width="100%">
                            <thead>
                                <tr class="table-responsive">
                                    <th></th>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Release Date</th>
                                    <th>Cinema</th>
                                    <th>Duration</th>
                                    <th>Rating</th>
                                    <th>Description</th>
                                    <th>Image</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        </div>
        <?php require dirname(__FILE__) . '/../modals/addNewMovie.php';
        require dirname(__FILE__) . '/../modals/updateMovie.php';
        ?>
        <script>

            var modal = document.getElementById("updateModalMovie");

            $(document).ready(function () {

                var selectedFileName;

                $('#myTable').on('click', '.updateBtn', function () {
                    console.log('update button clicked');
                    var rowData = empDataTable.row($(this).closest('tr')).data();
                    $('#updateModalMovie #movieID').val(rowData.movieID);
                    $('#updateModalMovie #updateMovieName').val(rowData.movieName);
                    $('#updateModalMovie #updateReleaseDate').val(rowData.releaseDate);
                    $('#updateModalMovie #updateDuration').val(rowData.duration);
                    $('#updateModalMovie #updateRating').val(rowData.rating);
                    $('#updateModalMovie #updateDescription').val(rowData.description);
                    $('#updateModalMovie #oldMoviePicture').val(rowData.movieImg);

                    // Show the modal first, then set cinema value after cinema data is loaded
                    $('#updateModalMovie').modal('show');
                    
                    // Set cinema value after a short delay to ensure cinema data is loaded
                    setTimeout(function() {
                        $('#updateModalMovie #updateCinemaName').val(rowData.cinemaID);
                    }, 500);
                    
                    // Show current image filename
                    if (rowData.movieImg) {
                        $('#updateModalMovie #updateMovieImage').next('.file-info').remove();
                        $('#updateModalMovie #updateMovieImage').after('<small class="text-muted file-info">Current: ' + rowData.movieImg + '</small>');
                    }
                });


                // Update User Modal
                const empDataTable = new DataTable('#myTable', {
                    serverMethod: 'post',
                    ajax: {
                        type: 'POST',
                        data: { action: 'movieTableData' },
                        url: '../controller/main.php'
                    },
                    columns: [
                        { data: 'num' },
                        { data: 'movieID' },
                        { data: 'movieName' },
                        { data: 'releaseDate' },
                        { data: 'cinemaName' },
                        { data: 'duration' },
                        { data: 'rating' },
                        { data: 'description' },
                        { data: 'movieImg' },
                        {
                            data: null,
                            defaultContent: '<div class="row row-cols-2"><div class="col"><button type="button" class="btn btn-primary me-0 updateBtn" name="updateBtn" data-bs-toggle="tooltip" data-bs-placement="top" title="Update"><i class="bi bi-pencil-fill"></i></button></div><div class="col"><button type="button" class="btn btn-danger me-4 deleteBtn" name="deleteBtn" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete"><i class="bi bi-trash-fill"></i></button></div></div>'
                        }
                    ],
                    columnDefs: [
                        {
                            searchable: false,
                            orderable: false,
                            targets: [0, 9]
                        }

                    ],
                    order: [[1, 'asc']],
                    scrollX: true,
                });

                $('#myTable').on('click', '.deleteBtn', function () {
                    var rowData = empDataTable.row($(this).closest('tr')).data();
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: '../controller/main.php',
                                method: 'POST',
                                data: {
                                    action: 'adminDeleteMovie',
                                    id: rowData.movieID,
                                    pictureName: rowData.movieImg
                                },
                                success: function (response) {
                                    console.log(response);
                                    Swal.fire(
                                        'Deleted!',
                                        'Movie has been deleted.',
                                        'success'
                                    )
                                    empDataTable.ajax.reload();
                                },
                                error: function () {
                                    Swal.fire(
                                        'Error!',
                                        'Something went wrong.',
                                        'error'
                                    )
                                }
                            });
                        }
                    });
                });

                // Add New Movie Modal
                $('#addMovieForm').submit(function (e) {
                    e.preventDefault();
                    var formData = new FormData(this);
                    formData.append('action', 'adminInsertDataMovie');

                    $.ajax({
                        url: '../controller/main.php',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function (response) {
                            console.log(response);
                            $('#ModalAddNewMovie').modal('hide');
                            $('#addMovieForm')[0].reset();
                            empDataTable.ajax.reload();
                            Swal.fire(
                                'Success!',
                                'Movie has been added successfully.',
                                'success'
                            )
                        },
                        error: function () {
                            Swal.fire(
                                'Error!',
                                'Something went wrong.',
                                'error'
                            )
                        }
                    });
                });

                // Update Movie Modal
                $('#updateMovieForm').submit(function (e) {
                    e.preventDefault();
                    var formData = new FormData(this);
                    formData.append('action', 'adminUpdateDataMovie');

                    $.ajax({
                        url: '../controller/main.php',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function (response) {
                            console.log(response);
                            $('#updateModalMovie').modal('hide');
                            $('#updateMovieForm')[0].reset();
                            empDataTable.ajax.reload();
                            Swal.fire(
                                'Success!',
                                'Movie has been updated successfully.',
                                'success'
                            )
                        },
                        error: function () {
                            Swal.fire(
                                'Error!',
                                'Something went wrong.',
                                'error'
                            )
                        }
                    });
                });
            });
        </script>
    <?php endif; ?>
</main>
<?php require dirname(__FILE__) . '/components/footer.php' ?>