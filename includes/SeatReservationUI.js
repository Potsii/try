/**
 * Seat Reservation UI Class
 * Handles all seat reservation frontend functionality
 */
class SeatReservationUI {
    constructor() {
        this.selectedSeats = [];
        this.availableSeats = [];
        this.reservedSeats = [];
        this.showtime = null;
        this.ajaxHandler = new AjaxHandler();
        this.init();
    }

    /**
     * Initialize the UI
     */
    init() {
        this.bindEvents();
        this.loadInitialData();
    }

    /**
     * Bind event listeners
     */
    bindEvents() {
        // Seat click events
        $(document).on('click', '.seat.available', (e) => this.handleSeatClick(e));
        
        // Remove seat events
        $(document).on('click', '.remove-seat', (e) => this.handleRemoveSeat(e));
        
        // Reservation button events
        $('#reserveBtn').on('click', () => this.handleReservation());
        $('#bookNowBtn').on('click', () => this.handleBookNow());
        
        // Form submission events
        $('#seatSelectionForm').on('submit', (e) => this.handleFormSubmit(e));
    }

    /**
     * Load initial data
     */
    loadInitialData() {
        const showtimeID = this.getShowtimeID();
        if (showtimeID) {
            this.loadSeatLayout(showtimeID);
        }
    }

    /**
     * Get showtime ID from URL or data attribute
     */
    getShowtimeID() {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get('showtimeID') || $('#showtimeID').val();
    }

    /**
     * Load seat layout via AJAX
     */
    loadSeatLayout(showtimeID) {
        this.ajaxHandler.makeRequest('getSeatLayout', { showtimeID: showtimeID })
            .then(response => {
                if (response.success) {
                    this.availableSeats = response.data.availableSeats;
                    this.reservedSeats = response.data.reservedSeats;
                    this.showtime = response.data.showtime;
                    this.generateSeatLayout();
                    this.updateSummary();
                    this.showBookNowButton();
                } else {
                    this.showError(response.message);
                }
            })
            .catch(error => {
                this.showError('Failed to load seat layout');
                console.error('Error loading seat layout:', error);
            });
    }

    /**
     * Generate seat layout HTML
     */
    generateSeatLayout() {
        const groupedSeats = this.groupSeatsByRow(this.availableSeats);
        const reservedSeatIDs = this.reservedSeats.map(seat => seat.seatID);
        
        let layoutHTML = '';
        
        Object.keys(groupedSeats).sort().forEach(row => {
            const seats = groupedSeats[row];
            layoutHTML += '<div class="seat-row">';
            layoutHTML += `<span class="row-label">${row}</span>`;
            
            seats.forEach(seat => {
                const isReserved = reservedSeatIDs.includes(parseInt(seat.seatID));
                const seatClass = isReserved ? 'reserved' : 'available';
                const seatTypeClass = seat.seatType.toLowerCase();
                const seatPrice = this.getSeatPrice(seat.seatType);
                
                layoutHTML += `
                    <div class="seat ${seatClass} ${seatTypeClass}" 
                         data-seat-id="${seat.seatID}"
                         data-seat-row="${seat.seatRow}"
                         data-seat-number="${seat.seatNumber}"
                         data-seat-type="${seat.seatType}"
                         data-price="${seatPrice}"
                         ${isReserved ? 'title="Reserved"' : 'title="Click to select - ₱' + seatPrice.toFixed(2) + '"'}
                         ${isReserved ? 'style="cursor: not-allowed;"' : ''}>
                        ${seat.seatNumber}
                    </div>
                `;
            });
            
            layoutHTML += '</div>';
        });
        
        $('#seatLayout').html(layoutHTML);
    }

    /**
     * Group seats by row
     */
    groupSeatsByRow(seats) {
        const grouped = {};
        seats.forEach(seat => {
            if (!grouped[seat.seatRow]) {
                grouped[seat.seatRow] = [];
            }
            grouped[seat.seatRow].push(seat);
        });
        return grouped;
    }

    /**
     * Get seat price based on type
     */
    getSeatPrice(seatType) {
        if (!this.showtime) return 0;
        
        switch(seatType) {
            case 'VIP': return parseFloat(this.showtime.ticketPriceVIP) || 0;
            case 'Premium': return parseFloat(this.showtime.ticketPricePremium) || 0;
            case 'Regular': return parseFloat(this.showtime.ticketPriceRegular) || 0;
            default: return 0;
        }
    }

    /**
     * Handle seat click
     */
    handleSeatClick(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const $seat = $(e.currentTarget);
        const seatID = $seat.data('seat-id');
        const seatRow = $seat.data('seat-row');
        const seatNumber = $seat.data('seat-number');
        const seatType = $seat.data('seat-type');
        const price = parseFloat($seat.data('price'));
        
        const seatIndex = this.selectedSeats.findIndex(seat => seat.seatID === seatID);
        
        if (seatIndex === -1) {
            // Add seat to selection
            this.selectedSeats.push({
                seatID: seatID,
                seatRow: seatRow,
                seatNumber: seatNumber,
                seatType: seatType,
                price: price
            });
            $seat.removeClass('available').addClass('selected');
        } else {
            // Remove seat from selection
            this.selectedSeats.splice(seatIndex, 1);
            $seat.removeClass('selected').addClass('available');
        }
        
        this.updateSummary();
    }

    /**
     * Handle remove seat
     */
    handleRemoveSeat(e) {
        const seatID = $(e.currentTarget).data('seat-id');
        const seatIndex = this.selectedSeats.findIndex(seat => seat.seatID === seatID);
        
        if (seatIndex !== -1) {
            this.selectedSeats.splice(seatIndex, 1);
            $(`.seat[data-seat-id="${seatID}"]`).removeClass('selected').addClass('available');
            this.updateSummary();
        }
    }

