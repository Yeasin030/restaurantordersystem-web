import DeafultLayout from '@/Layouts/DeafultLayout';
import { Head, useForm } from '@inertiajs/react';

export default function Index({ users, status }) {
    const { data, setData, post, processing, errors, reset } = useForm({
        name: '',
        email: '',
        role: 'kitchen',
        password: '',
        password_confirmation: '',
    });

    const submit = (event) => {
        event.preventDefault();
        post(route('admin.users.store'), {
            preserveScroll: true,
            onSuccess: () => reset(),
        });
    };

    return (
        <DeafultLayout>
            <Head title="Admin · Manage accounts" />
            <div className="account-shell">
                <main className="admin-users-layout">
                    <header className="admin-users-heading">
                        <div>
                            <span className="register-eyebrow">Administration</span>
                            <h1>Manage staff accounts</h1>
                            <p>Create administrator and kitchen logins. Public sign-up remains customer-only.</p>
                        </div>
                        <span className="admin-users-count">{users.length} accounts</span>
                    </header>

                    {status && <div className="admin-users-status" role="status">{status}</div>}

                    <div className="admin-users-grid">
                        <section className="account-card">
                            <div className="account-card-head">
                                <div>
                                    <h2>Add an account</h2>
                                    <p>Only administrators can create staff logins.</p>
                                </div>
                            </div>

                            <form onSubmit={submit}>
                                <div className="admin-users-form">
                                    <div className="account-field">
                                        <label htmlFor="staff-name">Full name</label>
                                        <input
                                            id="staff-name"
                                            className="account-input"
                                            value={data.name}
                                            autoComplete="name"
                                            required
                                            onChange={(event) => setData('name', event.target.value)}
                                        />
                                        {errors.name && <div className="account-error">{errors.name}</div>}
                                    </div>
                                    <div className="account-field">
                                        <label htmlFor="staff-email">Email address</label>
                                        <input
                                            id="staff-email"
                                            type="email"
                                            className="account-input"
                                            value={data.email}
                                            autoComplete="email"
                                            required
                                            onChange={(event) => setData('email', event.target.value)}
                                        />
                                        {errors.email && <div className="account-error">{errors.email}</div>}
                                    </div>
                                    <div className="account-field">
                                        <label htmlFor="staff-role">Account role</label>
                                        <select
                                            id="staff-role"
                                            className="account-input"
                                            value={data.role}
                                            onChange={(event) => setData('role', event.target.value)}
                                        >
                                            <option value="kitchen">Kitchen</option>
                                            <option value="admin">Admin</option>
                                        </select>
                                        {errors.role && <div className="account-error">{errors.role}</div>}
                                    </div>
                                    <div className="account-field">
                                        <label htmlFor="staff-password">Temporary password</label>
                                        <input
                                            id="staff-password"
                                            type="password"
                                            className="account-input"
                                            value={data.password}
                                            autoComplete="new-password"
                                            required
                                            onChange={(event) => setData('password', event.target.value)}
                                        />
                                        {errors.password && <div className="account-error">{errors.password}</div>}
                                    </div>
                                    <div className="account-field">
                                        <label htmlFor="staff-password-confirmation">Confirm password</label>
                                        <input
                                            id="staff-password-confirmation"
                                            type="password"
                                            className="account-input"
                                            value={data.password_confirmation}
                                            autoComplete="new-password"
                                            required
                                            onChange={(event) => setData('password_confirmation', event.target.value)}
                                        />
                                    </div>
                                </div>
                                <div className="account-actions">
                                    <button className="account-primary" disabled={processing}>
                                        <i className="fas fa-user-plus me-2" />
                                        {processing ? 'Creating account...' : 'Create staff account'}
                                    </button>
                                </div>
                            </form>
                        </section>

                        <section className="account-card admin-users-list">
                            <div className="account-card-head">
                                <div>
                                    <h2>Accounts</h2>
                                    <p>Existing customer and staff accounts.</p>
                                </div>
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
                                        {users.map((user) => (
                                            <tr key={user.id}>
                                                <td>
                                                    <strong>{user.name}</strong>
                                                    <small>#{user.id}</small>
                                                </td>
                                                <td>{user.email}</td>
                                                <td>
                                                    <span className={`admin-role-badge role-${user.role}`}>
                                                        {user.role}
                                                    </span>
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    </div>
                </main>
            </div>
        </DeafultLayout>
    );
}
