<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReportRequest;
use App\Models\DirectMessage;
use App\Models\Reply;
use App\Models\Report;
use App\Models\Thread;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Gate;

class ReportController extends Controller
{
    public function store(StoreReportRequest $request)
    {
        $reporter = $request->user();
        $type = $request->string('reportable_type')->toString();
        $id = $request->integer('reportable_id');

        $model = match ($type) {
            'thread' => Thread::findOrFail($id),
            'reply' => Reply::with('thread.community')->findOrFail($id),
            'direct_message' => DirectMessage::findOrFail($id),
            'user' => User::findOrFail($id),
        };

        $this->authorizeReport($reporter, $type, $model);

        $existing = Report::query()
            ->where('reporter_id', $reporter->id)
            ->where('reportable_type', $model::class)
            ->where('reportable_id', $model->id)
            ->where('status', 'pending')
            ->exists();

        if ($existing) {
            return back()->with('info', 'Ya enviaste una denuncia sobre este contenido. Nuestro equipo la revisará.');
        }

        $report = Report::create([
            'reporter_id' => $reporter->id,
            'reportable_type' => $model::class,
            'reportable_id' => $model->id,
            'reason' => $request->input('reason'),
            'details' => $request->input('details'),
            'status' => 'pending',
        ]);

        User::query()->where('is_admin', true)->get()->each(function (User $admin) use ($reporter) {
            NotificationService::send(
                $admin,
                $reporter,
                'report',
                'Nueva denuncia recibida',
                $reporter->name.' envió una denuncia que requiere revisión.',
                route('admin.reports.index'),
            );
        });

        return back()->with('success', 'Gracias por cuidar la comunidad. Tu denuncia fue enviada al equipo de moderación.');
    }

    private function authorizeReport(User $reporter, string $type, mixed $model): void
    {
        match ($type) {
            'thread' => Gate::authorize('view', $model),
            'reply' => Gate::authorize('view', $model->thread),
            'direct_message' => abort_unless(
                in_array($reporter->id, [$model->sender_id, $model->recipient_id], true),
                403
            ),
            'user' => abort_if($reporter->is($model), 422, 'No puedes denunciar tu propio perfil.'),
        };
    }
}
