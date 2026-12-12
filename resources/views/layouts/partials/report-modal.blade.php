<div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('reports.store') }}">
                @csrf
                <input type="hidden" name="reportable_type" value="thread">
                <input type="hidden" name="reportable_id" value="">

                <div class="modal-header">
                    <div>
                        <h2 class="modal-title h5 mb-1" id="reportModalLabel">Denunciar contenido</h2>
                        <p class="fs-8 text-muted mb-0">Ayúdanos a mantener PlayVerse un lugar seguro.</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body">
                    <div class="pv-rules-box mb-3">
                        <p class="text-muted mb-0">
                            Estás denunciando <strong data-report-context>este contenido</strong>. Nuestro equipo de moderación lo revisará.
                        </p>
                    </div>

                    <div class="mb-3">
                        <label for="reportReason" class="form-label">Motivo</label>
                        <select class="form-select" id="reportReason" name="reason" required>
                            @foreach (config('playverse.report_reasons') as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="reportDetails" class="form-label">Detalles <span class="text-muted fw-normal">(opcional)</span></label>
                        <textarea class="form-control" id="reportDetails" name="details" rows="3" maxlength="1000" placeholder="Cuéntanos qué ocurrió..."></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-soft" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger-soft">
                        <i class="bi bi-flag"></i> Enviar denuncia
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
