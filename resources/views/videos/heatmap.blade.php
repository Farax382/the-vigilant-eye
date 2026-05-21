<x-app-layout>

@vite(['resources/css/app.css', 'resources/js/app.js'])
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

<div class="min-h-screen bg-gray-900 text-white p-6">

<h1 class="text-2xl font-bold mb-6">
Investigation Heatmap
</h1>

<div class="relative w-[800px]">

<canvas id="heatmapCanvas" width="800" height="450"
style="background:#111;border-radius:10px"></canvas>

</div>

</div>

<script>

let data = @json($data ?? []);

let canvas = document.getElementById("heatmapCanvas");
let ctx = canvas.getContext("2d");

let density = {};

data.forEach(point => {

    let key = Math.round(point.x / 50) + "-" + Math.round(point.y / 50);

    density[key] = (density[key] || 0) + 1;

});

function drawHeatmap(){

data.forEach(point => {

    let key = Math.round(point.x / 50) + "-" + Math.round(point.y / 50);

    let intensity = density[key];

    let gradient = ctx.createRadialGradient(point.x, point.y, 5, point.x, point.y, 50);

    gradient.addColorStop(0, `rgba(255,0,0,${Math.min(intensity / 5, 1)})`);
    gradient.addColorStop(1, "rgba(255,0,0,0)");

    ctx.fillStyle = gradient;

    ctx.beginPath();
    ctx.arc(point.x, point.y, 50, 0, Math.PI * 2);
    ctx.fill();

});

}

let frame = 0;

function animate(){

ctx.clearRect(0, 0, canvas.width, canvas.height);

drawHeatmap();

data.forEach(point => {

    let radius = 8 + Math.sin(frame / 10) * 4;

    ctx.beginPath();
    ctx.arc(point.x, point.y, radius, 0, Math.PI * 2);

    ctx.fillStyle = "rgba(255,0,0,0.7)";
    ctx.fill();

});

frame++;

requestAnimationFrame(animate);

}

animate();

</script>

</x-app-layout>