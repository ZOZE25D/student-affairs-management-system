<?php
include("connection.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Page</title>
  <!-- Material Icons -->
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <!-- Alpine.js for interactivity -->
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <style>
    .profile-icon {
      box-shadow: 0 0 0 4px white;
    }
    </style>
    <link href="./output.css" rel="stylesheet">
</head>
<body>
  <div class="relative">
    <section class="w-full  h-screen flex justify-center items-center bg-cover bg-center bg-no-repeat" 
             >
      
      <div class="shadow-2xl aea-form p-5 flex flex-col items-center justify-center bg-cover bg-center bg-no-repeat"
           >
        
        <div class="mx-auto my-10">
          <h1 class="text-orange-500 text-3xl font-extrabold mb-5">AEA</h1>
        </div>
        
        <div class="w-full relative mb-24 mx-10 p-6 bg-white border border-gray-200 rounded-sm shadow dark:bg-gray-800 dark:border-gray-700">
          
          <!-- Profile Icon -->
          <div class="profileIcon absolute top-[-40px] translate-x-24 w-[70px] h-[70px] bg-[#1C3D50] rounded-full flex items-center justify-center">
            <div class="bg-[#1C3D50] w-[60px] h-[60px] rounded-full relative profile-icon flex items-center justify-center">
              <span class="material-icons text-white text-4xl mt-1">person</span>
            </div>
          </div>
          
          <!-- Login Form -->
        <div id=form>
           <form action="home.php" method="post">
           <form x-data="{ email: '', password: '', showPassword: false, isValid: false }" 
                @submit.prevent="if(isValid) { /* Handle login */ }" 
                class="m-5">
            
            <!-- Email Field -->
            <div class="relative z-0 mt-3">
              <input id="user" name="user" x-model="email" 
                     type="email" 
                     id="email" 
                     name="email" 
                     class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer" 
                     placeholder=" " 
               required >
              <label for="email" class="absolute flex items-center text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 peer-focus:text-blue-600 peer-focus:dark:text-blue-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto">
                <span class="material-icons text-lg mx-1">perm_identity</span>
                <p>Email</p>
              </label>
            </div>
            
            <!-- Password Field -->
            <div class="relative z-0 mt-3">
              <input  id="pass" name="pass" x-model="password" 
                     :type="showPassword ? 'text' : 'password'" 
                     id="password" 
                     name="password" 
                     class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer" 
                     placeholder=" " 
                     required>
              <label for="password" class="absolute flex items-center text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 peer-focus:text-blue-600 peer-focus:dark:text-blue-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto">
                <span class="material-icons text-lg mx-1">lock</span>
                <p>Password</p>
              </label>
              <span class="absolute end-0 top-3 cursor-pointer text-gray-500" @click="showPassword = !showPassword">
                <span class="material-icons" x-text="showPassword ? 'visibility_off' : 'visibility'"></span>
              </span>
            </div>
            
            <!-- Forgot Password -->
            <div class="text-end py-2">
              <span class="text-md text-gray-400 cursor-pointer">Forgot Password ?</span>
            </div>
            
            <!-- Submit Button -->
            <button id="btn"  name="submit" type="submit" 
                    x-bind:disabled="!email || !password" 
                    class="w-full mt-5 text-white bg-gradient-to-r from-orange-500 via-orange-600 to-orange-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-orange-300 dark:focus:ring-orange-800 shadow-lg shadow-orange-500/50 dark:shadow-lg dark:shadow-orange-800/80 font-medium rounded-sm text-sm px-5 py-2.5 text-center disabled:opacity-50 disabled:cursor-not-allowed">
              SignIn
            </button>
          </form>
         </form>
        </div>
        </div>
      </div>
    </section>
  </div>
</body>
</html>