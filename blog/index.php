<?php
require_once __DIR__ . '/../includes/db.php';

$posts = getDB()->query("SELECT title, title_en, slug, excerpt, excerpt_en, image, content, created_at FROM blog_posts WHERE published = 1 ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ka" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-site-verification" content="Hya114yTruJW0lJMBhA_KNIm53l92iXwpID1WzQmsdw" />

    <script defer src="https://plausible.io/js/pa-XYZ8QWpGtTSAykm400j7o.js"></script>
    <script>
        window.plausible=window.plausible||function(){(plausible.q=plausible.q||[]).push(arguments)},plausible.init=plausible.init||function(i){plausible.o=i||{}};
        plausible.init()
    </script>

    <title data-lang-ge="ბლოგი | MGkey" data-lang-en="Blog | MGkey">ბლოგი | MGkey</title>
    <meta name="description" content="სტატიები ვებ დეველოპმენტზე, SEO-სა და ტექნოლოგიებზე — MGkey-ს ბლოგი.">

    <link rel="icon" type="image/png" sizes="96x96" href="/assets/images/favicon.png">

    <link rel="canonical" href="https://mgkey-dev.com/blog/">
    <link rel="alternate" hreflang="ka" href="https://mgkey-dev.com/blog/">
    <link rel="alternate" hreflang="x-default" href="https://mgkey-dev.com/blog/">
    <link rel="preload" href="/assets/images/background.webp" as="image" fetchpriority="high">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="MGkey">
    <meta property="og:title" content="ბლოგი | MGkey">
    <meta property="og:description" content="სტატიები ვებ დეველოპმენტზე, SEO-სა და ტექნოლოგიებზე — MGkey-ს ბლოგი.">
    <meta property="og:url" content="https://mgkey-dev.com/blog/">
    <meta property="og:locale" content="ka_GE">
    <meta property="og:image" content="https://mgkey-dev.com/assets/images/og.webp">

    <link rel="stylesheet" href="/assets/css/tailwind.css">

    <style>
    .hero-bg-fixed {
        background-position: center 30%;
    }
    @media (max-width: 640px) {
        .hero-bg-fixed {
            background-position: 80% 55%;
        }
    }
    .pink-neon-glow {
        text-shadow:
            0 0 1px rgba(244,114,182,.45),
            0 0 4px rgba(244,114,182,.22) !important;
    }

    .pink-neon-border {
    border-color: #f472b6 !important;
    box-shadow: 0 0 6px rgba(244,114,182,.35), 0 0 14px rgba(244,114,182,.18);
    }

    .text-slate-400 {
        color: #a8b6c9 !important;
    }
    .mobile-whatsapp-btn {
        display: flex;
    }
    @media (min-width: 640px) {
        .mobile-whatsapp-btn {
            display: none;
        }
    }
    /* ახალი გვერდებისთვის საჭირო რამდენიმე spacing-utility, რომელიც საწყის
       tailwind.css-ში არ იყო კომპილირებული (ორიგინალ გვერდზე არ გამოიყენებოდა) */
    .mt-12 { margin-top: 3rem; }
    .mt-14 { margin-top: 3.5rem; }
    .mt-3 { margin-top: .75rem; }
    .max-w-xl { max-width: 36rem; }
    .h-full { height: 100%; }
    .mt-auto { margin-top: auto; }
    .excerpt-clamp {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .post-card-img-placeholder {
        aspect-ratio: 16/9;
        background: linear-gradient(135deg, rgba(6,182,212,.12), rgba(15,23,42,.4));
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .nav-link {
    position: relative;
    }
    .nav-link::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        bottom: -6px;
        height: 2px;
        background: #22d3ee;
        transform: scaleX(0);
        transform-origin: center;
        transition: transform 0.3s ease;
        pointer-events: none;
    }
    .nav-link:hover::after {
        transform: scaleX(1);
    }
    </style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Noto+Sans+Georgian:wght@300;400;500;700&family=Ubuntu:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest" defer></script>

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "ProfessionalService",
      "name": "MGkey",
      "url": "https://mgkey-dev.com/",
      "logo": "https://mgkey-dev.com/assets/images/MGkey-logo.webp?v=1",
      "image": "https://mgkey-dev.com/assets/images/MGkey-logo.webp?v=1",
      "description": "პროფესიონალური ვებსაიტებისა და ვებგვერდების დამზადება თბილისში. სწრაფი, თანამედროვე Python/Django/Flask დეველოპმენტი თქვენი ბიზნესისთვის.",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Chugureti",
        "addressLocality": "Tbilisi",
        "postalCode": "0102",
        "addressCountry": "GE"
      },
      "telephone": "+995595362232",
      "email": "contact@mgkey-dev.com",
      "priceRange": "₾500 - ₾5000+",
      "knowsAbout": ["Python", "Django", "Flask", "Full-Stack Web Development", "Database Administration", "Tailwind CSS", "Angular"],
      "knowsLanguage": ["ka", "en", "ru"],
      "sameAs": [
        "https://www.linkedin.com/company/mgkey-dev",
        "https://wa.me/995595362232"
      ]
    }
    </script>
    <style>.post-card-img{aspect-ratio:16/9;object-fit:cover}</style>
