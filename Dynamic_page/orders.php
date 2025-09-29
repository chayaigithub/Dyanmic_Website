<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: index.html');
    exit;
}

$username = htmlspecialchars($_SESSION['username'] ?? 'Guest');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hommlie | Order Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'hommlie-teal': '#1C9381',
                        'hommlie-light-teal': '#4AC2AF',
                        'hommlie-dark-blue': '#2E5A8D',
                        'hommlie-bg': '#F4F7F9',
                        'hommlie-text-gray': '#5F6D79',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        .sidebar-gradient {
            background: linear-gradient(180deg, #1C9381 0%, #4AC2AF 100%);
        }
        body::-webkit-scrollbar { width: 8px; }
        body::-webkit-scrollbar-thumb { background-color: #1C9381; border-radius: 4px; }
        .data-table-container::-webkit-scrollbar { height: 6px; }
        .data-table-container::-webkit-scrollbar-thumb { background-color: #9ca3af; border-radius: 3px; }
        .data-table-container {
            overflow-x: auto;
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
</head>
<body class="bg-hommlie-bg min-h-screen">

    <div class="flex min-h-screen">
        
        <div class="sidebar-gradient w-64 flex-shrink-0 flex flex-col items-center pt-8 text-white shadow-xl">
            
            <div class="flex items-center space-x-2 mb-10 px-6">
                <div class="h-8 w-8 bg-white rounded-md flex items-center justify-center text-hommlie-teal font-bold text-xl">
                    H
                </div>
                <div>
                    <h1 class="text-xl font-extrabold leading-none">Hommlie</h1>
                    <p class="text-xs opacity-80 mt-0">Your Hygiene Partner</p>
                </div>
            </div>

            <nav class="w-full">
                <a href="dashboard.php" class="flex items-center py-3 px-6 text-sm font-medium hover:bg-white hover:bg-opacity-10 transition duration-150">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Dashboard
                </a>
                <a href="orders.php" class="flex items-center py-3 px-6 text-sm font-semibold bg-white bg-opacity-20 border-r-4 border-white">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-4-4H8a4 4 0 00-4 4v4m12 0h2m-6 0h-6m6 0v2m0 0h-2m2 0v2m2-2h2m-6-2h-6m6 0v-2"></path></svg>
                    Orders
                </a>
            </nav>
        </div>

        <div class="flex-1 flex flex-col">
            
            <header class="bg-white shadow-sm h-16 flex items-center justify-end px-6">
                <div class="flex items-center space-x-3">
                    <span class="text-hommlie-text-gray text-sm hidden sm:inline">
                        <?php echo $username; ?>
                    </span>
                    <svg class="w-6 h-6 text-hommlie-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.535 0 4.908.643 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <svg class="w-4 h-4 text-hommlie-text-gray cursor-pointer" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>
            </header>

            <main class="p-6 flex-1">
                <h2 class="text-xl font-semibold text-gray-800 mb-6">Order Management</h2>
                
                <div class="bg-white p-6 rounded-xl shadow-md">
                        
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-sm text-hommlie-text-gray">
                            <label for="entries">10</label> entries per page
                        </div>
                        <div>
                            <label for="search" class="text-sm text-hommlie-text-gray mr-2">Search:</label>
                            <input type="text" id="search" class="border rounded-lg p-1.5 text-sm focus:border-hommlie-light-teal focus:ring-1 focus:ring-hommlie-light-teal w-40">
                        </div>
                    </div>

                    <div class="data-table-container">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 bg-hommlie-dark-blue text-left text-xs font-medium text-white uppercase tracking-wider rounded-tl-lg">
                                        Status
                                    </th>
                                    <th class="px-6 py-3 bg-hommlie-dark-blue text-left text-xs font-medium text-white uppercase tracking-wider">
                                        Customer ID
                                    </th>
                                    <th class="px-6 py-3 bg-hommlie-dark-blue text-left text-xs font-medium text-white uppercase tracking-wider">
                                        Order Number
                                    </th>
                                    <th class="px-6 py-3 bg-hommlie-dark-blue text-left text-xs font-medium text-white uppercase tracking-wider">
                                        Order total
                                    </th>
                                    <th class="px-6 py-3 bg-hommlie-dark-blue text-left text-xs font-medium text-white uppercase tracking-wider">
                                        Number of Services
                                    </th>
                                    <th class="px-6 py-3 bg-hommlie-dark-blue text-left text-xs font-medium text-white uppercase tracking-wider">
                                        Customer
                                    </th>
                                    <th class="px-6 py-3 bg-hommlie-dark-blue text-left text-xs font-medium text-white uppercase tracking-wider">
                                        Order Date
                                    </th>
                                    <th class="px-6 py-3 bg-hommlie-dark-blue text-left text-xs font-medium text-white uppercase tracking-wider">
                                        Contract Start Date
                                    </th>
                                    <th class="px-6 py-3 bg-hommlie-dark-blue text-left text-xs font-medium text-white uppercase tracking-wider">
                                        Contract End Date
                                    </th>
                                    <th class="px-6 py-3 bg-hommlie-dark-blue text-left text-xs font-medium text-white uppercase tracking-wider rounded-tr-lg">
                                        Action
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200 text-sm text-hommlie-text-gray">
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            • Expired
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">2478</td>
                                    <td class="px-6 py-4 whitespace-nowrap">10001</td>
                                    <td class="px-6 py-4 whitespace-nowrap">₹1,180.00</td>
                                    <td class="px-6 py-4 whitespace-nowrap">364</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium text-gray-800">Sham</div>
                                        <div class="text-xs text-gray-500">8982633730</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">23 Sept 2025</td>
                                    <td class="px-6 py-4 whitespace-nowrap">23 Sept 2025</td>
                                    <td class="px-6 py-4 whitespace-nowrap">23 Sept 2025</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-500 hover:text-gray-700 cursor-pointer">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z"></path></svg>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            • Expired
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">2478</td>
                                    <td class="px-6 py-4 whitespace-nowrap">10003</td>
                                    <td class="px-6 py-4 whitespace-nowrap">₹2,200.00</td>
                                    <td class="px-6 py-4 whitespace-nowrap">364</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium text-gray-800">rama</div>
                                        <div class="text-xs text-gray-500">8982633730</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">23 Sept 2025</td>
                                    <td class="px-6 py-4 whitespace-nowrap">23 Sept 2025</td>
                                    <td class="px-6 py-4 whitespace-nowrap">23 Sept 2025</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-500 hover:text-gray-700 cursor-pointer">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z"></path></svg>
                                    </td>
                                </tr>
                                </tbody>
                        </table>
                    </div>

                    <div class="flex items-center justify-between text-sm mt-4 text-hommlie-text-gray">
                        <p class="text-sm text-gray-500">
                            Showing 1 to 10 of 364 entries (filtered from 728 total entries)
                        </p>
                        <div class="flex space-x-1">
                            <button class="px-3 py-1 border rounded-lg hover:bg-gray-100">&lt;</button>
                            <button class="px-3 py-1 border rounded-lg hover:bg-gray-100">1</button>
                            <button class="px-3 py-1 border rounded-lg bg-hommlie-dark-blue text-white">2</button>
                            <button class="px-3 py-1 border rounded-lg hover:bg-gray-100">3</button>
                            <button class="px-3 py-1 border rounded-lg hover:bg-gray-100">4</button>
                            <button class="px-3 py-1 border rounded-lg hover:bg-gray-100">5</button>
                            <button class="px-3 py-1 border rounded-lg hover:bg-gray-100">...</button>
                            <button class="px-3 py-1 border rounded-lg hover:bg-gray-100">37</button>
                            <button class="px-3 py-1 border rounded-lg hover:bg-gray-100">&gt;</button>
                        </div>
                    </div>
                </div>

            </main>

            <footer class="text-center py-4 text-xs text-hommlie-text-gray border-t">
                <p>&copy; 2025 hommlie. All Rights Reserved.</p>
                <p class="mt-0.5">Hommlie <span class="text-red-500">♥</span></p>
            </footer>

        </div>
    </div>
</body>
</html>
