<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AdminLTE 3 | BIBLIO</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <!-- Toastr -->
    <link rel="stylesheet" href="{{ asset('plugins/toastr/toastr.min.css') }}">
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
    <!-- bootstrap -->
    <link rel="stylesheet" href="{{ asset('dist/css/bootstrap.min.css') }}">
    <!-- fullCalendar -->
    <link rel="stylesheet" href="{{ asset('plugins/fullcalendar/main.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
    <!-- flag-icon-css -->
    <link rel="stylesheet" href="{{ asset('plugins/flag-icon-css/css/flag-icon.min.css') }}">
    <!-- bootstrap-icon-css -->
    <link href="{{ asset('icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    {{--
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"> --}}
    {!! ToastMagic::styles() !!}
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        @php
        if (session()->has('locale')) {
        $locale = session()->get('locale');
        }else{
        $locale = app()->getLocale();
        }
        @endphp
        @php
        // $prefix= Route::getCurrentRoute()->getPrefix();
        $routeName = Route::getCurrentRoute()->getName();
        //$user_image = App\Models\User::where('id', Auth::user()->id)->first();
        //$user_image = Str::substr($user_image->profile_image, 15);
        //dd($user_image);
        @endphp
        <!-- Navbar -->
        {{-- @dd($user_image) --}}
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">
                <!-- Exemple dans un layout Bootstrap -->
                {{-- <div class="collapse navbar-collapse">
                    <div class="d-flex ms-auto">
                        <livewire:language-switcher />
                    </div>
                </div> --}}
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        @switch($locale)
                            @case('en')
                            <i class="flag-icon flag-icon-us"></i>
                            @break
                            @case('fr')
                            <i class="flag-icon flag-icon-fr"></i>
                            @break
                            @default
                        @endswitch
                    </a>
                    <div class="dropdown-menu dropdown-menu-right p-0">
                        <a href="{{ route('change.language', ['locale'=> 'en']) }}"
                            class="dropdown-item {{ $locale == 'en' ? 'active' : ''}}">
                            <i class="flag-icon flag-icon-us mr-2"></i> {{ __('messages.english') }}
                        </a>
                        {{-- <a href="#" class="dropdown-item">
                            <i class="flag-icon flag-icon-de mr-2"></i> German
                        </a> --}}
                        <a href="{{ route('change.language', ['locale'=> 'fr']) }}"
                            class="dropdown-item {{ $locale == 'fr' ? 'active' : ''}}">
                            <i class="flag-icon flag-icon-fr mr-2"></i> {{ __('messages.french') }}
                        </a>
                        {{-- <a href="#" class="dropdown-item">
                            <i class="flag-icon flag-icon-es mr-2"></i> Spanish
                        </a> --}}
                    </div>
                </li>
                <li class="nav-item dropdown user-menu">
                    <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                        @if(Auth::user()->profile_image)
                        <img src="{{ Storage::url(Auth::user()->profile_image) }}"
                            class="user-image img-circle elevation-2" alt="User Image">
                        @else
                        <img src="{{ asset('profile_images/profile.png') }}" class="user-image img-circle elevation-2"
                            alt="">
                        @endif
                        <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                        <!-- User image -->
                        <li class="user-header bg-primary">
                            @if(Auth::user()->profile_image)
                            <img src="{{ Storage::url(Auth::user()->profile_image) }}"
                                class="user-image img-circle elevation-2" alt="User Image">
                            @else
                            <img src="{{ asset('profile_images/profile.png') }}"
                                class="user-image img-circle elevation-2" alt="">
                            @endif
                            <p>
                                {{ Auth::user()->name }}
                                <small> {{ Auth::user()->created_at->diffForHumans() }}</small>
                            </p>
                        </li>
                        <!-- Menu Footer-->
                        <li class="user-footer">
                            <a href="{{ route('profile.edit') }}" class="btn btn-default btn-flat">Profile</a>
                            <a class="btn btn-default btn-flat float-right nav-link" href="{{ route('logout') }}"
                                onclick="event.preventDefault();
                                                document.getElementById('logout-form').submit();">
                                {{ __('Logout') }}
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                        <i class="fas fa-expand-arrows-alt"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
                        <i class="fas fa-th-large"></i>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="{{ route('dashboard') }}" class="brand-link">
                <img src="{{ asset('dist/img/AdminLTELogo.png') }}" alt="" class="brand-image img-circle elevation-3"
                    style="opacity: .8">
                <span class="brand-text font-weight-light">ISETAG BIBLIO</span>
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar user panel (optional) -->
                {{-- <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">
                        <img src="dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
                    </div>
                    <div class="info">
                        <a href="#" class="d-block">Alexander Pierce</a>
                    </div>
                </div> --}}

                <!-- SidebarSearch Form -->
                {{-- <div class="form-inline">
                    <div class="input-group" data-widget="sidebar-search">
                        <input class="form-control form-control-sidebar" type="search" placeholder="Search"
                            aria-label="Search">
                        <div class="input-group-append">
                            <button class="btn btn-sidebar">
                                <i class="fas fa-search fa-fw"></i>
                            </button>
                        </div>
                    </div>
                </div> --}}

                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">
                        <!-- Add icons to the links using the .nav-icon class
                        with font-awesome or any other icon font library -->
                        @can('view dashboard')
                            <li class="nav-item">
                                <a href="{{ route('dashboard') }}"
                                    class="nav-link {{ $routeName =='dashboard' ? 'active' : ''}}">
                                    <i class="bi bi-speedometer"></i>
                                    <p>
                                        Dashboard
                                    </p>
                                </a>
                            </li>
                        @endcan

                        @can('manage users')
                            <li class="nav-item">
                                <a href="{{ route('users') }}"
                                    class="nav-link {{ $routeName =='users' ? 'active' : ''}}">
                                    <i class="nav-icon fas fa-user-cog"></i>
                                    <p>
                                        Users & Roles
                                    </p>
                                </a>
                            </li>
                        @endcan
                        @can('manage members')
                            <li
                                class="nav-item {{ $routeName =='members.index' || $routeName == 'members.create' ? 'menu-open' : ''}}">
                                <a href=""
                                    class="nav-link {{ $routeName =='members.index' || $routeName == 'members.create' ? 'active' : ''}}">
                                    <i class="nav-icon fas fa-user-friends"></i>
                                    <p>
                                        Members
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">

                                        <a href="{{ route('members.index') }}"
                                            class="nav-link {{ $routeName =='members.index' ? 'active' : ''}}">
                                            <i class="nav-icon fas fa-list-ol"></i>
                                            <p>List Members</p>
                                        </a>

                                    </li>
                                    <li class="nav-item">

                                        <a href="{{ route('members.create') }}"
                                            class="nav-link {{ $routeName =='members.create' ? 'active' : ''}}">
                                            <i class="nav-icon fas fa-plus-circle"></i>
                                            <p>Add Member</p>
                                        </a>

                                    </li>
                                </ul>
                            </li>
                        @endcan
                        @can('manage categories')
                            <li
                                class="nav-item {{ $routeName =='categories.index' || $routeName == 'categories.create' ? 'menu-open' : ''}}">
                                <a href=""
                                    class="nav-link {{ $routeName =='categories.index' || $routeName == 'categories.create' ? 'active' : ''}}">
                                    <i class="nav-icon fas fa-layer-group"></i>
                                    <p>
                                        Categories
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">

                                        <a href="{{ route('categories.index') }}"
                                            class="nav-link {{ $routeName =='categories.index' ? 'active' : ''}}">
                                            <i class="nav-icon fas fa-list-ol"></i>
                                            <p>List Categories</p>
                                        </a>

                                    </li>
                                    <li class="nav-item">

                                        <a href="{{ route('categories.create') }}"
                                            class="nav-link {{ $routeName =='categories.create' ? 'active' : ''}}">
                                            <i class="nav-icon fas fa-plus-circle"></i>
                                            <p>Add Category</p>
                                        </a>

                                    </li>
                                </ul>
                            </li>
                        @endcan
                        @can('manage authors')
                            <li
                                class="nav-item {{ $routeName =='authors.index' || $routeName == 'authors.create' ? 'menu-open' : ''}}">
                                <a href=""
                                    class="nav-link {{ $routeName =='authors.index' || $routeName == 'authors.create' ? 'active' : ''}}">
                                    <i class="nav-icon fas fa-people-carry"></i>
                                    <p>
                                        Authors
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('authors.index') }}"
                                            class="nav-link {{ $routeName =='authors.index' ? 'active' : ''}}">
                                            <i class="nav-icon fas fa-list-ol"></i>
                                            <p>List Authors</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('authors.create') }}"
                                            class="nav-link {{ $routeName =='authors.create' ? 'active' : ''}}">
                                            <i class="nav-icon fas fa-plus-circle"></i>
                                            <p>Add Author</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endcan
                        {{-- @can('manage books')
                            <li class="nav-item">
                                <a href="{{ route('books.index') }}"
                                    class="nav-link {{ $routeName =='books.index' ? 'active' : ''}}">
                                    <i class="nav-icon fas fa-book"></i>
                                    <p>
                                        Manage Books
                                        books.import-export
                                    </p>
                                </a>
                            </li>
                        @endcan --}}
                        @can('manage books')
                            <li
                                class="nav-item {{ $routeName =='books.index' || $routeName == 'books.create' || $routeName == 'books.import-export' ? 'menu-open' : ''}}">
                                <a href=""
                                    class="nav-link {{ $routeName =='books.index' || $routeName == 'books.create' || $routeName == 'books.import-export' ? 'active' : ''}}">
                                    <i class="nav-icon fas fa-book"></i>
                                    <p>
                                        Books
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('books.index') }}"
                                            class="nav-link {{ $routeName =='books.index' ? 'active' : ''}}">
                                            <i class="nav-icon fas fa-list-ol"></i>
                                            <p>Manage Books</p>
                                        </a>
                                    </li>
                                    {{-- <li class="nav-item">
                                        <a href="{{ route('books.create') }}"
                                            class="nav-link {{ $routeName =='books.create' ? 'active' : ''}}">
                                            <i class="nav-icon fas fa-plus-circle"></i>
                                            <p>Add Book</p>
                                        </a>
                                    </li> --}}
                                    <li class="nav-item">
                                        <a href="{{ route('books.import-export') }}"
                                            class="nav-link {{ $routeName =='books.import-export' ? 'active' : ''}}">
                                            <i class="nav-icon fas fa-arrows-alt-h"></i>
                                            <p>Import/Export Books</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endcan
                        @can('manage borrowings')
                            <li
                                class="nav-item {{ $routeName =='borrowings.index' || $routeName == 'borrowings.my' ? 'menu-open' : ''}}">
                                <a href=""
                                    class="nav-link {{ $routeName =='borrowings.index' || $routeName == 'borrowings.my' ? 'active' : ''}}">
                                    <i class="nav-icon fas fa-hand-holding"></i>
                                    <p>
                                        Borrowings
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('borrowings.index') }}"
                                            class="nav-link {{ $routeName =='borrowings.index' ? 'active' : ''}}">
                                            <i class="nav-icon fas fa-plus-circle"></i>
                                            <p>Add Borrowing</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('borrowings.my') }}"
                                            class="nav-link {{ $routeName =='borrowings.my' ? 'active' : ''}}">
                                            <i class="nav-icon fas fa-hand-holding"></i>
                                            <p>My Borrowings</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endcan
                        @can('manage settings')
                            <li class="nav-item">
                                <a href="{{ route('settings') }}"
                                    class="nav-link {{ $routeName =='settings' ? 'active' : ''}}">
                                    <i class="nav-icon fas fa-cogs"></i>
                                    <p>
                                        Setting
                                    </p>
                                </a>
                            </li>
                        @endcan
                        @can('manage reports')
                            <li class="nav-item">
                                <a href="{{ route('reports') }}"
                                    class="nav-link {{ $routeName =='reports' ? 'active' : ''}}">
                                    <i class="nav-icon fas fa-receipt"></i>
                                    <p>
                                        Borrowings Report
                                    </p>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            {{-- <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">Starter Page</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">Starter Page</li>
                            </ol>
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div> --}}
            <!-- /.content-header -->

            <!-- Main content -->
            <div class="content">
                <div class="container-fluid">

                    @if (isset($slot))
                    {{ $slot }}
                    @else
                    @yield('content')
                    @endif

                </div><!-- /.container-fluid -->
            </div>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
            <div class="p-3">

                <ul class="list-group">
                    <!-- User image -->
                    <li class="list-group-item">
                        <div class="text-center">
                            @if(Auth::user()->profile_image)
                            <img src="{{ Storage::url(Auth::user()->profile_image) }}"
                                class="user-image img-circle elevation-2" alt="User Image">
                            @else
                            <img src="{{ asset('profile_images/profile.png') }}"
                                class="user-image img-circle elevation-2" alt="">
                            @endif
                            <p>
                                {{ Auth::user()->name }}
                                <small> {{ Auth::user()->created_at->diffForHumans() }}</small>
                            </p>
                        </div>

                    </li>
                    <!-- Menu Footer-->
                    <li class="list-group-item">
                        <a href="{{ route('profile.edit') }}" class="btn btn-default btn-flat">Profile</a>
                        <a class="btn btn-default btn-flat float-right" href="{{ route('logout') }}" onclick="event.preventDefault();
                                            document.getElementById('logout-form').submit();">
                            {{ __('Logout') }}
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>
        </aside>
        <!-- /.control-sidebar -->

        <!-- Main Footer -->
        <footer class="main-footer">
            <!-- To the right -->
            <div class="float-right d-none d-sm-inline">
                Isetag 2025
            </div>
            <!-- Default to the left -->
            <strong>Copyright &copy; ISETAG 2014-2025 <a href="https://adminlte.io">AdminLTE.io</a>.</strong> All
            rights
            reserved.
        </footer>

    </div>
    <!-- ./wrapper -->

    <!-- REQUIRED SCRIPTS -->

    <!-- jQuery -->
    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Toastr -->
    <script src="{{ asset('plugins/toastr/toastr.min.js') }}"></script>
    <!-- Select2 -->
    <script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script>
    <!-- DataTables  & Plugins -->
    <script src="{{ asset('plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('plugins/jszip/jszip.min.js') }}"></script>
    <script src="{{ asset('plugins/pdfmake/pdfmake.min.js') }}"></script>
    <script src="{{ asset('plugins/pdfmake/vfs_fonts.js') }}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>
    <!-- jQuery UI -->
    <script src="{{ asset('plugins/jquery-ui/jquery-ui.min.js') }}"></script>
    <!-- fullCalendar 2.2.5 -->
    <script src="{{ asset('plugins/moment/moment.min.js') }}"></script>
    <script src="{{ asset('plugins/fullcalendar/main.js') }}"></script>
    <!-- AdminLTE for demo purposes -->
    {{-- <script src="{{ asset('dist/js/demo.js') }}"></script> --}}

    <!-- Page specific script -->
    <script>
        $(function() {
            /* initialize the external events
             -----------------------------------------------------------------*/
            function ini_events(ele) {
                ele.each(function() {

                    // create an Event Object (https://fullcalendar.io/docs/event-object)
                    // it doesn't need to have a start or end
                    var eventObject = {
                        title: $.trim($(this).text()) // use the element's text as the event title
                    }

                    // store the Event Object in the DOM element so we can get to it later
                    $(this).data('eventObject', eventObject)

                    // make the event draggable using jQuery UI
                    $(this).draggable({
                        zIndex: 1070,
                        revert: true, // will cause the event to go back to its
                        revertDuration: 0 //  original position after the drag
                    })

                })
            }

            ini_events($('#external-events div.external-event'))

            /* initialize the calendar
             -----------------------------------------------------------------*/
            //Date for the calendar events (dummy data)
            var date = new Date()
            var d = date.getDate(),
                m = date.getMonth(),
                y = date.getFullYear()

            var Calendar = FullCalendar.Calendar;
            var Draggable = FullCalendar.Draggable;

            var containerEl = document.getElementById('external-events');
            var checkbox = document.getElementById('drop-remove');
            var calendarEl = document.getElementById('calendar');

            // initialize the external events
            // -----------------------------------------------------------------

            new Draggable(containerEl, {
                itemSelector: '.external-event',
                eventData: function(eventEl) {
                    return {
                        title: eventEl.innerText,
                        backgroundColor: window.getComputedStyle(eventEl, null).getPropertyValue(
                            'background-color'),
                        borderColor: window.getComputedStyle(eventEl, null).getPropertyValue(
                            'background-color'),
                        textColor: window.getComputedStyle(eventEl, null).getPropertyValue('color'),
                    };
                }
            });

            var calendar = new Calendar(calendarEl, {
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                themeSystem: 'bootstrap',
                //Random default events
                events: [{
                        title: 'All Day Event',
                        start: new Date(y, m, 1),
                        backgroundColor: '#f56954', //red
                        borderColor: '#f56954', //red
                        allDay: true
                    },
                    {
                        title: 'Long Event',
                        start: new Date(y, m, d - 5),
                        end: new Date(y, m, d - 2),
                        backgroundColor: '#f39c12', //yellow
                        borderColor: '#f39c12' //yellow
                    },
                    {
                        title: 'Meeting',
                        start: new Date(y, m, d, 10, 30),
                        allDay: false,
                        backgroundColor: '#0073b7', //Blue
                        borderColor: '#0073b7' //Blue
                    },
                    {
                        title: 'Lunch',
                        start: new Date(y, m, d, 12, 0),
                        end: new Date(y, m, d, 14, 0),
                        allDay: false,
                        backgroundColor: '#00c0ef', //Info (aqua)
                        borderColor: '#00c0ef' //Info (aqua)
                    },
                    {
                        title: 'Birthday Party',
                        start: new Date(y, m, d + 1, 19, 0),
                        end: new Date(y, m, d + 1, 22, 30),
                        allDay: false,
                        backgroundColor: '#00a65a', //Success (green)
                        borderColor: '#00a65a' //Success (green)
                    },
                    {
                        title: 'Click for Google',
                        start: new Date(y, m, 28),
                        end: new Date(y, m, 29),
                        url: 'https://www.google.com/',
                        backgroundColor: '#3c8dbc', //Primary (light-blue)
                        borderColor: '#3c8dbc' //Primary (light-blue)
                    }
                ],
                editable: true,
                droppable: true, // this allows things to be dropped onto the calendar !!!
                drop: function(info) {
                    // is the "remove after drop" checkbox checked?
                    if (checkbox.checked) {
                        // if so, remove the element from the "Draggable Events" list
                        info.draggedEl.parentNode.removeChild(info.draggedEl);
                    }
                }
            });

            calendar.render();
            // $('#calendar').fullCalendar()

            /* ADDING EVENTS */
            var currColor = '#3c8dbc' //Red by default
            // Color chooser button
            $('#color-chooser > li > a').click(function(e) {
                e.preventDefault()
                // Save color
                currColor = $(this).css('color')
                // Add color effect to button
                $('#add-new-event').css({
                    'background-color': currColor,
                    'border-color': currColor
                })
            })
            $('#add-new-event').click(function(e) {
                e.preventDefault()
                // Get value and make sure it is not null
                var val = $('#new-event').val()
                if (val.length == 0) {
                    return
                }

                // Create events
                var event = $('<div />')
                event.css({
                    'background-color': currColor,
                    'border-color': currColor,
                    'color': '#fff'
                }).addClass('external-event')
                event.text(val)
                $('#external-events').prepend(event)

                // Add draggable funtionality
                ini_events(event)

                // Remove event from text input
                $('#new-event').val('')
            })
        })
    </script>
    <script>
        $(function () {
            $("#example1").DataTable({
            "responsive": true, "lengthChange": false, "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
            $('#example2').DataTable({
            "paging": true,
            "lengthChange": false,
            "searching": false,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            });
        });
    </script>
    <script>
        $(function () {
            //Initialize Select2 Elements
            $('.select2').select2()

            //Initialize Select2 Elements
            $('.select2bs4').select2({
            theme: 'bootstrap4'
            })
        });
    </script>
    <script>
        $(document).ready(function() {
            // Assuming your alert has the class 'alert-message'
            var $alert = $('.alert-message');

            // Set a timeout to hide the alert after 5000 milliseconds (5 seconds)
            setTimeout(function() {
                $alert.fadeOut('slow'); // Fades out the alert smoothly
                // Or, for an instant hide: $alert.hide();
            }, 5000);
        });
    </script>

    {!! ToastMagic::scripts() !!}
</body>

</html>
