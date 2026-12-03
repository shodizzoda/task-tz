<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    {{-- @if (session()->has('error'))
                            {{ session()->get('error') }}
                        @endif --}}
                    <div>
                        <div class="container mx-auto">
                            @if (session()->has('success'))
                                {{ session()->get('success') }}
                            @endif
                            <div class="mx-auto max-w-2xl rounded-2xl border border-slate-200/90 bg-white p-8 shadow-sm">
                                <div class="text-center">
                                    <h1 class="my-3 text-3xl font-semibold text-gray-700 dark:text-gray-200">
                                        Ответ на заявку #{{ $application->id }}</h1>
                                </div>
                                <div class="m-7">
                                    <form action="{{ route('answers.store', $application) }}" method="POST">
                                        @csrf

                                        <div class="mb-4">
                                            <label for="body"
                                                class="block mb-5 text-sm text-gray-600 dark:text-gray-400">Сообщение</label>

                                            <textarea rows="7" name="body" id="body" required
                                                class="w-full px-3 py-2 placeholder-gray-300 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-indigo-100 focus:border-indigo-300 dark:bg-gray-700 dark:text-white dark:placeholder-gray-500 dark:border-gray-600 dark:focus:ring-gray-900 dark:focus:border-gray-500"
                                                required></textarea>
                                        </div>  
                                        <div class="mb-6">
                                            <button type="submit"
                                                class="inline-block px-6 py-2 text-xs font-medium leading-6 text-center text-white uppercase transition bg-green-500 rounded-full shadow ripple hover:shadow-lg hover:bg-green-600 focus:outline-none">Отправить</button>
                                            <a href="{{ route('dashboard') }}"
                                                class="inline-block px-6 py-2 text-xs font-medium leading-6 text-center text-white uppercase transition bg-red-500 rounded-full shadow ripple hover:shadow-lg hover:bg-red-600 focus:outline-none">Отмена</a>
                                        </div>
                                        <p class="text-base text-center text-gray-400" id="result">
                                        </p>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
