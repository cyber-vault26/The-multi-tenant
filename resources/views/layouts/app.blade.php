<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP Multi-Tenant</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div class="w-64 bg-slate-800 text-white flex-shrink-0">
            <div class="p-6 text-2xl font-bold border-b border-slate-700">ERP System</div>
            <nav class="mt-6">
                <a href="/ui/accounting" class="block py-3 px-6 hover:bg-slate-700 transition">Accounting</a>
                <a href="#" class="block py-3 px-6 text-gray-500 cursor-not-allowed">Inventory (Soon)</a>
                <a href="#" class="block py-3 px-6 text-gray-500 cursor-not-allowed">Loans (Soon)</a>
                <a href="#" class="block py-3 px-6 text-gray-500 cursor-not-allowed">Tourism (Soon)</a>
                <button onclick="logout()" class="w-full text-left py-3 px-6 text-red-400 hover:bg-slate-700 mt-10">Logout</button>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="bg-white shadow-sm py-4 px-8 flex justify-between">
                <h1 class="text-xl font-semibold text-gray-700" id="page-title">Dashboard</h1>
                <div class="text-gray-600" id="user-info">Loading user...</div>
            </header>
            <main class="flex-1 overflow-x-hidden overflow-y-auto p-8">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Check if token exists, else redirect to login
        if (!localStorage.getItem('token') && window.location.pathname !== '/ui/login') {
            window.location.href = '/ui/login';
        }
        
        function logout() {
            localStorage.removeItem('token');
            window.location.href = '/ui/login';
        }
    </script>
</body>
</html>