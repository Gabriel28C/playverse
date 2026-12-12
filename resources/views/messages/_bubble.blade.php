@php($mine = $message->sender_id === $authUser->id)
<div class="pv-message-row {{ $mine ? 'pv-message-row-mine' : '' }}" data-message-id="{{ $message->id }}">
    @if (! $mine)
        <x-avatar :user="$message->sender" size="sm" />
    @endif
    <div>
        <div class="pv-bubble">{{ $message->body }}</div>
        <div class="d-flex align-items-center gap-2 pv-bubble-time {{ $mine ? 'justify-content-end' : '' }}">
            <span>{{ $message->created_at->format('H:i') }}</span>
            @if ($mine)
                <i class="bi {{ $message->read_at ? 'bi-check2-all text-cyan' : 'bi-check2' }}" title="{{ $message->read_at ? 'Leído' : 'Enviado' }}"></i>
            @else
                <button
                    type="button"
                    class="btn btn-link p-0 pv-bubble-time text-decoration-none"
                    data-report-type="direct_message"
                    data-report-id="{{ $message->id }}"
                    data-report-label="este mensaje"
                    title="Denunciar mensaje"
                    aria-label="Denunciar mensaje"
                ><i class="bi bi-flag"></i></button>
            @endif
        </div>
    </div>
</div>
