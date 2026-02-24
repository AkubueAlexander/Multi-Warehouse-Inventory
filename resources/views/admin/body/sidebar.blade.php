<div class="app-sidebar-menu">
    <div class="h-100" data-simplebar>

        <!--- Sidemenu -->
        <div id="sidebar-menu">

            <div class="logo-box">
                <a href="index.html" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="{{ asset('backend/assets/images/logo-sm.png') }}" alt="" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ asset('backend/assets/images/logo-light.png') }}" alt="" height="24">
                    </span>
                </a>

                <a href="index.html" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="{{ asset('backend/assets/images/logo-sm.png') }}" alt="" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ asset('backend/assets/images/logo-dark.png') }}" alt="" height="24">
                    </span>
                </a>
            </div>


            <ul id="side-menu">

                <li class="menu-title">Menu</li>

                <li>
                    <a href="{{ route('dashboard') }}" class="tp-link">
                        <i data-feather="home"></i>
                        <span> Dashboard </span>
                    </a>
                </li>

                <li class="menu-title">Pages</li>
                @if(Auth::guard('web')->user()->can('brand.menu'))                   
                
                <li>
                    <a href="#sidebarAuth" data-bs-toggle="collapse">
                        <i data-feather="users"></i>
                        <span> Brand </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarAuth">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('brand.all') }}" class="tp-link">All Brand</a>
                            </li>


                        </ul>
                    </div>
                </li>
                @endif

                <li>
                    <a href="#wareHouse" data-bs-toggle="collapse">
                        <i data-feather="users"></i>
                        <span> Warehouse Manage</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="wareHouse">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('warehouse.all') }}" class="tp-link">All Ware House</a>
                            </li>


                        </ul>
                    </div>
                </li>

                <li>
                    <a href="#supplier" data-bs-toggle="collapse">
                        <i data-feather="users"></i>
                        <span> Supplier Manage</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="supplier">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('supplier.all') }}" class="tp-link">All Supplier</a>
                            </li>


                        </ul>
                    </div>
                </li>

                <li>
                    <a href="#customer" data-bs-toggle="collapse">
                        <i data-feather="users"></i>
                        <span> Customer Manage</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="customer">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('customer.all') }}" class="tp-link">All Customer</a>
                            </li>


                        </ul>
                    </div>
                </li>

                <li>
                    <a href="#product" data-bs-toggle="collapse">
                        <i data-feather="users"></i>
                        <span> Product Manage</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="product">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('category.all') }}" class="tp-link">All Catrgory</a>
                            </li>

                            <li>
                                <a href="{{ route('product.all') }}" class="tp-link">All Product</a>
                            </li>


                        </ul>
                    </div>
                </li>

                <li>
                    <a href="#purchase" data-bs-toggle="collapse">
                        <i data-feather="users"></i>
                        <span> Purchase Manage</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="purchase">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('purchase.all') }}" class="tp-link">All Purchase</a>
                            </li>

                            <li>
                                <a href="{{ route('return.purchase.all') }}" class="tp-link">Purchase Return</a>
                            </li>


                        </ul>
                    </div>
                </li>

                <li>
                    <a href="#sale" data-bs-toggle="collapse">
                        <i data-feather="users"></i>
                        <span> Sale Manage</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sale">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('sale.all') }}" class="tp-link">All Sale</a>
                            </li>

                            <li>
                                <a href="{{ route('sale.return.all') }}" class="tp-link">Sale Return</a>
                            </li>


                        </ul>
                    </div>
                </li>

                <li>
                    <a href="#due" data-bs-toggle="collapse">
                        <i data-feather="alert-octagon"></i>
                        <span> Due Setup</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="due">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('sale.due') }}" class="tp-link">Sales Due</a>
                            </li>
                            <li>
                                <a href="{{ route('sale.return.due') }}" class="tp-link">Sales Return Due</a>
                            </li>

                        </ul>
                    </div>
                </li>

                <li>
                    <a href="#transfer" data-bs-toggle="collapse">
                        <i data-feather="alert-octagon"></i>
                        <span> Transfer Setup</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="transfer">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('transfer.all') }}" class="tp-link">Transfer</a>
                            </li>
                            

                        </ul>
                    </div>
                </li>

                <li>
                    <a href="#report" data-bs-toggle="collapse">
                        <i data-feather="alert-octagon"></i>
                        <span> Report Setup</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="report">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('report.all') }}" class="tp-link">All Report</a>
                            </li>
                            

                        </ul>
                    </div>
                </li>


                <li class="menu-title mt-2">General</li>

                <li>
                    <a href="#sidebarBaseui" data-bs-toggle="collapse">
                        <i data-feather="package"></i>
                        <span> Role & Permission </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarBaseui">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('permission.all') }}" class="tp-link">All Permission</a>
                            </li>
                            <li>
                                <a href="{{ route('role.all') }}" class="tp-link">All Role</a>
                            </li>

                            <li>
                                <a href="{{ route('role.permission.add') }}" class="tp-link">Role In Permission</a>
                            </li>

                            <li>
                                <a href="{{ route('role.permission.all') }}" class="tp-link">All Role In Permission</a>
                            </li>

                        </ul>
                    </div>
                </li>

                <li>
                    <a href="#manageAdmin" data-bs-toggle="collapse">
                        <i data-feather="package"></i>
                        <span> Manage Admin </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="manageAdmin">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('admin.manage.all') }}" class="tp-link">All Admin</a>
                            </li>
                            

                        </ul>
                    </div>
                </li>




                <li>
                    <a href="#sidebarAdvancedUI" data-bs-toggle="collapse">
                        <i data-feather="cpu"></i>
                        <span> Extended UI </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarAdvancedUI">
                        <ul class="nav-second-level">
                            <li>
                                <a href="extended-carousel.html" class="tp-link">Carousel</a>
                            </li>
                            <li>
                                <a href="extended-notifications.html" class="tp-link">Notifications</a>
                            </li>

                        </ul>
                    </div>
                </li>



            </ul>

        </div>
        <!-- End Sidebar -->

        <div class="clearfix"></div>

    </div>
</div>
