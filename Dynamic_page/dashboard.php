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
    <title>Hommlie Client Dashboard</title>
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
        };

        document.addEventListener('DOMContentLoaded', () => {
            const dropdownButton = document.getElementById('user-menu-button');
            const dropdownMenu = document.getElementById('user-menu');

            dropdownButton.addEventListener('click', () => {
                dropdownMenu.classList.toggle('hidden');
            });

            window.addEventListener('click', (e) => {
                if (!dropdownButton.contains(e.target) && !dropdownMenu.contains(e.target)) {
                    dropdownMenu.classList.add('hidden');
                }
            });
        });
    </script>
    <style>
        .sidebar-gradient {
            background: linear-gradient(180deg, #1C9381 0%, #4AC2AF 100%);
        }
        body::-webkit-scrollbar { width: 8px; }
        body::-webkit-scrollbar-thumb { background-color: #1C9381; border-radius: 4px; }
        .data-table-container::-webkit-scrollbar { height: 6px; }
        .data-table-container::-webkit-scrollbar-thumb { background-color: #9ca3af; border-radius: 3px; }
        .data-table-container { overflow-x: auto; }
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
                <a href="dashboard.php" class="flex items-center py-3 px-6 text-sm font-semibold bg-white bg-opacity-20 border-r-4 border-white">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Dashboard
                </a>
                <a href="orders.php" class="flex items-center py-3 px-6 text-sm font-medium hover:bg-white hover:bg-opacity-10 transition duration-150">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-4-4H8a4 4 0 00-4 4v4m12 0h2m-6 0h-6m6 0v2m0 0h-2m2 0v2m2-2h2m-6-2h-6m6 0v-2"></path></svg>
                    Orders
                </a>
            </nav>
        </div>

        <div class="flex-1 flex flex-col">
            <header class="bg-white shadow-sm h-16 flex items-center justify-end px-6">
                <div class="relative">
                    <button id="user-menu-button" class="flex items-center space-x-2 p-2 rounded-lg hover:bg-gray-100 transition duration-150 focus:outline-none">
                        <svg class="w-6 h-6 text-hommlie-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-2.81A5 5 0 0117 9.5V7a2.5 2.5 0 00-5 0v2.5c0 .67-.19 1.3-.5 1.89L10.4 15.19A5 5 0 018 19.5c0 .55.45 1 1 1h6c.55 0 1-.45 1-1v-2h-4c-1.1 0-2 .9-2 2zM12 4.5a.5.5 0 011 0z"></path></svg>
                        <span class="text-hommlie-text-gray text-sm font-medium hidden sm:inline">
                            <?php echo $username; ?>
                        </span>
                        <svg class="w-4 h-4 text-hommlie-text-gray" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div id="user-menu" class="hidden absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 z-20">
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                        <a href="logout.php" class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100">Logout</a>
                    </div>
                </div>
            </header>

            <main class="p-6 flex-1">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-xl shadow-md flex items-center space-x-4">
                        <div class="flex-1">
                            <h2 class="text-3xl font-bold text-gray-800">002</h2>
                            <p class="text-sm text-hommlie-text-gray">Total Order</p>
                            <p class="text-xs text-gray-400 mt-1">Target Spend: 150 • Avg Order Value: 200</p>
                        </div>
                        <svg class="w-8 h-8 text-hommlie-light-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-md flex items-center space-x-4">
                        <div class="flex-1">
                            <h2 class="text-3xl font-bold text-gray-800">180</h2>
                            <p class="text-sm text-hommlie-text-gray">Total Visit</p>
                            <p class="text-xs text-gray-400 mt-1">Last Visit: 24 Aug 2022</p>
                        </div>
                        <svg class="w-8 h-8 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-md flex items-center space-x-4">
                        <div class="flex-1">
                            <h2 class="text-3xl font-bold text-gray-800">100</h2>
                            <p class="text-sm text-hommlie-text-gray">Total Completed Visit</p>
                            <p class="text-xs text-gray-400 mt-1">Last Visit: 24 Aug 2022</p>
                        </div>
                        <svg class="w-8 h-8 text-hommlie-light-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="bg-white p-6 rounded-xl shadow-md h-fit">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center text-gray-600">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-5 5h10a5 5 0 00-5-5z" clip-rule="evenodd"></path></svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800"><?php echo $username; ?></h3>
                                <p class="text-xs text-hommlie-text-gray">Hommlie Hygiene Partner</p>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-md">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">All Orders</h3>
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
                                        <th class="px-6 py-3 bg-hommlie-dark-blue text-left text-xs font-medium text-white uppercase tracking-wider rounded-tl-lg">SR ID</th>
                                        <th class="px-6 py-3 bg-hommlie-dark-blue text-left text-xs font-medium text-white uppercase tracking-wider">Date & Time</th>
                                        <th class="px-6 py-3 bg-hommlie-dark-blue text-left text-xs font-medium text-white uppercase tracking-wider">Type</th>
                                        <th class="px-6 py-3 bg-hommlie-dark-blue text-left text-xs font-medium text-white uppercase tracking-wider">Employee</th>
                                        <th class="px-6 py-3 bg-hommlie-dark-blue text-left text-xs font-medium text-white uppercase tracking-wider">Payment Method</th>
                                        <th class="px-6 py-3 bg-hommlie-dark-blue text-left text-xs font-medium text-white uppercase tracking-wider">Amount</th>
                                        <th class="px-6 py-3 bg-hommlie-dark-blue text-left text-xs font-medium text-white uppercase tracking-wider rounded-tr-lg">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200 text-sm text-hommlie-text-gray">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap font-medium text-hommlie-teal">#10001</td>
                                        <td class="px-6 py-4 whitespace-nowrap">23 Sept 2025, 05:48 am</td>
                                        <td class="px-6 py-4 whitespace-nowrap">-</td>
                                        <td class="px-6 py-4 whitespace-nowrap">-</td>
                                        <td class="px-6 py-4 whitespace-nowrap">-</td>
                                        <td class="px-6 py-4 whitespace-nowrap">₹1,180.00</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Unknown</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap font-medium text-hommlie-teal">#10003</td>
                                        <td class="px-6 py-4 whitespace-nowrap">23 Sept 2025, 07:15 am</td>
                                        <td class="px-6 py-4 whitespace-nowrap">-</td>
                                        <td class="px-6 py-4 whitespace-nowrap">-</td>
                                        <td class="px-6 py-4 whitespace-nowrap">-</td>
                                        <td class="px-6 py-4 whitespace-nowrap">₹2,200.00</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Unknown</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="flex items-center justify-between text-sm mt-4 text-hommlie-text-gray">
                            <p class="text-sm text-gray-500">Showing 1 to 10 of 364 entries (filtered from 728 total entries)</p>
                            <div class="flex space-x-1">
                                <button class="px-3 py-1 border rounded-lg hover:bg-gray-100">&lt;</button>
                                <button class="px-3 py-1 border rounded-lg bg-hommlie-dark-blue text-white">1</button>
                                <button class="px-3 py-1 border rounded-lg hover:bg-gray-100">2</button>
                                <button class="px-3 py-1 border rounded-lg hover:bg-gray-100">3</button>
                                <button class="px-3 py-1 border rounded-lg hover:bg-gray-100">4</button>
                                <button class="px-3 py-1 border rounded-lg hover:bg-gray-100">...</button>
                                <button class="px-3 py-1 border rounded-lg hover:bg-gray-100">37</button>
                                <button class="px-3 py-1 border rounded-lg hover:bg-gray-100">&gt;</button>
                            </div>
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
