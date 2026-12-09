<footer class="fi-footer mx-auto my-3 flex w-full max-w-screen-xl flex-wrap items-center justify-center gap-4 border-t border-gray-200 p-2 px-4 pt-4 pb-6 text-center text-sm text-gray-500 md:px-6 lg:px-8 dark:border-gray-700 dark:text-gray-400">
    <span class="flex items-center gap-2"
        >&copy; {{ date('Y') }}
    </span>
</footer>

<!-- Floating Stream Players -->
<x-floating-stream-players />

<!-- TMDB Search Modal -->
@livewire('tmdb-search')
