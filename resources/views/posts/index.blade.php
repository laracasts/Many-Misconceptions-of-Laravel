{{-- resources/views/posts/index.blade.php --}}
<x-layout title="Posts">
    <div class="space-y-4">
        @foreach ($posts as $post)
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm
                        dark:border-gray-700 dark:bg-gray-800">
                <h2 class="text-lg font-semibold">
                    {{ $post->title }}
                </h2>

                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    By {{ $post->author->name }} ({{$post->author->posts_count}})
                </p>
            </div>
        @endforeach
    </div>
</x-layout>
