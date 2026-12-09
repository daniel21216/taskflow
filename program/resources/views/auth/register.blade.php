<x-layout title="Регистрация">
    <div class="card bg-base-100 shadow-sm max-w-md mx-auto">
        <div class="card-body">
            <h1 class="card-title text-2xl">Регистрация</h1>

            <form action="{{ route('register') }}" method="POST" class="space-y-2">
                @csrf

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Имя</legend>
                    <input type="text" name="name" value="{{ old('name') }}" class="input w-full" required>
                    <x-error name="name" />
                </fieldset>

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Email</legend>
                    <input type="email" name="email" value="{{ old('email') }}" class="input w-full" required>
                    <x-error name="email" />
                </fieldset>

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Пароль</legend>
                    <input type="password" name="password" class="input w-full" required>
                    <x-error name="password" />
                </fieldset>

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Повторите пароль</legend>
                    <input type="password" name="password_confirmation" class="input w-full" required>
                </fieldset>

                <button type="submit" class="btn btn-primary w-full mt-4">Создать аккаунт</button>
            </form>

            <p class="text-sm text-center mt-2">
                Уже есть аккаунт? <a href="{{ route('login') }}" class="link link-primary">Войти</a>
            </p>
        </div>
    </div>
</x-layout>
