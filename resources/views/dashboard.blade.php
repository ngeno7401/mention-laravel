<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #4facfe 75%, #00f2fe 100%); min-height: 100vh;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Message with Animation -->
            <div class="overflow-hidden shadow-lg sm:rounded-xl mb-6 transform hover:scale-[1.02] transition-all duration-300" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); box-shadow: 0 20px 60px rgba(102, 126, 234, 0.4);">
                <div class="p-6 relative overflow-hidden" style="color: white;">
                    <div class="absolute top-0 right-0 w-64 h-64 rounded-full -mr-32 -mt-32" style="background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px);"></div>
                    <h3 class="text-2xl font-bold mb-2 relative z-10" style="color: white; text-shadow: 2px 2px 4px rgba(0,0,0,0.2);">Welcome back, {{ Auth::user()->name }}! 👋</h3>
                    <p class="relative z-10" style="color: rgba(255, 255, 255, 0.9);">Here's what's happening in your school today.</p>
                    <div class="mt-4 flex items-center space-x-2 relative z-10">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium" style="background: rgba(16, 185, 129, 0.2); color: #10b981; backdrop-filter: blur(10px); border: 1px solid rgba(16, 185, 129, 0.3);">
                            <span class="w-2 h-2 rounded-full mr-2 animate-pulse" style="background: #10b981; box-shadow: 0 0 10px #10b981;"></span>
                            System Healthy
                        </span>
                        <span class="text-sm" id="current-time" style="color: rgba(255, 255, 255, 0.8);"></span>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards with Counters -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <!-- Total Students -->
                <div class="overflow-hidden shadow-lg sm:rounded-xl transform hover:scale-105 transition-all duration-300 hover:shadow-2xl group" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); box-shadow: 0 10px 40px rgba(102, 126, 234, 0.4);">
                    <div class="p-6 relative overflow-hidden">
                        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.2) 100%);"></div>
                        <div class="flex items-center relative z-10">
                            <div class="flex-shrink-0 rounded-xl p-3 shadow-lg transform group-hover:rotate-6 transition-transform duration-300" style="background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px);">
                                <svg class="h-6 w-6" style="color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium" style="color: rgba(255, 255, 255, 0.8);">Total Students</p>
                                <p class="text-2xl font-semibold counter" data-target="1234" style="color: white;">0</p>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center text-sm">
                            <span class="font-medium" style="color: #10b981;">↑ 12%</span>
                            <span class="ml-2" style="color: rgba(255, 255, 255, 0.7);">vs last month</span>
                        </div>
                    </div>
                </div>

                <!-- Total Teachers -->
                <div class="overflow-hidden shadow-lg sm:rounded-xl transform hover:scale-105 transition-all duration-300 hover:shadow-2xl group" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); box-shadow: 0 10px 40px rgba(240, 147, 251, 0.4);">
                    <div class="p-6 relative overflow-hidden">
                        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.2) 100%);"></div>
                        <div class="flex items-center relative z-10">
                            <div class="flex-shrink-0 rounded-xl p-3 shadow-lg transform group-hover:rotate-6 transition-transform duration-300" style="background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px);">
                                <svg class="h-6 w-6" style="color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium" style="color: rgba(255, 255, 255, 0.8);">Total Teachers</p>
                                <p class="text-2xl font-semibold counter" data-target="87" style="color: white;">0</p>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center text-sm">
                            <span class="font-medium" style="color: #10b981;">↑ 3%</span>
                            <span class="ml-2" style="color: rgba(255, 255, 255, 0.7);">vs last month</span>
                        </div>
                    </div>
                </div>

                <!-- Total Classes -->
                <div class="overflow-hidden shadow-lg sm:rounded-xl transform hover:scale-105 transition-all duration-300 hover:shadow-2xl group" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); box-shadow: 0 10px 40px rgba(79, 172, 254, 0.4);">
                    <div class="p-6 relative overflow-hidden">
                        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.2) 100%);"></div>
                        <div class="flex items-center relative z-10">
                            <div class="flex-shrink-0 rounded-xl p-3 shadow-lg transform group-hover:rotate-6 transition-transform duration-300" style="background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px);">
                                <svg class="h-6 w-6" style="color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium" style="color: rgba(255, 255, 255, 0.8);">Total Classes</p>
                                <p class="text-2xl font-semibold counter" data-target="42" style="color: white;">0</p>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center text-sm">
                            <span class="font-medium" style="color: #3b82f6;">→ 0%</span>
                            <span class="ml-2" style="color: rgba(255, 255, 255, 0.7);">vs last month</span>
                        </div>
                    </div>
                </div>

                <!-- Attendance Rate -->
                <div class="overflow-hidden shadow-lg sm:rounded-xl transform hover:scale-105 transition-all duration-300 hover:shadow-2xl group" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); box-shadow: 0 10px 40px rgba(250, 112, 154, 0.4);">
                    <div class="p-6 relative overflow-hidden">
                        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.2) 100%);"></div>
                        <div class="flex items-center relative z-10">
                            <div class="flex-shrink-0 rounded-xl p-3 shadow-lg transform group-hover:rotate-6 transition-transform duration-300" style="background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px);">
                                <svg class="h-6 w-6" style="color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium" style="color: rgba(255, 255, 255, 0.8);">Attendance Rate</p>
                                <p class="text-2xl font-semibold" style="color: white;"><span class="counter" data-target="94">0</span>.<span class="counter" data-target="5">0</span>%</p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="w-full rounded-full h-2" style="background: rgba(255, 255, 255, 0.3);">
                                <div class="attendance-bar h-2 rounded-full" style="width: 0%; background: linear-gradient(90deg, #fff 0%, rgba(255,255,255,0.8) 100%); box-shadow: 0 2px 10px rgba(255,255,255,0.5);"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Two Column Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Activities -->
                <div class="overflow-hidden shadow-lg sm:rounded-xl" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); box-shadow: 0 10px 40px rgba(168, 237, 234, 0.3);">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold" style="color: #1f2937; text-shadow: 1px 1px 2px rgba(255,255,255,0.5);">Recent Activities</h3>
                            <button class="text-sm font-medium transition-colors" style="color: #667eea; font-weight: 600;">View All</button>
                        </div>
                        <div class="space-y-4" id="activities-container">
                            <div class="flex items-start activity-item opacity-0 transform translate-x-4" style="animation-delay: 0ms; background: rgba(255, 255, 255, 0.5); padding: 12px; border-radius: 12px; backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.6);">
                                <div class="flex-shrink-0">
                                    <div class="h-10 w-10 rounded-full flex items-center justify-center shadow-md" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                        <span class="text-xs font-bold" style="color: white;">JS</span>
                                    </div>
                                </div>
                                <div class="ml-4 flex-1">
                                    <p class="text-sm font-medium" style="color: #1f2937;">John Smith submitted assignment for Math 101</p>
                                    <p class="text-xs mt-1" style="color: #6b7280;">2 hours ago</p>
                                </div>
                            </div>

                            <div class="flex items-start activity-item opacity-0 transform translate-x-4" style="animation-delay: 100ms; background: rgba(255, 255, 255, 0.5); padding: 12px; border-radius: 12px; backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.6);">
                                <div class="flex-shrink-0">
                                    <div class="h-10 w-10 rounded-full flex items-center justify-center shadow-md" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                                        <span class="text-xs font-bold" style="color: white;">MJ</span>
                                    </div>
                                </div>
                                <div class="ml-4 flex-1">
                                    <p class="text-sm font-medium" style="color: #1f2937;">Ms. Johnson created a new quiz for English</p>
                                    <p class="text-xs mt-1" style="color: #6b7280;">4 hours ago</p>
                                </div>
                            </div>

                            <div class="flex items-start activity-item opacity-0 transform translate-x-4" style="animation-delay: 200ms; background: rgba(255, 255, 255, 0.5); padding: 12px; border-radius: 12px; backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.6);">
                                <div class="flex-shrink-0">
                                    <div class="h-10 w-10 rounded-full flex items-center justify-center shadow-md" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                                        <span class="text-xs font-bold" style="color: white;">AD</span>
                                    </div>
                                </div>
                                <div class="ml-4 flex-1">
                                    <p class="text-sm font-medium" style="color: #1f2937;">Admin updated the school calendar</p>
                                    <p class="text-xs mt-1" style="color: #6b7280;">Yesterday</p>
                                </div>
                            </div>

                            <div class="flex items-start activity-item opacity-0 transform translate-x-4" style="animation-delay: 300ms; background: rgba(255, 255, 255, 0.5); padding: 12px; border-radius: 12px; backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.6);">
                                <div class="flex-shrink-0">
                                    <div class="h-10 w-10 rounded-full flex items-center justify-center shadow-md" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                                        <span class="text-xs font-bold" style="color: white;">EM</span>
                                    </div>
                                </div>
                                <div class="ml-4 flex-1">
                                    <p class="text-sm font-medium" style="color: #1f2937;">Emma Martinez enrolled in Physics 202</p>
                                    <p class="text-xs mt-1" style="color: #6b7280;">2 days ago</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Events -->
                <div class="overflow-hidden shadow-lg sm:rounded-xl" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); box-shadow: 0 10px 40px rgba(255, 236, 210, 0.3);">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold" style="color: #1f2937; text-shadow: 1px 1px 2px rgba(255,255,255,0.5);">Upcoming Events</h3>
                            <button class="text-sm font-medium transition-colors" style="color: #f5576c; font-weight: 600;">View Calendar</button>
                        </div>
                        <div class="space-y-4">
                            <div class="pl-4 py-3 rounded-r-lg transform hover:scale-105 transition-all duration-200 hover:shadow-md cursor-pointer" style="border-left: 4px solid #667eea; background: linear-gradient(135deg, rgba(102, 126, 234, 0.2) 0%, rgba(102, 126, 234, 0.1) 100%); backdrop-filter: blur(10px);">
                                <p class="text-sm font-semibold" style="color: #1f2937;">Parent-Teacher Meeting</p>
                                <p class="text-xs mt-1" style="color: #4b5563;">December 20, 2025 • 2:00 PM</p>
                                <p class="text-xs mt-1" style="color: #6b7280;">📍 Main Auditorium</p>
                            </div>

                            <div class="pl-4 py-3 rounded-r-lg transform hover:scale-105 transition-all duration-200 hover:shadow-md cursor-pointer" style="border-left: 4px solid #10b981; background: linear-gradient(135deg, rgba(16, 185, 129, 0.2) 0%, rgba(16, 185, 129, 0.1) 100%); backdrop-filter: blur(10px);">
                                <p class="text-sm font-semibold" style="color: #1f2937;">Science Fair</p>
                                <p class="text-xs mt-1" style="color: #4b5563;">December 22, 2025 • 9:00 AM</p>
                                <p class="text-xs mt-1" style="color: #6b7280;">📍 School Gymnasium</p>
                            </div>

                            <div class="pl-4 py-3 rounded-r-lg transform hover:scale-105 transition-all duration-200 hover:shadow-md cursor-pointer" style="border-left: 4px solid #f59e0b; background: linear-gradient(135deg, rgba(245, 158, 11, 0.2) 0%, rgba(245, 158, 11, 0.1) 100%); backdrop-filter: blur(10px);">
                                <p class="text-sm font-semibold" style="color: #1f2937;">Winter Break Starts</p>
                                <p class="text-xs mt-1" style="color: #4b5563;">December 23, 2025</p>
                                <p class="text-xs mt-1" style="color: #6b7280;">🏖️ School Closure</p>
                            </div>

                            <div class="pl-4 py-3 rounded-r-lg transform hover:scale-105 transition-all duration-200 hover:shadow-md cursor-pointer" style="border-left: 4px solid #8b5cf6; background: linear-gradient(135deg, rgba(139, 92, 246, 0.2) 0%, rgba(139, 92, 246, 0.1) 100%); backdrop-filter: blur(10px);">
                                <p class="text-sm font-semibold" style="color: #1f2937;">New Semester Registration</p>
                                <p class="text-xs mt-1" style="color: #4b5563;">January 2, 2026 • 8:00 AM</p>
                                <p class="text-xs mt-1" style="color: #6b7280;">💻 Online Registration</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="overflow-hidden shadow-lg sm:rounded-xl mt-6" style="background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 50%, #fdfbfb 100%); box-shadow: 0 10px 40px rgba(255, 154, 158, 0.3);">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4" style="color: #1f2937; text-shadow: 1px 1px 2px rgba(255,255,255,0.5);">Quick Actions</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4">
                        <a href="{{ route('students.create') }}" class="flex flex-col items-center p-6 rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-lg group" style="background: rgba(255, 255, 255, 0.5); border: 2px solid rgba(102, 126, 234, 0.3); backdrop-filter: blur(10px);">
                            <div class="p-3 rounded-xl transition-colors duration-300 mb-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);">
                                <svg class="h-8 w-8 transition-colors duration-300" style="color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                                </svg>
                            </div>
                            <span class="text-sm font-semibold transition-colors duration-300" style="color: #1f2937;">Add Student</span>
                        </a>

                        <a href="{{ route('students.index') }}" class="flex flex-col items-center p-6 rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-lg group" style="background: rgba(255, 255, 255, 0.5); border: 2px solid rgba(240, 147, 251, 0.3); backdrop-filter: blur(10px);">
                            <div class="p-3 rounded-xl transition-colors duration-300 mb-3" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); box-shadow: 0 4px 15px rgba(240, 147, 251, 0.4);">
                                <svg class="h-8 w-8 transition-colors duration-300" style="color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <span class="text-sm font-semibold transition-colors duration-300" style="color: #1f2937;">View Students</span>
                        </a>

                        <a href="#" class="flex flex-col items-center p-6 rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-lg group" style="background: rgba(255, 255, 255, 0.5); border: 2px solid rgba(79, 172, 254, 0.3); backdrop-filter: blur(10px);">
                            <div class="p-3 rounded-xl transition-colors duration-300 mb-3" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); box-shadow: 0 4px 15px rgba(79, 172, 254, 0.4);">
                                <svg class="h-8 w-8 transition-colors duration-300" style="color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                            </div>
                            <span class="text-sm font-semibold transition-colors duration-300" style="color: #1f2937;">Create Class</span>
                        </a>

                        <a href="#" class="flex flex-col items-center p-6 rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-lg group" style="background: rgba(255, 255, 255, 0.5); border: 2px solid rgba(250, 112, 154, 0.3); backdrop-filter: blur(10px);">
                            <div class="p-3 rounded-xl transition-colors duration-300 mb-3" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); box-shadow: 0 4px 15px rgba(250, 112, 154, 0.4);">
                                <svg class="h-8 w-8 transition-colors duration-300" style="color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </div>
                            <span class="text-sm font-semibold transition-colors duration-300" style="color: #1f2937;">Take Attendance</span>
                        </a>

                        <a href="#" class="flex flex-col items-center p-6 rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-lg group" style="background: rgba(255, 255, 255, 0.5); border: 2px solid rgba(139, 92, 246, 0.3); backdrop-filter: blur(10px);">
                            <div class="p-3 rounded-xl transition-colors duration-300 mb-3" style="background: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%); box-shadow: 0 4px 15px rgba(139, 92, 246, 0.4);">
                                <svg class="h-8 w-8 transition-colors duration-300" style="color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <span class="text-sm font-semibold transition-colors duration-300" style="color: #1f2937;">Generate Report</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .activity-item {
            animation: slideInRight 0.5s ease-out forwards;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.5;
            }
        }

        /* Ripple effect */
        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.6);
            transform: scale(0);
            animation: ripple-animation 0.6s ease-out;
            pointer-events: none;
        }

        @keyframes ripple-animation {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        /* Additional gradient animations */
        @keyframes gradient-shift {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }

        .animate-gradient {
            background-size: 200% 200%;
            animation: gradient-shift 15s ease infinite;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Counter Animation
            function animateCounter(element) {
                const target = parseInt(element.getAttribute('data-target'));
                const duration = 2000;
                const step = target / (duration / 16);
                let current = 0;

                const timer = setInterval(() => {
                    current += step;
                    if (current >= target) {
                        element.textContent = target;
                        clearInterval(timer);
                    } else {
                        element.textContent = Math.floor(current);
                    }
                }, 16);
            }

            // Animate all counters
            document.querySelectorAll('.counter').forEach(counter => {
                animateCounter(counter);
            });

            // Animate attendance bar
            setTimeout(() => {
                const bar = document.querySelector('.attendance-bar');
                if (bar) {
                    bar.style.transition = 'width 2s ease-out';
                    bar.style.width = '94.5%';
                }
            }, 500);

            // Update current time
            function updateTime() {
                const now = new Date();
                const timeString = now.toLocaleTimeString('en-US', { 
                    hour: '2-digit', 
                    minute: '2-digit'
                });
                const timeElement = document.getElementById('current-time');
                if (timeElement) {
                    timeElement.textContent = timeString;
                }
            }
            updateTime();
            setInterval(updateTime, 60000);

            // Add ripple effect to quick action buttons
            document.querySelectorAll('a[href]').forEach(link => {
                link.addEventListener('click', function(e) {
                    const ripple = document.createElement('span');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;

                    ripple.style.width = ripple.style.height = size + 'px';
                    ripple.style.left = x + 'px';
                    ripple.style.top = y + 'px';
                    ripple.classList.add('ripple');

                    this.appendChild(ripple);

                    setTimeout(() => ripple.remove(), 600);
                });
            });
        });
    </script>
</x-app-layout>