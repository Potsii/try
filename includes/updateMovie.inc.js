$(document).ready(function() {
    // Load cinema data when modal opens
    $('#updateModalMovie').on('show.bs.modal', function() {
        loadCinemaData();
    });

    // Handle file input change
    $('#updateMovieImage').on('change', function() {
        var file = this.files[0];
        if (file) {
            $('#pictureName').val(file.name);
            // Show selected filename
            $(this).next('.file-info').remove();
            $(this).after('<small class="text-muted file-info">Selected: ' + file.name + '</small>');
        }
    });

    // Load cinema data from server
    function loadCinemaData() {
        $.ajax({
            url: '../controller/main.php',
            type: 'POST',
            data: {
                action: 'selectDataCinema'
            },
            success: function(response) {
                try {
                    var data = JSON.parse(response);
                    var select = $('#updateCinemaName');
                    select.empty();
                    select.append('<option value="">Select Cinema</option>');
                    
                    // Handle both response formats
                    var cinemaData = data.data || data;
                    
                    if (Array.isArray(cinemaData)) {
                        cinemaData.forEach(function(cinema) {
                            select.append('<option value="' + cinema.cinemaID + '">' + cinema.cinemaName + '</option>');
                        });
                    }
                } catch (e) {
                    console.error('Error parsing cinema data:', e);
                    console.log('Raw response:', response);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading cinema data:', error);
                console.log('Response:', xhr.responseText);
            }
        });
    }
});
