<x-app-layout>

@vite(['resources/css/app.css', 'resources/js/app.js'])
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

<div class="min-h-screen bg-gray-900 text-white p-6">

    <h1 class="text-2xl font-bold mb-6">Live Camera Monitoring</h1>

    <!-- ALERT POPUP -->
    <div id="alertBox" class="hidden fixed top-5 right-5 bg-red-600 text-white p-4 rounded shadow-lg z-50">
        🚨 <span id="alertName"></span> DETECTED
    </div>

    <!-- ADD CAMERA -->
    <div class="bg-gray-800 p-4 rounded-xl mb-6">
        <form method="POST" action="{{ route('cameras.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <input type="text" name="name"
                       placeholder="Camera Name"
                       class="p-2 rounded bg-gray-700 text-white" required>

                <input type="text" name="stream_url"
                       placeholder="Stream URL (http://192.168...)"
                       class="p-2 rounded bg-gray-700 text-white" required>

                <button class="bg-green-600 p-2 rounded hover:bg-green-700">
                    Add Camera
                </button>

            </div>
        </form>
    </div>

    <!-- CAMERA GRID -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        @foreach($cameras as $camera)

        <div class="bg-gray-800 rounded-xl overflow-hidden shadow-lg border border-gray-700">

            <!-- STREAM -->
            <div class="h-64 bg-black flex items-center justify-center">
                @if($camera->stream_url)
                    <img 
                        id="cam{{ $camera->id }}"
                        data-url="{{ urlencode($camera->stream_url) }}"
                        class="w-full h-64 object-cover"
                    >
                @else
                    <p class="text-gray-400">No Stream</p>
                @endif
            </div>

            <!-- FOOTER -->
            <div class="p-4 text-center">

                <div class="font-bold text-green-400 mb-2">
                    {{ $camera->name }}
                </div>

                <!-- DELETE BUTTON -->
                <form method="POST" action="{{ route('cameras.destroy', $camera->id) }}">
                    @csrf
                    @method('DELETE')

                    <button 
                        onclick="return confirm('Delete this camera?')"
                        class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition">
                        Delete
                    </button>
                </form>

            </div>

        </div>

        @endforeach

    </div>

</div>

<!-- RIGHT PANEL -->
<div class="fixed right-5 top-24 w-80 hidden xl:block">
    <div class="bg-gray-800 p-4 rounded-xl border border-gray-700 shadow-2xl h-[85vh] flex flex-col">

        <div class="flex justify-between items-center mb-4 border-b border-gray-700 pb-2">
            <h2 class="text-lg font-bold">Detection Logs</h2>
            <button onclick="clearLogs()" class="text-xs bg-red-600/20 text-red-500 border border-red-500/50 px-2 py-1 rounded hover:bg-red-600 hover:text-white transition">
                Clear Logs
            </button>
        </div>

        <div id="liveDetectionBox" class="space-y-4 overflow-y-auto flex-1 pr-2"></div>

    </div>
</div>

<!-- SCRIPT -->
<script>

let backend = "http://" + window.location.hostname + ":5000";
let shownAlerts = new Set();

// SET CAMERA STREAMS (CLEAN WAY)
window.onload = function () {

    document.querySelectorAll("img[id^='cam']").forEach(img => {
        let url = img.getAttribute("data-url");
        if(url){
            img.src = backend + "/live?url=" + url;
        }
    });

    // Load previous logs
    const logs = JSON.parse(localStorage.getItem('camera_logs')) || [];
    logs.forEach(log => addAlert(log));
};

// ADD ALERT
function addAlert(data) {
    if (!data || shownAlerts.has(data.image)) return;
    shownAlerts.add(data.image);

    let box = document.getElementById("liveDetectionBox");

    let html = `
        <div class="bg-gray-900 p-2 rounded border-l-4 border-green-500">
            <img src="${backend}/detections/${data.image}" class="w-full rounded mb-2">
            <div class="flex justify-between text-sm">
                <span class="text-green-400 font-bold">${data.person}</span>
                <span class="text-gray-400">${data.time}</span>
            </div>
        </div>
    `;

    box.insertAdjacentHTML('afterbegin', html);

    let logs = JSON.parse(localStorage.getItem('camera_logs')) || [];
    logs.push(data);
    localStorage.setItem('camera_logs', JSON.stringify(logs));

    // Limit to 10 logs
    if (box.children.length > 10) {
        box.removeChild(box.lastChild);
    }
}

// FETCH ALERTS
function checkAlert() {
    fetch(backend + "/alert")
    .then(res => res.json())
    .then(data => {

        if (!data) return;

        if (Array.isArray(data)) {
            data.forEach(alert => addAlert(alert));
        } else {
            addAlert(data);
        }

        let latest = Array.isArray(data) ? data[data.length - 1] : data;

        if (latest && latest.person) {
            document.getElementById("alertName").innerText = latest.person;
            document.getElementById("alertBox").classList.remove("hidden");

            setTimeout(() => {
                document.getElementById("alertBox").classList.add("hidden");
            }, 3000);
        }

    })
    .catch(err => console.log("Alert error:", err));
}

// CLEAR LOGS
function clearLogs() {
    localStorage.removeItem('camera_logs');
    document.getElementById("liveDetectionBox").innerHTML = "";
    shownAlerts.clear();
}

// REAL-TIME POLLING
setInterval(checkAlert, 2000);

</script>

</x-app-layout>