    /**
     * Update reservation summary
     */
    updateSummary() {
        const regularCount = this.selectedSeats.filter(seat => seat.seatType === 'Regular').length;
        const premiumCount = this.selectedSeats.filter(seat => seat.seatType === 'Premium').length;
        const vipCount = this.selectedSeats.filter(seat => seat.seatType === 'VIP').length;
        
        $('#regularCount').text(regularCount);
        $('#premiumCount').text(premiumCount);
        $('#vipCount').text(vipCount);
        
        const total = this.selectedSeats.reduce((sum, seat) => sum + seat.price, 0);
        $('#totalPrice').text('₱' + total.toFixed(2));
        
        this.updateSelectedSeatsList();
        this.updateReserveButton();
    }

    /**
     * Update selected seats list
     */
    updateSelectedSeatsList() {
        const seatsList = $('#selectedSeatsList');
        if (this.selectedSeats.length === 0) {
            seatsList.html('<p class="text-muted">No seats selected</p>');
        } else {
            seatsList.html(this.selectedSeats.map(seat => 
                `<div class="selected-seat-item">
                    <span>${seat.seatRow}${seat.seatNumber} (${seat.seatType})</span>
                    <span>₱${seat.price.toFixed(2)}</span>
                    <i class="fas fa-times remove-seat" data-seat-id="${seat.seatID}"></i>
                </div>`
            ).join(''));
        }
    }

    /**
     * Update reserve button state
     */
    updateReserveButton() {
        $('#reserveBtn').prop('disabled', this.selectedSeats.length === 0);
    }

    /**
     * Show book now button
     */
    showBookNowButton() {
        if (this.availableSeats.length > 0) {
            $('#bookNowBtn').show();
        }
    }

    /**
     * Handle reservation
     */
    handleReservation() {
        if (this.selectedSeats.length === 0) {
            this.showError('Please select at least one seat');
            return;
        }
        
        this.showConfirmationDialog()
            .then((result) => {
                if (result.isConfirmed) {
                    this.processReservation();
                }
            });
    }

    /**
     * Handle book now button
     */
    handleBookNow() {
        // Check if user is logged in
        if (!this.isUserLoggedIn()) {
            this.redirectToLogin();
            return;
        }
        
        if (this.selectedSeats.length === 0) {
            this.showError('Please select at least one seat');
            return;
        }
        
        this.showConfirmationDialog()
            .then((result) => {
                if (result.isConfirmed) {
                    this.processReservation();
                }
            });
    }

    /**
     * Check if user is logged in
     */
    isUserLoggedIn() {
        return typeof userLoggedIn !== 'undefined' && userLoggedIn === true;
    }

    /**
     * Redirect to login page
     */
    redirectToLogin() {
        const currentUrl = window.location.href;
        window.location.href = `index.php?error=login_required&redirect=seatSelection&returnUrl=${encodeURIComponent(currentUrl)}`;
    }

    /**
     * Show confirmation dialog
     */
    showConfirmationDialog() {
        return Swal.fire({
            title: 'Confirm Reservation',
            html: `Are you sure you want to reserve ${this.selectedSeats.length} seat(s) for ₱${$('#totalPrice').text()}?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, Reserve!',
            cancelButtonText: 'Cancel'
        });
    }

    /**
     * Process reservation
     */
    processReservation() {
        const promises = this.selectedSeats.map(seat => {
            return this.ajaxHandler.makeRequest('reserveSeat', {
                showtimeID: this.showtime.showtimeID,
                seatID: seat.seatID,
                pricePaid: seat.price
            });
        });
        
        Promise.all(promises)
            .then(responses => {
                const successCount = responses.filter(response => response.success).length;
                
                if (successCount === this.selectedSeats.length) {
                    this.showSuccess(`Successfully reserved ${successCount} seat(s)!`)
                        .then(() => {
                            window.location.href = 'myReservations.php';
                        });
                } else {
                    this.showError('Some seats could not be reserved. Please try again.');
                }
            })
            .catch(error => {
                this.showError('An error occurred while reserving seats. Please try again.');
                console.error('Reservation error:', error);
            });
    }

    /**
     * Handle form submission
     */
    handleFormSubmit(e) {
        e.preventDefault();
        this.handleReservation();
    }

    /**
     * Show success message
     */
    showSuccess(message) {
        return Swal.fire({
            title: 'Success!',
            text: message,
            icon: 'success',
            confirmButtonText: 'OK'
        });
    }

    /**
     * Show error message
     */
    showError(message) {
        Swal.fire({
            title: 'Error!',
            text: message,
            icon: 'error',
            confirmButtonText: 'OK'
        });
    }
}

/**
 * AJAX Handler Class
 * Handles all AJAX requests
 */
class AjaxHandler {
    constructor() {
        this.baseUrl = '../controller/ajax_handler.php';
    }

    /**
     * Make AJAX request
     */
    makeRequest(action, data = {}) {
        return new Promise((resolve, reject) => {
            $.ajax({
                url: this.baseUrl,
                method: 'POST',
                data: {
                    action: action,
                    ...data
                },
                success: function(response) {
                    try {
                        const result = typeof response === 'string' ? JSON.parse(response) : response;
                        resolve(result);
                    } catch (e) {
                        reject(new Error('Invalid JSON response'));
                    }
                },
                error: function(xhr, status, error) {
                    reject(new Error(`AJAX Error: ${error}`));
                }
            });
        });
    }
}

// Initialize when document is ready
$(document).ready(function() {
    window.seatReservationUI = new SeatReservationUI();
});
