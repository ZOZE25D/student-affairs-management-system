<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    <link rel="stylesheet" href="../src/all.min.css">
    <link href="../src/output.css" rel="stylesheet">



</head>

<body class="bg-[#f0f1f3]  flex ">

    <!-- Toggle Button for Mobile -->
    <button id="sidebar-toggle" class="md:hidden fixed top-4 left-4 z-50 p-2 bg-[#042955] text-white rounded-lg">
        <i class="fa-solid fa-bars text-xl"></i>
    </button>

    <!-- Sidebar -->
   <aside id="sidebar"
        class="   w-64 bg-[#042955] text-white flex flex-col min-h-[80svh] p-4 transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-40">
        <div class="text-3xl text-center font-bold mb-8 pt-4">
            AEA
        </div>
        <nav class="flex flex-col ">
            <!-- Active Link Example -->

              <form action="home.php" method="get">
    <button type="submit" class="p-1 mb-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
        <span>Dashboard</span>
    </button>
</form>


            <!-- Regular Links with Icons -->
            <form action="library.php" method="get">
    <button type="submit" class="p-1 mb-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
        <span>library</span>
    </button>
</form>

           

             <form action="Grade.php" method="get">
    <button type="submit" class="p-1 mb-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
        <span>attendance</span>
    </button>
</form>

            <!-- More menu items with icons -->
            <form action="payment.php" method="get">
    <button type="submit" class="p-1 mb-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
        <span>payments</span>
    </button>
</form>
            <form action="header.php" method="post">
            <button type="submit" class="p-1 mb-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                <span>Courses</span>
                 </button>
            </a>
            </form>

              <form action="schdule.php" method="get">
    <button type="submit" class="p-1 mb-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
        <span>schadules</span>
    </button>
</form>



            <!-- Additional Sections -->
            <a href="#" class="p-1 mb-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                <span>Emails</span>
            </a>
            <form action="Grade.php" method="get">
              <button type="submit" class="p-1 mb-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                 <span>Grades</span>
             </button>
            </form>

           

            <a href="#" class="p-1 mb-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                <span>Transport</span>
            </a>

             <form action="events.php" method="get">
    <button type="submit" class="p-1 mb-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
        <span>events</span>
    </button>
</form>

             <form action="notes.php" method="get">
    <button type="submit" class="p-1 mb-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
        <span>notes</span>
    </button>
