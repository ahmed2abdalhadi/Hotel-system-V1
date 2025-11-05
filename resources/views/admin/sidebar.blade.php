<nav id="sidebar">
    <!-- Sidebar Header-->
    <div class="sidebar-header d-flex align-items-center">
        <div class="avatar">
            <img src="img/avatar-6.jpg" alt="..." class="img-fluid rounded-circle">
        </div>
        <div class="title">
            <h1 class="h5">Mark Stephen</h1>
            <p>Web Designer</p>
        </div>
    </div>

    <!-- Sidebar Navigation Menus -->
    <span class="heading">Main</span>
    <ul class="list-unstyled">
        <li class="active">
            <a href="{{ url('/') }}"><i class="icon-home"></i>Home</a>
           <a  href="{{ url('create_room') }}"></i>Add ROOMS</a>
            <a href="{{ url('view_room') }}"></i>View ROOMS</a>


        <a href="{{ url('bookings') }}"><i class="icon-home"></i>View ROOMS</a>

        <a href="{{ url('view_gallary') }}"><i class="icon-home"></i>Gallary</a>


        <a href="{{ url('all_messages') }}"><i class="icon-home"></i>Messages</a>


        </li>


    </ul>


</nav>
