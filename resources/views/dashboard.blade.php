<x-app-layout>

@vite(['resources/css/app.css', 'resources/js/app.js'])
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>


<div class="min-h-screen bg-gray-100 dark:bg-gray-900 px-6 py-6 overflow-y-auto">

<!-- HEADER -->
<div class="flex justify-between items-center mb-6 bg-gray-800 p-5 rounded-xl shadow">
    <div>
        <h2 class="text-2xl font-bold text-white">
            Vigilant Eye Dashboard
        </h2>

        <p class="text-gray-400 text-sm">
            Welcome back, {{ auth()->user()->name }}
        </p>
    </div>

    <div class="text-gray-300 text-sm">
        {{ \Carbon\Carbon::now()->format('l, F j') }}
    </div>
</div>
@if(session('system_alert'))

<div class="bg-red-600 text-white p-4 rounded-xl mb-6 shadow flex justify-between items-center">

<div>
🚨 <strong>ALERT!</strong>

Person detected during investigation.

Detections: {{ session('system_alert')['count'] }}

Time: {{ session('system_alert')['time'] }}

</div>

<a href="/video-investigation?clear_alert=1"
class="bg-black px-4 py-2 rounded hover:bg-gray-800">

View Evidence

</a>

</div>

@endif

<!-- SYSTEM STATS -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">

<div class="bg-gray-800 rounded-xl p-4 text-center shadow">
<i class="fas fa-video text-purple-400 text-xl mb-1"></i>
<p class="text-gray-400 text-sm">Total Cameras</p>

<!-- UPDATED -->
<h2 class="text-xl font-bold text-white">0</h2>

</div>

<div class="bg-gray-800 rounded-xl p-4 text-center shadow">
<i class="fas fa-users text-green-400 text-xl mb-1"></i>
<p class="text-gray-400 text-sm">Total Persons</p>

<!-- already correct -->
<h2 class="text-xl font-bold text-white">{{ \App\Models\Person::count() }}</h2>

</div>

<div class="bg-gray-800 rounded-xl p-4 text-center shadow">
<i class="fas fa-user-check text-red-400 text-xl mb-1"></i>
<p class="text-gray-400 text-sm">Detections Today</p>
<h2 class="text-xl font-bold text-red-400">
{{ session('detections_today',0 ) }}
</h2>
<!-- UPDATED -->
<h2 class="text-xl font-bold text-red-400">
<!-- {{ count(session('heatmap_data', [])) }} -->
</h2>

</div>

<div class="bg-gray-800 rounded-xl p-4 text-center shadow">
<i class="fas fa-server text-blue-400 text-xl mb-1"></i>
<p class="text-gray-400 text-sm">System Status</p>
<h2 class="text-green-400 font-bold">Online</h2>
</div>

</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

<!-- USER INFO -->
<div class="bg-gray-800 border border-gray-700 rounded-xl p-5 shadow">

<h3 class="text-lg font-semibold text-indigo-400 mb-3 flex items-center gap-2">
<i class="fas fa-user-circle"></i> User Info
</h3>

<p class="text-gray-300 text-sm"><strong>Name:</strong> {{ auth()->user()->name }}</p>
<p class="text-gray-300 text-sm"><strong>Email:</strong> {{ auth()->user()->email }}</p>

<div class="mt-3 text-sm text-gray-400">
Last Login:
<span class="text-indigo-400 font-semibold">
{{ auth()->user()->last_login_at ?? 'First Login' }}
</span>
</div>

</div>

<!-- PERSON MANAGEMENT -->
<div class="bg-gray-800 border border-gray-700 rounded-xl p-5 shadow">

<h3 class="text-lg font-semibold text-green-400 mb-4 flex items-center gap-2">
<i class="fas fa-users"></i> Person Management
</h3>

<a href="{{ route('persons.index') }}"
class="block text-center bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg mb-3 font-semibold">
View Persons
</a>

<a href="{{ route('persons.create') }}"
class="block text-center bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg font-semibold">
Add Person
</a>

</div>

<!-- SYSTEM LOGS -->
<div class="bg-gray-800 border border-gray-700 rounded-xl p-5 shadow">

<h3 class="text-lg font-semibold text-yellow-400 mb-3 flex items-center gap-2">
<i class="fas fa-clipboard-list"></i> System Logs
</h3>

<ul class="text-gray-400 text-sm space-y-2">

<li class="flex justify-between">
<span>System Started</span>
<span class="text-gray-500">Today</span>
</li>

<li class="flex justify-between">
<span>User Logged In</span>
<span class="text-gray-500">Now</span>
</li>

<li class="flex justify-between">
<span>No Alerts</span>
<span class="text-green-400">Safe</span>
</li>

</ul>

</div>

</div>

<!-- QUICK NAVIGATION -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">

<a href="/cameras" class="bg-gray-800 rounded-xl p-6 text-center hover:bg-gray-700 transition shadow">

<i class="fas fa-video text-purple-400 text-2xl mb-2"></i>

<h3 class="text-white font-semibold">Live Cameras</h3>

<p class="text-gray-400 text-sm">View camera streams</p>

</a>

<a href="/video-investigation">

<div class="bg-gray-800 rounded-xl p-6 text-center hover:bg-gray-700 transition">

    <i class="fas fa-film text-red-400 text-2xl mb-2"></i>

    <h3 class="text-lg font-semibold">
        Recorded Videos
    </h3>

    <p class="text-gray-400 text-sm">
        View recordings
    </p>

</div>

</a>

<a href="/heatmap" class="bg-gray-800 rounded-xl p-6 text-center hover:bg-gray-700 transition shadow">

<i class="fas fa-fire text-blue-400 text-2xl mb-2"></i>

<h3 class="text-white font-semibold">Heatmap Analytics</h3>

<p class="text-gray-400 text-sm">View activity heatmap</p>

</a>

</div>

</div>

</x-app-layout>