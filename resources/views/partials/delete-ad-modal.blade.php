{{--
    One confirmation dialog shared by every "Delete" button on a page.
    Buttons open it with data-bs-toggle="modal" data-bs-target="#deleteAdModal"
    and pass data-action (the ads.destroy URL) and data-title (the ad title).
--}}
<div class="modal fade" id="deleteAdModal" tabindex="-1" aria-labelledby="deleteAdModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="post" class="modal-content" id="deleteAdForm">
            @csrf
            @method('DELETE')
            <div class="modal-header border-0 pb-0">
                <h2 class="modal-title h5" id="deleteAdModalLabel"><i class="far fa-trash-alt text-danger me-2"></i>Delete this ad?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2"><strong id="deleteAdTitle"></strong></p>
                <p class="text-muted-souq mb-0">This permanently deletes the ad, its pictures and its likes. It cannot be undone. To hide it for now instead, edit it and set the status to <em>Withdrawn</em>.</p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger"><i class="far fa-trash-alt me-1"></i> Delete permanently</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script nonce="{{ Vite::cspNonce() }}">
document.getElementById('deleteAdModal').addEventListener('show.bs.modal', function (event) {
    var trigger = event.relatedTarget;
    document.getElementById('deleteAdForm').setAttribute('action', trigger.getAttribute('data-action'));
    document.getElementById('deleteAdTitle').textContent = trigger.getAttribute('data-title');
});
</script>
@endpush
