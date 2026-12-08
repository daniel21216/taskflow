<x-layout title="Мои задачи">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">Мои задачи</h1>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">Новая задача</a>
    </div>

    <div class="stats stats-vertical sm:stats-horizontal shadow-sm w-full mb-6">
        @foreach (\App\Enums\TaskStatus::cases() as $status)
            <div class="stat">
                <div class="stat-title">{{ $status->label() }}</div>
                <div class="stat-value">{{ $counts[$status->value] ?? 0 }}</div>
            </div>
        @endforeach
    </div>

    <form action="{{ route('tasks.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2 mb-6">
        <input type="search" name="q" value="{{ $search }}" placeholder="Поиск по названию" class="input w-full sm:flex-1">

        <select name="status" class="select w-full sm:w-52">
            <option value="">Все статусы</option>
            @foreach (\App\Enums\TaskStatus::cases() as $status)
                <option value="{{ $status->value }}" @selected($currentStatus === $status)>{{ $status->label() }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn btn-neutral">Найти</button>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($tasks as $task)
            <x-task-card :task="$task" />
        @empty
            <p class="col-span-full text-center opacity-70 py-12">
                Задач пока нет. Создайте первую!
            </p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $tasks->links() }}
    </div>
</x-layout>
