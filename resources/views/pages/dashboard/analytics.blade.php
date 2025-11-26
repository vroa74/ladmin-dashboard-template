<x-app-layout>
    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto">
        <!-- Page header -->
        <div class="sm:flex sm:justify-between sm:items-center mb-8">
            <!-- Left: Title -->
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl md:text-3xl text-gray-800 dark:text-gray-100 font-bold">{{ __('Analytics') }}</h1>
            </div>
        </div>
        <!-- Content -->
        <div class="bg-white dark:bg-gray-800 shadow-lg rounded-sm border border-gray-200 dark:border-gray-700 p-5">
            <div class="flex flex-col items-center justify-center py-10">
                <div class="text-center">
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-2">
                        {{ __('Under Construction') }}</h2>
                    <p class="text-gray-500 dark:text-gray-400">{{ __('This page is currently being built.') }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>