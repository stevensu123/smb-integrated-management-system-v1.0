<h3>Device Info</h3>

@if(!isset($data['status']))
    <p style="color:red">Response tidak valid</p>

@elseif($data['status'] === false)
    <p style="color:red">{{ $data['message'] ?? 'Gagal mengambil data device' }}</p>

@else
    <pre>{{ json_encode($data, JSON_PRETTY_PRINT) }}</pre>
@endif
