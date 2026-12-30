@extends('layouts.app')

@section('content')
<div id="toast" class="app-toast"></div>

<style>
    .market-page {
        width: 100%;
    }
    .market-hero {
        min-height: 132px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 24px 28px;
        margin-bottom: 24px;
        border-radius: 18px;
        color: #fff;
        background: linear-gradient(125deg, #202939 0%, #30394a 62%, #243e5a 100%);
        text-align: left;
    }
    .market-hero-content {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        justify-content: center;
        min-width: 0;
    }
    .market-hero h2 {
        font-size: 2rem;
        letter-spacing: -0.04em;
        margin: 0 0 6px;
        line-height: 1.15;
    }
    .market-hero p {
        margin: 0;
        color: #CDD3DD;
    }
    .live-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 10px;
        margin-bottom: 12px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.12);
        background: rgba(255, 255, 255, 0.09);
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        line-height: 1;
    }
    .live-badge::before {
        content: '';
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #12B76A;
        box-shadow: 0 0 0 4px rgba(18, 183, 106, 0.12);
    }
    .market-card { width: 100%; border-radius: 16px; overflow: hidden; }
    .market-card-header { min-height: 76px; display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 16px 20px; border-bottom: 1px solid #EEF0F4; }
    .market-card-header h5 { margin: 0; font-size: 1rem; font-weight: 800; }
    .market-filter-grid { display: grid; grid-template-columns: minmax(120px, 0.8fr) minmax(120px, 0.8fr) minmax(150px, 1fr) minmax(110px, 0.45fr); gap: 12px; align-items: end; }
    .market-filter-grid .form-control { min-height: 46px; border-radius: 11px; }
    .filter-button { min-height: 46px; min-width: 110px; border: 0; border-radius: 11px; background: linear-gradient(135deg, #E37216, #C95D10); color: #fff; font-weight: 800; }
    .filter-button:hover { color: #fff; background: linear-gradient(135deg, #EF8127, #C55309); }
    .market-result-bar { width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 12px; min-height: 48px; padding: 10px 20px; border-top: 1px solid #EEF0F4; border-bottom: 1px solid #EEF0F4; background: #FAFBFC; }
    .market-result-bar strong { color: #344054; }
    .market-live-status { display: inline-flex; align-items: center; gap: 7px; color: #168A59; font-size: 0.72rem; font-weight: 800; }
    .market-live-status::before { content: ''; width: 7px; height: 7px; border-radius: 50%; background: #12B76A; box-shadow: 0 0 0 4px #ECFDF3; }
    .market-table { width: 100%; table-layout: fixed; border-collapse: separate; border-spacing: 0; }
    .market-table th:nth-child(1) { width: 34%; }
    .market-table th:nth-child(2) { width: 18%; }
    .market-table th:nth-child(3) { width: 18%; }
    .market-table th:nth-child(4) { width: 15%; }
    .market-table th:nth-child(5) { width: 15%; }
    .market-table thead th { height: 46px; padding: 0.65rem 1.25rem; color: #87909F; background: #F9FAFB; font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.07em; }
    .market-table tbody td { padding: 1rem 1.25rem; border-bottom: 1px solid #F0F2F5; }
    .market-table tbody tr:last-child td { border-bottom: 0; }
    .market-table tbody tr { transition: 0.15s ease; }
    .market-table tbody tr:hover { background: #FCFCFD; }
    .advertiser-cell { display: flex; align-items: center; gap: 11px; }
    .advertiser-avatar { width: 38px; height: 38px; display: grid; place-items: center; flex: 0 0 38px; border-radius: 11px; background: #EDF4FF; color: #3977C7; font-size: 0.78rem; font-weight: 800; }
    .advertiser-name { font-size: 0.88rem; font-weight: 800; color: #344054; }
    .advertiser-meta { color: #98A2B3; font-size: 0.72rem; }
    .market-price { display: block; color: #C95D10; font-size: 1rem; font-weight: 800; }
    .quantity-pill { display: inline-flex; align-items: center; padding: 5px 9px; border-radius: 999px; color: #475467; background: #F2F4F7; font-size: 0.76rem; font-weight: 700; }
    .market-state { height: 180px; text-align: center; color: #7A8494; }
    .app-toast { position: fixed; right: 24px; bottom: 24px; z-index: 1090; max-width: min(360px, calc(100vw - 48px)); padding: 13px 16px; border-radius: 12px; color: #fff; background: #344054; box-shadow: 0 14px 34px rgba(27, 39, 58, 0.22); opacity: 0; transform: translateY(16px); pointer-events: none; transition: 0.22s ease; }
    .app-toast.show { opacity: 1; transform: translateY(0); }
    .app-toast.success { background: #168A59; }
    .app-toast.error { background: #344054; border-left: 4px solid #E37216; }
    @media (max-width: 991.98px) { .market-filter-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } .filter-button { width: 100%; } .market-table { table-layout: auto; } }
    @media (max-width: 575.98px) { .market-hero { align-items: flex-start; flex-direction: column; padding: 20px; } .market-filter-grid { grid-template-columns: 1fr; } .market-card-header { align-items: flex-start; flex-direction: column; } }
</style>

<div class="container-fluid px-0 market-page">
    <section class="market-hero" aria-label="Market header">
        <div class="market-hero-content">
            <div class="live-badge">Live Market</div>
            <h2>Bybit P2P Market</h2>
            <p>Browse live advertiser prices and quantities across supported markets.</p>
        </div>
    </section>

    <div class="card market-card">
        <div class="card-header market-card-header">
            <div>
                <h5>Market listing</h5>
                <p class="text-muted mb-0 small" id="marketSubtitle">USDT / USD</p>
            </div>
        </div>

        <div class="card-body">
            <div class="market-filter-grid">
                <div>
                    <label class="form-label" for="tokenSelect">Token</label>
                    <select class="form-control" id="tokenSelect">
                        <option value="USDT">USDT</option>
                        <option value="BTC">BTC</option>
                        <option value="ETH">ETH</option>
                        <option value="BNB">BNB</option>
                        <option value="SOL">SOL</option>
                    </select>
                </div>
                <div>
                    <label class="form-label" for="currencySelect">Currency</label>
                    <select class="form-control" id="currencySelect">
                        <option value="USD">USD</option>
                        <option value="NGN">NGN</option>
                        <option value="EUR">EUR</option>
                        <option value="GBP">GBP</option>
                        <option value="CNY">CNY</option>
                    </select>
                </div>
                <div>
                    <label class="form-label" for="sortBySelect">Sort by</label>
                    <select class="form-control" id="sortBySelect">
                        <option value="price">Price</option>
                        <option value="orders">Orders</option>
                        <option value="completion_rate">Completion Rate</option>
                    </select>
                </div>
                <button class="btn filter-button" id="filterBtn">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
            </div>
        </div>

        <div class="market-result-bar">
            <strong id="marketCount">Loading market...</strong>
            <span class="market-live-status">Live updates</span>
        </div>

        <div class="table-responsive">
            <table class="table market-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Advertiser</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Recent Orders</th>
                        <th>Completion</th>
                    </tr>
                </thead>
                <tbody id="marketTableBody">
                    <tr><td colspan="5" class="market-state">
                        <div class="spinner-border spinner-border-sm text-warning me-2"></div>Loading market data...
                    </td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const API_URL = "{{ auth()->user()->api_url }}";
        const API_KEY = "{{ auth()->user()->bybit_api_key }}";
        const API_SECRET = "{{ auth()->user()->bybit_api_secret }}";

        const tokenSelect = document.getElementById("tokenSelect");
        const currencySelect = document.getElementById("currencySelect");
        const sortBySelect = document.getElementById("sortBySelect");
        const filterBtn = document.getElementById("filterBtn");
        const marketTableBody = document.getElementById("marketTableBody");

        let selectedToken = "USDT";
        let selectedCurrency = "USD";
        let selectedSortBy = "price";
        let timer = null;
        let isFetching = false;

        function showToast(msg, type = "success") {
            const toast = document.getElementById("toast");
            toast.className = "app-toast show " + type;
            toast.innerText = msg;
            setTimeout(() => {
                toast.className = "app-toast";
            }, 2000);
        }

        async function fetchMarket() {
            if (isFetching) return;
            isFetching = true;
            try {
                const res = await fetch(`${API_URL}/analyze-market`, {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({
                        api_key: API_KEY,
                        api_secret: API_SECRET,
                        tokenId: selectedToken,
                        currencyId: selectedCurrency,
                        side: "0",
                        minAmount: 0,
                        marginPct: 4,
                        limit: 30,
                        sortBy: selectedSortBy
                    })
                });

                const data = await res.json();
                const items = data.top_10_competitors || data;

                if (!items || (data.status === false && !data.top_10_competitors) || data.error) {
                    showToast("Failed to load market", "error");
                    return;
                }
                renderTable(items);
            } catch (err) {
                console.error(err);
                showToast("Network error", "error");
                marketTableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="market-state text-danger">
                            <i class="bi bi-exclamation-circle d-block fs-4 mb-2"></i>Unable to load market data
                        </td>
                    </tr>`;
                document.getElementById("marketCount").innerText = "Market unavailable";
            } finally {
                isFetching = false;
            }
        }

        function renderTable(items) {
            if (!items || items.length === 0) {
                marketTableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="market-state">
                            <i class="bi bi-inbox fs-4 d-block mb-2"></i>No market data found
                        </td>
                    </tr>`;
                document.getElementById("marketCount").innerText = "0 advertisers";
                return;
            }

            marketTableBody.innerHTML = "";
            items.forEach(item => {
                const name = item.nickName || item.nickname || "Unknown advertiser";
                const price = parseFloat(item.price);
                const quantity = item.quantity || item.maxAmount || "N/A";
                const orders = item.recentOrderNum ?? "—";
                const completion = item.recentExecuteRate ?? "—";
                const initial = name === "Unknown advertiser"
                    ? "?"
                    : name.trim().slice(0, 2).toUpperCase();

                marketTableBody.innerHTML += `
                    <tr>
                        <td>
                            <div class="advertiser-cell">
                                <span class="advertiser-avatar">${escapeHtml(initial)}</span>
                                <div>
                                    <div class="advertiser-name">${escapeHtml(name)}</div>
                                    <div class="advertiser-meta">P2P advertiser</div>
                                </div>
                            </div>
                        </td>
                        <td><span class="market-price">${Number.isFinite(price) ? price.toLocaleString(undefined, { maximumFractionDigits: 8 }) : "—"}</span></td>
                        <td><span class="quantity-pill">${escapeHtml(quantity)}</span></td>
                        <td class="text-muted">${escapeHtml(orders)}</td>
                        <td class="text-muted">${escapeHtml(completion)}</td>
                    </tr>
                `;
            });
            document.getElementById("marketCount").innerText =
                `${items.length} advertiser${items.length === 1 ? "" : "s"}`;
        }

        function escapeHtml(value) {
            const element = document.createElement("div");
            element.textContent = String(value);
            return element.innerHTML;
        }

        filterBtn.addEventListener("click", function () {
            selectedToken = tokenSelect.value;
            selectedCurrency = currencySelect.value;
            selectedSortBy = sortBySelect.value;
            document.getElementById("marketSubtitle").innerText =
                `${selectedToken} / ${selectedCurrency} · ${selectedSortBy.replace("_", " ")}`;

            showToast(
                `Loading ${selectedToken}/${selectedCurrency} sorted by ${selectedSortBy}...`
            );
            startLive();
        });

        function startLive() {
            if (timer) {
                clearTimeout(timer);
                timer = null;
            }
            poll();
        }

        function poll() {
            if (isFetching) {
                timer = setTimeout(poll, 1000);
                return;
            }
            fetchMarket().finally(() => {
                timer = setTimeout(poll, 1000);
            });
        }
        startLive();
    });
</script>
@endsection