<x-layout title="Новая задача">
    <div class="card bg-base-100 shadow-sm">
        <div class="card-body">
            <h1 class="card-title text-2xl">Новая задача</h1>

            <form action="{{ route('tasks.store') }}" method="POST" class="space-y-2">
                @include('tasks._form')

                <div class="flex gap-2 pt-4">
                    <button type="submit" class="btn btn-primary">Создать</button>
                    <a href="{{ route('tasks.index') }}" class="btn btn-ghost">Отмена</a>
                </div>
            </form>
        </div>
    </div>
</x-layout>
