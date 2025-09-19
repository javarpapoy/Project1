<header class="z-10 py-4 bg-gray-800 shadow-md" x-data="data()">
    <div class="container flex items-center justify-between h-full px-6 mx-auto text-yellow-300">
        <!-- Mobile hamburger -->
        <button class="p-1 mr-5 -ml-1 rounded-md md:hidden focus:outline-none focus:shadow-outline-yellow" aria-label="Menu">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Search input -->
        <div class="flex justify-center flex-1 lg:mr-32">
            <!-- You can add a search bar here if needed -->
        </div>

        <ul class="flex items-center flex-shrink-0 space-x-6">
            <!-- Profile dropdown -->
            <li class="relative">
                <button class="align-middle rounded-full focus:shadow-outline-yellow focus:outline-none" @click="toggleProfileMenu" @keydown.escape="closeProfileMenu" aria-label="Account" aria-haspopup="true">
                    <span class="mr-2"><?php echo $_SESSION['uname']; ?></span>
                    <i class="fas fa-user-circle fa-2x"></i>
                </button>
                <template x-if="isProfileMenuOpen">
                    <ul x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click.away="closeProfileMenu" @keydown.escape="closeProfileMenu" class="absolute right-0 w-56 p-2 mt-2 space-y-2 text-gray-300 bg-gray-700 border border-gray-600 rounded-md shadow-lg" aria-label="submenu">
                        <li class="flex">
                            <a class="inline-flex items-center w-full px-2 py-1 text-sm font-semibold transition-colors duration-150 rounded-md hover:bg-gray-800 hover:text-gray-200" href="profile.php">
                                <i class="fas fa-user-cog w-5 mr-2"></i>
                                <span>Profile</span>
                            </a>
                        </li>
                        <li class="flex">
                            <a class="inline-flex items-center w-full px-2 py-1 text-sm font-semibold transition-colors duration-150 rounded-md hover:bg-gray-800 hover:text-gray-200" href="change-password.php">
                                <i class="fas fa-key w-5 mr-2"></i>
                                <span>Change Password</span>
                            </a>
                        </li>
                        <li class="flex">
                            <a class="inline-flex items-center w-full px-2 py-1 text-sm font-semibold transition-colors duration-150 rounded-md hover:bg-gray-800 hover:text-gray-200" href="logout.php">
                                <i class="fas fa-sign-out-alt w-5 mr-2"></i>
                                <span>Log out</span>
                            </a>
                        </li>
                    </ul>
                </template>
            </li>
        </ul>
    </div>
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>
    <script>
        function data() {
            return {
                isProfileMenuOpen: false,
                toggleProfileMenu() {
                    this.isProfileMenuOpen = !this.isProfileMenuOpen
                },
                closeProfileMenu() {
                    this.isProfileMenuOpen = false
                },
            }
        }
    </script>
</header>

