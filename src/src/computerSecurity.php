<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>computerSecurity</title>
    <link rel="stylesheet" href="./all.min.css">
    <link href="./output.css" rel="stylesheet">



</head>

<body class="bg-[#F0F1F3]  flex ">

    <!-- Sidebar -->
    <!-- Toggle Button for Mobile -->
    <button id="sidebar-toggle" class="md:hidden fixed top-4 left-4 z-50 p-2 bg-[#042955] text-white rounded-lg">
        <i class="fa-solid fa-bars text-xl"></i>
    </button>

    <!-- Sidebar -->
    <aside id="sidebar"
        class="fixed md:relative w-64 bg-[#042955] text-white flex flex-col  p-4 transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-40">
        <div class="text-3xl text-center font-bold mb-8 pt-4">
            AEA
        </div>
        <nav class="flex flex-col space-y-2">
            <!-- Active Link Example -->
            <a href="#"
                class="p-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group active:bg-blue-800">

                <span>Dashboard</span>
            </a>

            <!-- Regular Links with Icons -->
            <a href="#" class="p-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">

                <span>Library</span>
            </a>

            <a href="#" class="p-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                <span>Account</span>
            </a>

            <a href="#" class="p-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                <span>Attendance</span>
            </a>

            <!-- More menu items with icons -->
            <a href="#" class="p-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                <span>Payments</span>
            </a>

            <a href="#" class="p-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                <span>Courses</span>
            </a>

            <a href="#" class="p-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                <span>Schedules</span>
            </a>



            <!-- Additional Sections -->
            <a href="#" class="p-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                <span>Emails</span>
            </a>

            <a href="#" class="p-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                <span>Grades</span>
            </a>

            <a href="#" class="p-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                <span>Transport</span>
            </a>

            <a href="#" class="p-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                <span>Events</span>
            </a>

            <a href="#" class="p-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                <span>Notes</span>
            </a>

            <a href="#" class="p-3 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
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





    <div class="py-5 w-full">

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
        <div class=" mx-auto grid grid-cols-1 lg:grid-cols-3 gap-8 p-6">

            <!-- Student Marks Section -->
            <div class="lg:col-span-2 bg-gray-100 rounded-xl shadow-md shadow-slate-600 overflow-hidden">
                <div class="text-[#042955] p-4 bg-white rounded-lg my-3 mx-auto text-2xl font-bold flex w-fit">
                    <span>Computer security</span>
                </div>
                <hr />
                <div class="p-6 border-b border-gray-200">
                    <h1 class="text-2xl font-bold text-[#042955]">No. of marks</h1>
                    <p class="text-gray-500 mt-1">Showing 1 - 10 of 70 students</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="text-[#042955] px-6 py-3 text-left text-sm font-medium  uppercase tracking-wider">
                                    REF ID</th>
                                <th
                                    class="text-[#042955] px-6 py-3 text-left text-sm font-medium  uppercase tracking-wider">
                                    NAME</th>
                                <th
                                    class="text-[#042955] px-6 py-3 text-left text-sm font-medium  uppercase tracking-wider">
                                    ASSIGNMENT</th>
                                <th
                                    class="text-[#042955] px-6 py-3 text-left text-sm font-medium  uppercase tracking-wider">
                                    ATTEND</th>
                                <th
                                    class="text-[#042955] px-6 py-3 text-left text-sm font-medium  uppercase tracking-wider">
                                    WORKS</th>
                                <th
                                    class="text-[#042955] px-6 py-3 text-left text-sm font-medium  uppercase tracking-wider">
                                    FINAL</th>
                                <th
                                    class="text-[#042955] px-6 py-3 text-left text-sm font-medium  uppercase tracking-wider">
                                    TOTAL</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <!-- Student 1 -->
                            <tr class="hover:bg-blue-100 transition duration-200">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium ">STU432101</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Micheal Armstrong</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Science</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-green-500">
                                    <i class="fas fa-check "></i>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Done</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Science</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <span class="mr-2 text-sm font-medium">70%</span>
                                        <div class="w-10 h-2 bg-[#E5E7EB] rounded-full">
                                            <div class="bg-[#3B82F6] h-full rounded-full" style="width: 70%"></div>
                                        </div>
                                    </div>
                                </td>
                            </tr>

                            <!-- Student 2 -->
                            <tr class="hover:bg-blue-100 transition duration-200">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">STU432102</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Michelle Livingston</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Technology</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <i class="fas fa-times text-red-500"></i>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Done</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Technology</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <span class="mr-2 text-sm font-medium">70%</span>
                                        <div class="w-10 h-2 bg-[#E5E7EB] rounded-full">
                                            <div class=" bg-[#3B82F6] h-full rounded-full" style="width: 70%"></div>
                                        </div>
                                    </div>
                                </td>
                            </tr>

                            <!-- Add more students as needed -->

                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex items-center justify-between">
                    <button
                        class="px-4 py-2 border cursor-pointer border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Previous
                    </button>
                    <div class="text-sm text-gray-500">
                        Page 1 of 7
                    </div>
                    <button
                        class="px-4 py-2 border cursor-pointer border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Next
                    </button>
                </div>
            </div>

            <!-- Student Details Section -->
            <div class="bg-white rounded-xl shadow-md shadow-slate-600 overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h1 class="text-xl font-bold text-[#042955]">Student Details</h1>
                </div>

                <div class="p-6">
                    <div class="space-y-4">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">REF ID</h3>
                            <p class="mt-1 font-stretch-50% text-[#042955] text-sm ">STU432101F</p>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-500">FIRST NAME</h3>
                            <p class="mt-1 font-stretch-50% text-[#042955] text-sm ">MICHELLE</p>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-500">LAST NAME</h3>
                            <p class="mt-1 font-stretch-50% text-[#042955] text-sm ">LIVINGSTON</p>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-500">GENDER</h3>
                            <p class="mt-1 font-stretch-50% text-[#042955] text-sm ">FEMALE</p>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-500">EMAIL</h3>
                            <p class="mt-1 font-stretch-50% text-[#042955] text-sm ">michellelivingston@gmail.com</p>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-500">ADDRESS</h3>
                            <p class="mt-1 font-stretch-50% text-[#042955] text-sm ">No.11 Tony Ave Shomolu Lagos
                                Nigeria</p>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-500">DEPARTMENT</h3>
                            <p class="mt-1 font-stretch-50% text-[#042955] text-sm ">TECHNOLOGY</p>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-500">CLASS</h3>
                            <p class="mt-1 font-stretch-50% text-[#042955] text-sm ">SS2</p>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-500">DATE CREATED</h3>
                            <p class="mt-1 font-stretch-50% text-[#042955] text-sm ">25TH SEPTEMBER 2015</p>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-500">STUDENT STATUS</h3>
                            <p class="mt-1 font-stretch-50% text-[#042955] text-sm ">CURRENT</p>
                        </div>
                    </div>

                    <div class="mt-8 flex space-x-3">
                        <button type="button"
                            class="flex-1 px-4 py-2 cursor-pointer bg-[#042955] text-white text-sm font-medium rounded-md hover:bg-blue-900">
                            EDIT
                        </button>
                        <button type="button"
                            class="flex-1 px-4 py-2 cursor-pointer bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700">
                            DELETE
                        </button>
                        <button type="button"
                            class="flex-1 px-4 py-2 cursor-pointer bg-green-900 text-white text-sm font-medium rounded-md hover:bg-green-700">
                            ADD
                            <i class="fa-solid fa-plus ps-1"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-xl font-bold text-[#042955] mx-auto relative left-[100%]">
                <p class="py-5">© AEA 2025</p>
            </div>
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