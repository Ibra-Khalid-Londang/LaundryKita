<div class="flex flex-col h-full bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 transition-colors duration-200">
    
    <div class="flex items-center justify-center h-20 border-b border-gray-100 dark:border-gray-700">
        <h1 class="text-2xl font-extrabold tracking-tight text-blue-600 dark:text-blue-400 flex items-center gap-2">
            <span class="text-3xl"></span> LaundryKita
        </h1>
    </div>

    <nav class="flex-grow px-4 py-6 overflow-y-auto space-y-1">
        
        <p class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Main Menu</p>
        
        <a href="{{ route('dashboard') }}" 
           class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600' }}">
           <span class="text-xl mr-3 {{ request()->routeIs('dashboard') ? '' : 'text-gray-400 group-hover:text-blue-500' }}">🏠</span>
           Dashboard
        </a>

        <a href="{{ route('transactions.create') }}" 
           class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('transactions.create') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600' }}">
           <span class="text-xl mr-3 {{ request()->routeIs('transactions.create') ? '' : 'text-gray-400 group-hover:text-blue-500' }}">➕</span>
           Transaksi Baru
        </a>

        <a href="{{ route('transactions.pickups') }}" 
           class="flex items-center justify-between px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('transactions.pickups') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600' }}">
           <div class="flex items-center">
               <span class="text-xl mr-3 {{ request()->routeIs('transactions.pickups') ? '' : 'text-gray-400 group-hover:text-blue-500' }}">🛵</span>
               Pesanan Online
           </div>
           <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-sm animate-pulse">NEW</span>
        </a>

        <div class="my-4 border-t border-gray-100 dark:border-gray-700"></div>

        <p class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Master Data</p>

        <a href="{{ route('services.index') }}" 
           class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('services.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600' }}">
           <span class="text-xl mr-3 {{ request()->routeIs('services.*') ? '' : 'text-gray-400 group-hover:text-blue-500' }}">🏷️</span>
           Layanan & Harga
        </a>

        <a href="{{ route('customers.index') }}" 
           class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('customers.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600' }}">
           <span class="text-xl mr-3 {{ request()->routeIs('customers.*') ? '' : 'text-gray-400 group-hover:text-blue-500' }}">👥</span>
           Data Pelanggan
        </a>

        <div class="my-4 border-t border-gray-100 dark:border-gray-700"></div>

        <p class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Laporan</p>

        <a href="{{ route('transactions.index') }}" 
           class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('transactions.index') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600' }}">
           <span class="text-xl mr-3 {{ request()->routeIs('transactions.index') ? '' : 'text-gray-400 group-hover:text-blue-500' }}">📜</span>
           Riwayat Transaksi
        </a>

        <a href="{{ route('reports.index') }}" 
           class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('reports.index') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600' }}">
           <span class="text-xl mr-3 {{ request()->routeIs('reports.index') ? '' : 'text-gray-400 group-hover:text-blue-500' }}">💰</span>
           Laporan Keuangan
        </a>

    </nav>

    <div class="p-4 border-t border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
        <div class="flex items-center gap-3">
            <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
            <p class="text-xs font-medium text-gray-500">System Online v1.0</p>
        </div>
    </div>
</div>