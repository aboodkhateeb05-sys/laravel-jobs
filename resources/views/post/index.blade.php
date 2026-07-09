<x-layout title="blog">
    @if (session('success'))
        <div class="bg-green-50 px-3 py-2">{{  session('success')}}</div>
    @endif

    @if (auth()->user()->role === 'admin' || auth()->user()->role === 'editor')
        <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="/blog/create" class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">
                Create
            </a>
        </div>
    @endif

    @foreach ($posts as $post )
    <div class="flex justify-between items-center border border-gray-200 px-4 py-6 my-2">
        <div>
            <h2>
                <a href="blog/{{ $post->id }}">{{ $post->title }}</a>
            </h2>
            <h2>{{ $post->auther }}</h2>
        </div>
        <div>
            @if (auth()->user()->role === 'admin' || auth()->user()->role === 'editor')
                <a class="hover:text-gray-500 text-green-500" href="blog/{{ $post->id }}/edit">Edit</a>
            @endif
            @if (auth()->user()->role === 'admin')
                <form action="/blog/{{ $post->id }}" method="POST" onsubmit="return comfirm('are u sure u want to delete this post')">
                    @csrf
                    @method("DELETE")
                    <button type="submit" class="text-red-500 hover:text-gray-500">Delete</button>
                </form>
            @endif
        </div>
    </div>
    @endforeach

    {{ $posts->links() }}
</x-layout>
