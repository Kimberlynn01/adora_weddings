  <div id="sidebar" class="active">
      <div class="sidebar-wrapper active">
          <div class="sidebar-header">
              <div class="d-flex justify-content-between">
                  <div class="logo">
                      <a href="index.html">Andora Weddings</a>
                  </div>
                  <div class="toggler">
                      <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                  </div>
              </div>
          </div>
          <div class="sidebar-menu">
              <ul class="menu">
                  <li class="sidebar-title">Menu</li>

                  <li class="sidebar-item {{ request()->is('dashboard') ? 'active' : '' }} ">
                      <a href="{{ route('dashboard') }}" class='sidebar-link'>
                          <i class="bi bi-grid-fill"></i>
                          <span>Dashboard</span>
                      </a>
                  </li>
                  <li class="sidebar-item  has-sub">
                      <a href="#" class='sidebar-link'>
                          <i class="bi bi-person-badge-fill"></i>
                          <span>Manage</span>
                      </a>
                      <ul class="submenu ">
                          <li class="submenu-item {{ request()->is('manage/photo') ? 'active' : '' }}">
                              <a href="{{ route('manage.photo.index') }}">Foto</a>
                          </li>
                          <li class="submenu-item {{ request()->is('manage/folder') ? 'active' : '' }}">
                              <a href="{{ route('manage.folder.index') }}">Folder</a>
                          </li>
                          <li class="submenu-item ">
                              <a href="auth-forgot-password.html">URL</a>
                          </li>
                      </ul>
                  </li>


                  <li class="sidebar-item {{ request()->is('dashboard') ? 'active' : '' }} ">
                      <a href="{{ route('dashboard') }}" class='sidebar-link'>
                          <i class="bi bi-grid-fill"></i>
                          <span>Gallery</span>
                      </a>
                  </li>


              </ul>
          </div>
          <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
      </div>
  </div>
