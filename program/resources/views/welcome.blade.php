<x-layout title="Главная">
    <div class="hero py-16">
        <div class="hero-content text-center">
            <div class="max-w-xl">
                <h1 class="text-5xl font-bold">TaskFlow</h1>
                <p class="py-6 text-lg opacity-80">
                    Простой трекер личных задач: статусы, приоритеты, сроки и уведомления.
                    Ваши задачи видите только вы.
                </p>

                @guest
                    <a href="{{ route('register') }}" class="btn btn-primary">Начать бесплатно</a>
                    <a href="{{ route('login') }}" class="btn btn-ghost">У меня уже есть аккаунт</a>
                @endguest

                @auth
                    <a href="{{ route('tasks.index') }}" class="btn btn-primary">Перейти к задачам</a>
                @endauth
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h2 class="card-title">Статусы</h2>
                <p>Следите за тем, что нужно сделать, что в работе и что уже готово.</p>
            </div>
        </div>
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h2 class="card-title">Сроки</h2>
                <p>Просроченные задачи подсвечиваются, чтобы ничего не потерялось.</p>
            </div>
        </div>
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h2 class="card-title">Уведомления</h2>
                <p>Сообщение о новой задаче приходит на почту и внутрь приложения.</p>
            </div>
        </div>
    </div>
</x-layout>
