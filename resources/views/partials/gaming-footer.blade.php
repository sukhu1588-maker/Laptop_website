<footer class="site-footer">
    <div class="footer-shell">
        <div class="footer-brand-block">
            <div class="footer-brand">
                @include('partials.arsenal-logo')
                <div>
                    <div class="footer-badge">Arsenal gaming</div>
                    <h4>Built to play</h4>
                </div>
            </div>
            <p>Performance laptops and gaming gear selected for serious players, with honest specs and support after checkout.</p>
        </div>

        <div class="footer-links-wrap">
            <div class="footer-column">
                <h5>Shop</h5>
                <a href="/home">Home</a>
                <a href="/laptops">Laptops</a>
                <a href="/peripherals">Gaming gear</a>
                <a href="{{ route('cart') }}">Cart</a>
                <a href="{{ route('orders.track') }}">Track order</a>
            </div>
            <div class="footer-column">
                <h5>Support</h5>
                <a href="/support">Support Center</a>
                <a href="/about">Why Arsenal</a>
                <a href="/checkout/payment">Payments</a>
                <a href="/checkout/address">Delivery</a>
                <a href="{{ route('orders.track') }}">Live tracking</a>
            </div>
            <div class="footer-column">
                <h5>Follow</h5>
                <a href="#">Instagram</a>
                <a href="#">Discord</a>
                <a href="#">YouTube</a>
                <a href="#">X / Twitter</a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <span>© 2026 GAME LAP ARMORY</span>
        <span>Built for ultra-performance gaming and creators</span>
    </div>
</footer>

<style>
    .site-footer {
        position: relative;
        margin-top: 3rem;
        background: linear-gradient(180deg, rgba(7, 12, 21, 0.98), rgba(10, 17, 28, 1));
        border-top: 1px solid rgba(120, 147, 188, 0.35);
        box-shadow: 0 -18px 40px rgba(0, 0, 0, 0.2);
    }

    .footer-shell {
        max-width: 1200px;
        margin: 0 auto;
        padding: 2.5rem 1.25rem 1.5rem;
        display: grid;
        grid-template-columns: 1.2fr 1.8fr;
        gap: 2rem;
    }

    .footer-brand-block {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .footer-brand {
        display: flex;
        align-items: center;
        gap: 0.9rem;
    }

    .footer-badge {
        font-size: 0.72rem;
        color: #ff8d71;
        letter-spacing: 0.16rem;
        text-transform: uppercase;
        font-weight: 800;
    }

    .footer-brand h4 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 900;
        letter-spacing: 0.12rem;
        text-transform: uppercase;
        color: #fff;
    }

    .footer-brand-block p {
        margin: 0;
        color: rgba(216, 225, 242, 0.8);
        line-height: 1.7;
        max-width: 420px;
    }

    .footer-links-wrap {
        display: grid;
        grid-template-columns: repeat(3, minmax(120px, 1fr));
        gap: 1.5rem;
    }

    .footer-column {
        display: flex;
        flex-direction: column;
        gap: 0.6rem;
    }

    .footer-column h5 {
        margin: 0 0 0.4rem;
        font-size: 0.8rem;
        font-weight: 900;
        letter-spacing: 0.12rem;
        text-transform: uppercase;
        color: #fff;
    }

    .footer-column a {
        text-decoration: none;
        color: rgba(203, 213, 225, 0.8);
        font-size: 0.85rem;
        transition: color 0.2s ease;
    }

    .footer-column a:hover {
        color: #ff8d71;
    }

    .footer-bottom {
        max-width: 1200px;
        margin: 0 auto;
        padding: 1rem 1.25rem 1.5rem;
        border-top: 1px solid rgba(120, 147, 188, 0.2);
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        color: rgba(148, 163, 184, 0.9);
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.08rem;
    }

    @media (max-width: 767px) {
        .footer-shell {
            grid-template-columns: 1fr;
        }

        .footer-links-wrap {
            grid-template-columns: repeat(2, minmax(120px, 1fr));
        }

        .footer-bottom {
            flex-direction: column;
            text-align: center;
        }
    }
</style>
