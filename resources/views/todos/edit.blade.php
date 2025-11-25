<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('タスク編集') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h3 class="text-2xl font-bold mb-6">「{{ $todo->getRawOriginal('title') }}」を編集</h3>

                    {{-- 成功メッセージとエラーメッセージの表示 --}}
                    @if (session('success'))
                        <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('status')) {{-- Controllerで status を使っているため追加 --}}
                        <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg">
                            <ul class="list-disc ml-4">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- ======================================================= --}}
                    {{-- フォーム 1: タスク内容の更新 (PATCH) --}}
                    {{-- ======================================================= --}}
                    <h4 class="text-xl font-semibold mb-4 border-l-4 border-indigo-600 pl-3">
                        {{ __('タスク内容の編集') }}
                    </h4>
                    
                    <form method="POST" action="{{ route('todos.update', $todo) }}" class="mb-10 p-4 border rounded-lg bg-gray-50">
                        @csrf
                        @method('PATCH') {{-- PATCHメソッドを使用 --}}

                        {{-- 1. タイトル入力欄 --}}
                        <div class="mb-4">
                            <x-input-label for="title" :value="__('タスク名')" />
                            <x-text-input 
                                id="title" 
                                class="block mt-1 w-full" 
                                type="text" 
                                name="title" 
                                :value="old('title', $todo->getRawOriginal('title'))" 
                                required 
                                autofocus 
                            />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        {{-- 2. 詳細（任意）入力欄 --}}
                        <div class="mb-6">
                            <x-input-label for="description" :value="__('詳細（任意）')" />
                            <textarea 
                                id="description" 
                                name="description" 
                                rows="5" 
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full"
                            >{{ old('description', $todo->getRawOriginal('description')) }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        {{-- 3. 完了チェックボックス --}}
                        <div class="mb-4 flex items-center">
                            <input 
                                id="is_completed" 
                                name="is_completed" 
                                type="checkbox" 
                                value="1" 
                                {{ old('is_completed', $todo->is_completed) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                            >
                            <label for="is_completed" class="ml-2 block text-sm font-medium text-gray-700">
                                {{ __('完了済み') }}
                            </label>
                            <x-input-error :messages="$errors->get('is_completed')" class="mt-2" />
                        </div>
                        
                        {{-- 更新ボタン --}}
                        <div class="flex items-center gap-4 border-t pt-4 mt-6">
                            <x-primary-button class="bg-green-600 hover:bg-green-700">
                                {{ __('タスク内容を更新') }}
                            </x-primary-button>

                            <a href="{{ route('todos.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                                {{ __('キャンセルして一覧に戻る') }}
                            </a>
                        </div>
                    </form>
                    
                    {{-- ======================================================= --}}
                    {{-- フォーム 2: 共有設定の更新 (SHARE) --}}
                    {{-- ======================================================= --}}
                    <h4 class="text-xl font-semibold mb-4 border-l-4 border-indigo-600 pl-3 mt-8">
                        {{ __('タスクの共有設定') }}
                    </h4>

                    {{-- 共有設定は todos.share ルートを使用 --}}
                    <form method="POST" action="{{ route('todos.share', $todo) }}" class="p-4 border rounded-lg bg-gray-50">
                        @csrf
                        {{-- ★ここが修正点: PATCHメソッドを追加します --}}
                        @method('PATCH') 
                        
                        {{-- 共有ユーザーの選択欄 --}}
                        <div class="mb-4">
                            <x-input-label for="shared_users" :value="__('共有するユーザー')" class="mb-2" />
                            <select 
                                id="shared_users" 
                                name="shared_users[]" 
                                multiple 
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block w-full h-48"
                            >
                                @foreach ($users as $userOption)
                                    <option 
                                        value="{{ $userOption->id }}"
                                        {{-- $todo->sharedUsers コレクションにこのユーザーIDが含まれていれば selected --}}
                                        @if ($todo->sharedUsers->contains($userOption->id))
                                            selected
                                        @endif
                                    >
                                        {{ $userOption->name }} ({{ $userOption->email }})
                                    </option>
                                @endforeach
                            </select>
                            {{-- ★ 修正: 共有解除に関する説明を追記 --}}
                            <p class="text-sm text-red-600 font-medium mt-3">
                                【重要】共有を解除したい場合は、既に選択されているユーザー名を **Ctrl/Cmd キーを押しながらクリックして選択を外して**ください。
                            </p>
                            <p class="text-sm text-gray-500 mt-1">
                                他のユーザーを新しく共有に追加する場合は、Ctrl/Cmd キーを押しながらクリックして複数選択してください。
                            </p>
                            <x-input-error :messages="$errors->get('shared_users')" class="mt-2" />
                        </div>

                        {{-- 共有設定保存ボタン --}}
                        <div class="flex items-center gap-4 border-t pt-4 mt-6">
                            <x-primary-button class="bg-indigo-600 hover:bg-indigo-700">
                                {{ __('共有設定を保存') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>