</head>

<body class="bg-main-dark text-cyan-100/90 antialiased selection:bg-cyan-500 selection:text-slate-900 relative overflow-x-hidden min-h-screen flex flex-col">

    <div class="fixed inset-0 bg-hero-pattern bg-cover hero-bg-fixed z-0" style="filter: brightness(0.8);" aria-hidden="true"></div>

    <div id="success-toast" class="fixed top-1/2 left-1/2 z-[200] hidden items-center gap-4 bg-slate-950/95 border border-main-cyan/40 text-white px-8 py-5 rounded-2xl shadow-[0_0_50px_rgba(6,182,212,0.15)] transition-all duration-300 transform -translate-x-1/2 translate-y-10 opacity-0 backdrop-blur-md">
        <div class="text-main-cyan animate-bounce">
            <i data-lucide="check-circle" class="w-6 h-6"></i>
        </div>
        <div class="text-sm font-medium tracking-wide">
            <p data-lang-ge="მიღებულია, მალე დაგიკავშირდებით" data-lang-en="Received, I will contact you shortly.">
                მიღებულია, მალე დაგიკავშირდებით
            </p>
        </div>
    </div>

    <div class="fixed -top-40 -left-40 w-80 h-80 bg-main-cyan/10 rounded-full blur-[100px] pointer-events-none z-0"></div>
    <div class="fixed -bottom-40 -right-40 w-96 h-96 bg-blue-600/10 rounded-full blur-[120px] pointer-events-none z-0"></div>

    <nav class="sticky top-0 z-50 bg-main-dark/95 backdrop-blur-md border-b border-slate-800/60 shadow-lg transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 h-24 flex items-center justify-between">
        <a href="/" class="flex items-center transition-transform duration-300 hover:scale-[1.03]">
            <img id="logo-img" src="/assets/images/MGkey-logo.webp?v=1" alt="mgkey Logo" width="600" height="200" fetchpriority="high" class="w-auto object-contain block" style="height: 100px;">
        </a>

            <div class="hidden lg:flex items-center space-x-8 text-sm font-semibold">
                <a href="/" class="text-slate-300 hover:text-main-cyan transition-colors duration-200 nav-link" data-lang-ge="მთავარი" data-lang-en="Home">მთავარი</a>
                <a href="/services.html" class="text-slate-300 hover:text-main-cyan transition-colors duration-200 nav-link" data-lang-ge="სერვისები" data-lang-en="Services">სერვისები</a>
                <a href="/pricing.html" class="text-slate-300 hover:text-main-cyan transition-colors duration-200 nav-link" data-lang-ge="ფასები" data-lang-en="Pricing">ფასები</a>
                <a href="/about.html" class="text-slate-300 hover:text-main-cyan transition-colors duration-200 nav-link" data-lang-ge="ჩემს შესახებ" data-lang-en="About">ჩემს შესახებ</a>
                <a href="/blog/" class="text-main-cyan transition-colors duration-200 nav-link" data-lang-ge="ბლოგი" data-lang-en="Blog">ბლოგი</a>
                <a href="/contact.html" class="text-slate-300 hover:text-main-cyan transition-colors duration-200 nav-link" data-lang-ge="კონტაქტი" data-lang-en="Contact">კონტაქტი</a>
            </div>

            <div class="flex items-center space-x-4">
                <div class="hidden sm:flex items-center space-x-3 text-xs font-semibold">
                    <a href="tel:+995595362232" class="text-white hover:text-main-cyan transition-colors flex items-center gap-1.5">
                        <i data-lucide="phone" class="w-3.5 h-3.5 text-slate-400"></i>
                        <span>595 362 232</span>
                    </a>
                    <a href="https://wa.me/995595362232" target="_blank" class="flex items-center space-x-1.5 bg-[#25D366] hover:bg-[#20ba5a] text-white px-3.5 py-2 rounded-full transition-all shadow-md">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.713-1.455L0 24zm6.59-4.846c1.66.986 3.295 1.503 4.93 1.505 5.317 0 9.642-4.321 9.645-9.645.001-2.579-1.002-5.001-2.825-6.825C16.539 2.363 14.118 1.36 11.54 1.36 6.225 1.36 1.898 5.681 1.896 11.006c-.001 1.71.463 3.384 1.343 4.904l-.997 3.646 3.805-.982zM17.23 14.11c-.309-.154-1.833-.904-2.119-.101-.286.102-.557.443-.682.589-.125.147-.25.163-.559.01-1.744-.745-2.859-1.341-3.99-3.284-.236-.406.236-.376.674-1.253.078-.154.039-.289-.02-.443-.059-.154-.532-1.282-.731-1.754-.193-.466-.39-.402-.558-.41l-.477-.008c-.166 0-.437.062-.665.311-.228.249-.872.852-.872 2.077s.891 2.41 1.015 2.577c.124.167 1.754 2.679 4.251 3.754.594.256 1.058.409 1.419.524.597.19 1.141.163 1.571.099.479-.072 1.48-.604 1.688-1.159.208-.556.208-1.033.146-1.133-.062-.099-.228-.154-.537-.308z"/>
                        </svg>
                        <span>WhatsApp</span>
                    </a>
                </div>

                <a href="https://wa.me/995595362232" target="_blank" aria-label="WhatsApp" class="mobile-whatsapp-btn items-center justify-center w-9 h-9 bg-[#25D366] hover:bg-[#20ba5a] text-white rounded-full transition-all shadow-md shrink-0">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.713-1.455L0 24zm6.59-4.846c1.66.986 3.295 1.503 4.93 1.505 5.317 0 9.642-4.321 9.645-9.645.001-2.579-1.002-5.001-2.825-6.825C16.539 2.363 14.118 1.36 11.54 1.36 6.225 1.36 1.898 5.681 1.896 11.006c-.001 1.71.463 3.384 1.343 4.904l-.997 3.646 3.805-.982zM17.23 14.11c-.309-.154-1.833-.904-2.119-.101-.286.102-.557.443-.682.589-.125.147-.25.163-.559.01-1.744-.745-2.859-1.341-3.99-3.284-.236-.406.236-.376.674-1.253.078-.154.039-.289-.02-.443-.059-.154-.532-1.282-.731-1.754-.193-.466-.39-.402-.558-.41l-.477-.008c-.166 0-.437.062-.665.311-.228.249-.872.852-.872 2.077s.891 2.41 1.015 2.577c.124.167 1.754 2.679 4.251 3.754.594.256 1.058.409 1.419.524.597.19 1.141.163 1.571.099.479-.072 1.48-.604 1.688-1.159.208-.556.208-1.033.146-1.133-.062-.099-.228-.154-.537-.308z"/>
                        </svg>
                </a>
                <button id="lang-toggle" class="code-font bg-slate-900 border border-slate-800 hover:border-main-cyan pink-neon-glow px-4 py-1.5 rounded-lg text-xs font-semibold uppercase tracking-wider shadow-md cursor-pointer">EN</button>

                <button id="mobile-menu-btn" aria-label="მობილური მენიუ" class="lg:hidden text-slate-300 hover:text-main-cyan focus:outline-none">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-800 bg-main-dark/95 px-6 py-4 space-y-3">
            <a href="/" class="block text-slate-300 hover:text-main-cyan py-2 text-sm" data-lang-ge="მთავარი" data-lang-en="Home">მთავარი</a>
            <a href="/services.html" class="block text-slate-300 hover:text-main-cyan py-2 text-sm" data-lang-ge="სერვისები" data-lang-en="Services">სერვისები</a>
            <a href="/pricing.html" class="block text-slate-300 hover:text-main-cyan py-2 text-sm" data-lang-ge="ფასები" data-lang-en="Pricing">ფასები</a>
            <a href="/about.html" class="block text-slate-300 hover:text-main-cyan py-2 text-sm" data-lang-ge="ჩემს შესახებ" data-lang-en="About">ჩემს შესახებ</a>
            <a href="/blog/" class="block text-main-cyan py-2 text-sm" data-lang-ge="ბლოგი" data-lang-en="Blog">ბლოგი</a>
            <a href="/contact.html" class="block text-slate-300 hover:text-main-cyan py-2 text-sm" data-lang-ge="კონტაქტი" data-lang-en="Contact">კონტაქტი</a>
        </div>
    </nav>

    <main class="flex-grow relative z-10">


    <section class="py-16 px-6 max-w-5xl mx-auto text-center relative z-10">
        <h1 class="text-3xl md:text-4xl font-normal text-white tracking-wide" data-lang-ge="ბლოგი" data-lang-en="Blog">ბლოგი</h1>
        <div class="w-12 h-0.5 bg-main-cyan mx-auto my-4"></div>
        <p class="text-slate-400 text-base font-light max-w-xl mx-auto" data-lang-ge="საუბრები ვებ დეველოპმენტსა და ციფრულ ტექნოლოგიებზე" data-lang-en="News on web development and digital technology">საუბრები ვებ დეველოპმენტსა და ციფრულ ტექნოლოგიებზე</p>
    </section>

    <div class="max-w-5xl mx-auto px-6 py-16 relative z-10">
        <?php if (!$posts): ?>
            <p class="text-slate-400 text-center">სტატიები ჯერ არ არის გამოქვეყნებული.</p>
        <?php endif; ?>

        <div class="grid sm:grid-cols-2 gap-8">
            <?php foreach ($posts as $p): ?>
            <?php
                $thumb = $p['image'] ?: null;
                if (!$thumb && !empty($p['content']) && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $p['content'], $m)) {
                    $thumb = $m[1];
                }
                $titleEnOut = $p['title_en'] !== '' && $p['title_en'] !== null ? $p['title_en'] : $p['title'];
                $excerptEnOut = $p['excerpt_en'] !== '' && $p['excerpt_en'] !== null ? $p['excerpt_en'] : $p['excerpt'];
            ?>
            <a href="/blog/post.php?slug=<?= urlencode($p['slug']) ?>" class="post-card group flex flex-col h-full bg-slate-900/40 border border-slate-800/60 rounded-2xl overflow-hidden hover:border-main-cyan transition-all">
                <?php if ($thumb): ?>
                    <img src="<?= htmlspecialchars($thumb) ?>" alt="<?= htmlspecialchars($p['title']) ?>" class="w-full post-card-img" loading="lazy">
                <?php else: ?>
                    <div class="post-card-img-placeholder">
                        <i data-lucide="image" class="w-8 h-8 text-slate-700"></i>
                    </div>
                <?php endif; ?>
                <div class="p-6 flex flex-col flex-grow">
                    <h2 class="text-xl font-semibold text-white group-hover:text-main-cyan transition-colors mb-2" data-lang-ge="<?= htmlspecialchars($p['title']) ?>" data-lang-en="<?= htmlspecialchars($titleEnOut) ?>"><?= htmlspecialchars($p['title']) ?></h2>
                    <?php if ($p['excerpt'] || $excerptEnOut): ?>
                        <p class="text-slate-400 text-sm mb-4 excerpt-clamp" data-lang-ge="<?= htmlspecialchars($p['excerpt']) ?>" data-lang-en="<?= htmlspecialchars($excerptEnOut) ?>"><?= htmlspecialchars($p['excerpt']) ?></p>
                    <?php endif; ?>
                    <span class="text-xs text-slate-500 mt-auto" style="padding-top: 0.75rem;"><?= htmlspecialchars(date('d.m.Y', strtotime($p['created_at']))) ?></span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    </main>
    <footer class="bg-[#070b12] text-slate-500 text-xs py-10 px-6 border-t border-slate-900/60 text-center relative z-10">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">
            <p class="code-font opacity-80">&copy; <span id="current-year">2026</span> <span class="pink-neon-glow">MGkey.</span> <span class="pink-neon-glow">Woman Owned Business.</span> Proudly based in Tbilisi, Georgia.</p>
            <div class="flex items-center space-x-6 font-medium">
                <a href="/terms.html" class="hover:text-main-cyan transition-colors" data-lang-ge="წესები და პირობები" data-lang-en="Terms of Service">წესები და პირობები</a>
                <a href="/privacy.html" class="hover:text-main-cyan transition-colors" data-lang-ge="კონფიდენციალურობა" data-lang-en="Privacy Policy">კონფიდენციალურობა</a>
            </div>
        </div>
    </footer>

    <script>
        const currentYearEl = document.getElementById('current-year');
        if (currentYearEl) {
            currentYearEl.textContent = new Date().getFullYear();
        }
    </script>

    <script src="/assets/js/main.js?v=2.0"></script>
</body>
</html>