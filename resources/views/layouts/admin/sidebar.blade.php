<section>
    <aside id="leftsidebar" class="sidebar">
        <div class="user-info">
            <div class="image">
                <img src="{{ asset('adminbsb/images/user.png') }}" width="48" height="48" alt="User" />
            </div>
            <div class="info-container">
                <div class="name" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    {{ Auth::user()->name }}
                </div>
                <div class="email">{{ Auth::user()->email }}</div>
            </div>
        </div>
        <div class="menu">
            <ul class="list">
                <li class="header">MAIN NAVIGATION</li>
                <li class="{{ Request::is('admin/dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="material-icons">home</i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="{{ Request::is('admin/camping*') ? 'active' : '' }}">
                    <a href="{{ route('admin.camping.index') }}">
                        <i class="material-icons">menu</i>
                        <span>Manajemen Alat</span>
                    </a>
                </li>
                <li class="{{ Request::is('admin/report') ? 'active' : '' }}">
                    <a href="{{ route('admin.report') }}">
                        <i class="material-icons">assignment</i>
                        <span>Laporan Pendapatan</span>
                    </a>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" style="display:flex; align-items:center; padding: 10px 13px;">
                            <i class="material-icons">input</i>
                            <span style="margin-left:15px;">Logout</span>
                        </a>
                    </form>
                </li>
            </ul>
        </div>
    </aside>
    </section>