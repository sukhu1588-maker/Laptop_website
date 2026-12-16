@extends('layouts.master')

@section('title', 'Arsenal | Order Tracking')

@section('content')
<style>
    .tracking-shell {
        padding: 2.5rem 0 4rem;
    }
    .tracking-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    .tracking-toolbar-copy {
        color: #a7b7cf;
        font-size: .9rem;
    }
    .tracking-refresh-status {
        min-height: 1.25rem;
        color: #9bf3d3;
        font-size: .8rem;
        text-align: right;
    }
    .tracking-card {
        position: relative;
        overflow: hidden;
        background: linear-gradient(180deg, rgba(15, 23, 36, 0.96), rgba(8, 12, 20, 0.96));
        border: 1px solid rgba(120, 145, 179, 0.35);
        border-radius: 28px;
        box-shadow: 0 24px 60px rgba(0,0,0,0.28);
    }
    .tracking-card::before {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at top right, rgba(45, 212, 191, 0.18), transparent 32%),
                    radial-gradient(circle at bottom left, rgba(255, 93, 58, 0.15), transparent 34%);
        pointer-events: none;
    }
    .tracking-header {
        position: relative;
        z-index: 1;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 1rem;
        padding: 2rem 2rem 1.25rem;
        border-bottom: 1px solid rgba(120, 145, 179, 0.2);
    }
    .tracking-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: 1px solid rgba(45, 212, 191, 0.4);
        border-radius: 999px;
        background: rgba(16, 185, 129, 0.08);
        color: #8ef0d7;
        padding: 0.45rem 0.8rem;
        font-size: 0.7rem;
        letter-spacing: 0.12rem;
        text-transform: uppercase;
        font-weight: 800;
    }
    .tracking-cta {
        border: 1px solid rgba(255, 93, 58, 0.4);
        background: rgba(255, 93, 58, 0.08);
        color: #ffd2c6;
        border-radius: 999px;
        padding: 0.7rem 1rem;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.1rem;
        text-transform: uppercase;
    }
    .tracking-cta:hover, .tracking-cta:focus-visible {
        background: rgba(255, 93, 58, 0.18);
        border-color: rgba(255, 93, 58, 0.75);
        color: #fff;
    }
    .tracking-body {
        position: relative;
        z-index: 1;
        padding: 2rem;
    }
    .tracking-intro {
        max-width: 760px;
        margin-bottom: 1.5rem;
        color: #a7b7cf;
        line-height: 1.65;
    }
    .tracking-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .tracking-summary-card {
        min-width: 0;
        padding: 1rem 1.1rem;
        border: 1px solid rgba(120, 145, 179, 0.2);
        border-radius: 16px;
        background: rgba(9, 15, 25, 0.58);
    }
    .tracking-summary-card small {
        display: block;
        margin-bottom: .4rem;
        color: #9aabc3;
        font-size: .68rem;
        font-weight: 800;
        letter-spacing: .1rem;
        text-transform: uppercase;
    }
    .tracking-summary-card strong {
        color: #fff;
        font-size: 1rem;
        overflow-wrap: anywhere;
    }
    .tracking-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(280px, 0.85fr);
        gap: 1.5rem;
    }
    .status-panel {
        background: rgba(9, 15, 25, 0.7);
        border: 1px solid rgba(120, 145, 179, 0.2);
        border-radius: 22px;
        padding: 1.25rem;
    }
    .status-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }
    .status-value {
        font-size: 2.2rem;
        font-weight: 900;
        letter-spacing: -0.06em;
        color: #fff;
    }
    .mini-badge {
        padding: 0.45rem 0.7rem;
        border-radius: 999px;
        font-size: 0.7rem;
        letter-spacing: 0.08rem;
        text-transform: uppercase;
        font-weight: 800;
        background: rgba(16, 185, 129, 0.15);
        border: 1px solid rgba(16, 185, 129, 0.4);
        color: #9bf3d3;
    }
    .progress-track {
        position: relative;
        height: 12px;
        border-radius: 999px;
        background: rgba(148, 163, 184, 0.18);
        overflow: hidden;
        margin-bottom: 1.5rem;
    }
    .progress-fill {
        position: absolute;
        inset: 0 auto 0 0;
        width: 0%;
        border-radius: inherit;
        background: linear-gradient(90deg, #2dd4bf, #22c55e, #f59e0b);
        box-shadow: 0 8px 20px rgba(45, 212, 191, 0.45);
        transition: width 0.45s ease;
    }
    .timeline-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .timeline-item {
        display: flex;
        gap: 0.9rem;
        align-items: flex-start;
        padding: 0.8rem 0.9rem;
        border-radius: 18px;
        border: 1px solid rgba(120, 145, 179, 0.14);
        background: rgba(12, 18, 29, 0.6);
    }
    .timeline-mark {
        flex-shrink: 0;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 900;
        font-size: 0.8rem;
        background: rgba(148, 163, 184, 0.16);
        color: #dfe8f6;
        border: 1px solid rgba(148, 163, 184, 0.2);
    }
    .timeline-item.done .timeline-mark {
        background: linear-gradient(135deg, #10b981, #22c55e);
        border-color: transparent;
        color: white;
    }
    .timeline-item.active .timeline-mark {
        background: linear-gradient(135deg, #f59e0b, #f97316);
        border-color: transparent;
        color: white;
    }
    .timeline-copy h3 {
        margin: 0 0 0.25rem;
        font-size: 1.02rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: #fff;
    }
    .timeline-copy p {
        margin: 0;
        color: var(--bs-secondary-color, #a7b7cf);
        line-height: 1.5;
    }
    .map-card {
        position: relative;
        min-height: 310px;
        background: linear-gradient(155deg, rgba(13, 22, 35, 0.95), rgba(12, 20, 31, 0.82));
        border: 1px solid rgba(120, 145, 179, 0.2);
        border-radius: 24px;
        overflow: hidden;
        padding: 1.25rem;
    }
    .map-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px);
        background-size: 22px 22px;
        mask-image: linear-gradient(180deg, rgba(0,0,0,0.9), rgba(0,0,0,0.4));
    }
    .map-content {
        position: relative;
        z-index: 1;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .live-pill {
        display: inline-flex;
        width: fit-content;
        align-items: center;
        gap: 0.5rem;
        padding: 0.45rem 0.8rem;
        border-radius: 999px;
        border: 1px solid rgba(45, 212, 191, 0.4);
        background: rgba(45, 212, 191, 0.08);
        color: #9bf3d3;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.08rem;
        text-transform: uppercase;
    }
    .live-dot {
        width: 8px;
        height: 8px;
        background: #2dd4bf;
        border-radius: 50%;
        box-shadow: 0 0 0 5px rgba(45, 212, 191, 0.18);
    }
    .order-id-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
    }
    .copy-order-btn {
        border: 1px solid rgba(120, 145, 179, 0.32);
        border-radius: 8px;
        background: rgba(120, 145, 179, 0.1);
        color: #dce9f8;
        padding: .35rem .5rem;
    }
    .copy-order-btn:hover, .copy-order-btn:focus-visible {
        border-color: rgba(45, 212, 191, 0.65);
        color: #9bf3d3;
    }
    .order-box {
        background: rgba(9, 15, 25, 0.82);
        border: 1px solid rgba(120, 145, 179, 0.2);
        border-radius: 18px;
        padding: 1rem;
    }
    .order-box small {
        display: block;
        color: var(--bs-secondary-color, #a7b7cf);
        margin-bottom: 0.35rem;
        text-transform: uppercase;
        letter-spacing: 0.12rem;
        font-size: 0.68rem;
    }
    .order-box strong {
        color: #fff;
        font-size: 1.1rem;
    }
    .shipment-items {
        display: grid;
        gap: .65rem;
        margin: .75rem 0 0;
        padding: 0;
        list-style: none;
    }
    .shipment-items li {
        display: flex;
        justify-content: space-between;
        gap: .75rem;
        color: #dce7f5;
        font-size: .88rem;
    }
    .shipment-items li span:first-child { overflow-wrap: anywhere; }
    .shipment-items li span:last-child {
        flex: 0 0 auto;
        color: #9aabc3;
    }
    .tracking-note {
        padding: .8rem 1rem;
        border: 1px solid rgba(59, 130, 246, .25);
        border-radius: 12px;
        background: rgba(30, 64, 175, .1);
        color: #b9c9df;
        line-height: 1.5;
    }
    .tracking-empty {
        display: grid;
        place-items: center;
        min-height: 380px;
        text-align: center;
        background: linear-gradient(180deg, rgba(15, 23, 36, 0.96), rgba(8, 12, 20, 0.96));
        border: 1px solid rgba(120, 145, 179, 0.2);
        border-radius: 28px;
        color: #cbd5e1;
    }
    @media (max-width: 991px) {
        .tracking-grid {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 575px) {
        .tracking-shell { padding: 1.25rem 0 2.5rem; }
        .tracking-header, .tracking-body { padding: 1.25rem; }
        .tracking-toolbar { align-items: stretch; flex-direction: column; }
        .tracking-refresh-status { text-align: left; }
        .tracking-summary { grid-template-columns: 1fr; gap: .7rem; }
        .tracking-summary-card { padding: .8rem 1rem; }
        .status-value { font-size: 1.7rem; }
        .status-top { align-items: flex-start; }
        .tracking-cta { width: 100%; }
    }
</style>

<div class="tracking-shell">
    <div class="container">
        <div class="tracking-toolbar">
            <div>
                <div class="tracking-kicker"><i class="fa-solid fa-satellite-dish"></i> Order desk</div>
                <div class="tracking-toolbar-copy mt-2">Check the latest order details saved on this device.</div>
            </div>
            <div class="text-sm-end">
                <button type="button" id="refreshTrackingBtn" class="tracking-cta" aria-describedby="refreshTrackingStatus">
                    <i id="refreshTrackingIcon" class="fa-solid fa-rotate me-2" aria-hidden="true"></i>
                    <span id="refreshTrackingLabel">Refresh details</span>
                </button>
                <div id="refreshTrackingStatus" class="tracking-refresh-status mt-2" role="status" aria-live="polite"></div>
            </div>
        </div>

        <div id="trackingEmpty" class="tracking-empty d-none">
            <div>
                <div class="tracking-kicker" style="margin:0 auto 1rem;">No active order</div>
                <h1 class="h2 text-white mb-2">Your next shipment will show up here</h1>
                <p id="trackingEmptyMessage" class="text-secondary mb-4" style="max-width: 520px; margin: 0 auto;">Place an order on this device to see its status and delivery details.</p>
                <a href="{{ route('laptops') }}" class="btn btn-danger fw-bold">Explore laptops</a>
            </div>
        </div>

        <div id="trackingCard" class="tracking-card d-none">
            <div class="tracking-header">
                <div>
                    <span class="tracking-kicker"><i class="fa-solid fa-box-open"></i> Arsenal order desk</span>
                    <h1 class="h2 text-white mt-3 mb-0">Track your order</h1>
                    <p class="tracking-intro mt-2 mb-0">Your order summary and current progress, all in one place.</p>
                </div>
            </div>

            <div class="tracking-body">
                <div class="tracking-note mb-4" role="note">
                    <i class="fa-solid fa-circle-info me-2" aria-hidden="true"></i>
                    This demo saves order details in this browser. Shipment milestones are illustrative until connected to a live fulfilment service.
                </div>
                <div class="tracking-summary" aria-label="Order overview">
                    <div class="tracking-summary-card"><small>Order placed</small><strong id="orderDate">Date unavailable</strong></div>
                    <div class="tracking-summary-card"><small>Payment method</small><strong id="paymentMethod">Not provided</strong></div>
                    <div class="tracking-summary-card"><small>Order total</small><strong id="orderTotal">Not available</strong></div>
                </div>
                <div class="tracking-grid">
                    <div class="status-panel">
                        <div class="status-top">
                            <div>
                                <div class="text-secondary" style="letter-spacing:0.12rem; font-size:0.7rem; text-transform:uppercase; font-weight:800;">Current status</div>
                                <div id="statusName" class="status-value">Preparing</div>
                            </div>
                            <span id="statusBadge" class="mini-badge">In transit</span>
                        </div>

                        <div class="progress-track" role="progressbar" aria-label="Shipment progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                            <div id="progressFill" class="progress-fill"></div>
                        </div>

                        <div id="timelineList" class="timeline-list"></div>
                        <p id="trackingNotice" class="small text-secondary mt-3 mb-0" role="status">Tracking details are saved on this device. Live carrier updates are not connected.</p>
                    </div>

                    <div class="map-card">
                        <div class="map-grid"></div>
                        <div class="map-content">
                            <div class="live-pill"><span class="live-dot"></span> Order overview</div>

                            <div class="order-box">
                                <small>Order ID</small>
                                <div class="order-id-row">
                                    <strong id="orderId">ARS-0000</strong>
                                    <button type="button" id="copyOrderIdBtn" class="copy-order-btn" aria-label="Copy order ID" title="Copy order ID"><i class="fa-regular fa-copy" aria-hidden="true"></i></button>
                                </div>
                            </div>

                            <div class="order-box">
                                <small>Delivering to</small>
                                <strong id="deliveryLocation">Address unavailable</strong>
                            </div>

                            <div class="order-box">
                                <small>Items ordered</small>
                                <strong id="itemCount">0 items</strong>
                                <ul id="shipmentItems" class="shipment-items"></ul>
                            </div>

                            <p id="etaText" class="small text-secondary mb-0">Estimated delivery is shown after dispatch.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const trackingEmpty = document.getElementById('trackingEmpty');
        const trackingCard = document.getElementById('trackingCard');
        const statusName = document.getElementById('statusName');
        const statusBadge = document.getElementById('statusBadge');
        const progressFill = document.getElementById('progressFill');
        const progressTrack = document.querySelector('.progress-track');
        const timelineList = document.getElementById('timelineList');
        const orderIdEl = document.getElementById('orderId');
        const deliveryLocationEl = document.getElementById('deliveryLocation');
        const itemCountEl = document.getElementById('itemCount');
        const etaTextEl = document.getElementById('etaText');
        const orderDateEl = document.getElementById('orderDate');
        const paymentMethodEl = document.getElementById('paymentMethod');
        const orderTotalEl = document.getElementById('orderTotal');
        const shipmentItemsEl = document.getElementById('shipmentItems');
        const trackingNotice = document.getElementById('trackingNotice');
        const trackingEmptyMessage = document.getElementById('trackingEmptyMessage');
        const refreshTrackingBtn = document.getElementById('refreshTrackingBtn');
        const refreshTrackingLabel = document.getElementById('refreshTrackingLabel');
        const refreshTrackingIcon = document.getElementById('refreshTrackingIcon');
        const refreshTrackingStatus = document.getElementById('refreshTrackingStatus');
        const copyOrderIdBtn = document.getElementById('copyOrderIdBtn');

        function readSavedOrder() {
            try {
                const savedOrder = JSON.parse(localStorage.getItem('arsenalOrder') || 'null');
                trackingEmptyMessage.textContent = 'Place an order on this device to see its status and delivery details.';
                return savedOrder && typeof savedOrder === 'object' && typeof savedOrder.id === 'string'
                    ? savedOrder
                    : null;
            } catch (error) {
                trackingEmptyMessage.textContent = 'Saved order details could not be read. Please place your order again or contact support.';
                return null;
            }
        }

        function renderTracking() {
            const order = readSavedOrder();
            if (!order) {
                trackingCard.classList.add('d-none');
                trackingEmpty.classList.remove('d-none');
                return;
            }

            trackingEmpty.classList.add('d-none');
            trackingCard.classList.remove('d-none');

            const stages = [
                { title: 'Order confirmed', detail: 'Your order has been received and is being prepared.' },
                { title: 'Preparing your order', detail: 'The fulfilment team is getting your items ready.' },
                { title: 'Packed & dispatched', detail: 'Your parcel has been packed and handed to the delivery team.' },
                { title: 'Out for delivery', detail: 'Your parcel is with the delivery team.' },
                { title: 'Delivered', detail: 'Your order has been delivered.' }
            ];
            const requestedStep = Number(order.trackingStep ?? 0);
            const step = Number.isFinite(requestedStep)
                ? Math.min(Math.max(Math.trunc(requestedStep), 0), stages.length - 1)
                : 0;
            const currentStage = stages[step];
            const progress = Math.round((step / (stages.length - 1)) * 100);
            const items = Array.isArray(order.items) ? order.items : [];
            const itemCount = items.reduce((count, item) => count + Math.max(1, Number(item.quantity) || 1), 0);
            const parsedDelivery = (() => {
                try {
                    return JSON.parse(localStorage.getItem('deliveryAddress') || 'null');
                } catch (error) {
                    trackingNotice.textContent = 'The saved delivery address could not be read.';
                    return null;
                }
            })();
            const addressParts = [
                parsedDelivery?.address,
                parsedDelivery?.city,
                parsedDelivery?.pin
            ].filter(value => typeof value === 'string' && value.trim() !== '');
            const createdAt = new Date(order.createdAt);
            const formattedDate = Number.isNaN(createdAt.getTime())
                ? 'Date unavailable'
                : new Intl.DateTimeFormat(undefined, { dateStyle: 'medium', timeStyle: 'short' }).format(createdAt);
            const methodLabels = { cod: 'Cash on delivery', razorpay: 'Online payment' };
            const paymentMethod = String(order.paymentMethod || '');
            const total = Number(order.total);

            statusName.textContent = currentStage.title;
            statusBadge.textContent = step === stages.length - 1 ? 'Delivered' : step < 2 ? 'Processing' : 'In transit';
            progressFill.style.width = `${progress}%`;
            progressTrack.setAttribute('aria-valuenow', String(progress));
            orderIdEl.textContent = order.id;
            deliveryLocationEl.textContent = addressParts.length
                ? addressParts.join(', ')
                : typeof parsedDelivery?.city === 'string'
                    ? parsedDelivery.city
                    : 'Address unavailable';
            itemCountEl.textContent = `${itemCount} ${itemCount === 1 ? 'item' : 'items'}`;
            etaTextEl.textContent = step === stages.length - 1
                ? 'Marked delivered in this demo.'
                : 'Estimated delivery will be available after dispatch.';
            orderDateEl.textContent = formattedDate;
            paymentMethodEl.textContent = methodLabels[paymentMethod.toLowerCase()] || paymentMethod || 'Not provided';
            orderTotalEl.textContent = Number.isFinite(total)
                ? `$${total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`
                : 'Not available';

            shipmentItemsEl.replaceChildren();
            items.forEach(product => {
                const row = document.createElement('li');
                const productName = document.createElement('span');
                productName.textContent = typeof product.name === 'string' ? product.name : 'Gaming product';
                const quantity = document.createElement('span');
                quantity.textContent = `× ${Math.max(1, Number(product.quantity) || 1)}`;
                row.append(productName, quantity);
                shipmentItemsEl.append(row);
            });

            timelineList.replaceChildren();
            stages.forEach((stage, index) => {
                const isDone = index < step;
                const isActive = index === step;
                const item = document.createElement('div');
                item.className = `timeline-item${isDone ? ' done' : isActive ? ' active' : ''}`;
                if (isActive) item.setAttribute('aria-current', 'step');

                const mark = document.createElement('div');
                mark.className = 'timeline-mark';
                mark.textContent = isDone ? '✓' : isActive ? '•' : String(index + 1);

                const copy = document.createElement('div');
                copy.className = 'timeline-copy';
                const title = document.createElement('h3');
                title.textContent = stage.title;
                const detail = document.createElement('p');
                detail.textContent = stage.detail;
                copy.append(title, detail);
                item.append(mark, copy);
                timelineList.append(item);
            });
        }

        refreshTrackingBtn.addEventListener('click', () => {
            if (refreshTrackingBtn.disabled) return;

            refreshTrackingBtn.disabled = true;
            refreshTrackingLabel.textContent = 'Refreshing...';
            refreshTrackingIcon.classList.add('fa-spin');
            refreshTrackingStatus.textContent = 'Checking saved order details...';

            window.setTimeout(() => {
                try {
                    renderTracking();
                    const hasOrder = !trackingCard.classList.contains('d-none');
                    const refreshedAt = new Intl.DateTimeFormat(undefined, {
                        hour: 'numeric',
                        minute: '2-digit'
                    }).format(new Date());
                    refreshTrackingStatus.textContent = hasOrder
                        ? `Order details refreshed at ${refreshedAt}.`
                        : `No saved order found on this device. Checked at ${refreshedAt}.`;
                    if (hasOrder) trackingNotice.textContent = `Order details refreshed at ${refreshedAt}.`;
                } catch (error) {
                    refreshTrackingStatus.textContent = 'Could not refresh order details. Please reload the page and try again.';
                    trackingNotice.textContent = 'Could not refresh order details. Please reload the page and try again.';
                } finally {
                    refreshTrackingBtn.disabled = false;
                    refreshTrackingLabel.textContent = 'Refresh details';
                    refreshTrackingIcon.classList.remove('fa-spin');
                }
            }, 120);
        });
        copyOrderIdBtn.addEventListener('click', async () => {
            const order = readSavedOrder();
            if (!order) return;

            try {
                await navigator.clipboard.writeText(order.id);
                trackingNotice.textContent = 'Order ID copied.';
            } catch (error) {
                trackingNotice.textContent = 'Could not copy the order ID. Please select and copy it manually.';
            }
        });
        window.addEventListener('storage', event => {
            if (event.key === 'arsenalOrder' || event.key === 'deliveryAddress') renderTracking();
        });
        renderTracking();
    });
</script>
@endsection
