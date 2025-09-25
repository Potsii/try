<?php require dirname(__FILE__) . '/components/header.php'; ?>

<link rel="stylesheet" type="text/css" href="../dist/css/admin.css">

<main class="img-container container-fluid px-0">
    <div class="d-flex" id="wrapper">
        <?php require dirname(__FILE__) . '/components/adminheader.php'; ?>
        <div class="title container-fluid min-vh-100 justify-content-center">
            <div class="row d-flex flex-column flex-sm-row p-3 mt-3" style="--bs-bg-opacity: .2;">
                <div class="col-md-10">
                    <h4>Cinema Dashboard</h4>
                    <small>Manage cinemas available for movies.</small>
                </div>
            </div>

    <div class="row m-3 border rounded-4 shadow p-2 ">
        <div class="card mb-0 border-0">
        <div class="card-body p-0">
            <form id="cinemaForm">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Cinema Name</label>
                        <input type="text" class="form-control" name="cinemaName" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Location</label>
                        <input type="text" class="form-control" name="location" required>
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-success"><i class="bi bi-plus-circle"></i> Add Cinema</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row m-3 border rounded-4 shadow p-2 ">
        <div class="table-responsive">
            <table class="table" id="cinemaTable" width="100%">
                <thead>
                    <tr class="table-responsive">
                        <th></th>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Location</th>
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
    const table = new DataTable('#cinemaTable', {
        serverMethod: 'post',
        ajax: {
            type: 'POST',
            data: { action: 'adminCinemaTableData' },
            url: '../controller/main.php',
            dataSrc: function(json){
                if (Array.isArray(json)) return json;
                if (json && json.data) return json.data;
                return [];
            }
        },
        columns: [
            { data: 'num' },
            { data: 'cinemaID' },
            { data: 'cinemaName' },
            { data: 'location' }
        ],
        order: [[1,'desc']]
    });

    $('#cinemaForm').on('submit', function(e){
        e.preventDefault();
        $.post('../controller/main.php', {
            action: 'adminAddCinema',
            cinemaName: $('input[name=cinemaName]').val(),
            location: $('input[name=location]').val()
        }, function(resp){
            try { resp = typeof resp === 'string' ? JSON.parse(resp) : resp; } catch(e) {}
            if (resp && resp.success) {
                Swal.fire('Success','Cinema added.','success');
                $('#cinemaForm')[0].reset();
                table.ajax.reload();
            } else {
                Swal.fire('Error', resp.error || 'Failed to add cinema','error');
            }
        });
    });
});
</script>

<?php require dirname(__FILE__) . '/components/footer.php' ?>
