<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\AuditLog;
use App\Models\Media;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_content_creation_is_audited(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->post(route('admin.activities.store'), [
            'title' => 'Actividad auditada',
            'type' => 'actividad',
            'is_active' => '1',
            'sort_order' => 0,
        ]);

        $activity = Activity::query()->where('title', 'Actividad auditada')->firstOrFail();
        $log = AuditLog::query()->latest('id')->firstOrFail();

        $this->assertSame('creado', $log->action);
        $this->assertSame($admin->id, $log->user_id);
        $this->assertSame(Activity::class, $log->auditable_type);
        $this->assertSame($activity->id, $log->auditable_id);
        $this->assertSame('Actividad auditada', $log->changes['after']['title']);
        $this->assertArrayNotHasKey('created_by', $log->changes['after']);
        $this->assertArrayNotHasKey('created_at', $log->changes['after']);
        $this->assertNotNull($log->created_at);
    }

    public function test_admin_updates_record_before_and_after_values_without_actor_metadata(): void
    {
        $admin = User::factory()->create();
        $activity = Activity::factory()->create(['title' => 'Original']);

        $this->actingAs($admin)->put(route('admin.activities.update', $activity), [
            'title' => 'Actualizada',
            'type' => 'actividad',
            'is_active' => '1',
            'sort_order' => 0,
        ]);

        $log = AuditLog::query()->latest('id')->firstOrFail();

        $this->assertSame('actualizado', $log->action);
        $this->assertSame('Original', $log->changes['before']['title']);
        $this->assertSame('Actualizada', $log->changes['after']['title']);
        $this->assertArrayNotHasKey('updated_by', $log->changes['before']);
        $this->assertArrayNotHasKey('updated_by', $log->changes['after']);
        $this->assertArrayNotHasKey('updated_at', $log->changes['after']);
    }

    public function test_unpublishing_a_post_is_audited(): void
    {
        $admin = User::factory()->create();
        $post = Post::factory()->create(['is_active' => true]);

        $this->actingAs($admin)
            ->patch(route('admin.posts.toggle', $post))
            ->assertRedirect();

        $log = AuditLog::query()->latest('id')->firstOrFail();

        $this->assertSame('despublicado', $log->action);
        $this->assertTrue($log->changes['before']['is_active']);
        $this->assertFalse($log->changes['after']['is_active']);
    }

    public function test_media_creation_is_audited_as_an_upload(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin);
        $media = Media::factory()->create(['uploaded_by' => $admin->id]);

        $log = AuditLog::query()->latest('id')->firstOrFail();

        $this->assertSame('subido', $log->action);
        $this->assertSame(Media::class, $log->auditable_type);
        $this->assertSame($media->id, $log->auditable_id);
        $this->assertSame($media->path, $log->changes['after']['path']);
    }

    public function test_audit_index_is_read_only_and_lists_changes(): void
    {
        $admin = User::factory()->create();
        AuditLog::factory()->create([
            'user_id' => $admin->id,
            'action' => 'creado',
            'auditable_type' => Activity::class,
            'auditable_id' => 99,
            'changes' => ['before' => [], 'after' => ['title' => 'Cambio visible']],
        ]);

        $response = $this->actingAs($admin)->get(route('admin.audit.index'));

        $response->assertOk();
        $response->assertSee('Auditoría de cambios');
        $response->assertSee($admin->name);
        $response->assertSee('creado');
        $response->assertSee('Actividad');
        $response->assertSee('Cambio visible');
        $this->assertFalse(Route::has('admin.audit.edit'));
        $this->assertFalse(Route::has('admin.audit.destroy'));
    }

    public function test_changes_are_not_audited_without_an_authenticated_user(): void
    {
        Activity::factory()->create();

        $this->assertDatabaseCount('audit_logs', 0);
    }
}
