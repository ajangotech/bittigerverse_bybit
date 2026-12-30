@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="dashboard-hero mb-4">
        <div>
            <p class="dashboard-eyebrow mb-2">Overview</p>
            <h2 class="mb-2">Good {{ now()->format('H') < 12 ? 'morning' : (now()->format('H') < 18 ? 'afternoon' : 'evening') }}, {{ auth()->user()->first_name ?? 'User' }}</h2>
            <p class="mb-0">Monitor your Bybit activity and manage your workspace.</p>
        </div>
        <button id="refreshBtn" class="btn btn-brand" type="button">
            <span id="refreshSpinner" class="spinner-border spinner-border-sm d-none me-2" aria-hidden="true"></span>
            <i id="refreshIcon" class="bi bi-arrow-clockwise me-2"></i>
            <span id="refreshText">Refresh data</span>
        </button>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon metric-icon-orange"><i class="bi bi-megaphone"></i></div>
                <div>
                    <span>Live advertisements</span>
                    <strong id="adsCount">—</strong>
                </div>
                <span id="adsTrend" class="metric-trend">Loading</span>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon metric-icon-blue"><i class="bi bi-people"></i></div>
                <div>
                    <span>{{ auth()->user()->role === 'admin' ? 'Total users' : 'Workspace status' }}</span>
                    <strong>{{ auth()->user()->role === 'admin' ? $usersCount : 'Active' }}</strong>
                </div>
                <span class="metric-trend metric-trend-neutral">Account</span>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon metric-icon-green"><i class="bi bi-check2-circle"></i></div>
                <div>
                    <span>Payment automation</span>
                    <strong id="automationMetric">Checking</strong>
                </div>
                <span class="metric-trend metric-trend-neutral">30 sec</span>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-icon metric-icon-purple"><i class="bi bi-shield-check"></i></div>
                <div>
                    <span>API connection</span>
                    <strong id="apiStatus">Checking</strong>
                </div>
                <span id="apiStatusDot" class="metric-dot"></span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card dashboard-card h-100">
                <div class="card-header dashboard-card-header">
                    <div>
                        <h5 class="mb-1">Live advertisements</h5>
                        <p class="text-muted mb-0 small">Active marketplace inventory from Bybit</p>
                    </div>
                    <a href="/dashboard/ads" class="btn btn-light btn-sm px-3">Manage ads <i class="bi bi-arrow-up-right ms-1"></i></a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table dashboard-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Market</th>
                                    <th>Price</th>
                                    <th>Trading limit</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="adsTableBody">
                                <tr>
                                    <td colspan="4" class="table-state">
                                        <div class="spinner-border spinner-border-sm me-2 text-warning" role="status"></div>
                                        Loading advertisements...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer dashboard-card-footer">
                    <span id="lastUpdated" class="text-muted small">Waiting for API response</span>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card dashboard-card mb-4">
                <div class="card-header dashboard-card-header">
                    <div>
                        <h5 class="mb-1">Quick actions</h5>
                        <p class="text-muted mb-0 small">Frequently used tools</p>
                    </div>
                </div>
                <div class="card-body quick-actions">
                    @if (auth()->user()->role === 'admin')
                        <a href="/dashboard/users" class="quick-action">
                            <span class="quick-action-icon"><i class="bi bi-person-gear"></i></span>
                            <span><strong>Manage users</strong><small>Roles and account access</small></span>
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    @endif
                    <a href="/dashboard/ads" class="quick-action">
                        <span class="quick-action-icon"><i class="bi bi-sliders"></i></span>
                        <span><strong>Manage advertisements</strong><small>Create and update ads</small></span>
                        <i class="bi bi-chevron-right"></i>
                    </a>
                    <a href="{{ route('dashboard.mark-paid') }}" class="quick-action">
                        <span class="quick-action-icon"><i class="bi bi-credit-card-2-front"></i></span>
                        <span><strong>Mark as paid</strong><small>Configure payment automation</small></span>
                        <i class="bi bi-chevron-right"></i>
                    </a>
                    <a href="{{ route('dashboard.competitorpro') }}" class="quick-action">
                        <span class="quick-action-icon"><i class="bi bi-graph-up-arrow"></i></span>
                        <span><strong>Competitor Pro</strong><small>Review market pricing</small></span>
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </div>
            </div>

            <div class="card account-card">
                <div class="account-card-icon"><i class="bi bi-person-circle"></i></div>
                <div>
                    <span>Signed in account</span>
                    <strong>{{ auth()->user()->email }}</strong>
                    <small>{{ ucfirst(auth()->user()->role) }} workspace</small>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection


