@extends('layouts.app')

@section('content')

<div id="toast" class="app-toast"></div>

<style>
    .app-toast {
        position: fixed;
        right: 30px;
        bottom: 30px;
        z-index: 9999;
        padding: 15px 20px;
        border-radius: 10px;
        color: #fff;
        opacity: 0;
        transition: .3s;
        background: #111;
    }

    .app-toast.show {
        opacity: 1;
    }

    .app-toast.success {
        background: #E37216;
    }

    .app-toast.error {
        background: #dc3545;
    }

    .ads-card {
        border: none;
        border-radius: 18px;
        box-shadow: 0 5px 20px rgba(0,0,0,.08);
    }

    .price-box {
        font-size: 30px;
        font-weight: bold;
        color: #E37216;
    }

    .plus-panel {
        background-color: #fffdfa;
        border: 2px solid #E37216;
        border-radius: 10px;
    }

    .interval-panel {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 10px;
    }
</style>

<div class="container-fluid py-4">
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card ads-card">
                <div class="card-body">

                    <h5 class="fw-bold mb-4">
                        My Advertisements
                    </h5>

                    <label class="small text-muted mb-1">My Advertisement Ad <span class="text-danger">(the only ad that gets updated)</span>:</label>
                    <select class="form-select form-select-lg mb-4" id="competitorAdsSelect">
                        <option value="">Loading...</option>
                    </select>

                    <input type="hidden" id="adId">

                    <div class="border rounded p-3">
                        <p><b>Active Ad:</b> <span id="activeAdLabel" class="text-danger fw-bold">---</span></p>
                        <p><b>Pair:</b> <span id="pairText">---</span></p>
                        <p><b>Current Price:</b> <span id="currentPrice" class="text-success fw-bold">---</span></p>
                        <p><b>Min:</b> <span id="minText">---</span></p>
                        <p><b>Max:</b> <span id="maxText">---</span></p>
                        <p class="mb-0"><b>Status:</b> <span id="statusText">---</span></p>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card ads-card">
                <div class="card-body">

                    <h5 class="fw-bold mb-4">
                        Competitor Pro
                        <i class="bi bi-person-badge"></i>
                    </h5>

                    <select class="form-select form-select-lg mb-3" id="merchantSelect">
                        <option value="">Loading competitors...</option>
                    </select>

                    <div class="border rounded p-3 mb-3">
                        <p><b>Merchant:</b> <span id="merchantName">---</span></p>
                        <p><b>Merchant Price:</b> <span id="merchantPrice" class="text-primary fw-bold">---</span></p>
                        <p><b>Tracking:</b> <span id="trackingStatus">Stopped</span></p>
                        <p class="mb-0"><b>Time to Re-edit:</b> <span id="plusCountdownText" class="text-danger fw-bold">---</span></p>
                    </div>

                    <!-- Start / Stop toggle button -->
                    <div class="d-flex gap-2 mb-3">
                        <button type="button" id="trackingToggleBtn" class="btn btn-success fw-bold flex-grow-1" disabled>
                            <i class="bi bi-play-fill"></i> Start
                        </button>
                    </div>

                    <!-- Competitor Plus Panel -->
                    <div class="p-3 mb-3 plus-panel">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="plusModeToggle">
                            <label class="form-check-label fw-bold text-dark" for="plusModeToggle">
                                Enable Competitor Plus
                            </label>
                        </div>

                        <label class="small text-muted mb-1">Set Re-edit Timer:</label>
                        <select class="form-select form-select-sm" id="plusTimer">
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

                    <!-- Refresh Intervals Panel -->
                    <div class="p-3 mb-3 interval-panel">
                        <h6 class="fw-bold mb-3">Refresh Intervals</h6>

                        <label class="small text-muted mb-1">TOPPER Price Refresh:</label>
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <input type="range" min="0.2" max="10" step="0.1" id="topperIntervalSlider" value="1" class="form-range flex-grow-1">
                            <span id="topperIntervalLabel" class="fw-bold text-nowrap" style="min-width:70px">1.0 sec</span>
                        </div>

                        <label class="small text-muted mb-1">Market Price Refresh:</label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="range" min="0.2" max="15" step="0.1" id="marketIntervalSlider" value="3" class="form-range flex-grow-1">
                            <span id="marketIntervalLabel" class="fw-bold text-nowrap" style="min-width:70px">3.0 sec</span>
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
        const TRACKING_START_URL = "{{ route('dashboard.competitorpro.tracking.start') }}";
        const TRACKING_CONFIG_URL = "{{ route('dashboard.competitorpro.tracking.config') }}";
        const TRACKING_STOP_URL = "{{ route('dashboard.competitorpro.tracking.stop') }}";
        const TRACKING_STATUS_URL = "{{ route('dashboard.competitorpro.tracking.status') }}";

        const competitorAdsSelect = document.getElementById('competitorAdsSelect');
        const merchantSelect = document.getElementById('merchantSelect');
        const plusModeToggle = document.getElementById('plusModeToggle');
        const plusTimer = document.getElementById('plusTimer');
        const countdownEl = document.getElementById('plusCountdownText');

        const trackingToggleBtn = document.getElementById('trackingToggleBtn');

        // Refresh interval elements
        const topperIntervalSlider = document.getElementById('topperIntervalSlider');
        const topperIntervalLabel = document.getElementById('topperIntervalLabel');
        const marketIntervalSlider = document.getElementById('marketIntervalSlider');
        const marketIntervalLabel = document.getElementById('marketIntervalLabel');

        let adsData = [];
        let competitors = [];

        // The single selected ad is used for BOTH price-limit reads and updates.
        let competitorAd = null;

        // Special TOPPER-BTC Merchant Object
        let topperMerchant = {
            id: 'TOPPER-BTC',
            nickName: 'TOPPER-BTC',
            price: 'Loading...'
        };

        let lastSuccessfulUpdateTime = Date.now();

        let selectedMerchantId = null;
        let selectedMerchantName = null;

        let referencePrice = null;
        let lastMerchantPrice = null;

        let selectedToken = null;
        let selectedCurrency = null;

        let tracking = false;
        let paused = false;
        let updatingAd = false;
        let targetAdPrice = null;
        let plusFetching = false;
        let serverTracking = false;
        let currentServerTracker = null;
        let serverConfigPending = false;

        // Abort controller for the in-flight /ad-price-limit request, so an
        // update can stop it immediately instead of racing it (rate limits).
        let topperAbortController = null;

        // Cooldown: no /ad-price-limit requests until this timestamp.
        // Set to 3 seconds after every /update-ad completes.
        const TOPPER_COOLDOWN_MS = 3000;
        let topperCooldownUntil = 0;
        let topperCooldownResumeTimer = null;

        function isTopperCoolingDown() {
            return Date.now() < topperCooldownUntil;
        }

        function abortTopperRequest() {
            if (topperAbortController) {
                topperAbortController.abort();
                topperAbortController = null;
            }
        }

        const sleep = (ms) => new Promise(resolve => setTimeout(resolve, ms));

        function toast(message, type = 'success') {
            const t = document.getElementById('toast');
            t.innerHTML = message;
            t.className = `app-toast show ${type}`;
            setTimeout(() => { t.className = 'app-toast'; }, 3000);
        }

        function trackingRequestOptions(method = 'GET', body = null) {
            const options = {
                method,
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            };
            if (body !== null) {
                options.headers['Content-Type'] = 'application/json';
                options.body = JSON.stringify(body);
            }
            return options;
        }

        async function refreshServerTracker() {
            const response = await fetch(TRACKING_STATUS_URL, trackingRequestOptions());
            if (!response.ok) throw new Error('Unable to read tracking status.');

            const { tracker } = await response.json();
            if (!tracker) return;

            const preserveLocalConfig = serverTracking || serverConfigPending;
            currentServerTracker = tracker;
            if (!preserveLocalConfig) {
                const ad = tracker.ad_payload;
                competitorAd = ad;
                competitorAdsSelect.value = String(ad.id);
                document.getElementById('adId').value = ad.id;
                selectedToken = ad.tokenId;
                selectedCurrency = ad.currencyId;
                renderAdPanel(ad);

                selectedMerchantId = tracker.merchant_id;
                selectedMerchantName = tracker.merchant_name;
                plusModeToggle.checked = Boolean(tracker.plus_mode);
                plusTimer.value = String(tracker.timer_ms);
                topperIntervalSlider.value = String(tracker.topper_interval_ms / 1000);
                topperIntervalSec = tracker.topper_interval_ms / 1000;
                topperIntervalLabel.innerHTML = `${topperIntervalSec.toFixed(1)} sec`;

                if (tracker.last_successful_update_at) {
                    lastSuccessfulUpdateTime = new Date(tracker.last_successful_update_at).getTime();
                }
            }

            if (tracker.tracking) {
                serverTracking = true;
                const ad = tracker.ad_payload;
                topperMerchant.price = tracker.latest_topper_price ?? tracker.last_merchant_price ?? ad.price ?? 'Loading...';
                competitors = [{ ...topperMerchant }];
                if (!preserveLocalConfig) {
                    renderCompetitors();
                } else {
                    const topperOption = merchantSelect.querySelector('option[value="TOPPER-BTC"]');
                    if (topperOption) {
                        topperOption.dataset.price = topperMerchant.price;
                        topperOption.innerHTML = `⭐ | TOPPER-BTC | ${topperMerchant.price}`;
                    }
                }
                if (!preserveLocalConfig) {
                    merchantSelect.value = tracker.merchant_id;
                    document.getElementById('merchantName').innerHTML = tracker.merchant_name;
                }
                document.getElementById('merchantPrice').innerHTML = tracker.latest_topper_price ?? '---';
                trackingToggleBtn.disabled = false;
                trackingToggleBtn.className = 'btn btn-danger fw-bold flex-grow-1';
                trackingToggleBtn.innerHTML = '<i class="bi bi-stop-fill"></i> Stop';
            } else {
                serverTracking = false;
                const ad = tracker.ad_payload;
                document.getElementById('trackingStatus').innerHTML = tracker.status || 'Stopped';
                topperMerchant.price = tracker.latest_topper_price ?? tracker.last_merchant_price ?? ad.price ?? 'Loading...';
                competitors = [{ ...topperMerchant }];
                renderCompetitors();
                merchantSelect.value = tracker.merchant_id;
                document.getElementById('merchantName').innerHTML = tracker.merchant_name;
                document.getElementById('merchantPrice').innerHTML = topperMerchant.price;
                trackingToggleBtn.disabled = false;
                trackingToggleBtn.className = 'btn btn-success fw-bold flex-grow-1';
                trackingToggleBtn.innerHTML = '<i class="bi bi-play-fill"></i> Start';
            }
        }

        async function saveServerTrackerConfig(changes) {
            if (!serverTracking) return;

            serverConfigPending = true;
            try {
                const response = await fetch(TRACKING_CONFIG_URL, trackingRequestOptions('POST', changes));
                const result = await response.json();
                if (!response.ok) throw new Error(result.message || 'Unable to save tracking settings.');

                currentServerTracker = result.tracker;
                if (changes.ad) {
                    competitorAd = result.tracker.ad_payload;
                    renderAdPanel(competitorAd);
                }
                if (changes.plus_mode !== undefined) {
                    lastSuccessfulUpdateTime = new Date(result.tracker.last_successful_update_at).getTime();
                }
                toast('Background tracking settings updated.');
            } catch (e) {
                toast(e.message || 'Unable to save tracking settings.', 'error');
                if (currentServerTracker) {
                    if (changes.ad) {
                        competitorAd = currentServerTracker.ad_payload;
                        competitorAdsSelect.value = String(competitorAd.id);
                        selectedToken = competitorAd.tokenId;
                        selectedCurrency = competitorAd.currencyId;
                        renderAdPanel(competitorAd);
                    }
                    if (changes.plus_mode !== undefined) {
                        plusModeToggle.checked = Boolean(currentServerTracker.plus_mode);
                    }
                    if (changes.timer_ms !== undefined) {
                        plusTimer.value = String(currentServerTracker.timer_ms);
                    }
                    if (changes.topper_interval_ms !== undefined) {
                        topperIntervalSec = currentServerTracker.topper_interval_ms / 1000;
                        topperIntervalSlider.value = String(topperIntervalSec);
                        topperIntervalLabel.innerHTML = `${topperIntervalSec.toFixed(1)} sec`;
                    }
                }
                await pollServerTracker();
            } finally {
                serverConfigPending = false;
            }
        }

        async function pollServerTracker() {
            try {
                await refreshServerTracker();
                const tracker = currentServerTracker;
                if (!tracker) return;

                document.getElementById('trackingStatus').textContent = tracker.last_error
                    ? `${tracker.status}: ${tracker.last_error}`
                    : tracker.status;
                if (tracker.latest_topper_price !== null) {
                    document.getElementById('merchantPrice').innerHTML = tracker.latest_topper_price;
                    topperMerchant.price = tracker.latest_topper_price;
                }
            } catch (e) {
                if (serverTracking) {
                    document.getElementById('trackingStatus').innerHTML = 'Status unavailable; server tracking may still be running.';
                }
            }
        }

        /*
        |------------------------------------------------------------------------
        | Active ad helper — the ad that gets read (price-limit) AND updated.
        |------------------------------------------------------------------------
        */
        function activeAd() {
            return competitorAd;
        }

        function adMissingMessage() {
            return 'Please select a Competitor Ad (My Advertisement) first.';
        }

        function renderAdPanel(ad) {
            if (!ad) {
                document.getElementById('activeAdLabel').innerHTML = '---';
                document.getElementById('pairText').innerHTML = '---';
                document.getElementById('currentPrice').innerHTML = '---';
                document.getElementById('minText').innerHTML = '---';
                document.getElementById('maxText').innerHTML = '---';
                document.getElementById('statusText').innerHTML = '---';
                return;
            }

            const label = `My Advertisement (#${ad.id})`;

            document.getElementById('activeAdLabel').innerHTML = label;
            document.getElementById('pairText').innerHTML = `${ad.tokenId}/${ad.currencyId}`;
            document.getElementById('currentPrice').innerHTML = ad.price;
            document.getElementById('minText').innerHTML = ad.minAmount;
            document.getElementById('maxText').innerHTML = ad.maxAmount;
            document.getElementById('statusText').innerHTML = ad.status ?? '---';
        }

        /* =====================================================================
         |  REFRESH INTERVAL MANAGEMENT
         ===================================================================== */
        let topperIntervalSec = 1.0;
        let marketIntervalSec = 3.0;
        let topperIntervalId = null;
        let marketIntervalId = null;

        function startPolling() {
            if (topperIntervalId) clearInterval(topperIntervalId);
            if (marketIntervalId) clearInterval(marketIntervalId);
            topperIntervalId = setInterval(fetchTopperPrice, topperIntervalSec * 1000);
            marketIntervalId = setInterval(() => {
                if (selectedToken && selectedCurrency) {
                    fetchCompetitors();
                }
            }, marketIntervalSec * 1000);
        }

        topperIntervalSlider.addEventListener('input', () => {
            topperIntervalSec = parseFloat(topperIntervalSlider.value) || 0.2;
            topperIntervalLabel.innerHTML = `${topperIntervalSec.toFixed(1)} sec`;
            startPolling();
        });
        topperIntervalSlider.addEventListener('change', () => {
            saveServerTrackerConfig({
                topper_interval_ms: Math.round(topperIntervalSec * 1000)
            });
        });

        marketIntervalSlider.addEventListener('input', () => {
            marketIntervalSec = parseFloat(marketIntervalSlider.value) || 0.2;
            marketIntervalLabel.innerHTML = `${marketIntervalSec.toFixed(1)} sec`;
            startPolling();
        });

        function activeTimerMs() {
            return parseInt(plusTimer?.value) || 180000;
        }

        if (plusModeToggle) {
            plusModeToggle.addEventListener('change', function() {
                if (!serverTracking && this.checked) {
                    lastSuccessfulUpdateTime = Date.now();
                    toast('Competitor Plus Activated');
                }
                saveServerTrackerConfig({
                    plus_mode: this.checked,
                    timer_ms: activeTimerMs()
                });
            });
        }
        plusTimer.addEventListener('change', () => {
            saveServerTrackerConfig({ timer_ms: activeTimerMs() });
        });

        /*
        |------------------------------------------------------------------------
        | Load Advertisements
        |------------------------------------------------------------------------
        */
        async function loadAds() {
            try {
                const res = await fetch(`${API_URL}/ads`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ api_key: API_KEY, api_secret: API_SECRET })
                });
                const data = await res.json();
                adsData = data?.result?.items || [];

                competitorAdsSelect.innerHTML = `<option value="">Select Competitor Ad</option>`;
                adsData.forEach(ad => {
                    competitorAdsSelect.innerHTML += `
                        <option value="${ad.id}">
                            ${ad.tokenId}/${ad.currencyId} | ${ad.price}
                        </option>
                    `;
                });
                await refreshServerTracker();
            } catch (e) {
                console.log(e);
                toast('Failed to load advertisements.', 'error');
            }
        }
        loadAds();

        /*
        |------------------------------------------------------------------------
        | Advertisement Selected
        |------------------------------------------------------------------------
        */
        function resetMerchantTrackingState() {
            selectedMerchantId = null;
            selectedMerchantName = null;
            referencePrice = null;
            lastMerchantPrice = null;
            tracking = false;
            paused = false;

            document.getElementById('merchantName').innerHTML = '---';
            document.getElementById('merchantPrice').innerHTML = '---';
            document.getElementById('trackingStatus').innerHTML = 'Stopped';

            trackingToggleBtn.disabled = true;
            trackingToggleBtn.className = 'btn btn-success fw-bold flex-grow-1';
            trackingToggleBtn.innerHTML = '<i class="bi bi-play-fill"></i> Start';

            merchantSelect.innerHTML = `<option value="">Loading competitors...</option>`;
        }

        competitorAdsSelect.addEventListener('change', async function () {
            const ad = adsData.find(x => String(x.id) === String(this.value));
            const wasServerTracking = serverTracking;

            if (wasServerTracking && !ad) {
                competitorAdsSelect.value = String(currentServerTracker.ad_payload.id);
                return;
            }

            competitorAd = ad || null;

            if (!wasServerTracking) {
                resetMerchantTrackingState();
            }

            if (!ad) {
                document.getElementById('adId').value = '';
                selectedToken = null;
                selectedCurrency = null;
                renderAdPanel(null);
                merchantSelect.innerHTML = `<option value="">Select Advertisement First</option>`;
                return;
            }

            selectedToken = ad.tokenId;
            selectedCurrency = ad.currencyId;
            document.getElementById('adId').value = ad.id;

            renderAdPanel(competitorAd);

            fetchTopperPrice();
            await fetchCompetitors();

            if (wasServerTracking) {
                await saveServerTrackerConfig({
                    ad,
                    merchant_id: selectedMerchantId,
                    merchant_name: selectedMerchantName
                });
            }
        });

        /*
        |------------------------------------------------------------------------
        | Fetch TOPPER-BTC Price (1-Second API Check) — reads the selected ad
        | to discover the limit price. This NEVER updates the ad.
        |------------------------------------------------------------------------
        */
        async function fetchTopperPrice() {
            if (serverTracking) return;
            const ad = activeAd();
            if (!ad) return;

            // Pause while an /update-ad request runs or during its 3s cooldown
            if (updatingAd || isTopperCoolingDown()) return;

            try {
                abortTopperRequest();
                topperAbortController = new AbortController();

                const payload = {
                    api_key: API_KEY,
                    api_secret: API_SECRET,
                    id: ad.id,
                    price: "999999999", // Static price
                    priceType: ad.priceType !== undefined ? ad.priceType : 0,
                    premium: ad.premium !== undefined ? ad.premium : 0,
                    minAmount: ad.minAmount,
                    maxAmount: ad.maxAmount,
                    lastQuantity: ad.lastQuantity,
                    paymentPeriod: ad.paymentPeriod,
                    paymentTerms: ad.paymentTerms,
                    tradingPreferenceSet: ad.tradingPreferenceSet
                };

                const res = await fetch(`${API_URL}/ad-price-limit`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    signal: topperAbortController.signal,
                    body: JSON.stringify(payload)
                });

                const data = await res.json();

                if (data && data.price) {
                    topperMerchant.price = parseFloat(data.price);

                    const compIndex = competitors.findIndex(x => x.id === 'TOPPER-BTC');
                    if (compIndex > -1) {
                        competitors[compIndex].price = topperMerchant.price;
                    }

                    const topperOption = document.querySelector('option[value="TOPPER-BTC"]');
                    if (topperOption) {
                        topperOption.dataset.price = topperMerchant.price;
                        topperOption.innerHTML = `⭐ | TOPPER-BTC | ${topperMerchant.price}`;
                    }

                    if (!serverTracking && tracking && selectedMerchantId === 'TOPPER-BTC') {
                        if (plusModeToggle && plusModeToggle.checked) {
                            trackMerchantPlus();
                        } else {
                            trackMerchantRatchet();
                        }
                    }
                }


            } catch (e) {
                // Aborted because an /update-ad started — not an error
                if (e.name === 'AbortError') return;
                console.log("Failed to fetch Topper limit:", e);
            }
        }

        /*
        |------------------------------------------------------------------------
        | Fetch Competitors — Only TOPPER-BTC
        |------------------------------------------------------------------------
        */
        async function fetchCompetitors() {
            if (!selectedToken || !selectedCurrency) return;

            competitors = [{ ...topperMerchant }];

            renderCompetitors();

            if (tracking && selectedMerchantId) {
                if (plusModeToggle && plusModeToggle.checked) {
                    await trackMerchantPlus();
                } else {
                    await trackMerchantRatchet();
                }
            }
        }

        /*
        |------------------------------------------------------------------------
        | Render Competitors — Only TOPPER-BTC
        |------------------------------------------------------------------------
        */
        function renderCompetitors() {
            const selected = selectedMerchantId;
            merchantSelect.innerHTML = `<option value="">Select Merchant</option>`;

            competitors.forEach((merchant, index) => {
                const displayPrefix = merchant.id === 'TOPPER-BTC' ? '⭐' : `#${index}`;

                merchantSelect.innerHTML += ``
                    + `<option value="${merchant.id}" data-price="${merchant.price}" data-name="${merchant.nickName}" ${selected == merchant.id ? 'selected' : ''}>`
                    + `${displayPrefix} | ${merchant.nickName} | ${merchant.price}`
                    + `</option>`;
            });
        }

        /*
        |------------------------------------------------------------------------
        | Merchant Selected
        |------------------------------------------------------------------------
        */
        merchantSelect.addEventListener('change', async function () {
            const option = this.options[this.selectedIndex];
            if (!option.value) {
                if (serverTracking) this.value = selectedMerchantId;
                return;
            }

            selectedMerchantId = option.value;
            selectedMerchantName = option.dataset.name;

            referencePrice = parseFloat(option.dataset.price) || option.dataset.price;
            lastMerchantPrice = referencePrice;

            document.getElementById('merchantName').innerHTML = selectedMerchantName;
            document.getElementById('merchantPrice').innerHTML = referencePrice;
            document.getElementById('trackingStatus').innerHTML = serverTracking
                ? 'Tracking active'
                : 'Ready — press Start';

            // The info panel now reflects the ad that will actually be edited
            renderAdPanel(activeAd());

            trackingToggleBtn.disabled = false;

            if (serverTracking) {
                await saveServerTrackerConfig({
                    merchant_id: selectedMerchantId,
                    merchant_name: selectedMerchantName
                });
            } else {
                toast(`${selectedMerchantName} selected. Press Start to begin tracking.`);
            }
        });

        /* =====================================================================
         |  START / STOP TRACKING TOGGLE
         ===================================================================== */
        trackingToggleBtn.addEventListener('click', async function () {
            if (!serverTracking && !selectedMerchantId) {
                toast('Select a merchant first.', 'error');
                return;
            }

            if (!serverTracking && !activeAd()) {
                toast(adMissingMessage(), 'error');
                return;
            }

            try {
                if (serverTracking) {
                    const response = await fetch(TRACKING_STOP_URL, trackingRequestOptions('POST', {}));
                    if (!response.ok) throw new Error('Unable to stop server tracking.');
                    serverTracking = false;
                    trackingToggleBtn.className = 'btn btn-success fw-bold flex-grow-1';
                    trackingToggleBtn.innerHTML = '<i class="bi bi-play-fill"></i> Start';
                    competitorAdsSelect.disabled = false;
                    merchantSelect.disabled = false;
                    topperIntervalSlider.disabled = false;
                    marketIntervalSlider.disabled = false;
                    document.getElementById('trackingStatus').innerHTML = 'Stopped';
                    toast('Background tracking stopped.', 'error');
                    await pollServerTracker();
                    return;
                }

                const response = await fetch(TRACKING_START_URL, trackingRequestOptions('POST', {
                    ad: activeAd(),
                    merchant_id: selectedMerchantId,
                    merchant_name: selectedMerchantName,
                    plus_mode: plusModeToggle.checked,
                    timer_ms: activeTimerMs(),
                    topper_interval_ms: Math.round(topperIntervalSec * 1000)
                }));
                const result = await response.json();
                if (!response.ok) {
                    throw new Error(result.message || 'Unable to start server tracking.');
                }

                await pollServerTracker();
                toast(`Background tracking started for ${selectedMerchantName}`);
            } catch (e) {
                toast(e.message || 'Unable to change tracking state.', 'error');
            }
        });

        /*
        |------------------------------------------------------------------------
        | Track Merchant Ratchet (Standard Mode) — Price Only Goes Up
        |------------------------------------------------------------------------
        */
        async function trackMerchantRatchet() {
            const merchant = competitors.find(x => String(x.id) === String(selectedMerchantId));

            if (!merchant) {
                document.getElementById('trackingStatus').innerHTML = 'TOPPER-BTC not loaded yet';
                return;
            }

            const currentPrice = parseFloat(merchant.price);
            if (isNaN(currentPrice)) return;

            document.getElementById('merchantPrice').innerHTML = currentPrice;

            if (selectedMerchantId === 'TOPPER-BTC') {
                if (currentPrice <= lastMerchantPrice) {
                    document.getElementById('trackingStatus').innerHTML = `At API Limit (${lastMerchantPrice})`;
                    return;
                }
                document.getElementById('trackingStatus').innerHTML = 'Syncing to Limit (Upwards)';
            }

            lastMerchantPrice = currentPrice;
            await updateAdPrice(currentPrice);
        }

        /*
        |------------------------------------------------------------------------
        | Direct fetch of TOPPER price limit (no side-effects, no re-entrancy)
        | Always queries the selected ad (read-only).
        |------------------------------------------------------------------------
        */
        async function fetchTopperPriceDirect() {
            const ad = activeAd();
            if (!ad) return null;
            if (updatingAd || isTopperCoolingDown()) return null;

            const payload = {
                api_key: API_KEY,
                api_secret: API_SECRET,
                id: ad.id,
                price: "999999999",
                priceType: ad.priceType !== undefined ? ad.priceType : 0,
                premium: ad.premium !== undefined ? ad.premium : 0,
                minAmount: ad.minAmount,
                maxAmount: ad.maxAmount,
                lastQuantity: ad.lastQuantity,
                paymentPeriod: ad.paymentPeriod,
                paymentTerms: ad.paymentTerms,
                tradingPreferenceSet: ad.tradingPreferenceSet
            };

            abortTopperRequest();
            topperAbortController = new AbortController();

            const res = await fetch(`${API_URL}/ad-price-limit`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                signal: topperAbortController.signal,
                body: JSON.stringify(payload)
            });

            const data = await res.json();

            if (data && data.price) {
                const freshPrice = parseFloat(data.price);
                topperMerchant.price = freshPrice;

                const compIndex = competitors.findIndex(x => x.id === 'TOPPER-BTC');
                if (compIndex > -1) {
                    competitors[compIndex].price = freshPrice;
                }

                const topperOption = document.querySelector('option[value="TOPPER-BTC"]');
                if (topperOption) {
                    topperOption.dataset.price = freshPrice;
                    topperOption.innerHTML = `⭐ | TOPPER-BTC | ${freshPrice}`;
                }

                document.getElementById('merchantPrice').innerHTML = freshPrice;
                return freshPrice;
            }

            return null;
        }

        /*
        |------------------------------------------------------------------------
        | Track Merchant Plus Mode — Timer re-fetches TOPPER, Price Only Goes Up
        |------------------------------------------------------------------------
        */
        async function trackMerchantPlus() {
            if (plusFetching) return;

            const plusTimerMs = activeTimerMs();
            const timeSinceLastUpdate = Date.now() - lastSuccessfulUpdateTime;

            const merchant = competitors.find(x => String(x.id) === String(selectedMerchantId));

            if (!merchant) {
                document.getElementById('trackingStatus').innerHTML = 'Plus: TOPPER-BTC not loaded. Waiting...';
                return;
            }

            const currentPrice = parseFloat(merchant.price);
            if (isNaN(currentPrice)) return;

            document.getElementById('merchantPrice').innerHTML = currentPrice;

            if (selectedMerchantId === 'TOPPER-BTC') {
                if (currentPrice > lastMerchantPrice) {
                    document.getElementById('trackingStatus').innerHTML = '<span class="text-success fw-bold">Syncing Limit (Plus)</span>';
                    lastMerchantPrice = currentPrice;
                    lastSuccessfulUpdateTime = Date.now();
                    await updateAdPrice(currentPrice);
                    return;
                }

                if (timeSinceLastUpdate >= plusTimerMs) {
                    plusFetching = true;
                    document.getElementById('trackingStatus').innerHTML = '<span class="text-warning fw-bold">Timer Expired! Re-fetching TOPPER...</span>';
                    toast('Timer expired! Re-fetching TOPPER price...', 'success');

                    try {
                        const freshPrice = await fetchTopperPriceDirect();

                        if (freshPrice !== null && !isNaN(freshPrice)) {
                            lastMerchantPrice = freshPrice;
                            if (freshPrice > lastMerchantPrice) {
                                document.getElementById('trackingStatus').innerHTML = `<span class="text-success fw-bold">Re-fetched! Syncing to ${freshPrice}</span>`;
                            } else {
                                document.getElementById('trackingStatus').innerHTML = `<span class="text-success fw-bold">Timer Resync to ${freshPrice}</span>`;
                            }
                            await updateAdPrice(freshPrice);
                        }
                    } catch (e) {
                        console.log("Failed to re-fetch Topper limit on timer expiry:", e);
                    } finally {
                        plusFetching = false;
                    }

                    lastSuccessfulUpdateTime = Date.now();
                    return;
                }

                document.getElementById('trackingStatus').innerHTML = `At Limit (${lastMerchantPrice})`;
                return;
            }

            if (timeSinceLastUpdate >= plusTimerMs) {
                toast(`Timer expired! Re-editing to ${selectedMerchantName}'s current price (${currentPrice})`, 'success');

                lastMerchantPrice = currentPrice;
                lastSuccessfulUpdateTime = Date.now();

                document.getElementById('trackingStatus').innerHTML = '<span class="text-success fw-bold">Timer Resync</span>';
                await updateAdPrice(currentPrice);
                return;
            }

            if (currentPrice > lastMerchantPrice) {
                document.getElementById('trackingStatus').innerHTML = '<span class="text-success fw-bold">Tracking Upwards</span>';
                lastMerchantPrice = currentPrice;
                lastSuccessfulUpdateTime = Date.now();
                await updateAdPrice(currentPrice);
            } else {
                document.getElementById('trackingStatus').innerHTML = `Maintaining (${lastMerchantPrice})`;
            }
        }

        /*
        |------------------------------------------------------------------------
        | Update Advertisement (Retry every 0.2s until it updates)
        | ALWAYS edits the Competitor (My Advertisement) ad.
        |
        | While this runs, ALL /ad-price-limit requests are stopped: the
        | polling loop is gated on `updatingAd` and any in-flight request is
        | aborted. After the update finishes, a 3-second cooldown holds the
        | price-limit loop before it resumes automatically.
        |------------------------------------------------------------------------
        */
        function finishUpdate() {
            updatingAd = false;

            // Hold price-limit requests for 3 more seconds after the update,
            // then resume the loop immediately on expiry.
            topperCooldownUntil = Date.now() + TOPPER_COOLDOWN_MS;

            if (topperCooldownResumeTimer) clearTimeout(topperCooldownResumeTimer);
            topperCooldownResumeTimer = setTimeout(() => {
                topperCooldownResumeTimer = null;
                if (!updatingAd) fetchTopperPrice();
            }, TOPPER_COOLDOWN_MS);
        }

        async function updateAdPrice(newPrice) {
            const ad = activeAd();

            if (!ad) {
                toast(adMissingMessage(), 'error');
                return;
            }

            targetAdPrice = newPrice;
            if (updatingAd) return;
            updatingAd = true;

            // Immediately stop any in-flight /ad-price-limit request
            abortTopperRequest();

            let lastUpdatedPrice = null;
            const retryDelay = 200; // fixed 0.2 seconds, retry until it updates

            while (true) {
                // Bail if tracking was stopped
                if (!tracking) {
                    finishUpdate();
                    return;
                }

                // A newer price target superseded this one — adopt it and
                // keep retrying. Do NOT release the update lock or start the
                // cooldown, since the ad has not been successfully updated yet.
                if (targetAdPrice !== newPrice) {
                    newPrice = targetAdPrice;
                }

                // Skip if the price hasn't changed since the last successful write
                if (lastUpdatedPrice === newPrice) {
                    finishUpdate();
                    return;
                }

                const currentAd = activeAd();
                if (!currentAd) {
                    finishUpdate();
                    toast(adMissingMessage(), 'error');
                    return;
                }

                const priceToUpdate = targetAdPrice;
                const payload = {
                    ...currentAd,
                    price: priceToUpdate,
                    api_key: API_KEY,
                    api_secret: API_SECRET
                };

                try {
                    const res = await fetch(`${API_URL}/update-ad`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(payload)
                    });

                    const result = await res.json();

                    if (res.ok && !result.error) {
                        currentAd.price = priceToUpdate;
                        lastUpdatedPrice = priceToUpdate;
                        document.getElementById('currentPrice').innerHTML = priceToUpdate;
                        toast(`Ad updated to ${priceToUpdate}`);
                        // Update succeeded — release the lock and start the cooldown.
                        finishUpdate();
                        return;
                    } else {
                        // Failed — retry in 0.2 seconds until it updates
                        toast(`Update failed, retrying in 0.2s...`, 'error');
                        await sleep(retryDelay);
                    }
                } catch (e) {
                    toast(`Network error, retrying in 0.2s...`, 'error');
                    await sleep(retryDelay);
                }
            }
        }

        /*
        |------------------------------------------------------------------------
        | Intervals / Polling Loops
        |------------------------------------------------------------------------
        */

        // 1. Fetch TOPPER Limit Price (interval managed by slider)
        // 2. Market Poll Loop (interval managed by slider)
        startPolling();

        // 3. Visual Countdown Timer UI Loop every 1 second
        setInterval(() => {
            if (serverTracking && currentServerTracker && plusModeToggle && plusModeToggle.checked) {
                const plusTimerMs = activeTimerMs();
                const updateTime = currentServerTracker.last_successful_update_at
                    ? new Date(currentServerTracker.last_successful_update_at).getTime()
                    : lastSuccessfulUpdateTime;
                const timeSinceLastUpdate = Date.now() - updateTime;
                const timeLeft = Math.max(0, plusTimerMs - timeSinceLastUpdate);

                if (timeLeft > 0) {
                    const mins = Math.floor(timeLeft / 60000);
                    const secs = Math.floor((timeLeft % 60000) / 1000);
                    countdownEl.innerHTML = `${mins}m ${secs}s`;
                } else {
                    countdownEl.innerHTML = 'Resyncing...';
                }
            } else {
                countdownEl.innerHTML = '---';
            }
        }, 1000);

        setInterval(pollServerTracker, 2000);

    });
</script>
