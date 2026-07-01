<x-layout title="tag">
    <h2>tags</h2>
    @foreach ($tags as $tag )
        <h2>{{ $tag->title }}</h2>
    @endforeach
</x-layout>
