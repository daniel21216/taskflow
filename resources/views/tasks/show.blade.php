<x-layout :title="$task->title">
    <div class="card bg-base-100 shadow-sm">
        <div class="card-body">
            <div class="flex flex-wrap gap-2">
                <span class="badge {{ $task->status->badge() }}">{{ $task->status->label() }}</span>
                <span class="badge {{ $task->priority->badge() }}">{{ $task->priority->label() }}</span>
                @if ($task->isOverdue())
                    <span class="badge badge-error badge-outline">Просрочено</span>
                @endif
            </div>

            <h1 class="card-title text-3xl">{{ $task->title }}</h1>

            <p class="whitespace-pre-line">{{ $task->description ?: 'Описание не заполнено.' }}</p>

            <dl class="text-sm opacity-70 mt-4 space-y-1">
                <div>Срок: {{ $task->due_date?->format('d.m.Y') ?? 'не указан' }}</div>
                <div>Создана: {{ $task->created_at->format('d.m.Y H:i') }}</div>
                <div>Автор: {{ $task->user->name }}</div>
            </dl>

            <div class="card-actions justify-between mt-6">
                <a href="{{ route('tasks.index') }}" class="btn btn-ghost">← К списку</a>

                <div class="flex gap-2">
                    @can('update', $task)
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-outline">Изменить</a>
                    @endcan

                    @can('delete', $task)
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                              onsubmit="return confirm('Удалить задачу?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-error">Удалить</button>
                        </form>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</x-layout>
