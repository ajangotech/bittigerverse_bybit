@extends('layouts.app')

@section('content')
<div id="toast" class="app-toast"></div>

@push('styles')
<style>
    .switch-hero {
        min-height:132px; display:flex; align-items:center; justify-content:space-between; gap:20px;
        padding:24px 28px; margin-bottom:24px; border-radius:18px; color:#fff;
        background:linear-gradient(125deg,#202939 0%,#30394a 62%,#243e5a 100%);
    }
    .switch-hero h2 { font-size:2rem; letter-spacing:-.04em; margin:0 0 6px; }
    .switch-hero p { margin:0; color:#CDD3DD; }
    .switch-badge { display:inline-flex; align-items:center; gap:7px; padding:7px 10px; border-radius:999px; border:1px solid rgba(255,255,255,.12); background:rgba(255,255,255,.09); font-size:.72rem; font-weight:800; text-transform:uppercase; letter-spacing:.08em; }
    .switch-badge::before { content:''; width:7px; height:7px; border-radius:50%; background:#66A3FF; box-shadow:0 0 0 4px rgba(102,163,255,.12); }
    .switch-card { height:100%; border-radius:16px; overflow:hidden; transition:.18s ease; }
    .switch-card:hover { border-color:#DDE3EC; box-shadow:0 14px 34px rgba(38,48,65,.075) !important; transform:translateY(-1px); }
    .switch-card .card-header { min-height:72px; display:flex; align-items:center; justify-content:space-between; padding:16px 20px; background:linear-gradient(180deg,#fff,#FCFDFE); border-bottom:1px solid #EEF0F4; }
    .switch-card .card-header h5 { margin:0; font-size:1rem; font-weight:800; }
    .switch-pill { color:#3977C7; background:#EDF4FF; border:1px solid #CFE0FB; }
    .ad-detail-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
    .ad-detail { min-height:68px; display:flex; flex-direction:column; justify-content:center; padding:12px 14px; border:1px solid #EEF0F4; border-radius:12px; background:#FAFBFC; }
    .ad-detail small { color:#8A93A2; margin-bottom:4px; }
    .ad-detail strong { color:#344054; }
    .switch-panel { border:1px solid #F2C79E; border-radius:14px; background:#FFF9F4; }
    .switch-panel .form-check-input:checked { background-color:#168A59; border-color:#168A59; }
    .switch-panel .form-check-input:focus { box-shadow:0 0 0 4px rgba(22,138,89,.12); border-color:#168A59; }
    .automation-monitor { border:1px solid #DDE8F8; border-radius:14px; background:#F7FAFF; }
    .automation-status { display:inline-flex; align-items:center; gap:7px; min-height:24px; padding:6px 9px; border-radius:999px; color:#667085; background:#F2F4F7; font-size:.72rem; font-weight:800; }
    .automation-status::before { content:''; width:7px; height:7px; border-radius:50%; background:currentColor; }
    .automation-status.active { color:#168A59; background:#ECFDF3; }
    .automation-status.offline { color:#D92D20; background:#FEF3F2; }
    .countdown-box { min-height:76px; display:flex; flex-direction:column; justify-content:center; padding:12px 14px; border:1px solid #EEF0F4; border-radius:12px; background:#FAFBFC; }
    .countdown-box strong { color:#C95D10; font-size:1.15rem; }
    .app-toast { position:fixed; right:24px; bottom:24px; z-index:1090; max-width:min(360px,calc(100vw - 48px)); padding:13px 16px; border-radius:12px; color:#fff; background:#344054; box-shadow:0 14px 34px rgba(27,39,58,.22); opacity:0; transform:translateY(16px); pointer-events:none; transition:.22s ease; }
    .app-toast.show { opacity:1; transform:translateY(0); }
    .app-toast.success { background:#168A59; }
    .app-toast.error { background:#344054; border-left:4px solid #E37216; }
    @media (max-width:767.98px) { .switch-hero { align-items:flex-start; flex-direction:column; } .ad-detail-grid { grid-template-columns:1fr; } }
</style>
@endpush

<div class="container-fluid px-0">
    <div class="switch-hero">
        <div>
            <div class="switch-badge mb-3">Automation</div>
            <h2>Ad Status Switcher</h2>
            <p>Control advertisement availability with configurable ON and OFF cycles.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-5">
            <div class="card switch-card">
                <div class="card-header">
                    <h5>My Advertisement</h5>
                    <span class="badge switch-pill">Selected ad</span>
                </div>
                <div class="card-body">
                    <label class="form-label" for="adsSelect">Select advertisement</label>
                    <select class="form-select form-select-lg mb-4" id="adsSelect">
                        <option value="">Loading advertisements...</option>
                    </select>
                    <input type="hidden" id="adId">
                    <div class="ad-detail-grid">
                        <div class="ad-detail"><small>Pair</small><strong id="pairText">---</strong></div>
                        <div class="ad-detail"><small>Status</small><strong id="statusText">---</strong></div>
                        <div class="ad-detail"><small>Current Price</small><strong id="currentPrice" class="text-success">---</strong></div>
                        <div class="ad-detail"><small>Minimum</small><strong id="minText">---</strong></div>
                        <div class="ad-detail"><small>Maximum</small><strong id="maxText">---</strong></div>
                        <div class="ad-detail"><small>Selected Ad</small><strong id="displayAdId">---</strong></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-7">
            <div class="card switch-card">
                <div class="card-header">
                    <h5>Auto-Switch Configuration</h5>
                    <span id="headerAutomationState" class="automation-status">Stopped</span>
                </div>
                <div class="card-body">
                    <div class="switch-panel p-3 mb-3">
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="switcherModeToggle">
                            <label class="form-check-label fw-bold text-dark" for="switcherModeToggle">
                                Enable Ad Status Auto-Switcher
                            </label>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label small text-muted mb-1" for="onDuration">Turn ON after</label>
                                <input type="number" class="form-control form-control-sm" id="onDuration" value="5" min="1">
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-muted mb-1" for="offDuration">Turn OFF after</label>
                                <input type="number" class="form-control form-control-sm" id="offDuration" value="2" min="1">
                            </div>
                        </div>
                    </div>
                    <div class="automation-monitor p-3">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <div class="countdown-box"><small class="text-muted">Automation</small><strong id="schedulerState">Stopped</strong></div>
                            </div>
                            <div class="col-md-4">
                                <div class="countdown-box"><small class="text-muted">Selected Ad</small><strong id="displayAdId2">---</strong></div>
                            </div>
                            <div class="col-md-4">
                                <div class="countdown-box"><small class="text-muted">Next Action</small><strong id="schedulerCountdown">---</strong></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const API_URL = "{{ auth()->user()->api_url }}";
        const API_KEY = "{{ auth()->user()->bybit_api_key }}";
        const API_SECRET = "{{ auth()->user()->bybit_api_secret }}";

        const adsSelect = document.getElementById('adsSelect');
        const switcherToggle = document.getElementById('switcherModeToggle');
        const onDurationInput = document.getElementById('onDuration');
        const offDurationInput = document.getElementById('offDuration');
        const countdownEl = document.getElementById('schedulerCountdown');
        const schedulerStateEl = document.getElementById('schedulerState');

        let adsData = [];
        let cycleStartTime = Date.now();
        let isCurrentlyActive = false; 

        let activeAd = null;
        let tracking = false;
        let updatingAd = false;

        const sleep = (ms) => new Promise(resolve => setTimeout(resolve, ms));

        function syncAutomationLabels(state, active = false) {
            const header = document.getElementById('headerAutomationState');
            if (!header) return;
            header.textContent = state;
            header.className = active
                ? 'automation-status active'
                : (String(state).includes('OFFLINE') ? 'automation-status offline' : 'automation-status');
            const displayAdId2 = document.getElementById('displayAdId2');
            if (displayAdId2) {
                displayAdId2.textContent = activeAd?.id || '---';
            }
        }

        function toast(message, type = 'success') {
            const t = document.getElementById('toast');
            t.innerHTML = message;
            t.className = `app-toast show ${type}`;
            setTimeout(() => { t.className = 'app-toast'; }, 3000);
        }

        if (switcherToggle) {
            switcherToggle.addEventListener('change', function() {
                if (this.checked) {
                    if (!activeAd) {
                        this.checked = false;
                        toast('Please select an Advertisement first.', 'error');
                        return;
                    }
                    cycleStartTime = Date.now();
                    isCurrentlyActive = true; 
                    tracking = true;
                    schedulerStateEl.innerHTML = 'ONLINE (ON)';
                    schedulerStateEl.className = 'fw-bold text-success';
                    syncAutomationLabels('ONLINE (ON)', true);
                    syncAutomationLabels('ONLINE (ON)', true);
                    toast('Ad Auto-Switcher Started');
                    updateAdStatus('ONLINE');
                } else {
                    tracking = false;
                    schedulerStateEl.innerHTML = 'Stopped';
                    schedulerStateEl.className = 'fw-bold text-muted';
                    syncAutomationLabels('Stopped', false);
                    toast('Ad Auto-Switcher Stopped');
                }
            });
        }

        async function loadAds() {
            try {
                const res = await fetch(`${API_URL}/ads`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ api_key: API_KEY, api_secret: API_SECRET })
                });
                const data = await res.json();
                adsData = data?.result?.items || [];

                adsSelect.innerHTML = `<option value="">Select Advertisement</option>`;
                adsData.forEach(ad => {
                    adsSelect.innerHTML += `
                        <option value="${ad.id}">
                            ${ad.tokenId}/${ad.currencyId} | Price: ${ad.price} | Status: ${ad.status}
                        </option>
                    `;
                });
            } catch (e) {
                toast('Failed to load advertisements.', 'error');
            }
        }
        loadAds();

        adsSelect.addEventListener('change', function () {
            const adId = this.value;
            activeAd = adsData.find(x => String(x.id) === String(adId));

            if (!activeAd) {
                tracking = false;
                if (switcherToggle) switcherToggle.checked = false;
                document.getElementById('pairText').innerHTML = '---';
                document.getElementById('currentPrice').innerHTML = '---';
                document.getElementById('minText').innerHTML = '---';
                document.getElementById('maxText').innerHTML = '---';
                document.getElementById('statusText').innerHTML = '---';
                document.getElementById('displayAdId').innerHTML = '---';
                syncAutomationLabels('Stopped', false);
                return;
            }

            document.getElementById('adId').value = activeAd.id;
            document.getElementById('displayAdId').innerHTML = activeAd.id;
            syncAutomationLabels(switcherToggle.checked ? 'ONLINE (ON)' : 'Stopped', switcherToggle.checked);
            document.getElementById('pairText').innerHTML = `${activeAd.tokenId}/${activeAd.currencyId}`;
            document.getElementById('currentPrice').innerHTML = activeAd.price;
            document.getElementById('minText').innerHTML = activeAd.minAmount;
            document.getElementById('maxText').innerHTML = activeAd.maxAmount;
            document.getElementById('statusText').innerHTML = activeAd.status ?? '---';

            if (switcherToggle.checked) {
                cycleStartTime = Date.now();
                isCurrentlyActive = true;
                tracking = true;
                schedulerStateEl.innerHTML = 'ONLINE (ON)';
                schedulerStateEl.className = 'fw-bold text-success';
                updateAdStatus('ONLINE');
            }
        });

        async function processScheduler() {
            if (!tracking || !activeAd || !switcherToggle.checked) return;

            const onMs = (parseFloat(onDurationInput.value) || 5) * 60000;
            const offMs = (parseFloat(offDurationInput.value) || 2) * 60000;
            const elapsed = Date.now() - cycleStartTime;

            if (isCurrentlyActive) {
                if (elapsed >= onMs) {
                    toast(`Ad #${activeAd.id}: ON duration ended. Switching OFF...`, 'error');
                    isCurrentlyActive = false;
                    cycleStartTime = Date.now();
                    schedulerStateEl.innerHTML = 'OFFLINE (OFF)';
                    schedulerStateEl.className = 'fw-bold text-danger';
                    syncAutomationLabels('OFFLINE (OFF)', false);
                    await updateAdStatus('OFFLINE');
                }
            } else {
                if (elapsed >= offMs) {
                    toast(`Ad #${activeAd.id}: OFF duration ended. Switching ON...`, 'success');
                    isCurrentlyActive = true;
                    cycleStartTime = Date.now();
                    schedulerStateEl.innerHTML = 'ONLINE (ON)';
                    schedulerStateEl.className = 'fw-bold text-success';
                    await updateAdStatus('ONLINE');
                }
            }
        }

        async function updateAdStatus(targetState) {
            if (!activeAd || updatingAd) return;
            updatingAd = true;

            while (true) {
                const currentAd = adsData.find(x => String(x.id) === String(activeAd.id));
                if (!currentAd) {
                    updatingAd = false;
                    return;
                }

                try {
                    let endpoint = `${API_URL}/update-ad`;
                    let payload = {
                        ...currentAd,
                        api_key: API_KEY,
                        api_secret: API_SECRET
                    };

                    if (targetState === 'OFFLINE') {
                        endpoint = `${API_URL}/remove-ad`;
                        payload = {
                            itemId: currentAd.id,
                            api_key: API_KEY,
                            api_secret: API_SECRET
                        };
                    } else {
                        payload.actionType = "ACTIVE";
                    }

                    const res = await fetch(endpoint, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(payload)
                    });

                    const result = await res.json();

                    if (res.ok && !result.error) {
                        currentAd.status = targetState;
                        activeAd.status = targetState;
                        document.getElementById('statusText').innerHTML = targetState;
                        syncAutomationLabels(targetState === 'OFFLINE' ? 'OFFLINE (OFF)' : 'ONLINE (ON)', targetState === 'ONLINE');
                        toast(`Ad #${activeAd.id} status successfully switched to ${targetState}`);
                        break;
                    } else {
                        toast('Retrying status switch...', 'error');
                        await sleep(1000);
                    }
                } catch (e) {
                    toast('Network error. Retrying...', 'error');
                    await sleep(1000);
                }
            }
            updatingAd = false;
        }

        setInterval(() => {
            if (tracking && activeAd && switcherToggle.checked) {
                processScheduler();

                const onMs = (parseFloat(onDurationInput.value) || 5) * 60000;
                const offMs = (parseFloat(offDurationInput.value) || 2) * 60000;
                const limitMs = isCurrentlyActive ? onMs : offMs;
                const elapsed = Date.now() - cycleStartTime;
                const timeLeft = Math.max(0, limitMs - elapsed);

                const mins = Math.floor(timeLeft / 60000);
                const secs = Math.floor((timeLeft % 60000) / 1000);
                countdownEl.innerHTML = `${mins}m ${secs}s (${isCurrentlyActive ? 'Turn OFF in' : 'Turn ON in'})`;
            } else {
                countdownEl.innerHTML = '---';
            }
        }, 1000);

    });
</script>