@props(['task'])

<div class="card bg-base-100 shadow-sm">
    <div class="card-body">
        <div class="flex flex-wrap gap-2">
            <span class="badge {{ $task->status->badge() }}">{{ $task->status->label() }}</span>
            <span class="badge {{ $task->priority->badge() }}">{{ $task->priority->label() }}</span>
        </div>

        <h2 class="card-title">
            <a href="{{ route('tasks.show', $task) }}" class="link link-hover">{{ $task->title }}</a>
        </h2>

        @if ($task->description)
            <p class="text-sm opacity-80">{{ \Illuminate\Support\Str::limit($task->description, 90) }}</p>
        @endif

        @if ($task->due_date)
            <p class="text-sm {{ $task->isOverdue() ? 'text-error font-semibold' : 'opacity-70' }}">
                Срок: {{ $task->due_date->format('d.m.Y') }}
                @if ($task->isOverdue()) (просрочено) @endif
            </p>
        @endif

        <div class="card-actions justify-end mt-2">
            @can('update', $task)
                @if ($task->status !== \App\Enums\TaskStatus::Done)
                    <form action="{{ route('tasks.complete', $task) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success btn-soft btn-sm">Готово</button>
                    </form>
                @endif
                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-ghost btn-sm">Изменить</a>
            @endcan
        </div>
    </div>
</div>
