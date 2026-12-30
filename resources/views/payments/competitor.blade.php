@extends('layouts.app')

@section('content')
<div id="toast" class="app-toast"></div>

@push('styles')
<style>
    .competitor-hero {
        min-height:132px; display:flex; align-items:center; justify-content:space-between; gap:20px;
        padding:24px 28px; margin-bottom:24px; border-radius:18px; color:#fff;
        background:linear-gradient(125deg,#202939 0%,#30394a 62%,#243e5a 100%);
    }
    .competitor-hero h2 { font-size:2rem; letter-spacing:-.04em; margin:0 0 6px; }
    .competitor-hero p { margin:0; color:#CDD3DD; }
    .market-badge { display:inline-flex; align-items:center; gap:7px; padding:7px 10px; border-radius:999px; border:1px solid rgba(255,255,255,.12); background:rgba(255,255,255,.09); font-size:.72rem; font-weight:800; text-transform:uppercase; letter-spacing:.08em; }
    .market-badge::before { content:''; width:7px; height:7px; border-radius:50%; background:#66A3FF; box-shadow:0 0 0 4px rgba(102,163,255,.12); }
    .competitor-card { height:100%; border-radius:16px; overflow:hidden; }
    .competitor-card .card-header { min-height:72px; display:flex; align-items:center; justify-content:space-between; padding:16px 20px; background:#fff; border-bottom:1px solid #EEF0F4; }
    .competitor-card .card-header h5 { margin:0; font-size:1rem; font-weight:800; }
    .market-pill { color:#3977C7; background:#EDF4FF; border:1px solid #CFE0FB; }
    .ad-detail-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
    .ad-detail { min-height:68px; display:flex; flex-direction:column; justify-content:center; padding:12px 14px; border:1px solid #EEF0F4; border-radius:12px; background:#FAFBFC; }
    .ad-detail small { color:#8A93A2; margin-bottom:4px; }
    .ad-detail strong { color:#344054; }
    .merchant-monitor { border:1px solid #DDE8F8; border-radius:14px; background:#F7FAFF; }
    .merchant-price { display:block; margin-top:4px; font-size:1.7rem; line-height:1; letter-spacing:-.04em; color:#3977C7; }
    .tracking-state { display:inline-flex; align-items:center; gap:7px; padding:6px 9px; border-radius:999px; color:#667085; background:#F2F4F7; font-size:.72rem; font-weight:800; }
    .tracking-state::before { content:''; width:7px; height:7px; border-radius:50%; background:currentColor; }
    .tracking-state.active { color:#168A59; background:#ECFDF3; }
    .plus-panel { border:1px solid #F2C79E; border-radius:14px; background:#FFF9F4; }
    .app-toast { position:fixed; right:24px; bottom:24px; z-index:1090; max-width:min(360px,calc(100vw - 48px)); padding:13px 16px; border-radius:12px; color:#fff; background:#344054; box-shadow:0 14px 34px rgba(27,39,58,.22); opacity:0; transform:translateY(16px); pointer-events:none; transition:.22s ease; }
    .app-toast.show { opacity:1; transform:translateY(0); }
    .app-toast.success { background:#168A59; }
    .app-toast.error { background:#344054; border-left:4px solid #E37216; }
    @media (max-width:767.98px) { .competitor-hero { align-items:flex-start; flex-direction:column; } .ad-detail-grid { grid-template-columns:1fr; } }
</style>
@endpush

<div class="container-fluid px-0">
    <div class="competitor-hero">
        <div>
            <div class="market-badge mb-3">Market Competitors</div>
            <h2>Competitor Tracking</h2>
            <p>Follow the top market merchants and keep your advertisement synchronized.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-5">
            <div class="card competitor-card">
                <div class="card-header">
                    <h5>My Advertisement</h5>
                    <span class="badge market-pill">Selected ad</span>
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
                        <div class="ad-detail"><small>Selected Ad</small><strong id="adIdLabel">---</strong></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-7">
            <div class="card competitor-card">
                <div class="card-header">
                    <h5>Market Merchant Tracking</h5>
                    <span id="trackingHeaderState" class="tracking-state">Stopped</span>
                </div>
                <div class="card-body">
                    <label class="form-label" for="merchantSelect">Select merchant</label>
                    <select class="form-select form-select-lg mb-3" id="merchantSelect">
                        <option value="">Loading competitors...</option>
                    </select>

                    <div class="merchant-monitor p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div>
                                <small class="text-muted d-block">Merchant</small>
                                <strong id="merchantName">---</strong>
                            </div>
                            <div class="text-end">
                                <small class="text-muted d-block">Merchant Price</small>
                                <strong id="merchantPrice" class="merchant-price">---</strong>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <small class="text-muted">Tracking</small>
                            <span id="trackingStatus" class="tracking-state">Stopped</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <small class="text-muted">Time to re-edit</small>
                            <strong id="plusCountdownText" class="text-danger">---</strong>
                        </div>
                    </div>

                    <div class="plus-panel p-3">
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
                </div>
            </div>
        </div>
    </div>
</div>



<script>

    document.addEventListener('DOMContentLoaded', function () {



        const API_URL = "{{ auth()->user()->api_url }}";

        const API_KEY = "{{ auth()->user()->bybit_api_key }}";

        const API_SECRET = "{{ auth()->user()->bybit_api_secret }}";



        const adsSelect = document.getElementById('adsSelect');

        const merchantSelect = document.getElementById('merchantSelect');



        /*

        |--------------------------------------------------------------------------

        | Timer Elements

        |--------------------------------------------------------------------------

        */

        const plusModeToggle = document.getElementById('plusModeToggle');

        const plusTimer = document.getElementById('plusTimer');

        const countdownEl = document.getElementById('plusCountdownText');

        const trackingStatus = document.getElementById('trackingStatus');
        const trackingHeaderState = document.getElementById('trackingHeaderState');
        const syncHeaderTrackingState = () => {
            const label = trackingStatus.textContent.trim() || 'Stopped';
            const normalized = label.toLowerCase();
            const active = normalized.includes('tracking')
                || normalized.includes('sync')
                || normalized.includes('at ')
                || normalized.includes('maintaining');
            trackingHeaderState.textContent = label;
            trackingHeaderState.className = active
                ? 'tracking-state active'
                : 'tracking-state';
            trackingStatus.className = active
                ? 'tracking-state active'
                : 'tracking-state';
        };
        const trackingObserver = new MutationObserver(syncHeaderTrackingState);
        trackingObserver.observe(trackingStatus, {
            attributes: true,
            childList: true,
            characterData: true,
            subtree: true
        });



        let adsData = [];

        let competitors = [];



        let selectedMerchantId = null;

        let selectedMerchantName = null;



        let referencePrice = null;

        let lastMerchantPrice = null;



        let selectedToken = null;

        let selectedCurrency = null;



        let tracking = false;

        let paused = false;

        let updatingAd = false;
        let merchantPollRequest = null;
        let adSelectionGeneration = 0;



        /*

        |--------------------------------------------------------------------------

        | Timer State

        |--------------------------------------------------------------------------

        */

        let lastSuccessfulUpdateTime = Date.now();

        let plusFetching = false;



        /*

        |--------------------------------------------------------------------------

        | Toast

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

        | Timer Helper

        |--------------------------------------------------------------------------

        */

        function activeTimerMs() {

            return parseInt(plusTimer?.value) || 180000;

        }



        if (plusModeToggle) {

            plusModeToggle.addEventListener('change', function() {

                if (this.checked) {

                    lastSuccessfulUpdateTime = Date.now();

                    toast('Competitor Plus Activated');

                }

            });

        }



        /*

        |--------------------------------------------------------------------------

        | Load Advertisements

        |--------------------------------------------------------------------------

        */

        async function loadAds() {



            try {



                const res = await fetch(

                    `${API_URL}/ads`,

                    {

                        method: 'POST',

                        headers: {

                            'Content-Type': 'application/json'

                        },

                        body: JSON.stringify({

                            api_key: API_KEY,

                            api_secret: API_SECRET

                        })

                    }

                );



                const data = await res.json();



                adsData = data?.result?.items || [];



                adsSelect.innerHTML = `

                    <option value="">

                        Select Advertisement

                    </option>

                `;



                adsData.forEach(ad => {

                    adsSelect.innerHTML += `

                        <option value="${ad.id}">

                            ${ad.tokenId}/${ad.currencyId}

                            | ${ad.price}

                        </option>

                    `;

                });



            } catch (e) {

                console.log(e);

                toast(

                    'Failed to load advertisements.',

                    'error'

                );

            }

        }



        loadAds();



        /*

        |--------------------------------------------------------------------------

        | Advertisement Selected

        |--------------------------------------------------------------------------

        */

        adsSelect.addEventListener(

            'change',

            async function () {
                adSelectionGeneration++;
                const currentSelection = adSelectionGeneration;

                const ad = adsData.find(

                    x => String(x.id) === String(this.value)

                );



                if (!ad) {



                    selectedToken = null;

                    selectedCurrency = null;
                    document.getElementById('adId').value = '';
                    document.getElementById('adIdLabel').textContent = '---';
                    updatingAd = false;
                    targetAdPrice = null;
                    if (merchantPollRequest) {
                        merchantPollRequest.abort();
                        merchantPollRequest = null;
                    }
                    document.getElementById('trackingStatus').innerHTML = 'Stopped';
                    document.getElementById('trackingHeaderState').className = 'tracking-state';
                    document.getElementById('trackingHeaderState').textContent = 'Stopped';



                    merchantSelect.innerHTML = `

                        <option value="">

                            Select Advertisement First

                        </option>

                    `;



                    return;

                }



                selectedToken = ad.tokenId;

                selectedCurrency = ad.currencyId;



                document.getElementById(

                    'adId'

                ).value = ad.id;
                document.getElementById('adIdLabel').textContent = `#${ad.id}`;



                document.getElementById(

                    'pairText'

                ).innerHTML =

                    `${ad.tokenId}/${ad.currencyId}`;

                document.getElementById(

                    'currentPrice'

                ).innerHTML =

                    ad.price;



                document.getElementById(

                    'minText'

                ).innerHTML =

                    ad.minAmount;



                document.getElementById(

                    'maxText'

                ).innerHTML =

                    ad.maxAmount;



                document.getElementById(

                    'statusText'

                ).innerHTML =

                    ad.status ?? '---';



                /*

                |--------------------------------------------------------------------------

                | Reset Tracking

                |--------------------------------------------------------------------------

                */

                selectedMerchantId = null;

                selectedMerchantName = null;

                referencePrice = null;

                lastMerchantPrice = null;



                tracking = false;

                paused = false;



                lastSuccessfulUpdateTime = Date.now();

                plusFetching = false;
                updatingAd = false;
                targetAdPrice = null;
                if (merchantPollRequest) {
                    merchantPollRequest.abort();
                    merchantPollRequest = null;
                }



                document.getElementById(

                    'merchantName'

                ).innerHTML = '---';



                document.getElementById(

                    'merchantPrice'

                ).innerHTML = '---';



                document.getElementById(

                    'trackingStatus'

                ).innerHTML = 'Stopped';



                countdownEl.innerHTML = '---';



                merchantSelect.innerHTML = `

                    <option value="">

                        Loading competitors...

                    </option>

                `;



                await fetchCompetitors();

            }

        );



        /*

        |--------------------------------------------------------------------------

        | Fetch Competitors

        |--------------------------------------------------------------------------

        */

        async function fetchCompetitors() {
            if (!selectedToken || !selectedCurrency) {
                return;
            }

            const requestGeneration = adSelectionGeneration;
            const requestAdId = document.getElementById('adId').value;

            try {
                merchantPollRequest = new AbortController();
                const res = await fetch(

                    `${API_URL}/analyze-market`,

                    {

                        method: 'POST',

                        headers: {

                            'Content-Type':

                                'application/json'

                        },

                        body: JSON.stringify({

                            api_key: API_KEY,

                            api_secret: API_SECRET,

                            tokenId: selectedToken,

                            currencyId: selectedCurrency,

                            side: '0',

                            marginPct: 4
                        }),
                        signal: merchantPollRequest.signal

                    }

                );



                const data =

                    await res.json();

                if (
                    requestGeneration !== adSelectionGeneration ||
                    String(requestAdId) !== String(document.getElementById('adId').value)
                ) {
                    return;
                }

                if (!res.ok || !data.status) {
                    merchantSelect.innerHTML =
                        '<option value="">No competitors available</option>';
                    document.getElementById('trackingStatus').innerHTML = 'Waiting for market data';
                    document.getElementById('trackingHeaderState').innerHTML = 'Waiting';
                    return;
                }



                competitors =

                    data.top_10_competitors || [];

                if (!competitors.length) {
                    merchantSelect.innerHTML =
                        '<option value="">No competitors found</option>';
                    document.getElementById('trackingStatus').innerHTML = 'Waiting for competitors';
                    document.getElementById('trackingHeaderState').innerHTML = 'Waiting';
                    return;
                }



                renderCompetitors();

                if (
                    !tracking
                ) {
                    document.getElementById('trackingStatus').innerHTML = 'Ready — select merchant';
                    document.getElementById('trackingHeaderState').innerHTML = 'Ready';
                    document.getElementById('trackingHeaderState').className = 'tracking-state';
                } else if (

                    tracking &&

                    selectedMerchantId

                ) {

                    await trackMerchant();

                }



            } catch (e) {
                if (e.name !== 'AbortError') {
                    console.log(e);
                    merchantSelect.innerHTML =
                        '<option value="">Market fetch unavailable</option>';
                    document.getElementById('trackingStatus').innerHTML = 'Waiting for market data';
                    document.getElementById('trackingHeaderState').innerHTML = 'Waiting';
                }
            }

        }



        /*

        |--------------------------------------------------------------------------

        | Render Competitors

        |--------------------------------------------------------------------------

        */

        function renderCompetitors() {



            const selected =

                selectedMerchantId;



            merchantSelect.innerHTML = `

                <option value="">

                    Select Merchant

                </option>

            `;



            competitors.forEach(

                (merchant, index) => {



                    merchantSelect.innerHTML += `

                        <option

                            value="${merchant.id}"

                            data-price="${merchant.price}"

                            data-name="${merchant.nickName}"

                            ${selected == merchant.id

                                ? 'selected'

                                : ''}>

                            #${index + 1}

                            |

                            ${merchant.nickName}

                            |

                            ${merchant.price}

                        </option>

                    `;

                }

            );

        }



        /*

        |--------------------------------------------------------------------------

        | Merchant Selected

        |--------------------------------------------------------------------------

        */

        merchantSelect.addEventListener(

            'change',

            async function () {



                const option =

                    this.options[

                        this.selectedIndex

                    ];



                if (!option.value) {

                    return;

                }



                selectedMerchantId =

                    option.value;



                selectedMerchantName =

                    option.dataset.name;



                referencePrice =

                    parseFloat(

                        option.dataset.price

                    );



                lastMerchantPrice =

                    referencePrice;



                tracking = true;

                paused = false;



                lastSuccessfulUpdateTime = Date.now();



                document.getElementById(

                    'merchantName'

                ).innerHTML =

                    selectedMerchantName;



                document.getElementById(

                    'merchantPrice'

                ).innerHTML =

                    referencePrice;



                document.getElementById(

                    'trackingStatus'

                ).innerHTML =

                    'Tracking';



                await fetch(

                    "{{ route('dashboard.com.store') }}",

                    {

                        method: 'POST',

                        headers: {

                            'Content-Type':

                                'application/json',

                            'X-CSRF-TOKEN':

                                '{{ csrf_token() }}'

                        },

                        body: JSON.stringify({

                            merchant_id:

                                selectedMerchantId,

                            username:

                                selectedMerchantName,

                            price:

                                referencePrice

                        })

                    }

                );



                await updateAdPrice(

                    referencePrice

                );



                toast(

                    `Tracking ${selectedMerchantName}`

                );

            }

        );



        /*

        |--------------------------------------------------------------------------

        | Track Merchant (Ratchet / Up-Only Mode + Competitor Plus Timer)

        |--------------------------------------------------------------------------

        */

        async function trackMerchant() {



            const merchant = competitors.find(

                x => String(x.id) === String(selectedMerchantId)

            );



            /*

            |--------------------------------------------------------------------------

            | Merchant disappeared from top 10

            |--------------------------------------------------------------------------

            */

            if (!merchant) {

                document.getElementById('trackingStatus').innerHTML = 'Merchant not in Top 10';

                return;

            }



            const currentPrice = parseFloat(merchant.price);



            // Update the UI to show the competitor's actual live price

            document.getElementById('merchantPrice').innerHTML = currentPrice;



            /*

            |--------------------------------------------------------------------------

            | Competitor Plus Mode (Timer-based re-edit)

            |--------------------------------------------------------------------------

            | When Plus is enabled, the ad is re-synced to the competitor's current

            | price after the configured timer expires, even if the price has not

            | gone up. If the price goes up before the timer expires, it syncs

            | immediately and resets the timer.

            */

            if (plusModeToggle && plusModeToggle.checked) {



                if (plusFetching) {

                    return;

                }



                const plusTimerMs = activeTimerMs();

                const timeSinceLastUpdate = Date.now() - lastSuccessfulUpdateTime;



                /*

                |----------------------------------------------------------------------

                | New high reached — sync immediately and reset timer

                |----------------------------------------------------------------------

                */

                if (currentPrice > lastMerchantPrice) {

                    document.getElementById('trackingStatus').innerHTML =

                        '<span class="text-success fw-bold">Tracking Upwards</span>';



                    lastMerchantPrice = currentPrice;

                    lastSuccessfulUpdateTime = Date.now();



                    await updateAdPrice(currentPrice);



                    try {

                        await fetch(

                            "{{ route('dashboard.com.store') }}",

                            {

                                method: 'POST',

                                headers: {

                                    'Content-Type': 'application/json',

                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'

                                },

                                body: JSON.stringify({

                                    merchant_id: merchant.id,

                                    username: merchant.nickName,

                                    price: currentPrice

                                })

                            }

                        );

                    } catch (e) {

                        console.log(e);

                    }



                    return;

                }



                /*

                |----------------------------------------------------------------------

                | Timer expired — re-sync to competitor's current price

                |----------------------------------------------------------------------

                */

                if (timeSinceLastUpdate >= plusTimerMs) {

                    plusFetching = true;



                    document.getElementById('trackingStatus').innerHTML =

                        '<span class="text-warning fw-bold">Timer Expired! Re-syncing...</span>';



                    toast(

                        `Timer expired! Re-editing to ${selectedMerchantName}'s current price (${currentPrice})`,

                        'success'

                    );



                    try {

                        lastMerchantPrice = currentPrice;

                        lastSuccessfulUpdateTime = Date.now();



                        document.getElementById('trackingStatus').innerHTML =

                            '<span class="text-success fw-bold">Timer Resync</span>';



                        await updateAdPrice(currentPrice);



                        try {

                            await fetch(

                                "{{ route('dashboard.com.store') }}",

                                {

                                    method: 'POST',

                                    headers: {

                                        'Content-Type': 'application/json',

                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'

                                    },

                                    body: JSON.stringify({

                                        merchant_id: merchant.id,

                                        username: merchant.nickName,

                                        price: currentPrice

                                    })

                                }

                            );

                        } catch (e) {

                            console.log(e);

                        }

                    } finally {

                        plusFetching = false;

                    }



                    return;

                }



                /*

                |----------------------------------------------------------------------

                | Holding position — timer still counting

                |----------------------------------------------------------------------

                */

                document.getElementById('trackingStatus').innerHTML =

                    `Maintaining High (${lastMerchantPrice})`;



                return;

            }



            /*

            |--------------------------------------------------------------------------

            | Standard Ratchet Check (NEVER GO DOWN)

            |--------------------------------------------------------------------------

            | If the competitor's price is LESS THAN OR EQUAL TO our last posted price,

            | we hit the brakes. We do not update. We hold our high position.

            */

            if (currentPrice <= lastMerchantPrice) {

                document.getElementById('trackingStatus').innerHTML = `Maintaining High (${lastMerchantPrice})`;

                return; // Script stops here. No API calls are made. Ad does not drop.

            }



            /*

            |--------------------------------------------------------------------------

            | New High Reached (currentPrice is > lastMerchantPrice)

            |--------------------------------------------------------------------------

            */

            document.getElementById('trackingStatus').innerHTML = 'Tracking Upwards';

            

            // Update our internal tracker to the new highest price

            lastMerchantPrice = currentPrice;



            // Implement the new higher price

            await updateAdPrice(currentPrice);



            try {

                await fetch(

                    "{{ route('dashboard.com.store') }}",

                    {

                        method: 'POST',

                        headers: {

                            'Content-Type': 'application/json',

                            'X-CSRF-TOKEN': '{{ csrf_token() }}'

                        },

                        body: JSON.stringify({

                            merchant_id: merchant.id,

                            username: merchant.nickName,

                            price: currentPrice

                        })

                    }

                );



            } catch (e) {

                console.log(e);

            }

        }

        

        /*

        |--------------------------------------------------------------------------

        | Update Advertisement (With 1-Second Auto-Retry)

        |--------------------------------------------------------------------------

        */

        let targetAdPrice = null; // Keeps track of the most recent price requested



        async function updateAdPrice(newPrice) {
            const updateSelectionGeneration = adSelectionGeneration;
            const updateAdId = document.getElementById('adId').value;



            // Always update our target to the newest requested price

            targetAdPrice = newPrice;



            // If an update or retry loop is already running, don't spawn another one.

            // It will automatically pick up the new targetAdPrice on its next loop.

            if (updatingAd) {

                return;

            }



            updatingAd = true;



            // Loop indefinitely until the update successfully hits the backend

            while (true) {
                if (
                    updateSelectionGeneration !== adSelectionGeneration ||
                    String(updateAdId) !== String(document.getElementById('adId').value)
                ) {
                    updatingAd = false;
                    return;
                }



                const ad = adsData.find(

                    x => String(x.id) === String(document.getElementById('adId').value)

                );



                if (!ad) {

                    updatingAd = false;

                    toast('Please select your Ad first.', 'error');

                    return;

                }



                // Grab the freshest target price right before we send the request

                const priceToUpdate = targetAdPrice;



                const payload = {

                    ...ad,

                    price: priceToUpdate,

                    api_key: API_KEY,

                    api_secret: API_SECRET

                };



                try {

                    const res = await fetch(`${API_URL}/update-ad`, {

                        method: 'POST',

                        headers: {

                            'Content-Type': 'application/json'

                        },

                        body: JSON.stringify(payload)

                    });



                    const result = await res.json();



                    if (res.ok && !result.error) {

                        

                        // Success! Update UI and local data.

                        ad.price = priceToUpdate;

                        document.getElementById('currentPrice').innerHTML = priceToUpdate;

                        toast(`Ad updated to ${priceToUpdate}`);

                        

                        // If no newer price was requested while we were waiting, we are fully synced.

                        if (targetAdPrice === priceToUpdate) {

                            break; // Exit the retry loop

                        }



                    } else {

                        // Backend returned an error (e.g., rate limit, min/max error)

                        console.log('Backend Error:', result);

                        toast('Retrying in 1 second...', 'error');

                        

                        // Sleep for 1 second before retrying

                        await new Promise(resolve => setTimeout(resolve, 1000));

                    }



                } catch (e) {

                    // Network failed (e.g., connection lost, timeout)

                    console.log('Network Error:', e);

                    toast('Network error. Retrying in 1 second...', 'error');

                    

                    // Sleep for 1 second before retrying

                    await new Promise(resolve => setTimeout(resolve, 1000));

                }

            }



            // Loop finished successfully, release the lock

            updatingAd = false;

        }





        /*

        |--------------------------------------------------------------------------

        | Update Advertisement

        |--------------------------------------------------------------------------

        

        async function updateAdPrice(

            newPrice

        ) {



            if (updatingAd) {

                return;

            }



            updatingAd = true;



            const ad =

                adsData.find(

                    x =>

                        String(x.id) ===

                        String(

                            document.getElementById(

                                'adId'

                            ).value

                        )

                );



            if (!ad) {

                updatingAd = false;



                toast(

                    'Please select your Ad first.',

                    'error'

                );



                return;

            }



            const payload = {

                ...ad,

                price: newPrice,

                api_key: API_KEY,

                api_secret: API_SECRET

            };



            try {



                const res =

                    await fetch(

                        `${API_URL}/update-ad`,

                        {

                            method: 'POST',

                            headers: {

                                'Content-Type':

                                    'application/json'

                            },

                            body: JSON.stringify(

                                payload

                            )

                        }

                    );



                const result =

                    await res.json();



                if (

                    res.ok &&

                    !result.error

                ) {



                    ad.price =

                        newPrice;



                    document.getElementById(

                        'currentPrice'

                    ).innerHTML =

                        newPrice;



                    toast(

                        `Ad updated to ${newPrice}`

                    );

                }



            } catch (e) {

                console.log(e);



                toast(

                    'Failed to update ad.',

                    'error'

                );

            }



            updatingAd = false;

        }



        */



        /*

        |--------------------------------------------------------------------------

        | Polling

        |--------------------------------------------------------------------------

        */

        setInterval(() => {



            if (

                selectedToken &&

                selectedCurrency

            ) {

                fetchCompetitors();

            }



        }, 500);



        /*

        |--------------------------------------------------------------------------

        | Visual Countdown Timer (updates every 1 second)

        |--------------------------------------------------------------------------

        */

        setInterval(() => {

            if (tracking && selectedMerchantId && plusModeToggle && plusModeToggle.checked) {

                const plusTimerMs = activeTimerMs();

                const timeSinceLastUpdate = Date.now() - lastSuccessfulUpdateTime;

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



    });

</script>
@endsection

