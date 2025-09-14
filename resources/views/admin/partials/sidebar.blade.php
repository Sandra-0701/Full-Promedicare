<!-- Sidebar -->
<div class="sidebar bg-bl text-white w-[15rem] min-h-screen py-5 px-4">
    <div class="flex items-center justify-between mb-10">
        <h1 class="text-2xl font-bold">Premed<span class="text-tl">Care</span></h1>
        <button id="sidebarClose" class="text-white md:hidden">
            <i class="fas fa-times"></i>
        </button>
    </div>
    
    <nav>
        <ul>
            <li class="mb-2">
                <a href="#" class="flex items-center px-4 py-3 text-white rounded-lg bg-tl">
                    <i class="fas fa-chart-pie mr-3"></i>
                    Dashboard
                </a>
            </li>
            <li class="mb-2">
                <a href="#" class="flex items-center px-4 py-3 text-white rounded-lg hover:bg-tl">
                    <i class="fas fa-th-large mr-3"></i>
                    Sections
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route('admin.home') }}" class="flex items-center px-4 py-3 text-white rounded-lg hover:bg-tl">
                    <i class="fas fa-home mr-3"></i>
                    Home Page
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route('admin.about') }}" class="flex items-center px-4 py-3 text-white rounded-lg hover:bg-tl">
                    <i class="fas fa-info-circle mr-3"></i>
                    About Page
                </a>
            </li>
            <li class="mb-2">
                <a href="#" class="flex items-center px-4 py-3 text-white rounded-lg hover:bg-tl">
                    <i class="fas fa-concierge-bell mr-3"></i>
                    Service Page
                </a>
            </li>
            <li class="mb-2">
                <a href="#" class="flex items-center px-4 py-3 text-white rounded-lg hover:bg-tl">
                    <i class="fas fa-newspaper mr-3"></i>
                    News Page
                </a>
            </li>
            <li class="mb-2">
                <a href="#" class="flex items-center px-4 py-3 text-white rounded-lg hover:bg-tl">
                    <i class="fas fa-briefcase mr-3"></i>
                    Career Page
                </a>
            </li>
            <li class="mb-2 mt-10">
                <a href="#" class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-tl">
                    <i class="fas fa-cog mr-3"></i>
                    Settings
                </a>
            </li>
            <li class="mb-2">
                <a href="#" class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-tl">
                    <i class="fas fa-sign-out-alt mr-3"></i>
                    Logout
                </a>
            </li>
        </ul>
    </nav>
</div>