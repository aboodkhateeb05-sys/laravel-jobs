<div>
    <h1>hwllo job</h1>
    @foreach ($jobs as $job )
        <div>{{ $job["title"] }} : {{ $job["salary"] }}</div><br>
    @endforeach
</div>
