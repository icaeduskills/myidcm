<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
   <div class="app-brand demo">
      <a href="{{ route('admin-dashboard') }}" class="app-brand-link">

      </a>

      <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
         <i class="bx bx-chevron-left bx-sm align-middle"></i>
      </a>
   </div>

   <div class="menu-inner-shadow"></div>

   <ul class="menu-inner py-1">
      <!-- Dashboard -->
      <li class="menu-item active">
         <a href="{{ route('admin-dashboard') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-home-circle"></i>
            <div data-i18n="Analytics">Dashboard</div>
         </a>
      </li>

      <!-- Layouts -->
      <li class="menu-item">
         <a href="{{ route('website') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-globe"></i>
            <div data-i18n="globe">Visit Site</div>
         </a>
      </li>
      <li class="menu-header small text-uppercase"><span class="menu-header-text">Apparence</span></li>
      <li class="menu-item">
         <a href="{{ route('admin-media') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-image"></i>
            <div data-i18n="Settings">Media Library</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-students') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-file"></i>
            <div data-i18n="Page">Students</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-leads') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-file"></i>
            <div data-i18n="Leads">Leads</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-pages') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-file"></i>
            <div data-i18n="Page">Pages</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-ad-pages') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-file"></i>
            <div data-i18n="Ad Page">Ad Pages</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="javascript:void(0)" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-book"></i>
            <div data-i18n="Courses">Courses</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item">
               <a href="{{ route('admin-courses') }}" class="menu-link">
                  <div data-i18n="Notifications">Courses</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-subjects') }}" class="menu-link">
                  <div data-i18n="Notifications">Subjects</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-topics') }}" class="menu-link">
                  <div data-i18n="Notifications">Topics</div>
               </a>
            </li>
         </ul>
      </li>
      <li class="menu-item">
         <a href="javascript:void(0)" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-home"></i>
            <div data-i18n="Institutes">Institutes</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item">
               <a href="{{ route('admin-institutes') }}" class="menu-link">
                  <div data-i18n="Institutes">Institutes</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-reviews') }}" class="menu-link">
                  <div data-i18n="Reviews">Reviews</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-gmb-posts') }}" class="menu-link">
                  <div data-i18n="Notifications">GMB Posts</div>
               </a>
            </li>
         </ul>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-locations') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-home"></i>
            <div data-i18n="Locations">Locations</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-recruiters') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-home"></i>
            <div data-i18n="Recruiters">Recruiters</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-placements') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-user"></i>
            <div data-i18n="Placements">Placements</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-testimonials') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-user"></i>
            <div data-i18n="Testimonials">Testimonials</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-reviews') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-star"></i>
            <div data-i18n="Reviews">Reviews</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-blogs') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-news"></i>
            <div data-i18n="Blogs">Blogs</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="javascript:void(0)" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-chat"></i>
            <div data-i18n="Faqs">Faqs</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item">
               <a href="{{ route('admin-faq-categories') }}" class="menu-link">
                  <div data-i18n="Notifications">Categories</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-faqs') }}" class="menu-link">
                  <i class="menu-icon tf-icons bx bx-chat"></i>
                  <div data-i18n="Faqs">Faqs</div>
               </a>
            </li>
         </ul>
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
   </ul>
</aside>
<!-- / Menu -->