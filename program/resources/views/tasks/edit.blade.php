<x-layout title="Редактирование">
    <div class="card bg-base-100 shadow-sm">
        <div class="card-body">
            <h1 class="card-title text-2xl">Редактирование задачи</h1>

            <form action="{{ route('tasks.update', $task) }}" method="POST" class="space-y-2">
                @method('PATCH')
                @include('tasks._form')

                <div class="flex gap-2 pt-4">
                    <button type="submit" class="btn btn-primary">Сохранить</button>
                    <a href="{{ route('tasks.show', $task) }}" class="btn btn-ghost">Отмена</a>
                </div>
            </form>
        </div>
    </div>
</x-layout>
