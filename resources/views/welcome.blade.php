<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskMaster - Master Your Workflow</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="font-sans antialiased text-gray-800 bg-white">

    <header class="sticky top-0 z-50 bg-white shadow-md">
        <nav class="container mx-auto px-6 py-3 flex justify-between items-center">
            <a href="#" class="text-2xl font-bold text-indigo-600">TaskMaster</a>
            <div class="hidden md:flex space-x-6">
                <a href="#features" class="text-gray-600 hover:text-indigo-600 transition">Features</a>
                <a href="#pricing" class="text-gray-600 hover:text-indigo-600 transition">Pricing</a>
                <a href="#contact" class="text-gray-600 hover:text-indigo-600 transition">Contact</a>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('login') }}" class="text-gray-600 hover:text-indigo-600 hidden sm:inline">Log In</a>
                <a href="{{ route('register') }}" class="px-4 py-2 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 transition duration-300">Sign Up Free</a>
            </div>
            <button class="md:hidden text-gray-600 hover:text-indigo-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
        </nav>
    </header>

    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-6 flex flex-col md:flex-row items-center">
            <div class="md:w-1/2 md:pr-10">
                <h1 class="text-5xl lg:text-6xl font-extrabold leading-tight text-gray-900 mb-4">
                    Master Your Workflow, <span class="text-indigo-600">Achieve More.</span>
                </h1>
                <p class="text-xl text-gray-600 mb-8">
                    TaskMaster is the all-in-one task management app designed for teams and individuals to stay organized, collaborate effectively, and hit every deadline.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="px-8 py-3 bg-indigo-600 text-white text-lg font-semibold rounded-xl shadow-lg hover:bg-indigo-700 transition duration-300">
                        Start Your Free Trial
                    </a>
                    <a href="#features" class="px-8 py-3 text-indigo-600 text-lg font-semibold border border-indigo-600 rounded-xl hover:bg-indigo-50 transition duration-300">
                        Watch Demo
                    </a>
                </div>
            </div>
            <div class="md:w-1/2 mt-10 md:mt-0">
                <div class="bg-gray-200 p-8 rounded-xl shadow-2xl">
                    <p class="text-center text-gray-500">
                        
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="py-20">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-4xl font-bold mb-4 text-indigo-600">Simple, Powerful Features</h2>
            <p class="text-xl text-gray-500 mb-12">Everything you need to stop planning and start executing.</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="p-6 bg-white rounded-lg shadow-lg hover:shadow-xl transition duration-300">
                    <div class="text-indigo-500 mb-4 inline-block p-3 rounded-full bg-indigo-50">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Kanban Boards</h3>
                    <p class="text-gray-600">Visually manage your tasks with drag-and-drop ease. See progress instantly.</p>
                </div>
                
                <div class="p-6 bg-white rounded-lg shadow-lg hover:shadow-xl transition duration-300">
                    <div class="text-indigo-500 mb-4 inline-block p-3 rounded-full bg-indigo-50">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Time Tracking</h3>
                    <p class="text-gray-600">Log time spent on tasks directly within the app for accurate reporting and billing.</p>
                </div>

                <div class="p-6 bg-white rounded-lg shadow-lg hover:shadow-xl transition duration-300">
                    <div class="text-indigo-500 mb-4 inline-block p-3 rounded-full bg-indigo-50">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Team Collaboration</h3>
                    <p class="text-gray-600">Assign tasks, share files, and discuss progress in real-time comments.</p>
                </div>
            </div>
        </div>
    </section>
    
    <section class="py-16 bg-indigo-600">
        <div class="container mx-auto px-6 text-center">
            <p class="text-3xl italic text-white mb-6 leading-relaxed">
                "Since switching to TaskMaster, our project completion rate has increased by 40%. It's the only tool that truly simplifies complex projects."
            </p>
            <p class="text-lg font-semibold text-indigo-200">- Sarah Chen, CTO at Innovatech Solutions</p>
        </div>
    </section>

    <section id="pricing" class="py-20 bg-gray-50">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-4xl font-bold mb-4 text-gray-900">Ready to Get Started?</h2>
            <p class="text-xl text-gray-600 mb-12">Simple, transparent pricing. No credit card required for your 14-day trial.</p>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 max-w-5xl mx-auto">
                
                <div class="p-10 bg-white rounded-xl shadow-lg border border-gray-200">
                    <h3 class="text-2xl font-bold mb-2">Basic</h3>
                    <p class="text-indigo-600 text-4xl font-extrabold mb-4">Free</p>
                    <p class="text-sm text-gray-500 mb-6">For individuals and small teams starting out.</p>
                    <ul class="text-left space-y-3 mb-8 text-gray-600">
                        <li class="flex items-center"><svg class="w-5 h-5 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 14.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>Up to 5 Users</li>
                        <li class="flex items-center"><svg class="w-5 h-5 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 14.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>Unlimited Tasks</li>
                        <li class="flex items-center"><svg class="w-5 h-5 mr-2 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>No Time Tracking</li>
                    </ul>
                    <a href="#" class="block w-full px-6 py-3 border border-indigo-600 text-indigo-600 font-semibold rounded-lg hover:bg-indigo-50 transition duration-300">Choose Plan</a>
                </div>

                <div class="p-10 bg-indigo-600 rounded-xl shadow-2xl scale-105">
                    <h3 class="text-2xl font-bold mb-2 text-white">Pro</h3>
                    <p class="text-white text-4xl font-extrabold mb-4">$10<span class="text-xl font-normal">/user/mo</span></p>
                    <p class="text-indigo-200 text-sm mb-6">Best for growing teams and serious project managers.</p>
                    <ul class="text-left space-y-3 mb-8 text-white">
                        <li class="flex items-center"><svg class="w-5 h-5 mr-2 text-green-200" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 14.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>Unlimited Users</li>
                        <li class="flex items-center"><svg class="w-5 h-5 mr-2 text-green-200" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 14.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>Time Tracking & Reports</li>
                        <li class="flex items-center"><svg class="w-5 h-5 mr-2 text-green-200" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 14.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>Priority Support</li>
                    </ul>
                    <a href="#" class="block w-full px-6 py-3 bg-white text-indigo-600 font-bold rounded-lg hover:bg-gray-100 transition duration-300">Start 14-Day Free Trial</a>
                </div>

                <div class="p-10 bg-white rounded-xl shadow-lg border border-gray-200">
                    <h3 class="text-2xl font-bold mb-2">Enterprise</h3>
                    <p class="text-indigo-600 text-4xl font-extrabold mb-4">Custom</p>
                    <p class="text-sm text-gray-500 mb-6">For large organizations requiring custom security and features.</p>
                    <ul class="text-left space-y-3 mb-8 text-gray-600">
                        <li class="flex items-center"><svg class="w-5 h-5 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 14.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>Dedicated Account Manager</li>
                        <li class="flex items-center"><svg class="w-5 h-5 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 14.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>SAML/SSO Integration</li>
                        <li class="flex items-center"><svg class="w-5 h-5 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 14.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>On-Premise Option</li>
                    </ul>
                    <a href="#" class="block w-full px-6 py-3 border border-indigo-600 text-indigo-600 font-semibold rounded-lg hover:bg-indigo-50 transition duration-300">Contact Sales</a>
                </div>

            </div>
        </div>
    </section>

    <footer id="contact" class="bg-gray-800 py-12">
        <div class="container mx-auto px-6 text-center text-gray-400">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-8 text-left">
                <div>
                    <h5 class="text-white font-bold mb-3">Product</h5>
                    <ul class="space-y-2">
                        <li><a href="#features" class="hover:text-indigo-400">Features</a></li>
                        <li><a href="#pricing" class="hover:text-indigo-400">Pricing</a></li>
                        <li><a href="#" class="hover:text-indigo-400">Integrations</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="text-white font-bold mb-3">Company</h5>
                    <ul class="space-y-2">
                        <li><a href="#" class="hover:text-indigo-400">About Us</a></li>
                        <li><a href="#" class="hover:text-indigo-400">Careers</a></li>
                        <li><a href="#" class="hover:text-indigo-400">Press</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="text-white font-bold mb-3">Resources</h5>
                    <ul class="space-y-2">
                        <li><a href="#" class="hover:text-indigo-400">Support</a></li>
                        <li><a href="#" class="hover:text-indigo-400">Blog</a></li>
                        <li><a href="#" class="hover:text-indigo-400">Tutorials</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="text-white font-bold mb-3">Legal</h5>
                    <ul class="space-y-2">
                        <li><a href="#" class="hover:text-indigo-400">Terms of Service</a></li>
                        <li><a href="#" class="hover:text-indigo-400">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="pt-8 border-t border-gray-700">
                <p>&copy; 2025 TaskMaster. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>