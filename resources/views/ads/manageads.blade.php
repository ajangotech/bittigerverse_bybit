@extends('layouts.app')

@section('content')
<div id="toast" class="app-toast"></div>

@push('styles')
<style>
    .manage-ads-hero { min-height:132px; display:flex; align-items:center; justify-content:space-between; gap:20px; padding:24px 28px; margin-bottom:24px; border-radius:18px; color:#fff; background:linear-gradient(125deg,#202939 0%,#30394a 62%,#243e5a 100%); }
    .manage-ads-hero-content { display:flex; flex-direction:column; align-items:flex-start; justify-content:center; min-width:0; }
    .manage-ads-hero h2 { font-size:2rem; letter-spacing:-.04em; margin:0 0 6px; line-height:1.15; }
    .manage-ads-hero p { margin:0; color:#CDD3DD; }
    .live-ad-badge { display:inline-flex; align-items:center; gap:7px; padding:7px 10px; margin-bottom:12px; border-radius:999px; border:1px solid rgba(255,255,255,.12); background:rgba(255,255,255,.09); font-size:.72rem; font-weight:800; text-transform:uppercase; letter-spacing:.08em; line-height:1; }
    .live-ad-badge::before { content:''; width:7px; height:7px; border-radius:50%; background:#12B76A; box-shadow:0 0 0 4px rgba(18,183,106,.12); }
    .manage-ad-card { height:100%; border-radius:16px; overflow:hidden; transition:.18s ease; }
    .manage-ad-card:hover { border-color:#DDE3EC; box-shadow:0 14px 34px rgba(38,48,65,.075) !important; transform:translateY(-1px); }
    .manage-ad-card .card-header { min-height:72px; display:flex; align-items:center; justify-content:space-between; padding:16px 20px; background:linear-gradient(180deg,#fff,#FCFDFE); border-bottom:1px solid #EEF0F4; }
    .manage-ad-card .card-header h5 { margin:0; font-size:1rem; font-weight:800; }
    .manage-ad-pill { color:#3977C7; background:#EDF4FF; border:1px solid #CFE0FB; }
    .ad-detail-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
    .ad-detail { min-height:68px; display:flex; flex-direction:column; justify-content:center; padding:12px 14px; border:1px solid #EEF0F4; border-radius:12px; background:#FAFBFC; transition:.18s ease; }
    .ad-detail:hover { border-color:#DDE3EC; background:#F7F9FC; }
    .ad-detail small { color:#8A93A2; margin-bottom:4px; }
    .ad-detail strong { color:#344054; }
    .price-update-panel { border:1px solid #F2C79E; border-radius:14px; background:#FFF9F4; }
    .price-input { min-height:58px; border-radius:0 12px 12px 0; font-size:1.25rem; font-weight:800; }
    .price-prefix { min-width:56px; justify-content:center; border-radius:12px 0 0 12px; background:#fff; color:#C95D10; font-size:1rem; font-weight:800; }
    .price-update-button { min-height:48px; border:0; border-radius:12px; background:linear-gradient(135deg,#E37216,#C95D10); color:#fff; font-weight:800; }
    .price-update-button:hover { color:#fff; background:linear-gradient(135deg,#EF8127,#C55309); }
    .market-select-card { border:1px solid #DDE8F8; border-radius:14px; background:#F7FAFF; }
    .app-toast { position:fixed; right:24px; bottom:24px; z-index:1090; max-width:min(360px,calc(100vw - 48px)); padding:13px 16px; border-radius:12px; color:#fff; background:#344054; box-shadow:0 14px 34px rgba(27,39,58,.22); opacity:0; transform:translateY(16px); pointer-events:none; transition:.22s ease; }
    .app-toast.show { opacity:1; transform:translateY(0); }
    .app-toast.success { background:#168A59; }
    .app-toast.error { background:#344054; border-left:4px solid #E37216; }
    @media (max-width:767.98px) { .manage-ads-hero { align-items:flex-start; flex-direction:column; padding:20px; } .ad-detail-grid { grid-template-columns:1fr; } }
</style>
@endpush

<div class="container-fluid px-0">
    <section class="manage-ads-hero" aria-label="Manage advertisements header">
        <div class="manage-ads-hero-content">
            <div class="live-ad-badge">Live API</div>
            <h2>Manage Advertisements</h2>
            <p>Select, monitor, and update your active Bybit advertisements.</p>
        </div>
    </section>

    <div class="row g-4">
        <div class="col-xl-7">
            <div class="card manage-ad-card">
                <div class="card-header">
                    <h5>Advertisement Details</h5>
                    <span class="badge manage-ad-pill">Live API</span>
                </div>
                <div class="card-body">
                    <label class="form-label" for="adsSelect">Select advertisement</label>
                    <select id="adsSelect" class="form-select form-select-lg mb-4">
                        <option value="">Loading ads...</option>
                    </select>
                    <input type="hidden" id="adId">
                    <div class="ad-detail-grid">
                        <div class="ad-detail"><small>Pair</small><strong id="pairText">---</strong></div>
                        <div class="ad-detail"><small>Status</small><strong id="statusText">---</strong></div>
                        <div class="ad-detail"><small>Current Price</small><strong id="currentPrice" class="text-success">---</strong></div>
                        <div class="ad-detail"><small>Minimum</small><strong id="minText">---</strong></div>
                        <div class="ad-detail"><small>Maximum</small><strong id="maxText">---</strong></div>
                        <div class="ad-detail"><small>Selected Ad</small><strong id="adIdLabel">---</strong></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="card manage-ad-card">
                <div class="card-header">
                    <h5>Quick Price Update</h5>
                    <span class="badge manage-ad-pill">Instant</span>
                </div>
                <div class="card-body">
                    <div class="price-update-panel p-3 mb-3">
                        <label class="form-label small text-muted" for="priceInput">New price</label>
                        <div class="input-group mb-3">
                            <span class="input-group-text price-prefix" id="pricePrefix">---</span>
                            <input type="number" step="any" id="priceInput" class="form-control price-input" placeholder="0.00">
                        </div>
                        <button id="updateBtn" type="button" class="btn price-update-button w-100">
                            <i class="bi bi-arrow-repeat me-1"></i> Update Price
                        </button>
                    </div>

                    <div class="market-select-card p-3">
                        <label class="form-label" for="autoselectUpdateAds">Select competitor price</label>
                        <select id="autoselectUpdateAds" class="form-select form-select-lg">
                            <option value="">Loading competitor prices...</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const API_URL = "{{ $apiUrl }}";
        const API_KEY = "{{ auth()->user()->bybit_api_key }}";
        const API_SECRET = "{{ auth()->user()->bybit_api_secret }}";

        const select = document.getElementById('adsSelect');
        const updateBtn = document.getElementById('updateBtn');
        const priceInput = document.getElementById('priceInput');
        const pricePrefix = document.getElementById('pricePrefix');
        const adId = document.getElementById('adId');
        const adIdLabel = document.getElementById('adIdLabel');

        const pairText = document.getElementById('pairText');
        const minText = document.getElementById('minText');
        const maxText = document.getElementById('maxText');
        const currentPrice = document.getElementById('currentPrice');
        const statusText = document.getElementById('statusText');
        const autoSelect = document.getElementById('autoselectUpdateAds');

        let adsData = [];
        let lastSubmittedPrice = null;
        let autoUpdateInterval = null;
        let isFetchingMarket = false;
        let isUpdating = false;

        if (!select) return;

        function currencySymbol(currencyId) {
            const symbols = { NGN: '₦', USD: '$', EUR: '€', GBP: '£' };
            return symbols[currencyId] || (currencyId || '---');
        }

        function showToast(message, type = "success") {
            const toast = document.getElementById("toast");
            toast.className = "app-toast show " + type;
            toast.innerText = message;
            clearTimeout(toast._hideTimer);
            toast._hideTimer = setTimeout(() => {
                toast.className = "app-toast";
            }, 2500);
        }

        function getSelectedAd() {
            const targetId = String(adId.value || select.value || '');
            return adsData.find(a => String(a.id) === targetId) || null;
        }

        async function fetchMarketAnalysis() {
            if (isFetchingMarket) return;
            isFetchingMarket = true;

            const ad = getSelectedAd();
            const tokenId = ad?.tokenId || "BTC";
            const currencyId = ad?.currencyId || "USD";
            const side = ad?.side !== undefined ? String(ad.side) : "0";

            try {
                const res = await fetch(`${API_URL}/analyze-market`, {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({
                        api_key: API_KEY,
                        api_secret: API_SECRET,
                        tokenId,
                        currencyId,
                        side,
                        minAmount: 0,
                        marginPct: 4
                    })
                });

                const data = await res.json();
                if (!data.status || !Array.isArray(data.top_10_competitors)) return;

                renderMarketCompetitors(data.top_10_competitors, currencyId);
            } catch (err) {
                console.error("Market fetch error:", err);
            } finally {
                isFetchingMarket = false;
            }
        }

        function renderMarketCompetitors(items, currencyId) {
            if (!autoSelect || document.activeElement === autoSelect) return;

            const previousValue = autoSelect.value;
            const prefix = currencySymbol(currencyId);

            autoSelect.innerHTML = `<option value="">-- Select Competitor Price --</option>`;
            items.forEach((item, index) => {
                const option = document.createElement('option');
                option.value = String(item.price);
                option.dataset.id = item.id ?? '';
                option.textContent = `#${index + 1} | ${item.nickName} | ${prefix}${item.price}`;
                autoSelect.appendChild(option);
            });

            if (previousValue && Array.from(autoSelect.options).some(o => o.value === previousValue)) {
                autoSelect.value = previousValue;
            }
        }

        function startMarketPolling() {
            if (autoUpdateInterval) clearInterval(autoUpdateInterval);
            fetchMarketAnalysis();
            autoUpdateInterval = setInterval(fetchMarketAnalysis, 5000);
        }

        startMarketPolling();

        autoSelect.addEventListener('change', function () {
            const selectedPrice = parseFloat(this.value);
            if (!Number.isFinite(selectedPrice) || selectedPrice <= 0) return;

            priceInput.value = selectedPrice;
            updatePrice(selectedPrice);
        });

        async function loadAds() {
            try {
                const res = await fetch(`${API_URL}/ads`, {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({
                        api_key: API_KEY,
                        api_secret: API_SECRET
                    })
                });

                const data = await res.json();
                adsData = data?.result?.items || [];

                select.innerHTML = `<option value="">-- Select Ad --</option>`;
                adsData.forEach(ad => {
                    const option = document.createElement('option');
                    option.value = String(ad.id);
                    option.textContent = `${ad.tokenId}/${ad.currencyId} | ${ad.price}`;
                    select.appendChild(option);
                });
            } catch (err) {
                console.error("Failed to load ads", err);
                showToast("Failed to load ads", "error");
            }
        }

        loadAds();

        select.addEventListener('change', function () {
            const selectedId = String(this.value);
            const ad = adsData.find(a => String(a.id) === selectedId);

            if (!ad) {
                adId.value = '';
                adIdLabel.innerText = '---';
                pricePrefix.innerText = '---';
                showToast("Ad not found", "error");
                return;
            }

            adId.value = String(ad.id);
            adIdLabel.innerText = `#${ad.id}`;
            pricePrefix.innerText = currencySymbol(ad.currencyId);
            currentPrice.innerText = ad.price;
            pairText.innerText = `${ad.tokenId}/${ad.currencyId}`;
            minText.innerText = ad.minAmount ?? '---';
            maxText.innerText = ad.maxAmount ?? '---';
            statusText.innerText = ad.showStatus ?? ad.status ?? '---';
            lastSubmittedPrice = null;

            fetchMarketAnalysis();
            priceInput.focus();
            priceInput.select();
        });

        updateBtn.addEventListener('click', function () {
            const value = parseFloat(priceInput.value);
            if (!adId.value) {
                showToast("Select an advertisement first", "error");
                return;
            }
            if (!Number.isFinite(value) || value <= 0) {
                showToast("Enter a valid price", "error");
                return;
            }
            updatePrice(value);
        });

        priceInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                updateBtn.click();
            }
        });

        async function updatePrice(newPrice) {
            if (isUpdating) return;

            const ad = getSelectedAd();
            if (!ad) {
                showToast("Ad not found", "error");
                return;
            }

            if (newPrice === lastSubmittedPrice) {
                showToast("Price already submitted", "error");
                return;
            }

            isUpdating = true;
            updateBtn.disabled = true;

            const payload = {
                ...ad,
                price: parseFloat(newPrice),
                api_key: API_KEY,
                api_secret: API_SECRET
            };

            try {
                const res = await fetch(`${API_URL}/update-ad`, {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify(payload)
                });

                const result = await res.json();

                if (res.ok && !result.error) {
                    lastSubmittedPrice = newPrice;
                    ad.price = newPrice;
                    currentPrice.innerText = newPrice;
                    priceInput.value = '';
                    showToast("Price Updated", "success");
                } else {
                    showToast(result.error || "Update failed", "error");
                }
            } catch (err) {
                console.error("Update failed", err);
                showToast("Network error", "error");
            } finally {
                isUpdating = false;
                updateBtn.disabled = false;
            }
        }
    });
</script>
@endsection