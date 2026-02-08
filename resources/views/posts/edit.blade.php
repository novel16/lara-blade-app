<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 py-8">

        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-800">Create New Post</h1>
            <p class="text-sm text-gray-500 mt-1">Fill in the details below to create a new post</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white shadow rounded-lg p-6">

            <form action="{{ route('posts.update', $post->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                <div>
                    <label for="title" class="block text-sm font-medium  text-gray-700">Title</label>
                    <input type="text" class="border w-full border-gray-200 rounded p-2" name="title"
                        value="{{ $post->title }}" id="title">

                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror

                </div>

                <div>
                    <label for="content" class="block text-sm font-medium text-gray-700">Content</label>
                    <textarea name="content" class="border w-full border-gray-200 rounded p-2" id="content"
                        rows="4">{{ $post->content }}</textarea>

                    @error('content')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-md transition duration-200">
                        Update Post
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>