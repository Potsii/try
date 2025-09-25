

var modal = document.getElementById("updateModal");

$(document).ready(function () {

    // Update User Modal
    const orderDataTable = new DataTable('#myTable', {
        serverMethod: 'post',
        ajax: {
            type: 'POST',
            data: { action: 'orderTableData' },
            url: '../controller/main.php',
            dataSrc: function (json) {
                try {
                    if (typeof json === 'string') json = JSON.parse(json);
                } catch (e) {}
                if (json && json.status === 'success') return json.data;
                if (json && Array.isArray(json.data)) return json.data;
                return [];
            }
        },
        columns: [
            { data: 'num' },
            { data: 'orderID' },
            { data: 'customerName' },
            { data: 'movieName' },
            { data: 'showtimeDate' },
            { data: 'showtimeTime' },
            { data: 'totalprice' },
            { data: 'ordertime' }
        ],
        columnDefs: [
            {
                searchable: false,
                orderable: false,
                targets: [0]
            }
        ],
        order: [[7, 'desc']], // Order by ordertime descending
    });

});
