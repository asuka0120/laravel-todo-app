<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('ゴミ箱（削除済みタスク）') }}
        </h2>
    </x-slot>

    <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">

                {{-- 成功メッセージの表示 --}}
                @if (session('status'))
                    <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="mb-6 flex justify-between items-center">
                    <a href="{{ route('todos.index') }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
                        &larr; {{ __('ToDo一覧に戻る') }}
                    </a>
                    <p class="text-sm text-gray-500">
                        {{ __('ゴミ箱には、あなたが所有または共有されていた削除済みのタスクが表示されます。') }}
                    </p>
                </div>
                
                <h3 class="text-lg font-semibold mb-4 text-gray-700">
                    {{ __('復元可能なタスク') }} ({{ $trashedTodos->count() }} 件)
                </h3>

                @if ($trashedTodos->isEmpty())
                    <div class="p-4 bg-gray-100 rounded-lg text-center text-gray-500">
                        {{ __('ゴミ箱にタスクはありません。') }}
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($trashedTodos as $todo)
                            {{-- 削除済みタスクのカード --}}
                            <div class="flex items-center justify-between p-4 bg-red-50/50 border border-red-200 rounded-lg shadow-sm">
                                <div class="flex flex-col">
                                    {{-- タスク名と完了状態 --}}
                                    <div class="text-lg font-bold {{ $todo->is_completed ? 'line-through text-gray-500' : 'text-gray-800' }}">
                                        {{ $todo->title }}
                                    </div>
                                    {{-- 詳細と所有者 --}}
                                    <div class="text-sm text-gray-600 mt-1">
                                        {{ $todo->description ?: '（詳細なし）' }}
                                    </div>
                                    <div class="text-xs text-red-500 mt-2">
                                        {{ __('削除日時:') }} {{ $todo->deleted_at->format('Y/m/d H:i') }}
                                        @if ($todo->user_id !== Auth::id())
                                            <span class="ml-2 text-gray-500">({{ __('所有者:') }} {{ $todo->user->name }})</span>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="flex space-x-2 items-center">
                                    {{-- 復元フォーム --}}
                                    <form method="POST" action="{{ route('todos.restore', $todo->id) }}" onsubmit="return confirm('{{ $todo->title }} を復元しますか？');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-150 ease-in-out text-sm">
                                            {{ __('復元') }}
                                        </button>
                                    </form>

                                    {{-- 完全に削除フォーム (DELETEメソッドを使用) --}}
                                    {{-- ★ ここから修正箇所 ★ --}}
                                    @can('forceDelete', $todo)
                                        <form method="POST" action="{{ route('todos.forceDelete', $todo->id) }}" 
                                            onsubmit="return confirm('{{ $todo->title }} を完全に削除しますか？この操作は元に戻せません。');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-150 ease-in-out text-sm">
                                                {{ __('完全に削除') }}
                                            </button>
                                        </form>
                                    @endcan
                                    {{-- ★ ここまで修正箇所 ★ --}}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

</x-app-layout>