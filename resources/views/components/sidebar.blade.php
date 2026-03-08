<div>
    <nav class="pc-sidebar">
        <div class="navbar-wrapper">
            <div class="m-header">
                <a href="../dashboard/index.html" class="b-brand text-primary">
                    <!-- ========   Change your logo from here   ============ -->
                    <span>Aplikasi Manajemen Pegawai</span>
                </a>
            </div>
            <div class="navbar-content">
                <ul class="pc-navbar">

                <x-sidebar.links title='Home' icon='ti ti-dashboard' route='home'></x-sidebar.links>
                @if (Auth::user()->role_id == 2)
                <x-sidebar.links title='Data Users' icon='ti ti-dashboard' route='users.index'></x-sidebar.links>    
                @endif
                <x-sidebar.links title='Data Pegawai' icon='ti ti-users' route='pegawai.index'></x-sidebar.links>
                <x-sidebar.links title='Data Bagian' icon='ti ti-users' route='Bagian.index'></x-sidebar.links>    
                </ul>
            </div>
        </div>
    </nav>
</div>
