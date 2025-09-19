<aside class="z-20 hidden w-64 overflow-y-auto bg-gray-800 md:block flex-shrink-0">
    <div class="py-4 text-gray-400">
        <a class="ml-6 text-lg font-bold text-gray-200" href="dashboard.php">
            Bali Storage 24 Hours
        </a>
        <ul class="mt-6">
            <li class="relative px-6 py-3">
                <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-200" href="dashboard.php">
                    <i class="fas fa-tachometer-alt w-5 h-5"></i>
                    <span class="ml-4">Dashboard</span>
                </a>
            </li>
        </ul>
        <ul>
            <!-- Bookings Menu -->
            <!-- 
            <li class="relative px-6 py-3" x-data="{ open: false }">
                <button class="inline-flex items-center justify-between w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-200" @click="open = !open" aria-haspopup="true">
                    <span class="inline-flex items-center">
                        <i class="fas fa-book w-5 h-5"></i>
                        <span class="ml-4">Bookings</span>
                    </span>
                    <svg class="w-4 h-4" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                </button>
                <template x-if="open">
                    <ul x-transition:enter="transition-all ease-in-out duration-300" 
                        x-transition:enter-start="opacity-25 max-h-0" 
                        x-transition:enter-end="opacity-100 max-h-xl" 
                        x-transition:leave="transition-all ease-in-out duration-300" 
                        x-transition:leave-start="opacity-100 max-h-xl" 
                        x-transition:leave-end="opacity-0 max-h-0" 
                        class="p-2 mt-2 space-y-2 overflow-hidden text-sm font-medium text-gray-400 rounded-md shadow-inner bg-gray-900" 
                        aria-label="submenu">
                        <li class="px-2 py-1 transition-colors duration-150 hover:text-gray-200">
                            <a class="w-full" href="all-booking.php">All Bookings</a>
                        </li>
                        <li class="px-2 py-1 transition-colors duration-150 hover:text-gray-200">
                            <a class="w-full" href="new-bookigs.php">New Bookings</a>
                        </li>
                        <li class="px-2 py-1 transition-colors duration-150 hover:text-gray-200">
                            <a class="w-full" href="accepted-bookings.php">Accepted Bookings</a>
                        </li>
                        <li class="px-2 py-1 transition-colors duration-150 hover:text-gray-200">
                            <a class="w-full" href="rejected-bookings.php">Rejected Bookings</a>
                        </li>
                    </ul>
                </template>
            </li>
             -->
             
            <!-- Testimonials Menu -->
            <li class="relative px-6 py-3" x-data="{ open: false }">
                <button class="inline-flex items-center justify-between w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-200" @click="open = !open" aria-haspopup="true">
                    <span class="inline-flex items-center">
                        <i class="fas fa-comment-alt w-5 h-5"></i>
                        <span class="ml-4">Testimonials</span>
                    </span>
                    <svg class="w-4 h-4" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                </button>
                <template x-if="open">
                    <ul x-transition:enter="transition-all ease-in-out duration-300" 
                        x-transition:enter-start="opacity-25 max-h-0" 
                        x-transition:enter-end="opacity-100 max-h-xl" 
                        x-transition:leave="transition-all ease-in-out duration-300" 
                        x-transition:leave-start="opacity-100 max-h-xl" 
                        x-transition:leave-end="opacity-0 max-h-0" 
                        class="p-2 mt-2 space-y-2 overflow-hidden text-sm font-medium text-gray-400 rounded-md shadow-inner bg-gray-900" 
                        aria-label="submenu">
                        <li class="px-2 py-1 transition-colors duration-150 hover:text-gray-200">
                            <a class="w-full" href="add-testimonial.php">Add Testimonial</a>
                        </li>
                        <li class="px-2 py-1 transition-colors duration-150 hover:text-gray-200">
                            <a class="w-full" href="manage-testimonials.php">Manage Testimonials</a>
                        </li>
                    </ul>
                </template>
            </li>
        </ul>
    </div>
</aside>

