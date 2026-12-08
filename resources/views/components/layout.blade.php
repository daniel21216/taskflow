@props(['title' => null])
<!DOCTYPE html>
<html lang="ru" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ? $title.' — TaskFlow' : 'TaskFlow' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body {{ $attributes->merge(['class' => 'min-h-screen flex flex-col bg-base-200']) }}>

    <header class="navbar bg-base-100 shadow-sm px-4">
        <div class="navbar-start">
            <a href="{{ route('home') }}" class="btn btn-ghost text-xl text-primary">TaskFlow</a>
        </div>

        <div class="navbar-end gap-2">
            @auth
                <a href="{{ route('tasks.index') }}" class="btn btn-ghost btn-sm">Задачи</a>

                <a href="{{ route('notifications.index') }}" class="btn btn-ghost btn-sm">
                    Уведомления
                    @php($unread = auth()->user()->unreadNotifications()->count())
                    @if ($unread > 0)
                        <span class="badge badge-primary badge-sm">{{ $unread }}</span>
                    @endif
                </a>

                <span class="hidden sm:inline text-sm opacity-70">{{ auth()->user()->name }}</span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline btn-sm">Выйти</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Вход</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Регистрация</a>
            @endguest
        </div>
    </header>

    <main class="flex-1 w-full max-w-5xl mx-auto px-4 py-8">
        @session('success')
            <div role="alert" class="alert alert-success mb-6">
                <span>{{ $value }}</span>
            </div>
        @endsession

        {{ $slot }}
    </main>

    <footer class="footer footer-center p-4 text-sm opacity-70">
        <p>TaskFlow — курсовая работа «Laravel From Scratch», {{ date('Y') }}</p>
    </footer>
</body>
</html>
