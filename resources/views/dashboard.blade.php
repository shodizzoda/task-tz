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

                    @if (auth()->user()->role_id == 1)
                        <span class="mt-4 text-blue-800 font-bold text-xl">Заявки</span>

                        @foreach ($applications as $application)
                            <div class="max-w-4xl px-10 my-4 py-6 bg-white rounded-lg shadow-md">
                                <div class="flex justify-between items-center">
                                    <span class="font-light text-gray-600">{{ $application->created_at }}</span>
                                    <a class="px-2 py-1 bg-gray-600 text-gray-100 font-bold rounded hover:bg-gray-500">
                                        #{{ $application->id }}
                                    </a>
                                </div>

                                <div class="mt-2">
                                    <a
                                        class="text-2xl text-gray-700 font-bold hover:text-gray-600">{{ $application->subject }}</a>
                                    <p class="mt-2 text-gray-600">{{ $application->message }}</p>
                                </div>

                                <div class="flex justify-between items-center mt-4">
                                    <span class="text-blue-600">{{ $application->user->email }}</span>
                                    <div>
                                        <a class="flex items-center" href="#">
                                            <img class="mx-4 w-10 h-10 object-cover rounded-full hidden sm:block"
                                                src="https://images.unsplash.com/photo-1502980426475-b83966705988?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=373&q=80"
                                                alt="avatar">
                                            <h1 class="text-gray-700 font-bold">{{ $application->user->name }}</h1>
                                        </a>
                                    </div>
                                    <div>
                                        @if (is_null($application->file_url))
                                            <div>No file</div>
                                        @else
                                            <a href="{{ Storage::url($application->file_url) }}" target="_blank">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="size-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25M9 16.5v.75m3-3v3M15 12v5.25m-4.5-15H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                                </svg>
                                            </a>
                                        @endif
                                    </div>

                                    @if (!$application->answer()->exists())
                                        <div>
                                            <a href="{{ route('answers.create', $application) }}"
                                                class="inline-block px-6 py-2 text-xs font-medium leading-6 text-center text-white uppercase transition bg-green-500 rounded-full shadow ripple hover:shadow-lg hover:bg-green-600 focus:outline-none">
                                                Ответить
                                            </a>
                                        </div>
                                    @endif
                                </div>

                                @if ($application->answer()->exists())
                                    <div>
                                        <hr class="mt-2">
                                        <h3 class="text-xl text-indigo-600">Ответ:</h3>
                                        <p>{{ $application->answer->body }}</p>
                                    </div>
                                @endif
                            </div>
                        @endforeach

                        {{ $applications->links() }}
                    @else
                        @if (session()->has('error'))
                            {{ session()->get('error') }}
                        @endif
                        <div>
                            <div class="container mx-auto">
                                <div
                                    class="mx-auto max-w-2xl rounded-2xl border border-slate-200/90 bg-white p-8 shadow-sm">
                                    <div class="text-center">
                                        <h1 class="my-3 text-3xl font-semibold text-gray-700 dark:text-gray-200">
                                            Оставьте свою заявку</h1>
                                    </div>
                                    <div class="m-7">
                                        <form action="{{ route('applications.store') }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf


                                            <div class="mb-6">
                                                <label for="subject"
                                                    class="block mb-2 text-sm text-gray-600 dark:text-gray-400">Тема</label>
                                                <input type="text" name="subject" id="subject" required
                                                    class="w-full px-3 py-2 placeholder-gray-300 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-indigo-100 focus:border-indigo-300 dark:bg-gray-700 dark:text-white dark:placeholder-gray-500 dark:border-gray-600 dark:focus:ring-gray-900 dark:focus:border-gray-500" />
                                            </div>

                                            <div class="mb-4">
                                                <label for="message"
                                                    class="block mb-5 text-sm text-gray-600 dark:text-gray-400">Сообщение</label>

                                                <textarea rows="7" name="message" id="message" required
                                                    class="w-full px-3 py-2 placeholder-gray-300 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-indigo-100 focus:border-indigo-300 dark:bg-gray-700 dark:text-white dark:placeholder-gray-500 dark:border-gray-600 dark:focus:ring-gray-900 dark:focus:border-gray-500"
                                                    required></textarea>
                                            </div>
                                            <div class="mb-6">

                                                <label for="file"
                                                    class="text-sm text-gray-600 dark:text-gray-400">Файл</label>
                                                <input type="file" name="file" id="file"
                                                    class="w-full px-3 py-2 placeholder-gray-300 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-indigo-100 focus:border-indigo-300 dark:bg-gray-700 dark:text-white dark:placeholder-gray-500 dark:border-gray-600 dark:focus:ring-gray-900 dark:focus:border-gray-500" />
                                            </div>
                                            <div class="mb-6">
                                                <button type="submit"
                                                    class="inline-block px-6 py-2 text-xs font-medium leading-6 text-center text-white uppercase transition bg-green-500 rounded-full shadow ripple hover:shadow-lg hover:bg-green-600 focus:outline-none">Отправить</button>
                                            </div>
                                            <p class="text-base text-center text-gray-400" id="result">
                                            </p>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
