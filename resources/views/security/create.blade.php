{{-- resources/views/posts/index.blade.php --}}
<x-layout title="CSRF">
    <div class="space-y-4">
        <form action="{{ route('security.store') }}" method="POST">
            @csrf
            <button type="submit" class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm
                        dark:border-gray-700 dark:bg-gray-800">
                Submit
            </button>
        </form>
    </div>
</x-layout>
