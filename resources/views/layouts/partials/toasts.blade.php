@if(session()->has('success') || session()->has('error') || session()->has('info') || session()->has('warning'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof window.showToast !== 'function') return;
        @if(session('success'))
            window.showToast(@json(session('success')), 'success');
        @endif
        @if(session('error'))
            window.showToast(@json(session('error')), 'danger');
        @endif
        @if(session('warning'))
            window.showToast(@json(session('warning')), 'warning');
        @endif
        @if(session('info'))
            window.showToast(@json(session('info')), 'info');
        @endif
    });
</script>
@endif

