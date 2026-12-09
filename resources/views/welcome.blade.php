<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#eee8dd">
        <meta name="description" content="Kyra Sydney Anos — IT student, student leader, and curious creative from Digos City.">
        <title>ynchix | portfolio</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}?v={{ filemtime(public_path('css/portfolio.css')) }}">
            <script src="{{ asset('js/portfolio.js') }}" defer></script>
        @endif
    </head>
    <body>
        <div class="cat-sticker-field" aria-hidden="true">
            <img class="cat-sticker-float cat-sticker-float-one" src="{{ asset('images/cat-sticker-sleepy.png') }}" alt="">
            <img class="cat-sticker-float cat-sticker-float-two" src="{{ asset('images/cat-sticker-top-right.png') }}" alt="">
            <img class="cat-sticker-float cat-sticker-float-three" src="{{ asset('images/cat-sticker-glasses.png') }}" alt="">
            <img class="cat-sticker-float cat-sticker-float-four" src="{{ asset('images/cat-sticker-bottom-center.png') }}" alt="">
            <img class="cat-sticker-float cat-sticker-float-five" src="{{ asset('images/cat-sticker-bottom-right.png') }}" alt="">
        </div>
        <img class="cat-cursor-follower" src="{{ asset('images/cat-sticker-portrait.png') }}" alt="" aria-hidden="true">

        <header class="site-header">
            <a class="brand-mark" href="#home" aria-label="Kyra Sydney Anos home">kyra<span> / sydney</span></a>
            <nav class="site-nav" aria-label="Main navigation">
                <a href="#about">about</a>
                <a href="#skills">skills</a>
                <a href="#projects">work <sup>04</sup></a>
                <a href="#experience">journal</a>
                <a href="#studio">studio</a>
                <a class="nav-contact" href="#contact">contact</a>
            </nav>
            <button class="theme-toggle" type="button" aria-label="Switch to dark theme" aria-pressed="false">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v2m0 14v2M3 12h2m14 0h2M5.64 5.64l1.42 1.42m9.88 9.88 1.42 1.42m0-12.72-1.42 1.42m-9.88 9.88-1.42 1.42M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/></svg>
            </button>
        </header>

        <main>
            <section class="hero page-shell" id="home" aria-labelledby="hero-title">
                <div class="hero-overline">
                    <p class="eyebrow">portfolio <span>/</span> about kyra</p>
                    <p class="hero-location">Digos City, Philippines <span>·</span> 2026</p>
                </div>
                <div class="hero-scene">
                    <h1 class="hero-name-title" id="hero-title" aria-label="Kyra Sydney">
                        <span class="hero-name-line">
                            <span class="hero-name-word" data-letter-hover>Kyra</span>
                        </span>
                        <span class="hero-name-line hero-name-line-offset">
                            <span class="hero-name-word" data-letter-hover>Sydney</span>
                        </span>
                    </h1>
                    <figure class="hero-portrait">
                        <span class="portrait-shape" aria-hidden="true"></span>
                        <img src="{{ asset('images/kyra.jpg') }}" alt="Kyra Sydney Anos" fetchpriority="high">
                        <figcaption>Digital stories <span>Digos City · PH</span></figcaption>
                    </figure>
                    <div class="hero-titles" role="group" aria-label="Student Developer">
                        <p class="hero-role hero-role-student"><span data-letter-hover>Student</span><strong data-letter-hover>Developer</strong></p>
                    </div>
                    <div class="hero-sticker-stack" aria-hidden="true">
                        <span class="hero-sticker hero-sticker-one">✳ learning out loud</span>
                        <span class="hero-sticker hero-sticker-two">&lt; HTML / CSS &gt;</span>
                        <span class="hero-sticker hero-sticker-three">learn · create · contribute</span>
                        <span class="hero-sticker hero-sticker-four">✦ coffee + code</span>
                        <span class="hero-sticker hero-sticker-five">01 / BUILD</span>
                    </div>
                </div>
                <div class="hero-actions">
                    <a class="button button-dark" href="#projects">Explore my portfolio <span aria-hidden="true">↗</span></a>
                    <a class="hero-text-link" href="#contact">Let's connect <span aria-hidden="true">↗</span></a>
                </div>
                <div class="toolkit-preview">
                    <p class="eyebrow muted-eyebrow">currently exploring</p>
                    <ul class="toolkit-list" aria-label="Current areas of interest">
                        <li>web foundations</li>
                        <li>UI / UX</li>
                        <li>creative media</li>
                        <li>student leadership</li>
                    </ul>
                </div>
            </section>

            <section class="content-section page-shell about-section" id="about" aria-labelledby="about-title">
                <div class="about-overline">
                    <p class="eyebrow">about / kyra</p>
                    <span>DIGOS CITY · PHILIPPINES</span>
                </div>
                <h2 class="about-title" id="about-title">Learning by doing.<br><span>Growing as I go.</span></h2>
                <p class="about-lead">I’m Kyra Sydney Anos, a <mark> third-year Information Technology student</mark> at Davao del Sur State College. I enjoy <mark>working with people</mark>, exploring <mark>creative ideas</mark>, and building my skills one project at a time. Right now, I’m growing my foundations in <mark>web design and development</mark> while showing up for my <mark>campus community</mark>.</p>
                <img class="about-cat-sticker" src="{{ asset('images/about-cat-sticker.png') }}" alt="" aria-hidden="true" loading="lazy" decoding="async">
            </section>

            <section class="content-section projects-section page-shell" id="projects" aria-labelledby="projects-title">
                <div class="section-heading section-heading-row">
                    <div><p class="eyebrow">a few things i've been part of</p><h2 id="projects-title">Made with others<span class="title-period">.</span></h2></div>
                    <span class="section-index">04 / SELECTED WORK</span>
                    <span class="projects-cat-peek" aria-hidden="true"><img src="{{ asset('images/projects-cat-sticker.png') }}" alt="" loading="lazy" decoding="async"></span>
                </div>
                <div class="project-grid">
                <button class="project-card project-card-ink" type="button" data-project="project-emong" aria-haspopup="dialog">
                    <span class="project-number">01</span>
                    <span class="project-image"><img src="{{ asset('images/emong-blood.jpeg') }}" alt="" loading="lazy" decoding="async" width="1326" height="804"></span>
                    <span class="project-copy"><strong class="project-title">Emong Blood</strong><span class="project-description">A helping hand for donors, inventory, and urgent needs.</span></span>
                    <span class="project-type">DONOR MANAGEMENT <span aria-hidden="true">↗</span></span>
                </button>
                <button class="project-card project-card-earth" type="button" data-project="project-pulso" aria-haspopup="dialog">
                    <span class="project-number">02</span>
                    <span class="project-image"><img src="{{ asset('images/pulsodsph.png') }}" alt="" loading="lazy" decoding="async" width="1918" height="969"></span>
                    <span class="project-copy"><strong class="project-title">PulsoDSPH</strong><span class="project-description">A clearer way to organize patient records and care.</span></span>
                    <span class="project-type">HEALTH RECORDS <span aria-hidden="true">↗</span></span>
                </button>
                <button class="project-card project-card-sage" type="button" data-project="project-culture" aria-haspopup="dialog">
                    <span class="project-number">03</span>
                    <span class="project-image"><img src="{{ asset('images/cultural-landmark-explorer.png') }}" alt="" loading="lazy" decoding="async" width="640" height="360"></span>
                    <span class="project-copy"><strong class="project-title">Cultural Landmark Explorer</strong><span class="project-description">A digital guide to meaningful places and local stories.</span></span>
                    <span class="project-type">INTERACTIVE WEB <span aria-hidden="true">↗</span></span>
                </button>
                <button class="project-card project-card-earth" type="button" data-project="project-superconnect" aria-haspopup="dialog">
                    <span class="project-number">04</span>
                    <span class="project-image"><img src="{{ asset('images/superconnect.png') }}" alt="SuperConnect health center management system" loading="lazy" decoding="async" width="1504" height="768"></span>
                    <span class="project-copy"><strong class="project-title">SuperConnect</strong><span class="project-description">A connected health center system for records, care, and local services.</span></span>
                    <span class="project-type">HEALTH MANAGEMENT <span aria-hidden="true">↗</span></span>
                </button>
                </div>
            </section>

            <section class="content-section page-shell" id="skills" aria-labelledby="skills-title">
                <div class="section-heading skills-section-heading">
                    <p class="eyebrow">05 / technical toolkit</p>
                    <h2 id="skills-title">My toolkit<span class="title-period">.</span></h2>
                </div>
                <div class="skills-card-grid">
                    <article class="skill-card skill-card-featured">
                        <div class="skill-card-heading">
                            <span class="skill-card-number">01</span>
                            <h3>Frontend</h3>
                            <span class="skill-card-mark" aria-hidden="true">↗</span>
                        </div>
                        <div class="skill-card-primary"><p>PRIMARY</p><strong>React</strong></div>
                    </article>
                    <article class="skill-card">
                        <div class="skill-card-heading">
                            <span class="skill-card-number">02</span>
                            <h3>Backend</h3>
                            <span class="skill-card-mark" aria-hidden="true">↗</span>
                        </div>
                        <div class="skill-card-primary"><p>PRIMARY</p><strong>Laravel</strong></div>
                        <ul class="skill-card-tags"><li>PHP</li></ul>
                    </article>
                    <article class="skill-card">
                        <div class="skill-card-heading">
                            <span class="skill-card-number">03</span>
                            <h3>Database</h3>
                            <span class="skill-card-mark" aria-hidden="true">↗</span>
                        </div>
                        <div class="skill-card-primary"><p>PRIMARY</p><strong>MySQL</strong></div>
                    </article>
                    <article class="skill-card">
                        <div class="skill-card-heading">
                            <span class="skill-card-number">04</span>
                            <h3>Tools</h3>
                            <span class="skill-card-mark" aria-hidden="true">↗</span>
                        </div>
                        <div class="skill-card-primary"><p>PRIMARY</p><strong>VS Code</strong></div>
                    </article>
                    <article class="skill-card">
                        <div class="skill-card-heading">
                            <span class="skill-card-number">05</span>
                            <h3>AI / Data</h3>
                            <span class="skill-card-mark" aria-hidden="true">↗</span>
                        </div>
                        <div class="skill-card-primary"><p>PRIMARY</p><strong>Python</strong></div>
                        <ul class="skill-card-tags"><li>Machine Learning</li></ul>
                    </article>
                </div>
                <details class="skills-additional">
                    <summary class="skills-additional-toggle">
                        <h3 class="skills-additional-title">
                            <span class="eyebrow">a little beyond the code</span>
                            More about my skills<span class="title-period">.</span>
                        </h3>
                        <span class="skills-additional-action">
                            <span class="skills-additional-action-closed">Click to explore</span>
                            <span class="skills-additional-action-open">Close skills</span>
                            <span class="skills-additional-arrow" aria-hidden="true">+</span>
                        </span>
                    </summary>
                    <div class="skills-additional-grid">
                        <article class="additional-skill-card">
                            <div class="additional-skill-heading"><span>01</span><h4>Web foundations</h4></div>
                            <ul class="additional-skill-tags"><li>HTML &amp; CSS</li><li>Web building</li></ul>
                        </article>
                        <article class="additional-skill-card">
                            <div class="additional-skill-heading"><span>02</span><h4>UI/UX &amp; design</h4></div>
                            <ul class="additional-skill-tags"><li>Design basics</li><li>Clean layouts</li><li>User-friendly interfaces</li></ul>
                        </article>
                        <article class="additional-skill-card">
                            <div class="additional-skill-heading"><span>03</span><h4>Creative media</h4></div>
                            <ul class="additional-skill-tags"><li>Content creation</li><li>Video editing</li><li>Audio tweaking</li></ul>
                        </article>
                        <article class="additional-skill-card">
                            <div class="additional-skill-heading"><span>04</span><h4>Leadership</h4></div>
                            <ul class="additional-skill-tags"><li>Student leadership</li><li>Team coordination</li><li>Event organization</li></ul>
                        </article>
                        <article class="additional-skill-card">
                            <div class="additional-skill-heading"><span>05</span><h4>Communication &amp; thinking</h4></div>
                            <ul class="additional-skill-tags"><li>Effective communication</li><li>Critical thinking</li><li>Problem-solving</li></ul>
                        </article>
                        <article class="additional-skill-card">
                            <div class="additional-skill-heading"><span>06</span><h4>Personal growth</h4></div>
                            <ul class="additional-skill-tags"><li>Adaptability</li><li>Time management</li><li>Basic Mandarin</li></ul>
                        </article>
                    </div>
                </details>
            </section>

            <section class="content-section journey-section page-shell" id="experience" aria-labelledby="journey-title">
                <div class="section-heading">
                    <p class="eyebrow">education, community &amp; the in-between</p>
                    <h2 id="journey-title">My path so far<span class="title-period">.</span></h2>
                </div>
                <div class="journey-stickers" aria-hidden="true">
                    <span class="journey-sticker journey-sticker-one">growth in progress</span>
                    <span class="journey-sticker journey-sticker-two">✦ keep learning</span>
                </div>
                <div class="education-grid">
                    <article class="education-card" tabindex="0" role="button" aria-pressed="false">
                        <div class="education-card-top">
                            <span class="education-kicker">01</span>
                            <span class="education-years">2024 — PRESENT</span>
                            <span class="education-mark" aria-hidden="true">↗</span>
                        </div>
                        <h3>Bachelor of Science in Information Technology</h3>
                        <p class="education-school">Davao del Sur State College</p>
                        <p class="education-description">Currently pursuing higher education in IT, focusing on software development, web technologies, and system design.</p>
                        <span class="education-honor">IN PROGRESS</span>
                    </article>
                    <article class="education-card" tabindex="0" role="button" aria-pressed="false">
                        <div class="education-card-top">
                            <span class="education-kicker">02</span>
                            <span class="education-years">2022 — 2024</span>
                            <span class="education-mark" aria-hidden="true">↗</span>
                        </div>
                        <h3>Senior High School — HUMSS Strand</h3>
                        <p class="education-school">Digos City Senior High School</p>
                        <p class="education-description">Graduated with Highest Honors and received the Leadership Award.</p>
                        <span class="education-honor">HIGHEST HONORS</span>
                    </article>
                    <article class="education-card" tabindex="0" role="button" aria-pressed="false">
                        <div class="education-card-top">
                            <span class="education-kicker">03</span>
                            <span class="education-years">2018 — 2022</span>
                            <span class="education-mark" aria-hidden="true">↗</span>
                        </div>
                        <h3>Junior High School — SPFL Mandarin Program</h3>
                        <p class="education-school">Digos City National High School</p>
                        <p class="education-description">Pilot student in the Special Program in Foreign Language — Mandarin. Graduated with High Honors.</p>
                        <span class="education-honor">HIGH HONORS</span>
                    </article>
                    <article class="education-card" tabindex="0" role="button" aria-pressed="false">
                        <div class="education-card-top">
                            <span class="education-kicker">04</span>
                            <span class="education-years">2012 — 2018</span>
                            <span class="education-mark" aria-hidden="true">↗</span>
                        </div>
                        <h3>Elementary Education</h3>
                        <p class="education-school">Ramon Magsaysay Central Elementary School</p>
                        <p class="education-description">Graduated with Honors.</p>
                        <span class="education-honor">WITH HONORS</span>
                    </article>
                </div>
                <div class="leadership-history">
                    <p class="eyebrow">campus leadership</p>
                    <div class="journey-grid">
                        <article class="journey-card">
                            <span class="journey-kicker">STUDENT LEADERSHIP / 01</span>
                            <h3>Local Student Council Secretary</h3>
                            <p>Society of Information and Digital Sciences (SIDS)</p>
                        </article>
                        <article class="journey-card">
                            <span class="journey-kicker">STUDENT LEADERSHIP / 02</span>
                            <h3>Technical Head</h3>
                            <p>Society of Information Technology Students (SITS)</p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="studio-section page-shell" id="studio" aria-labelledby="studio-title">
                <div class="section-heading studio-heading">
                    <p class="eyebrow">off the page</p>
                    <h2 id="studio-title">A little life lately<span class="title-period">.</span></h2>
                    <p class="studio-intro">A video introduction, plus a song I keep close.</p>
                </div>
                <div class="studio-grid">
                    <button class="video-card" type="button" data-dialog-open="video-dialog" aria-haspopup="dialog">
                        <span class="video-card-image">
                            <img src="{{ asset('images/studio-poster.jpeg') }}" alt="" loading="lazy">
                            <span class="video-play" aria-hidden="true">▶</span>
                        </span>
                        <img class="video-sticker" src="{{ asset('images/studio-camera-sticker.png') }}" alt="" aria-hidden="true" loading="lazy" decoding="async">
                        <span class="video-card-copy">
                            <span class="video-card-label">A QUICK INTRODUCTION</span>
                            <strong>Meet Kyra</strong>
                            <span>Watch a little video <span aria-hidden="true">↗</span></span>
                        </span>
                    </button>
                    <article class="music-card">
                        <div class="music-card-heading">
                            <span class="music-card-label">ON REPEAT / 01</span>
                            <span class="music-record" aria-hidden="true"><span></span></span>
                        </div>
                        <div class="music-track">
                            <div><h3>Matilda</h3><p>Harry Styles · Harry's House</p></div>
                        </div>
                        <audio class="audio-player" controls preload="metadata" aria-label="Matilda by Harry Styles">
                            <source src="{{ asset('media/matilda.mp3') }}" type="audio/mpeg">
                            Your browser does not support audio playback.
                        </audio>
                        <a class="music-link" href="https://open.spotify.com/track/6uvh0In7u1Xn4HgxOfAn8O" target="_blank" rel="noopener noreferrer">Listen on Spotify instead <span aria-hidden="true">↗</span></a>
                        <img class="music-sticker" src="{{ asset('images/studio-shoe-sticker.png') }}" alt="" aria-hidden="true" loading="lazy" decoding="async">
                    </article>
                </div>
            </section>

            <section class="contact-section page-shell" id="contact" aria-labelledby="contact-title">
                <p class="eyebrow">have a thought, a question, or a good idea?</p>
                <h2 id="contact-title">I’d love to hear<br>from you<span class="title-period">.</span></h2>
                <p class="contact-copy">I’m always happy to meet kind people, talk about creative ideas, and find new ways to learn together.</p>
                <div class="contact-links">
                    <a class="button button-dark" href="mailto:kyee.anos@gmail.com">kyee.anos@gmail.com <span aria-hidden="true">↗</span></a>
                    <a class="button button-outline" href="https://www.instagram.com/ynchixsk" target="_blank" rel="noopener noreferrer">find me on instagram <span aria-hidden="true">↗</span></a>
                    <a class="button button-outline" href="https://www.facebook.com/sea.dney" target="_blank" rel="noopener noreferrer">find me on facebook <span aria-hidden="true">↗</span></a>
                </div>
            </section>
        </main>

        <dialog class="detail-dialog" id="project-emong" aria-labelledby="project-emong-title">
            <form method="dialog"><button class="dialog-close" aria-label="Close project details">×</button></form>
            <p class="eyebrow">PROJECT FILE / 01</p>
            <h2 id="project-emong-title">Emong Blood</h2>
            <figure class="project-dialog-image"><img src="{{ asset('images/emong-blood.jpeg') }}" alt="Emong Blood donation campaign artwork" loading="lazy" decoding="async" width="1326" height="804"></figure>
            <p>A collaborative blood donation management system designed to organize donor records, track blood inventory, and help connect recipients with available supplies.</p>
            <span class="dialog-tag">COMMUNITY CARE · GROUP PROJECT</span>
        </dialog>
        <dialog class="detail-dialog" id="project-pulso" aria-labelledby="project-pulso-title">
            <form method="dialog"><button class="dialog-close" aria-label="Close project details">×</button></form>
            <p class="eyebrow">PROJECT FILE / 02</p>
            <h2 id="project-pulso-title">PulsoDSPH</h2>
            <figure class="project-dialog-image"><img src="{{ asset('images/pulsodsph.png') }}" alt="PulsoDSPH administrator sign-in screen" loading="lazy" decoding="async" width="1918" height="969"></figure>
            <p>A group project exploring how an electronic health records system can help organize patient information and support hospital workflows at Davao del Sur Provincial Hospital.</p>
            <span class="dialog-tag">HEALTH SYSTEMS · GROUP PROJECT</span>
        </dialog>
        <dialog class="detail-dialog" id="project-culture" aria-labelledby="project-culture-title">
            <form method="dialog"><button class="dialog-close" aria-label="Close project details">×</button></form>
            <p class="eyebrow">PROJECT FILE / 03</p>
            <h2 id="project-culture-title">Cultural Landmark Explorer</h2>
            <figure class="project-dialog-image"><img src="{{ asset('images/cultural-landmark-explorer.png') }}" alt="Cultural Landmark Explorer featuring a Cambodian landmark" loading="lazy" decoding="async" width="640" height="360"></figure>
            <p>An interactive web concept for discovering cultural destinations, historical landmarks, and the stories that make local heritage meaningful.</p>
            <span class="dialog-tag">LOCAL STORIES · GROUP PROJECT</span>
        </dialog>
        <dialog class="detail-dialog" id="project-superconnect" aria-labelledby="project-superconnect-title">
            <form method="dialog"><button class="dialog-close" aria-label="Close project details">×</button></form>
            <p class="eyebrow">PROJECT FILE / 04</p>
            <h2 id="project-superconnect-title">SuperConnect</h2>
            <figure class="project-dialog-image"><img src="{{ asset('images/superconnect.png') }}" alt="SuperConnect landing page for Digos City Super Health Center" loading="lazy" decoding="async" width="1504" height="768"></figure>
            <p>A web-based health center management system developed and deployed for Super Health Digos. It includes patient records, appointments, pharmacy and laboratory tracking, encrypted access control, reports, and an analytics dashboard with disease and medicine forecasting.</p>
            <p><a class="button button-dark" href="https://superconnect-ye1c.onrender.com/" target="_blank" rel="noopener noreferrer">Visit SuperConnect <span aria-hidden="true">↗</span></a></p>
            <span class="dialog-tag">HEALTH SYSTEMS · DEPLOYED PROJECT</span>
        </dialog>
        <dialog class="video-dialog" id="video-dialog" aria-labelledby="video-dialog-title">
            <form method="dialog"><button class="dialog-close" aria-label="Close video">×</button></form>
            <p class="eyebrow">VIDEO NOTE / 01</p>
            <h2 id="video-dialog-title">A little more me</h2>
            <video controls playsinline preload="metadata" poster="{{ asset('images/studio-poster.jpeg') }}">
                <source src="{{ asset('media/kyra-intro.mp4') }}" type="video/mp4">
                Your browser does not support embedded video.
            </video>
            <p class="video-playback-status" data-video-status role="status" aria-live="polite" hidden></p>
        </dialog>

        <footer class="site-footer page-shell">
            <a class="brand-mark footer-mark" href="#home" aria-label="Back to top">K<span>.</span></a>
            <p>© {{ date('Y') }} Kyra Sydney L. Anos</p>
            <a href="#home">BACK TO TOP ↑</a>
        </footer>
    </body>
</html>
