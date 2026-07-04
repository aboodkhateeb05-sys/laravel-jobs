<x-layout title="edit post">
    <form method="POST" action="/blog/{{ $post->id }}">
        @csrf
        @method('PUT')

        @if (session('success'))
            <div class="bg-green-50 px-3 py-2">{{  session('success')}}</div>
        @endif
        <input type="hidden" name="id" value="{{ $post->id }}"/>
        <div class="space-y-12">
            <div class="border-b border-white/10 pb-12">
                <h2 class="text-base/7 font-semibold text-white">Edit Post</h2>
                <p class="mt-1 text-sm/6 text-gray-400">use this form to edit post</p>

                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                    <div class="sm:col-span-3">
                        <label for="title" class="block text-sm/6 font-medium text-gray-900">Title</label>
                        <div class="mt-2">
                            <input id="first-name" type="text" name="title" autocomplete="given-name" value="{{ old( 'title' , $post->title) }}" class="{{ $errors->has('title') ? "outline-red-500" : 'outline-white/10' }} block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
                        </div>
                        @error('title')
                            <span class= "text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="auther" class="block text-sm/6 font-medium text-gray-900">Auther</label>
                        <div class="mt-2">
                            <input id="last-name" type="text" name="auther" autocomplete="family-name" value="{{ old( 'auther' ,$post->auther) }}" class=" {{ $errors->has('auther') ? "outline-red-500" : 'outline-white/10' }} block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text--gray-900 outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
                        </div>
                        @error('auther')
                            <span class= "text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-span-full">
                        <label for="body" class="block text-sm/6 font-medium text-gray-900">Content</label>
                        <div class="mt-2">
                            <textarea id="about" name="body" rows="3" class=" {{ $errors->has('body') ? "outline-red-500" : 'outline-white/10' }} block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-gray900 outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6">
                                {{ old( 'body' ,$post->body) }}
                            </textarea>
                        </div>
                            <p class="mt-3 text-sm/6 text-gray-500">Write a few sentences about article.</p>
                            @error('body')
                                <span class= "text-red-500">{{ $message }}</span>
                            @enderror
                    </div>

                    <div class="col-span-full">
                        <div class="flex gap-3">
                            <div class="flex h-6 shrink-0 items-center">
                                <div class="group grid size-4 grid-cols-1">
                                    <input id="comments" type="checkbox" name="published" value='1' {{old('published') || (!old() && $post->published) ? 'checked' : '' }} aria-describedby="comments-description" class="col-start-1 row-start-1 appearance-none rounded-sm border border-white/10 bg-white/5 checked:border-indigo-500 checked:bg-indigo-500 indeterminate:border-indigo-500 indeterminate:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500 disabled:border-white/5 disabled:bg-white/10 disabled:checked:bg-white/10 forced-colors:appearance-auto" />
                                    <svg viewBox="0 0 14 14" fill="none" class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white group-has-disabled:stroke-white/25">
                                        <path d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="opacity-0 group-has-checked:opacity-100" />
                                        <path d="M3 7H11" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="opacity-0 group-has-indeterminate:opacity-100" />
                                    </svg>
                                </div>
                            </div>
                            <div class="text-sm/6">
                                <label for="comments" class="font-medium text-gray-900">Is published</label>
                                <p id="comments-description" class="text-gray-500">do you want it published or saved as draft</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="/blog" class="text-sm/6 font-semibold text-gray-500">Cancel</a>
            <form action="/blog/{{ $post->id }}" method="POST" onsubmit="return confirm('are you sure u want delete this')">
                @csrf
                @method('DELETE')

                <button type="submit" class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Save</button>
            </form>
        </div>
    </form>
</x-layout>
