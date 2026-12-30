@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h5 class="fw-bold mb-1">Mark as Paid Automation</h5>
                    <p class="text-muted mb-0">Automatically checks pending orders every 30 seconds.</p>
                </div>
                <button id="toggleAutomation" type="button" class="btn btn-secondary px-4">
                    <span class="spinner-border spinner-border-sm d-none me-2" role="status"></span>
                    <span id="toggleText">Loading...</span>
                </button>
            </div>

            <div class="alert alert-info d-flex align-items-center" role="alert">
                <i class="bi bi-info-circle-fill me-2"></i>
                <div>
                    Keep Laravel's scheduler running with <code>php artisan schedule:work</code>.
                    Turning this off stops automatic checks immediately.
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="border rounded-4 p-3 h-100">
                        <small class="text-muted">Automation</small>
                        <div id="stateBadge" class="fw-bold fs-5 text-secondary">Loading</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="border rounded-4 p-3 h-100">
                        <small class="text-muted">Last Checked</small>
                        <div id="lastChecked" class="fw-bold">---</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="border rounded-4 p-3 h-100">
                        <small class="text-muted">Orders Checked</small>
                        <div id="checkedCount" class="fw-bold">0</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="border rounded-4 p-3 h-100">
                        <small class="text-muted">Marked Paid</small>
                        <div id="markedCount" class="fw-bold text-success">0</div>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between border rounded-4 p-3">
                <div>
                    <div class="small text-muted">Latest Status</div>
                    <div id="latestStatus" class="fw-bold">Waiting for status...</div>
                    <div id="latestError" class="small text-danger d-none"></div>
                </div>
                <button id="runNow" type="button" class="btn btn-outline-dark">
                    <i class="bi bi-arrow-repeat me-1"></i> Run Now
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const toggleButton = document.getElementById('toggleAutomation');
    const toggleText = document.getElementById('toggleText');
    const runButton = document.getElementById('runNow');
    let enabled = false;

    async function apiRequest(url, options = {}) {
        const response = await fetch(url, {
            ...options,
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                ...(options.headers || {}),
            },
        });
        const data = await response.json();
        if (!response.ok) {
            throw new Error(data.error || data.message || 'Request failed.');
        }
        return data;
    }

    function formatDate(value) {
        if (!value) return 'Never';
        return new Date(value).toLocaleString();
    }

    function render(data) {
        const automation = data.automation || {};
        enabled = Boolean(data.enabled);

        toggleButton.className = enabled
            ? 'btn btn-danger px-4'
            : 'btn btn-success px-4';
        toggleText.textContent = enabled ? 'Turn Off' : 'Turn On';
        toggleButton.dataset.enabled = enabled ? '1' : '0';

        document.getElementById('stateBadge').textContent = enabled ? 'ON - Running' : 'OFF - Stopped';
        document.getElementById('stateBadge').className = enabled
            ? 'fw-bold fs-5 text-success'
            : 'fw-bold fs-5 text-secondary';
        document.getElementById('lastChecked').textContent = formatDate(automation.last_checked_at);
        document.getElementById('checkedCount').textContent = automation.checked_count ?? 0;
        document.getElementById('markedCount').textContent = automation.marked_count ?? 0;
        document.getElementById('latestStatus').textContent =
            (automation.last_status || 'idle').toUpperCase();

        const errorElement = document.getElementById('latestError');
        if (automation.last_error) {
            errorElement.textContent = automation.last_error;
            errorElement.classList.remove('d-none');
        } else {
            errorElement.classList.add('d-none');
        }
    }

    async function refreshStatus() {
        try {
            const data = await apiRequest('/dashboard/mark-paid/status');
            render(data);
        } catch (error) {
            document.getElementById('latestStatus').textContent = 'Status unavailable';
            document.getElementById('latestError').textContent = error.message;
            document.getElementById('latestError').classList.remove('d-none');
        }
    }

    toggleButton.addEventListener('click', async () => {
        toggleButton.disabled = true;
        toggleButton.querySelector('.spinner-border').classList.remove('d-none');
        try {
            const data = await apiRequest('/dashboard/mark-paid/toggle', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ enabled: !enabled }),
            });
            render(data);
        } catch (error) {
            alert(error.message);
        } finally {
            toggleButton.disabled = false;
            toggleButton.querySelector('.spinner-border').classList.add('d-none');
        }
    });

    runButton.addEventListener('click', async () => {
        runButton.disabled = true;
        try {
            const data = await apiRequest('/dashboard/mark-paid/run', {
                method: 'POST',
            });
            render({ enabled: Boolean(data.automation?.enabled), automation: data.automation });
        } catch (error) {
            alert(error.message);
        } finally {
            runButton.disabled = false;
        }
    });

    refreshStatus();
    setInterval(refreshStatus, 5000);
});
</script>
@endsection
