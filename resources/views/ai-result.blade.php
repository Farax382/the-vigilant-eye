<h2>AI Result</h2>

@if($result['face_detected'] ?? false)

    @foreach($result['results'] as $res)
        @if($res['matched'])
            <p><strong>Matched!</strong></p>
            <p>ID: {{ $res['person_id'] }}</p>
            <p>Name: {{ $res['name'] }}</p>
            <p>Crime: {{ $res['crime'] }}</p>
        @else
            <p>No Match Found</p>
        @endif
    @endforeach

@else
    <p>No face detected</p>
@endif
