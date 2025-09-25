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

    init() {
        this.bindEvents();
        this.loadInitialData();
    }

    bindEvents() {
        // Handle seat clicks
        $(document).on('click', '.seat.available', this.handleSeatClick.bind(this));
        
        // Handle remove seat
        $(document).on('click', '.remove-seat', this.handleRemoveSeat.bind(this));
        
        // Handle reservation button
        $('#reserveBtn').click(this.handleReservation.bind(this));
        
        // Handle Book Now button
        $('#bookNowBtn').click(this.handleBookNow.bind(this));
    }

    loadInitialData() {
        const showtimeID = this.getShowtimeID();
        if (showtimeID) {
            this.loadSeatLayout(showtimeID);
        }
    }

    getShowtimeID() {
        // Get showtime ID from URL parameters
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get('showtimeID');
    }

    loadSeatLayout(showtimeID) {
        this.ajaxHandler.makeRequest('getSeatLayout', { showtimeID: showtimeID })
            .then(response => {
                console.log('Raw response:', response);
                
                if (response.success) {
                    // Use the consistent format from main.php
                    this.availableSeats = response.availableSeats || [];
                    this.reservedSeats = response.reservedSeats || [];
                    this.showtime = response.showtime || {};
                    this.allSeats = response.allSeats || [];
                    this.myReservedSeats = response.myReservedSeats || [];
                    
                    console.log('Available seats:', this.availableSeats);
                    console.log('Reserved seats:', this.reservedSeats);
                    console.log('Showtime:', this.showtime);
                    console.log('My reserved seats:', this.myReservedSeats);
                    
                    this.generateSeatLayout();
                    this.showBookNowButton();
                } else {
                    this.showError(response.message || response.error || 'Failed to load seat layout');
                }
            })
            .catch(error => {
                console.error('Error loading seat layout:', error);
                this.showError('Failed to load seat layout: ' + error.message);
            });
    }

    generateSeatLayout() {
        const baseSeats = (this.allSeats && this.allSeats.length > 0) ? this.allSeats : this.availableSeats;
        const groupedSeats = this.groupSeatsByRow(baseSeats);
        const reservedSeatIDs = this.reservedSeats.map(seat => parseInt(seat.seatID));
        const myReservedIDs = (this.myReservedSeats || []).map(id => parseInt(id));
        
        console.log('Grouped seats:', groupedSeats);
        console.log('Reserved seat IDs:', reservedSeatIDs);
        
        let layoutHTML = '';
        
        Object.keys(groupedSeats).sort().forEach(row => {
            const seats = groupedSeats[row];
            layoutHTML += '<div class="seat-row">';
            layoutHTML += `<span class="row-label">${row}</span>`;
            
            seats.forEach(seat => {
                const seatIdNum = parseInt(seat.seatID);
                const isReserved = reservedSeatIDs.includes(seatIdNum);
                const isMine = myReservedIDs.includes(seatIdNum);
                const seatClass = isReserved ? (isMine ? 'reserved mine' : 'reserved') : 'available';
                const seatTypeClass = seat.seatType.toLowerCase();
                const seatPrice = this.getSeatPrice(seat.seatType);
                
                layoutHTML += `
                    <div class="seat ${seatClass} ${seatTypeClass}" 
                         data-seat-id="${seat.seatID}"
                         data-seat-row="${seat.seatRow}"
                         data-seat-number="${seat.seatNumber}"
                         data-seat-type="${seat.seatType}"
                         data-price="${seatPrice}"
                         ${isReserved ? (isMine ? 'title="Your reservation (awaiting checkout)"' : 'title="Reserved"') : 'title="Click to select - ₱' + seatPrice.toFixed(2) + '"'}
                         ${isReserved ? (isMine ? '' : 'style="cursor: not-allowed;"') : ''}>
                        ${seat.seatNumber}
                    </div>
                `;
            });
            
            layoutHTML += '</div>';
        });
        
        $('#seatLayout').html(layoutHTML);
    }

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

    getSeatPrice(seatType) {
        if (!this.showtime) return 0;
        
        switch(seatType) {
            case 'VIP': return parseFloat(this.showtime.ticketPriceVIP) || 0;
            case 'Premium': return parseFloat(this.showtime.ticketPricePremium) || 0;
            case 'Regular': return parseFloat(this.showtime.ticketPriceRegular) || 0;
            default: return 0;
        }
    }

    handleSeatClick(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const seatID = $(e.target).data('seat-id');
        const seatRow = $(e.target).data('seat-row');
        const seatNumber = $(e.target).data('seat-number');
        const seatType = $(e.target).data('seat-type');
        const price = parseFloat($(e.target).data('price'));
        
        console.log('Seat clicked:', { seatID, seatRow, seatNumber, seatType, price });
        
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
            $(e.target).removeClass('available').addClass('selected');
            console.log('Seat added to selection');
        } else {
            // Remove seat from selection
            this.selectedSeats.splice(seatIndex, 1);
            $(e.target).removeClass('selected').addClass('available');
            console.log('Seat removed from selection');
        }
        
        console.log('Selected seats:', this.selectedSeats);
        this.updateSummary();
    }

    handleRemoveSeat(e) {
        const seatID = $(e.target).data('seat-id');
        const seatIndex = this.selectedSeats.findIndex(seat => seat.seatID === seatID);
        
        if (seatIndex !== -1) {
            this.selectedSeats.splice(seatIndex, 1);
            $(`.seat[data-seat-id="${seatID}"]`).removeClass('selected').addClass('available');
            this.updateSummary();
        }
    }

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

    updateReserveButton() {
        $('#reserveBtn').prop('disabled', this.selectedSeats.length === 0);
    }

    showBookNowButton() {
        if (this.availableSeats.length > 0) {
            $('#bookNowBtn').show();
        }
    }

    handleReservation() {
        if (this.selectedSeats.length === 0) {
            this.showError('Please select at least one seat');
            return;
        }
        
        this.showConfirmationDialog();
    }

    handleBookNow() {
        if (!this.isUserLoggedIn()) {
            this.redirectToLogin();
            return;
        }
        
        if (this.selectedSeats.length === 0) {
            this.showError('Please select at least one seat');
            return;
        }
        
        this.showConfirmationDialog();
    }

    isUserLoggedIn() {
        // Check if user is logged in (this would need to be implemented based on your session management)
        return true; // For now, assume logged in
    }

    redirectToLogin() {
        const urlParams = new URLSearchParams(window.location.search);
        const movieID = urlParams.get('movieID');
        const showtimeID = urlParams.get('showtimeID');
        
        window.location.href = `index.php?error=login_required&redirect=seatSelection&movieID=${movieID}&showtimeID=${showtimeID}`;
    }

    showConfirmationDialog() {
        Swal.fire({
            title: 'Confirm Reservation',
            html: `Are you sure you want to reserve ${this.selectedSeats.length} seat(s) for ₱${$('#totalPrice').text()}?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, Reserve!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                this.processReservation();
            }
        });
    }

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
                console.log('Reservation responses:', responses);
                const successCount = responses.filter(response => 
                    response.success && response.reservationID
                ).length;
                
                if (successCount === this.selectedSeats.length) {
                    this.showSuccess(`Successfully reserved ${successCount} seat(s)!`);
                    setTimeout(() => {
                        window.location.href = 'myReservations.php';
                    }, 2000);
                } else {
                    this.showError('Some seats could not be reserved. Please try again.');
                }
            })
            .catch(error => {
                console.error('Reservation error:', error);
                this.showError('An error occurred while reserving seats. Please try again.');
            });
    }

    showSuccess(message) {
        Swal.fire({
            title: 'Success!',
            text: message,
            icon: 'success',
            confirmButtonText: 'OK'
        });
    }

    showError(message) {
        Swal.fire({
            title: 'Error',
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
        this.baseUrl = '../controller/main.php'; // Use main.php for now
    }
    
    makeRequest(action, data = {}) {
        return new Promise((resolve, reject) => {
            $.ajax({
                url: this.baseUrl,
                method: 'POST',
                data: { action, ...data },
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
