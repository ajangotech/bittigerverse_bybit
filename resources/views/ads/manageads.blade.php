@extends('layouts.app')

@section('content')
<div id="toast" class="app-toast"></div>

@push('styles')
<style>
    .manage-ads-hero { min-height:132px; display:flex; align-items:center; justify-content:space-between; gap:20px; padding:24px 28px; margin-bottom:24px; border-radius:18px; color:#fff; background:linear-gradient(125deg,#202939 0%,#30394a 62%,#243e5a 100%); }
    .manage-ads-hero h2 { font-size:2rem; letter-spacing:-.04em; margin:0 0 6px; }
    .manage-ads-hero p { margin:0; color:#CDD3DD; }
    .live-ad-badge { display:inline-flex; align-items:center; gap:7px; padding:7px 10px; border-radius:999px; border:1px solid rgba(255,255,255,.12); background:rgba(255,255,255,.09); font-size:.72rem; font-weight:800; text-transform:uppercase; letter-spacing:.08em; }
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
    .price-input { min-height:58px; border-radius:12px 0 0 12px; border-right:0; font-size:1.25rem; font-weight:800; }
    .price-prefix { min-width:52px; justify-content:center; border-radius:12px 0 0 12px; background:#fff; color:#C95D10; font-size:1.05rem; font-weight:800; }
    .price-update-button { min-height:48px; border:0; border-radius:12px; background:linear-gradient(135deg,#E37216,#C95D10); color:#fff; font-weight:800; }
    .price-update-button:hover { color:#fff; background:linear-gradient(135deg,#EF8127,#C55309); }
    .market-select-card { border:1px solid #DDE8F8; border-radius:14px; background:#F7FAFF; }
    .app-toast { position:fixed; right:24px; bottom:24px; z-index:1090; max-width:min(360px,calc(100vw - 48px)); padding:13px 16px; border-radius:12px; color:#fff; background:#344054; box-shadow:0 14px 34px rgba(27,39,58,.22); opacity:0; transform:translateY(16px); pointer-events:none; transition:.22s ease; }
    .app-toast.show { opacity:1; transform:translateY(0); }
    .app-toast.success { background:#168A59; }
    .app-toast.error { background:#344054; border-left:4px solid #E37216; }
    @media (max-width:767.98px) { .manage-ads-hero { align-items:flex-start; flex-direction:column; } .ad-detail-grid { grid-template-columns:1fr; } }
</style>
@endpush

<div class="container-fluid px-0">
    <div class="manage-ads-hero">
        <div>
            <div class="live-ad-badge mb-3">Live API</div>
            <h2>Manage Advertisements</h2>
            <p>Select, monitor, and update your active Bybit advertisements.</p>
        </div>
    </div>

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
                            <span class="input-group-text price-prefix">₦</span>
                            <input type="number" id="priceInput" class="form-control price-input" placeholder="0.00">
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

        // =====================
        // CONFIG
        // =====================
        const API_URL = "{{ $apiUrl }}";
        const API_KEY = "{{ auth()->user()->bybit_api_key }}";
        const API_SECRET = "{{ auth()->user()->bybit_api_secret }}";

        // =====================
        // DOM ELEMENTS
        // =====================
        const select = document.getElementById('adsSelect');
        const priceInput = document.getElementById('priceInput');
        const adId = document.getElementById('adId');

        const pairText = document.getElementById('pairText');
        const minText = document.getElementById('minText');
        const maxText = document.getElementById('maxText');
        const currentPrice = document.getElementById('currentPrice');
        const statusText = document.getElementById('statusText');

        let adsData = [];
        let debounceTimer = null;
        let lastSubmittedPrice = null;

        const autoSelect = document.getElementById('autoselectUpdateAds');
        let marketData = null;
        let autoUpdateInterval = null;

        if (!select) {
            console.error("adsSelect not found");
            return;
        }

        // =====================
        // TOAST
        // =====================
        function showToast(message, type = "success") {
            const toast = document.getElementById("toast");

            toast.className = "app-toast show " + type;
            toast.innerText = message;

            setTimeout(() => {
                toast.className = "app-toast";
            }, 2500);
        }

        async function fetchMarketAnalysis() {
            try {
                const res = await fetch(`${API_URL}/analyze-market`, {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({
                        api_key: API_KEY,
                        api_secret: API_SECRET,
                        tokenId: "BTC",
                        currencyId: "USD",
                        side: "0",
                        minAmount: 0,
                        marginPct: 4
                    })
                });

                const data = await res.json();

                if (!data.status) return;

                marketData = data;

                renderMarketCompetitors(data.top_10_competitors);

            } catch (err) {
                console.error("Market fetch error:", err);
            }
        }

        function renderMarketCompetitors(items) {
            if (!autoSelect) return;

            autoSelect.innerHTML = `<option value="">-- Select Competitor Price --</option>`;

            items.forEach((item, index) => {
                autoSelect.innerHTML += `
                    <option 
                        value="${item.price}" 
                        data-id="${item.id}">
                        #${index + 1} | ${item.nickName} | $${item.price}
                    </option>
                `;
            });
        }

        function startMarketPolling() {
            fetchMarketAnalysis(); // first run immediately

            autoUpdateInterval = setInterval(() => {
                fetchMarketAnalysis();
            }, 2000);
        }

        startMarketPolling();

        autoSelect.addEventListener('change', function () {

            const selectedPrice = parseFloat(this.value);

            if (!selectedPrice || isNaN(selectedPrice)) return;

            // auto fill input
            priceInput.value = selectedPrice;
            currentPrice.innerText = selectedPrice;

            // auto trigger update
            updatePrice(selectedPrice);
        });

        // =====================
        // LOAD ADS
        // =====================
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
                    select.innerHTML += `
                        <option value="${ad.id}">
                            ${ad.tokenId}/${ad.currencyId} | ${ad.price}
                        </option>
                    `;
                });

            } catch (err) {
                console.error("Failed to load ads", err);
                showToast("Failed to load ads", "error");
            }
        }

        loadAds();

        // =====================
        // SELECT AD
        // =====================
        select.addEventListener('change', function () {

            const selectedId = String(this.value); 

            const ad = adsData.find(a => String(a.id) === selectedId);


            if (!ad) {
                console.error("Ads not found", selectedId, adsData);
                showToast("Ad not found", "error");
                document.getElementById('adIdLabel').innerText = '---';
                return;
            }

            adId.value = ad.id;
            document.getElementById('adIdLabel').innerText = `#${ad.id}`;

            currentPrice.innerText = ad.price;

            pairText.innerText = `${ad.tokenId}/${ad.currencyId}`;
            minText.innerText = ad.minAmount ?? '---';
            maxText.innerText = ad.maxAmount ?? '---';
            statusText.innerText = ad.showStatus ?? ad.status ?? '---';

            setTimeout(() => {
                priceInput.focus();
                priceInput.select();
            }, 100);
        });

        // =====================
        // AUTO UPDATE ON INPUT (PASTE + TYPE)
        // =====================
        priceInput.addEventListener('input', function () {

            const value = parseFloat(this.value);

            // update UI instantly
            currentPrice.innerText = this.value || '---';

            // validation
            if (!adId.value || isNaN(value)) return;

            // prevent duplicate API calls
            if (value === lastSubmittedPrice) return;

            clearTimeout(debounceTimer);

            debounceTimer = setTimeout(() => {
                updatePrice(value);
            }, 500); // smooth + fast
        });

        // =====================
        // UPDATE PRICE
        // =====================
        async function updatePrice(newPrice) {

            const ad = adsData.find(a => a.id === adId.value);
            if (!ad) {
                showToast("Ad not found", "error");
                return;
            }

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
                    currentPrice.innerText = newPrice;

                    showToast("Price Updated", "success");
                    priceInput.value = ''
                } else {
                    showToast("Update failed", "error");
                    priceInput.value = ''
                }

            } catch (err) {
                console.error("Update failed");
                showToast("Network error", "error");
                priceInput.value = ''
            }
        }

    });
</script>