<?php
// db.php (or include this code at the top of your page)
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'eae';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch doctors
$sql = "SELECT * FROM doctors";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Computer Science</title>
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
        <nav class="flex flex-col space-y-3">
            <!-- Active Link Example -->
            <a href="#"
                class="p-1 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group active:bg-blue-800">

                <span>Dashboard</span>
            </a>

            <!-- Regular Links with Icons -->
            <a href="#" class="p-1 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">

                <span>Library</span>
            </a>

            <a href="#" class="p-1 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                <span>Account</span>
            </a>

            <a href="#" class="p-1 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                <span>Attendance</span>
            </a>

            <!-- More menu items with icons -->
            <a href="#" class="p-1 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                <span>Payments</span>
            </a>

            <a href="#" class="p-1 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                <span>Courses</span>
            </a>

            <a href="#" class="p-1 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                <span>Schedules</span>
            </a>



            <!-- Additional Sections -->
            <a href="#" class="p-1 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                <span>Emails</span>
            </a>

            <a href="#" class="p-1 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                <span>Grades</span>
            </a>

            <a href="#" class="p-1 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                <span>Transport</span>
            </a>

            <a href="#" class="p-1 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                <span>Events</span>
            </a>

            <a href="#" class="p-1 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
                <span>Notes</span>
            </a>

            <a href="#" class="p-1 flex items-center rounded hover:bg-blue-900 hover:scale-110 transition-all group">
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

    <div class="p-5 w-full  ">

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
        <div class="p-4">
            <!-- Top Buttons -->
            <div class="flex items-center justify-center text-[#042955] text-lg font-medium  gap-2 mb-6">
                <form action="header.php" method="get">
                <button type="submit" class="px-4 py-1 bg-white rounded shadow">Courses</button>
                </form>
                
                <button class="px-4 py-1 bg-white rounded shadow">Attendance</button>
                <form action="schdule.php" method="get">
                <button type="submit" class="px-4 py-1 bg-white rounded shadow">Schedules</button>
                </form>
                <button class="px-4 py-1 bg-white rounded shadow">Midterm</button>
                <form action="Grade.php" method="get">
                <button type="submit" class="px-4 py-1 bg-white rounded shadow">Grades</button>
                </form>
                <button class="px-4 py-1 bg-white rounded shadow">Students</button>
            </div>

            <!-- Calendar + Course Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Calendar -->
                <div class="">
                    <div class="bg-white rounded-xl shadow-sm p-4 w-full  ">
                        <!-- Header -->
                        <div class="flex justify-between items-center pb-3">
                            <h2 class="text-lg font-semibold text-[#042955]">January <span class="font-bold">2025</span>
                            </h2>
                            <div class="flex space-x-2">
                                <button
                                    class="w-7 h-7 flex items-center justify-center rounded-full bg-gray-100 text-blue-500 hover:bg-gray-200">
                                    <svg class="w-4 h-4 transform rotate-180" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M12.293 14.707a1 1 0 010-1.414L15.586 10l-3.293-3.293a1 1 0 111.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" />
                                    </svg>
                                </button>
                                <button
                                    class="w-7 h-7 flex items-center justify-center rounded-full bg-gray-100 text-blue-500 hover:bg-gray-200">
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
                            <div class="hover:bg-blue-100 rounded-full">1</div>
                            <div class="hover:bg-blue-100 rounded-full">2</div>
                            <div class="hover:bg-blue-100 rounded-full">3</div>
                            <div class="hover:bg-blue-100 rounded-full">4</div>
                            <div class="hover:bg-blue-100 rounded-full">5</div>
                            <div class="hover:bg-blue-100 rounded-full">6</div>
                            <div class="hover:bg-blue-100 rounded-full">7</div>
                            <div class="hover:bg-blue-100 rounded-full">8</div>
                            <div class="hover:bg-blue-100 rounded-full">9</div>
                            <div class="hover:bg-blue-100 rounded-full">10</div>
                            <div class="hover:bg-blue-100 rounded-full">11</div>
                            <div class="hover:bg-blue-100 rounded-full">12</div>
                            <div class="hover:bg-blue-100 rounded-full">13</div>
                            <div class="hover:bg-blue-100 rounded-full">14</div>
                            <div class="hover:bg-blue-100 rounded-full">15</div>
                            <div class="hover:bg-blue-100 rounded-full">16</div>
                            <div class="hover:bg-blue-100 rounded-full">17</div>
                            <div class="hover:bg-blue-100 rounded-full">18</div>
                            <div class="hover:bg-blue-100 rounded-full">19</div>
                            <div class="hover:bg-blue-100 rounded-full">20</div>
                            <div class="hover:bg-blue-100 rounded-full">21</div>
                            <div class="hover:bg-blue-100 rounded-full">22</div>
                            <div class="hover:bg-blue-100 rounded-full">23</div>
                            <div class="hover:bg-blue-100 rounded-full">24</div>
                            <div class="hover:bg-blue-100 rounded-full">25</div>
                            <div class="hover:bg-blue-100 rounded-full">26</div>
                            <div class="hover:bg-blue-100 rounded-full">27</div>
                            <div class="hover:bg-blue-100 rounded-full">28</div>
                            <div class="hover:bg-blue-100 rounded-full">29</div>
                            <div class="hover:bg-blue-100 rounded-full">30</div>
                            <div class="hover:bg-blue-100 rounded-full">31</div>

                            <!-- Next month -->
                            <div class="text-gray-300">1</div>
                        </div>
                    </div>
                    <div class="flex justify-end mt-2 gap-2 bg-white p-2 rounded-md shadow">
                        <button class="bg-[#042955] text-white px-4 py-1 rounded">filter</button>
                        <button class="bg-gray-200 px-4 py-1 rounded">cancel</button>
                    </div>
                </div>

                <!-- Course Info -->
                <div class="bg-white  rounded shadow overflow-x-auto">
                    <div class="grid grid-cols-6 gap-4 font-bold text-[#042955] p-3 bg-gray-100 text-md text-center">
                        <div></div>
                        <div>COURSE 1</div>
                        <div>COURSE 2</div>
                        <div>COURSE 3</div>
                        <div>COURSE 4</div>
                        <div>COURSE 5</div>
                    </div>
                    <div class="grid grid-cols-6 gap-5 text-center mt-2 text-gray-500 text-sm px-5 py-3">
                        <div class="font-bold text-[#042955] text-md mb-2">DOCTORS</div>

