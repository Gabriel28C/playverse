<?php

namespace Tests\Feature;

use App\Models\Community;
use App\Models\Game;
use App\Models\Report;
use App\Models\Thread;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_users_can_report_threads(): void
    {
        $reporter = User::factory()->create();
        $thread = Thread::factory()->create([
            'community_id' => Community::factory()->create([
                'game_id' => Game::factory()->create()->id,
                'visibility' => 'public',
            ])->id,
        ]);

        $this->actingAs($reporter)->post(route('reports.store'), [
            'reportable_type' => 'thread',
            'reportable_id' => $thread->id,
            'reason' => array_key_first(config('playverse.report_reasons')),
            'details' => 'Este tema contiene spam repetido.',
        ])->assertRedirect();

        $this->assertDatabaseHas('reports', [
            'reporter_id' => $reporter->id,
            'reportable_type' => Thread::class,
            'reportable_id' => $thread->id,
            'status' => 'pending',
        ]);
    }

    public function test_duplicate_pending_reports_are_avoided(): void
    {
        $reporter = User::factory()->create();
        $thread = Thread::factory()->create([
            'community_id' => Community::factory()->create([
                'game_id' => Game::factory()->create()->id,
                'visibility' => 'public',
            ])->id,
        ]);

        $payload = [
            'reportable_type' => 'thread',
            'reportable_id' => $thread->id,
            'reason' => array_key_first(config('playverse.report_reasons')),
        ];

        $this->actingAs($reporter)->post(route('reports.store'), $payload)->assertRedirect();
        $this->actingAs($reporter)->post(route('reports.store'), $payload)->assertRedirect();

        $this->assertSame(1, Report::query()
            ->where('reporter_id', $reporter->id)
            ->where('reportable_id', $thread->id)
            ->count());
    }

    public function test_guests_cannot_submit_reports(): void
    {
        $thread = Thread::factory()->create();

        $this->post(route('reports.store'), [
            'reportable_type' => 'thread',
            'reportable_id' => $thread->id,
            'reason' => array_key_first(config('playverse.report_reasons')),
        ])->assertRedirect(route('login'));
    }
}
