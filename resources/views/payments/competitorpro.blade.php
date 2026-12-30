@extends('layouts.app')

@section('content')
<div id="toast" class="app-toast"></div>

@push('styles')
<style>
    .competitor-pro-hero {
        display:flex; align-items:center; justify-content:space-between; gap:20px;
        min-height:132px; padding:24px 28px; margin-bottom:24px;
        border-radius:18px; color:#fff;
        background:linear-gradient(125deg,#202939 0%,#30394a 62%,#4a3a24 100%);
    }
    .competitor-pro-hero h2 { font-size:2rem; letter-spacing:-.04em; margin:0 0 6px; }
    .competitor-pro-hero p { margin:0; color:#CDD3DD; }
    .mode-badge { display:inline-flex; align-items:center; gap:7px; padding:7px 10px; border-radius:999px; background:rgba(255,255,255,.09); border:1px solid rgba(255,255,255,.12); font-size:.72rem; font-weight:800; text-transform:uppercase; letter-spacing:.08em; }
    .mode-badge::before { content:''; width:7px; height:7px; border-radius:50%; background:#F7B17D; box-shadow:0 0 0 4px rgba(247,177,125,.12); }
    .tracking-card, .ad-card { height:100%; border-radius:16px; overflow:hidden; }
    .tracking-card .card-header, .ad-card .card-header { min-height:72px; display:flex; align-items:center; justify-content:space-between; padding:16px 20px; background:#fff; border-bottom:1px solid #EEF0F4; }
    .tracking-card .card-header h5, .ad-card .card-header h5 { margin:0; font-size:1rem; font-weight:800; }
    .pro-pill { color:#A94E13; background:#FFF1E5; border:1px solid #F8D7BE; }
    .ad-detail-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
    .ad-detail { min-height:68px; display:flex; flex-direction:column; justify-content:center; padding:12px 14px; border-radius:12px; border:1px solid #EEF0F4; background:#FAFBFC; }
    .ad-detail small { color:#8A93A2; margin-bottom:4px; }
    .ad-detail strong { color:#344054; }
    .control-panel { border:1px solid #EEF0F4; border-radius:14px; background:#FAFBFC; }
    .control-panel.live { border-color:#F6D2B4; background:#FFF9F4; }
    .price-monitor { display:flex; align-items:flex-end; justify-content:space-between; gap:16px; }
    .price-monitor small { color:#8A93A2; }
    .price-monitor strong { display:block; font-size:1.75rem; letter-spacing:-.04em; color:#C95D10; }
    .tracking-state { display:inline-flex; align-items:center; gap:7px; padding:6px 9px; border-radius:999px; color:#667085; background:#F2F4F7; font-size:.72rem; font-weight:800; }
    .tracking-state::before { content:''; width:7px; height:7px; border-radius:50%; background:currentColor; }
    .tracking-state.active { color:#168A59; background:#ECFDF3; }
    .tracking-toggle { min-height:48px; border-radius:12px; font-weight:800; }
    .plus-panel { border:1px solid #F2C79E; border-radius:14px; background:#FFF9F4; }
    .interval-panel { border:1px solid #EEF0F4; border-radius:14px; background:#FAFBFC; }
    .form-range { accent-color:#E37216; }
    .last-error { max-height:72px; overflow:auto; }
    @media (max-width:767.98px) {
        .competitor-pro-hero { align-items:flex-start; flex-direction:column; }
        .ad-detail-grid { grid-template-columns:1fr; }
    }
</style>
@endpush

<div class="container-fluid px-0">
    <div class="competitor-pro-hero">
        <div>
            <div class="mode-badge mb-3">Competitor Pro</div>
            <h2>TOPPER Price Control</h2>
            <p>Automatically track the TOPPER limit and keep your selected advertisement synchronized.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-5">
            <div class="card ad-card">
                <div class="card-header">
                    <h5>My Advertisement</h5>
                    <span class="badge pro-pill">Updates selected ad</span>
                </div>
                <div class="card-body">
                    <label class="form-label" for="competitorAdsSelect">Select advertisement</label>
                    <select class="form-select form-select-lg mb-4" id="competitorAdsSelect">
                        <option value="">Loading advertisements...</option>
                    </select>

                    <input type="hidden" id="adId">
                    <div class="ad-detail-grid">
                        <div class="ad-detail"><small>Active Ad</small><strong id="activeAdLabel">---</strong></div>
                        <div class="ad-detail"><small>Market</small><strong id="pairText">---</strong></div>
                        <div class="ad-detail"><small>Current Price</small><strong id="currentPrice" class="text-success">---</strong></div>
                        <div class="ad-detail"><small>Status</small><strong id="statusText">---</strong></div>
                        <div class="ad-detail"><small>Minimum</small><strong id="minText">---</strong></div>
                        <div class="ad-detail"><small>Maximum</small><strong id="maxText">---</strong></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-7">
            <div class="card tracking-card">
                <div class="card-header">
                    <h5>Competitor Pro Tracking</h5>
                    <span id="trackingHeaderState" class="tracking-state">Stopped</span>
                </div>
                <div class="card-body">
                    <select class="form-select form-select-lg mb-3" id="merchantSelect">
                        <option value="">Select advertisement first</option>
                    </select>

                    <div class="control-panel live p-3 mb-3">
                        <div class="price-monitor">
                            <div>
                                <small>TOPPER-BTC Limit</small>
                                <strong id="merchantPrice">---</strong>
                            </div>
                            <div class="text-end">
                                <small class="d-block mb-1">Tracking</small>
                                <span id="trackingStatus" class="tracking-state">Stopped</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <small class="text-muted">Time to re-edit</small>
                            <strong id="plusCountdownText" class="text-danger">---</strong>
                        </div>
                    </div>

                    <button type="button" id="trackingToggleBtn" class="btn btn-success tracking-toggle w-100 mb-3" disabled>
                        <i class="bi bi-play-fill me-1"></i> Start Tracking
                    </button>

                    <div class="plus-panel p-3 mb-3">
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="plusModeToggle">
                            <label class="form-check-label fw-bold" for="plusModeToggle">Enable Competitor Plus</label>
                        </div>
                        <label class="form-label small text-muted" for="plusTimer">Re-edit timer</label>
                        <select class="form-select" id="plusTimer">
                            <option value="60000">1.0 Minutes</option>
                            <option value="90000">1.5 Minutes</option>
                            <option value="120000">2.0 Minutes</option>
                            <option value="150000">2.5 Minutes</option>
                            <option value="180000" selected>3.0 Minutes</option>
                            <option value="210000">3.5 Minutes</option>
                            <option value="240000">4.0 Minutes</option>
                            <option value="270000">4.5 Minutes</option>
                            <option value="300000">5.0 Minutes</option>
                            <option value="330000">5.5 Minutes</option>
                            <option value="360000">6.0 Minutes</option>
                            <option value="390000">6.5 Minutes</option>
                            <option value="420000">7.0 Minutes</option>
                        </select>
                    </div>

                    <div class="interval-panel p-3">
                        <h6 class="fw-bold mb-3">Refresh Intervals</h6>
                        <label class="small text-muted mb-1" for="topperIntervalSlider">TOPPER Price Refresh</label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="range" min="0.2" max="10" step="0.1" id="topperIntervalSlider" value="1" class="form-range flex-grow-1">
                            <strong id="topperIntervalLabel" class="text-nowrap" style="min-width:72px">1.0 sec</strong>
                        </div>
                    </div>

                    <div id="lastError" class="last-error small text-danger mt-3 d-none"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const API_URL = @json(auth()->user()->api_url);
    const API_KEY = @json(auth()->user()->bybit_api_key);
    const API_SECRET = @json(auth()->user()->bybit_api_secret);
    const CSRF = @json(csrf_token());

    const adsSelect = document.getElementById('competitorAdsSelect');
    const merchantSelect = document.getElementById('merchantSelect');
    const trackingToggleBtn = document.getElementById('trackingToggleBtn');
    const plusModeToggle = document.getElementById('plusModeToggle');
    const plusTimer = document.getElementById('plusTimer');
    const countdownEl = document.getElementById('plusCountdownText');
    const topperIntervalSlider = document.getElementById('topperIntervalSlider');
    const topperIntervalLabel = document.getElementById('topperIntervalLabel');

    let adsData = [];
    let activeAd = null;
    let topperPrice = null;
    let selectedMerchantId = null;
    let selectedMerchantName = null;
    let lastMerchantPrice = null;
    let lastSuccessfulUpdateTime = Date.now();
    let plusCountdownRemainingMs = 0;
    let plusCountdownLastTick = Date.now();
    let previousPlusTimerMs = 180000;
    let tracking = false;
    let updatingAd = false;
    let targetAdPrice = null;
    let topperAbortController = null;
    let topperIntervalId = null;
    let topperIntervalSec = 1;
    let plusFetching = false;

    function toast(message, type = 'success') {
        const element = document.getElementById('toast');
        element.innerHTML = escapeHtml(message);
        element.className = `app-toast show ${type}`;
        setTimeout(() => element.className = 'app-toast', 3000);
    }

    function escapeHtml(value) {
        const element = document.createElement('div');
        element.textContent = String(value);
        return element.innerHTML;
    }

    function formatNumber(value) {
        const number = Number(value);
        return Number.isFinite(number)
            ? number.toLocaleString(undefined, { maximumFractionDigits: 8 })
            : '---';
    }

    function setTrackingState(active, label = null) {
        tracking = active;
        const trackingStatus = document.getElementById('trackingStatus');
        const headerState = document.getElementById('trackingHeaderState');
        trackingStatus.textContent = label || (active ? 'Active' : 'Stopped');
        trackingStatus.className = active ? 'tracking-state active' : 'tracking-state';
        headerState.textContent = label || (active ? 'Active' : 'Stopped');
        headerState.className = active ? 'tracking-state active' : 'tracking-state';
        trackingToggleBtn.disabled = false;
        trackingToggleBtn.className = active
            ? 'btn btn-danger tracking-toggle w-100 mb-3'
            : 'btn btn-success tracking-toggle w-100 mb-3';
        trackingToggleBtn.innerHTML = active
            ? '<i class="bi bi-stop-fill me-1"></i> Stop Tracking'
            : '<i class="bi bi-play-fill me-1"></i> Start Tracking';
    }

    function renderAd(ad) {
        if (!ad) {
            document.getElementById('activeAdLabel').textContent = '---';
            document.getElementById('pairText').textContent = '---';
            document.getElementById('currentPrice').textContent = '---';
            document.getElementById('statusText').textContent = '---';
            document.getElementById('minText').textContent = '---';
            document.getElementById('maxText').textContent = '---';
            return;
        }
        document.getElementById('activeAdLabel').textContent = `#${ad.id}`;
        document.getElementById('pairText').textContent = `${ad.tokenId}/${ad.currencyId}`;
        document.getElementById('currentPrice').textContent = formatNumber(ad.price);
        document.getElementById('statusText').textContent = ad.status || '---';
        document.getElementById('minText').textContent = formatNumber(ad.minAmount);
        document.getElementById('maxText').textContent = formatNumber(ad.maxAmount);
    }

    async function loadAds() {
        try {
            const response = await fetch(`${API_URL}/ads`, {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
                body: JSON.stringify({api_key: API_KEY, api_secret: API_SECRET})
            });
            const data = await response.json();
            adsData = data?.result?.items || [];
            adsSelect.innerHTML = '<option value="">Select Advertisement</option>';
            adsData.forEach(ad => {
                const option = document.createElement('option');
                option.value = ad.id;
                option.textContent = `${ad.tokenId}/${ad.currencyId} | ${ad.price}`;
                adsSelect.appendChild(option);
            });
        } catch (error) {
            toast('Failed to load advertisements.', 'error');
        }
    }

    async function competitorProRequest(url, payload = null) {
        const options = {
            method: payload === null ? 'GET' : 'POST',
            headers: {'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF}
        };
        if (payload !== null) {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(payload);
        }
        const response = await fetch(url, options);
        const data = await response.json();
        if (!response.ok) throw new Error(data.message || data.error || 'Request failed.');
        return data;
    }

    function currentStatePayload(extra = {}) {
        return {
            ad_payload: activeAd || {},
            merchant_id: selectedMerchantId || 'TOPPER-BTC',
            merchant_name: selectedMerchantName || 'TOPPER-BTC',
            plus_mode: plusModeToggle.checked,
            timer_ms: parseInt(plusTimer.value) || 180000,
            topper_interval_ms: Math.round(topperIntervalSec * 1000),
            latest_topper_price: topperPrice,
            last_merchant_price: lastMerchantPrice,
            ...extra
        };
    }

    async function saveState(extra = {}) {
        try {
            await competitorProRequest('/dashboard/competitorpro/save', currentStatePayload(extra));
        } catch (error) {
            console.error('Failed to save Competitor Pro state:', error);
        }
    }

    async function loadState() {
        try {
            const data = await competitorProRequest('/dashboard/competitorpro/status');
            const tracker = data.tracker;
            if (!tracker) return;

            plusModeToggle.checked = Boolean(tracker.plus_mode);
            if (tracker.timer_ms) plusTimer.value = String(tracker.timer_ms);
            previousPlusTimerMs = parseInt(plusTimer.value) || 180000;
            plusCountdownRemainingMs = previousPlusTimerMs;
            plusCountdownLastTick = Date.now();
            if (tracker.topper_interval_ms) {
                topperIntervalSec = Math.max(.2, Math.min(10, Number(tracker.topper_interval_ms) / 1000));
                topperIntervalSlider.value = String(topperIntervalSec);
                topperIntervalLabel.textContent = `${topperIntervalSec.toFixed(1)} sec`;
            }
            topperPrice = tracker.latest_topper_price ? Number(tracker.latest_topper_price) : null;
            lastMerchantPrice = tracker.last_merchant_price ? Number(tracker.last_merchant_price) : null;

            const storedAd = tracker.ad_payload || {};
            if (storedAd.id) {
                adsSelect.value = String(storedAd.id);
                adsSelect.dispatchEvent(new Event('change'));
            }

            if (tracker.tracking) {
                selectedMerchantId = tracker.merchant_id || 'TOPPER-BTC';
                selectedMerchantName = tracker.merchant_name || 'TOPPER-BTC';
                setTrackingState(true);
                saveState();
            }
        } catch (error) {
            console.error('Failed to restore Competitor Pro state:', error);
        }
    }

    function abortTopperRequest() {
        if (topperAbortController) {
            topperAbortController.abort();
            topperAbortController = null;
        }
    }

    async function fetchTopperPrice() {
        if (!activeAd || updatingAd) return null;

        abortTopperRequest();
        topperAbortController = new AbortController();
        try {
            const response = await fetch(`${API_URL}/ad-price-limit`, {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF},
                signal: topperAbortController.signal,
                body: JSON.stringify({
                    api_key: API_KEY,
                    api_secret: API_SECRET,
                    id: activeAd.id,
                    price: '999999999',
                    priceType: activeAd.priceType ?? 0,
                    premium: activeAd.premium ?? 0,
                    minAmount: activeAd.minAmount,
                    maxAmount: activeAd.maxAmount,
                    remark: activeAd.remark || '',
                    lastQuantity: activeAd.lastQuantity,
                    quantity: activeAd.lastQuantity,
                    paymentPeriod: activeAd.paymentPeriod,
                    paymentTerms: activeAd.paymentTerms,
                    tradingPreferenceSet: activeAd.tradingPreferenceSet
                })
            });
            const data = await response.json();
            if (String(activeAd.id) !== String(adsSelect.value)) return null;

            const price = Number(data?.maximum_price ?? data?.price);
            if (data?.status === true && Number.isFinite(price) && price > 0) {
                topperPrice = price;
                lastMerchantPrice = lastMerchantPrice ?? price;
                document.getElementById('merchantPrice').textContent = formatNumber(price);
                merchantSelect.innerHTML =
                    `<option value="TOPPER-BTC" data-price="${price}" data-name="TOPPER-BTC">⭐ TOPPER-BTC | ${formatNumber(price)}</option>`;
                selectedMerchantId = 'TOPPER-BTC';
                selectedMerchantName = 'TOPPER-BTC';
                trackingToggleBtn.disabled = false;
                document.getElementById('lastError').classList.add('d-none');
                saveState();

                if (tracking) await applyTopperTracking(price);
                return price;
            }

            const errorMessage = data?.error || data?.ret_msg || 'Unable to read the TOPPER price limit.';
            document.getElementById('lastError').textContent = errorMessage;
            document.getElementById('lastError').classList.remove('d-none');
            return null;
        } catch (error) {
            if (error.name !== 'AbortError') {
                document.getElementById('lastError').textContent = error.message;
                document.getElementById('lastError').classList.remove('d-none');
            }
            return null;
        }
    }

    async function updateAdPrice(newPrice) {
        if (!activeAd) {
            toast('Please select an advertisement first.', 'error');
            return;
        }

        const normalizedPrice = Number(newPrice);
        targetAdPrice = normalizedPrice;
        if (updatingAd) return;
        updatingAd = true;
        abortTopperRequest();

        while (tracking) {
            const priceToUpdate = Number(targetAdPrice);
            const payload = {
                ...activeAd,
                price: priceToUpdate,
                api_key: API_KEY,
                api_secret: API_SECRET
            };

            try {
                const response = await fetch(`${API_URL}/update-ad`, {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
                    body: JSON.stringify(payload)
                });
                const result = await response.json();
                const code = result?.ret_code ?? result?.retCode;
                const success = response.ok && (
                    result?.status === true ||
                    result?.result ||
                    code === 0 ||
                    code === undefined
                ) && !result?.error;

                if (success) {
                    activeAd.price = priceToUpdate;
                    document.getElementById('currentPrice').textContent = formatNumber(priceToUpdate);
                    lastMerchantPrice = priceToUpdate;
                    lastSuccessfulUpdateTime = Date.now();
                    plusCountdownRemainingMs = parseInt(plusTimer.value) || 180000;
                    plusCountdownLastTick = Date.now();
                    document.getElementById('trackingStatus').textContent = 'Synced';
                    document.getElementById('trackingStatus').className = 'tracking-state active';
                    document.getElementById('lastError').classList.add('d-none');
                    toast(`Advertisement updated to ${formatNumber(priceToUpdate)}`);
                    saveState();
                    break;
                }

                document.getElementById('lastError').textContent =
                    result?.error || result?.ret_msg || `Update failed with HTTP ${response.status}`;
                document.getElementById('lastError').classList.remove('d-none');
                await new Promise(resolve => setTimeout(resolve, 100));
            } catch (error) {
                document.getElementById('lastError').textContent = error.message;
                document.getElementById('lastError').classList.remove('d-none');
                await new Promise(resolve => setTimeout(resolve, 100));
            }
        }
        updatingAd = false;
    }

    async function applyTopperTracking(price) {
        if (!tracking || !Number.isFinite(price)) return;

        document.getElementById('merchantPrice').textContent = formatNumber(price);
        if (plusModeToggle.checked) {
            if (plusFetching) return;

            if (price > lastMerchantPrice) {
                setTrackingState(true, 'Syncing upwards');
                lastMerchantPrice = price;
                await updateAdPrice(price);
            } else if (plusCountdownRemainingMs <= 0) {
                plusFetching = true;
                setTrackingState(true, 'Re-syncing limit');
                const freshPrice = await fetchTopperPrice();
                if (freshPrice && freshPrice !== price) {
                    await updateAdPrice(freshPrice);
                } else {
                    lastSuccessfulUpdateTime = Date.now();
                    await updateAdPrice(price);
                }
                plusFetching = false;
            } else {
                setTrackingState(true, `At limit (${formatNumber(lastMerchantPrice)})`);
            }
        } else {
            if (price <= lastMerchantPrice) {
                setTrackingState(true, `At TOPPER limit (${formatNumber(lastMerchantPrice)})`);
            } else {
                setTrackingState(true, 'Syncing to TOPPER limit');
                lastMerchantPrice = price;
                await updateAdPrice(price);
            }
        }
    }

    adsSelect.addEventListener('change', async function () {
        activeAd = adsData.find(ad => String(ad.id) === String(this.value)) || null;
        setTrackingState(false);
        trackingToggleBtn.disabled = !activeAd;
        renderAd(activeAd);
        topperPrice = null;
        lastMerchantPrice = null;
        if (!activeAd) {
            merchantSelect.innerHTML = '<option value="">Select advertisement first</option>';
            document.getElementById('merchantPrice').textContent = '---';
            saveState();
            return;
        }
        selectedMerchantId = 'TOPPER-BTC';
        selectedMerchantName = 'TOPPER-BTC';
        merchantSelect.innerHTML = '<option value="TOPPER-BTC">⭐ TOPPER-BTC | Loading...</option>';
        lastSuccessfulUpdateTime = Date.now();
        plusCountdownRemainingMs = parseInt(plusTimer.value) || 180000;
        plusCountdownLastTick = Date.now();
        saveState();
        await fetchTopperPrice();
    });

    merchantSelect.addEventListener('change', function () {
        if (!this.value) return;
        selectedMerchantId = 'TOPPER-BTC';
        selectedMerchantName = 'TOPPER-BTC';
        saveState();
        toast('TOPPER-BTC selected. Press Start Tracking.');
    });

    trackingToggleBtn.addEventListener('click', async function () {
        if (!activeAd) {
            toast('Please select an advertisement first.', 'error');
            return;
        }
        if (!tracking) {
            if (topperPrice === null) {
                await fetchTopperPrice();
            }
            if (topperPrice === null) {
                toast('The TOPPER limit could not be loaded.', 'error');
                return;
            }
            setTrackingState(true);
            lastSuccessfulUpdateTime = Date.now();
            plusCountdownRemainingMs = parseInt(plusTimer.value) || 180000;
            plusCountdownLastTick = Date.now();
            await competitorProRequest('/dashboard/competitorpro/toggle', currentStatePayload({tracking: true}));
            await updateAdPrice(topperPrice);
            toast('Competitor Pro tracking started.');
        } else {
            setTrackingState(false);
            await competitorProRequest('/dashboard/competitorpro/toggle', currentStatePayload({tracking: false}));
            toast('Competitor Pro tracking stopped.', 'error');
        }
    });

    plusModeToggle.addEventListener('change', function () {
        lastSuccessfulUpdateTime = Date.now();
        plusCountdownRemainingMs = parseInt(plusTimer.value) || 180000;
        plusCountdownLastTick = Date.now();
        saveState();
        toast(this.checked ? 'Competitor Plus enabled.' : 'Competitor Plus disabled.');
    });

    plusTimer.addEventListener('change', function () {
        const newTimerMs = parseInt(plusTimer.value) || 180000;

        if (tracking && plusModeToggle.checked) {
            plusCountdownRemainingMs += newTimerMs;
        } else {
            plusCountdownRemainingMs = newTimerMs;
            plusCountdownLastTick = Date.now();
        }

        previousPlusTimerMs = newTimerMs;
        lastSuccessfulUpdateTime = Date.now();
        saveState();
    });

    topperIntervalSlider.addEventListener('input', function () {
        topperIntervalSec = parseFloat(this.value) || 1;
        topperIntervalLabel.textContent = `${topperIntervalSec.toFixed(1)} sec`;
        if (topperIntervalId) clearInterval(topperIntervalId);
        topperIntervalId = setInterval(fetchTopperPrice, topperIntervalSec * 1000);
        saveState();
    });

    setInterval(() => {
        if (tracking && plusModeToggle.checked) {
            const now = Date.now();
            const tickElapsed = now - plusCountdownLastTick;
            plusCountdownRemainingMs = Math.max(0, plusCountdownRemainingMs - tickElapsed);
            plusCountdownLastTick = now;

            if (plusCountdownRemainingMs > 0) {
                const mins = Math.floor(plusCountdownRemainingMs / 60000);
                const secs = Math.floor((plusCountdownRemainingMs % 60000) / 1000);
                countdownEl.textContent = `${mins}m ${secs}s`;
            } else {
                countdownEl.textContent = 'Resyncing...';
            }
        } else {
            countdownEl.textContent = '---';
        }
    }, 1000);

    topperIntervalId = setInterval(fetchTopperPrice, topperIntervalSec * 1000);

    loadAds().finally(loadState);
});
</script>
@endsection