</form>

            <a href="#" class="p-1 mb-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                <span>Settings</span>
            </a>
        </nav>

        <!-- Collapse Button for Desktop -->
        <button id="collapse-toggle"
            class="hidden md:flex items-center justify-center mt-auto p-2 text-blue-300 hover:text-white">
            <i class="fa-solid fa-angles-left mr-2"></i>
            <span>Collapse</span>
        </button>
    </aside>

    <div class=" flex flex-col flex-grow ">

        <!-- navbar -->
        <div class="flex flex-col md:flex-row justify-between items-center pt-5 px-4 md:px-6 mb-6 gap-4 md:gap-0">
            <!-- Hamburger Menu (Mobile Only) -->
            <div class="md:hidden flex items-center cursor-pointer">
                <button id="menu-toggle" class="text-[#042955] focus:outline-none">
                    <i class="fa-solid fa-bars fa-xl"></i>
                </button>
            </div>

            <!-- Search Bar - Hidden on mobile when menu is collapsed -->
            <div id="search-bar" class="hidden md:block relative w-full md:w-1/3">
                <input type="text" placeholder="Search"
                    class="w-full py-2 pl-10 pr-4 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
                <svg class="w-5 h-5 absolute left-3 top-3 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M12.9 14.32a8 8 0 111.414-1.414l4.387 4.387-1.414 1.414-4.387-4.387zM8 14a6 6 0 100-12 6 6 0 000 12z" />
                </svg>
            </div>

            <!-- Welcome Message - Hidden on mobile when menu is collapsed -->
            <div id="welcome-message" class="hidden md:block order-first md:order-none text-center md:text-left">
                <span class="text-gray-600">Welcome to <span class="font-bold text-lg md:text-xl text-[#042955]">Akhbar
                        El Youm
                        Academy</span></span>
            </div>

            <!-- Language & User - Hidden on mobile when menu is collapsed -->
            <div id="user-section" class="hidden md:flex items-center space-x-4 ml-auto md:ml-0">
                <div class="flex items-center font-bold text-[#042955] pe-4 cursor-pointer">
                    <i class="fa-solid fa-globe fa-lg md:fa-xl"></i>
                    <span class="px-2 text-lg md:text-xl">English</span>
                </div>
                <i class="fa-solid fa-circle-user fa-xl md:fa-2xl cursor-pointer text-[#042955]"></i>
            </div>
        </div>

        <!-- Mobile Menu (Hidden by default) -->
        <div id="mobile-menu" class="hidden md:hidden bg-white shadow-lg rounded-lg p-4 mt-2">
            <div class="mb-4">
                <input type="text" placeholder="Search"
                    class="w-full py-2 pl-10 pr-4 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
                <svg class="w-5 h-5 absolute left-7 top-[72px] text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M12.9 14.32a8 8 0 111.414-1.414l4.387 4.387-1.414 1.414-4.387-4.387zM8 14a6 6 0 100-12 6 6 0 000 12z" />
                </svg>
            </div>
            <div class="mb-4 text-center">
                <span class="text-gray-600">Welcome to <span class="font-bold text-[#042955]">Akhbar El Youm
                        Academy</span></span>
            </div>
            <div class="flex justify-center items-center space-x-4">
                <div class="flex items-center font-bold text-[#042955] cursor-pointer">
                    <i class="fa-solid fa-globe fa-lg"></i>
                    <span class="px-2">English</span>
                </div>
                <i class="fa-solid fa-circle-user fa-xl cursor-pointer text-[#042955]"></i>
            </div>
        </div>

        <!-- content -->
        <div class="p-6    flex-grow">
            <!-- Filters -->
            <div class="flex flex-wrap gap-3 mb-4">
                <select class="px-4 py-2 border border-gray-300 text-[#042955] rounded text-sm bg-white">
                    <option class="">Section</option>
                </select>
                <select class="px-4 py-2 border text-[#042955] border-gray-300 rounded text-sm bg-white">
                    <option class="">Level </option>
                </select>
                <select class="px-4 py-2 border text-[#042955] border-gray-300 rounded text-sm bg-white">
                    <option class="">Id</option>
                </select>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white rounded-md shadow-md text-sm">
                    <thead class="bg-gray-100 text-[#042955] font-bold font-stretch-50% text-l">
                        <tr class=" text-left">
                            <th class="px-4 py-3">PAYMENT HISTORY</th>
                            <th class="px-4 py-3">PAYMENT STATUS</th>
                            <th class="px-4 py-3">ADD PAYMENT</th>
                            <th class="px-4 py-3">STUDENT NAME</th>
                            <th class="px-4 py-3">LEVEL/SECTION</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700">
                        <!-- Example row -->
                        <tr class="hover:bg-blue-50">
                            <td class="px-4 py-2">Science</td>
                            <td class="px-4 py-2">Micheal</td>
                            <td class="px-4 py-2">Armstrong</td>
                            <td class="px-4 py-2">Done</td>
                            <td class="px-4 py-2">Done</td>
                            <td class="px-4 py-2 text-center">
                                <button
                                    class="px-3 py-1 border cursor-pointer text-[#042955] border-[#042955] rounded text-xs mr-2">Edit</button>
                                <button
                                    class="px-3 py-1 border cursor-pointer text-red-600 border-red-600 rounded text-xs">Delete</button>
                            </td>
                        </tr>
                        <tr class="hover:bg-blue-50">
                            <td class="px-4 py-2">Science</td>
                            <td class="px-4 py-2">Micheal</td>
                            <td class="px-4 py-2">Armstrong</td>
                            <td class="px-4 py-2">Done</td>
                            <td class="px-4 py-2">Done</td>
                            <td class="px-4 py-2 text-center">
                                <button
                                    class="px-3 py-1 border cursor-pointer text-[#042955] border-[#042955] rounded text-xs mr-2">Edit</button>
                                <button
                                    class="px-3 py-1 border cursor-pointer text-red-600 border-red-600 rounded text-xs">Delete</button>
                            </td>
                        </tr>
                        <tr class="hover:bg-blue-50">
                            <td class="px-4 py-2">Science</td>
                            <td class="px-4 py-2">Micheal</td>
                            <td class="px-4 py-2">Armstrong</td>
                            <td class="px-4 py-2">Done</td>
                            <td class="px-4 py-2">Done</td>
                            <td class="px-4 py-2 text-center">
                                <button
                                    class="px-3 py-1 border cursor-pointer text-[#042955] border-[#042955] rounded text-xs mr-2">Edit</button>
                                <button
                                    class="px-3 py-1 border cursor-pointer text-red-600 border-red-600 rounded text-xs">Delete</button>
                            </td>
                        </tr>
                        <tr class="hover:bg-blue-50">
                            <td class="px-4 py-2">Science</td>
                            <td class="px-4 py-2">Micheal</td>
                            <td class="px-4 py-2">Armstrong</td>
                            <td class="px-4 py-2">Done</td>
                            <td class="px-4 py-2">Done</td>
                            <td class="px-4 py-2 text-center">
                                <button
                                    class="px-3 py-1 border cursor-pointer text-[#042955] border-[#042955] rounded text-xs mr-2">Edit</button>
                                <button
                                    class="px-3 py-1 border cursor-pointer text-red-600 border-red-600 rounded text-xs">Delete</button>
                            </td>
                        </tr>
                        <tr class="hover:bg-blue-50">
                            <td class="px-4 py-2">Science</td>
                            <td class="px-4 py-2">Micheal</td>
                            <td class="px-4 py-2">Armstrong</td>
                            <td class="px-4 py-2">Done</td>
                            <td class="px-4 py-2">Done</td>
                            <td class="px-4 py-2 text-center">
                                <button
                                    class="px-3 py-1 border cursor-pointer text-[#042955] border-[#042955] rounded text-xs mr-2">Edit</button>
                                <button
                                    class="px-3 py-1 border cursor-pointer text-red-600 border-red-600 rounded text-xs">Delete</button>
                            </td>
                        </tr>




                        <!-- Repeat more rows as needed -->
                    </tbody>
                </table>
            </div>

            <div class="">
                <h3 class="py-5 text-cyan-500 text-2xl font-bold">Add Payment</h3>

                <div class="flex gap-48  items-center">
                    <div class=" grid grid-cols-3 gap-4">
                        <div>
                            <label for="payment-amount"
                                class="block mb-2 text-l text-[#042955] font-bold dark:text-white">Payment
                                Amount</label>
                            <input type="text" id="payment-amount"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                placeholder="1000" required />
                        </div>
                        <div>
                            <label for="payment-state"
                                class="block mb-2 text-l text-[#042955] font-bold dark:text-white">Payment
                                State</label>
                            <input type="text" id="payment-state"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                placeholder="cash" required />
                        </div>
                        <div>
                            <label for="balna"
                                class="block text-l text-[#042955] font-bold mb-2   dark:text-white">Balna</label>
                            <input type="text" id="balna"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                placeholder="efhvhif" required />
                        </div>

                    </div>
                    <div class="mt-5 flex gap-3">
                        <button class="bg-[#042955] cursor-pointer text-white px-3 py-1 rounded-md">Visa</button>
                        <button
                            class="bg-white border cursor-pointer border-[#042955] text-[#042955] px-3 py-1 rounded-md">Cash</button>
                    </div>
                </div>


                <div class="flex gap-48  items-center mt-8">
                    <div class=" grid grid-cols-1 gap-4">
                        <div>
                            <label for="total-amount"
                                class="block mb-2 text-l text-[#042955] font-bold dark:text-white">Total
                                Amount</label>
                            <input type="text" id="total-amount"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                placeholder="1987" required />
                        </div>

                    </div>
                    <div class="mt-5 flex gap-3">
                        <button
                            class="bg-white border cursor-pointer border-[#042955] text-[#042955] px-3 py-1 rounded-md">Cancel</button>
                        <button class="bg-[#042955] cursor-pointer text-white px-3 py-1 rounded-md">Pay</button>
                    </div>
                </div>
            </div>


        </div>
        <!-- Footer -->
        <div class="text-xl font-bold text-[#042955] relative  text-center">
            <p class="pb-5  ">© AEA 2025</p>
        </div>


        <script>
            document.getElementById('menu-toggle').addEventListener('click', function () {
                const mobileMenu = document.getElementById('mobile-menu');
                const searchBar = document.getElementById('search-bar');
                const welcomeMsg = document.getElementById('welcome-message');
                const userSection = document.getElementById('user-section');

                // Toggle mobile menu
                mobileMenu.classList.toggle('hidden');

                // Hide desktop elements on mobile when menu is open
                if (window.innerWidth < 768) {
                    searchBar.classList.add('hidden');
                    welcomeMsg.classList.add('hidden');
                    userSection.classList.add('hidden');
                }
            });

            // Toggle Sidebar on Mobile
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const sidebar = document.getElementById('sidebar');

            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('-translate-x-full');
            });

            // Collapse/Expand Sidebar on Desktop
            const collapseToggle = document.getElementById('collapse-toggle');

            collapseToggle.addEventListener('click', () => {
                sidebar.classList.toggle('w-64');
                sidebar.classList.toggle('w-20');

                // Toggle icons and text
                const navItems = sidebar.querySelectorAll('nav a span');
                const navIcons = sidebar.querySelectorAll('nav a i');

                navItems.forEach(item => item.classList.toggle('hidden'));
                collapseToggle.querySelector('span').textContent =
                    sidebar.classList.contains('w-20') ? 'Expand' : 'Collapse';
                collapseToggle.querySelector('i').className =
                    sidebar.classList.contains('w-20') ? 'fa-solid fa-angles-right mr-2' : 'fa-solid fa-angles-left mr-2';
            });
        </script>
</body>

</html>