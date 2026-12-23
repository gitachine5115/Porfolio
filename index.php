<?php
$skills = [
    ['name' => 'Python', 'icon' => '⌘', 'tone' => 'pink'],
    ['name' => 'C++', 'icon' => '</>', 'tone' => 'purple'],
    ['name' => 'SQL', 'icon' => '◈', 'tone' => 'blue'],
    ['name' => 'MySQL', 'icon' => '◈', 'tone' => 'blue'],
    ['name' => 'Pandas', 'icon' => '▥', 'tone' => 'green'],
    ['name' => 'NumPy', 'icon' => '∑', 'tone' => 'purple'],
    ['name' => 'Matplotlib', 'icon' => '▥', 'tone' => 'pink'],
    ['name' => 'Machine Learning', 'icon' => '✦', 'tone' => 'purple'],
    ['name' => 'Power BI', 'icon' => '▥', 'tone' => 'blue', 'note' => 'Learning'],
    ['name' => 'Git & GitHub', 'icon' => '◉', 'tone' => 'pink'],
];

$projects = [
    [
        'number' => '01',
        'title' => 'Smart Door Automation',
        'description' => 'An IoT sensor-based automatic door designed for seamless, responsive access.',
        'tag' => 'Team Leader',
        'icon' => '⌁',
    ],
    [
        'number' => '02',
        'title' => 'AI Mentor',
        'description' => 'An AI-based academic learning assistant created to support more focused learning.',
        'tag' => 'In progress',
        'status' => 'Under Development',
        'icon' => '✦',
    ],
    [
        'number' => '03',
        'title' => 'Automatic Street Light',
        'description' => 'Sensor-based lighting automation that responds intelligently to its surroundings.',
        'tag' => 'Automation',
        'icon' => '◌',
    ],
];

$education = [
    ['year' => '2023 — Present', 'title' => 'B.Tech Artificial Intelligence & Data Science', 'school' => 'Matoshri College of Engineering and Research Centre, Nashik', 'result' => 'CGPA 9.50'],
    ['year' => '2023', 'title' => 'Higher Secondary Certificate', 'school' => 'KJS College, Kopargaon', 'result' => '84 marks'],
    ['year' => '2021', 'title' => 'Secondary School Certificate', 'school' => 'Kanya Mahavidyalaya, Kolpewadi', 'result' => '92%'],
];

