<x-layout title="show">
    {{-- @dd($post) --}}
    @if (session('success'))
        <div class="bg-green-50 px-3 py-2">{{  session('success')}}</div>
    @endif
        <h2>{{ $post->title }}</h2>
        <h2>{{ $post->body }}</h2>
        <h2>{{ $post->auther }}</h2>
        @foreach ($post->comments as $comment)
        <h2>{{ $comment->content }}</h2>
        <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="/comments/{{ $comment->id }}/edit" class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">
                Edit
            </a>
            <form method="POST" action="/comments/{{ $comment->id }}" onsubmit="confirm('are you sure u want delete this')">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">
                    Delete
                </button>
            </form>
        </div>
        @endforeach
        {{-- <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="/comments/create" class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">
                Leave your comment
            </a>
        </div> --}}


        <form method="POST" action="/comments">
        @csrf
        <div class="space-y-12">
            <div class="border-b border-white/10 pb-12">
                <p class="mt-1 text-sm/6 text-gray-400">leave your comment</p>

                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                    <div class="sm:col-span-3">
                    {{-- <label for="content" class="block text-sm/6 font-medium text-gray-900">Content</label> --}}
                    <div class="mt-2">
                        <input id="first-name" type="hidden" name="post_id" autocomplete="given-name" value="{{ $post->id }}" class="{{ $errors->has('title') ? "outline-red-500" : 'outline-white/10' }} block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
                    </div>
                    @error('content')
                        <span class= "text-red-500">{{ $message }}</span>
                    @enderror
                    </div>

                    <div class="sm:col-span-3">
                    <label for="auther" class="block text-sm/6 font-medium text-gray-900">Auther</label>
                    <div class="mt-2">
                        <input id="last-name" type="text" name="auther" autocomplete="family-name" value="{{ old('auther') }}" class=" {{ $errors->has('auther') ? "outline-red-500" : 'outline-white/10' }} block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text--gray-900 outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
                    </div>
                    @error('auther')
                        <span class= "text-red-500">{{ $message }}</span>
                    @enderror
                    </div>

                    <div class="col-span-full">
                        <label for="content" class="block text-sm/6 font-medium text-gray-900">Content</label>
                        <div class="mt-2">
                            <textarea id="about" name="content" rows="3" class=" {{ $errors->has('content') ? "outline-red-500" : 'outline-white/10' }} block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-gray900 outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6">{{ old('vontent') }}</textarea>
                        </div>
                            <p class="mt-3 text-sm/6 text-gray-500">Write a few sentences about article.</p>
                            @error('content')
                                <span class= "text-red-500">{{ $message }}</span>
                            @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="/blog" class="text-sm/6 font-semibold text-gray-500">Cancel</a>
            <button type="submit" class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">
                Save
            </button>
        </div>
        </form>
</x-layout>
