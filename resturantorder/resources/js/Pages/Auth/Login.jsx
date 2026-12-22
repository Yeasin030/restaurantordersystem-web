import DeafultLayout from '@/Layouts/DeafultLayout';
import { Head, Link, usePage } from '@inertiajs/react';

export default function Login({ status, canResetPassword, csrfToken, oldEmail, remember }) {
    const { errors } = usePage().props;

    return (
        <DeafultLayout>
            <Head title="Login" />
            <div className="login-shell">
                <div className="login-card">
                    <div className="login-brand">
                        <i className="fas fa-utensils" />
                        <span>Sarab</span>
                    </div>
                    <h1>Welcome back</h1>
                    <p>Sign in to manage your profile and orders.</p>

                    {status && <div className="account-success mb-3">{status}</div>}

                    <form method="post" action={route('login')} target="_top">
                        <input type="hidden" name="_token" value={csrfToken} />
                        <div className="account-field">
                            <label htmlFor="email">Email address</label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                defaultValue={oldEmail ?? ''}
                                className="account-input"
                                autoComplete="username"
                                autoFocus
                            />
                            {errors.email && <div className="account-error">{errors.email}</div>}
                        </div>

                        <div className="account-field mt-3">
                            <label htmlFor="password">Password</label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                className="account-input"
                                autoComplete="current-password"
                            />
                            {errors.password && <div className="account-error">{errors.password}</div>}
                        </div>

                        <div className="login-row">
                            <label>
                                <input
                                    type="checkbox"
                                    name="remember"
                                    defaultChecked={Boolean(remember)}
                                />{' '}
                                Remember me
                            </label>
                            {canResetPassword && (
                                <Link href={route('password.request')}>
                                    Forgot password?
                                </Link>
                            )}
                        </div>

                        <button type="submit" className="account-primary login-submit">
                            <i className="fas fa-arrow-right-to-bracket me-2" />
                            Sign in
                        </button>
                    </form>

                    <div className="login-register">
                        New to Sarab? <Link href={route('register')}>Create an account</Link>
                    </div>
                </div>
            </div>
        </DeafultLayout>
    );
}
