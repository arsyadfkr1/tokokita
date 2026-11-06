<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f4f0">
    <title>{{ $var_produk['Nama'] }} — TokoKita</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            font-synthesis: none;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        * {
            box-sizing: border-box;
        }

        body {
            display: flex;
            min-height: 100vh;
            margin: 0;
            padding: 32px 20px;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            background:
                radial-gradient(ellipse at 12% 12%, rgb(213 190 151 / 20%), transparent 34%),
                radial-gradient(ellipse at 90% 85%, rgb(49 91 75 / 10%), transparent 32%),
                #f5f4f0;
            color: #202a23;
        }

        .product-card {
            position: relative;
            isolation: isolate;
            width: min(100%, 480px);
            padding: clamp(28px, 7vw, 48px);
            overflow: hidden;
            border: 1px solid rgb(255 255 255 / 85%);
            border-radius: 28px;
            background: rgb(255 255 255 / 88%);
            box-shadow:
                0 32px 80px rgb(35 43 35 / 11%),
                0 8px 24px rgb(35 43 35 / 5%),
                inset 0 1px 0 rgb(255 255 255 / 90%);
            backdrop-filter: blur(16px);
            animation: card-enter 650ms cubic-bezier(.2, .75, .25, 1) both;
            transition: transform 240ms ease, box-shadow 240ms ease;
        }

        .product-card::before {
            position: absolute;
            z-index: -1;
            top: -105px;
            right: -85px;
            width: 250px;
            height: 250px;
            border: 1px solid rgb(49 91 75 / 9%);
            border-radius: 50%;
            box-shadow: 0 0 0 24px rgb(49 91 75 / 3%), 0 0 0 48px rgb(49 91 75 / 2%);
            content: "";
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow:
                0 40px 90px rgb(35 43 35 / 14%),
                0 10px 28px rgb(35 43 35 / 6%),
                inset 0 1px 0 rgb(255 255 255 / 90%);
        }

        .card-header {
            display: flex;
            margin-bottom: 44px;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #354a3c;
            font-size: 13px;
            font-weight: 750;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .brand-mark {
            display: grid;
            width: 36px;
            height: 36px;
            place-items: center;
            border: 1px solid rgb(53 74 60 / 12%);
            border-radius: 12px;
            background: #f1f3ed;
            color: #354a3c;
        }

        .availability {
            display: inline-flex;
            padding: 8px 11px;
            align-items: center;
            gap: 7px;
            border: 1px solid #e4ede3;
            border-radius: 999px;
            background: #f4f8f2;
            color: #49664b;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .04em;
            white-space: nowrap;
        }

        .availability::before {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #76a878;
            box-shadow: 0 0 0 3px rgb(118 168 120 / 15%);
            content: "";
        }

        .eyebrow {
            margin: 0 0 10px;
            color: #8a7658;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            color: #202a23;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(30px, 7vw, 40px);
            font-weight: 500;
            letter-spacing: -.045em;
            line-height: 1.15;
        }

        .product-name {
            margin: 30px 0 0;
            color: #354a3c;
            font-size: 19px;
            font-weight: 650;
            letter-spacing: -.02em;
        }

        .divider {
            height: 1px;
            margin: 26px 0 22px;
            background: linear-gradient(90deg, #e8e7df, transparent);
        }

        .price-panel {
            padding: 17px 19px 19px;
            border: 1px solid #eeece4;
            border-radius: 16px;
            background: linear-gradient(135deg, #faf9f5, #f5f5ef);
        }

        .price-label {
            margin: 0 0 8px;
            color: #7d8279;
            font-size: 12px;
            font-weight: 650;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .price {
            margin: 0;
            color: #315b4b;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(28px, 7vw, 34px);
            font-weight: 600;
            letter-spacing: -.04em;
        }

        .card-footer {
            display: flex;
            margin-top: 25px;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .footer-note {
            margin: 0;
            color: #858980;
            font-size: 12px;
        }

        .back-link {
            display: inline-flex;
            min-height: 42px;
            padding: 0 15px;
            align-items: center;
            gap: 8px;
            border: 1px solid #e5e8e1;
            border-radius: 12px;
            background: #fff;
            color: #354a3c;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: border-color 180ms ease, background 180ms ease, transform 180ms ease;
        }

        .back-link:hover {
            transform: translateY(-1px);
            border-color: #b7c6b7;
            background: #f7f8f4;
        }

        .back-link:focus-visible {
            outline: 3px solid rgb(49 91 75 / 30%);
            outline-offset: 3px;
        }

        @keyframes card-enter {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>
<body>
    <main class="product-card">
        <header class="card-header">
            <div class="brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none">
                        <path d="M12 3.5c-1.6 3.7-5.7 5.2-5.7 10.1a5.7 5.7 0 0 0 11.4 0C17.7 8.7 13.6 7.2 12 3.5Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M9.3 14.2c.2 1.5 1.1 2.4 2.7 2.8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                    </svg>
                </span>
                TokoKita
            </div>
            <span class="availability">Tersedia</span>
        </header>

        <p class="eyebrow">Pilihan untuk Anda</p>
        <h1>Detail Produk</h1>
        <p class="product-name">{{ $var_produk['Nama'] }}</p>
        <div class="divider" aria-hidden="true"></div>
        <section class="price-panel" aria-label="Informasi harga">
            <p class="price-label">Harga terbaik</p>
            <p class="price">Rp {{ number_format($var_produk['Harga'], 0, ',', '.') }}</p>
        </section>
        <footer class="card-footer">
            <p class="footer-note">Terima kasih telah berbelanja.</p>
            <a class="back-link" href="{{ route('home') }}">
                <span aria-hidden="true">&larr;</span>
                Beranda
            </a>
        </footer>
    </main>
</body>
</html>
