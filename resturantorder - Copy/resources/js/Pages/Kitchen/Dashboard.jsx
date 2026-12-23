import KitchenLayout from '@/Layouts/KitchenLayout';
import { Head, router, usePage } from '@inertiajs/react';
import { useEffect, useState } from 'react';

const columns = [
    { status: 'pending', title: 'New orders', icon: 'fa-bell', action: 'preparing', actionLabel: 'Start preparing' },
    { status: 'preparing', title: 'Preparing', icon: 'fa-fire-burner', action: 'ready', actionLabel: 'Mark ready' },
    { status: 'ready', title: 'Ready for pickup', icon: 'fa-circle-check', action: 'completed', actionLabel: 'Complete order' },
];

function formatElapsed(createdAt, now) {
    const elapsedSeconds = Math.max(0, Math.floor((now - new Date(createdAt).getTime()) / 1000));
    const hours = Math.floor(elapsedSeconds / 3600);
    const minutes = Math.floor((elapsedSeconds % 3600) / 60);
    const seconds = elapsedSeconds % 60;
    const pad = (value) => String(value).padStart(2, '0');

    return hours > 0
        ? `${hours}:${pad(minutes)}:${pad(seconds)}`
        : `${pad(minutes)}:${pad(seconds)}`;
}

function KitchenOrderCard({ order, now, nextStatus, actionLabel, processing, onAdvance }) {
    return (
        <article className="kitchen-order-card">
            <header className="kitchen-order-card-header">
                <div>
                    <span className="kitchen-order-number">Order {order.order_no}</span>
                    <span className="kitchen-order-customer">Guest order</span>
                </div>
                <span className="kitchen-order-age" title="Time since this order was placed">
                    <small>Elapsed</small>
                    <span className="kitchen-order-timer">
                        <i className="far fa-clock" />
                        {formatElapsed(order.placed_at, now)}
                    </span>
                </span>
            </header>

            <div className="kitchen-order-meta">
                <span><i className="fas fa-chair" /> Table {order.dining_table?.name ?? '—'}</span>
                <span><i className="far fa-calendar" /> {new Date(order.placed_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</span>
            </div>

            <div className="kitchen-order-items">
                {order.items.map((item) => (
                    <div className="kitchen-order-item" key={item.id}>
                        <span className="kitchen-order-item-icon"><i className="fas fa-utensils" /></span>
                        <span className="kitchen-order-item-name">{item.item_name}</span>
                        <strong>×{item.qty}</strong>
                    </div>
                ))}
            </div>

            <footer className="kitchen-order-card-footer">
                <span>{order.items.reduce((quantity, item) => quantity + item.qty, 0)} items · {Number(order.subtotal).toFixed(2)}</span>
                <button type="button" disabled={processing} onClick={() => onAdvance(order.id, nextStatus)}>
                    {processing ? 'Updating...' : actionLabel}
                    {!processing && <i className="fas fa-arrow-right" />}
                </button>
            </footer>
        </article>
    );
}

export default function Dashboard({ orders, counts }) {
    const { errors, flash } = usePage().props;
    const [now, setNow] = useState(Date.now());
    const [processingOrderId, setProcessingOrderId] = useState(null);

    useEffect(() => {
        const timer = window.setInterval(() => setNow(Date.now()), 1000);
        const refresh = window.setInterval(() => {
            router.reload({ only: ['orders', 'counts'], preserveScroll: true });
        }, 15000);

        return () => {
            window.clearInterval(timer);
            window.clearInterval(refresh);
        };
    }, []);

    const advanceOrder = (orderId, status) => {
        setProcessingOrderId(orderId);
        router.patch(route('kitchen.orders.status', orderId), { status }, {
            preserveScroll: true,
            onFinish: () => setProcessingOrderId(null),
        });
    };

    return (
        <KitchenLayout>
            <Head title="Kitchen Order Line" />
            <div className="kitchen-page">
                <header className="kitchen-page-heading">
                    <div>
                        <span className="kitchen-eyebrow">Restaurant operations</span>
                        <h1>Order line</h1>
                        <p>Review every item and keep orders moving through the kitchen.</p>
                    </div>
                    <span className="kitchen-live-status">Live order line</span>
                </header>

                {flash?.status && <div className="kitchen-flash-status" role="status">{flash.status}</div>}
                {errors?.status && <div className="kitchen-flash-error" role="alert">{errors.status}</div>}

                <section className="kitchen-summary" aria-label="Active order totals">
                    {columns.map((column) => (
                        <article className={`kitchen-summary-card ${column.status}`} key={column.status}>
                            <span className="kitchen-summary-icon"><i className={`fas ${column.icon}`} /></span>
                            <span><small>{column.title}</small><strong>{counts[column.status]}</strong></span>
                        </article>
                    ))}
                    <div className="kitchen-refresh-note"><i className="fas fa-rotate" /> Updates every 15 seconds</div>
                </section>

                <section className="kitchen-order-board" aria-label="Kitchen order queue">
                    {columns.map((column) => {
                        const columnOrders = orders.filter((order) => order.status === column.status);
                        return (
                            <section className={`kitchen-order-column ${column.status}`} key={column.status}>
                                <header className="kitchen-column-heading">
                                    <span className={`kitchen-column-icon ${column.status}`}>
                                        <i className={`fas ${column.icon}`} />
                                    </span>
                                    <h2>{column.title}</h2>
                                    <span className="kitchen-column-count">{columnOrders.length}</span>
                                </header>

                                <div className="kitchen-column-orders">
                                    {columnOrders.map((order) => (
                                        <KitchenOrderCard
                                            key={order.id}
                                            order={order}
                                            now={now}
                                            nextStatus={column.action}
                                            actionLabel={column.actionLabel}
                                            processing={processingOrderId !== null}
                                            onAdvance={advanceOrder}
                                        />
                                    ))}
                                    {columnOrders.length === 0 && (
                                        <div className="kitchen-column-empty">
                                            <i className="fas fa-mug-hot" />
                                            <span>No {column.status === 'pending' ? 'new' : column.status} orders</span>
                                        </div>
                                    )}
                                </div>
                            </section>
                        );
                    })}
                </section>

                <p className="kitchen-timer-note">
                    <i className="fas fa-circle-info" />
                    The timer starts from the saved order time and continues while the order moves between stations.
                </p>
            </div>
        </KitchenLayout>
    );
}
