<x-layout title="Вход">
    <div class="card bg-base-100 shadow-sm max-w-md mx-auto">
        <div class="card-body">
            <h1 class="card-title text-2xl">Вход</h1>

            <form action="{{ route('login') }}" method="POST" class="space-y-2">
                @csrf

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

                <label class="label cursor-pointer justify-start gap-2">
                    <input type="checkbox" name="remember" value="1" class="checkbox checkbox-sm">
                    Запомнить меня
                </label>

                <button type="submit" class="btn btn-primary w-full mt-4">Войти</button>
            </form>

            <p class="text-sm text-center mt-2">
                Нет аккаунта? <a href="{{ route('register') }}" class="link link-primary">Зарегистрироваться</a>
            </p>
        </div>
    </div>
</x-layout>
