<?php
// Detect domain name automatically
$domain = $_SERVER['HTTP_HOST'] ?? 'ce-domaine.tld';
$domain = htmlspecialchars($domain, ENT_QUOTES, 'UTF-8');

// Fun excuses list — randomly picked each time
$excuses = [
    "Le développeur est parti acheter du café. Il est parti en 2023.",
    "Le site se prépare mentalement à exister.",
    "En cours de négociation existentielle avec les serveurs DNS.",
    "Le nom de domaine fait la sieste. Ne pas déranger.",
    "L'admin système a dit «deux minutes» il y a trois semaines.",
    "Les pixels sont en cours de formation. RH ne répond plus.",
    "Site en cours de rêverie créative. Revenez après la sieste.",
    "Le code est là. L'inspiration, beaucoup moins.",
    "Version bêta retardée par une mise à jour de la machine à café.",
    "Bloqué à l'étape 3/4 depuis un temps géologiquement significatif.",
];
$excuse = $excuses[array_rand($excuses)];

// Fun progress percentage (always between 3% and 17%, because honesty)
$progress = rand(3, 17);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= $domain ?> — Domaine Réservé</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #0a0e1a;
            --surface:   rgba(255,255,255,0.04);
            --border:    rgba(255,255,255,0.08);
            --accent:    #6c63ff;
            --accent2:   #f5a623;
            --text:      #e2e8f0;
            --muted:     #64748b;
            --success:   #22c55e;
            --glow:      rgba(108,99,255,0.35);
        }

        html, body {
            height: 100%;
            background: var(--bg);
            color: var(--text);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            overflow-x: hidden;
        }

        /* ---- animated background stars ---- */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 50% at 20% 30%, rgba(108,99,255,0.12) 0%, transparent 60%),
                radial-gradient(ellipse 60% 40% at 80% 70%, rgba(245,166,35,0.08) 0%, transparent 60%);
            pointer-events: none;
            z-index: 0;
        }

        .stars {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }
        .star {
            position: absolute;
            border-radius: 50%;
            background: #fff;
            animation: twinkle var(--dur, 4s) ease-in-out infinite;
            opacity: 0;
        }
        @keyframes twinkle {
            0%,100% { opacity: 0; transform: scale(0.5); }
            50%      { opacity: var(--op, .6); transform: scale(1); }
        }

        /* ---- layout ---- */
        main {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            gap: 2rem;
        }

        /* ---- badge ---- */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .35rem 1rem;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: var(--surface);
            font-size: .75rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--accent2);
            backdrop-filter: blur(8px);
            animation: float 6s ease-in-out infinite;
        }
        .badge-dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: var(--accent2);
            box-shadow: 0 0 8px var(--accent2);
            animation: pulse 2s ease-in-out infinite;
        }
        @keyframes pulse {
            0%,100% { transform: scale(1); opacity: 1; }
            50%      { transform: scale(1.4); opacity: .6; }
        }

        /* ---- card ---- */
        .card {
            width: 100%;
            max-width: 620px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 3rem 2.5rem;
            backdrop-filter: blur(16px);
            box-shadow:
                0 0 0 1px rgba(255,255,255,0.03),
                0 25px 50px rgba(0,0,0,0.5),
                0 0 80px var(--glow);
            text-align: center;
            animation: fadeUp .8s ease both;
        }
        @keyframes fadeUp {
            from { opacity:0; transform: translateY(30px); }
            to   { opacity:1; transform: translateY(0); }
        }

        /* ---- lock icon ---- */
        .lock-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 90px; height: 90px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(108,99,255,.25), rgba(245,166,35,.15));
            border: 1px solid rgba(108,99,255,.3);
            margin-bottom: 1.75rem;
            animation: float 5s ease-in-out infinite;
        }
        @keyframes float {
            0%,100% { transform: translateY(0px); }
            50%      { transform: translateY(-10px); }
        }

        .lock-wrap svg {
            width: 44px; height: 44px;
            filter: drop-shadow(0 0 12px var(--accent));
        }

        /* ---- typography ---- */
        .domain {
            font-size: clamp(1.4rem, 4vw, 2rem);
            font-weight: 700;
            letter-spacing: -.02em;
            color: #fff;
            word-break: break-all;
        }
        .domain span {
            background: linear-gradient(90deg, var(--accent), var(--accent2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .headline {
            margin-top: .5rem;
            font-size: 1rem;
            color: var(--muted);
            font-weight: 400;
        }

        .divider {
            margin: 2rem 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--border), transparent);
        }

        .excuse {
            font-size: .95rem;
            color: var(--text);
            line-height: 1.7;
            font-style: italic;
            padding: 1rem 1.25rem;
            background: rgba(108,99,255,.07);
            border-left: 3px solid var(--accent);
            border-radius: 0 12px 12px 0;
            text-align: left;
        }
        .excuse::before {
            content: '💬 ';
        }

        /* ---- progress bar ---- */
        .progress-section {
            margin-top: 2rem;
            text-align: left;
        }
        .progress-label {
            display: flex;
            justify-content: space-between;
            font-size: .78rem;
            color: var(--muted);
            margin-bottom: .5rem;
        }
        .progress-track {
            height: 8px;
            border-radius: 99px;
            background: rgba(255,255,255,0.07);
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            border-radius: 99px;
            background: linear-gradient(90deg, var(--accent), var(--accent2));
            box-shadow: 0 0 12px var(--glow);
            width: 0;
            transition: width 1.5s cubic-bezier(.16,1,.3,1);
        }

        /* ---- feature pills ---- */
        .features {
            display: flex;
            flex-wrap: wrap;
            gap: .6rem;
            justify-content: center;
            margin-top: 2rem;
        }
        .pill {
            display: flex;
            align-items: center;
            gap: .4rem;
            padding: .4rem .85rem;
            border-radius: 999px;
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--border);
            font-size: .8rem;
            color: var(--muted);
            transition: border-color .2s, color .2s;
        }
        .pill:hover { border-color: var(--accent); color: var(--text); }
        .pill-icon { font-size: 1rem; }

        /* ---- footer ---- */
        footer {
            position: relative;
            z-index: 1;
            text-align: center;
            font-size: .75rem;
            color: var(--muted);
            padding-bottom: 1.5rem;
            animation: fadeUp 1s ease .3s both;
        }
        footer a {
            color: var(--accent);
            text-decoration: none;
        }
        footer a:hover { text-decoration: underline; }

        /* ---- construction tape deco ---- */
        .tape {
            width: 100%;
            max-width: 620px;
            height: 28px;
            background: repeating-linear-gradient(
                -55deg,
                var(--accent2) 0, var(--accent2) 20px,
                #1a1a2e 20px, #1a1a2e 40px
            );
            border-radius: 4px;
            opacity: .6;
            animation: fadeUp .8s ease .1s both;
        }

        /* ---- responsive ---- */
        @media (max-width: 480px) {
            .card { padding: 2rem 1.5rem; }
        }
    </style>
