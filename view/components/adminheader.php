<style>
    @font-face {
        font-family: 'Montserrat';
        src: url('../dist/fonts/Montserrat/Montserrat-Regular.otf') format('opentype');
        /* Adjust the path and file format accordingly */
        font-weight: normal;
        font-style: normal;
    }

    #sidebar-wrapper {
        background-image: url('img/adminbg.png');
        font-family: 'Montserrat';
    }

    .list-group-item {
        background-color: transparent;
    }

    .list-group-item:hover {
        background-color: black;
    }

    #adminList {
        color: white;
    }

    #adminList:hover {
        color: greenyellow;
    }
</style>

<div class="border-0 bg-white" id="sidebar-wrapper">
    <div class="sidebar-heading border-bottom bg-light"><img src="img/admin.png" class="img-fluid svgSize"
            alt="My SVG Image">&nbsp;&nbsp;&nbsp; Administrator</div>
    <div class="list-group list-group-flush" id="adminList">
        <a class="list-group-item list-group-item-action p-3" data-bs-toggle="modal"
            data-bs-target="#profileModal">&nbsp;&nbsp;Profile</a>
        <a class="list-group-item list-group-item-action p-3" href="admin.php">&nbsp;&nbsp;Overview</a>
        <a class="list-group-item list-group-item-action p-3" href="movies.php">&nbsp;&nbsp;Movies</a>
        <a class="list-group-item list-group-item-action p-3" href="adminmovies.php">&nbsp;&nbsp;Movie Management</a>
        <a class="list-group-item list-group-item-action p-3" href="adminComingSoon.php">&nbsp;&nbsp;Coming Soon</a>
        <a class="list-group-item list-group-item-action p-3" href="adminCinemas.php">&nbsp;&nbsp;Cinemas</a>
        <a class="list-group-item list-group-item-action p-3" href="adminTicket.php">&nbsp;&nbsp;Tickets</a>
        <a class="list-group-item list-group-item-action p-3" href="adminOrders.php">&nbsp;&nbsp;Orders</a>

    </div>
</div>
<div id="page-content-wrapper" class="px-0 container-fluid">
    <nav class="row navbar navbar-expand-lg navbar-light bg-light border-bottom">
        <div class="container-fluid">
            <button class="btn" id="sidebarToggle"><span class="navbar-toggler-icon"></span></button>
        </div>
    </nav>
    <!-- Admin header content loaded -->