$certificates = [
    ['name' => 'Python for Beginners', 'provider' => 'Great Learning'],
    ['name' => 'Basics of Python', 'provider' => 'Simplilearn'],
    ['name' => 'Mathematics for Data Science', 'provider' => 'Simplilearn'],
    ['name' => 'IoT Project Competition', 'provider' => 'Project'],
    ['name' => 'Great PBL Hunt', 'provider' => 'Team Leader'],
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#09070d">
    <meta name="description" content="Geeta Chine — AI & Data Science student and aspiring data analyst.">
    <title>Geeta Chine | Aspiring Data Analyst</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&display=swap');

        :root {
            --bg: #09070d;
            --surface: #110d17;
            --surface-light: #18111f;
            --text: #f5f3f7;
            --muted: #aaa1b5;
            --soft: #766c80;
            --pink: #f36da5;
            --pink-light: #ff9cc3;
            --purple: #a97bff;
            --blue: #73b8ff;
            --green: #80d5ab;
            --line: rgba(255,255,255,.1);
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { margin: 0; min-width: 320px; background: var(--bg); color: var(--text); font-family: 'Manrope', sans-serif; -webkit-font-smoothing: antialiased; }
        button, a { font: inherit; }
        button { border: 0; cursor: pointer; }
        a { color: inherit; text-decoration: none; }
        ::selection { background: #ef6ca4; color: #180a13; }
        .site-shell { overflow: hidden; background: radial-gradient(circle at 70% 5%, rgba(110,50,160,.12), transparent 28rem), var(--bg); }
        .container { width: min(1160px, calc(100% - 64px)); margin: 0 auto; }
        .scroll-progress { position: fixed; z-index: 20; inset: 0 auto auto 0; width: 0; height: 3px; background: linear-gradient(90deg, var(--pink), var(--purple)); box-shadow: 0 0 14px rgba(243,109,165,.8); }
        .site-header { position: absolute; z-index: 10; top: 3px; left: 0; right: 0; }
        .header-inner { display: flex; align-items: center; justify-content: space-between; height: 92px; }
        .brand { display: inline-flex; align-items: center; gap: 11px; color: var(--text); background: transparent; padding: 0; }
        .brand-mark { display: grid; place-items: center; width: 35px; height: 35px; border: 1px solid rgba(255,156,195,.65); border-radius: 50%; color: var(--pink-light); font: 500 11px 'DM Mono', monospace; letter-spacing: -.08em; }
        .brand-name { font-size: 14px; font-weight: 700; letter-spacing: -.02em; }
        .desktop-nav { display: flex; align-items: center; gap: 30px; }
        .desktop-nav button { color: var(--muted); background: transparent; font-size: 12px; transition: color .25s ease; }
        .desktop-nav button:hover { color: var(--text); }
        .nav-cta { display: inline-flex; align-items: center; gap: 8px; padding: 11px 15px; border: 1px solid rgba(255,255,255,.18); border-radius: 6px; color: var(--text); font-size: 12px; transition: border-color .25s ease, background .25s ease, transform .25s ease; }
        .nav-cta:hover { border-color: var(--pink); background: rgba(243,109,165,.08); transform: translateY(-2px); }
        .menu-toggle { display: none; padding: 8px; color: var(--text); background: transparent; font-size: 22px; }
        .hero-section { position: relative; min-height: 800px; padding: 180px 0 100px; display: flex; align-items: center; border-bottom: 1px solid var(--line); background-image: linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px); background-size: 96px 96px; }
        .hero-section::after { content: ''; position: absolute; inset: 0; pointer-events: none; background: linear-gradient(90deg, var(--bg) 0%, rgba(9,7,13,.6) 46%, transparent 100%); }
        .hero-orb { position: absolute; border-radius: 50%; pointer-events: none; }
        .hero-orb-one { width: 480px; height: 480px; right: -120px; top: 130px; background: radial-gradient(circle, rgba(166,86,255,.25), transparent 68%); }
        .hero-orb-two { width: 300px; height: 300px; left: 32%; bottom: -130px; background: radial-gradient(circle, rgba(242,79,142,.14), transparent 68%); }
        .hero-grid { position: relative; z-index: 1; display: grid; grid-template-columns: minmax(0,1.1fr) minmax(360px,.9fr); align-items: center; gap: 60px; }
        .eyebrow, .section-kicker { color: var(--pink-light); font: 500 10px 'DM Mono', monospace; letter-spacing: .13em; text-transform: uppercase; }
        .eyebrow { display: flex; align-items: center; gap: 9px; margin-bottom: 25px; }
        .eyebrow-dot, .status-dot { width: 7px; height: 7px; display: inline-block; border-radius: 50%; background: var(--pink); box-shadow: 0 0 12px var(--pink); }
        h1, h2, h3, p { margin: 0; }
        h1 { max-width: 680px; font-size: clamp(3.5rem,6.6vw,6.4rem); line-height: .99; letter-spacing: -.07em; font-weight: 700; }
        .gradient-text { background: linear-gradient(110deg,#f3a3c4 5%,#ca85ff 75%); background-clip: text; -webkit-background-clip: text; color: transparent; }
        .hero-intro { max-width: 490px; margin-top: 32px; color: var(--muted); font-size: 16px; line-height: 1.8; }
        .hero-actions { display: flex; align-items: center; gap: 25px; margin-top: 38px; }
        .primary-button { display: inline-flex; align-items: center; justify-content: center; gap: 11px; padding: 15px 19px; border-radius: 6px; color: #170b15; background: linear-gradient(100deg,#f9a5c6,#cb91ff); font-size: 12px; font-weight: 800; transition: transform .25s ease, box-shadow .25s ease; }
        .primary-button:hover { transform: translateY(-3px); box-shadow: 0 12px 30px rgba(210,110,188,.28); }
        .text-button { display: inline-flex; align-items: center; gap: 3px; color: var(--text); font-size: 12px; font-weight: 700; }
        .hero-meta { display: flex; align-items: center; gap: 14px; margin-top: 74px; color: var(--soft); font: 10px 'DM Mono', monospace; letter-spacing: .04em; text-transform: uppercase; }
        .hero-meta span:first-child { color: var(--muted); display: flex; align-items: center; gap: 8px; }
        .meta-divider { width: 25px; height: 1px; background: var(--line); }
        .hero-visual { position: relative; min-height: 480px; }
        .portrait-glow { position: absolute; width: 420px; height: 420px; top: 35px; left: 50%; transform: translateX(-50%); border-radius: 50%; background: radial-gradient(circle,rgba(216,100,215,.3),transparent 66%); filter: blur(16px); }
        .portrait-card { position: absolute; left: 50%; top: 58px; width: min(360px,82%); aspect-ratio: .78; transform: translateX(-50%) rotate(3deg); overflow: hidden; border: 1px solid rgba(255,255,255,.22); border-radius: 180px 180px 10px 10px; background: linear-gradient(145deg,#301e45 0%,#161221 53%,#3d1938 100%); box-shadow: -22px 30px 80px rgba(0,0,0,.4), inset 0 0 50px rgba(255,255,255,.05); }
        .portrait-card::before { content: ''; position: absolute; inset: 11px; border: 1px solid rgba(255,172,209,.22); border-radius: 170px 170px 5px 5px; }
        .portrait-image { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: center 24%; filter: saturate(.9) contrast(1.02); }
        .portrait-lines { position: absolute; inset: 0; opacity: .25; background: repeating-linear-gradient(125deg,transparent 0,transparent 24px,rgba(255,255,255,.05) 25px,transparent 26px); }
        .portrait-caption { position: absolute; right: 28px; bottom: 27px; left: 28px; display: flex; justify-content: space-between; color: rgba(255,255,255,.52); font: 10px 'DM Mono', monospace; letter-spacing: .12em; }
        .floating-card { position: absolute; display: flex; align-items: center; gap: 9px; padding: 12px 14px; border: 1px solid rgba(255,255,255,.12); border-radius: 6px; background: rgba(19,13,27,.8); box-shadow: 0 16px 35px rgba(0,0,0,.22); color: var(--muted); font-size: 10px; backdrop-filter: blur(12px); animation: float 4.5s ease-in-out infinite; }
        .floating-card-icon, .contact-icon { color: var(--pink-light); }
        .floating-card-top { top: 125px; right: 0; }
        .floating-card-bottom { bottom: 95px; left: 0; animation-delay: -2s; }
        .mini-check { display: grid; place-items: center; width: 18px; height: 18px; border-radius: 50%; color: #111; background: var(--green); }
        .visual-label { position: absolute; right: 0; bottom: 29px; color: var(--soft); font: 10px 'DM Mono', monospace; letter-spacing: .1em; text-transform: uppercase; }
        .scroll-cue { position: absolute; z-index: 2; bottom: 36px; left: 50%; display: flex; align-items: center; gap: 12px; transform: translateX(-50%); color: var(--soft); background: transparent; font: 10px 'DM Mono', monospace; letter-spacing: .12em; text-transform: uppercase; }
        .scroll-cue span:last-child { color: var(--pink-light); font-size: 18px; animation: bounce 1.8s ease-in-out infinite; }
        .section { padding: 145px 0; border-bottom: 1px solid var(--line); }
        .about-grid, .education-grid, .certificates-grid { display: grid; grid-template-columns: minmax(250px,.8fr) minmax(0,1.2fr); gap: 100px; }
        .section-heading h2 { max-width: 540px; margin-top: 22px; font-size: clamp(2.4rem,4.2vw,4.4rem); line-height: 1.03; letter-spacing: -.07em; font-weight: 600; }
        .section-heading h2 em, .contact-inner h2 em { color: var(--pink-light); font-style: normal; }
        .about-content { max-width: 620px; padding-top: 36px; }
        .about-content p { color: var(--muted); font-size: 15px; line-height: 1.9; }
        .about-content .lead-copy { margin-bottom: 22px; color: var(--text); font-size: 21px; line-height: 1.55; letter-spacing: -.035em; }
        .about-facts { display: flex; gap: 70px; margin-top: 60px; padding-top: 27px; border-top: 1px solid var(--line); }
        .about-facts div { display: flex; flex-direction: column; gap: 6px; }
        .about-facts strong { color: var(--pink-light); font-size: 29px; letter-spacing: -.06em; }
        .about-facts span { color: var(--soft); font: 10px 'DM Mono', monospace; text-transform: uppercase; }
        .skills-section { background: linear-gradient(180deg,rgba(20,12,27,.45),transparent); }
        .centered { text-align: center; }
        .centered h2 { margin-right: auto; margin-left: auto; }
        .centered p { max-width: 485px; margin: 23px auto 0; color: var(--muted); font-size: 14px; line-height: 1.8; }
        .skills-grid { display: grid; grid-template-columns: repeat(5,1fr); gap: 12px; margin-top: 68px; }
        .skill-card { display: flex; flex-direction: column; justify-content: space-between; gap: 34px; min-height: 146px; padding: 20px; border: 1px solid var(--line); border-radius: 7px; background: rgba(255,255,255,.025); transition: transform .25s ease,border-color .25s ease,background .25s ease; }
        .skill-card:hover { transform: translateY(-7px); border-color: rgba(255,255,255,.24); background: rgba(255,255,255,.055); }
        .skill-icon { display: grid; place-items: center; width: 39px; height: 39px; border-radius: 50%; font-size: 16px; font-weight: 700; }
        .skill-card span:last-child { display: flex; flex-direction: column; gap: 3px; color: var(--text); font-size: 12px; font-weight: 700; }
        .skill-card small { color: var(--soft); font: 9px 'DM Mono', monospace; font-weight: 400; text-transform: uppercase; }
        .skill-card.pink .skill-icon { color: var(--pink-light); background: rgba(243,109,165,.12); }
        .skill-card.purple .skill-icon { color: var(--purple); background: rgba(169,123,255,.12); }
        .skill-card.blue .skill-icon { color: var(--blue); background: rgba(115,184,255,.12); }
        .skill-card.green .skill-icon { color: var(--green); background: rgba(128,213,171,.12); }
        .projects-section, .certificates-section { background: #0c0911; }
        .projects-heading { display: flex; align-items: end; justify-content: space-between; }
        .heading-note { padding-bottom: 8px; color: var(--soft); font-size: 12px; line-height: 1.7; text-align: right; }
        .projects-list { margin-top: 70px; }
        .project-card { display: grid; grid-template-columns: 60px 80px 1fr 40px; align-items: center; gap: 26px; padding: 31px 0; border-top: 1px solid var(--line); transition: padding .3s ease; }
        .project-card:last-child { border-bottom: 1px solid var(--line); }
        .project-card:hover { padding-right: 15px; padding-left: 15px; border-color: rgba(243,109,165,.35); background: linear-gradient(90deg,rgba(243,109,165,.03),transparent); }
        .project-number { color: var(--soft); font: 11px 'DM Mono', monospace; }
        .project-icon { display: grid; place-items: center; width: 54px; height: 54px; border: 1px solid rgba(169,123,255,.3); border-radius: 50%; color: var(--purple); background: rgba(169,123,255,.08); font-size: 28px; }
        .project-info { padding-left: 5px; }
        .project-tag, .project-status { display: inline-block; color: var(--pink-light); font: 9px 'DM Mono', monospace; letter-spacing: .08em; text-transform: uppercase; }
        .project-status { margin-left: 12px; color: var(--soft); }
        .project-info h3 { margin-top: 10px; font-size: 24px; letter-spacing: -.05em; }
        .project-info p { max-width: 530px; margin-top: 9px; color: var(--muted); font-size: 13px; line-height: 1.7; }
        .project-arrow { color: var(--soft); font-size: 22px; transition: color .25s ease,transform .25s ease; }
        .project-card:hover .project-arrow { color: var(--pink-light); transform: translate(4px,-4px); }
        .education-section { background: radial-gradient(circle at 5% 50%,rgba(108,67,186,.1),transparent 26rem); }
        .education-icon { display: grid; place-items: center; width: 62px; height: 62px; margin-top: 56px; border: 1px solid rgba(243,109,165,.3); border-radius: 50%; color: var(--pink-light); background: rgba(243,109,165,.07); font-size: 30px; }
        .timeline { padding-top: 18px; }
        .timeline-item { display: grid; grid-template-columns: 110px 30px 1fr; min-height: 136px; }
        .timeline-year { padding-top: 3px; color: var(--soft); font: 10px 'DM Mono', monospace; }
        .timeline-line { position: relative; display: flex; justify-content: center; }
        .timeline-line::before { content: ''; width: 1px; height: 100%; background: var(--line); }
        .timeline-line span { position: absolute; top: 4px; width: 9px; height: 9px; border: 2px solid var(--bg); border-radius: 50%; background: var(--pink); box-shadow: 0 0 0 1px var(--pink); }
        .timeline-content { padding: 0 0 35px 28px; }
        .timeline-content h3 { font-size: 16px; letter-spacing: -.03em; }
        .timeline-content p { max-width: 430px; margin-top: 8px; color: var(--muted); font-size: 12px; line-height: 1.6; }
        .timeline-content strong { display: inline-block; margin-top: 12px; color: var(--pink-light); font: 10px 'DM Mono', monospace; text-transform: uppercase; }
        .certificate-list { padding-top: 11px; }
        .certificate-row { display: grid; grid-template-columns: 40px 1fr auto 20px; align-items: center; gap: 17px; min-height: 67px; border-bottom: 1px solid var(--line); color: var(--text); font-size: 13px; }
        .certificate-row:first-child { border-top: 1px solid var(--line); }
        .certificate-index { color: var(--pink-light); font: 10px 'DM Mono', monospace; }
        .certificate-provider { color: var(--soft); font: 9px 'DM Mono', monospace; text-transform: uppercase; }
        .certificate-check { color: var(--green); font-size: 16px; }
        .interests-section { padding: 124px 0; background: linear-gradient(135deg,rgba(112,40,95,.18),transparent 46%),#100a17; }
        .interests-inner { display: grid; grid-template-columns: 1fr 1fr; align-items: center; gap: 100px; }
        .interest-cloud { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 12px; }
        .interest-cloud span { padding: 13px 17px; border: 1px solid rgba(255,255,255,.15); border-radius: 100px; color: var(--muted); font-size: 11px; transition: border-color .25s ease,color .25s ease,transform .25s ease; }
        .interest-cloud span:nth-child(2), .interest-cloud span:nth-child(5) { border-color: rgba(243,109,165,.45); color: var(--pink-light); }
        .interest-cloud span:hover { transform: translateY(-3px); border-color: var(--pink); color: var(--text); }
        .contact-section { position: relative; overflow: hidden; padding: 145px 0 126px; background: #0a070e; text-align: center; }
        .contact-orb { position: absolute; top: -280px; left: 50%; width: 700px; height: 700px; transform: translateX(-50%); border-radius: 50%; background: radial-gradient(circle,rgba(171,70,173,.25),transparent 65%); pointer-events: none; }
        .contact-inner { position: relative; z-index: 1; }
        .contact-inner h2 { margin: 23px auto 0; font-size: clamp(3.4rem,7vw,6.6rem); line-height: .99; letter-spacing: -.08em; }
        .contact-inner > p { max-width: 480px; margin: 30px auto 0; color: var(--muted); font-size: 14px; line-height: 1.8; }
        .contact-actions { display: flex; align-items: center; justify-content: center; gap: 24px; margin-top: 37px; }
        .resume-button { display: inline-flex; align-items: center; gap: 10px; color: var(--muted); font-size: 12px; transition: color .25s ease; }
        .resume-button:hover { color: var(--text); }
        .resume-button-icon { color: var(--pink-light); font-size: 18px; }
        .social-links { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 25px; margin-top: 75px; padding-top: 23px; border-top: 1px solid var(--line); }
        .social-links a { display: inline-flex; align-items: center; gap: 8px; color: var(--soft); font-size: 11px; transition: color .25s ease; }
        .social-links a:hover { color: var(--pink-light); }
        .social-icon { color: var(--pink-light); font-size: 16px; }
        .site-footer { border-top: 1px solid var(--line); }
        .footer-inner { display: flex; align-items: center; justify-content: space-between; min-height: 74px; color: var(--soft); font: 10px 'DM Mono', monospace; }
        .footer-inner span:nth-child(2) { display: flex; align-items: center; gap: 5px; }
        .footer-heart { color: var(--pink); }
        .footer-inner button { display: inline-flex; align-items: center; gap: 5px; color: var(--muted); background: transparent; font: inherit; }
        .footer-inner button:hover { color: var(--pink-light); }
        .reveal { opacity: 0; transform: translateY(24px); transition: opacity .85s cubic-bezier(.22,1,.36,1),transform .85s cubic-bezier(.22,1,.36,1); }
        .reveal.is-visible { opacity: 1; transform: translateY(0); }
        @keyframes float { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
        @keyframes bounce { 0%,100% { transform: translateY(0); } 50% { transform: translateY(5px); } }
        @media (prefers-reduced-motion: reduce) { *,*::before,*::after { scroll-behavior: auto !important; animation-duration: .01ms !important; transition-duration: .01ms !important; } .reveal { opacity: 1; transform: none; } }
        @media (max-width: 900px) {
            .container { width: min(100% - 40px,680px); }
            .desktop-nav { gap: 17px; }
            .hero-grid { grid-template-columns: 1fr; gap: 35px; }
            .hero-section { min-height: auto; padding: 155px 0 120px; }
            .hero-copy { text-align: center; }
            .eyebrow, .hero-actions, .hero-meta { justify-content: center; }
            .hero-intro { margin-right: auto; margin-left: auto; }
            .hero-visual { min-height: 450px; max-width: 470px; width: 100%; margin: 0 auto; }
            .scroll-cue { display: none; }
            .skills-grid { grid-template-columns: repeat(3,1fr); }
            .about-grid, .education-grid, .certificates-grid { gap: 55px; }
            .interests-inner { gap: 50px; }
        }
        @media (max-width: 620px) {
            .container { width: calc(100% - 40px); }
            .header-inner { height: 76px; }
            .brand-name { font-size: 13px; }
            .menu-toggle { display: block; }
            .desktop-nav { position: absolute; top: 70px; right: 20px; left: 20px; display: none; flex-direction: column; align-items: stretch; gap: 0; padding: 10px; border: 1px solid var(--line); border-radius: 8px; background: rgba(17,13,23,.96); box-shadow: 0 20px 40px rgba(0,0,0,.3); backdrop-filter: blur(15px); }
            .desktop-nav.mobile-nav-open { display: flex; }
            .desktop-nav button, .nav-cta { padding: 14px; text-align: left; }
            .nav-cta { justify-content: space-between; margin-top: 5px; }
            .hero-section { padding-top: 140px; }
            h1 { font-size: clamp(3.1rem,15vw,5.4rem); }
            .hero-intro { font-size: 14px; }
            .hero-actions { flex-direction: column; gap: 18px; }
            .hero-meta { flex-direction: column; gap: 10px; margin-top: 42px; }
            .meta-divider { display: none; }
            .hero-visual { min-height: 390px; }
            .portrait-card { top: 30px; width: 260px; }
            .portrait-glow { width: 320px; height: 320px; top: 10px; }
            .floating-card-top { top: 72px; right: -2px; }
            .floating-card-bottom { bottom: 45px; left: -2px; }
            .visual-label { bottom: 8px; }
            .section { padding: 88px 0; }
            .section-heading h2 { font-size: 2.8rem; }
            .about-grid, .education-grid, .certificates-grid, .interests-inner { grid-template-columns: 1fr; gap: 36px; }
            .about-content { padding-top: 0; }
            .about-content .lead-copy { font-size: 18px; }
            .about-facts { justify-content: space-between; gap: 15px; margin-top: 42px; }
            .about-facts strong { font-size: 24px; }
            .skills-grid { grid-template-columns: repeat(2,1fr); gap: 9px; margin-top: 45px; }
            .skill-card { min-height: 125px; padding: 15px; gap: 20px; }
            .projects-heading { display: block; }
            .heading-note { margin-top: 21px; text-align: left; }
            .projects-list { margin-top: 43px; }
            .project-card { grid-template-columns: 34px 55px 1fr 24px; gap: 12px; padding: 24px 0; }
            .project-card:hover { padding-right: 0; padding-left: 0; }
            .project-icon { width: 45px; height: 45px; }
            .project-info h3 { font-size: 17px; }
            .project-info p { font-size: 11px; }
            .project-status { display: block; margin: 7px 0 0; }
            .education-icon { margin-top: 31px; }
            .timeline { padding-top: 12px; }
            .timeline-item { grid-template-columns: 82px 20px 1fr; }
            .timeline-content { padding-left: 15px; }
            .timeline-content h3 { font-size: 14px; }
            .timeline-content p { font-size: 11px; }
            .certificate-row { grid-template-columns: 29px 1fr 16px; gap: 9px; font-size: 11px; }
            .certificate-provider { display: none; }
            .interests-section { padding: 88px 0; }
            .interest-cloud { justify-content: flex-start; }
            .contact-section { padding: 100px 0 90px; }
            .contact-inner h2 { font-size: 3.65rem; }
            .contact-actions { flex-direction: column; gap: 20px; }
            .social-links { flex-direction: column; gap: 17px; margin-top: 55px; }
            .footer-inner { flex-direction: column; justify-content: center; gap: 12px; padding: 20px 0; }
        }
    </style>
</head>
<body>
    <div class="site-shell">
        <div class="scroll-progress" id="scrollProgress"></div>
        <header class="site-header">
            <div class="container header-inner">
                <button class="brand" data-scroll="home" aria-label="Go to top"><span class="brand-mark">GC</span><span class="brand-name">Geeta Chine</span></button>
                <nav class="desktop-nav" id="mainNav" aria-label="Main navigation">
                    <button data-scroll="about">About</button>
                    <button data-scroll="skills">Skills</button>
                    <button data-scroll="projects">Projects</button>
                    <button data-scroll="contact">Contact</button>
                    <a class="nav-cta" href="#contact">Let's connect <span>↗</span></a>
                </nav>
                <button class="menu-toggle" id="menuToggle" aria-label="Open menu" aria-expanded="false">☰</button>
            </div>
        </header>

        <main>
            <section class="hero-section" id="home">
                <div class="hero-orb hero-orb-one"></div><div class="hero-orb hero-orb-two"></div>
                <div class="container hero-grid">
                    <div class="hero-copy reveal is-visible">
                        <div class="eyebrow"><span class="eyebrow-dot"></span> Available for internship opportunities</div>
                        <h1>Turning data into <span class="gradient-text">insights</span> and ideas into <span class="gradient-text">innovation.</span></h1>
                        <p class="hero-intro">Hi, I’m Geeta — a curious AI & Data Science student who enjoys finding meaning in data and building solutions that make a difference.</p>
                        <div class="hero-actions"><button class="primary-button" data-scroll="projects">Explore my work <span>↗</span></button><a class="text-button" href="#contact">Get in touch <span>›</span></a></div>
                        <div class="hero-meta"><span><span class="status-dot"></span> B.Tech AI & DS</span><span class="meta-divider"></span><span>Based in Nashik, India</span></div>
                    </div>
                    <div class="hero-visual reveal is-visible">
                        <div class="portrait-glow"></div>
                        <div class="portrait-card"><img class="portrait-image" src="/geeta_cha_phooto.jpeg" alt="Geeta Chine"><div class="portrait-lines"></div><div class="portrait-caption"><span>AI & DS</span><span>2026</span></div></div>
                        <div class="floating-card floating-card-top"><span class="floating-card-icon">▥</span><span>Data curious</span></div>
                        <div class="floating-card floating-card-bottom"><span class="mini-check">✓</span><span>Always learning</span></div>
                        <div class="visual-label">01 / profile</div>
                    </div>
                </div>
                <button class="scroll-cue" data-scroll="about"><span>Scroll to explore</span><span>↓</span></button>
            </section>

            <section class="section about-section" id="about"><div class="container about-grid"><div class="section-heading reveal"><span class="section-kicker">01 — About me</span><h2>Curiosity is the <em>starting point</em> of everything I do.</h2></div><div class="about-content reveal"><p class="lead-copy">I’m a third-year B.Tech student specializing in Artificial Intelligence & Data Science at Matoshri College of Engineering and Research Centre, Nashik.</p><p>I’m interested in the space where analytical thinking meets creativity — using programming, data and emerging AI tools to understand problems deeply and build practical solutions.</p><div class="about-facts"><div><strong>9.50</strong><span>Current CGPA</span></div><div><strong>03+</strong><span>Project ideas</span></div><div><strong>∞</strong><span>Questions to ask</span></div></div></div></div></section>

            <section class="section skills-section" id="skills"><div class="container"><div class="section-heading centered reveal"><span class="section-kicker">02 — Toolkit</span><h2>Skills I’m building, <em>one layer at a time.</em></h2><p>From writing my first line of code to making sense of complex datasets, I’m constantly expanding my toolkit.</p></div><div class="skills-grid">
                <?php foreach ($skills as $skill): ?><div class="skill-card <?= htmlspecialchars($skill['tone']) ?> reveal"><span class="skill-icon"><?= htmlspecialchars($skill['icon']) ?></span><span><?= htmlspecialchars($skill['name']) ?><?php if (!empty($skill['note'])): ?><small><?= htmlspecialchars($skill['note']) ?></small><?php endif; ?></span></div><?php endforeach; ?>
            </div></div></section>

            <section class="section projects-section" id="projects"><div class="container"><div class="section-heading projects-heading reveal"><div><span class="section-kicker">03 — Selected work</span><h2>Ideas turned into <em>action.</em></h2></div><span class="heading-note">A selection of things I’ve<br>been exploring and building.</span></div><div class="projects-list">
                <?php foreach ($projects as $project): ?><article class="project-card reveal"><div class="project-number"><?= htmlspecialchars($project['number']) ?></div><div class="project-icon"><?= htmlspecialchars($project['icon']) ?></div><div class="project-info"><span class="project-tag"><?= htmlspecialchars($project['tag']) ?></span><h3><?= htmlspecialchars($project['title']) ?></h3><p><?= htmlspecialchars($project['description']) ?></p><?php if (!empty($project['status'])): ?><span class="project-status"><?= htmlspecialchars($project['status']) ?></span><?php endif; ?></div><div class="project-arrow">↗</div></article><?php endforeach; ?>
            </div></div></section>

            <section class="section education-section" id="education"><div class="container education-grid"><div class="section-heading reveal"><span class="section-kicker">04 — Education</span><h2>The foundation<br>for <em>what’s next.</em></h2><div class="education-icon">⌑</div></div><div class="timeline reveal">
                <?php foreach ($education as $item): ?><div class="timeline-item"><span class="timeline-year"><?= htmlspecialchars($item['year']) ?></span><div class="timeline-line"><span></span></div><div class="timeline-content"><h3><?= htmlspecialchars($item['title']) ?></h3><p><?= htmlspecialchars($item['school']) ?></p><strong><?= htmlspecialchars($item['result']) ?></strong></div></div><?php endforeach; ?>
            </div></div></section>

            <section class="section certificates-section"><div class="container certificates-grid"><div class="section-heading reveal"><span class="section-kicker">05 — Milestones</span><h2>Learning never<br><em>goes out of style.</em></h2></div><div class="certificate-list reveal">
                <?php foreach ($certificates as $index => $certificate): ?><div class="certificate-row"><span class="certificate-index">0<?= $index + 1 ?></span><span><?= htmlspecialchars($certificate['name']) ?></span><span class="certificate-provider"><?= htmlspecialchars($certificate['provider']) ?></span><span class="certificate-check">✓</span></div><?php endforeach; ?>
            </div></div></section>

            <section class="section interests-section"><div class="container interests-inner reveal"><div><span class="section-kicker">06 — Beyond the screen</span><h2>Powered by <em>curiosity</em>,<br>grounded in <em>creativity.</em></h2></div><div class="interest-cloud"><span>Problem Solving</span><span>Creativity</span><span>Logical Thinking</span><span>Dancing</span><span>Exploring Technology</span></div></div></section>

            <section class="contact-section" id="contact"><div class="contact-orb"></div><div class="container contact-inner reveal"><span class="section-kicker">07 — Let’s connect</span><h2>Have an idea?<br><em>Let’s talk about it.</em></h2><p>I’m always open to learning, collaborating and connecting with people who are building something meaningful.</p><div class="contact-actions"><a class="primary-button" href="mailto:gitachine127@gmail.com">Say hello <span>✉</span></a><a class="resume-button" href="#contact" onclick="return false;">Download resume <span class="resume-button-icon">↓</span></a></div><div class="social-links"><a href="mailto:gitachine127@gmail.com"><span class="social-icon">✉</span> gitachine127@gmail.com</a><a href="https://github.com/gitachine5115" target="_blank" rel="noreferrer"><span class="social-icon">◉</span> GitHub <span>↗</span></a><a href="https://www.linkedin.com/in/geeta-chine-857817375/" target="_blank" rel="noreferrer"><span class="social-icon">in</span> LinkedIn <span>↗</span></a></div></div></section>
        </main>

        <footer class="site-footer"><div class="container footer-inner"><span>© 2026 Geeta Chine</span><span>Built with curiosity <span class="footer-heart">♥</span></span><button data-scroll="home">Back to top ↗</button></div></footer>
    </div>
    <script>
        const progress = document.getElementById('scrollProgress');
        const menuToggle = document.getElementById('menuToggle');
        const mainNav = document.getElementById('mainNav');
        const updateProgress = () => {
            const scrollable = document.documentElement.scrollHeight - window.innerHeight;
            progress.style.width = `${scrollable > 0 ? (window.scrollY / scrollable) * 100 : 0}%`;
        };
        window.addEventListener('scroll', updateProgress, { passive: true });
        updateProgress();

        document.querySelectorAll('[data-scroll]').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                const target = document.getElementById(trigger.dataset.scroll);
                if (target) target.scrollIntoView({ behavior: 'smooth' });
                mainNav.classList.remove('mobile-nav-open');
                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.textContent = '☰';
            });
        });

        menuToggle.addEventListener('click', () => {
            const open = mainNav.classList.toggle('mobile-nav-open');
            menuToggle.setAttribute('aria-expanded', String(open));
            menuToggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
            menuToggle.textContent = open ? '×' : '☰';
        });

        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) entry.target.classList.add('is-visible');
            });
        }, { threshold: 0.1 });
        document.querySelectorAll('.reveal').forEach((element) => revealObserver.observe(element));
    </script>
</body>
</html>
