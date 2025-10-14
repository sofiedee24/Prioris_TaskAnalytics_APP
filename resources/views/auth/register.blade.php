<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased dark:bg-gray-900">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-gray-900">
        
        <div>
            <a href="/">
                <svg class="w-16 h-16 fill-current text-indigo-600 dark:text-indigo-400" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M11.3916 43C12.3551 43.0573 13.3101 42.9467 14.2541 42.6707C15.198 42.3948 16.1268 41.9566 17.0305 41.3653C17.9341 40.7741 18.8093 40.0347 19.6456 39.1587C20.4819 38.2827 21.2778 37.2721 22.0202 36.1423C22.7626 35.0125 23.4475 33.7667 24.0607 32.4276C24.674 31.0886 25.2127 29.6644 25.6669 28.1729C26.1211 26.6814 26.4883 25.1311 26.759 23.535C27.0298 21.939 27.2025 20.3082 27.275 18.6573C27.3475 17.0063 27.3197 15.3468 27.1923 13.6931C27.065 12.0394 26.8379 10.4071 26.513 8.81109C26.1882 7.2151 25.7656 5.66989 25.2514 4.2C24.8711 3.12579 24.3729 2.11516 23.7628 1.18974C23.1527 0.264322 22.4347 -0.58498 21.619 0.177218C20.8034 0.939417 20.0854 1.78872 19.4753 2.71414C18.8652 3.63956 18.367 4.65019 17.9867 5.7244C17.5097 7.08051 17.1511 8.5147 16.9142 10.0076C16.6773 11.5005 16.562 13.0478 16.5701 14.606C16.5781 16.1643 16.6896 17.7058 16.9048 19.2131C17.12 20.7203 17.4394 22.188 17.8596 23.6062C18.2798 25.0244 18.7997 26.3888 19.4143 27.6895C20.0288 28.9902 20.7371 30.2227 21.5298 31.3788C22.3225 32.5348 23.1932 33.5973 24.1352 34.558C25.0772 35.5186 26.0877 36.3707 27.1601 37.1083C28.2326 37.8459 29.3664 38.4633 30.5574 38.9505C31.7485 39.4377 32.9922 39.7925 34.2798 40.008C35.5674 40.2235 36.8856 40.2982 38.2197 40.2294C39.5539 40.1607 40.8932 39.9482 42.2229 39.5937C43.5527 39.2392 44.8698 38.7431 46.1627 38.1158C47.4556 37.4885 48.7214 36.732 49.9576 35.856C51.1938 34.98 52.3986 33.9877 53.569 32.8876C54.7394 31.7876 55.8732 30.5833 56.9649 29.2826C58.0566 27.9818 59.1037 26.5898 60.1044 25.1118C61.1051 23.6337 61.979 22.0805 62.7237 20.4636C63.4684 18.8466 64.0831 17.1685 64.5592 15.4419C65.0353 13.7153 65.3676 11.9472 65.5533 10.147C65.7389 8.34682 65.7766 6.51737 65.666 4.67923C65.5553 2.84109 65.2952 1.00695 64.8906 -0.8C64.3821 -2.28522 63.8123 -3.73138 63.1812 -5.13847C62.5501 -6.54556 61.859 -7.91358 61.1119 -9.23908C60.3648 -10.5646 59.5647 -11.8464 58.7188 -13.0808C57.8728 -14.3152 56.9839 -15.5002 56.059 -16.6346C55.1342 -17.769 54.1744 -18.8524 53.1866 -19.8778C52.1989 -20.9032 51.1831 -21.8687 50.145 -22.7663C49.107 -23.6639 48.0467 -24.4925 46.9719 -25.2479C45.8971 -26.0033 44.8078 -26.6859 43.7107 -27.2887C42.6136 -27.8916 41.5126 -28.4147 40.4145 -28.8569C39.3165 -29.2991 38.2241 -29.6586 37.1408 -29.9329C36.0576 -30.2072 34.9859 -30.3953 33.9317 -30.496C32.8775 -30.5968 31.8458 -30.6099 30.8427 -30.5348C29.8397 -30.4597 28.8711 -30.2963 27.9427 -30.045C27.0143 -29.7936 26.1311 -29.4539 25.2982 -29.0278C24.4653 -28.6017 23.6865 -28.0892 22.9691 -27.4912C22.2517 -26.8932 21.5951 -26.2104 21.0093 -25.4527C20.4235 -24.695 19.911 -23.8621 19.4795 -22.9659C19.048 -22.0696 18.6976 -21.1107 18.4346 -20.1011C18.1717 -19.0915 18.0006 -18.0366 17.9272 -16.9482C17.8538 -15.8598 17.8807 -14.7431 18.0076 -13.6053C18.1345 -12.4674 18.359 -11.313 18.6835 -10.1586C19.008 -9.00418 19.4345 -7.8542 19.9575 -6.72624C20.4805 -5.59827 21.0963 -4.49386 21.7997 -3.42152C22.503 -2.34918 23.2926 -1.31109 24.1627 -0.329931C25.0328 0.65123 25.9818 1.58784 27.0041 2.47055C28.0264 3.35325 29.1171 4.18042 30.2644 4.9458C31.4117 5.71118 32.6146 6.41372 33.8647 7.04364C35.1147 7.67355 36.4093 8.22949 37.7402 8.70014C39.0712 9.1708 40.4357 9.55494 41.8288 9.84568C43.2219 10.1364 44.6402 10.3312 46.0763 10.4282C47.5124 10.5251 48.9624 10.5235 50.4132 10.423C51.864 10.3224 53.3135 10.1239 54.7571 9.83155C56.2007 9.53921 57.6346 9.15372 59.0526 8.68065C60.4705 8.20759 61.8696 7.64797 63.242 7.01168C64.6144 6.37539 65.9557 5.66318 67.2575 4.88219C68.5594 4.10119 69.8188 3.25143 71.0298 2.34215C72.2408 1.43288 73.4022 0.463327 74.508 1.50329C75.6139 2.54325 76.6617 3.53557 77.6479 4.47545C78.6342 5.41532 79.5587 6.30132 80.4187 7.12932C81.2" fill="currentColor"/>
                </svg>
            </a>
        </div>

        <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white dark:bg-gray-800 shadow-md overflow-hidden sm:rounded-lg">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div>
                    <label for="name" class="block font-medium text-sm text-gray-700 dark:text-gray-300">
                        {{ __('Name') }}
                    </label>
                    <input
                        id="name"
                        class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-600 dark:focus:border-indigo-500 focus:ring-indigo-600 dark:focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        autocomplete="name"
                    />
                    @error('name')
                        <p class="text-sm text-red-600 dark:text-red-400 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-4">
                    <label for="email" class="block font-medium text-sm text-gray-700 dark:text-gray-300">
                        {{ __('Email') }}
                    </label>
                    <input
                        id="email"
                        class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-600 dark:focus:border-indigo-500 focus:ring-indigo-600 dark:focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="username"
                    />
                    @error('email')
                        <p class="text-sm text-red-600 dark:text-red-400 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-4">
                    <label for="password" class="block font-medium text-sm text-gray-700 dark:text-gray-300">
                        {{ __('Password') }}
                    </label>

                    <input
                        id="password"
                        class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-600 dark:focus:border-indigo-500 focus:ring-indigo-600 dark:focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                    />

                    @error('password')
                        <p class="text-sm text-red-600 dark:text-red-400 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-4">
                    <label for="password_confirmation" class="block font-medium text-sm text-gray-700 dark:text-gray-300">
                        {{ __('Confirm Password') }}
                    </label>

                    <input
                        id="password_confirmation"
                        class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-600 dark:focus:border-indigo-500 focus:ring-indigo-600 dark:focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                    />

                    @error('password_confirmation')
                        <p class="text-sm text-red-600 dark:text-red-400 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end mt-4">
                    <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-indigo-900 dark:hover:text-indigo-400 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                        {{ __('Already registered?') }}
                    </a>

                    <button
                type="submit"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 ms-4"
            >
                {{ __('Register') }}
            </button>
                </div>
            </form>
            </div>
    </div>
    </body>
</html>