<x-app-layout>
    <x-slot name="header">
        {{-- タイトルとゴミ箱リンクを横並びにするflexコンテナ --}}
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('My ToDo List') }}
            </h2>
            
            {{-- ゴミ箱へのリンク --}}
            <a href="{{ route('todos.trashed') }}" class="text-sm text-gray-500 hover:text-gray-700 underline flex items-center transition duration-150 ease-in-out p-2 rounded-lg hover:bg-gray-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                {{ __('ゴミ箱') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6"> 
                <div class="text-gray-900">

                    {{-- 成功メッセージの表示 --}}
                    @if (session('success'))
                        <div class="p-4 mb-6 text-sm text-green-700 bg-green-100 border border-green-200 rounded-lg" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- エラーメッセージの表示 (新規登録用) --}}
                    @if ($errors->any())
                        <div class="p-4 mb-6 text-sm text-red-700 bg-red-100 border border-red-200 rounded-lg">
                            <ul class="list-disc ml-4">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- 1. 新規タスク追加フォーム --}}
                    <form action="{{ route('todos.store') }}" method="POST" class="mb-8 p-6 border border-gray-200 rounded-xl bg-white shadow-md">
                        @csrf
                        <h3 class="text-xl font-bold mb-4 border-b pb-2">新しいタスクを追加</h3>
                        
                        <div class="mb-4">
                            <x-input-label for="title" :value="__('タスク名')" />
                            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title')" required autofocus />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>
                        
                        <div class="mb-4">
                            <x-input-label for="description" :value="__('詳細（任意）')" />
                            <textarea id="description" name="description" rows="3" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <x-primary-button class="mt-2 bg-indigo-600 hover:bg-indigo-700">
                            {{ __('追加') }}
                        </x-primary-button>
                    </form>
                    
                    {{-- 2. ToDoタスクの一覧 --}}
                    <h3 class="text-2xl font-bold mb-4 text-gray-800">タスク一覧 ({{ $todos->count() }}件)</h3>

                    @forelse ($todos as $todo)
                        @php
                            // 共有状態の判定
                            $isSharedWithOthers = $todo->sharedUsers->count() > 0;
                            $isSharedToMe = $todo->user_id !== Auth::id(); // 自分以外のユーザーが作成者
                            $detailClass = $todo->is_completed ? 'text-gray-400' : 'text-gray-500';
                        @endphp

                        <div class="flex items-center justify-between p-4 mb-4 rounded-xl shadow-md transition duration-300 ease-in-out
                            @if ($todo->is_completed)
                                bg-gray-100 border-l-8 border-green-500 hover:shadow-lg opacity-80
                            @else
                                bg-white border-l-8 border-indigo-500 hover:shadow-xl
                            @endif
                        ">
                            <div class="flex-1 min-w-0 mr-4">
                                {{-- タスク名と共有マーク --}}
                                <p class="text-xl font-semibold flex items-center gap-2
                                    @if ($todo->is_completed) 
                                        line-through text-gray-500 
                                    @else 
                                        text-gray-900 
                                    @endif
                                ">
                                    {{ $todo->getRawOriginal('title') }}

                                    {{-- 共有マークの表示ロジックを統合 --}}
                                    @if ($isSharedWithOthers)
                                        {{-- 複数ユーザーに共有中 --}}
                                        <span class="text-blue-500 text-base" title="他のユーザーと共有中">
                                            {{-- Lucide icon: users --}}
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users">
                                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                            </svg>
                                        </span>
                                    @elseif ($isSharedToMe)
                                        {{-- 自分に共有されたタスク (自分が作成者ではない場合) --}}
                                        <span class="text-green-500 text-base" title="他ユーザーから共有されたタスク">
                                            {{-- Lucide icon: share-2 --}}
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-share-2">
                                                <circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.42" x2="8.59" y1="6.51" y2="10.49"/>
                                            </svg>
                                        </span>
                                    @endif
                                </p>
                                
                                {{-- 詳細 --}}
                                @if ($todo->description)
                                    <p class="text-sm mt-1 {{ $todo->is_completed ? 'line-through text-gray-400' : 'text-gray-600' }} truncate">
                                        {{ $todo->getRawOriginal('description') }}
                                    </p>
                                @endif
                                
                                {{-- 作成者と作成日情報 --}}
                                <p class="text-xs mt-1 {{ $detailClass }}">
                                    作成者: {{ $todo->user->name }} - 作成日: {{ $todo->created_at->format('Y/m/d H:i') }}
                                </p>
                            </div>
                            
                            {{-- アクションボタン --}}
                            <div class="flex items-center space-x-3 flex-shrink-0">
                                
                                {{-- 編集ボタン --}}
                                @can('update', $todo)
                                    <a href="{{ route('todos.edit', $todo) }}" class="text-sm py-2 px-3 bg-blue-500 hover:bg-blue-600 text-white font-semibold rounded-md shadow-sm">
                                        {{ __('編集') }}
                                    </a>
                                @endcan

                                {{-- 完了トグルボタン --}}
                                @can('toggle', $todo)
                                    <form action="{{ route('todos.toggle', $todo) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-sm py-2 px-3 font-semibold rounded-md shadow-sm transition duration-150
                                            @if ($todo->is_completed)
                                                bg-yellow-500 hover:bg-yellow-600 text-white
                                            @else
                                                bg-green-500 hover:bg-green-600 text-white
                                            @endif
                                        ">
                                            {{ $todo->is_completed ? '未完了に戻す' : '完了' }}
                                        </button>
                                    </form>
                                @endcan

                                {{-- 削除ボタン --}}
                                @can('delete', $todo)
                                    <form action="{{ route('todos.destroy', $todo) }}" method="POST" onsubmit="return confirm('本当に削除しますか？');">
                                        @csrf
                                        @method('DELETE')
                                        <x-danger-button class="text-sm bg-red-600 hover:bg-red-700">
                                            {{ __('削除') }}
                                        </x-danger-button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    @empty
                        <div class="p-4 bg-white border border-dashed border-gray-300 rounded-lg text-center">
                            <p class="text-gray-500">まだToDoタスクはありません。上のフォームから新しいタスクを追加しましょう！</p>
                        </div>
                    @endforelse

                </div>
            </div>
        </div>
    </div>
</x-app-layout>