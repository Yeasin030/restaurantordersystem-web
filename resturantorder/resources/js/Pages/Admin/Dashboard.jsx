import DeafultLayout from '@/Layouts/DeafultLayout';
import { Head, Link, usePage } from '@inertiajs/react';

export default function Dashboard({ stats, recentUsers }) {
    const user = usePage().props.auth.user;
    const cards = [
        { label: 'Total accounts', value: stats.total, icon: 'fa-users', style: 'total' },
        { label: 'Customers', value: stats.users, icon: 'fa-user', style: 'customers' },
        { label: 'Administrators', value: stats.admins, icon: 'fa-user-shield', style: 'admins' },
        { label: 'Kitchen staff', value: stats.kitchen, icon: 'fa-utensils', style: 'kitchen' },
    ];

    return (
        <DeafultLayout>
            <Head title="Admin Dashboard" />
            <div className="account-shell">
                <main className="admin-dashboard-layout">
                    <header className="admin-dashboard-heading">
                        <div>
                            <span className="register-eyebrow">Admin workspace</span>
                            <h1>Dashboard</h1>
                            <p>Welcome back, {user.name}. Manage your restaurant accounts from here.</p>
                        </div>
                        <Link href={route('admin.users.index')} className="account-primary admin-dashboard-cta">
                            <i className="fas fa-user-plus me-2" />
                            Manage accounts
                        </Link>
                    </header>

                    <section className="admin-stat-grid" aria-label="Account overview">
                        {cards.map((card) => (
                            <article className="admin-stat-card" key={card.style}>
                                <span className={`admin-stat-icon ${card.style}`}>
                                    <i className={`fas ${card.icon}`} />
                                </span>
                                <div>
                                    <span>{card.label}</span>
                                    <strong>{card.value}</strong>
                                </div>
                            </article>
                        ))}
                    </section>

                    <div className="admin-dashboard-panels">
                        <section className="account-card admin-dashboard-recent">
                            <div className="account-card-head">
                                <div>
                                    <h2>Recent accounts</h2>
                                    <p>Latest customer and staff registrations.</p>
                                </div>
                                <Link href={route('admin.users.index')} className="admin-dashboard-text-link">
                                    View all
                                </Link>
                            </div>
                            <div className="admin-users-table-wrap">
                                <table className="admin-users-table">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {recentUsers.map((account) => (
                                            <tr key={account.id}>
                                                <td>
                                                    <strong>{account.name}</strong>
                                                    <small>#{account.id}</small>
                                                </td>
                                                <td>{account.email}</td>
                                                <td>
                                                    <span className={`admin-role-badge role-${account.role}`}>
                                                        {account.role}
                                                    </span>
                                                </td>
                                            </tr>
                                        ))}
                                        {recentUsers.length === 0 && (
                                            <tr>
                                                <td colSpan="3" className="admin-dashboard-empty">
                                                    No accounts have been created yet.
                                                </td>
                                            </tr>
                                        )}
                                    </tbody>
                                </table>
                            </div>
                        </section>

                        <aside className="account-card admin-dashboard-quick">
                            <div className="account-card-head">
                                <div>
                                    <h2>Quick actions</h2>
                                    <p>Common administration tasks.</p>
                                </div>
                            </div>
                            <Link href={route('admin.users.index')} className="admin-quick-link">
                                <span className="admin-quick-icon"><i className="fas fa-user-plus" /></span>
                                <span>
                                    <strong>Create staff account</strong>
                                    <small>Add an admin or kitchen login</small>
                                </span>
                                <i className="fas fa-arrow-right admin-quick-arrow" />
                            </Link>
                            <Link href="/menu" className="admin-quick-link">
                                <span className="admin-quick-icon menu"><i className="fas fa-book-open" /></span>
                                <span>
                                    <strong>View restaurant menu</strong>
                                    <small>Check the customer menu page</small>
                                </span>
                                <i className="fas fa-arrow-right admin-quick-arrow" />
                            </Link>
                            <div className="admin-dashboard-note">
                                <i className="fas fa-circle-info" />
                                <p>Order management is not available yet because checkout does not store orders.</p>
                            </div>
                        </aside>
                    </div>
                </main>
            </div>
        </DeafultLayout>
    );
}
