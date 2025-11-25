<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>My ToDo List</title>

    <!-- Tailwind CSS (CDNを利用) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* カスタムフォントと基本設定 */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
        }
    </style>
</head>
<body class="min-h-screen antialiased">

    <!-- 既存の固定ヘッダー -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- 左側: ロゴ/アプリ名 -->
                <div class="flex items-center">
                    <a href="{{ route('todos.index') }}" class="flex items-center text-xl font-bold text-gray-800 hover:text-indigo-600 transition duration-150">
                        <svg class="w-6 h-6 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        <span>My ToDo List</span>
                    </a>
                </div>

                <!-- 右側: ユーザー情報とログアウト -->
                <nav class="flex items-center space-x-4">
                    @auth
                        <span class="text-sm font-medium text-gray-600 hidden sm:inline">
                            {{ Auth::user()->name }} さん
                        </span>
                        
                        <!-- ログアウトフォーム -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" 
                                class="px-3 py-1 text-sm font-semibold text-white bg-red-500 rounded-md hover:bg-red-600 transition duration-150 shadow-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                                ログアウト
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-indigo-600">ログイン</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">新規登録</a>
                        @endif
                    @endauth
                </nav>
            </div>
        </div>
    </header>
    
    <!-- ★★★ ここが追加/修正された $header スロットの展開部分です ★★★ -->
    {{-- todos/index.blade.php の <x-slot name="header"> の内容がここに展開されます --}}
    @if (isset($header))
        <div class="bg-gray-100 shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto py-3 px-4 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </div>
    @endif
    <!-- ★★★ 追加/修正された $header スロットの展開部分はここまでです ★★★ -->
    
    <main>
        <!-- ページコンテンの挿入場所 -->
        {{ $slot }}
    </main>

</body>
</html>