        <!-- Start Sidebar Area -->
        <div class="sidebar-area" id="sidebar-area" style="background-color : #1b232d;">
            <div class="logo position-relative d-flex align-items-center justify-content-between">
                <a href="{{ route('dashboard') }}" class="d-block text-decoration-none position-relative">
                    <img src="{{asset('assets/images/mmecloud-logo.png')}}" alt="MMECloud logo" class="w-75">
                    <!-- <span class="logo-text text-secondary fw-semibold">Fila</span> -->
                </a>
                <button class="sidebar-burger-menu-close bg-transparent py-3 border-0 opacity-0 z-n1 position-absolute top-50 end-0 translate-middle-y" id="sidebar-burger-menu-close">
                    <span class="border-1 d-block for-dark-burger" style="border-bottom: 1px solid #475569; height: 1px; width: 25px; transform: rotate(45deg);"></span>
                    <span class="border-1 d-block for-dark-burger" style="border-bottom: 1px solid #475569; height: 1px; width: 25px; transform: rotate(-45deg);"></span>
                </button>
                <button class="sidebar-burger-menu bg-transparent p-0 border-0" id="sidebar-burger-menu">
                    <span class="border-1 d-block for-dark-burger" style="border-bottom: 1px solid #475569; height: 1px; width: 25px;"></span>
                    <span class="border-1 d-block for-dark-burger" style="border-bottom: 1px solid #475569; height: 1px; width: 25px; margin: 6px 0;"></span>
                    <span class="border-1 d-block for-dark-burger" style="border-bottom: 1px solid #475569; height: 1px; width: 25px;"></span>
                </button>
            </div>

            <aside id="layout-menu" class="layout-menu menu-vertical menu active" data-simplebar>
                <ul class="menu-inner">



                    <li class="menu-item">
                        <a href="{{ route('dashboard') }}" class="menu-link">
                            <span class="material-symbols-outlined menu-icon">ballot</span>
                            <span class="title">Dashboard</span>
                        </a>
                    </li>

                    <li class="menu-item">
                        <a href="{{ route('calendar.index') }}" class="menu-link">
                            <span class="material-symbols-outlined menu-icon">calendar_today</span>
                            <span class="title">Calendar</span>
                        </a>
                    </li>


                    <!-- <li class="menu-item">
                        <a href="javascript:void(0);" class="menu-link">
                            <span class="material-symbols-outlined menu-icon">shopping_cart</span>
                            <span class="title">Orders Management</span>
                        </a>

                    </li> -->
                    <li class="menu-item open">
                        <a href="javascript:void(0);" class="menu-link menu-toggle active">
                            <span class="material-symbols-outlined menu-icon">shopping_cart</span>
                            <span class="title">Orders Management</span>
                        </a>

                        <ul class="menu-sub">
                            <li class="menu-item"><a href="{{ route('orders.create') }}" class="menu-link">Create Order</a></li>

                            <li class="menu-item"><a href="{{ route('orders.index') }}" class="menu-link">View Order</a></li>

                        </ul>
                    </li>

                    <li class="menu-item">
                        <a href="javascript:void(0);" class="menu-link">
                            <span class="material-symbols-outlined menu-icon">message</span>
                            <span class="title">Ticket Support</span>
                        </a>

                    </li>

                      <li class="menu-item">
                        <a href="{{ route('users.index') }}" class="menu-link">
                            <span class="material-symbols-outlined menu-icon">person</span>
                            <span class="title">User Management</span>
                        </a>

                    </li>

                    <li class="menu-item">
                        <a href="javascript:void(0);" class="menu-link">
                            <span class="material-symbols-outlined menu-icon">analytics</span>
                            <span class="title">System Analytics</span>
                        </a>

                    </li>

                     <li class="menu-item">
                        <a href="{{ route('system-settings.edit') }}" class="menu-link">
                            <span class="material-symbols-outlined menu-icon">settings</span>
                            <span class="title">System Setting</span>
                        </a>

                    </li>

                    <li class="menu-item" style="position: fixed; bottom: 20px; width:auto;">
                        <a href="#" class="menu-link">
                            <span class="material-symbols-outlined menu-icon">account_box</span>
                            <span class="title">Profile</span>
                        </a>

                    </li>

                    <li class="menu-item" style="position: fixed; bottom: 10px; width:auto;">
                        <a href="#" class="menu-link">
                            <span class="material-symbols-outlined menu-icon">logout</span>
                            <span class="title">Logout</span>
                        </a>
                    </li>
                </ul>
            </aside>
        </div>
        <!-- End Sidebar Area -->
