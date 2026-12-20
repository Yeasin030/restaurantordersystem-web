import DeafultLayout from '@/Layouts/DeafultLayout';
import { Head, Link, usePage } from '@inertiajs/react';

const workflow = [
    { number: '01', title: 'New order', detail: 'Review items and special instructions.', icon: 'fa-bell', style: 'new' },
    { number: '02', title: 'Preparing', detail: 'Prepare and pack the accepted order.', icon: 'fa-fire-burner', style: 'preparing' },
    { number: '03', title: 'Ready', detail: 'Mark packed orders ready for pickup.', icon: 'fa-circle-check', style: 'ready' },
];

export default function Dashboard() {
    const user = usePage().props.auth.user;

    return (
        <DeafultLayout>
            <Head title="Kitchen Dashboard" />
            <div className="account-shell">
                <main className="kitchen-dashboard">
                    <header className="kitchen-dashboard-heading">
                        <div>
                            <span className="kitchen-eyebrow">Restaurant operations</span>
                            <h1>Kitchen station</h1>
                            <p>Welcome, {user.name}. Your kitchen workspace is ready.</p>
                        </div>
                        <div className="kitchen-station-status">
                            <span />
                            Kitchen station
                        </div>
                    </header>

                    <div className="kitchen-dashboard-grid">
                        <section className="account-card kitchen-queue-card">
                            <div className="kitchen-card-heading">
                                <div>
                                    <span className="kitchen-eyebrow">Live workspace</span>
                                    <h2>Order queue</h2>
                                </div>
                                <span className="kitchen-queue-count">0 active</span>
                            </div>

                            <div className="kitchen-empty-state">
                                <div className="kitchen-empty-art">
                                    <span className="kitchen-art-ring ring-one" />
                                    <span className="kitchen-art-ring ring-two" />
                                    <i className="fas fa-bell-slash" />
                                </div>
                                <span className="kitchen-empty-label">All clear</span>
                                <h3>No orders in the queue</h3>
                                <p>
                                    New customer orders will appear here when order submission is connected.
                                </p>
                                <Link href="/menu" className="account-primary kitchen-menu-link">
                                    <i className="fas fa-book-open me-2" />
                                    View restaurant menu
                                </Link>
                            </div>

                            <p className="kitchen-demo-note">
                                <i className="fas fa-circle-info" />
                                Checkout currently runs as a demo and does not save orders.
                            </p>
                        </section>

                        <aside className="account-card kitchen-workflow-card">
                            <div className="kitchen-card-heading">
                                <div>
                                    <span className="kitchen-eyebrow">When orders are enabled</span>
                                    <h2>Kitchen workflow</h2>
                                </div>
                            </div>
                            <div className="kitchen-workflow-list">
                                {workflow.map((step, index) => (
                                    <div className="kitchen-workflow-step" key={step.number}>
                                        <span className={`kitchen-workflow-icon ${step.style}`}>
                                            <i className={`fas ${step.icon}`} />
                                        </span>
                                        <div>
                                            <span className="kitchen-step-number">{step.number} / 03</span>
                                            <h3>{step.title}</h3>
                                            <p>{step.detail}</p>
                                        </div>
                                        {index < workflow.length - 1 && <span className="kitchen-step-connector" />}
                                    </div>
                                ))}
                            </div>
                        </aside>
                    </div>
                </main>
            </div>
        </DeafultLayout>
    );
}
