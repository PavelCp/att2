<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskAccessTest extends TestCase
{
    use RefreshDatabase;

    private function taskFor(User $user, string $title = 'Sarcina mea'): Task
    {
        $category = $user->categories()->create(['name' => 'Cat '.$user->id]);

        return $user->tasks()->create([
            'title' => $title,
            'id_category' => $category->id_category,
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/tasks')->assertRedirect('/login');
        $this->get('/categories')->assertRedirect('/login');
        $this->post('/tasks', [])->assertRedirect('/login');
    }

    public function test_root_redirects_guest_to_login_and_user_to_tasks(): void
    {
        $this->get('/')->assertRedirect('/login');

        $this->actingAs(User::factory()->create())->get('/')->assertRedirect('/tasks');
    }

    public function test_user_sees_only_own_tasks(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $this->taskFor($a, 'Task A');
        $this->taskFor($b, 'Task B');

        $this->actingAs($a)->get('/tasks')
            ->assertOk()
            ->assertSee('Task A')
            ->assertDontSee('Task B');
    }

    public function test_user_can_create_task_with_own_category(): void
    {
        $a = User::factory()->create();
        $cat = $a->categories()->create(['name' => 'Studii']);

        $this->actingAs($a)->post('/tasks', [
            'title' => 'Lucrare de laborator',
            'id_category' => $cat->id_category,
        ])->assertRedirect('/tasks');

        $this->assertDatabaseHas('tasks', ['title' => 'Lucrare de laborator', 'user_id' => $a->id]);
    }

    public function test_user_cannot_use_foreign_category(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $foreign = $b->categories()->create(['name' => 'Altă categorie']);

        $this->actingAs($a)->post('/tasks', [
            'title' => 'X',
            'id_category' => $foreign->id_category,
        ])->assertSessionHasErrors('id_category');

        $this->assertDatabaseMissing('tasks', ['title' => 'X']);
    }

    public function test_user_can_edit_toggle_and_delete_own_task(): void
    {
        $a = User::factory()->create();
        $task = $this->taskFor($a);

        $this->actingAs($a)->put("/tasks/{$task->id_task}", [
            'title' => 'Titlu nou',
            'id_category' => $task->id_category,
        ])->assertRedirect('/tasks');
        $this->assertSame('Titlu nou', $task->fresh()->title);

        $this->actingAs($a)->patch("/tasks/{$task->id_task}/toggle")->assertRedirect('/tasks');
        $this->assertTrue($task->fresh()->status);

        $this->actingAs($a)->delete("/tasks/{$task->id_task}")->assertRedirect('/tasks');
        $this->assertDatabaseMissing('tasks', ['id_task' => $task->id_task]);
    }

    public function test_user_cannot_touch_foreign_task(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $task = $this->taskFor($b, 'Task B');

        $this->actingAs($a)->get("/tasks/{$task->id_task}/edit")->assertForbidden();
        $this->actingAs($a)->put("/tasks/{$task->id_task}", [
            'title' => 'Hack',
            'id_category' => $task->id_category,
        ])->assertForbidden();
        $this->actingAs($a)->patch("/tasks/{$task->id_task}/toggle")->assertForbidden();
        $this->actingAs($a)->delete("/tasks/{$task->id_task}")->assertForbidden();

        $this->assertDatabaseHas('tasks', ['id_task' => $task->id_task, 'title' => 'Task B']);
    }

    public function test_user_cannot_touch_foreign_category(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $cat = $b->categories()->create(['name' => 'Cat B']);

        $this->actingAs($a)->get("/categories/{$cat->id_category}/edit")->assertForbidden();
        $this->actingAs($a)->delete("/categories/{$cat->id_category}")->assertForbidden();
        $this->actingAs($a)->get('/categories')->assertDontSee('Cat B');
    }

    public function test_after_logout_tasks_are_not_accessible(): void
    {
        $a = User::factory()->create();

        $this->actingAs($a)->post('/logout')->assertRedirect('/');
        $this->assertGuest();
        $this->get('/tasks')->assertRedirect('/login');
    }
}
