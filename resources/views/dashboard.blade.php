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
                        <span class="mt 4 text-blue-800 font-bold text-xl">Заявки</span>

                        <div class="max-w-4xl px-10 my-4 py-6 bg-white rounded-lg shadow-md">
                            <div class="flex justify-between items-center">
                                <span class="font-light text-gray-600">mar 10, 2019</span>
                                <a class="px-2 py-1 bg-gray-600 text-gray-100 font-bold rounded hover:bg-gray-500">id:
                                    4</a>
                            </div>
                            <div class="mt-2">
                                <a class="text-2xl text-gray-700 font-bold hover:text-gray-600"
                                    href="#">Accessibility tools for designers and developers</a>
                                <p class="mt-2 text-gray-600">Lorem ipsum dolor sit, amet consectetur adipisicing elit.
                                    Tempora expedita dicta totam aspernatur doloremque. Excepturi iste iusto eos enim
                                    reprehenderit nisi, accusamus delectus nihil quis facere in modi ratione libero!</p>
                            </div>
                            <div class="flex justify-between items-center mt-4">
                                <span class="text-blue-600">abdu@email.com</span>
                                <div>
                                    <a class="flex items-center" href="#">
                                        <img class="mx-4 w-10 h-10 object-cover rounded-full hidden sm:block"
                                            src="https://images.unsplash.com/photo-1502980426475-b83966705988?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=373&q=80"
                                            alt="avatar">
                                        <h1 class="text-gray-700 font-bold">Khatab wedaa</h1>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="max-w-4xl px-10 my-4 py-6 bg-white rounded-lg shadow-md">
                            <div class="flex justify-between items-center">
                                <span class="font-light text-gray-600">mar 10, 2019</span>
                                <a class="px-2 py-1 bg-gray-600 text-gray-100 font-bold rounded hover:bg-gray-500"
                                    href="#">Design</a>
                            </div>
                            <div class="mt-2">
                                <a class="text-2xl text-gray-700 font-bold hover:text-gray-600"
                                    href="#">Accessibility tools for designers and developers</a>
                                <p class="mt-2 text-gray-600">Lorem ipsum dolor sit, amet consectetur adipisicing elit.
                                    Tempora expedita dicta totam aspernatur doloremque. Excepturi iste iusto eos enim
                                    reprehenderit nisi, accusamus delectus nihil quis facere in modi ratione libero!</p>
                            </div>
                            <div class="flex justify-between items-center mt-4">
                                <a class="text-blue-600 hover:underline" href="#">Read more</a>
                                <div>
                                    <a class="flex items-center" href="#">
                                        <img class="mx-4 w-10 h-10 object-cover rounded-full hidden sm:block"
                                            src="https://images.unsplash.com/photo-1502980426475-b83966705988?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=373&q=80"
                                            alt="avatar">
                                        <h1 class="text-gray-700 font-bold">Khatab wedaa</h1>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @else
                        <div>
                            <div class="container mx-auto">
                                <div
                                    class="mx-auto max-w-2xl rounded-2xl border border-slate-200/90 bg-white p-8 shadow-sm">
                                    <div class="text-center">
                                        <h1 class="my-3 text-3xl font-semibold text-gray-700 dark:text-gray-200">
                                            Оставьте свою заявку</h1>
                                    </div>
                                    <div class="m-7">
                                        <form action="" method="POST">
                                            @csrf

                                            <input type="hidden" name="apikey" value="YOUR_ACCESS_KEY_HERE">
                                            <input type="hidden" name="subject" value="New Submission from Web3Forms">
                                            <input type="checkbox" name="botcheck" id=""
                                                style="display: none;">


                                            <div class="mb-6">
                                                <label for="name"
                                                    class="block mb-2 text-sm text-gray-600 dark:text-gray-400">Тема</label>
                                                <input type="text" name="subject" id="subject"
                                                    class="w-full px-3 py-2 placeholder-gray-300 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-indigo-100 focus:border-indigo-300 dark:bg-gray-700 dark:text-white dark:placeholder-gray-500 dark:border-gray-600 dark:focus:ring-gray-900 dark:focus:border-gray-500" />
                                            </div>

                                            <div class="mb-4">
                                                <label for="message"
                                                    class="block mb-5 text-sm text-gray-600 dark:text-gray-400">Сообщение</label>

                                                <textarea rows="7" name="message" id="message"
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
                                                    class="w-full px-3 py-4 text-white bg-indigo-500 rounded-md focus:bg-indigo-600 focus:outline-none">Отправить</button>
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
