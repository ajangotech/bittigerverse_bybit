@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="orders-hero mb-4">
        <div>
            <p class="orders-eyebrow mb-2">Marketplace</p>
            <h2 class="mb-1">Orders</h2>
            <p class="mb-0">Review and manage pending Bybit P2P orders.</p>
        </div>
        <div class="orders-summary">
            <span id="orderCount">0</span>
            <small id="orderCountLabel">Orders loaded</small>
        </div>
    </div>

    <div class="card automation-card mb-4">
        <div class="card-header automation-card-header">
            <div>
                <h5 class="mb-1">Mark as Paid Automation</h5>
                <p class="text-muted mb-0 small">Automatically checks pending orders every 30 seconds</p>
            </div>
            <button id="toggleAutomation" type="button" class="btn automation-toggle btn-success px-4">
                <span class="spinner-border spinner-border-sm d-none me-2" role="status"></span>
                <span id="toggleText">Loading...</span>
            </button>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-sm-6 col-xl-3">
                    <div class="automation-stat">
                        <small>Automation</small>
                        <strong id="stateBadge" class="text-secondary">Loading</strong>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="automation-stat">
                        <small>Last Checked</small>
                        <strong id="lastChecked">Never</strong>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="automation-stat">
                        <small>Orders Checked</small>
                        <strong id="checkedCount">0</strong>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="automation-stat">
                        <small>Marked Paid</small>
                        <strong id="markedCount" class="text-success">0</strong>
                    </div>
                </div>
            </div>
            <div class="automation-status">
                <div>
                    <small class="text-muted d-block mb-1">Latest Status</small>
                    <strong id="latestStatus">Waiting for status...</strong>
                    <div id="latestError" class="small text-danger d-none mt-1"></div>
                </div>
                <button id="runNow" type="button" class="btn btn-light">
                    <i class="bi bi-arrow-repeat me-1"></i> Run Now
                </button>
            </div>
        </div>
    </div>

    <div class="card orders-card">
        <div class="card-header orders-card-header">
            <div>
                <h5 class="mb-1">Order management</h5>
                <p class="text-muted mb-0 small" id="orderSubtitle">Showing pending orders</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button id="refreshOrders" type="button" class="btn btn-light">
                    <i class="bi bi-arrow-clockwise me-1"></i>
                    Refresh
                </button>
                <select id="orderType" class="form-select order-filter" aria-label="Order type">
                    <option value="pending">Pending Orders</option>
                    <option value="all">All Orders</option>
                </select>
            </div>
        </div>

        <div id="loader" class="orders-loading d-none">
            <div class="spinner-border text-warning" role="status"></div>
            <span>Fetching orders...</span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="ordersTable" class="table orders-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Market</th>
                            <th>Qty</th>
                            <th>Fiat Amount</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="ordersTableBody"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .orders-hero {
        min-height: 136px; display:flex; align-items:center; justify-content:space-between;
        padding:24px 28px; border-radius:16px; color:#fff;
        background:linear-gradient(120deg,#202939,#394252);
    }
    .orders-hero h2 { font-size:2rem; font-weight:800; letter-spacing:-.04em; }
    .orders-hero p { color:#C9D0DB; }
    .orders-eyebrow { color:#F7B17D; font-size:.72rem; font-weight:800; text-transform:uppercase; letter-spacing:.14em; }
    .orders-summary { min-width:126px; text-align:center; padding:14px 18px; border:1px solid rgba(255,255,255,.12); border-radius:14px; background:rgba(255,255,255,.06); }
    .orders-summary span { display:block; font-size:1.6rem; line-height:1; font-weight:800; }
    .orders-summary small { display:block; margin-top:7px; color:#CDD3DD; }
    .orders-card { overflow:hidden; border-radius:16px; }
    .orders-card-header { min-height:76px; display:flex; align-items:center; justify-content:space-between; gap:16px; padding:16px 20px; border-bottom:1px solid #EEF0F4; }
    .orders-card-header h5 { font-size:1rem; font-weight:800; }
    .order-filter { width:150px; }
    .automation-card { overflow:hidden; border-radius:16px; }
    .automation-card-header { min-height:76px; display:flex; align-items:center; justify-content:space-between; gap:16px; padding:16px 20px; border-bottom:1px solid #EEF0F4; }
    .automation-card-header h5 { font-size:1rem; font-weight:800; }
    .automation-toggle { min-width:122px; }
    .automation-stat { min-height:82px; display:flex; flex-direction:column; justify-content:center; padding:14px 16px; border:1px solid #EEF0F4; border-radius:12px; background:#FAFBFC; }
    .automation-stat small { color:#8A93A2; margin-bottom:5px; }
    .automation-stat strong { font-size:1rem; }
    .automation-status { min-height:68px; display:flex; align-items:center; justify-content:space-between; gap:16px; padding:12px 14px; border:1px solid #EEF0F4; border-radius:12px; }
    .orders-loading { height:86px; display:flex; align-items:center; justify-content:center; gap:10px; color:#667085; border-bottom:1px solid #EEF0F4; }
    .orders-loading.d-none { display:none !important; }
    .orders-table thead th { height:46px; padding:.65rem 1rem; color:#87909F; background:#F9FAFB; font-size:.68rem; text-transform:uppercase; letter-spacing:.07em; }
    .orders-table tbody td { padding:.95rem 1rem; border-bottom:1px solid #F0F2F5; font-size:.84rem; }
    .orders-table tbody tr:last-child td { border-bottom:0; }
    .order-market { display:flex; align-items:center; gap:9px; }
    .order-token { width:34px; height:34px; display:grid; place-items:center; border-radius:10px; background:#FFF3E8; color:#D56A13; font-size:.72rem; font-weight:800; }
    .order-status { display:inline-flex; align-items:center; gap:6px; padding:5px 9px; border-radius:999px; font-size:.72rem; font-weight:750; }
    .order-status::before { content:''; width:6px; height:6px; border-radius:50%; background:currentColor; }
    .order-pending { color:#B54708; background:#FFFAEB; }
    .order-completed { color:#168A59; background:#ECFDF3; }
    .order-cancelled { color:#D92D20; background:#FEF3F2; }
    .order-default { color:#667085; background:#F2F4F7; }
    .mark-paid-btn { white-space:nowrap; border:1px solid #F9C68F; color:#C95D10; background:#FFF7EF; }
    .mark-paid-btn:hover { color:#fff; background:#E37216; border-color:#E37216; }
    .order-details-grid {
        display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px;
    }
    .order-details-grid div {
        min-height:68px; display:flex; flex-direction:column; justify-content:center;
        padding:12px 14px; border:1px solid #EEF0F4; border-radius:12px; background:#FAFBFC;
    }
    .order-details-grid small { color:#8A93A2; margin-bottom:5px; }
    .order-details-grid strong { color:#344054; overflow-wrap:anywhere; }
    .dataTables_wrapper .dataTables_info { padding:12px 20px; color:#667085; }
    .dataTables_wrapper .dataTables_paginate { padding:10px 16px; }
    @media (max-width:767.98px) {
        .orders-hero { align-items:flex-start; flex-direction:column; }
        .orders-summary { width:100%; }
        .orders-card-header { align-items:flex-start; flex-direction:column; }
        .orders-card-header > div:last-child { width:100%; }
        .order-filter { flex:1; }
        .order-details-grid { grid-template-columns:1fr; }
        .automation-card-header { align-items:flex-start; flex-direction:column; }
        .automation-toggle { width:100%; }
        .automation-status { align-items:flex-start; flex-direction:column; }
    }
</style>
@endpush

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const API_URL = "{{ auth()->user()->api_url }}";
    const API_KEY = "{{ auth()->user()->bybit_api_key }}";
    const API_SECRET = "{{ auth()->user()->bybit_api_secret }}";

let table;
const ordersMap = new Map();

// ==========================
// INIT
// ==========================
document.addEventListener("DOMContentLoaded", () => {
    initTable();
    loadOrders("pending");

    document.getElementById('orderType').addEventListener('change', function () {
        const type = this.value;
        loadOrders(type);
    });

    document.getElementById('refreshOrders').addEventListener('click', function () {
        loadOrders(document.getElementById('orderType').value);
    });
});

// ==========================
// INIT DATATABLE
// ==========================
function initTable() {
    table = $('#ordersTable').DataTable({
        pageLength: 10,
        ordering: true,
        searching: true,
        destroy: true,
        responsive: true,
        language: {
            search: '',
            searchPlaceholder: 'Search orders...',
            zeroRecords: 'No matching orders found',
            emptyTable: 'No orders available'
        }
    });
}

// ==========================
// LOAD ORDERS
// ==========================
async function loadOrders(type = "pending") {

    const loader = document.getElementById('loader');
    const tbody = document.getElementById('ordersTableBody');

    loader.classList.remove('d-none');
    tbody.innerHTML = "";

    try {

        const endpoint = type === "pending"
            ? `${API_URL}/pending-orders`
            : `${API_URL}/orders`;

        const res = await fetch(endpoint, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
            },
            body: JSON.stringify({
                api_key: API_KEY,
                api_secret: API_SECRET,
                page: "1",
                size: "10"
            })
        });

        const data = await res.json();

        const items = data?.result?.items || [];

        table.clear();
        ordersMap.clear();

        items.forEach(order => {
            ordersMap.set(String(order.id), order);
            const statusBadge = getStatusBadge(order.status);
            const market = `${escapeHtml(order.tokenId || '—')}/${escapeHtml(order.currencyId || '—')}`;
            const token = escapeHtml((order.tokenId || '—').slice(0, 2));

            table.row.add([
                `<span class="fw-bold">${escapeHtml(order.id || '---')}</span>`,
                `<div class="order-market"><span class="order-token">${token}</span><div><span class="fw-bold">${market}</span></div></div>`,
                `<div><span class="fw-bold">${formatNumber(order.notifyTokenQuantity)}</span><small class="d-block text-muted">${escapeHtml(order.notifyTokenId || order.tokenId || '—')}</small></div>`,
                formatCurrency(order.amount),
                formatCurrency(order.price),
                statusBadge,
                formatDate(order.createDate),
                getActionButtons(order)
            ]);
        });

        table.draw();
        document.getElementById('orderCount').textContent = items.length;
        document.getElementById('orderSubtitle').textContent =
            type === 'pending' ? 'Showing pending orders' : 'Showing all available orders';

    } catch (err) {
        console.error("Error loading orders:", err);
        Swal.fire({
            icon: 'error',
            title: 'Unable to load orders',
            text: err.message || 'Failed to load orders'
        });
    } finally {
        loader.classList.add('d-none');
    }
}


function getActionButtons(order) {
    const detailsButton = `
        <button class="btn btn-light btn-sm me-1"
            onclick='showOrderDetails(${JSON.stringify(String(order.id || ''))})'>
            <i class="bi bi-eye"></i>
            <span class="d-none d-xl-inline ms-1">Details</span>
        </button>
    `;

    if (Number(order.status) !== 10) {
        return detailsButton;
    }

    return `
        ${detailsButton}
        <button class="btn mark-paid-btn btn-sm"
            onclick='markAsPaid(${JSON.stringify(String(order.id || ''))})'>
            <i class="bi bi-credit-card"></i>
            <span class="d-none d-xl-inline ms-1">Mark Paid</span>
        </button>
    `;
}

function showOrderDetails(orderId) {
    const order = ordersMap.get(String(orderId));
    if (!order) return;
    const side = Number(order.side) === 0 ? 'Buy' : 'Sell';
    const remaining = Number(order.transferLastSeconds || 0);
    const remainingText = remaining > 0
        ? `${Math.floor(remaining / 60)}m ${remaining % 60}s`
        : 'No active timer';

    Swal.fire({
        title: 'Order Details',
        width: 720,
        confirmButtonColor: '#E37216',
        html: `
            <div class="order-details-grid text-start">
                <div><small>Order ID</small><strong>${escapeHtml(order.id || '—')}</strong></div>
                <div><small>Market</small><strong>${escapeHtml(order.tokenId || '—')}/${escapeHtml(order.currencyId || '—')}</strong></div>
                <div><small>Qty</small><strong>${formatNumber(order.notifyTokenQuantity)} ${escapeHtml(order.notifyTokenId || order.tokenId || '')}</strong></div>
                <div><small>Fiat Amount</small><strong>${formatCurrency(order.amount)}</strong></div>
                <div><small>Price</small><strong>${formatCurrency(order.price)}</strong></div>
                <div><small>Side</small><strong>${side}</strong></div>
                <div><small>Status</small><strong>${getStatusText(order.status)}</strong></div>
                <div><small>Fee</small><strong>${formatNumber(order.fee)}</strong></div>
                <div><small>Buyer</small><strong>${escapeHtml(order.buyerRealName || '—')}</strong></div>
                <div><small>Seller</small><strong>${escapeHtml(order.sellerRealName || '—')}</strong></div>
                <div><small>Counterparty</small><strong>${escapeHtml(order.targetNickName || '—')}</strong></div>
                <div><small>Time Remaining</small><strong>${remainingText}</strong></div>
                <div><small>Created</small><strong>${formatDate(order.createDate)}</strong></div>
                <div><small>Unread Messages</small><strong>${escapeHtml(order.unreadMsgCount ?? 0)}</strong></div>
            </div>
        `
    });
}

function getStatusText(status) {
    const map = { 10: 'Pending', 20: 'Completed', 30: 'Cancelled' };
    return map[String(status)] || String(status ?? 'Unknown');
}

async function markAsPaid(orderId) {

    const result =
        await Swal.fire({
            title: 'Mark as Paid?',
            text:
                'Are you sure you have sent payment?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText:
                'Yes, Mark Paid',
            confirmButtonColor:
                '#E37216'
        });

    if (!result.isConfirmed) {
        return;
    }

    try {

        Swal.fire({
            title: 'Processing...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        const res =
            await fetch(
                `/dashboard/orders/${encodeURIComponent(orderId)}/mark-paid`,
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        orderId: orderId
                    })
                }
            );

        const data =
            await res.json();

        Swal.close();

        console.log(data);

        /*
        Success Response
        */
        if (
            data.status === true ||
            data.result ||
            data.ret_code === 0 ||
            data.retCode === 0
        ) {
            ordersMap.delete(String(orderId));
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text:
                    'Order marked as paid.'
            });

            loadOrders(
                document.getElementById(
                    'orderType'
                ).value
            );

            return;
        }

        Swal.fire({
            icon: 'error',
            title: 'Error',
            text:
                data.ret_msg ||
                data.error ||
                'Failed to mark paid.'
        });

    }
    catch (err) {

        console.log(err);

        Swal.fire({
            icon: 'error',
            title: 'Error',
            text:
                'Unable to connect to server.'
        });
    }
}

// ==========================
// STATUS BADGE
// ==========================
function getStatusBadge(status) {
    const map = {
        10: '<span class="order-status order-pending">Pending</span>',
        20: '<span class="order-status order-completed">Completed</span>',
        30: '<span class="order-status order-cancelled">Cancelled</span>'
    };
    return map[String(status)] || `<span class="order-status order-default">${escapeHtml(status ?? 'Unknown')}</span>`;
}

// ==========================
// FORMAT DATE
// ==========================
function formatDate(timestamp) {
    if (!timestamp) return '---';
    const value = Number(timestamp);
    const date = new Date(value);
    return Number.isNaN(date.getTime()) ? '---' : date.toLocaleString([], {
        year: 'numeric',
        month: 'short',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function formatNumber(value) {
    const number = Number(value);
    return Number.isFinite(number)
        ? number.toLocaleString(undefined, { maximumFractionDigits: 8 })
        : '---';
}

function formatCurrency(value) {
    const number = Number(value);
    if (!Number.isFinite(number)) return '---';
    return `₦${number.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
}

function escapeHtml(value) {
    const element = document.createElement('div');
    element.textContent = String(value);
    return element.innerHTML;
}

const automationToggle = document.getElementById('toggleAutomation');
const automationToggleText = document.getElementById('toggleText');
const automationRunNow = document.getElementById('runNow');
let automationEnabled = false;

async function automationRequest(url, options = {}) {
    const response = await fetch(url, {
        ...options,
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            ...(options.headers || {})
        }
    });
    const data = await response.json();
    if (!response.ok) {
        throw new Error(data.error || data.message || 'Automation request failed.');
    }
    return data;
}

function renderAutomation(data) {
    const automation = data.automation || {};
    automationEnabled = Boolean(data.enabled);
    automationToggle.className = automationEnabled
        ? 'btn automation-toggle btn-danger px-4'
        : 'btn automation-toggle btn-success px-4';
    automationToggleText.textContent = automationEnabled ? 'Turn Off' : 'Turn On';
    document.getElementById('stateBadge').textContent = automationEnabled ? 'ON - Running' : 'OFF - Stopped';
    document.getElementById('stateBadge').className = automationEnabled
        ? 'text-success'
        : 'text-secondary';
    document.getElementById('lastChecked').textContent =
        automation.last_checked_at ? new Date(automation.last_checked_at).toLocaleString() : 'Never';
    document.getElementById('checkedCount').textContent = automation.checked_count ?? 0;
    document.getElementById('markedCount').textContent = automation.marked_count ?? 0;
    document.getElementById('latestStatus').textContent =
        (automation.last_status || 'idle').toUpperCase();

    const errorElement = document.getElementById('latestError');
    if (automation.last_error) {
        errorElement.textContent = automation.last_error;
        errorElement.classList.remove('d-none');
    } else {
        errorElement.classList.add('d-none');
    }
}

async function refreshAutomationStatus() {
    try {
        renderAutomation(await automationRequest('/dashboard/mark-paid/status'));
    } catch (error) {
        document.getElementById('latestStatus').textContent = 'Status unavailable';
        document.getElementById('latestError').textContent = error.message;
        document.getElementById('latestError').classList.remove('d-none');
    }
}

automationToggle.addEventListener('click', async () => {
    automationToggle.disabled = true;
    automationToggle.querySelector('.spinner-border').classList.remove('d-none');
    try {
        renderAutomation(await automationRequest('/dashboard/mark-paid/toggle', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ enabled: !automationEnabled })
        }));
        loadOrders(document.getElementById('orderType').value);
    } catch (error) {
        Swal.fire({ icon: 'error', title: 'Automation error', text: error.message });
    } finally {
        automationToggle.disabled = false;
        automationToggle.querySelector('.spinner-border').classList.add('d-none');
    }
});

automationRunNow.addEventListener('click', async () => {
    automationRunNow.disabled = true;
    try {
        const data = await automationRequest('/dashboard/mark-paid/run', { method: 'POST' });
        renderAutomation({ enabled: Boolean(data.automation?.enabled), automation: data.automation });
        loadOrders(document.getElementById('orderType').value);
    } catch (error) {
        Swal.fire({ icon: 'error', title: 'Automation error', text: error.message });
    } finally {
        automationRunNow.disabled = false;
    }
});

refreshAutomationStatus();
setInterval(refreshAutomationStatus, 5000);
</script>

@endsection