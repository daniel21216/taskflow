@csrf

<fieldset class="fieldset">
    <legend class="fieldset-legend">Название</legend>
    <input type="text" name="title" value="{{ old('title', $task->title) }}" class="input w-full" required>
    <x-error name="title" />
</fieldset>

<fieldset class="fieldset">
    <legend class="fieldset-legend">Описание</legend>
    <textarea name="description" rows="4" class="textarea w-full">{{ old('description', $task->description) }}</textarea>
    <x-error name="description" />
</fieldset>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <fieldset class="fieldset">
        <legend class="fieldset-legend">Статус</legend>
        <select name="status" class="select w-full">
            @foreach (\App\Enums\TaskStatus::cases() as $status)
                <option value="{{ $status->value }}" @selected(old('status', $task->status?->value) === $status->value)>
                    {{ $status->label() }}
                </option>
            @endforeach
        </select>
        <x-error name="status" />
    </fieldset>

    <fieldset class="fieldset">
        <legend class="fieldset-legend">Приоритет</legend>
        <select name="priority" class="select w-full">
            @foreach (\App\Enums\TaskPriority::cases() as $priority)
                <option value="{{ $priority->value }}" @selected(old('priority', $task->priority?->value) === $priority->value)>
                    {{ $priority->label() }}
                </option>
            @endforeach
        </select>
        <x-error name="priority" />
    </fieldset>

    <fieldset class="fieldset">
        <legend class="fieldset-legend">Срок</legend>
        <input type="date" name="due_date" value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}" class="input w-full">
        <x-error name="due_date" />
    </fieldset>
</div>
