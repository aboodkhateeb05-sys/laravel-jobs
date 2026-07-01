<x-layout title="blog">
    <h2>blog</h2>
    @foreach ($posts as $post )
        <h2>{{ $post->title }}</h2>
        <h2>{{ $post->body }}</h2>
        <h2>{{ $post->auther }}</h2>
        <ul>
            @foreach ($post->comments as $comment)
                <li>this is comment{{$comment->content}} , {{$comment->auther}}</li>
            @endforeach
        </ul>
    @endforeach

    {{ $posts->links() }}
</x-layout>
