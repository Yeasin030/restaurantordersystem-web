import DeafultLayout from '@/Layouts/DeafultLayout';
import { Head, Link, useForm, usePage } from '@inertiajs/react';

export default function Edit({ mustVerifyEmail, status }) {
    const user = usePage().props.auth.user;
    const initials = user.name
        .split(' ')
        .map((part) => part[0])
        .join('')
        .slice(0, 2)
        .toUpperCase();

    const profileForm = useForm({
        name: user.name,
        email: user.email,
    });

    const passwordForm = useForm({
        current_password: '',
        password: '',
        password_confirmation: '',
    });

    const deleteForm = useForm({ password: '' });

    const updateProfile = (event) => {
        event.preventDefault();
        profileForm.patch(route('profile.update'));
    };

    const updatePassword = (event) => {
        event.preventDefault();
        passwordForm.put(route('password.update'), {
            preserveScroll: true,
            onSuccess: () => passwordForm.reset(),
        });
    };

    const deleteAccount = (event) => {
        event.preventDefault();
        if (!window.confirm('Are you sure you want to permanently delete your account?')) return;
        deleteForm.delete(route('profile.destroy'), { preserveScroll: true });
    };

    return (
        <DeafultLayout>
            <Head title="Profile" />
            <div className="account-shell">
                <div className="account-grid">
                    <aside className="account-sidebar">
                        <div className="account-user">
                            <div className="account-avatar">{initials}</div>
                            <h3>{user.name}</h3>
                            <p>{user.email}</p>
                        </div>
                        <nav className="account-menu">
                            <Link href={route('profile.edit')} className="active">
                                <i className="fas fa-user" /> My Profile
                            </Link>
                            <Link href="/menu">
                                <i className="fas fa-bag-shopping" /> Order History
                            </Link>
                            <Link href="/reservation">
                                <i className="fas fa-calendar-check" /> Reservations
                            </Link>
                            <Link href="/">
                                <i className="fas fa-heart" /> Favorites
                            </Link>
                            <Link href={route('logout')} method="post" as="button" className="logout">
                                <i className="fas fa-right-from-bracket" /> Log out
                            </Link>
                        </nav>
                    </aside>

                    <main className="account-main">
                        <section className="account-card">
                            <div className="account-card-head">
                                <div>
                                    <h2>Profile information</h2>
                                    <p>Update your personal details and email address.</p>
                                </div>
                            </div>
                            {status && <div className="account-success mb-3">{status}</div>}
                            {mustVerifyEmail && user.email_verified_at === null && (
                                <div className="account-error mb-3">Your email address is not verified.</div>
                            )}
                            <form onSubmit={updateProfile}>
                                <div className="account-form-grid">
                                    <div className="account-field">
                                        <label htmlFor="profile-name">Full name</label>
                                        <input
                                            id="profile-name"
                                            className="account-input"
                                            value={profileForm.data.name}
                                            autoComplete="name"
                                            onChange={(event) => profileForm.setData('name', event.target.value)}
                                        />
                                        {profileForm.errors.name && <div className="account-error">{profileForm.errors.name}</div>}
                                    </div>
                                    <div className="account-field">
                                        <label htmlFor="profile-email">Email address</label>
                                        <input
                                            id="profile-email"
                                            type="email"
                                            className="account-input"
                                            value={profileForm.data.email}
                                            autoComplete="email"
                                            onChange={(event) => profileForm.setData('email', event.target.value)}
                                        />
                                        {profileForm.errors.email && <div className="account-error">{profileForm.errors.email}</div>}
                                    </div>
                                </div>
                                <div className="account-actions">
                                    <button className="account-primary" disabled={profileForm.processing}>
                                        <i className="fas fa-check me-2" /> Save changes
                                    </button>
                                    {profileForm.recentlySuccessful && <span className="account-success">Saved successfully.</span>}
                                </div>
                            </form>
                        </section>

                        <section className="account-card">
                            <div className="account-card-head">
                                <div>
                                    <h2>Update password</h2>
                                    <p>Use a strong password to keep your account secure.</p>
                                </div>
                            </div>
                            <form onSubmit={updatePassword}>
                                <div className="account-form-grid">
                                    <div className="account-field full">
                                        <label htmlFor="current-password">Current password</label>
                                        <input
                                            id="current-password"
                                            type="password"
                                            className="account-input"
                                            value={passwordForm.data.current_password}
                                            autoComplete="current-password"
                                            onChange={(event) => passwordForm.setData('current_password', event.target.value)}
                                        />
                                        {passwordForm.errors.current_password && <div className="account-error">{passwordForm.errors.current_password}</div>}
                                    </div>
                                    <div className="account-field">
                                        <label htmlFor="new-password">New password</label>
                                        <input
                                            id="new-password"
                                            type="password"
                                            className="account-input"
                                            value={passwordForm.data.password}
                                            autoComplete="new-password"
                                            onChange={(event) => passwordForm.setData('password', event.target.value)}
                                        />
                                        {passwordForm.errors.password && <div className="account-error">{passwordForm.errors.password}</div>}
                                    </div>
                                    <div className="account-field">
                                        <label htmlFor="confirm-password">Confirm password</label>
                                        <input
                                            id="confirm-password"
                                            type="password"
                                            className="account-input"
                                            value={passwordForm.data.password_confirmation}
                                            autoComplete="new-password"
                                            onChange={(event) => passwordForm.setData('password_confirmation', event.target.value)}
                                        />
                                    </div>
                                </div>
                                <div className="account-actions">
                                    <button className="account-primary" disabled={passwordForm.processing}>Update password</button>
                                    {passwordForm.recentlySuccessful && <span className="account-success">Password updated.</span>}
                                </div>
                            </form>
                        </section>

                        <section className="account-card delete-zone">
                            <div className="account-card-head">
                                <div>
                                    <h2>Delete account</h2>
                                    <p>Permanently remove your account and order data.</p>
                                </div>
                            </div>
                            <form onSubmit={deleteAccount}>
                                <div className="account-field" style={{maxWidth: 420}}>
                                    <label htmlFor="delete-password">Confirm with your password</label>
                                    <input
                                        id="delete-password"
                                        type="password"
                                        className="account-input"
                                        value={deleteForm.data.password}
                                        autoComplete="current-password"
                                        onChange={(event) => deleteForm.setData('password', event.target.value)}
                                    />
                                    {deleteForm.errors.password && <div className="account-error">{deleteForm.errors.password}</div>}
                                </div>
                                <div className="account-actions">
                                    <button className="account-danger" disabled={deleteForm.processing}>
                                        <i className="fas fa-trash-can me-2" /> Delete account
                                    </button>
                                </div>
                            </form>
                        </section>
                    </main>
                </div>
            </div>
        </DeafultLayout>
    );
}
