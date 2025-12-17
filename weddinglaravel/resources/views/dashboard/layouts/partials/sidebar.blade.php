<div id="sidebar" class="active d-flex flex-column ">
    <div class="sidebar-wrapper d-flex flex-column flex-grow-1 border-end">
        <div class="sidebar-header">
            <div class="d-flex justify-content-between">
                <div class="logo">
                    <a href="{{ url('/') }}">Galléris</a>
                </div>
                <div class="toggler">
                    <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                </div>
            </div>
        </div>

        <div class="sidebar-menu">
            <ul class="menu">

                {{-- Dashboard --}}
                @if (Auth::check() && Auth::user()->hasPermissionTo('dashboard'))
                    <li class="sidebar-item {{ request()->is('dashboard') ? 'active' : '' }} ">
                        <a href="{{ route('dashboard') }}" class='sidebar-link'>
                            <i class="bi bi-speedometer2"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                @else
                    <li class="sidebar-item {{ request()->is('home') ? 'active' : '' }} ">
                        <a href="{{ route('home.index') }}" class='sidebar-link'>
                            <i class="bi bi-house"></i>
                            <span>All events</span>
                        </a>
                    </li>
                @endif

                {{-- Client Sidebar --}}
                {{-- @if (Auth::check() && (Auth::user()->hasPermissionTo('create_folder') || Auth::user()->hasPermissionTo('upload_photo') || Auth::user()->hasPermissionTo('manage_qr_code')))
                    <li
                        class="sidebar-item has-sub
                        {{ request()->is('manage/create_folder*') ||
                        request()->is('manage/upload_photo*') ||
                        request()->is('manage/manage_qr_code*')
                            ? 'active'
                            : '' }}">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-folder-fill"></i>
                            <span>Manage</span>
                        </a>
                        <ul class="submenu ">

                            @if (Auth::user()->hasPermissionTo('upload_photo'))
                                <li class="submenu-item {{ request()->is('photo*') ? 'active' : '' }}">
                                    <a href="{{ route('photo.index') }}"><i class="bi bi-image-fill"></i> Upload
                                        Foto</a>
                                </li>
                            @endif

                            @if (Auth::user()->hasPermissionTo('create_folder'))
                                <li class="submenu-item {{ request()->is('folder/client*') ? 'active' : '' }}">
                                    <a href="{{ route('folder.client.index') }}"><i class="bi bi-folder-fill"></i>
                                        Create Folder</a>
                                </li>
                            @endif

                            @if (Auth::user()->hasPermissionTo('manage_qr_code'))
                                <li class="submenu-item {{ request()->is('qrcode*') ? 'active' : '' }}">
                                    <a href="{{ route('qrcode.index') }}"> <i class="bi bi-qr-code"></i>
                                        QR Code</a>
                                </li>
                            @endif

                        </ul>
                    </li>
                @endif --}}

                @if (
                    (Auth::check() &&
                        (Auth::user()->hasPermissionTo('manage_photo') ||
                            Auth::user()->hasPermissionTo('manage_folder') ||
                            Auth::user()->hasPermissionTo('manage_url'))) ||
                        Auth::user()->hasPermissionTo('manage_video'))
                    <li
                        class="sidebar-item has-sub
                        {{ request()->is('manage/photo*') || request()->is('manage/video*') || request()->is('manage/folder*') || request()->is('manage/url*') ? 'active' : '' }}">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-gear-fill"></i>
                            <span>Manage</span>
                        </a>
                        <ul class="submenu ">

                            {{-- Video --}}
                            @if (Auth::user()->hasPermissionTo('manage_video'))
                                <li class="submenu-item {{ request()->is('manage/video') ? 'active' : '' }}">
                                    <a href="{{ route('manage.video.index') }}"><i class="bi bi-film"></i>
                                        Video</a>
                                </li>
                            @endif

                            {{-- Foto --}}
                            @if (Auth::user()->hasPermissionTo('manage_photo'))
                                <li class="submenu-item {{ request()->is('manage/photo') ? 'active' : '' }}">
                                    <a href="{{ route('manage.photo.index') }}"><i class="bi bi-image-fill"></i>
                                        Foto</a>
                                </li>
                            @endif

                            {{-- Folder --}}
                            @if (Auth::user()->hasPermissionTo('manage_folder'))
                                <li class="submenu-item {{ request()->is('manage/folder') ? 'active' : '' }}">
                                    <a href="{{ route('manage.folder.index') }}"><i class="bi bi-folder-fill"></i>
                                        Folder</a>
                                </li>
                            @endif

                            {{-- URL --}}
                            @if (Auth::user()->hasPermissionTo('manage_url'))
                                <li class="submenu-item {{ request()->is('manage/url') ? 'active' : '' }}">
                                    <a href="{{ route('manage.url.index') }}"><i class="bi bi-link-45deg"></i> URL</a>
                                </li>
                            @endif

                        </ul>
                    </li>
                @endif

                {{-- Gallery --}}
                @if (Auth::user()->hasPermissionTo('manage_gallery'))
                    <li class="sidebar-item {{ request()->is('gallery') ? 'active' : '' }} ">
                        <a href="{{ route('manage.gallery.index') }}" class='sidebar-link'>
                            <i class="bi bi-images"></i>
                            <span>Gallery</span>
                        </a>
                    </li>
                @endif

                {{-- Management Users --}}
                @if (Auth::check() && (Auth::user()->hasPermissionTo('manage_users') || Auth::user()->hasPermissionTo('manage_roles')))
                    <li
                        class="sidebar-item has-sub
                        {{ request()->is('manage/users*') || request()->is('manage/roles*') ? 'active' : '' }}">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-people-fill"></i>
                            <span>Management Users</span>
                        </a>
                        <ul class="submenu ">
                            @if (Auth::user()->hasPermissionTo('manage_users'))
                                <li class="submenu-item {{ request()->is('manage/users*') ? 'active' : '' }}">
                                    <a href="{{ route('manage.users.index') }}"><i class="bi bi-person-fill"></i>
                                        Users</a>
                                </li>
                            @endif
                            @if (Auth::user()->hasPermissionTo('manage_roles'))
                                <li class="submenu-item {{ request()->is('manage/roles*') ? 'active' : '' }}">
                                    <a href="{{ route('manage.roles.index') }}"><i class="bi bi-shield-lock-fill"></i>
                                        Permission</a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif

                {{-- ChatBot Manage --}}
                @if (Auth::check() && Auth::user()->hasPermissionTo('manage_chatbot'))
                    <li
                        class="sidebar-item has-sub
                        {{ request()->is('manage/connect*') || request()->is('manage/chatbot*') ? 'active' : '' }}">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-chat-dots-fill"></i>
                            <span>ChatBot Manage</span>
                        </a>
                        <ul class="submenu ">
                            @if (Auth::user()->hasPermissionTo('manage_chatbot'))
                                <li class="submenu-item {{ request()->is('manage/chatbot') ? 'active' : '' }}">
                                    <a href="{{ route('manage.chatbot.index') }}"><i class="bi bi-gear-fill"></i>
                                        ChatBot
                                        Settings</a>
                                </li>
                            @endif

                            {{-- @if (Auth::user()->hasPermissionTo('setting_chatbot'))
                                <li class="submenu-item {{ request()->is('chatbot') ? 'active' : '' }}">
                                    <a href="{{ route('chatbot.index') }}"><i class="bi bi-gear-fill"></i>
                                        ChatBot
                                        Settings</a>
                                </li>
                            @endif --}}

                            <li class="submenu-item {{ request()->is('manage/connect') ? 'active' : '' }}">
                                <a href="{{ route('connect.index') }}"><i class="bi bi-phone-fill"></i> Connect
                                    Whatsapp</a>
                            </li>
                        </ul>
                    </li>
                @endif


            </ul>

        </div>

        @if (Auth::check() && Auth::user()->hasPermissionTo('dashboard_client'))
            <div class="sidebar-footer p-3 mt-auto">
                <a href="#"
                    class="btn btn-primary border w-100 d-flex justify-content-center align-items-center mb-3">
                    <i class="bi bi-plus"></i>Buy new event</a>
                <a href="#" class="btn btn-block border w-100 d-flex justify-content-center align-items-center"
                    onclick="logoutConfirm(event)">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        @endif

        <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
    </div>
</div>