</head>
<body>

<!-- animated star background -->
<div class="stars" id="stars"></div>

<main>
    <div class="badge">
        <span class="badge-dot"></span>
        Domaine Réservé
    </div>

    <div class="tape"></div>

    <div class="card">
        <!-- lock icon -->
        <div class="lock-wrap">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="3" y="11" width="18" height="11" rx="3"
                      fill="rgba(108,99,255,.3)" stroke="#6c63ff" stroke-width="1.5"/>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"
                      stroke="#f5a623" stroke-width="1.5" stroke-linecap="round"/>
                <circle cx="12" cy="16" r="2" fill="#6c63ff"/>
                <line x1="12" y1="16" x2="12" y2="19"
                      stroke="#6c63ff" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
        </div>

        <!-- domain name -->
        <p class="domain">
            <span><?= $domain ?></span>
        </p>
        <p class="headline">Ce domaine est soigneusement réservé et n'est pas encore en ligne.</p>

        <div class="divider"></div>

        <!-- random excuse -->
        <p class="excuse"><?= $excuse ?></p>

        <!-- fake progress -->
        <div class="progress-section">
            <div class="progress-label">
                <span>Avancement du projet</span>
                <span id="pct">0%</span>
            </div>
            <div class="progress-track">
                <div class="progress-fill" id="bar"></div>
            </div>
        </div>

        <!-- feature pills -->
        <div class="features">
            <div class="pill"><span class="pill-icon">🧠</span> Réflexion en cours</div>
            <div class="pill"><span class="pill-icon">☕</span> Café indispensable</div>
            <div class="pill"><span class="pill-icon">🐛</span> Zéro bug (zéro code)</div>
            <div class="pill"><span class="pill-icon">🔒</span> SSL prêt (au moins ça)</div>
            <div class="pill"><span class="pill-icon">🗓️</span> Lancement bientôt™</div>
        </div>
    </div>

    <div class="tape"></div>
</main>

<footer>
    Propulsé par de la bonne volonté &amp; beaucoup de caféine &mdash;
    DNS OK &bull; Hébergement OK &bull; Contenu… à venir<br>
    <small style="opacity:.5">
        <?= date('Y') ?> &mdash; <?= $domain ?>
    </small>
</footer>

<script>
// Generate random stars
(function() {
    const container = document.getElementById('stars');
    for (let i = 0; i < 120; i++) {
        const s = document.createElement('div');
        s.className = 'star';
        const size = Math.random() * 2.5 + 0.5;
        s.style.cssText = [
            `width:${size}px`,
            `height:${size}px`,
            `left:${Math.random()*100}%`,
            `top:${Math.random()*100}%`,
            `--dur:${(Math.random()*5+3).toFixed(1)}s`,
            `--op:${(Math.random()*.7+.3).toFixed(2)}`,
            `animation-delay:${(Math.random()*6).toFixed(1)}s`,
        ].join(';');
        container.appendChild(s);
    }
})();

// Animate progress bar
(function() {
    const target = <?= $progress ?>;
    const bar  = document.getElementById('bar');
    const pct  = document.getElementById('pct');
    let current = 0;
    requestAnimationFrame(function tick() {
        if (current < target) {
            current += 0.4;
            bar.style.width  = Math.min(current, target) + '%';
            pct.textContent  = Math.floor(Math.min(current, target)) + '%';
            requestAnimationFrame(tick);
        }
    });
    setTimeout(function() {
        bar.style.width = target + '%';
        pct.textContent = target + '%';
    }, 2000);
})();
</script>
</body>
</html>