<?php
$doctors = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $doctors[] = $row;
    }
}
?>

<?php if (!empty($doctors)): ?>
    <?php foreach ($doctors as $row): ?>
        <div><?= htmlspecialchars($row['Dr_name']) ?></div>
    <?php endforeach; ?>
<?php else: ?>
    <div>No doctors found.</div>
<?php endif; ?>

<div class="font-bold text-md text-[#042955]">NO.</div>
<?php if (!empty($doctors)): ?>
    <?php foreach ($doctors as $row): ?>
        <div><?= htmlspecialchars($row['Dr_id']) ?></div>
    <?php endforeach; ?>
<?php else: ?>
    <div>No doctors found.</div>
<?php endif; ?>

<div class="font-bold text-md text-[#042955]">Title</div>
<?php if (!empty($doctors)): ?>
    <?php foreach ($doctors as $row): ?>
        <div><?= htmlspecialchars($row['title']) ?></div>
    <?php endforeach; ?>
<?php else: ?>
    <div>No doctors found.</div>
<?php endif; ?>

<div class="font-bold text-md text-[#042955]">STATUS</div>
<?php if (!empty($doctors)): ?>
    <?php foreach ($doctors as $row): ?>
        <div><?= htmlspecialchars($row['statues']) ?></div>
    <?php endforeach; ?>
<?php else: ?>
    <div>No doctors found.</div>
<?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Student Table -->
            <div class="bg-white rounded shadow overflow-x-auto">
                <table class="w-full text-sm text-center">
                    <thead class="bg-gray-50  text-md font-semibold text-[#042955]">
                        <tr>
                            <th class="px-4 py-2">STUDENT NAME</th>
                            <th>COURSE 1</th>
                            <th>COURSE 2</th>
                            <th>COURSE 3</th>
                            <th>COURSE 4</th>
                            <th>COURSE 5</th>
                            <th>COURSE 6</th>
                            <th>COURSE 7</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-t hover:bg-blue-50 text-gray-500">
                            <td class="py-2">Micheal</td>
                            <td class="text-green-500">✔</td>
                            <td></td>
                            <td class="text-green-500">✔</td>
                            <td class="text-red-500">✖</td>
                            <td></td>
                            <td class="text-red-500">✖</td>
                            <td class="text-green-500">✔</td>
                        </tr>
                        <tr class="hover:bg-blue-50 border-t text-gray-500">
                            <td class="py-2">Michelle</td>
                            <td></td>
                            <td class="text-green-500">✔</td>
                            <td></td>
                            <td class="text-green-500">✔</td>
                            <td class="text-green-500">✔</td>
                            <td class="text-green-500">✔</td>
                            <td></td>
                        </tr>
                        <tr class="border-t hover:bg-blue-50 text-gray-500">
                            <td class="py-2">Micheal</td>
                            <td class="text-green-500">✔</td>
                            <td></td>
                            <td></td>
                            <td class="text-red-500">✖</td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <!-- Add more rows as needed -->
                    </tbody>
                </table>
            </div>
        </div>


        <!-- Footer -->
        <div class="text-xl font-bold text-[#042955] text-center">
            <p class="pt-5">© AEA 2025</p>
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