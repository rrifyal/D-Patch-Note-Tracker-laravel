@if (session('success') || session('error'))
    <div class="toast-region" id="toast-region" aria-live="polite">
        <div class="toast {{ session('error') ? 'toast-error' : 'toast-success' }}" role="{{ session('error') ? 'alert' : 'status' }}" data-toast>
            <span>{{ session('error') ?? session('success') }}</span>
            <button type="button" class="toast-close" data-toast-close aria-label="Tutup notifikasi">&times;</button>
        </div>
    </div>
@endif
