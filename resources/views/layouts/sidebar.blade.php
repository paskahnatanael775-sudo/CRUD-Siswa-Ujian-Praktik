  <div class="sidebar-wrapper" id="sidebar">
    <!-- Brand Logo / Identity -->
    <a href="index.html" class="sidebar-brand">
      <i class="bi bi-asterisk"></i>
      <span>Sistem Data Siswa</span>
    </a>

      <!-- Group: Components -->
      <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">Data Akademik</div>
        <ul class="sidebar-menu-list">
          <li class="sidebar-menu-item {{ Request::is('jurusan')? 'active' : ''}}">
            <a href="/siswa" class="sidebar-menu-link" id="menu-uiforms" title="Forms and Input">
              <i class="bi bi-input-cursor-text"></i>
              <span>Data Siswa</span>
            </a>
          </li>
    </div>

    <!-- Sidebar Profile Card (Dynamic Footer) -->
  </div>
