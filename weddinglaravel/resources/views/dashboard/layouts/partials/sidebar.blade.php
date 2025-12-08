<div id="sidebar" class="active">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header">
            <div class="d-flex justify-content-between">
                <div class="logo">
                    <a href="{{ url('/') }}">Adora Weddings</a>
                </div>
                <div class="toggler">
                    <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                </div>
            </div>
        </div>

        <div class="sidebar-menu">
            <ul class="menu">
                <li class="sidebar-title">Menu</li>

                {{-- Dashboard --}}
                <li class="sidebar-item {{ request()->is('dashboard') ? 'active' : '' }} ">
                    <a href="{{ route('dashboard') }}" class='sidebar-link'>
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                {{-- Client Sidebar --}}

                @if (Auth::check() &&
                        (Auth::user()->hasPermissionTo('create_folder') ||
                            Auth::user()->hasPermissionTo('upload_photo') ||
                            Auth::user()->hasPermissionTo('manage_qr_code')))
                    <li
                        class="sidebar-item has-sub
                        {{ request()->is('manage/create_folder*') ||
                        request()->is('manage/upload_photo*') ||
                        request()->is('manage/manage_qr_code*')
                            ? 'active'
                            : '' }}">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-person-badge-fill"></i>
                            <span>Manage</span>
                        </a>
                        <ul class="submenu ">

                            {{-- Menu Foto (Perlu Izin manage_photo) --}}
                            @if (Auth::user()->hasPermissionTo('upload_photo'))
                                <li class="submenu-item {{ request()->is('manage/photo') ? 'active' : '' }}">
                                    <a href="{{ route('manage.photo.index') }}">Upload Foto</a>
                                </li>
                            @endif

                            {{-- Menu Folder (Perlu Izin manage_folder) --}}
                            @if (Auth::user()->hasPermissionTo('create_folder'))
                                <li class="submenu-item {{ request()->is('manage/folder') ? 'active' : '' }}">
                                    <a href="{{ route('manage.folder.index') }}">Create Folder</a>
                                </li>
                            @endif

                            {{-- Menu URL (Perlu Izin manage_url) --}}
                            @if (Auth::user()->hasPermissionTo('manage_qr_code'))
                                <li class="submenu-item {{ request()->is('manage/url') ? 'active' : '' }}">
                                    <a href="{{ route('manage.url.index') }}">QR Code</a>
                                </li>
                            @endif

                        </ul>
                    </li>
                @endif

                @if (Auth::check() &&
                        (Auth::user()->hasPermissionTo('manage_photo') ||
                            Auth::user()->hasPermissionTo('manage_folder') ||
                            Auth::user()->hasPermissionTo('manage_url')))
                    <li
                        class="sidebar-item has-sub
                        {{ request()->is('manage/photo*') || request()->is('manage/folder*') || request()->is('manage/url*')
                            ? 'active'
                            : '' }}">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-person-badge-fill"></i>
                            <span>Manage</span>
                        </a>
                        <ul class="submenu ">

                            {{-- Menu Foto (Perlu Izin manage_photo) --}}
                            @if (Auth::user()->hasPermissionTo('manage_photo'))
                                <li class="submenu-item {{ request()->is('manage/photo') ? 'active' : '' }}">
                                    <a href="{{ route('manage.photo.index') }}">Foto</a>
                                </li>
                            @endif

                            {{-- Menu Folder (Perlu Izin manage_folder) --}}
                            @if (Auth::user()->hasPermissionTo('manage_folder'))
                                <li class="submenu-item {{ request()->is('manage/folder') ? 'active' : '' }}">
                                    <a href="{{ route('manage.folder.index') }}">Folder</a>
                                </li>
                            @endif

                            {{-- Menu URL (Perlu Izin manage_url) --}}
                            @if (Auth::user()->hasPermissionTo('manage_url'))
                                <li class="submenu-item {{ request()->is('manage/url') ? 'active' : '' }}">
                                    <a href="{{ route('manage.url.index') }}">URL</a>
                                </li>
                            @endif

                        </ul>
                    </li>
                @endif


                @if (Auth::user()->hasPermissionTo('manage_gallery'))
                    <li class="sidebar-item {{ request()->is('gallery') ? 'active' : '' }} ">
                        <a href="{{ route('manage.gallery.index') }}" class='sidebar-link'>
                            <i class="bi bi-images"></i>
                            <span>Gallery</span>
                        </a>
                    </li>
                @endif

                @if (Auth::check() && (Auth::user()->hasPermissionTo('manage_users') || Auth::user()->hasPermissionTo('manage_roles')))
                    <li
                        class="sidebar-item has-sub
    {{ request()->is('manage/users*') || request()->is('manage/roles*') ? 'active' : '' }}">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-person-badge-fill"></i>
                            <span>Management Users</span>
                        </a>
                        <ul class="submenu ">
                            @if (Auth::user()->hasPermissionTo('manage_users'))
                                <li class="submenu-item {{ request()->is('manage/users*') ? 'active' : '' }}">
                                    <a href="{{ route('manage.users.index') }}">Users</a>
                                </li>
                            @endif

                            @if (Auth::user()->hasPermissionTo('manage_roles'))
                                <li class="submenu-item {{ request()->is('manage/roles*') ? 'active' : '' }}">
                                    <a href="{{ route('manage.roles.index') }}">Permission</a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif

                <li class="sidebar-item">
                    <a href="#" class='sidebar-link'
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>


            </ul>
        </div>

        <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
    </div>
</div>
