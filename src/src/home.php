<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../src/output.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <link rel="stylesheet" href="../src/all.min.css">
    <title>Dashboard</title>


</head>

<body class="bg-[#f0f1f3]  flex  sm:gap-0  container mx-auto mr-100">

    <!-- Sidebar -->
    <!-- Toggle Button for Mobile -->
    <button id="sidebar-toggle"
        class="md:hidden cursor-pointer fixed top-4 left-4 z-50 p-2 bg-[#042955] text-white rounded-lg">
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

    <!-- Main content -->
    <div class=" flex flex-col w-full min-h-[100svh]   p-2">
        <div class="flex flex-col  p-6">
            <!-- Top Bar -->
            <div class="flex flex-col md:flex-row justify-between items-center  px-4 md:px-6 mb-3 gap-12 md:gap-0">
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
                    <span class="text-gray-600">Welcome to <span
                            class="font-bold text-lg md:text-xl text-[#042955]">Akhbar El Youm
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
            <div id="mobile-menu" class="hidden md:hidden bg-white shadow-lg rounded-lg p-4 mt-2 mb-3">
                <div class="mb-4">
                    <input type="text" placeholder="Search"
                        class="w-full py-2 pl-10 pr-4 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <svg class="w-5 h-5 absolute left-7 top-[72px] text-gray-400" fill="currentColor"
                        viewBox="0 0 20 20">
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

            <!-- Stats Cards -->
            <div class=" flex justify-between text-center gap-6 py-4">
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex items-center justify-between gap-12 pt-2 ">

                        <div class="flex flex-col gap-1 items-center">
                            <div class=" text-[#042955]  text-2xl">
                                <i class="fa-solid fa-people-group"></i>
                            </div>
                            <div class="text-l text-gray-400">Total Students</div>

                        </div>
                        <div class="text-xl font-bold text-[#042955]">30,000</div>

                    </div>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex items-center pt-2 justify-between gap-12">

                        <div class="flex flex-col gap-1 items-center">
                            <div class="text-[#f35659]  text-2xl">
                                <i class="fa-regular fa-credit-card"></i>
                            </div>
                            <div class="text-l text-gray-400">Total Payments</div>

                        </div>
                        <div class="text-xl font-bold text-[#f35659]">30,000</div>

                    </div>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex items-center pt-2 justify-between gap-12">


                        <div class="flex flex-col gap-1 items-center">
                            <div class=" text-[#8fc547]  text-2xl">
                                <i class="fa-solid fa-user-check"></i>
                            </div>
                            <div class="text-l text-gray-400">Success Students</div>

                        </div>
                        <div class="text-xl font-bold text-[#8fc547] ">30,000</div>

                    </div>
                </div>
            </div>

            <!-- Middle Section -->
            <div class="flex items-center justify-between gap-6 ">
                <!-- Fees & Payment chart placeholder -->
                <div class="p-4">

                    <!-- Chart Container -->
                    <div class="max-w-xl mx-auto bg-white rounded-xl shadow-sm p-4">
                        <h2 class="text-2xl  text-[#042955] mb-6 font-bold">Fees & Payment</h2>

                        <!-- Chart Canvas -->
                        <div class="h-24">
                            <canvas id="paymentChart"></canvas>
                        </div>

                        <!-- Payment Options -->
                        <!-- <div class="mt-8 space-y-4">
                            <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                                <span class="font-medium text-blue-700">All year</span>
                                <span class="text-gray-600">100%</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-orange-50 rounded-lg">
                                <span class="font-medium text-orange-700">Half year</span>
                                <span class="text-gray-600">80%</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                                <span class="font-medium text-green-700">No Pay</span>
                                <span class="text-gray-600">70%</span>
                            </div>
                        </div> -->
                    </div>
                </div>

                <!-- Computer Science Section -->
                <div class=" mx-auto h-40 bg-white rounded-xl shadow-sm p-4 w-full">
                    <h2 class="text-2xl font-bold text-[#042955] mb-4">Computer Science Section</h2>

                    <div class="flex justify-between pt-1 items-center gap-12">

                        <!-- Success Percentage -->
                        <div class="flex flex-col items-center justify-center">
                            
                                
                                <div class=" flex items-center justify-center">
                                    <span class="text-3xl font-bold text-blue-600">75%</span>
                                </div>
                            
                            <h3 class="text-md font-semibold text-gray-700 py-1">Success Percents</h3>
                        </div>

                        <!-- Attendance Percentage -->
                        <div class="flex flex-col items-center justify-center">
                            <div class=" ">
                        
                                <div class=" flex items-center justify-center">
                                    <span class="text-3xl font-bold text-green-500">15%</span>
                                </div>
                            </div>
                            <h3 class="text-md font-semibold text-gray-700 py-1">Attendance Percentage</h3>
                        </div>

                        <!-- Total Students -->
                        <div class="flex flex-col items-center justify-center">
                            <div class=" ">
                        
                                <div class=" flex items-center justify-center">
                                    <span class="text-3xl font-bold text-orange-600">50%</span>
                                </div>
                            </div>
                            <h3 class="text-md font-semibold text-gray-700 py-1">Total Students</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Section -->
            <div class="flex justify-between gap-12">
                <!-- Calendar -->
                <div class="bg-white rounded-xl shadow-sm p-4 w-full max-w-lg ">
                    <!-- Header -->
                    <div class="flex justify-between items-center ">
                        <h2 class="text-lg font-semibold text-[#042955]">January <span class="font-bold">2025</span>
                        </h2>
                        <div class="flex space-x-2">
                            <button class="w-7 h-7 flex items-center justify-center rounded-full bg-gray-100 text-red-500 hover:bg-gray-200">
                                <svg class="w-4 h-4 transform rotate-180" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M12.293 14.707a1 1 0 010-1.414L15.586 10l-3.293-3.293a1 1 0 111.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" />
                                </svg>
                            </button>
                            <button
                                class="w-7 h-7 flex items-center justify-center rounded-full bg-gray-100 text-red-500 hover:bg-gray-200">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M12.293 14.707a1 1 0 010-1.414L15.586 10l-3.293-3.293a1 1 0 111.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" />
                                </svg>
                            </button>
                            
                        </div>
                    </div>

                    <!-- Weekdays -->
                    <div class="grid grid-cols-7 text-center text-sm text-gray-500 font-medium border-b pb-2 mb-2">
                        <div>Sun</div>
                        <div>Mon</div>
                        <div>Tue</div>
                        <div>Wed</div>
                        <div>Thu</div>
                        <div>Fri</div>
                        <div>Sat</div>
                    </div>

                    <!-- Dates -->
                    <div class="grid grid-cols-7 text-center text-sm text-gray-700 gap-y-3">
                        <!-- Previous month -->
                        <div class="text-gray-300">29</div>
                        <div class="text-gray-300">30</div>
                        <div class="text-gray-300">31</div>

                        <!-- Current month -->
                        <div>1</div>
                        <div>2</div>
                        <div>3</div>
                        <div>4</div>
                        <div>5</div>
                        <div>6</div>
                        <div>7</div>
                        <div>8</div>
                        <div>9</div>
                        <div>10</div>
                        <div>11</div>
                        <div>12</div>
                        <div>13</div>
                        <div>14</div>
                        <div>15</div>
                        <div>16</div>
                        <div>17</div>
                        <div>18</div>
                        <div>19</div>
                        <div>20</div>
                        <div>21</div>
                        <div>22</div>
                        <div>23</div>
                        <div>24</div>
                        <div>25</div>
                        <div>26</div>
                        <div>27</div>
                        <div>28</div>
                        <div>29</div>
                        <div>30</div>
                        <div>31</div>

                        <!-- Next month -->
                        <div class="text-gray-300">1</div>
                    </div>
                </div>



                <!-- Activities -->
                <div class="bg-white p-4 rounded-lg shadow w-full">
                    <div class=" flex space-x-4 items-center mb-2">
                        <i class="fa-solid fa-border-none fa-xl text-[#f35659]"></i>
                        <p class="text-[#042955] text-2xl  font-bold">Activities Time</p>
                    </div>
                    <ul class="space-y-2 text-gray-500 text-sm">
                        <li>• Lorem ipsum dolor sit amet.</li>
                        <li>• Lorem ipsum dolor sit amet.</li>
                        <li>• Lorem ipsum dolor sit amet.</li>
                        <li>• Lorem ipsum dolor sit amet.</li>
                        <li>• Lorem ipsum dolor sit amet.</li>
                    </ul>
                </div>

                <!-- Events -->
                <div class="bg-white p-4 rounded-lg shadow w-full">
                    <div class="flex items-center space-x-4">
                        <i class="fa-solid fa-clock-rotate-left fa-xl text-amber-200"></i>
                        <p class="text-[#042955] text-2xl font-bold ">Events Times</p>
                    </div>
                    <ul class="space-y-2 text-gray-500 text-sm">
                        <li>• Courses From 6-4</li>
                        <li>• Midterm from 12 NOV to 18 DEC</li>
                        <li>• Final Exam in 30 DEC</li>
                    </ul>
                </div>
            </div>

        </div>
        <div class="text-xl font-bold text-[#042955] text-center h-0">
            <p class="pb-3">© AEA 2025</p>
        </div>
    </div>
    <script>
        //navbar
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
            sidebar.classList.toggle('overflow-hidden');
            sidebar.classList.toggle('max-h-9xl');

            // Toggle icons and text
            const navItems = sidebar.querySelectorAll('nav a span');
            const navIcons = sidebar.querySelectorAll('nav a i');

            navItems.forEach(item => item.classList.toggle('hidden'));
            collapseToggle.querySelector('span').textContent =
                sidebar.classList.contains('w-20') ? 'Expand' : 'Collapse';
            collapseToggle.querySelector('i').className =
                sidebar.classList.contains('w-20') ? 'fa-solid fa-angles-right mr-2' : 'fa-solid fa-angles-left mr-2';
        });

        // Chart Configuration
        const ctx = document.getElementById('paymentChart').getContext('2d');
        const paymentChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['All year', 'Half year', 'No Pay'],
                datasets: [{
                    data: [100, 80, 70],
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.7)',
                        'rgba(249, 115, 22, 0.7)',
                        'rgba(16, 185, 129, 0.7)'
                    ],
                    borderColor: [
                        'rgb(59, 130, 246)',
                        'rgb(249, 115, 22)',
                        'rgb(16, 185, 129)'
                    ],
                    borderWidth: 1,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return context.raw + '%';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            callback: function (value) {
                                return value + '%';
                            }
                        },
                        grid: {
                            color: '#E5E7EB'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Calculate correct stroke-dashoffset values
        document.addEventListener('DOMContentLoaded', function () {
            const circles = document.querySelectorAll('.progress-ring__circle');
            const radius = 40;
            const circumference = 2 * Math.PI * radius;

            // Set initial progress
            const percentages = [75, 15, 50]; // Success, Attendance, Total Students

            circles.forEach((circle, index) => {
                const offset = circumference - (percentages[index] / 100) * circumference;
                circle.style.strokeDashoffset = offset;
            });
        });
    </script>

</body>

</html>