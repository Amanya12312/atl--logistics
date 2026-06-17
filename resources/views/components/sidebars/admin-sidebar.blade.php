  <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse min-vh-100 border-end">
            <div class="position-sticky pt-3">
                <div class="px-3 mb-4">
                    <img src="{{ asset('images/logo.png') }}" alt="logo" class="img-fluid" style="max-height: 40px;">
                    <span class="h5 ms-2 align-middle">ATL</span></span>
                </div>
                
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="{{Route::is('admin.dashboard.index') ? 'nav-link active' : 'nav-link text-dark'}}" href="{{ route('admin.dashboard.index') }}">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="{{ Route::is('admin.users.*') ? 'nav-link active' : 'nav-link text-dark' }}" href="{{ route('admin.users.index') }}">
                            <i class="bi bi-people me-2"></i> Users
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark py-2" href="#logisticsMenu" data-bs-toggle="collapse">
                            <i class="bi bi-lightbulb me-2"></i> Логистика
                            <i class="bi bi-chevron-down ms-auto" style="font-size: 0.7rem;"></i>
                        </a>
                        <ul class="collapse list-unstyled ms-3" id="logisticsMenu">
                            <li><a href="{{ route('admin.couriers.index') }}" class="nav-link text-dark py-1">Курьеры</a></li>
                            <li><a href="{{ route('admin.warehouses.index') }}" class="nav-link text-dark py-1">Склады</a></li>
                            <li><a href="{{ route('admin.suppliers.index') }}" class="nav-link text-dark py-1">Поставщики</a></li>
                            <li><a href="{{ route('admin.warehouse-stocks.index') }}" class="nav-link text-dark py-1">Остатки товаров</a></li>
                            <li><a href="{{ route('admin.supply-orders.index') }}" class="nav-link text-dark py-1">Заказы у поставщиков</a></li>
                            <li><a href="{{ route('admin.delivery-trackings.index') }}" class="nav-link text-dark py-1">Отслеживание доставок</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark py-2" href="#staffMenu" data-bs-toggle="collapse">
                            <i class="bi bi-box-seam me-2"></i> Персонал
                            <i class="bi bi-chevron-down ms-auto" style="font-size: 0.7rem;"></i>
                        </a>
                        <ul class="collapse list-unstyled ms-3" id="staffMenu">
                            <li><a href="{{ route('admin.storekeepers.index') }}" class="nav-link text-dark py-1">Кладовщики</a></li>
                            <li><a href="{{ route('admin.logists.index') }}" class="nav-link text-dark py-1">Логисты</a></li>
                        </ul>
                    </li>
                      <li class="nav-item">
                        <a class="{{ Route::is('admin.orders.*') ? 'nav-link active' : 'nav-link text-dark' }}" href="{{ route('admin.orders.index') }}">
                            <i class="bi bi-box me-2"></i> Orders
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="{{ Route::is('admin.city-zones.*') ? 'nav-link active' : 'nav-link text-dark' }}" href="{{ route('admin.city-zones.index') }}">
                             {{-- <i class="bi bi-diagram-3 me-2"></i> City Zones --}}
                            <i class="bi bi-tree me-2"></i> City Zones
                        </a>
                    </li>
                  
                     <li class="nav-item">
                        <a class="{{  Route::is('admin.cities.*') ? 'nav-link active' : 'nav-link text-dark' }}" href="{{ route('admin.cities.index') }}">
                            <i class="bi bi-buildings me-2"></i> Cities
                        </a>
                    </li>
                      <li class="nav-item">
                        <a class="{{  Route::is('admin.regions.*') ? 'nav-link active' : 'nav-link text-dark' }}" href="{{ route('admin.regions.index') }}">
                            <i class="bi bi-globe-central-south-asia me-2"></i> Regions
                        </a>
                    </li>
                      <li class="nav-item">
                        <a class="{{  Route::is('admin.categories.*') ? 'nav-link active' : 'nav-link text-dark' }}" href="{{ route('admin.categories.index') }}">
                            <i class="bi bi-tags me-2"></i> Categories
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="{{Route::is('admin.products.*') ? 'nav-link active' : 'nav-link text-dark'}}" href="{{ route('admin.products.index') }}">
                            <i class="bi bi-cart4 me-2"></i> Products
                        </a>
                    </li>
                     <li class="nav-item">
                        <a class="{{Route::is('admin.inventory.*') ? 'nav-link active' : 'nav-link text-dark'}}" href="{{ route('admin.inventory.index') }}">
                            <i class="bi bi-box2 me-2"></i> Inventory
                        </a>
                    </li>
                     <li class="nav-item">
                        <a class="{{Route::is('admin.inventory-issues.*') ? 'nav-link active' : 'nav-link text-dark'}}" href="{{ route('admin.inventory-issues.index') }}">
                            <i class="bi bi-bug me-2"></i>Orders Issues
                        </a>
                    </li>
                </ul>
            </div>
        </nav>