<?php

use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskCreated;
use Illuminate\Support\Facades\Notification;

it('shows the home page', function () {
    $this->get('/')->assertOk();
});

it('redirects guests from tasks to the login page', function () {
    $this->get('/tasks')->assertRedirect(route('login'));
});

it('registers a user and logs them in', function () {
    $this->post('/register', [
        'name' => 'Ivan',
        'email' => 'ivan@example.com',
        'password' => 'secret123',
        'password_confirmation' => 'secret123',
    ])->assertRedirect(route('tasks.index'));

    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', ['email' => 'ivan@example.com']);
});

it('rejects registration with a short password', function () {
    $this->post('/register', [
        'name' => 'Ivan',
        'email' => 'ivan@example.com',
        'password' => '123',
        'password_confirmation' => '123',
    ])->assertSessionHasErrors('password');

    $this->assertGuest();
});

it('logs in and logs out', function () {
    $user = User::factory()->create(['password' => 'secret123']);

    $this->post('/login', ['email' => $user->email, 'password' => 'secret123'])
        ->assertRedirect(route('tasks.index'));
    $this->assertAuthenticatedAs($user);

    $this->delete('/logout')->assertRedirect(route('home'));
    $this->assertGuest();
});

it('does not log in with a wrong password', function () {
    $user = User::factory()->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('creates a task and notifies the owner', function () {
    Notification::fake();
    $user = User::factory()->create();

    $this->actingAs($user)->post('/tasks', [
        'title' => 'Сдать курсовую',
        'status' => 'todo',
        'priority' => 'high',
    ])->assertRedirect();

    $this->assertDatabaseHas('tasks', ['title' => 'Сдать курсовую', 'user_id' => $user->id]);
    Notification::assertSentTo($user, TaskCreated::class);
});

it('validates the task form', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/tasks', ['title' => '', 'status' => 'bad', 'priority' => 'low'])
        ->assertSessionHasErrors(['title', 'status']);
});

it('shows only the own tasks in the list', function () {
    $user = User::factory()->create();
    $mine = Task::factory()->for($user)->create(['title' => 'Моя задача']);
    $foreign = Task::factory()->create(['title' => 'Чужая задача']);

    $this->actingAs($user)->get('/tasks')
        ->assertSee($mine->title)
        ->assertDontSee($foreign->title);
});

it('returns 404 for foreign tasks', function () {
    $user = User::factory()->create();
    $foreign = Task::factory()->create();

    $this->actingAs($user)->get("/tasks/{$foreign->id}")->assertNotFound();
    $this->actingAs($user)->get("/tasks/{$foreign->id}/edit")->assertNotFound();
    $this->actingAs($user)->patch("/tasks/{$foreign->id}", [
        'title' => 'Взлом', 'status' => 'done', 'priority' => 'low',
    ])->assertNotFound();
    $this->actingAs($user)->delete("/tasks/{$foreign->id}")->assertNotFound();

    $this->assertDatabaseHas('tasks', ['id' => $foreign->id]);
});

it('updates and deletes an own task', function () {
    $user = User::factory()->create();
    $task = Task::factory()->for($user)->create();

    $this->actingAs($user)->patch("/tasks/{$task->id}", [
        'title' => 'Новое название', 'status' => 'in_progress', 'priority' => 'medium',
    ])->assertRedirect(route('tasks.show', $task));

    expect($task->fresh()->title)->toBe('Новое название');

    $this->actingAs($user)->delete("/tasks/{$task->id}")->assertRedirect(route('tasks.index'));
    $this->assertModelMissing($task);
});

it('marks a task as done', function () {
    $user = User::factory()->create();
    $task = Task::factory()->for($user)->create(['status' => TaskStatus::Todo]);

    $this->actingAs($user)->patch("/tasks/{$task->id}/complete")->assertRedirect();

    expect($task->fresh()->status)->toBe(TaskStatus::Done);
});
