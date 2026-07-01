<x-layout title="comments">
    <h2>comments</h2>
    @foreach ($comments as $comment )
        <h2>{{ $comment->content }}</h2>
        <h2>{{ $comment->auther }}</h2>
        <a href="/blog/{{ $comment->post->id }}">{{ $comment->post->title }}</a>
    @endforeach
</x-layout>
