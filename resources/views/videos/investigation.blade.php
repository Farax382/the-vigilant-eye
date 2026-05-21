<x-app-layout>

@vite(['resources/css/app.css', 'resources/js/app.js'])
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

<div class="min-h-screen bg-gray-900 text-white p-6">

<h1 class="text-2xl font-bold mb-6">
Recorded Video Investigation
</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

<!-- VIDEO UPLOAD -->
<div class="bg-gray-800 rounded-xl p-5 shadow">

<h2 class="text-lg font-semibold mb-4">
Upload Investigation Video
</h2>

<form action="/video-upload" method="POST" enctype="multipart/form-data">
@csrf

<input 
type="file"
id="videoUpload"
name="video"
accept="video/*"
class="w-full bg-gray-700 p-2 rounded"
required
>

<button class="mt-3 w-full bg-blue-600 py-2 rounded">
Upload Video
</button>

<button type="button" onclick="startDetection()" 
class="mt-3 w-full bg-purple-600 py-2 rounded">
Start AI Detection
</button>

</form>

<video id="videoPreview" controls class="mt-4 w-full rounded hidden"></video>

@if(session('videoPath'))
<video controls class="mt-4 w-full rounded">
<source src="{{ asset('storage/'.session('videoPath')) }}">
</video>
@endif

</div>


<!-- PERSON DATABASE -->
<div class="bg-gray-800 rounded-xl p-5 shadow">

<h2 class="text-lg font-semibold mb-4">
Person Database
</h2>

<div class="space-y-3 max-h-96 overflow-y-auto">

@foreach($persons as $person)

<div class="flex items-center gap-3 bg-gray-700 p-2 rounded">

<img 
src="{{ asset('storage/'.$person->image_path) }}"
onerror="this.src='/images/default-user.png'"
class="w-10 h-10 rounded-full object-cover">

<span>{{ $person->name }}</span>

<input 
type="checkbox"
name="target_person[]"
value="{{ $person->image_path }}"
class="ml-auto">

</div>

@endforeach

@if(session('temporary_persons'))

<hr class="border-gray-600 my-3">

<p class="text-sm text-yellow-400 mb-2">Temporary Persons</p>

@foreach(session('temporary_persons') as $temp)

<div class="flex items-center gap-3 bg-yellow-700 p-2 rounded">

<img 
src="{{ asset('storage/'.$temp['image']) }}"
class="w-10 h-10 rounded-full object-cover">

<span>{{ $temp['name'] }} (Temp)</span>

<input 
type="checkbox"
name="target_person[]"
value="{{ $temp['image'] }}"
class="ml-auto">

</div>

@endforeach

@endif

</div>

</div>


<!-- TEMPORARY PERSON -->
<div class="bg-gray-800 rounded-xl p-5 shadow">

<h2 class="text-lg font-semibold mb-4">
Temporary Person
</h2>

<form id="tempPersonForm">

<input 
type="text"
id="tempPersonName"
placeholder="Person Name"
class="w-full bg-gray-200 text-black p-2 rounded mb-3"
required
>

<input 
type="file"
id="tempPersonImage"
accept="image/*"
class="w-full bg-gray-700 p-2 rounded mb-3"
required
>

<button type="button" onclick="addTemporaryPerson()"
class="w-full bg-green-600 py-2 rounded mb-3">
Add Temporary Person
</button>

</form>

<p class="text-gray-400 text-xs mb-3">
Upload image of the person you want to search
</p>

<hr class="my-4 border-gray-600">

<h3 class="text-md font-semibold mb-3">
Detection Results
</h3>

<div id="detectionResults" class="text-gray-400 text-sm mb-4">

@if(session('last_detections'))

<b>Previous Detection Results</b><br>

@foreach(session('last_detections') as $d)

<div style="margin-top:10px">

<img src="http://127.0.0.1:5000/detections/{{ $d['image'] }}"
style="width:140px;border-radius:6px;border:2px solid #22c55e">

<br>

<small>Detected at {{ $d['time'] }}s</small>

</div>

@endforeach

@else

No investigation started yet

@endif

</div>

<button onclick="resetInvestigation()"
class="w-full bg-red-600 py-2 rounded">
Reset Investigation
</button>

</div>

</div>

</div>


<script>

function addTemporaryPerson(){

let name = document.getElementById("tempPersonName").value;
let image = document.getElementById("tempPersonImage").files[0];

if(!name || !image){
alert("Please enter name and image");
return;
}

let formData = new FormData();

formData.append("name", name);
formData.append("image", image);

fetch('/temporary-person',{
method:'POST',
headers:{
'X-CSRF-TOKEN':'{{ csrf_token() }}'
},
body:formData
})
.then(res => res.json())
.then(data => {

alert("Temporary person added");

location.reload();

});

}

// VIDEO PREVIEW
document.getElementById('videoUpload').onchange = function(event){

let file = event.target.files[0];

if(file){

let url = URL.createObjectURL(file);

let video = document.getElementById('videoPreview');

video.src = url;

video.classList.remove('hidden');

}

};


// START DETECTION
function startDetection(){

let formData = new FormData();

// MULTIPLE PERSONS
let persons = document.querySelectorAll('input[name="target_person[]"]:checked');

persons.forEach(person => {
    formData.append("target_person[]", person.value);
});

// temporary image
let tempImage = document.getElementById("tempPersonImage").files[0];

if(tempImage){
formData.append("temp_person_image", tempImage);
}

document.getElementById("detectionResults").innerHTML =
"AI is analyzing video... please wait.";

fetch('/start-detection',{
method:'POST',
headers:{
'X-CSRF-TOKEN':'{{ csrf_token() }}'
},
body:formData
})

.then(res => res.json())

.then(data => {

let results = document.getElementById("detectionResults");

if(!data.detections || data.detections.length === 0){
results.innerHTML = "No person detected in video";
return;
}

let timeline = "<b>Detection Timeline</b><br>";
let gallery = "<br><b>Detection Evidence</b><br><div style='display:flex;gap:10px;flex-wrap:wrap;margin-top:10px'>";

data.detections.forEach(d => {

timeline += `
<button onclick="jumpTo(${d.time})"
class="bg-blue-600 px-3 py-1 rounded mt-2 block">
${d.time}s
</button>
`;

gallery += `
<div style="text-align:center">

<img src="http://127.0.0.1:5000/detections/${d.image}"
style="width:140px;border-radius:6px;border:2px solid #22c55e">

<br>
<small>${d.time}s</small>

</div>
`;

});

gallery += "</div>";

results.innerHTML = timeline + gallery;

});

}



// RESET
function resetInvestigation(){

if(confirm("Clear investigation workspace?")){

fetch('/investigation-reset',{
method:'POST',
headers:{
'X-CSRF-TOKEN':'{{ csrf_token() }}'
}
})
.then(()=> location.reload())

}

}


// jump video to detection time
function jumpTo(time){

let video = document.querySelector("video");

if(video){
video.currentTime = time;
video.play();
}

}

</script>

</x-app-layout>