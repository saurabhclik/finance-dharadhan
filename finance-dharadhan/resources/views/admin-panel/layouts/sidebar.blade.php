  <aside class="left-sidebar" data-sidebarbg="skin5">
            <!-- Sidebar scroll-->
           <div class="scroll-sidebar" style="background-color:#1d63d8;height:600px;"> 
                <!-- Sidebar navigation-->
                <nav class="sidebar-nav ">
                    <ul id="sidebarnav" class="p-t-30"style=background-color:#1d63d8;>
                        <li class="sidebar-item"> <a class="sidebar-link" href="{{ route('admin-panel.dashboard') }}"><i class="mdi mdi-view-dashboard"></i><span class="hide-menu"style="color:black;">Dashboard</span></a></li>
                       <li class="sidebar-item">

                                    <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                                        <i class="mdi mdi-chart-bar"></i>
                                        <span class="hide-menu" style="color:black;">Master</span>
                                    </a>

                                    <ul aria-expanded="false" class="collapse first-level">

                                        <li class="sidebar-item">
                                            <a href="{{ route('admin.loan') }}" class="sidebar-link">
                                                <span class="hide-menu">Loans</span>
                                            </a>
                                        </li>

                                    </ul>
                </nav>
            </div>
        </aside>