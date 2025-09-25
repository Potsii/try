<?php require dirname(__FILE__) . '/components/header.php'; ?>

<link rel="stylesheet" type="text/css" href="../dist/css/admin.css">

<main class="img-container container-fluid px-0">
    <div class="d-flex" id="wrapper">
        <?php require dirname(__FILE__) . '/components/adminheader.php'; ?>
        <div class="title container-fluid min-vh-100 justify-content-center">
            <div class="row d-flex flex-column flex-sm-row p-3 mt-3" style="--bs-bg-opacity: .2;">
                <div class="col-md-10">
                    <h4>Coming Soon Dashboard</h4>
                    <small>Manage movies that have future release dates.</small>
                </div>
            </div>

            <div class="row m-3 border rounded-4 shadow p-2 ">
                <div class="card mb-0 border-0">
                    <div class="card-body p-0">
                        <form id="comingSoonForm" enctype="multipart/form-data" class="p-2">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Title</label>
                                    <input type="text" class="form-control" name="name" placeholder="Movie title" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Release Date</label>
                                    <input type="date" class="form-control" name="releaseDate" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Duration (mins)</label>
                                    <input type="number" class="form-control" name="duration" min="1" placeholder="120" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Rating</label>
                                    <input type="text" class="form-control" name="rating" placeholder="PG, R-13, ...">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Cinema</label>
                                    <select class="form-select" name="cinemaID" id="cinemaSelect" required></select>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" name="description" rows="2" placeholder="Brief synopsis" required></textarea>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Poster</label>
                                    <input type="file" class="form-control" name="pictureFile" accept="image/*">
                                    <small class="text-muted">JPG/PNG/GIF up to 5MB</small>
                                </div>
                            </div>
                            <div class="mt-3">
                                <button type="submit" class="btn btn-success"><i class="bi bi-plus-circle"></i> Add Movie</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="row m-3 border rounded-4 shadow p-2 ">
                <div class="table-responsive">
                    <table class="table" id="comingSoonTable" width="100%">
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
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
$(function(){
    // load cinemas
    $.post('../controller/main.php', { action: 'selectDataCinema' }, function(resp){
        try { resp = typeof resp === 'string' ? JSON.parse(resp) : resp; } catch(e) {}
        const opts = [];
        const data = resp.data || resp || [];
        data.forEach(function(c){
            opts.push(`<option value="${c.cinemaID}">${c.cinemaName}</option>`);
        });
        $('#cinemaSelect').html(opts.join(''));
    });

    const table = new DataTable('#comingSoonTable', {
        serverMethod: 'post',
        ajax: {
            type: 'POST',
            data: { action: 'adminComingSoonTableData' },
            url: '../controller/main.php',
            dataSrc: function(json){
                if (Array.isArray(json)) return json;
                if (json && json.data) return json.data;
                return [];
            }
        },
        columns: [
            { data: 'num' },
            { data: 'movieID' },
            { data: 'movieName' },
            { data: 'releaseDate' },
            { data: 'cinemaName' },
            { data: 'duration' },
            { data: 'rating' },
            { data: 'description' }
        ],
        columnDefs: [
            { targets: [0,1], width: '60px', orderable: false, searchable: false },
            { targets: [7], render: function(data){ return $('<div>').text(data || '').html(); } }
        ],
        order: [[2, 'asc']],
        scrollX: true,
        pageLength: 10
    });

    $('#comingSoonForm').on('submit', function(e){
        e.preventDefault();
        const formData = new FormData(this);
        formData.append('action','adminInsertComingSoonMovie');
        $.ajax({
            url: '../controller/main.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(resp){
                try { resp = typeof resp === 'string' ? JSON.parse(resp) : resp; } catch(e) {}
                if (resp && resp.success) {
                    Swal.fire('Success','Coming Soon movie added.','success');
                    $('#comingSoonForm')[0].reset();
                    table.ajax.reload();
                } else {
                    Swal.fire('Error', resp.error || 'Failed to add movie','error');
                }
            },
            error: function(){ Swal.fire('Error','Request failed','error'); }
        });
    });
});
</script>

<?php require dirname(__FILE__) . '/components/footer.php' ?>
