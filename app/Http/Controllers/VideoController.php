<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use GuzzleHttp\Client;

class VideoController extends Controller
{

    public function investigation(Request $request)
    {

        if($request->has('clear_alert')){
            session()->forget('system_alert');
        }

        $persons = Person::all();

        return view('videos.investigation', compact('persons'));

    }


    public function upload(Request $request)
    {
        $request->validate([
            'video' => 'required|file|mimetypes:video/mp4,video/avi,video/mkv|max:10240000'
        ]);

        $path = $request->file('video')->store('investigation_videos', 'public');

        return back()->with([
            'success' => 'Video uploaded successfully',
            'videoPath' => $path
        ]);
    }
    public function temporaryPerson(Request $request)
    {
     $request->validate([
            'name' => 'required',
            'image' => 'required|image'
        ]);

        $path = $request->file('image')->store('temporary_persons','public');

        $tempPersons = session('temporary_persons', []);

        $tempPersons[] = [
             'name' => $request->name,
             'image' => $path
      ];

        session(['temporary_persons' => $tempPersons]);

            return response()->json([
            'status' => 'added'
        ]);
    }


    public function detect(Request $request)
    {
        try {

            $videos = Storage::disk('public')->files('investigation_videos');

            if (empty($videos)) {
                return response()->json([
                    'timestamps' => [],
                    'detections' => [],
                    'message' => 'No video uploaded'
                ]);
            }

            $latestVideo = end($videos);
            $videoPath = storage_path('app/public/' . $latestVideo);

            $multipart = [];

            $multipart[] = [
                'name' => 'video',
                'contents' => fopen($videoPath, 'r'),
                'filename' => basename($videoPath)
            ];

            $targetPersons = $request->input('target_person', []);

            foreach($targetPersons as $person){

             $targetPath = storage_path('app/public/'.$person);

             if(file_exists($targetPath)){

                  $multipart[] = [
                         'name' => 'target_image[]',
                         'contents' => fopen($targetPath,'r'),
                         'filename' => basename($targetPath)
                    ];

                }

            }

            if ($request->hasFile('temp_person_image')) {

                $tempImage = $request->file('temp_person_image');

                $multipart[] = [
                    'name' => 'target_image[]',
                    'contents' => fopen($tempImage->getPathname(), 'r'),
                    'filename' => $tempImage->getClientOriginalName()
                ];
            }

            $client = new Client([
                'timeout' => 600
            ]);

            $response = $client->post('http://127.0.0.1:5000/detect', [
                'multipart' => $multipart
            ]);

            $body = (string) $response->getBody();

            $data = json_decode($body, true);
            session(['last_detections' => $data['detections'] ?? []]);
            if(!empty($data['detections'])){
                 $today = now()->toDateString();
                 if(session('detection_date') != $today){
                        session(['detection_date' => $today]);
                        session(['daily_detection_count' => 0]);
                    }
                     session([
                        'detections_today' => session('detections_today',0) + count($data['detections'])
                    ]);
            }


            if (!is_array($data)) {

                return response()->json([
                    'timestamps' => [],
                    'detections' => [],
                    'error' => 'Invalid AI response',
                    'debug' => $body
                ]);
            }

            /* STORE HEATMAP DATA */

            session([
                'heatmap_data' => $data['detections'] ?? []
            ]);

            // store detection alert
            if(!empty($data['detections'])){

             session([
             'system_alert' => [
             'person' => 'Suspect Detected',
             'time' => now()->format('H:i:s'),
             'count' => count($data['detections'])
           ]
              ]);

            }

            return response()->json($data);

        } catch (\Exception $e) {

            return response()->json([
                'timestamps' => [],
                'detections' => [],
                'error' => 'AI detection failed',
                'message' => $e->getMessage()
            ]);
        }
    }


   public function reset()
    {
        Storage::disk('public')->deleteDirectory('investigation_videos');
        Storage::disk('public')->makeDirectory('investigation_videos');

        // DELETE temporary persons
        Storage::disk('public')->deleteDirectory('temporary_persons');
        Storage::disk('public')->makeDirectory('temporary_persons');

        session()->forget('heatmap_data');
        session()->forget('last_detections');
        session()->forget('system_alert');
        session()->forget('temporary_persons');

      return response()->json([
         'message' => 'Investigation reset'
        ]);
    }

    public function heatmap()
    {
        $data = session('heatmap_data', []);
        return view('videos.heatmap', compact('data'));
    }

}