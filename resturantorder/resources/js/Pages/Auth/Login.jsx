import DeafultLayout from '@/Layouts/DeafultLayout';
import { Head, Link, useForm } from '@inertiajs/react';

export default function Login({ status, canResetPassword }) {
    const { data, setData, post, processing, errors, reset } = useForm({
        email: '',
        password: '',
        remember: false,
    });

    const submit = (e) => {
        e.preventDefault();

        post(route('login'), {
            onFinish: () => reset('password'),
        });
    };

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

                    <form onSubmit={submit}>
                        <div className="account-field">
                            <label htmlFor="email">Email address</label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value={data.email}
                                className="account-input"
                                autoComplete="username"
                                autoFocus
                                onChange={(e) => setData('email', e.target.value)}
                            />
                            {errors.email && <div className="account-error">{errors.email}</div>}
                        </div>

                        <div className="account-field mt-3">
                            <label htmlFor="password">Password</label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                value={data.password}
                                className="account-input"
                                autoComplete="current-password"
                                onChange={(e) => setData('password', e.target.value)}
                            />
                            {errors.password && <div className="account-error">{errors.password}</div>}
                        </div>

                        <div className="login-row">
                            <label>
                                <input
                                    type="checkbox"
                                    name="remember"
                                    checked={data.remember}
                                    onChange={(e) => setData('remember', e.target.checked)}
                                />{' '}
                                Remember me
                            </label>
                            {canResetPassword && (
                                <Link href={route('password.request')}>
                                    Forgot password?
                                </Link>
                            )}
                        </div>

                        <button className="account-primary login-submit" disabled={processing}>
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
