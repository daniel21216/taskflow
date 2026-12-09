<x-layout title="Уведомления">
    <h1 class="text-3xl font-bold mb-6">Уведомления</h1>

    <div class="space-y-3">
        @forelse ($notifications as $notification)
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body py-4 flex-row items-center justify-between">
                    <div>
                        <p>
                            Создана задача
                            <a href="{{ route('tasks.show', $notification->data['task_id']) }}" class="link link-primary">
                                {{ $notification->data['title'] }}
                            </a>
                        </p>
                        <p class="text-sm opacity-60">{{ $notification->created_at->format('d.m.Y H:i') }}</p>
                    </div>

                    @if ($notification->read_at === null)
                        <span class="badge badge-primary">новое</span>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-center opacity-70 py-12">Уведомлений пока нет.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $notifications->links() }}
    </div>
</x-layout>
