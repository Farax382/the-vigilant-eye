<x-app-layout>

    <x-slot name="header">
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-900 min-h-screen">

        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-4 gap-6 px-6">

            <!-- LEFT PANEL -->
            <div class="col-span-1 space-y-6">

                <!-- USER INFO -->
                <div class="bg-gray-800 p-6 rounded-xl shadow-lg border border-gray-700">
                    <h3 class="text-xl font-bold text-blue-400 mb-4">Your Info</h3>

                    <p class="text-gray-300"><strong>Name:</strong> {{ Auth::user()->name }}</p>
                    <p class="text-gray-300"><strong>Email:</strong> {{ Auth::user()->email }}</p>
                </div>

                <!-- PERSON MANAGEMENT -->
                <div class="bg-gray-800 p-6 rounded-xl shadow-lg border border-gray-700">
                    <h3 class="text-xl font-bold text-green-400 mb-4">Person Management</h3>

                    <div class="space-y-3">
                        <a href="{{ route('persons.index') }}"
                           class="block w-full text-center py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold">
                            View Persons
                        </a>

                        <a href="{{ route('persons.create') }}"
                           class="block w-full text-center py-2 rounded-lg bg-green-600 hover:bg-green-700 text-white font-semibold">
                            Add Person
                        </a>
                    </div>
                </div>

                <!-- SYSTEM LOGS -->
                <div class="bg-gray-800 p-6 rounded-xl shadow-lg border border-gray-700">
                    <h3 class="text-xl font-bold text-yellow-300 mb-4">System Logs</h3>
                    <p class="text-gray-400 text-sm">No recent logs.</p>
                </div>
            </div>


            <!-- MIDDLE PANEL: LIVE CAMERA -->
            <div class="col-span-1 lg:col-span-2 bg-gray-800 p-6 rounded-xl shadow-lg border border-gray-700">
                <h3 class="text-xl font-bold text-purple-400 mb-4">Live Camera</h3>

                <div class="w-full h-96 bg-black rounded-lg flex items-center justify-center text-gray-500">
                    <!-- Replace this with your actual live stream -->
                    Live Camera Stream Placeholder
                </div>
            </div>


            <!-- RIGHT PANEL: RECORDED VIDEOS -->
            <div class="col-span-1 bg-gray-800 p-6 rounded-xl shadow-lg border border-gray-700">
                <h3 class="text-xl font-bold text-red-400 mb-4">Recorded Videos</h3>

                <div class="w-full h-96 bg-gray-700 rounded-lg flex items-center justify-center text-gray-400">
                    Recorded Video Placeholder
                </div>
            </div>

        </div>
    </div>

</x-app-layout>
