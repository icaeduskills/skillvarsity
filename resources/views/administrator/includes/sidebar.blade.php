<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
   <div class="app-brand demo">
      <a href="{{ route('administrator') }}" class="app-brand-link">
         <span class="app-brand-logo demo">
            <img src="{{ url('/assets/administrator/img/logo.png') }}" class="width-60" />
         </span>
      </a>

      <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
         <i class="bx bx-chevron-left bx-sm align-middle"></i>
      </a>
   </div>

   <div class="menu-inner-shadow"></div>

   <ul class="menu-inner py-1">
      <li class="menu-item active">
         <a href="{{ url('/') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-home-circle"></i>
            <div data-i18n="Analytics">Dashboard</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ url('/') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-globe"></i>
            <div data-i18n="globe">Visit Site</div>
         </a>
      </li>

      <li class="menu-header small text-uppercase">
         <span class="menu-header-text">-</span>
      </li>

      <li class="menu-item">
         <a href="{{ route('admin-media') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-image"></i>
            <div data-i18n="Settings">Media Library</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-leads') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-group"></i>
            <div data-i18n="Leads">Leads</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-pages') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-file-blank"></i>
            <div data-i18n="Page">Page</div>
         </a>
      </li>

      <li class="menu-item">
         <a href="{{ route('admin-ad-pages') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-file-blank"></i>
            <div data-i18n="Ad Pages">Ad Pages</div>
         </a>
      </li>

      <li class="menu-item">
         <a href="javascript:void(0)" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-file-blank"></i>
            <div data-i18n="Authentications">Course</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item">
               <a href="{{ route('admin-courses') }}" class="menu-link">
                  <div data-i18n="Basic">Courses</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-subjects') }}" class="menu-link">
                  <div data-i18n="Basic">Subjects</div>
               </a>
            </li>
         </ul>
      </li>

      <li class="menu-item">
         <a href="{{ route('admin-universities') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-file-blank"></i>
            <div data-i18n="University">University</div>
         </a>
      </li>

      <li class="menu-item">
         <a href="{{ route('admin-consultants') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-file-blank"></i>
            <div data-i18n="Consultants">Consultants</div>
         </a>
      </li>

      <li class="menu-item">
         <a href="javascript:void(0)" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-file-blank"></i>
            <div data-i18n="Authentications">Faqs</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item">
               <a href="{{ route('admin-faq-categories') }}" class="menu-link">
                  <div data-i18n="Faqs">Faq Categories</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-faqs') }}" class="menu-link">
                  <div data-i18n="Faqs">Faqs</div>
               </a>
            </li>
         </ul>
      </li>

      <li class="menu-item">
         <a href="{{ route('admin-testimonials') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-file-blank"></i>
            <div data-i18n="Basic">Testimonial</div>
         </a>
      </li>

      <li class="menu-item">
         <a href="javascript:void(0)" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-file-blank"></i>
            <div data-i18n="Authentications">Placements</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item">
               <a href="{{ route('admin-placements') }}" class="menu-link">
                  <div data-i18n="Basic">Placements</div>
               </a>
            </li>
         </ul>
      </li>

      <li class="menu-item">
         <a href="javascript:void(0)" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-file-blank"></i>
            <div data-i18n="Authentications">Gallery</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item">
               <a href="{{ route('admin-gallery') }}" class="menu-link">
                  <div data-i18n="Basic">Gallery</div>
               </a>
            </li>
         </ul>
      </li>

      <li class="menu-item">
         <a href="javascript:void(0)" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-file-blank"></i>
            <div data-i18n="Authentications">Recruiters</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item">
               <a href="{{ route('admin-recruiters') }}" class="menu-link">
                  <div data-i18n="Basic">Recruiters</div>
               </a>
            </li>
         </ul>
      </li>
      <li class="menu-item {{ request()->routeIs('admin-dynamic-forms') || request()->routeIs('admin-add-dynamic-form') || request()->routeIs('admin-edit-dynamic-form') ? 'active' : '' }}">
         <a href="{{ route('admin-dynamic-forms') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-layout"></i>
            <div data-i18n="Dynamic Forms">Dynamic Forms</div>
         </a>
      </li>
      <li
         class="menu-item {{ request()->routeIs('admin-menus') || request()->routeIs('admin-add-menu') || request()->routeIs('admin-view-menu') || request()->routeIs('admin-menu-builder') ? 'active' : '' }}">
         <a href="{{ route('admin-menus') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-list-ul"></i>
            <div data-i18n="Menus">Menus</div>
         </a>
      </li>

      <li class="menu-item">
         <a href="{{ route('admin-settings') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-cog"></i>
            <div data-i18n="Settings">Settings</div>
         </a>
      </li>

      <li class="menu-item">
         <a href="{{ route('admin-custom-fields') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-grid-alt"></i>
            <div data-i18n="Custom Fields">Custom Fields</div>
         </a>
      </li>

      <li class="menu-item">
         <a href="{{ route('admin-file-manager') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-folder-open"></i>
            <div data-i18n="FileManager">File Manager</div>
         </a>
      </li>

      @if(auth()->user()->hasRole('super-admin'))
         <li
            class="menu-item {{ request()->routeIs('admin-roles') || request()->routeIs('admin-permissions') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
               <i class="menu-icon icon-base bx bx-check-shield"></i>
               <div data-i18n="Roles &amp; Permissions">Roles &amp; Permissions</div>
            </a>
            <ul class="menu-sub">
               <li class="menu-item {{ request()->routeIs('admin-roles') ? 'active' : '' }}">
                  <a href="{{ route('admin-roles') }}" class="menu-link">
                     <div data-i18n="Roles">Roles</div>
                  </a>
               </li>
               <li class="menu-item {{ request()->routeIs('admin-permissions') ? 'active' : '' }}">
                  <a href="{{ route('admin-permissions') }}" class="menu-link">
                     <div data-i18n="Permission">Permissions</div>
                  </a>
               </li>
            </ul>
         </li>
      @endif
   </ul>
</aside>
<!-- / Menu -->