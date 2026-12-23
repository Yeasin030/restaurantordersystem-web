import { Head, Link, usePage } from '@inertiajs/react';
import { useEffect } from 'react';

export default function KitchenLayout({ children }) {
    const user = usePage().props.auth.user;

    useEffect(() => {
        const head = document.head;
        const removedStyles = Array.from(head.querySelectorAll('link[rel="stylesheet"]'))
            .filter((link) => {
                const href = link.href;
                return (
                    (href.includes('/frontend/css/') && !href.includes('/frontend/css/all.min.css')) ||
                    href.includes('fonts.googleapis.com') ||
                    href.includes('fonts.bunny.net')
                );
            })
            .map((link) => {
                const entry = { link, nextSibling: link.nextSibling };
                link.remove();
                return entry;
            });

        let kitchenStyles = head.querySelector('link[data-kitchen-styles]');
        if (!kitchenStyles) {
            kitchenStyles = document.createElement('link');
            kitchenStyles.rel = 'stylesheet';
            kitchenStyles.href = '/backend/css/kitchen.css';
            kitchenStyles.dataset.kitchenStyles = 'true';
            head.appendChild(kitchenStyles);
        }

        return () => {
            kitchenStyles.remove();
            removedStyles.reverse().forEach(({ link, nextSibling }) => {
                head.insertBefore(
                    link,
                    nextSibling?.parentNode === head ? nextSibling : null,
                );
            });
        };
    }, []);

    return (
        <div className="kitchen-app">
            <Head title="Kitchen Order Line" />
            <header className="kitchen-topbar">
                <Link href={route('kitchen.dashboard')} className="kitchen-brand">
                    <span className="kitchen-brand-icon"><i className="fas fa-utensils" /></span>
                    <span><strong>Restaurant</strong><small>Kitchen station</small></span>
                </Link>

                <div className="kitchen-current-page">
                    <i className="fas fa-chevron-right" />
                    Order line
                </div>

                <div className="kitchen-user-actions">
                    <span className="kitchen-user-avatar">{user.name.charAt(0).toUpperCase()}</span>
                    <span className="kitchen-user-name"><strong>{user.name}</strong><small>Kitchen staff</small></span>
                    <Link href={route('logout')} method="post" as="button" className="kitchen-logout" aria-label="Log out">
                        <i className="fas fa-right-from-bracket" />
                    </Link>
                </div>
            </header>
            <main className="kitchen-main">{children}</main>
        </div>
    );
}
