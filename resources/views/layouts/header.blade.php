<nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
    <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start px-3 bg-white">
        <a class="navbar-brand brand-logo py-1 text-decoration-none" href="{{ url('/home') }}">
            <img src="{{ asset('images/btcs_logo.png') }}" alt="BTCS Logo" style="height: 45px; width: auto; max-width: 220px; object-fit: contain;" />
        </a>
    </div>
    <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="icon-menu"></span>
        </button>
        <ul class="navbar-nav mr-lg-2">
            <li class="nav-item nav-search d-none d-lg-block">
                <div class="input-group">
                    <div class="input-group-prepend hover-cursor" id="navbar-search-icon">
                        <span class="input-group-text" id="search">
                            <i class="icon-search"></i>
                        </span>
                    </div>
                    <input type="text" class="form-control" id="navbar-search-input" placeholder="Search now"
                        aria-label="search" aria-describedby="search">
                </div>
            </li>
        </ul>
        <ul class="navbar-nav navbar-nav-right">
            @auth
            <li class="nav-item dropdown mr-3">
                <a class="nav-link count-indicator" href="{{ route('notifications.index') }}">
                    <i class="icon-bell menu-icon" style="font-size: 20px;"></i>
                    @php
                        $unreadCount = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count();
                    @endphp
                    @if($unreadCount > 0)
                        <span class="count badge badge-danger" style="position: relative; top: -10px; right: 8px;">{{ $unreadCount }}</span>
                    @endif
                </a>
            </li>
            @endauth
            <li class="nav-item nav-profile dropdown">
                <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
                    <i class="icon-head menu-icon"> {{ Auth::user()->name }}</i>
                    <span class="badge badge-info ml-2" style="font-size: 11px;">{{ Auth::user()->university ?? 'IBC Manchester' }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
                    <a class="dropdown-item" href="{{ route('profile.index') }}">
                        <i class="icon-head menu-icon text-primary"></i>
                        Profile & University
                    </a>
                    
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="ti-power-off text-primary"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </li>
        </ul>
    </div>
</nav>


<!-- partial -->
<div class="container-fluid page-body-wrapper">
    <!-- partial:partials/_sidebar.html -->
    <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
            @if(auth()->user()->role === 'university')
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('university.dashboard') }}">
                        <i class="icon-columns menu-icon text-primary"></i>
                        <span class="menu-title font-weight-bold">University Portal</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('profile.index') }}">
                        <i class="icon-cog menu-icon"></i>
                        <span class="menu-title">Profile</span>
                    </a>
            @elseif(auth()->user()->role === 'bank')
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('bank.dashboard') }}">
                        <i class="icon-columns menu-icon text-warning"></i>
                        <span class="menu-title font-weight-bold">Bank Portal</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('bank.disbursements') }}">
                        <i class="icon-bar-graph menu-icon"></i>
                        <span class="menu-title">Payout Release</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('profile.index') }}">
                        <i class="icon-cog menu-icon"></i>
                        <span class="menu-title">Profile</span>
                    </a>
                </li>
            @elseif(auth()->user()->is_admin)
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/home') }}">
                        <i class="icon-grid menu-icon"></i>
                        <span class="menu-title">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.universities.index') }}">
                        <i class="icon-head menu-icon"></i>
                        <span class="menu-title">University Management</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.users.index', ['role' => 'student']) }}">
                        <i class="icon-head menu-icon"></i>
                        <span class="menu-title">Student Management</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.users.index', ['role' => 'bank']) }}">
                        <i class="icon-columns menu-icon"></i>
                        <span class="menu-title">Loan Partner Management</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('loan.index') }}">
                        <i class="icon-layout menu-icon"></i>
                        <span class="menu-title">Application Management</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.documents.index') }}">
                        <i class="icon-paper menu-icon"></i>
                        <span class="menu-title">Document Verification</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.cms.index') }}">
                        <i class="icon-grid-2 menu-icon"></i>
                        <span class="menu-title">CMS & Content Management</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('notifications.index') }}">
                        <i class="icon-bell menu-icon"></i>
                        <span class="menu-title">Notification Management</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.audit_logs.index') }}">
                        <i class="icon-file menu-icon"></i>
                        <span class="menu-title">Audit Logs</span>
                    </a>
                </li>

            @else
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/home') }}">
                        <i class="icon-grid menu-icon"></i>
                        <span class="menu-title">Home</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('loan.create') }}">
                        <i class="icon-paper menu-icon"></i>
                        <span class="menu-title">Application Form</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('documents.index') }}">
                        <i class="icon-upload menu-icon"></i>
                        <span class="menu-title">Documents Upload</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('loan.index') }}">
                        <i class="icon-head menu-icon"></i>
                        <span class="menu-title">My Application & Offer</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('disbursement.index') }}">
                        <i class="icon-bar-graph menu-icon"></i>
                        <span class="menu-title">Disbursement Status</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('notifications.index') }}">
                        <i class="icon-bell menu-icon"></i>
                        <span class="menu-title">Notifications</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('profile.index') }}">
                        <i class="icon-cog menu-icon"></i>
                        <span class="menu-title">Profile & University</span>
                    </a>
                </li>
            @endif
            <br> <br> <br> <br> <br> <br> <br> <br> 


            <li class="nav-item rounded p-3 text-white" style="background: #1e293b; margin: 15px; box-shadow: 0 4px 12px rgba(30, 41, 59, 0.2);">
                <a class="text-white text-decoration-none" href="mailto:info@btcs.com">
                    <h6 class="font-weight-bold mb-1 text-white"><i class="ti-headphone-alt mr-1"></i> BTCS Support</h6>
                    <small style="color: rgba(255,255,255,0.9); line-height: 1.4; display: block;">Questions or issues? We're happy to assist you.<br>Email: <strong>info@btcs.com</strong></small>
                </a>
            </li>
            <hr>
            <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="nav-link" href="{{ route('logout') }}">
                        <i class="ti-power-off menu-icon"></i>
                        <span class="menu-title">LOGOUT</span>
                    </button>

                </form>

                @guest
                    <a href="{{ route('login') }}">Login</a>
                @endguest
            </li>
        </ul>
    </nav>