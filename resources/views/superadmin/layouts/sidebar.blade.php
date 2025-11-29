  <nav>
        <div class="app-logo">
            <a class="logo d-inline-block" href="index.html">
                <img alt="#" src="{{ asset('assets/images/logo.png') }}">
            </a>

            <span class="bg-light-primary toggle-semi-nav">
          <i class="ti ti-chevrons-right f-s-20"></i>
        </span>
        </div>
        <div class="app-nav" id="app-simple-bar">
            <ul class="main-nav p-0 mt-2">
                <li class="menu-title">
                    <span>Dashboard</span>
                </li>
                
                <li class="no-sub">
                    <a class="" href="{{ route('superadmin.dashboard') }}">
                         <i class="iconoir-home-alt"></i>  Dashboard
                    </a>
                </li>
 <!-- <li class="menu-title">
                    <span>Store</span>
                </li> -->


                <li>
                    <a aria-expanded="false" class="" data-bs-toggle="collapse" href="#apps">
                        <i class="iconoir-apple-shortcuts"></i>
                        Stores Management  
                    </a>
                    <ul class="collapse" id="apps">
                        <li><a href="{{ route('superadmin.new-store-enquiries') }}">New Store Enquiries </a></li>
                        <li><a href="{{ route('superadmin.all-stores') }}">All Stores </a></li>
                    </ul>
                </li>
                 <!-- <li class="menu-title">
                    <span>Profile</span>
                </li> -->
                <li class="no-sub">
                    <a class="" href="settings.php">
                        <i class="iconoir-settings pe-1 f-s-20"></i> Settings
                    </a>
                </li>

               


            </ul>
        </div>

        <div class="menu-navs">
            <span class="menu-previous"><i class="ti ti-chevron-left"></i></span>
            <span class="menu-next"><i class="ti ti-chevron-right"></i></span>
        </div>

    </nav>