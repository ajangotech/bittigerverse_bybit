@extends('layouts.app')

@section('content')
@push('styles')
<style>
    .droplets-hero { min-height:132px; display:flex; align-items:center; justify-content:space-between; gap:20px; padding:24px 28px; margin-bottom:24px; border-radius:18px; color:#fff; background:linear-gradient(125deg,#202939 0%,#30394a 62%,#243e5a 100%); }
    .droplets-hero-content { display:flex; flex-direction:column; align-items:flex-start; justify-content:center; min-width:0; }
    .droplets-hero h2 { font-size:2rem; letter-spacing:-.04em; margin:0 0 6px; line-height:1.15; }
    .droplets-hero p { margin:0; color:#CDD3DD; }
    .infrastructure-badge { display:inline-flex; align-items:center; gap:7px; padding:7px 10px; margin-bottom:12px; border-radius:999px; border:1px solid rgba(255,255,255,.12); background:rgba(255,255,255,.09); font-size:.72rem; font-weight:800; text-transform:uppercase; letter-spacing:.08em; line-height:1; }
    .infrastructure-badge::before { content:''; width:7px; height:7px; border-radius:50%; background:#66A3FF; box-shadow:0 0 0 4px rgba(102,163,255,.12); }
    .droplets-card { border-radius:16px; overflow:hidden; }
    .droplets-card-header { min-height:76px; display:flex; align-items:center; justify-content:space-between; gap:16px; padding:16px 20px; border-bottom:1px solid #EEF0F4; }
    .droplets-card-header h5 { margin:0; font-size:1rem; font-weight:800; }
    .droplet-name { display:flex; align-items:center; gap:10px; }
    .droplet-avatar { width:38px; height:38px; display:grid; place-items:center; border-radius:11px; background:#EDF4FF; color:#3977C7; }
    .resource-grid { display:grid; grid-template-columns:repeat(3,minmax(54px,1fr)); gap:6px; min-width:170px; }
    .resource-grid div { padding:7px 8px; border:1px solid #EEF0F4; border-radius:9px; background:#FAFBFC; text-align:center; }
    .resource-grid strong, .resource-grid small { display:block; }
    .resource-grid small { color:#98A2B3; font-size:.68rem; }
    .droplet-status { display:inline-flex; align-items:center; gap:7px; padding:5px 9px; border-radius:999px; font-size:.72rem; font-weight:800; }
    .droplet-status::before { content:''; width:6px; height:6px; border-radius:50%; background:currentColor; }
    .droplet-status.active { color:#168A59; background:#ECFDF3; }
    .droplet-status.off { color:#667085; background:#F2F4F7; }
    .droplet-status.other { color:#B54708; background:#FFFAEB; }
    .droplet-id { color:#667085; background:#F2F4F7; border-radius:999px; }
    @media (max-width:767.98px) { .droplets-hero { align-items:flex-start; flex-direction:column; padding:20px; } .droplets-card-header { align-items:flex-start; flex-direction:column; } }
</style>
@endpush

<div class="container-fluid px-0">
    <section class="droplets-hero" aria-label="Manage droplets header">
        <div class="droplets-hero-content">
            <div class="infrastructure-badge">DigitalOcean</div>
            <h2>Manage Droplets</h2>
            <p>Monitor infrastructure and manage server actions.</p>
        </div>
        <button type="button" class="btn btn-light px-4" onclick="location.reload()">
            <i class="bi bi-arrow-clockwise me-1"></i> Refresh
        </button>
    </section>

    @if(isset($error) && $error)
        <div class="alert alert-danger mb-4"><strong>DigitalOcean Error:</strong> {{ $error }}</div>
    @endif

    <div class="card droplets-card">
        <div class="card-header droplets-card-header">
            <div>
                <h5>Your Droplets</h5>
                <p class="text-muted mb-0 small">Cloud server inventory</p>
            </div>
            <span class="badge bg-dark">{{ count($droplets ?? []) }} Droplets</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Droplet</th>
                            <th>ID</th>
                            <th>Status</th>
                            <th>IP Address</th>
                            <th>Region</th>
                            <th>Resources</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($droplets ?? [] as $droplet)
                            @php
                                $publicIp = collect($droplet['networks']['v4'] ?? [])
                                    ->firstWhere('type', 'public')['ip_address'] ?? 'N/A';
                                $status = $droplet['status'] ?? 'unknown';
                                $statusClass = $status === 'active'
                                    ? 'active'
                                    : ($status === 'off' ? 'off' : 'other');
                            @endphp
                            <tr id="droplet-{{ $droplet['id'] }}">
                                <td>
                                    <div class="droplet-name">
                                        <span class="droplet-avatar"><i class="bi bi-server"></i></span>
                                        <div>
                                            <strong>{{ $droplet['name'] }}</strong>
                                            <small class="d-block text-muted">
                                                {{ $droplet['image']['distribution'] ?? 'Unknown OS' }} {{ $droplet['image']['version'] ?? '' }}
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge droplet-id">{{ $droplet['id'] }}</span></td>
                                <td><span class="droplet-status {{ $statusClass }}">{{ ucfirst($status) }}</span></td>
                                <td><code class="text-dark">{{ $publicIp }}</code></td>
                                <td>
                                    <strong>{{ $droplet['region']['name'] ?? 'N/A' }}</strong>
                                    <small class="d-block text-muted">{{ $droplet['region']['slug'] ?? '' }}</small>
                                </td>
                                <td>
                                    <div class="resource-grid">
                                        <div><strong>{{ $droplet['vcpus'] ?? '-' }}</strong><small>CPU</small></div>
                                        <div><strong>{{ number_format(($droplet['memory'] ?? 0) / 1024, 1) }}GB</strong><small>RAM</small></div>
                                        <div><strong>{{ $droplet['disk'] ?? '-' }}GB</strong><small>Disk</small></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown">
                                            <i class="bi bi-gear me-1"></i> Manage
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <button type="button" class="dropdown-item" onclick='restartDroplet({{ json_encode($droplet["id"]) }}, {{ json_encode($droplet["name"]) }})'>
                                                    <i class="bi bi-arrow-clockwise me-2"></i>Restart
                                                </button>
                                            </li>
                                            <li>
                                                <button type="button" class="dropdown-item text-danger" onclick='powerCycleDroplet({{ json_encode($droplet["id"]) }}, {{ json_encode($droplet["name"]) }})'>
                                                    <i class="bi bi-power me-2"></i>Power Cycle
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-server fs-2 d-block mb-3 text-muted"></i>
                                    <span class="text-muted">No DigitalOcean droplets found.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
    }

    async function runDropletAction(id, name, action, options) {
        const confirmed = await Swal.fire({
            title: options.title,
            text: options.text.replace(':name', name),
            icon: options.icon,
            showCancelButton: true,
            confirmButtonText: options.confirmText,
            confirmButtonColor: options.confirmColor
        });
        if (!confirmed.isConfirmed) return;

        try {
            const response = await fetch(`/dashboard/droplets/${id}/${action}`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken()
                }
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || `Failed to ${action} droplet.`);
            Swal.fire({ icon: 'success', title: options.successTitle, text: data.message });
        } catch (error) {
            Swal.fire({ icon: 'error', title: options.errorTitle, text: error.message });
        }
    }

    function restartDroplet(id, name) {
        return runDropletAction(id, name, 'restart', {
            title: 'Restart droplet?',
            text: 'Restart :name?',
            icon: 'question',
            confirmText: 'Restart',
            confirmColor: '#3977C7',
            successTitle: 'Restart initiated',
            errorTitle: 'Unable to restart'
        });
    }

    function powerCycleDroplet(id, name) {
        return runDropletAction(id, name, 'power-cycle', {
            title: 'Power cycle droplet?',
            text: 'Force a power cycle of :name?',
            icon: 'warning',
            confirmText: 'Power Cycle',
            confirmColor: '#D92D20',
            successTitle: 'Power cycle initiated',
            errorTitle: 'Unable to power cycle'
        });
    }
</script>
@endpush
@endsection