{{-- ===================== --}}
{{-- STYLES --}}
{{-- ===================== --}}
@push('styles')
<style>
    .dashboard-hero {
        min-height:150px; display:flex; align-items:center; justify-content:space-between; gap:24px;
        padding:28px 32px; border-radius:18px; color:#fff;
        background:linear-gradient(120deg,#202939 0%,#30394a 58%,#3d4656 100%);
        box-shadow:0 16px 35px rgba(27,39,58,.12);
    }
    .dashboard-hero h2 { font-size:clamp(1.55rem,3vw,2.15rem); font-weight:750; letter-spacing:-.035em; }
    .dashboard-hero p { color:#C9D0DB; }
    .dashboard-eyebrow { color:#F7B17D; font-size:.72rem; font-weight:800; text-transform:uppercase; letter-spacing:.14em; }
    .btn-brand { min-height:44px; border:0; border-radius:11px; padding:.65rem 1rem; color:#fff; background:linear-gradient(135deg,#E37216,#C85A0C); box-shadow:0 8px 18px rgba(227,114,22,.22); }
    .btn-brand:hover { color:#fff; background:linear-gradient(135deg,#EF8127,#C55309); }
    .metric-card {
        min-height:112px; height:100%; display:flex; align-items:center; gap:14px; position:relative;
        padding:20px; border:1px solid #E8EBF1; border-radius:16px; background:#fff;
        box-shadow:0 8px 24px rgba(38,48,65,.045);
    }
    .metric-card > div:nth-child(2) { display:flex; flex-direction:column; min-width:0; }
    .metric-card > div:nth-child(2) span { color:#7A8494; font-size:.78rem; white-space:nowrap; }
    .metric-card > div:nth-child(2) strong { font-size:1.42rem; margin-top:3px; letter-spacing:-.03em; }
    .metric-icon { width:44px; height:44px; border-radius:12px; display:grid; place-items:center; flex:0 0 44px; font-size:1.15rem; }
    .metric-icon-orange { background:#FFF1E5; color:#D56A13; }
    .metric-icon-blue { background:#EDF4FF; color:#3977C7; }
    .metric-icon-green { background:#EAF8F1; color:#23845A; }
    .metric-icon-purple { background:#F3EEFF; color:#7356C7; }
    .metric-trend { position:absolute; right:12px; top:12px; padding:4px 7px; border-radius:999px; color:#23845A; background:#EAF8F1; font-size:.66rem; font-weight:700; }
    .metric-trend-neutral { color:#667085; background:#F2F4F7; }
    .metric-dot { position:absolute; right:16px; top:16px; width:8px; height:8px; border-radius:50%; background:#98A2B3; }
    .metric-dot.online { background:#12B76A; box-shadow:0 0 0 4px #ECFDF3; }
    .metric-dot.offline { background:#F04438; box-shadow:0 0 0 4px #FEF3F2; }
    .dashboard-card { border-radius:16px; overflow:hidden; }
    .dashboard-card-header { min-height:74px; display:flex; align-items:center; justify-content:space-between; gap:16px; padding:16px 20px; background:#fff; border-bottom:1px solid #EEF0F4; }
    .dashboard-card-header h5 { font-size:1rem; font-weight:800; }
    .dashboard-table { border-collapse:separate; border-spacing:0; }
    .dashboard-table thead th { height:46px; padding:.6rem 1.25rem; color:#8A93A2; background:#F9FAFB; border-bottom:1px solid #EEF0F4; font-size:.68rem; text-transform:uppercase; letter-spacing:.08em; }
    .dashboard-table tbody td { padding:.95rem 1.25rem; border-bottom:1px solid #F0F2F5; font-size:.86rem; }
    .dashboard-table tbody tr:last-child td { border-bottom:0; }
    .dashboard-table tbody tr { transition:.15s ease; }
    .dashboard-table tbody tr:hover { background:#FCFCFD; }
    .dashboard-table .table-state { height:180px; text-align:center; color:#7A8494; }
    .market-cell { display:flex; align-items:center; gap:10px; }
    .market-avatar { width:34px; height:34px; display:grid; place-items:center; border-radius:10px; background:#FFF3E8; color:#D56A13; font-size:.78rem; font-weight:800; }
    .status-pill { display:inline-flex; align-items:center; gap:7px; padding:5px 9px; border-radius:999px; font-size:.72rem; font-weight:750; }
    .status-pill::before { content:''; width:6px; height:6px; border-radius:50%; background:currentColor; }
    .status-online { color:#168A59; background:#ECFDF3; }
    .status-offline { color:#667085; background:#F2F4F7; }
    .status-warning { color:#B54708; background:#FFFAEB; }
    .dashboard-card-footer { min-height:48px; display:flex; align-items:center; padding:.65rem 1.25rem; background:#fff; border-top:1px solid #F0F2F5; }
    .quick-actions { display:flex; flex-direction:column; gap:6px; }
    .quick-action { display:grid; grid-template-columns:42px minmax(0,1fr) 16px; align-items:center; gap:12px; padding:10px 8px; border-radius:12px; color:#344054; text-decoration:none; transition:.16s ease; }
    .quick-action:hover { background:#F8F9FB; color:#C95D10; transform:translateX(2px); }
    .quick-action-icon { width:42px; height:42px; display:grid; place-items:center; border-radius:11px; background:#F2F4F7; color:#667085; }
    .quick-action strong, .quick-action small { display:block; }
    .quick-action strong { font-size:.84rem; }
    .quick-action small { color:#98A2B3; margin-top:2px; }
    .account-card { min-height:92px; display:flex; align-items:center; gap:14px; padding:16px; border-radius:16px; background:linear-gradient(135deg,#FFF8F1,#FFF); }
    .account-card-icon { width:44px; height:44px; display:grid; place-items:center; border-radius:50%; background:#FFE5CF; color:#C95D10; font-size:1.45rem; }
    .account-card div:last-child { min-width:0; display:flex; flex-direction:column; }
    .account-card span { color:#98A2B3; font-size:.72rem; }
    .account-card strong { max-width:220px; overflow:hidden; text-overflow:ellipsis; font-size:.84rem; }
    .account-card small { color:#667085; margin-top:3px; }
    @media (max-width:767.98px) {
        .dashboard-hero { align-items:flex-start; flex-direction:column; padding:24px; }
        .dashboard-hero .btn { width:100%; }
        .metric-card { min-height:104px; }
    }
</style>
@endpush


{{-- ===================== --}}
{{-- SCRIPT --}}
{{-- ===================== --}}
@push('scripts')
<script>
const API_URL = "{{ auth()->user()->api_url }}";
const API_KEY = "{{ auth()->user()->bybit_api_key }}";
const API_SECRET = "{{ auth()->user()->bybit_api_secret }}";
let adsData = [];

function setLoading(state) {
    const btn = document.getElementById("refreshBtn");
    const text = document.getElementById("refreshText");
    const spinner = document.getElementById("refreshSpinner");
    const icon = document.getElementById("refreshIcon");
    btn.disabled = state;
    if (state) {
        spinner.classList.remove("d-none");
        icon.classList.add("d-none");
        text.innerText = "Refreshing...";
    } else {
        spinner.classList.add("d-none");
        icon.classList.remove("d-none");
        text.innerText = "Refresh data";
    }
}

async function loadAds() {
    setLoading(true);
    try {
        const res = await fetch(`${API_URL}/ads`, {
            method: "POST",
            headers: { "Content-Type": "application/json", "Accept": "application/json" },
            body: JSON.stringify({ api_key: API_KEY, api_secret: API_SECRET })
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.error || data.message || "API request failed");
        adsData = data?.result?.items || [];
        renderTable();
        document.getElementById("adsCount").innerText = adsData.length;
        document.getElementById("adsTrend").innerText = adsData.length ? "Live" : "Empty";
        document.getElementById("apiStatus").innerText = "Connected";
        document.getElementById("apiStatusDot").className = "metric-dot online";
        document.getElementById("lastUpdated").innerText =
            "Last updated " + new Date().toLocaleTimeString([], { hour: "2-digit", minute: "2-digit" });
    } catch (err) {
        console.error(err);
        document.getElementById("adsTableBody").innerHTML = `
            <tr>
                <td colspan="4" class="table-state text-danger">
                    <i class="bi bi-exclamation-circle me-2"></i>Unable to reach the Bybit API
                </td>
            </tr>
        `;
        document.getElementById("adsCount").innerText = "—";
        document.getElementById("adsTrend").innerText = "Unavailable";
        document.getElementById("apiStatus").innerText = "Disconnected";
        document.getElementById("apiStatusDot").className = "metric-dot offline";
        document.getElementById("lastUpdated").innerText = "API request failed";
    }
    setLoading(false);
}

function renderTable() {
    const tbody = document.getElementById("adsTableBody");
    if (!adsData.length) {
        tbody.innerHTML = `
            <tr>
                <td colspan="4" class="table-state">
                    <i class="bi bi-inbox fs-4 d-block mb-2"></i>No advertisements found
                </td>
            </tr>
        `;
        return;
    }
    tbody.innerHTML = "";
    adsData.forEach(ad => {
        const status = ad.showStatus || (ad.isOnline ? "ONLINE" : "OFFLINE");
        const statusClass = status === "ONLINE" ? "status-online"
            : status === "HIDDEN" ? "status-warning" : "status-offline";
        const pair = `${escapeHtml(ad.tokenId || "—")}/${escapeHtml(ad.currencyId || "—")}`;
        const price = formatNumber(ad.price);
        const minAmount = formatNumber(ad.minAmount);
        const maxAmount = formatNumber(ad.maxAmount);
        tbody.innerHTML += `
            <tr>
                <td>
                    <div class="market-cell">
                        <span class="market-avatar">${escapeHtml((ad.tokenId || "—").slice(0, 2))}</span>
                        <div><div class="fw-bold">${pair}</div><small class="text-muted">${escapeHtml(ad.id || "No ID")}</small></div>
                    </div>
                </td>
                <td>
                    <span class="fw-bold">${price}</span>
                </td>
                <td>
                    <span class="text-muted">${minAmount} – ${maxAmount}</span>
                </td>
                <td>
                    <span class="status-pill ${statusClass}">${escapeHtml(status)}</span>
                </td>
            </tr>
        `;
    });
}

function formatNumber(value) {
    const number = Number(value);
    return Number.isFinite(number) ? number.toLocaleString(undefined, { maximumFractionDigits: 8 }) : "—";
}

function escapeHtml(value) {
    const element = document.createElement("div");
    element.textContent = String(value);
    return element.innerHTML;
}

async function loadAutomationStatus() {
    try {
        const response = await fetch("/dashboard/mark-paid/status", { headers: { "Accept": "application/json" } });
        const data = await response.json();
        document.getElementById("automationMetric").innerText = data.enabled ? "Running" : "Stopped";
    } catch (error) {
        document.getElementById("automationMetric").innerText = "Unavailable";
    }
}

document.addEventListener("DOMContentLoaded", () => {
    loadAds();
    loadAutomationStatus();
});
document.getElementById("refreshBtn").addEventListener("click", loadAds);
</script>
@endpush
