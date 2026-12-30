@extends('layouts.app')

@section('content')
<div id="toast" class="app-toast"></div>

@push('styles')
<style>
    .copier-hero {
        min-height:132px; display:flex; align-items:center; justify-content:space-between; gap:20px;
        padding:24px 28px; margin-bottom:24px; border-radius:18px; color:#fff;
        background:linear-gradient(125deg,#202939 0%,#30394a 62%,#243e5a 100%);
    }
    .copier-hero h2 { font-size:2rem; letter-spacing:-.04em; margin:0 0 6px; }
    .copier-hero p { margin:0; color:#CDD3DD; }
    .copier-badge { display:inline-flex; align-items:center; gap:7px; padding:7px 10px; border-radius:999px; border:1px solid rgba(255,255,255,.12); background:rgba(255,255,255,.09); font-size:.72rem; font-weight:800; text-transform:uppercase; letter-spacing:.08em; }
    .copier-badge::before { content:''; width:7px; height:7px; border-radius:50%; background:#F7B17D; box-shadow:0 0 0 4px rgba(247,177,125,.12); }
    .copier-card { height:100%; border-radius:16px; overflow:hidden; transition:.18s ease; }
    .copier-card:hover { border-color:#DDE3EC; box-shadow:0 14px 34px rgba(38,48,65,.075) !important; transform:translateY(-1px); }
    .copier-card .card-header { min-height:72px; display:flex; align-items:center; justify-content:space-between; gap:12px; padding:16px 20px; background:linear-gradient(180deg,#fff,#FCFDFE); border-bottom:1px solid #EEF0F4; }
    .copier-card .card-header h5 { margin:0; font-size:1rem; font-weight:800; }
    .copier-pill { color:#3977C7; background:#EDF4FF; border:1px solid #CFE0FB; }
    .copier-detail-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
    .copier-detail { min-height:68px; display:flex; flex-direction:column; justify-content:center; padding:12px 14px; border:1px solid #EEF0F4; border-radius:12px; background:#FAFBFC; }
    .copier-detail small { color:#8A93A2; margin-bottom:4px; }
    .copier-detail strong { color:#344054; }
    .target-monitor { border:1px solid #DDE8F8; border-radius:14px; background:#F7FAFF; }
    .target-price { display:block; margin-top:4px; font-size:1.7rem; line-height:1; letter-spacing:-.04em; color:#168A59; }
    .copier-status { display:inline-flex; align-items:center; gap:7px; min-height:24px; padding:6px 9px; border-radius:999px; color:#667085; background:#F2F4F7; font-size:.72rem; font-weight:800; }
    .copier-status::before { content:''; width:7px; height:7px; border-radius:50%; background:currentColor; }
    .copier-status.active { color:#168A59; background:#ECFDF3; }
    .badge-copying { display:inline-flex; align-items:center; background:#168A59; color:#fff; padding:6px 9px; border-radius:999px; font-size:.72rem; font-weight:800; }
    .app-toast { position:fixed; right:24px; bottom:24px; z-index:1090; max-width:min(360px,calc(100vw - 48px)); padding:13px 16px; border-radius:12px; color:#fff; background:#344054; box-shadow:0 14px 34px rgba(27,39,58,.22); opacity:0; transform:translateY(16px); pointer-events:none; transition:.22s ease; }
    .app-toast.show { opacity:1; transform:translateY(0); }
    .app-toast.success { background:#168A59; }
    .app-toast.error { background:#344054; border-left:4px solid #E37216; }
    @media (max-width:767.98px) { .copier-hero { align-items:flex-start; flex-direction:column; } .copier-detail-grid { grid-template-columns:1fr; } }
</style>
@endpush

<div class="container-fluid px-0">
    <div class="copier-hero">
        <div>
            <div class="copier-badge mb-3">Topper Copier</div>
            <h2>Top Merchant Copier</h2>
            <p>Automatically copy the leading market merchant price into your selected advertisement.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-5">
            <div class="card copier-card">
                <div class="card-header">
                    <h5>My Advertisement</h5>
                    <span class="badge copier-pill">Selected ad</span>
                </div>
                <div class="card-body">
                    <label class="form-label" for="adsSelect">Select advertisement</label>
                    <select class="form-select form-select-lg mb-4" id="adsSelect">
                        <option value="">Loading advertisements...</option>
                    </select>
                    <input type="hidden" id="adId">
                    <div class="copier-detail-grid mb-3">
                        <div class="copier-detail"><small>Pair</small><strong id="pairText">---</strong></div>
                        <div class="copier-detail"><small>Status</small><strong id="statusText">---</strong></div>
                        <div class="copier-detail"><small>Current Price</small><strong id="currentPrice" class="text-primary">---</strong></div>
                        <div class="copier-detail"><small>Minimum</small><strong id="minText">---</strong></div>
                        <div class="copier-detail"><small>Maximum</small><strong id="maxText">---</strong></div>
                        <div class="copier-detail"><small>Selected Ad</small><strong id="adIdLabel">---</strong></div>
                    </div>
                    <div class="mb-3">
                        <label for="skipAmount" class="form-label fw-bold text-muted small">Skip Price Threshold (Optional)</label>
                        <input type="number" step="any" class="form-control" id="skipAmount" placeholder="e.g. 1500 (Skip if topper matches)">
                    </div>
                    <div class="d-grid">
                        <button id="pauseBtn" class="btn btn-warning fw-bold d-none" type="button">
                            <i class="bi bi-pause-fill me-1"></i> Pause Copier
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-7">
            <div class="card copier-card">
                <div class="card-header">
                    <h5>Top Merchant Target</h5>
                    <span id="copierBadge" class="badge-copying d-none">Auto-Copier Active</span>
                </div>
                <div class="card-body">
                    <div class="target-monitor p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div>
                                <small class="text-muted d-block">Target Merchant</small>
                                <strong id="topMerchantLabel" class="d-block mt-1">Auto-Detecting #1 Merchant...</strong>
                            </div>
                            <div class="text-end">
                                <small class="text-muted d-block">Top Price</small>
                                <strong id="merchantPrice" class="target-price">---</strong>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <small class="text-muted">Merchant Name</small>
                            <strong id="merchantName">---</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <small class="text-muted">Copier Engine</small>
                            <span id="trackingStatus" class="copier-status">Idle (Select Ad)</span>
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
        const pauseBtn = document.getElementById('pauseBtn');

        let adsData = [];
        let selectedToken = null;
        let selectedCurrency = null;
        let lastCopiedPrice = null;
        let updatingAd = false;
        let targetAdPrice = null;
        let isPaused = false;

        /*
        |--------------------------------------------------------------------------
        | Toast Handler
        |--------------------------------------------------------------------------
        */
        function toast(message, type = 'success') {
            const t = document.getElementById('toast');
            t.innerHTML = message;
            t.className = `app-toast show ${type}`;

            setTimeout(() => {
                t.className = 'app-toast';
            }, 3000);
        }

        /*
        |--------------------------------------------------------------------------
        | Load User Advertisements
        |--------------------------------------------------------------------------
        */
        async function loadAds() {
            try {
                const res = await fetch(`${API_URL}/ads`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        api_key: API_KEY,
                        api_secret: API_SECRET
                    })
                });

                const data = await res.json();
                adsData = data?.result?.items || [];

                adsSelect.innerHTML = `<option value="">Select Advertisement to Copy</option>`;

                adsData.forEach(ad => {
                    adsSelect.innerHTML += `
                        <option value="${ad.id}">
                            ${ad.tokenId}/${ad.currencyId} | Price: ${ad.price}
                        </option>
                    `;
                });

            } catch (e) {
                console.error(e);
                toast('Failed to load advertisements.', 'error');
            }
        }

        loadAds();

        /*
        |--------------------------------------------------------------------------
        | Advertisement Selection Change Listener
        |--------------------------------------------------------------------------
        */
        adsSelect.addEventListener('change', async function () {
            const ad = adsData.find(x => String(x.id) === String(this.value));

            if (!ad) {
                selectedToken = null;
                selectedCurrency = null;
                lastCopiedPrice = null;
                isPaused = false;

                document.getElementById('adId').value = '';
                if (document.getElementById('adIdLabel')) document.getElementById('adIdLabel').innerHTML = '---';
                document.getElementById('pairText').innerHTML = '---';
                document.getElementById('currentPrice').innerHTML = '---';
                document.getElementById('minText').innerHTML = '---';
                document.getElementById('maxText').innerHTML = '---';
                document.getElementById('statusText').innerHTML = '---';

                document.getElementById('topMerchantLabel').innerHTML = 'Auto-Detecting #1 Merchant...';
                document.getElementById('merchantName').innerHTML = '---';
                document.getElementById('merchantPrice').innerHTML = '---';
                document.getElementById('trackingStatus').innerHTML = 'Idle (Select Ad)';
                document.getElementById('copierBadge').classList.add('d-none');
                pauseBtn.classList.add('d-none');
                return;
            }

            selectedToken = ad.tokenId;
            selectedCurrency = ad.currencyId;
            lastCopiedPrice = null;
            isPaused = false;

            pauseBtn.classList.remove('d-none');
            pauseBtn.className = 'btn btn-warning fw-bold';
            pauseBtn.innerHTML = '<i class="bi bi-pause-fill me-1"></i> Pause Copier';

            document.getElementById('adId').value = ad.id;
            if (document.getElementById('adIdLabel')) document.getElementById('adIdLabel').innerHTML = `#${ad.id}`;
            document.getElementById('pairText').innerHTML = `${ad.tokenId}/${ad.currencyId}`;
            document.getElementById('currentPrice').innerHTML = ad.price;
            document.getElementById('minText').innerHTML = ad.minAmount;
            document.getElementById('maxText').innerHTML = ad.maxAmount;
            document.getElementById('statusText').innerHTML = ad.status ?? 'Active';

            document.getElementById('trackingStatus').innerHTML = 'Connecting to Market...';
            document.getElementById('copierBadge').classList.remove('d-none');
            document.getElementById('copierBadge').className = 'badge-copying';
            document.getElementById('copierBadge').innerHTML = 'Auto-Copier Active';

            toast(`Selected ${ad.tokenId}/${ad.currencyId}. Initializing Topper Copier...`);

            await syncTopperCopier();
        });

        /*
        |--------------------------------------------------------------------------
        | Pause / Resume Button Click Listener
        |--------------------------------------------------------------------------
        */
        pauseBtn.addEventListener('click', function () {
            isPaused = !isPaused;

            if (isPaused) {
                pauseBtn.className = 'btn btn-success fw-bold';
                pauseBtn.innerHTML = '<i class="bi bi-play-fill me-1"></i> Resume Copier';
                document.getElementById('trackingStatus').innerHTML = 'Paused by User';
                document.getElementById('copierBadge').className = 'badge bg-secondary text-white px-2 py-1 rounded';
                document.getElementById('copierBadge').innerHTML = 'Auto-Copier Paused';
                toast('Topper Copier paused.', 'error');
            } else {
                pauseBtn.className = 'btn btn-warning fw-bold';
                pauseBtn.innerHTML = '<i class="bi bi-pause-fill me-1"></i> Pause Copier';
                document.getElementById('copierBadge').className = 'badge-copying';
                document.getElementById('copierBadge').innerHTML = 'Auto-Copier Active';
                toast('Topper Copier resumed.');
                syncTopperCopier();
            }
        });

        /*
        |--------------------------------------------------------------------------
        | Pick Copy Target
        | Returns the first competitor (in ranking order) whose price is not the
        | skip threshold. Returns null when every competitor matches the threshold.
        |--------------------------------------------------------------------------
        */
        function pickCopyTarget(competitors, skipValue) {
            return competitors.find(m => {
                const p = parseFloat(m.price);
                if (isNaN(p)) return false;
                return isNaN(skipValue) || p !== skipValue;
            }) ?? null;
        }

        /*
        |--------------------------------------------------------------------------
        | Fetch Top Merchant & Auto-Update Ad (0.5-Second Engine)
        |--------------------------------------------------------------------------
        */
        async function syncTopperCopier() {
            if (isPaused || !selectedToken || !selectedCurrency) return;

            const adId = document.getElementById('adId').value;
            if (!adId) return;

            try {
                const res = await fetch(`${API_URL}/analyze-market`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        api_key: API_KEY,
                        api_secret: API_SECRET,
                        tokenId: selectedToken,
                        currencyId: selectedCurrency,
                        side: '0',
                        marginPct: 4
                    })
                });

                const data = await res.json();

                if (isPaused) return;

                if (!data.status || !data.top_10_competitors || data.top_10_competitors.length === 0) {
                    document.getElementById('trackingStatus').innerHTML = 'No competitors found';
                    return;
                }

                const competitors = data.top_10_competitors;
                const topMerchant = competitors[0];
                const topPrice = parseFloat(topMerchant.price);

                if (isNaN(topPrice)) return;

                // Always show the current #1 merchant on the display
                document.getElementById('topMerchantLabel').innerHTML = `#1 ${topMerchant.nickName} (${topPrice})`;
                document.getElementById('merchantName').innerHTML = topMerchant.nickName;
                document.getElementById('merchantPrice').innerHTML = topPrice;

                const skipValue = parseFloat(document.getElementById('skipAmount').value);
                const target = pickCopyTarget(competitors, skipValue);

                if (!target) {
                    document.getElementById('trackingStatus').innerHTML = `Skipped (All top merchants match threshold ${skipValue})`;
                    return;
                }

                const targetPrice = parseFloat(target.price);
                const skippedAbove = target !== topMerchant;

                const currentAd = adsData.find(x => String(x.id) === String(adId));
                const currentAdPrice = currentAd ? parseFloat(currentAd.price) : null;

                if (targetPrice === currentAdPrice || targetPrice === lastCopiedPrice) {
                    document.getElementById('trackingStatus').innerHTML = skippedAbove
                        ? `Synced with next merchant (${targetPrice}) after skipping #1`
                        : `Synced with #1 (${topPrice})`;
                    return;
                }

                document.getElementById('trackingStatus').innerHTML = skippedAbove
                    ? `Skipped #1 (${topPrice}), new price (${targetPrice}) detected! Updating...`
                    : `New top price (${targetPrice}) detected! Updating...`;

                try {
                    await fetch("{{ route('dashboard.com.store') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            merchant_id: target.id,
                            username: target.nickName,
                            price: targetPrice
                        })
                    });
                } catch (err) {
                    console.log('Failed to log merchant history:', err);
                }

                updateAdPrice(targetPrice);

            } catch (e) {
                console.error('Topper Copier sync error:', e);
                document.getElementById('trackingStatus').innerHTML = 'Sync Error (Retrying...)';
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Update Advertisement API Call (With Auto Retry - 0.5s)
        |--------------------------------------------------------------------------
        */
        async function updateAdPrice(newPrice) {
            targetAdPrice = newPrice;

            if (updatingAd) return;
            updatingAd = true;

            while (true) {
                if (isPaused) {
                    updatingAd = false;
                    break;
                }

                const adId = document.getElementById('adId').value;
                const ad = adsData.find(x => String(x.id) === String(adId));

                if (!ad) {
                    updatingAd = false;
                    toast('No Ad selected.', 'error');
                    return;
                }

                const priceToUpdate = targetAdPrice;

                const payload = {
                    ...ad,
                    price: String(priceToUpdate),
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

                    if (res.ok && result.status !== false && !result.error) {
                        ad.price = priceToUpdate;
                        lastCopiedPrice = priceToUpdate;
                        document.getElementById('currentPrice').innerHTML = priceToUpdate;
                        document.getElementById('trackingStatus').innerHTML = `Successfully Copied (${priceToUpdate})`;
                        toast(`Ad price updated to Top Merchant price (${priceToUpdate})`);

                        if (targetAdPrice === priceToUpdate) break;
                    } else {
                        console.log('Backend Error:', result);
                        toast('Retrying price update in 0.5s...', 'error');
                        await new Promise(resolve => setTimeout(resolve, 500));
                    }

                } catch (e) {
                    console.error('Network Error:', e);
                    toast('Network issue. Retrying in 0.5s...', 'error');
                    await new Promise(resolve => setTimeout(resolve, 500));
                }
            }

            updatingAd = false;
        }

        /*
        |--------------------------------------------------------------------------
        | 0.5-Second Topper Copier Loop (500ms)
        |--------------------------------------------------------------------------
        */
        setInterval(() => {
            if (!isPaused && selectedToken && selectedCurrency) {
                syncTopperCopier();
            }
        }, 500);

    });
</script>
