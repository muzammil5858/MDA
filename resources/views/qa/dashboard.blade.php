<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">

    <style>
        /* =====================================================
           1. TOKENS
        ===================================================== */
        :root { color-scheme: light; }
        body { background: linear-gradient(180deg, #D5E9EA 0, #EEF2F5 420px) no-repeat, #EEF2F5; }

        .dash {
            --ink: #10222F;
            --ink-soft: #4B5F6E;
            --ink-mute: #7A8B98;
            --canvas: #EEF2F5;
            --surface: #FFFFFF;
            --surface-alt: #F6F9FB;
            --line: #DCE4EA;
            --line-soft: #EAF0F4;

            --teal: #0F766E;
            --teal-deep: #0A4F4A;
            --teal-wash: #E1F2F0;
            --indigo: #4C5BD4;
            --indigo-wash: #E9ECFB;
            --amber: #E8A317;
            --amber-deep: #8A5A00;
            --amber-wash: #FDF3DC;
            --rose: #D9476A;
            --rose-wash: #FBE9EE;
            --slate: #52667A;
            --slate-wash: #E8EDF1;
            --green: #2F8F5B;
            --green-wash: #E3F4EA;

            --radius-lg: 18px;
            --radius-md: 12px;
            --radius-sm: 9px;
            --shadow: 0 1px 2px rgba(16, 34, 47, .05), 0 8px 24px rgba(16, 34, 47, .05);

            width: 100%;
            max-width: 1560px;
            margin: 0 auto;
            padding: clamp(.75rem, 2vw, 1.5rem) clamp(.75rem, 2vw, 1.5rem) 3rem;
            color: var(--ink);
            font-family: 'Manrope', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            font-size: .95rem;
            line-height: 1.5;
            font-variant-numeric: tabular-nums;
        }
        .dash *, .dash *::before, .dash *::after { box-sizing: border-box; }
        .dash [hidden] { display: none !important; }
        .dash :is(button, a, input, select):focus-visible {
            outline: 2px solid var(--teal);
            outline-offset: 2px;
        }
        .dash h1, .dash h2, .dash h3, .dash h4, .dash p { margin: 0; }
        .dash button { font-family: inherit; }

        /* =====================================================
           2. HERO + TABS
        ===================================================== */
        .hero {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1.25rem 2rem;
            padding: clamp(1.25rem, 3vw, 2rem);
            border-radius: var(--radius-lg);
            color: #fff;
            background-color: var(--teal-deep);
            background-image:
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 600 200' preserveAspectRatio='xMidYMid slice'%3E%3Cg fill='none' stroke='white' stroke-opacity='.18' stroke-width='1.2'%3E%3Cpath d='M-20 180 C70 120 150 220 250 160 S430 90 620 140'/%3E%3Cpath d='M-20 150 C80 90 160 190 260 130 S440 60 620 110'/%3E%3Cpath d='M-20 120 C90 60 170 160 270 100 S450 30 620 80'/%3E%3Cpath d='M-20 90 C100 30 180 130 280 70 S460 0 620 50'/%3E%3Cpath d='M-20 60 C110 0 190 100 290 40 S470 -30 620 20'/%3E%3C/g%3E%3C/svg%3E"),
                radial-gradient(circle at 92% 0%, rgba(232, 163, 23, .42), transparent 42%),
                linear-gradient(120deg, #0A4F4A 0%, #0F766E 48%, #3541B8 100%);
            background-size: cover;
            background-position: center;
        }
        .hero { box-shadow: 0 18px 40px -18px rgba(10, 79, 74, .65); }
        .hero__title { font-size: clamp(1.35rem, 1rem + 1.6vw, 2.1rem); font-weight: 800; line-height: 1.15; letter-spacing: -.01em; }
        .hero__sub { margin-top: .4rem; color: rgba(255, 255, 255, .72); font-size: .92rem; max-width: 52ch; }
        .hero__date { margin-top: .9rem; font-size: .82rem; font-weight: 600; color: rgba(255, 255, 255, .85); }

        .tabs {
            display: inline-flex;
            padding: .25rem;
            gap: .25rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, .12);
        }
        .tabs__btn {
            border: 0;
            border-radius: 999px;
            padding: .55rem 1.3rem;
            background: transparent;
            color: rgba(255, 255, 255, .82);
            font-weight: 700;
            font-size: .9rem;
            cursor: pointer;
            transition: background .15s, color .15s;
        }
        .tabs__btn:hover { background: rgba(255, 255, 255, .12); }
        .tabs__btn[aria-selected="true"] { background: #fff; color: var(--teal-deep); }
        .tabs__btn:disabled { opacity: .5; cursor: not-allowed; }

        /* =====================================================
           3. KPI CARDS (gradient tiles, one colour per topic)
        ===================================================== */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 190px), 1fr));
            gap: .65rem;
            margin: .75rem 0;
        }
        /* Scanning tab: sirf 2 cards, hamesha aik hi row mein, chhote size ke */
        .kpi-grid--pair { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .kpi {
            --g1: #0A5F58;
            --g2: #25AFA0;
            position: relative;
            display: flex;
            flex-direction: column;
            gap: .2rem;
            padding: .75rem .9rem;
            overflow: hidden;
            border-radius: var(--radius-md);
            color: #fff;
            background: linear-gradient(135deg, var(--g1), var(--g2));
            box-shadow: 0 10px 20px -12px var(--g1);
            transition: transform .18s, box-shadow .18s;
        }
        .kpi:hover { transform: translateY(-2px); box-shadow: 0 14px 24px -12px var(--g1); }
        .kpi::before, .kpi::after { content: ''; position: absolute; border-radius: 50%; background: rgba(255, 255, 255, .10); pointer-events: none; }
        .kpi::before { top: -36px; right: -30px; width: 110px; height: 110px; }
        .kpi::after  { bottom: -50px; right: 36px; width: 80px; height: 80px; background: rgba(255, 255, 255, .06); }
        .kpi > * { position: relative; z-index: 1; }
        .kpi--teal   { --g1: #0A5F58; --g2: #25AFA0; }
        .kpi--indigo { --g1: #3541B8; --g2: #6F7DFF; }
        .kpi--amber  { --g1: #9A5B00; --g2: #D68C0A; }
        .kpi--slate  { --g1: #25384B; --g2: #58758F; }

        .kpi__head { display: flex; align-items: center; gap: .5rem; }
        .kpi__icon { display: inline-grid; place-items: center; width: 26px; height: 26px; border-radius: 8px; background: rgba(255, 255, 255, .2); color: #fff; font-size: .8rem; }
        .kpi__title { font-size: .78rem; font-weight: 700; color: rgba(255, 255, 255, .9); }
        .kpi__value { margin-top: .1rem; font-size: clamp(1.3rem, 1.1rem + .6vw, 1.7rem); font-weight: 800; line-height: 1.05; letter-spacing: -.02em; }
        .kpi__caption { font-size: .7rem; color: rgba(255, 255, 255, .8); }

        .meter { height: 5px; margin-top: .3rem; border-radius: 999px; background: rgba(255, 255, 255, .25); overflow: hidden; }
        .meter__bar { height: 100%; width: 0; border-radius: inherit; background: #fff; }

        .kpi__stats { display: flex; flex-wrap: wrap; gap: .3rem; margin-top: .35rem; }
        .kpi__stat {
            display: inline-flex;
            align-items: baseline;
            gap: .3rem;
            padding: .15rem .5rem;
            border: 1px solid rgba(255, 255, 255, .3);
            border-radius: 999px;
            background: rgba(255, 255, 255, .15);
            color: #fff;
            font-size: .66rem;
            font-weight: 600;
        }
        .kpi__stat b { font-size: .72rem; font-weight: 800; }
        button.kpi__stat { cursor: pointer; transition: background .15s; }
        button.kpi__stat:hover { background: rgba(255, 255, 255, .28); }
        button.kpi__stat.is-active { background: #fff; color: var(--g1); }

        .kpi__actions { display: flex; flex-wrap: wrap; gap: .3rem; margin-top: auto; padding-top: .45rem; }
        .kpi__link {
            display: inline-flex;
            align-items: center;
            gap: .25rem;
            padding: .25rem .6rem;
            border: 0;
            border-radius: 999px;
            background: #fff;
            color: var(--g1);
            font-size: .7rem;
            font-weight: 800;
            cursor: pointer;
            transition: transform .15s;
        }
        .kpi__link:hover { transform: translateX(2px); }

        /* =====================================================
           4. PANELS (generic card, header, body)
        ===================================================== */
        .panel, .chart-card {
            margin-bottom: 1rem;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        .panel { animation: panel-in .18s ease-out; }
        @keyframes panel-in { from { opacity: 0; transform: translateY(6px); } }

        .panel__head, .chart-card__head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: .75rem 1.25rem;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--line-soft);
            background: linear-gradient(180deg, #F4FAFA, #fff);
        }
        .panel__title, .chart-card__title { display: flex; align-items: center; gap: .65rem; font-size: 1.05rem; font-weight: 800; }
        .title-row { display: flex; align-items: center; gap: .65rem; }
        .title-icon {
            display: inline-grid;
            flex: 0 0 34px;
            place-items: center;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--teal-deep), #25AFA0);
            color: #fff;
            font-size: 1rem;
        }
        .title-icon--indigo { background: linear-gradient(135deg, #3541B8, #6F7DFF); }
        .title-icon--amber  { background: linear-gradient(135deg, #9A5B00, #D68C0A); }
        .title-icon--rose   { background: linear-gradient(135deg, #B02E52, #EE6A8B); }
        .panel__sub { margin-top: .1rem; font-size: .82rem; color: var(--ink-mute); }
        .panel__body { padding: 1.1rem 1.25rem 1.3rem; }
        .panel__tools { display: flex; flex-wrap: wrap; align-items: center; gap: .6rem; }
        .section-label { margin: 2.25rem 0 .9rem; font-size: .9rem; font-weight: 800; color: var(--ink); }
        .section-label small { font-weight: 500; color: var(--ink-mute); }

        .headline-stats { display: flex; flex-wrap: wrap; gap: 1.25rem 1.75rem; }
        .headline-stats div { text-align: right; }
        .headline-stats strong { display: block; font-size: 1.35rem; font-weight: 800; color: var(--teal); line-height: 1.1; }
        .headline-stats span { font-size: .75rem; color: var(--ink-mute); font-weight: 600; }

        .state-msg { padding: 1.6rem 1rem; text-align: center; color: var(--ink-mute); }
        .state-msg--error, .field-error { color: var(--rose); }
        .field-error { min-height: 0; font-size: .82rem; font-weight: 600; flex-basis: 100%; }
        .field-error:empty { display: none; }
        .note { margin-top: .75rem; font-size: .8rem; color: var(--ink-mute); }

        /* =====================================================
           5. FORM CONTROLS + BUTTONS
        ===================================================== */
        .ui-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .4rem;
            height: 38px;
            padding: 0 .95rem;
            border: 1px solid var(--line);
            border-radius: var(--radius-sm);
            background: var(--surface);
            color: var(--ink);
            font-size: .85rem;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            transition: border-color .15s, background .15s;
        }
        .ui-btn:hover { border-color: var(--teal); color: var(--teal); }
        .ui-btn--solid { background: linear-gradient(135deg, var(--teal-deep), #25AFA0); border-color: var(--teal-deep); color: #fff; }
        .ui-btn--solid:hover { background: var(--teal-deep); border-color: var(--teal-deep); color: #fff; }
        .ui-btn--sm { height: 32px; padding: 0 .7rem; font-size: .8rem; }
        .ui-btn:disabled { opacity: .55; cursor: not-allowed; }

        .ui-input, .ui-select {
            height: 38px;
            padding: 0 .75rem;
            border: 1px solid var(--line);
            border-radius: var(--radius-sm);
            background: var(--surface);
            color: var(--ink);
            font: inherit;
            font-size: .88rem;
        }
        .ui-input:focus, .ui-select:focus { border-color: var(--teal); outline: 2px solid var(--teal-wash); }

        /* Date range filter (shared by every panel) */
        .filters { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: .75rem 1.25rem; }
        .segmented { display: inline-flex; flex-wrap: wrap; gap: .25rem; padding: .25rem; border-radius: var(--radius-md); background: var(--slate-wash); }
        .segmented__btn {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .45rem .8rem;
            border: 0;
            border-radius: var(--radius-sm);
            background: transparent;
            color: var(--ink-soft);
            font-size: .82rem;
            font-weight: 700;
            cursor: pointer;
        }
        .segmented__btn:hover { color: var(--ink); background: rgba(255, 255, 255, .6); }
        .segmented__btn.is-active { background: linear-gradient(135deg, var(--teal-deep), #25AFA0); color: #fff; box-shadow: 0 6px 14px -6px var(--teal); }
        .segmented__count { padding: 0 .4rem; border-radius: 999px; background: rgba(16, 34, 47, .08); font-size: .72rem; }
        .segmented__count:empty { display: none; }
        .segmented__btn.is-active .segmented__count { background: rgba(255, 255, 255, .25); }

        .filters__dates { display: flex; flex-wrap: wrap; gap: .6rem; }
        .filters__dates label { display: grid; gap: .25rem; font-size: .75rem; font-weight: 700; color: var(--ink-soft); }
        .filters__dates .ui-input { min-width: 150px; }

        .toolbar { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: .75rem 1rem; margin-bottom: .9rem; }
        .toolbar__group { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; }
        .toolbar__search { flex: 1 1 280px; }
        .toolbar__search .ui-input { flex: 1; min-width: 0; max-width: 340px; }
        .toolbar__info { font-size: .85rem; color: var(--ink-mute); }

        /* =====================================================
           6. TABLES + PAGER
        ===================================================== */
        .table-wrap {
            overflow-x: auto;
            border: 1px solid var(--line);
            border-radius: var(--radius-md);
            -webkit-overflow-scrolling: touch;
        }
        .table { width: 100%; min-width: 560px; border-collapse: collapse; font-size: .88rem; }
        .table--md { min-width: 740px; }
        .table--lg { min-width: 920px; }
        .table th {
            padding: .7rem .9rem;
            background: var(--teal-wash);
            border-bottom: 1px solid #C5E3DF;
            color: var(--teal-deep);
            font-size: .76rem;
            font-weight: 800;
            text-align: center;
            white-space: nowrap;
        }
        .table td { padding: .65rem .9rem; border-bottom: 1px solid var(--line-soft); text-align: center; vertical-align: middle; }
        .table tbody tr:last-child td { border-bottom: 0; }
        .table tbody tr:hover td { background: var(--surface-alt); }
        .table .text-start { text-align: left; }
        .table a:not(.ui-btn) { color: var(--teal); font-weight: 700; text-decoration: none; }
        .table a:not(.ui-btn):hover { text-decoration: underline; }

        .row-toggle { cursor: pointer; }
        .row-toggle td { font-weight: 700; }
        .row-toggle.is-empty td, .row-child.is-empty td { color: var(--ink-mute); font-weight: 500; }
        .row-child td { background: var(--surface-alt); }
        .row-child td:first-child { padding-left: 2rem; }
        .row-arrow { display: inline-block; margin-left: .45rem; font-size: .7rem; color: var(--ink-mute); transition: transform .15s; }
        .row-toggle.is-open .row-arrow { transform: rotate(90deg); }

        .badge { display: inline-block; min-width: 2.6rem; padding: .2rem .65rem; border-radius: 999px; font-weight: 800; font-size: .82rem; }
        .badge--teal   { background: var(--teal-wash); color: var(--teal-deep); }
        .badge--info   { background: var(--indigo-wash); color: var(--indigo); }
        .badge--ok     { background: var(--green-wash); color: var(--green); }
        .badge--bad    { background: var(--rose-wash); color: var(--rose); }
        button.badge   { border: 0; cursor: pointer; }
        button.badge:hover { filter: brightness(.95); }

        .person { display: flex; align-items: center; gap: .65rem; }
        .avatar { display: inline-grid; place-items: center; flex: 0 0 34px; width: 34px; height: 34px; border-radius: 10px; background: var(--teal-wash); color: var(--teal-deep); font-size: .78rem; font-weight: 800; }

        .pager { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: .3rem; margin-top: .85rem; }
        .pager:empty { display: none; }
        .pager__btn {
            min-width: 34px;
            height: 34px;
            padding: 0 .55rem;
            border: 1px solid var(--line);
            border-radius: var(--radius-sm);
            background: var(--surface);
            color: var(--ink-soft);
            font-size: .82rem;
            font-weight: 700;
            cursor: pointer;
        }
        .pager__btn:hover:not(:disabled) { border-color: var(--teal); color: var(--teal); }
        .pager__btn[aria-current="page"] { background: linear-gradient(135deg, var(--teal-deep), #25AFA0); border-color: var(--teal); color: #fff; }
        .pager__btn:disabled { opacity: .45; cursor: default; }

        .chips { display: flex; flex-wrap: wrap; gap: .6rem; }
        .chip-tile { padding: .7rem 1.1rem; border: 1px solid var(--line); border-radius: var(--radius-md); background: var(--surface-alt); font-weight: 700; }

        .path-bar { display: flex; flex-wrap: wrap; align-items: center; gap: .6rem; margin: 1rem 0 .75rem; padding: .55rem .75rem; border: 1px solid var(--line); border-radius: var(--radius-md); background: var(--surface-alt); font-size: .85rem; }
        .path-bar__summary { margin-left: auto; color: var(--ink-mute); font-size: .8rem; }
        .link-btn { padding: 0; border: 0; background: none; color: var(--teal); font-weight: 700; cursor: pointer; }
        .link-btn:hover { text-decoration: underline; }

        .date-group + .date-group { margin-top: 1.1rem; }
        .date-group__head { display: flex; align-items: center; justify-content: space-between; gap: .75rem; margin-bottom: .5rem; padding: .55rem .9rem; border-radius: var(--radius-sm); background: var(--indigo-wash); color: var(--indigo); font-weight: 800; }
        .date-group__toggle { border: 0; border-radius: 8px; padding: .2rem .6rem; background: rgba(76, 91, 212, .12); color: var(--indigo); cursor: pointer; }

        /* =====================================================
           7. CHARTS
        ===================================================== */
                .chart-card__body { padding: 1rem 1.25rem 1.25rem; }
        .chart-card--wide { margin-top: 0; }

        .chart-row { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem; margin-bottom: 1rem; }
        .chart-row > .chart-card { margin-bottom: 0; }

        .chart-box { position: relative; width: 100%; height: clamp(250px, 55vw, 330px); }
        .chart-scroll { width: 100%; overflow: auto; -webkit-overflow-scrolling: touch; }
        .chart-scroll__inner { position: relative; width: 100%; min-width: 0; }
        .chart-scroll__inner--bar { height: clamp(320px, 62vw, 500px); }

        .insights { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: .75rem; margin: 1rem 0; }
        .insight { padding: .8rem 1rem; border-radius: var(--radius-md); background: linear-gradient(135deg, #fff, var(--teal-wash)); border: 1px solid #C5E3DF; }
        .insight__label { font-size: .75rem; font-weight: 700; color: var(--ink-mute); }
        .insight__value { margin-top: .15rem; font-size: 1.2rem; font-weight: 800; line-height: 1.2; overflow-wrap: anywhere; }
        .insight--lead { background: linear-gradient(135deg, #fff, var(--amber-wash)); border-color: #F3DDA6; }
        .insight--lead .insight__value { color: var(--amber-deep); }

        .entries-charts { margin-bottom: .25rem; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; margin-top: 1.1rem; }
        .mini-chart { padding: .9rem 1rem; border: 1px solid var(--line); border-radius: var(--radius-md); background: linear-gradient(180deg, #fff, var(--surface-alt)); }
        .mini-chart h4 { margin-bottom: .5rem; font-size: .88rem; font-weight: 800; }
        .mini-chart__box { position: relative; height: 270px; }

        /* =====================================================
           8. SHEET (sector picker) + MODAL
        ===================================================== */
        .sheet { position: fixed; inset: 0; z-index: 1050; display: flex; justify-content: center; align-items: flex-start; padding: 1rem; background: rgba(16, 34, 47, .35); }
        .sheet__card { display: flex; flex-direction: column; width: min(580px, 100%); max-height: 80vh; background: var(--surface); border-radius: var(--radius-lg); box-shadow: 0 24px 64px rgba(16, 34, 47, .3); overflow: hidden; }
        .sheet__head, .sheet__foot { display: flex; align-items: center; justify-content: space-between; gap: .75rem; padding: .85rem 1.1rem; background: var(--surface-alt); }
        .sheet__card .ui-input { margin: .75rem 1.1rem 0; }
        .sheet__choices { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(150px, 100%), 1fr)); gap: .5rem; padding: .75rem 1.1rem; overflow-y: auto; }
        .sheet__choices label { display: flex; align-items: center; gap: .5rem; padding: .5rem .65rem; border: 1px solid var(--line); border-radius: 10px; font-size: .82rem; cursor: pointer; }
        .sheet__choices label { min-width:0; height:auto; }
        .sheet__choices label input[type="checkbox"] { flex:0 0 auto; }
        .sheet__choices label span { flex:1 1 0; min-width:0; max-width:100%; white-space:normal; overflow-wrap:anywhere; word-break:break-word; line-height:1.45; }
        .sheet__choices label[hidden] { display: none !important; }
        .sheet__error { padding: 0 1.1rem; color: var(--rose); font-size: .82rem; }
        .sheet__error:empty { display: none; }
        .sheet__close { border: 0; background: none; font-size: 1.1rem; cursor: pointer; color: var(--ink-soft); }

        .modal-header--brand { background: var(--teal-deep); color: #fff; }

        /* Scrollbars */
        .dash ::-webkit-scrollbar { width: 8px; height: 8px; }
        .dash ::-webkit-scrollbar-thumb { background: #B9C7D1; border-radius: 8px; }

        /* =====================================================
           9. RESPONSIVE
        ===================================================== */
        @media (max-width: 1100px) {
            .chart-row { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .chart-row > :first-child { grid-column: 1 / -1; }
        }
        @media (max-width: 767.98px) {
            .hero { align-items: stretch; }
            .tabs { display: grid; grid-template-columns: 1fr 1fr; width: 100%; }
            .headline-stats div { text-align: left; }
            .entries-charts { grid-template-columns: 1fr; }
            .filters { align-items: stretch; }
            .filters__dates { width: 100%; }
            .filters__dates label { flex: 1 1 140px; }
            .filters__dates .ui-input { min-width: 0; width: 100%; }
            .toolbar__group:last-child { width: 100%; justify-content: space-between; }
        }
        @media (max-width: 575.98px) {
            .chart-row { grid-template-columns: 1fr; }
            .panel__head, .chart-card__head { padding: .85rem 1rem; }
            .panel__body, .chart-card__body { padding: .9rem 1rem 1.1rem; }
            .table th, .table td { padding: .5rem .55rem; font-size: .8rem; }
            .segmented { width: 100%; }
            .segmented__btn { flex: 1 1 auto; justify-content: center; }
            .pager { justify-content: center; }
            .toolbar__search .ui-input { max-width: none; }
        }
        @media (prefers-reduced-motion: reduce) {
            .panel { animation: none; }
            .row-arrow, .tabs__btn { transition: none; }
        }

        /* Overview reference: Sapphire and champagne palette, white cards and cool gray canvas. */
        body { background: #f1f5fa; }
        .dash { --ink:#14263f; --ink-soft:#52657c; --ink-mute:#7c8da2; --canvas:#f1f5fa; --surface:#fff; --surface-alt:#f1f5fa; --line:#dbe5ef; --line-soft:#edf2f7; --teal:#234b82; --teal-deep:#193b68; --teal-wash:#e8eff9; --indigo:#789bc0; --indigo-wash:#edf3fa; --amber:#b7955c; --amber-wash:#faf4e8; --rose:#8996a9; --slate:#9aa1ad; --radius-lg:10px; --radius-md:8px; --shadow:none; font-family:'Plus Jakarta Sans',system-ui,sans-serif; font-size:13.5px; max-width:1640px; }
        .overview-welcome { background:white; border:1px solid var(--line); border-left:4px solid var(--teal); border-radius:8px; padding:16px 20px; margin-bottom:20px; }
        .overview-welcome h2 { font-size:17px; font-weight:700; margin-bottom:4px; }
        .overview-welcome p { color:var(--ink-soft); font-size:12px; }
        .hero { align-items:center; padding:0; margin:0 0 18px; background:none; border:0; box-shadow:none; }
        .hero__title { font-size:24px; font-weight:750; letter-spacing:-.5px; color:var(--ink); }
        .hero__sub { color:var(--ink-soft); font-size:12px; margin-top:5px; }
        .hero__date { margin:0; color:var(--ink-soft); font-size:12px; }
        .dash > .tabs { display:flex; width:100%; border:0; border-bottom:1px solid var(--line); border-radius:0; background:none; padding:0; gap:24px; margin-bottom:24px; box-shadow:none; }
        .tabs__btn { border:0; border-bottom:2px solid transparent; border-radius:0; background:none; padding:10px 0; color:var(--ink-soft); font-size:13px; box-shadow:none; }
        .tabs__btn[aria-selected="true"] { background:none; color:var(--teal); border-bottom-color:var(--teal); box-shadow:none; }
        .overview-section { margin:22px 0 14px; }
        .overview-section h2 { font-size:18px; font-weight:700; margin-bottom:4px; }
        .overview-section p { color:var(--ink-soft); font-size:12px; }
        .overview-summary-card { border:1px solid var(--line); border-radius:8px; padding:18px; background:#fff; }
        .overview-strip { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); background:var(--canvas); border-radius:8px; padding:8px 0; }
        .overview-strip button { display:flex; flex-direction:column; align-items:flex-start; gap:3px; background:none; border:0; border-right:1px solid var(--line); padding:8px 20px; text-align:left; color:var(--ink); cursor:pointer; }
        .overview-strip button:last-child { border-right:0; }
        .overview-strip button:hover { background:var(--teal-wash); }
        .overview-strip strong { font-size:23px; font-weight:750; line-height:1.3; }
        .overview-strip span,.overview-meta span { color:var(--ink-soft); font-size:11px; font-weight:600; }
        .overview-meta { display:flex; flex-wrap:wrap; gap:18px 50px; padding:20px 20px 3px; font-size:13px; }
        .overview-meta span { display:block; margin-bottom:4px; }
        .overview-meta b { font-weight:500; }
        .kpi-grid { gap:16px; margin:0 0 22px; grid-template-columns:repeat(4,minmax(0,1fr)); }
        .kpi-grid--pair { grid-template-columns:repeat(2,minmax(0,1fr)); }
        .kpi { color:var(--ink); background:white; border:1px solid var(--line); border-radius:8px; padding:18px; gap:5px; box-shadow:none; }
        .kpi:hover { transform:none; border-color:var(--teal); box-shadow:none; }
        .kpi::before,.kpi::after { display:none; }
        .kpi__icon { background:var(--teal-wash); color:var(--teal); border-radius:8px; width:30px; height:30px; }
        .kpi__title,.kpi__caption { color:var(--ink-soft); }
        .kpi__title { font-size:12px; font-weight:600; }
        .kpi__value { font-size:30px; font-weight:700; margin:5px 0; }
        .kpi__caption { font-size:11px; }
        .kpi__stat { background:var(--surface-alt); border:1px solid var(--line); color:var(--ink-soft); }
        button.kpi__stat:hover { background:var(--teal-wash); }
        .kpi__stat.is-active { color:var(--teal); border-color:var(--teal); }
        .kpi__link { color:var(--teal); font-size:11px; }
        .meter { background:var(--teal-wash); }
        .meter__bar { background:var(--teal); }
        .panel__head,.chart-card__head { background:white; padding:16px 18px; }
        .panel__title,.chart-card__title { font-size:15px; font-weight:700; }
        .title-icon,.title-icon--indigo,.title-icon--amber,.title-icon--rose { background:var(--teal-wash); color:var(--teal); width:30px; height:30px; flex-basis:30px; border-radius:8px; font-size:14px; }
        .ui-btn--solid,.segmented__btn.is-active,.pager__btn[aria-current="page"] { background:var(--teal); border-color:var(--teal); }
        .chart-box { height:250px; }
        .chart-scroll__inner--bar { height:350px; }
        .mini-chart { background:white; }
        @media(max-width:1100px) { .overview-strip { grid-template-columns:repeat(3,minmax(0,1fr)); } .overview-strip button { border-right:0; } .kpi-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
        @media(max-width:600px) { .overview-strip { grid-template-columns:repeat(2,minmax(0,1fr)); } .overview-strip button { padding:12px; } .overview-strip strong { font-size:21px; } .overview-summary-card { padding:12px; } .overview-meta { padding:16px 10px 3px; gap:16px 24px; } .kpi-grid,.kpi-grid--pair { grid-template-columns:minmax(0,1fr); } .hero { align-items:flex-start; } .kpi { padding:16px; } }
        /* Dashboard shell uses the same sapphire palette as its cards. */
        .content-wrapper { background:#f1f5fa; }
        .main-header.navbar { background:#fff; border-bottom:1px solid #dce1ea; }
        .select2-container--default .select2-selection--single { height: 36px; border: 1px solid #cbd5e1; border-radius: 8px; display: flex; align-items: center; }
        .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 34px; font-size: 13px; color: #0f172a; padding-left: 10px; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { height: 34px; }
        #emptyDocPanel .data-table { width: 100%; border-collapse: collapse; }
        #emptyDocPanel .data-table th,
        #emptyDocPanel .data-table td { padding: 10px 16px; border-bottom: 1px solid #e2e8f0; white-space: nowrap; text-align: left; font-size: 13px; }
        #emptyDocPanel .data-table thead th { background: #f8fafc; font-weight: 700; color: #1e293b; }
        #emptyDocPanel .data-table tbody tr:hover { background: #f8fafc; }
        #reviewModal .review-table-tools,#reviewModal .review-table-footer { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; padding:10px 0 16px; }
        #reviewModal .dataTables_filter label,#reviewModal .dataTables_length label { display:flex; gap:9px; align-items:center; margin:0; font-size:12px; color:#4b566b; }
        #reviewModal .dataTables_filter input,#reviewModal .dataTables_length select { border:1px solid #dce1ea; border-radius:8px; padding:8px 10px; background:#fff; color:#111c30; max-width:100%; }
        #reviewModal .dataTables_filter input { width:250px; }
        #reviewModal .dataTables_info { color:#64748b; font-size:12px; }
        #reviewModal .dataTables_paginate { display:flex; gap:5px; align-items:center; flex-wrap:wrap; }
        #reviewModal .paginate_button { display:inline-block; padding:7px 11px; border:1px solid #dce1ea; border-radius:7px; color:#1f4280; cursor:pointer; font-size:12px; margin:2px; }
        #reviewModal .paginate_button.current { background:#1f4280; color:white; border-color:#1f4280; }
        #reviewModal .paginate_button.disabled { opacity:.45; cursor:default; }
        #reviewModal .dataTables_processing { padding:10px; background:#e3e9f5; border-radius:8px; color:#1f4280; }
        #reviewDetailTable th.sorting { cursor:pointer; }
        #reviewDetailTable th.sorting::after { content:' ↕'; color:#8996a9; font-size:11px; }
        #entryCorrectionFilters label { margin:0; }
        @media(max-width:600px) { #entryCorrectionFilters,#entryCorrectionFilters label { width:100%; } #entryCorrectionFilters input { width:100%; min-width:0; } #reviewModal .dataTables_filter,#reviewModal .dataTables_filter label { width:100%; } #reviewModal .dataTables_filter input { width:100%; min-width:0; } }
        #reviewModal.dashboard-review-modal { position:fixed; inset:0; z-index:100050; display:flex; align-items:center; justify-content:center; padding:20px; background:rgba(15,23,42,.5); font-family:'Plus Jakarta Sans',system-ui,sans-serif; color:var(--ink); }
        #reviewModal.dashboard-review-modal[hidden] { display:none !important; }
        #reviewModal .modal-dialog { width:min(1440px,96vw); max-width:none; height:auto; max-height:92vh; margin:0; pointer-events:auto; }
        #reviewModal .modal-content { max-height:92vh; border:1px solid #dce1ea; overflow:hidden; box-shadow:0 20px 60px #0f172a33; }
        #reviewModal .modal-header { background:#193b70; color:white; flex-shrink:0; }
        #reviewModal .modal-body { overflow:auto; }
        #reviewModal .modal-title { font-size:18px; }
        #reviewModal .btn-close { background:none; color:white; opacity:1; width:30px; height:30px; border:0; }
        #reviewModal .btn-close::before { content:'×'; font-size:25px; line-height:1; }
        @media(max-width:600px) { #reviewModal.dashboard-review-modal { padding:10px; } #reviewModal .modal-dialog { width:100%; } }
        /* Subtle sapphire / champagne refresh. */
        .overview-welcome { background:linear-gradient(110deg,#ffffff 45%,#edf3fb); border-left-color:var(--amber); box-shadow:0 3px 14px rgba(25,59,104,.035); }
        .overview-summary-card,.panel,.chart-card { box-shadow:0 3px 15px rgba(25,59,104,.035); }
        .overview-strip { background:#f0f4fa; }
        .overview-strip strong { color:var(--teal-deep); }
        .overview-strip button:last-child strong { color:#96743e; }
        .overview-strip button:hover { background:#e6eef9; }
        .kpi { border-top:3px solid #527bad; background:linear-gradient(180deg,#fdfefe,#fff); }
        .kpi--indigo { border-top-color:#8aa8ca; }
        .kpi--amber { border-top-color:#b7955c; }
        .kpi--slate { border-top-color:#8399af; }
        .kpi--amber .kpi__icon { color:#8a6a36; background:#faf1df; }
        .kpi--indigo .kpi__icon { color:#466b98; background:#edf3fb; }
        .kpi__value { color:var(--teal-deep); }
        .panel__head,.chart-card__head { background:linear-gradient(100deg,#fff 45%,#f3f6fb); }
        .table thead th { background:#eaf0f8; color:#23456f; }
        .table tbody tr:hover td { background:#f3f7fc; }
        .badge--info { background:#e6eef9; color:#2b5283; }
        .ui-btn--solid:hover { background:#193b68; border-color:#193b68; }
        /* Stronger sapphire and champagne treatment. */
        .overview-welcome { position:relative; background:linear-gradient(110deg,#193b68,#28558c); color:#fff; border:1px solid #2e598d; border-left:4px solid #d0ae75; box-shadow:0 8px 24px rgba(25,59,104,.13); padding:20px 24px; border-radius:12px; }
        .overview-welcome h2 { color:#fff; font-size:19px; }
        .overview-welcome p { color:#d8e5f4; }
        .hero__title { color:#193b68; }
        .hero__date { padding:8px 12px; background:#fff; border:1px solid #dbe5ef; border-radius:8px; color:#52657c; }
        .dash > .tabs { background:#e5edf7; border:1px solid #d8e3f0; border-radius:11px; padding:5px; gap:5px; width:fit-content; max-width:100%; }
        .tabs__btn { padding:9px 20px; border:0; border-radius:7px; color:#536c89; font-weight:650; }
        .tabs__btn[aria-selected="true"] { background:#234b82; color:#fff; border:0; box-shadow:0 3px 8px #234b8226; }
        .tabs__btn:hover:not([aria-selected="true"]) { background:#f6f9fd; }
        .overview-summary-card { border-radius:12px; border-color:#d3dfed; padding:16px; background:#fff; }
        .overview-strip { gap:10px; background:none; padding:0; }
        .overview-strip button { border:1px solid #dce6f2; border-radius:10px; padding:16px 18px; background:#edf3fb; transition:background .15s,border-color .15s; }
        .overview-strip button:last-child { border-right:1px solid #eadfc9; background:#faf5eb; }
        .overview-strip button:hover { background:#e3edf9; border-color:#adc3df; }
        .overview-strip button:last-child:hover { background:#f5ead6; border-color:#ceb17e; }
        .overview-strip strong { font-size:27px; }
        .overview-meta { padding:20px 4px 4px; gap:18px 42px; }
        .overview-section h2 { display:flex; align-items:center; gap:10px; }
        .overview-section h2::before { content:''; width:4px; height:19px; border-radius:3px; background:#b7955c; flex-shrink:0; }
        .kpi { border-radius:10px; padding:12px 14px; gap:3px; border-top-width:3px; box-shadow:0 4px 16px #193b6808; }
        .kpi--teal { background:linear-gradient(135deg,#fff 55%,#edf3fc); }
        .kpi--indigo { background:linear-gradient(135deg,#fff 55%,#eff4fb); }
        .kpi--amber { background:linear-gradient(135deg,#fff 55%,#fbf6ec); }
        .kpi--slate { background:linear-gradient(135deg,#fff 55%,#edf2f7); }
        .kpi__icon { width:27px; height:27px; font-size:13px; border:1px solid #d7e4f3; }
        .kpi__value { font-size:25px; margin:3px 0; }
        .kpi__title { font-size:11px; }
        .kpi__caption { font-size:10px; line-height:1.4; }
        .kpi__head { gap:7px; }
        .kpi__stats { margin-top:3px; gap:4px; }
        .kpi__stat { padding:2px 7px; font-size:10px; }
        .kpi__stat b { font-size:10px; }
        .kpi__actions { padding-top:5px; }
        .kpi__link { background:#edf3fb; color:#234b82; border:1px solid #dae5f3; padding:3px 8px; font-size:10px; font-weight:650; }
        .kpi--amber .kpi__link { background:#faf3e6; border-color:#eadfc9; color:#8a6a36; }
        .kpi:hover { border-color:#9eb9d9; box-shadow:0 7px 20px #193b6810; }
        .panel,.chart-card { border-radius:12px; border-color:#d6e1ee; }
        .panel__head,.chart-card__head { background:#edf3fa; border-bottom-color:#dae5f1; }
        .panel__title,.chart-card__title { color:#23456f; }
        .chart-card .title-icon { background:#fff; border:1px solid #d5e1f0; }
        @media(max-width:600px) { .overview-welcome { padding:17px 18px; } .overview-strip { gap:8px; } .overview-strip button { padding:13px 11px; } .overview-strip strong { font-size:23px; } .dash > .tabs { width:100%; } .tabs__btn { flex:1; padding:9px 10px; } .kpi { padding:11px 12px; } }
        @media(prefers-reduced-motion:reduce) { .overview-strip button { transition:none; } }
        .verification-intro { display:flex; align-items:center; gap:9px; margin:7px 0 4px; }
        .verification-emblem { display:grid; place-items:center; width:34px; height:34px; flex-shrink:0; border-radius:9px; background:#f5ead5; border:1px solid #e6d4af; color:#95713a; font-size:18px; }
        .verification-intro strong { display:block; color:#23456f; font-size:14px; font-weight:750; line-height:1.3; }
        .verification-intro div > span { display:block; color:#7c8da2; font-size:9px; margin-top:2px; }
        .kpi--verification .kpi__caption { line-height:1.6; max-width:32ch; }
        .kpi--verification .kpi__actions { padding-top:6px; gap:5px; }
        .server-quick-search { margin-left:auto; display:flex; align-items:center; gap:8px; max-width:100%; }
        .server-quick-search .ui-input { width:230px; min-width:0; background:white; }
        @media(max-width:600px) { .server-quick-search { flex-wrap:wrap; } .server-quick-search .ui-input { width:190px; max-width:65vw; } }
        /* Scanning: low-profile folder stacks in the existing sapphire / gold palette. */
        .kpi-grid--pair { padding-top:12px; gap:18px; }
        .scan-stack { position:relative; isolation:isolate; display:flex; align-items:center; justify-content:space-between; gap:14px; padding:14px 18px; background:#234b82; color:white; border-radius:14px; min-width:0; box-shadow:0 6px 16px #193b6812; }
        .scan-stack::before,.scan-stack::after { content:''; position:absolute; border-radius:12px 12px 0 0; pointer-events:none; z-index:-1; }
        .scan-stack::before { left:14px; right:14px; top:-6px; height:12px; background:#789bc0; }
        .scan-stack::after { left:28px; right:28px; top:-12px; height:8px; background:#c6d8ed; z-index:-2; }
        .scan-stack__content { min-width:0; }
        .scan-stack h3 { color:#e7eff9; font-size:12px; font-weight:600; margin:0 0 3px; }
        .scan-stack__value { display:block; font-size:29px; line-height:1.1; font-weight:750; color:white; overflow-wrap:anywhere; }
        .scan-stack__stats { display:flex; flex-wrap:wrap; gap:12px; margin-top:6px; font-size:10px; color:#d1def0; }
        .scan-stack__stats b { color:#fff; margin-left:3px; font-weight:700; }
        .scan-stack__action { display:inline-flex; align-items:center; justify-content:center; gap:7px; padding:9px 13px; border:1px solid #d4b981; border-radius:24px; background:#e2cca1; color:#263d59; font-size:11px; font-weight:700; cursor:pointer; flex-shrink:0; }
        .scan-stack__action:hover { background:#ecdbb9; }
        @media(max-width:600px) { .kpi-grid--pair { gap:24px; } .scan-stack { padding:12px 14px; gap:10px; } .scan-stack__action { padding:8px 10px; font-size:10px; } .scan-stack__value { font-size:26px; } }
        @media(max-width:350px) { .scan-stack { flex-wrap:wrap; } }
    </style>

    <div class="dash">

        {{-- ================= HERO + TABS ================= --}}
        <div class="overview-welcome"><h2>Welcome back, {{ auth()->user()->name ?: 'Officer' }}</h2><p>Mirpur Development Authority · Live property records</p></div>
        <header class="hero">
            <div><h1 class="hero__title">Overview</h1><p class="hero__sub">Property records, scanning progress and verification at a glance.</p></div>
            <p class="hero__date" id="todayLabel"></p>
        </header>
        <nav class="tabs" id="dashTabs" role="tablist" aria-label="Dashboard sections">
            <button type="button" class="tabs__btn" role="tab" data-tab="overview">Overview</button>
            <button type="button" class="tabs__btn" role="tab" data-tab="scanning">Scanning</button>
            <button type="button" class="tabs__btn" role="tab" data-tab="properties">Properties</button>
        </nav>
        <section id="overviewSummary" data-tab-only="overview">
            <div class="overview-section"><h2>Summary</h2><p>Where the authority stands today. Select a figure for detail.</p></div>
            <div class="overview-summary-card">
                <div class="overview-strip">
                    <button type="button" data-overview-action="sector-detail"><strong>{{ number_format($totalProperties) }}</strong><span>Registered properties</span></button>
                    <button type="button" data-overview-action="server-all"><strong data-bind="filesTotal">{{ number_format($serverFilesCount) }}</strong><span>Files on server</span></button>
                    <button type="button" data-overview-action="remaining"><strong>{{ number_format($filesRemainingCount) }}</strong><span>Files remaining</span></button>
                    <button type="button" data-overview-action="entries"><strong data-bind="entryTotal">—</strong><span>Total entries</span></button>
                </div>
                <div class="overview-meta"><div><span>Authority</span>Mirpur Development Authority</div><div><span>Location</span>Mirpur, AJK</div><div><span>Sectors</span>{{ count($sectorSummary) }}</div></div>
            </div>
        </section>
        <div class="overview-section" id="overviewWorkload" data-tab-only="overview"><h2>Records and progress</h2><p>Scanning activity, completed entries and data verification.</p></div>
        <section class="kpi-grid" id="kpiGrid" aria-live="polite"></section>

        {{-- ================= FILES ON SERVER ================= --}}
        <section id="serverPanel" class="panel" data-panel hidden>
            <div class="panel__head">
                <div>
                    <h2 class="panel__title"><span class="title-icon"><i class="bi bi-hdd-stack-fill"></i></span>Files on server</h2>
                    <p class="panel__sub">Sector, block and plot folders</p>
                </div>
                <div class="headline-stats">
                    <div><strong data-bind="filesTotal">{{ $serverFilesCount }}</strong><span>Document folders</span></div>
                    <div><strong data-bind="serverActualFiles">{{ $plotFilesCount }}</strong><span>Files</span></div>
                    <div><strong data-bind="serverToday">{{ $serverTodayCount }}</strong><span>Today</span></div>
                    <button type="button" class="ui-btn ui-btn--sm" id="openEmptyDocModal">Missing PD ({{ count($emptyDocFolders) }})</button>
                    <button type="button" class="ui-btn ui-btn--sm" id="closeServerPanel">Close</button>
                </div>
            </div>
            <div class="panel__body">
                <div id="serverFilter"></div>
                <div class="panel__tools" style="margin-top:.85rem">
                    <label for="serverSector" class="toolbar__info">Sector</label>
                    <select id="serverSector" class="ui-select"><option value="">All sectors</option></select>
                    <button type="button" id="addServerSectors" class="ui-btn ui-btn--solid"><i class="bi bi-plus-lg"></i> Add sectors</button>
                </div>

                <div class="path-bar">
                    <button type="button" id="serverRoot" class="ui-btn ui-btn--sm">All folders</button>
                    <button type="button" id="serverParent" class="ui-btn ui-btn--sm" hidden>Back</button>
                    <strong id="serverPath"></strong>
                    <div class="server-quick-search">
                        <button type="button" id="serverSearchToggle" class="ui-btn ui-btn--sm" aria-label="Search any folder" aria-expanded="false" aria-controls="serverSearch"><i class="bi bi-search" aria-hidden="true"></i></button>
                        <input id="serverSearch" class="ui-input" type="search" maxlength="255" placeholder="Search any folder" aria-label="Search any folder" hidden>
                    </div>
                </div>
                <p id="serverError" class="field-error" role="alert"></p>
                <div class="table-wrap">
                    <table class="table table--md">
                        <thead><tr><th class="text-start">Name</th><th>Sector</th><th>Type</th><th>Folders</th><th>Files</th><th>Last modified</th><th>Action</th></tr></thead>
                        <tbody id="serverBody"></tbody>
                    </table>
                </div>
                <nav class="pager" id="serverPager" aria-label="Server files pages"></nav>
                <p class="note">Folders counts PD, property_document and complete_property_file folders, including empty ones. Files counts actual files inside them and their subfolders. Dates use each item's last modified date. The list refreshes every 30 seconds.</p>
            </div>
        </section>

        <div id="sectorSheet" class="sheet" hidden>
            <div class="sheet__card" role="dialog" aria-modal="true" aria-label="Select sectors">
                <div class="sheet__head"><strong>Select sectors</strong><button type="button" class="sheet__close" data-close aria-label="Close">&times;</button></div>
                <input type="search" id="sheetSearch" class="ui-input" placeholder="Search sector">
                <div id="sheetChoices" class="sheet__choices"></div>
                <p id="sheetError" class="sheet__error" role="alert"></p>
                <div class="sheet__foot">
                    <button type="button" id="clearSectors" class="ui-btn">Clear all</button>
                    <button type="button" id="applySectors" class="ui-btn ui-btn--solid">Apply</button>
                </div>
            </div>
        </div>

        {{-- ================= SIZE BREAKDOWN ================= --}}
        <section id="sizePanel" class="panel" hidden>
            <div class="panel__head"><h2 class="panel__title"><span class="title-icon title-icon--indigo"><i class="bi bi-rulers"></i></span>Size wise breakdown</h2></div>
            <div class="panel__body">
                <div class="chips">
                    @foreach ($sizeCounts as $label => $count)
                        <div class="chip-tile">{{ $label }}: {{ $count }}</div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ================= ENTRIES ================= --}}
        <section id="entriesPanel" class="panel" data-panel hidden>
            <div class="panel__head">
                <div>
                    <h2 class="panel__title"><span class="title-icon title-icon--indigo"><i class="bi bi-journal-check"></i></span>Entries</h2>
                    <p class="panel__sub">Property entries by sector, block and team member</p>
                </div>
                <div class="headline-stats"><div><strong id="entriesTotal">0</strong><span>Entries in range</span></div></div>
            </div>
            <div class="panel__body">
                <div id="entriesFilter"></div>

                <div class="entries-charts">
                    <div class="mini-chart"><h4>Entries by sector</h4><div class="mini-chart__box"><canvas id="entriesSectorChart"></canvas></div></div>
                    <div class="mini-chart"><h4>Entries per day</h4><div class="mini-chart__box"><canvas id="entriesDayChart"></canvas></div></div>
                </div>

                <h3 class="section-label">Sector and block wise <small>Select a sector to see its blocks.</small></h3>
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th class="text-start">Sector / Block</th><th>Entries</th></tr></thead>
                        <tbody id="entriesSectorBody"></tbody>
                    </table>
                </div>

                <h3 class="section-label">User wise</h3>
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th class="text-start">Team member</th><th>Today</th><th>Yesterday</th><th>Entries</th></tr></thead>
                        <tbody id="entriesUsersBody"></tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- ================= FILES STATUS DETAIL ================= --}}
        <section id="filesPanel" class="panel" data-panel hidden>
            <div class="panel__head">
                <div class="title-row"><span class="title-icon title-icon--amber"><i class="bi bi-cloud-arrow-up-fill"></i></span><h2 class="panel__title" id="filesTitle">Uploaded files</h2></div>
                <button type="button" id="closeFilesPanel" class="ui-btn ui-btn--sm"><i class="bi bi-arrow-left"></i> Back</button>
            </div>
            <div class="panel__body">
                <div class="table-wrap">
                    <table class="table table--lg">
                        <thead>
                            <tr><th>#</th><th>Applicant name</th><th>Application no</th><th>Plot no</th><th>Sector</th><th>Block</th><th>Uploaded by</th><th>Uploaded at</th><th>Action</th></tr>
                        </thead>
                        <tbody id="filesBody"></tbody>
                    </table>
                </div>
                <nav class="pager" id="filesPager" aria-label="Files pages"></nav>
            </div>
        </section>

        {{-- ================= ENTRY CREATION ================= --}}
        <section id="entryPanel" class="panel" data-panel hidden>
            <div class="panel__head">
                <h2 class="panel__title"><span class="title-icon title-icon--amber"><i class="bi bi-calendar-check-fill"></i></span>Entry creation by date</h2>
                <form id="entryCorrectionFilters" class="panel__tools" style="align-items:end;flex-wrap:wrap;">
                    <label class="toolbar__info" for="entryCorrectionStart">From<input type="date" id="entryCorrectionStart" class="ui-input" style="display:block;"></label>
                    <label class="toolbar__info" for="entryCorrectionEnd">To<input type="date" id="entryCorrectionEnd" class="ui-input" style="display:block;"></label>
                    <label class="toolbar__info" for="entryCorrectionSearch">Search<input type="search" id="entryCorrectionSearch" class="ui-input" maxlength="255" placeholder="User, applicant, plot, sector…" style="display:block;"></label>
                    <button type="submit" class="ui-btn ui-btn--solid">Apply</button>
                    <button type="button" id="entryCorrectionReset" class="ui-btn">Reset</button>
                </form>
            </div>
            <div class="panel__body">
                <div id="entryBody"></div>
                <nav class="pager" id="entryPager" aria-label="Entry pages"></nav>
            </div>
        </section>

        {{-- ================= SECTOR WISE DETAIL ================= --}}
        <section id="sectorPanel" class="panel" data-panel hidden>
            <div class="panel__head"><h2 class="panel__title"><span class="title-icon"><i class="bi bi-buildings-fill"></i></span>Sector wise detail</h2></div>
            <div class="panel__body">
                <div class="toolbar">
                    <div class="toolbar__group toolbar__search">
                        <input type="search" id="sectorSearch" class="ui-input" placeholder="Search sectors" aria-label="Search sectors">
                        <button type="button" class="ui-btn ui-btn--solid" id="sectorSearchBtn"><i class="bi bi-search"></i> Search</button>
                    </div>
                    <div class="toolbar__group">
                        <label for="sectorPerPage" class="toolbar__info">Show</label>
                        <select id="sectorPerPage" class="ui-select">
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                        <span class="toolbar__info" id="sectorInfo"></span>
                    </div>
                </div>
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th class="text-start">Sector</th><th>Properties</th><th>Plots</th><th>House</th><th>Commercial</th></tr></thead>
                        <tbody id="sectorBody"></tbody>
                    </table>
                </div>
                <nav class="pager" id="sectorPager" aria-label="Sector pages"></nav>
            </div>
        </section>

        {{-- ================= DATA REVIEW ================= --}}
        <section id="reviewPanel" class="panel" data-panel hidden>
            <div class="panel__head"><h2 class="panel__title"><span class="title-icon title-icon--rose"><i class="bi bi-shield-check"></i></span>Data review: QA users</h2></div>
            <div class="panel__body">
                <div class="table-wrap">
                    <table class="table table--md">
                        <thead>
                            <tr><th>QA user</th><th>Assigned sectors</th><th>Assigned blocks</th><th>Forms in sectors</th><th>Total checked</th><th>Verified</th><th>Issue</th></tr>
                        </thead>
                        <tbody id="reviewBody"></tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- ================= EMPTY PD / DOCUMENT FOLDERS (above graph) ================= --}}
        <section class="panel" id="emptyDocPanel" hidden>
            <div class="panel__head">
                <div>
                    <h2 class="panel__title"><span class="title-icon"><i class="bi bi-folder-x"></i></span>Empty PD / Document Folders ({{ count($emptyDocFolders) }})</h2>
                    <p class="panel__sub">Check the `PD`, `property_document`, and `complete_property_file` folders and identify any folders that contain no files.</p>
                </div>
                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                    <input type="search" id="emptyDocSearch" class="ui-input" placeholder="Search sector, block or path..." style="height:34px;min-width:210px;">
                    <button type="button" class="ui-btn ui-btn--sm" id="closeEmptyDocPanel">Close</button>
                </div>
            </div>
            <div class="panel__body">
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Sector</th>
                                <th>Block</th>
                                <th>Folder</th>
                                <th class="text-start">Path</th>
                            </tr>
                        </thead>
                        <tbody id="emptyDocBody"></tbody>
                    </table>
                </div>
                <div class="pager" id="emptyDocPager" style="margin-top:12px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
                    <span id="emptyDocInfo" class="panel__sub" style="margin:0;"></span>
                    <div style="display:flex;gap:6px;">
                        <button type="button" class="ui-btn ui-btn--sm" id="emptyDocPrev">Previous</button>
                        <button type="button" class="ui-btn ui-btn--sm" id="emptyDocNext">Next</button>
                    </div>
                </div>
            </div>
        </section>

        {{-- ================= FILES BY SECTOR CHART (Scanning tab) ================= --}}
        <section class="chart-card chart-card--wide" id="filesChartCard" data-tab-only="scanning" aria-labelledby="filesChartTitle">
            <div class="chart-card__head">
                <div>
                    <h2 class="chart-card__title" id="filesChartTitle"><span class="title-icon"><i class="bi bi-bar-chart-fill"></i></span>Files by sector</h2>
                    <p class="panel__sub" id="filesChartSub">Document files on the server, grouped by sector</p>
                </div>
                <div style="display:flex;gap:8px;align-items:center;">
                    <button type="button" class="ui-btn ui-btn--sm" id="openEmptyDocModalChart">Missing PD ({{ count($emptyDocFolders) }})</button>
                    <button type="button" class="ui-btn ui-btn--sm" id="filesChartRefresh"><i class="bi bi-arrow-clockwise"></i> Refresh</button>
                </div>
            </div>
            <div class="chart-card__body">
                <div id="filesChartFilter"></div>
                <p class="field-error" id="filesChartAlert" role="alert"></p>
                <div class="insights" id="filesInsights">
                    <div class="insight"><p class="insight__label">Files in range</p><p class="insight__value" id="insightTotal">0</p></div>
                    <div class="insight insight--lead"><p class="insight__label">Most files</p><p class="insight__value" id="insightLead">None</p></div>
                    <div class="insight"><p class="insight__label">Sectors with files</p><p class="insight__value" id="insightSectors">0</p></div>
                </div>
                <p class="state-msg" id="filesChartState" hidden></p>
                <div class="chart-scroll" id="filesChartScroll">
                    <div class="chart-scroll__inner chart-scroll__inner--bar" id="filesChartBox"><canvas id="filesChart" aria-label="Files per sector bar chart" role="img"></canvas></div>
                </div>
                <p class="note">Files are counted by the date they were last modified on the server. Select a bar to open that sector's folders.</p>
            </div>
        </section>

        {{-- ================= PROPERTY CHARTS ================= --}}
        <div class="chart-row">
            <section class="chart-card">
                <div class="chart-card__head"><h2 class="chart-card__title"><span class="title-icon"><i class="bi bi-pie-chart-fill"></i></span>Total representation</h2></div>
                <div class="chart-card__body"><div class="chart-box"><canvas id="categoryChart"></canvas></div></div>
            </section>
            <section class="chart-card">
                <div class="chart-card__head"><h2 class="chart-card__title"><span class="title-icon title-icon--indigo"><i class="bi bi-diagram-3-fill"></i></span>Allotment type</h2></div>
                <div class="chart-card__body"><div class="chart-box"><canvas id="allotmentChart"></canvas></div></div>
            </section>
            <section class="chart-card">
                <div class="chart-card__head"><h2 class="chart-card__title"><span class="title-icon title-icon--amber"><i class="bi bi-person-badge-fill"></i></span>Ownership type</h2></div>
                <div class="chart-card__body"><div class="chart-box"><canvas id="ownershipChart"></canvas></div></div>
            </section>
        </div>

        <section class="chart-card">
            <div class="chart-card__head">
                <div class="title-row"><span class="title-icon title-icon--rose"><i class="bi bi-graph-up-arrow"></i></span><h2 class="chart-card__title" id="barTitle">Sector wise properties</h2></div>
                <button type="button" id="barBack" class="ui-btn ui-btn--sm" hidden><i class="bi bi-arrow-left"></i> Back to sectors</button>
            </div>
            <div class="chart-card__body">
                <div class="chart-scroll">
                    <div class="chart-scroll__inner chart-scroll__inner--bar" id="barInner"><canvas id="barChart"></canvas></div>
                </div>
            </div>
        </section>

        {{-- ================= DATA REVIEW DETAIL MODAL ================= --}}
        <div class="dashboard-review-modal" id="reviewModal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="reviewModalTitle" aria-hidden="true" hidden>
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content" style="border-radius:16px;">
                    <div class="modal-header modal-header--brand">
                        <h5 class="modal-title" id="reviewModalTitle">List</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-wrap">
                            <table id="reviewDetailTable" class="table table--lg" style="width:100%;">
                                <thead>
                                    <tr><th>#</th><th>Applicant name</th><th>Application no</th><th>Plot no</th><th>Sector</th><th>Block</th><th>Action</th></tr>
                                </thead>
                                <tbody id="reviewDetailBody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @php
        $dash = [
            'totalProperties' => $totalProperties,
            'entryCount'      => $entryCreationCount,
            'sizeGroups'      => count($sizeCounts),
            'files'           => [
                'uploaded'        => $filesUploadedCount,
                'remaining'       => $filesRemainingCount,
                'server'          => $serverFilesCount,
                'actual'          => $plotFilesCount,
                'serverPlots'     => $serverPlotFoldersCount,
                'serverToday'     => $serverTodayCount,
                'serverYesterday' => $serverYesterdayCount,
                'selectedSectors' => $savedServerSectors,
            ],
            'categories'   => $categories,
            'categoryData' => $categoryData,
            'sectors'      => $sectorSummary,
            'blocks'       => $sectorBlockData,
            // Lets the sector table find a block id from "sectorId|block name"
            'blockIds'     => collect($sectorBlockWiseDetails)
                ->whereNotNull('block_id')
                ->mapWithKeys(fn ($b) => [$b->sector_id . '|' . mb_strtolower(trim($b->block_name)) => $b->block_id]),
            'allotment'    => $allotmentTypeDistribution,
            'ownership'    => $ownershipTypeDistribution,
            'csrf'         => csrf_token(),
            'routes'       => [
                'reviewStats'   => route('data.review.stats'),
                // 0 / 0 is replaced with the clicked sector and block
                'properties'    => route('sectors.properties', ['sector' => 0, 'block' => 0]),
                'entries'       => route('entry.creation.details'),
                'entryStats'    => route('entry.user.stats'),
                'serverFiles'   => route('files.server'),
                'serverSectors' => route('files.server.sectors'),
                'filesChart'    => route('files.server.chart'),
            ],
        ];
    @endphp

    <script>window.DASH = @json($dash);</script>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        'use strict';

        const D = window.DASH;

        /* =====================================================
           1. HELPERS
        ===================================================== */
        const $  = (selector, root = document) => root.querySelector(selector);
        const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
        const num = value => Number(value) || 0;
        const nf  = value => num(value).toLocaleString('en-US');
        const esc = (value, fallback = '-') => String(value ?? fallback).replace(/[&<>"']/g,
            ch => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch]));
        const debounce = (fn, ms = 200) => { let timer; return (...args) => { clearTimeout(timer); timer = setTimeout(() => fn(...args), ms); }; };
        const isNarrow = () => window.matchMedia('(max-width: 767.98px)').matches;
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const scrollToEl = el => el.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth', block: 'start' });

        const toIso = date => new Date(date - date.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
        const longDate = iso => new Date(`${iso}T00:00:00`).toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' });
        const shortDate = value => (value ? String(value).slice(0, 10).split('-').reverse().join('-') : '-');
        const initials = name => String(name || '?').trim().split(/\s+/).slice(0, 2).map(word => word[0]).join('').toUpperCase();

        const getJson = url => fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' } })
            .then(response => { if (!response.ok) throw new Error(`HTTP ${response.status}`); return response.json(); });

        const postJson = (url, body) => fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': D.csrf },
            body: JSON.stringify(body),
        }).then(response => { if (!response.ok) throw new Error(`HTTP ${response.status}`); return response.json(); });

        const emptyRow = (cols, text, cls = '') => `<tr><td colspan="${cols}" class="state-msg ${cls}">${text}</td></tr>`;
        const viewLink = url => `<a href="${esc(url, '#')}" class="ui-btn ui-btn--sm"><i class="bi bi-eye"></i> View</a>`;
        const badge = (value, tone = 'teal') => `<span class="badge badge--${tone}">${nf(value)}</span>`;

        /* Pagination: renders buttons into `el` and calls goTo(page) on click */
        function renderPager(el, data, goTo) {
            const current = data.current_page || 1;
            const last = data.last_page || 1;
            if (last <= 1) { el.innerHTML = ''; el.onclick = null; return; }

            const button = (page, label, { disabled = false, active = false } = {}) =>
                `<button type="button" class="pager__btn" data-page="${page}"${disabled ? ' disabled' : ''}${active ? ' aria-current="page"' : ''}>${label}</button>`;
            const dots = '<button type="button" class="pager__btn" disabled>&hellip;</button>';

            const from = Math.max(1, current - 2);
            const to = Math.min(last, current + 2);
            let html = button(current - 1, '&laquo;', { disabled: current <= 1 });
            if (from > 1) { html += button(1, 1); if (from > 2) html += dots; }
            for (let page = from; page <= to; page++) html += button(page, page, { active: page === current });
            if (to < last) { if (to < last - 1) html += dots; html += button(last, last); }
            html += button(current + 1, '&raquo;', { disabled: current >= last });

            el.innerHTML = html;
            el.onclick = event => {
                const target = event.target.closest('[data-page]');
                if (target && !target.disabled) goTo(Number(target.dataset.page));
            };
        }

        /* =====================================================
           2. LIVE NUMBERS (any element with data-bind="key")
        ===================================================== */
        const store = {
            filesTotal: num(D.files.server),
            serverActualFiles: num(D.files.actual),
            serverToday: num(D.files.serverToday),
            serverYesterday: num(D.files.serverYesterday),
            serverPlots: num(D.files.serverPlots),
            sectorsSelected: (D.files.selectedSectors || []).length,
            entryToday: 0,
            entryYesterday: 0,
            entryTotal: 0,
        };
        function setStat(key, value) {
            store[key] = num(value);
            $$(`[data-bind="${key}"]`).forEach(el => { el.textContent = nf(store[key]); });
        }

        /* =====================================================
           3. CHART SETUP
        ===================================================== */
        const COLORS = { teal: '#234B82', amber: '#B7955C', indigo: '#789BC0', rose: '#9A8990', sky: '#9BB6D4', green: '#7B9690', slate: '#A0ADBD' };
        const CATEGORY_COLORS = { House: COLORS.teal, Commercial: COLORS.amber, Plot: COLORS.indigo };
        const seriesColors = size => Array.from({ length: size }, (_, i) => Object.values(COLORS)[i % 7]);

        Chart.defaults.font.family = "'Plus Jakarta Sans', system-ui, sans-serif";
        Chart.defaults.color = '#4B566B';
        Chart.defaults.borderColor = '#DCE1EA';

        /* Column gradients (dark at the base, lighter at the top) */
        const GRADIENTS = {
            [COLORS.teal]:   ['#1F4280', '#5578AA'],
            [COLORS.amber]:  ['#B7945A', '#D1BC95'],
            [COLORS.indigo]: ['#6E8FB8', '#A2BAD6'],
        };
        function columnFill(chart, hex) {
            const { ctx, chartArea } = chart;
            const pair = GRADIENTS[hex];
            if (!chartArea || !pair) return hex;
            const gradient = ctx.createLinearGradient(0, chartArea.bottom, 0, chartArea.top);
            gradient.addColorStop(0, pair[0]);
            gradient.addColorStop(1, pair[1]);
            return gradient;
        }

        /* Soft teal fill for the area chart */
        function areaFill(chart) {
            const { ctx, chartArea } = chart;
            if (!chartArea) return 'rgba(95, 195, 188, .6)';
            const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
            gradient.addColorStop(0, 'rgba(95, 195, 188, .9)');
            gradient.addColorStop(1, 'rgba(95, 195, 188, .15)');
            return gradient;
        }

        const charts = {};
        function drawChart(key, canvas, config) {
            charts[key]?.destroy();
            charts[key] = new Chart(canvas, config);
            return charts[key];
        }

        /* Writes the value above every column */
        const valueLabels = {
            id: 'valueLabels',
            afterDatasetsDraw(chart) {
                const { ctx } = chart;
                ctx.save();
                ctx.font = "700 12px 'Manrope', sans-serif";
                ctx.fillStyle = '#10222F';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'bottom';
                chart.getDatasetMeta(0).data.forEach((bar, i) => ctx.fillText(nf(chart.data.datasets[0].data[i]), bar.x, bar.y - 4));
                ctx.restore();
            },
        };

        const columnBar = ({ labels, values, colors, onClick, tooltipLabel }) => ({
            type: 'bar',
            data: { labels, datasets: [{ data: values, backgroundColor: ctx => columnFill(ctx.chart, Array.isArray(colors) ? colors[ctx.dataIndex] : colors), borderRadius: 8, barPercentage: .7, categoryPercentage: .85 }] },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: { padding: { top: 22 } },
                onClick: (event, items) => { if (onClick && items.length) onClick(items[0].index); },
                onHover: (event, items) => { event.native.target.style.cursor = onClick && items.length ? 'pointer' : 'default'; },
                plugins: { legend: { display: false }, tooltip: { callbacks: { label: ctx => tooltipLabel(ctx.parsed.y) } } },
                scales: {
                    x: { grid: { display: false }, ticks: { autoSkip: false, maxRotation: 60, minRotation: isNarrow() ? 45 : 0, font: { size: isNarrow() ? 10 : 12 } } },
                    y: { beginAtZero: true, ticks: { precision: 0 } },
                },
            },
            plugins: [valueLabels],
        });

        function doughnut(key, canvas, labels, values, colors) {
            if (!canvas || !labels.length) return;
            drawChart(key, canvas, {
                type: 'doughnut',
                data: { labels, datasets: [{ data: values, backgroundColor: colors, borderColor: '#fff', borderWidth: 2 }] },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '58%',
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 12, padding: 12, font: { size: 11 } } },
                        tooltip: {
                            callbacks: {
                                label: ctx => {
                                    const total = ctx.dataset.data.reduce((sum, v) => sum + num(v), 0);
                                    const pct = total ? (ctx.parsed / total * 100).toFixed(1) : '0.0';
                                    return `${ctx.label}: ${nf(ctx.parsed)} (${pct}%)`;
                                },
                            },
                        },
                    },
                },
            });
        }

        /* =====================================================
           4. DATE RANGE FILTER (shared by every panel)
        ===================================================== */
        const RANGE_LABELS = { all: 'All', today: 'Today', yesterday: 'Yesterday', week: 'Last 7 days', month: 'This month' };

        function rangeDates(range) {
            const from = new Date();
            const to = new Date();
            if (range === 'all') return { start: '', end: '' };
            if (range === 'yesterday') { from.setDate(from.getDate() - 1); to.setDate(to.getDate() - 1); }
            if (range === 'week') from.setDate(from.getDate() - 6);
            if (range === 'month') from.setDate(1);
            return { start: toIso(from), end: toIso(to) };
        }

        function mountRangeFilter(root, { ranges = Object.keys(RANGE_LABELS), onChange }) {
            root.classList.add('filters');
            root.innerHTML = `
                <div class="segmented" role="group" aria-label="Quick date range">
                    ${ranges.map(range => `<button type="button" class="segmented__btn" data-range="${range}">${RANGE_LABELS[range]}<span class="segmented__count" data-count="${range}"></span></button>`).join('')}
                </div>
                <div class="filters__dates">
                    <label>From<input type="date" class="ui-input" data-from></label>
                    <label>To<input type="date" class="ui-input" data-to></label>
                </div>
                <p class="field-error" data-error role="alert"></p>`;

            const from = $('[data-from]', root);
            const to = $('[data-to]', root);
            const error = $('[data-error]', root);
            const buttons = $$('[data-range]', root);

            const values = () => ({ start: from.value, end: to.value });
            const mark = range => buttons.forEach(b => b.classList.toggle('is-active', b.dataset.range === range));
            const isValid = () => {
                const { start, end } = values();
                const ok = !(start && end && end < start);
                error.textContent = ok ? '' : 'The end date must be on or after the start date.';
                return ok;
            };

            function setRange(range, { silent = false } = {}) {
                const { start, end } = rangeDates(range);
                from.value = start;
                to.value = end;
                mark(range);
                isValid();
                if (!silent) onChange(values());
            }
            function setDates(start, end) {
                from.value = start;
                to.value = end;
                mark(null);
                isValid();
            }
            function setCount(range, value) {
                const el = $(`[data-count="${range}"]`, root);
                if (el) el.textContent = nf(value);
            }

            buttons.forEach(b => b.addEventListener('click', () => setRange(b.dataset.range)));
            [from, to].forEach(input => input.addEventListener('change', () => { mark(null); if (isValid()) onChange(values()); }));

            return { values, setRange, setDates, setCount };
        }

        /* =====================================================
           5. PANELS (one data-panel visible at a time)
        ===================================================== */
        const panelEls = $$('[data-panel]');
        let activePanel = null;

        const showPanel = el => { panelEls.forEach(p => { p.hidden = p !== el; }); activePanel = el; };
        const hidePanel = el => { el.hidden = true; if (activePanel === el) activePanel = null; };
        const hideAllPanels = () => { panelEls.forEach(p => { p.hidden = true; }); activePanel = null; };
        const togglePanel = el => { if (activePanel === el) { hidePanel(el); return false; } showPanel(el); return true; };

        const panels = {
            server:  $('#serverPanel'),
            entries: $('#entriesPanel'),
            files:   $('#filesPanel'),
            entry:   $('#entryPanel'),
            sector:  $('#sectorPanel'),
            review:  $('#reviewPanel'),
            size:    $('#sizePanel'),
        };

        /* Expand / collapse block rows (sector tables) */
        document.addEventListener('click', event => {
            if (event.target.closest('a,button')) return;
            const row = event.target.closest('[data-toggle-blocks]');
            if (!row) return;
            const open = row.classList.toggle('is-open');
            $$(`[data-parent="${row.dataset.toggleBlocks}"]`).forEach(child => { child.hidden = !open; });
        });

        /* =====================================================
           6. FILES ON SERVER (folder browser)
        ===================================================== */
        const serverFiles = (() => {
            const body = $('#serverBody');
            const sectorSelect = $('#serverSector');
            const searchInput = $('#serverSearch');
            let searchTimer, pendingRequest;
            const errorEl = $('#serverError');
            const sheet = $('#sectorSheet');
            const choices = $('#sheetChoices');
            const state = { path: '', parent: null, page: 1, sectors: [], selected: (D.files.selectedSectors || []).map(String), request: 0, loading: false };

            const filter = mountRangeFilter($('#serverFilter'), { onChange: () => { state.path = ''; load(1); } });
            filter.setRange('all', { silent: true });

            const rowHtml = row => {
                const open = `data-server-path="${esc(row.path)}"`;
                const icon = row.directory ? 'bi-folder-fill' : 'bi-file-earmark-text';
                const name = row.directory ? `<button type="button" class="link-btn" ${open}>${esc(row.name)}</button>` : esc(row.name);
                const action = row.directory
                    ? `<button type="button" class="ui-btn ui-btn--sm" ${open}>Open</button>`
                    : `<a class="ui-btn ui-btn--sm" href="${esc(row.url)}" target="_blank" rel="noopener">View</a>`;
                return `
                    <tr>
                        <td class="text-start"><i class="bi ${icon}"></i> ${name}</td>
                        <td>${esc(row.sector)}</td>
                        <td>${row.directory ? 'Folder' : 'File'}</td>
                        <td>${row.directory ? nf(row.folders) : '&mdash;'}</td>
                        <td>${row.directory ? nf(row.files) : '&mdash;'}</td>
                        <td>${shortDate(row.modified)}</td>
                        <td>${action}</td>
                    </tr>`;
            };

            function applyResponse(res) {
                state.page = res.current_page;
                state.parent = res.parent;
                state.sectors = res.sectors || [];
                state.selected = res.selected_sectors.map(String);

                const current = sectorSelect.value;
                sectorSelect.innerHTML = '<option value="">All sectors</option>' + state.sectors
                    .filter(s => state.selected.includes(String(s.id)))
                    .map(s => `<option value="${esc(String(s.id))}">${esc(s.name)}</option>`).join('');
                sectorSelect.value = current;
                if (window.jQuery && jQuery.fn.select2) {
                    jQuery(sectorSelect).trigger('change.select2');
                }

                setStat('filesTotal', res.total_files);
                setStat('serverActualFiles', res.actual_files);
                setStat('serverPlots', res.total_plots);
                setStat('serverToday', res.today_files);
                setStat('serverYesterday', res.yesterday_files);
                setStat('sectorsSelected', state.selected.length);
                filter.setCount('today', res.today_files);
                filter.setCount('yesterday', res.yesterday_files);

                $('#serverPath').textContent = res.display_path;
                $('#serverParent').hidden = state.parent === null;

                body.innerHTML = res.data.length
                    ? res.data.map(rowHtml).join('')
                    : emptyRow(7, state.selected.length ? 'No files or folders match these filters.' : 'Add sectors to show their files.');
                renderPager($('#serverPager'), res, page => load(page));
            }

            async function load(page = state.page) {
                const request = ++state.request;
                state.loading = true;
                errorEl.textContent = '';

                const { start, end } = filter.values();
                if (start && end && end < start) { state.loading = false; return; }

                const params = new URLSearchParams({ path: state.path, page });
                if (start) params.set('start', start);
                if (end) params.set('end', end);
                if (sectorSelect.value) params.set('sector', sectorSelect.value);
                if (searchInput.value.trim()) params.set('search', searchInput.value.trim());
                if (pendingRequest) pendingRequest.abort();
                pendingRequest = new AbortController();

                try {
                    const response = await fetch(`${D.routes.serverFiles}?${params}`, {signal:pendingRequest.signal, headers:{Accept:'application/json','X-Requested-With':'XMLHttpRequest'}});
                    if (!response.ok) throw new Error('Server files request failed');
                    const res = await response.json();
                    if (request === state.request) applyResponse(res);
                } catch (error) {
                    if (request !== state.request || error.name === 'AbortError') return;
                    errorEl.textContent = 'Unable to load server files. Check your connection and try again.';
                    body.innerHTML = emptyRow(7, 'Server files could not be loaded.', 'state-msg--error');
                    $('#serverPager').innerHTML = '';
                } finally {
                    if (request === state.request) state.loading = false;
                }
            }

            $('#serverSearchToggle').addEventListener('click', () => {
                const open = searchInput.hidden;
                searchInput.hidden = !open;
                $('#serverSearchToggle').setAttribute('aria-expanded', String(open));
                if (open) searchInput.focus();
                else if (searchInput.value) { searchInput.value = ''; clearTimeout(searchTimer); load(1); }
            });
            searchInput.addEventListener('input', () => {
                clearTimeout(searchTimer);
                ++state.request;
                if (pendingRequest) pendingRequest.abort();
                searchTimer = setTimeout(() => { state.path = ''; load(1); }, 350);
            });
            searchInput.addEventListener('keydown', event => {
                if (event.key === 'Enter') { event.preventDefault(); clearTimeout(searchTimer); state.path = ''; load(1); }
                if (event.key === 'Escape') { searchInput.value = ''; searchInput.hidden = true; $('#serverSearchToggle').setAttribute('aria-expanded','false'); clearTimeout(searchTimer); load(1); }
            });
            /* Folder navigation */
            body.addEventListener('click', event => {
                const target = event.target.closest('[data-server-path]');
                if (!target) return;
                clearTimeout(searchTimer); searchInput.value = '';
                state.path = target.dataset.serverPath;
                load(1);
            });
            $('#serverRoot').addEventListener('click', () => { clearTimeout(searchTimer); searchInput.value = ''; state.path = ''; load(1); });
            $('#serverParent').addEventListener('click', () => { state.path = state.parent || ''; load(1); });
            $('#closeServerPanel').addEventListener('click', () => hidePanel(panels.server));
            if (window.jQuery && jQuery.fn.select2) {
                jQuery(sectorSelect).select2({ placeholder: 'All sectors', width: '210px' });
                jQuery(sectorSelect).on('change', () => { state.path = ''; load(1); });
            } else {
                sectorSelect.addEventListener('change', () => { state.path = ''; load(1); });
            }

            /* Sector picker sheet */
            const sheetApi = {
                show() { $('#sheetSearch').value = ''; sheet.hidden = false; $('#sheetSearch').focus(); },
                hide() { sheet.hidden = true; },
            };
            sheet.addEventListener('click', event => { if (event.target === sheet || event.target.closest('[data-close]')) sheetApi.hide(); });
            document.addEventListener('keydown', event => { if (event.key === 'Escape') sheetApi.hide(); });
            $('#sheetSearch').addEventListener('input', event => {
                const term = event.target.value.toLowerCase();
                $$('label', choices).forEach(label => { label.hidden = !label.textContent.toLowerCase().includes(term); });
            });
            $('#addServerSectors').addEventListener('click', () => {
                choices.innerHTML = state.sectors.map(s => `
                    <label><input type="checkbox" value="${esc(String(s.id))}" ${state.selected.includes(String(s.id)) ? 'checked' : ''}><span>${esc(s.name)}</span></label>`).join('');
                sheetApi.show();
            });
            $('#clearSectors').addEventListener('click', () => { $$('input', choices).forEach(input => { input.checked = false; }); });
            $('#applySectors').addEventListener('click', async () => {
                const apply = $('#applySectors');
                const selected = $$('input:checked', choices).map(input => input.value);
                apply.disabled = true;
                $('#sheetError').textContent = '';
                try {
                    const result = await postJson(D.routes.serverSectors, { sectors: selected });
                    state.selected = result.selected_sectors.map(String);
                    state.request++;
                    sectorSelect.value = '';
                    if (window.jQuery && jQuery.fn.select2) jQuery(sectorSelect).trigger('change.select2');
                    state.path = '';
                    sheetApi.hide();
                    await load(1);
                } catch (error) {
                    $('#sheetError').textContent = 'Unable to save sectors. Please try again.';
                } finally {
                    apply.disabled = false;
                }
            });

            return {
                load,
                isLoading: () => state.loading,
                hasSector: id => state.selected.includes(String(id)),
                openRange(range) {
                    filter.setRange(range, { silent: true });
                    state.path = '';
                    showPanel(panels.server);
                    load(1);
                    scrollToEl(panels.server);
                },
                openSector(id, { start, end }) {
                    filter.setDates(start, end);
                    sectorSelect.value = String(id);
                    if (window.jQuery && jQuery.fn.select2) jQuery(sectorSelect).trigger('change.select2');
                    state.path = '';
                    showPanel(panels.server);
                    load(1);
                    scrollToEl(panels.server);
                },
            };
        })();

        /* =====================================================
           7. FILES BY SECTOR CHART (new)
        ===================================================== */
        const filesChart = (() => {
            const scroll = $('#filesChartScroll');
            const inner = $('#filesChartBox');
            const stateEl = $('#filesChartState');
            const alertEl = $('#filesChartAlert');
            let rows = [];
            let request = 0;

            const filter = mountRangeFilter($('#filesChartFilter'), { onChange: () => load() });

            const describeRange = ({ start, end }) => {
                if (!start && !end) return 'All time';
                if (start && start === end) return longDate(start);
                return `${start ? longDate(start) : 'Beginning'} to ${end ? longDate(end) : 'today'}`;
            };

            function showState(message, isError = false) {
                stateEl.textContent = message;
                stateEl.classList.toggle('state-msg--error', isError);
                stateEl.hidden = false;
                scroll.hidden = true;
            }

            function renderInsights(res) {
                const lead = rows.find(r => r.files > 0);
                $('#insightTotal').textContent = nf(res.total);
                $('#insightLead').textContent = lead ? `${lead.name} (${nf(lead.files)})` : 'None';
                $('#insightSectors').textContent = nf(rows.filter(r => r.files > 0).length);
            }

            function draw() {
                stateEl.hidden = true;
                scroll.hidden = false;
                inner.style.minWidth = `${Math.max(rows.length * 64, 520)}px`;
                drawChart('files', $('#filesChart'), columnBar({
                    labels: rows.map(r => r.name),
                    values: rows.map(r => r.files),
                    colors: rows.map((_, i) => (i === 0 ? COLORS.amber : COLORS.teal)),
                    tooltipLabel: value => `${nf(value)} files`,
                    onClick: index => openSector(rows[index]),
                }));
            }

            function openSector(row) {
                alertEl.textContent = '';
                if (!row || !row.id) return;
                if (!serverFiles.hasSector(row.id)) {
                    alertEl.textContent = `${row.name} is not in your selected sectors. Use "Add sectors" in Files on server to browse its folders.`;
                    return;
                }
                serverFiles.openSector(row.id, filter.values());
            }

            async function load(forceRefresh = false) {
                const id = ++request;
                const range = filter.values();
                if (range.start && range.end && range.end < range.start) return;

                alertEl.textContent = '';
                const params = new URLSearchParams();
                if (range.start) params.set('start', range.start);
                if (range.end) params.set('end', range.end);
                if (forceRefresh) params.set('refresh', '1');
                $('#filesChartSub').textContent = describeRange(range);
                showState('Loading...');

                try {
                    const res = await getJson(`${D.routes.filesChart}?${params}`);
                    if (id !== request) return;
                    rows = res.sectors || [];
                    renderInsights(res);
                    if (rows.length) draw();
                    else showState('No files were added in this date range. Try another range.');
                } catch (error) {
                    if (id !== request) return;
                    rows = [];
                    showState('The chart could not be loaded. Check your connection and refresh.', true);
                }
            }

            $('#filesChartRefresh').addEventListener('click', () => load(true));
            const emptyDocPanel = $('#emptyDocPanel');
            const emptyDocData = @json($emptyDocFolders);
            if (emptyDocPanel) {
                const bodyEl = $('#emptyDocBody');
                const infoEl = $('#emptyDocInfo');
                const prevBtn = $('#emptyDocPrev');
                const nextBtn = $('#emptyDocNext');
                const searchEl = $('#emptyDocSearch');
                const perPage = 10;
                let page = 1;
                let filtered = emptyDocData;

                const renderEmptyDocs = () => {
                    const total = filtered.length;
                    const pages = Math.max(1, Math.ceil(total / perPage));
                    if (page > pages) page = pages;
                    const start = (page - 1) * perPage;
                    const slice = filtered.slice(start, start + perPage);
                    bodyEl.innerHTML = slice.length
                        ? slice.map((item, idx) => `
                            <tr>
                                <td>${start + idx + 1}</td>
                                <td>${esc(item.sector)}</td>
                                <td>${esc(item.block)}</td>
                                <td>${esc(item.folder)}</td>
                                <td class="text-start" style="font-family:monospace;font-size:12px;">${esc(item.path)}</td>
                            </tr>`).join('')
                        : '<tr><td colspan="5" class="text-center">Koi empty PD folder nahi mila.</td></tr>';
                    infoEl.textContent = total ? `Showing ${start + 1}-${Math.min(start + perPage, total)} of ${total} (Page ${page} of ${pages})` : '0 folders';
                    prevBtn.disabled = page <= 1;
                    nextBtn.disabled = page >= pages;
                };

                const togglePanel = (show) => {
                    emptyDocPanel.hidden = !show;
                    if (show) {
                        renderEmptyDocs();
                        emptyDocPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                };
                $('#openEmptyDocModal')?.addEventListener('click', () => togglePanel(emptyDocPanel.hidden));
                $('#openEmptyDocModalChart')?.addEventListener('click', () => togglePanel(emptyDocPanel.hidden));
                $('#closeEmptyDocPanel')?.addEventListener('click', () => togglePanel(false));
                prevBtn?.addEventListener('click', () => { if (page > 1) { page--; renderEmptyDocs(); } });
                nextBtn?.addEventListener('click', () => { page++; renderEmptyDocs(); });
                searchEl?.addEventListener('input', () => {
                    const q = searchEl.value.trim().toLowerCase();
                    filtered = q ? emptyDocData.filter(r =>
                        `${r.sector} ${r.block} ${r.folder} ${r.path}`.toLowerCase().includes(q)
                    ) : emptyDocData;
                    page = 1;
                    renderEmptyDocs();
                });
            }
            return { filter, load, resize: () => charts.files?.resize() };
        })();

        /* =====================================================
           8. FILES STATUS (uploaded / remaining)
        ===================================================== */
        const filesStatus = (() => {
            const body = $('#filesBody');
            const pager = $('#filesPager');

            const highlight = type => $$('[data-files]').forEach(el => el.classList.toggle('is-active', el.dataset.files === type));

            function clear() {
                hidePanel(panels.files);
                highlight(null);
            }

            async function load(type, page = 1) {
                $('#filesTitle').textContent = type === 'uploaded' ? 'Uploaded files' : 'Remaining files';
                body.innerHTML = emptyRow(9, 'Loading...');
                highlight(type);
                try {
                    const res = await getJson(`/files-status/${type}?page=${page}`);
                    const rows = res.data || [];
                    if (!rows.length) { body.innerHTML = emptyRow(9, 'No records found'); pager.innerHTML = ''; return; }
                    const base = ((res.current_page || 1) - 1) * (res.per_page || rows.length);
                    body.innerHTML = rows.map((r, i) => `
                        <tr>
                            <td>${base + i + 1}</td>
                            <td>${esc(r.applicant_name)}</td><td>${esc(r.application_no)}</td><td>${esc(r.plot_no)}</td>
                            <td>${esc(r.sector)}</td><td>${esc(r.block)}</td><td>${esc(r.uploaded_by)}</td><td>${esc(r.uploaded_at)}</td>
                            <td>${viewLink(r.detail_url)}</td>
                        </tr>`).join('');
                    renderPager(pager, res, p => load(type, p));
                } catch (error) {
                    console.error('Files load error:', error);
                    body.innerHTML = emptyRow(9, 'Error loading data', 'state-msg--error');
                }
            }

            $('#closeFilesPanel').addEventListener('click', clear);
            return {
                clear,
                open(type) { showPanel(panels.files); load(type); scrollToEl(panels.files); },
            };
        })();

        /* =====================================================
           9. SECTOR WISE DETAIL (properties table)
        ===================================================== */
        const sectorTable = (() => {
            const state = { page: 1, perPage: 10, query: '' };
            const body = $('#sectorBody');
            const search = $('#sectorSearch');

            const hasCounts = o => num(o.total_properties) || num(o.plot_count) || num(o.house_count) || num(o.commercial_count);
            const countCells = (o, total = num(o.total_properties)) => `<td>${total}</td><td>${num(o.plot_count)}</td><td>${num(o.house_count)}</td><td>${num(o.commercial_count)}</td>`;

            // Properties page URL (block 0 = all blocks of the sector)
            const propertiesUrl = (sectorId, blockId = 0) => D.routes.properties.replace(
                /sectors\/0\/blocks\/0\//,
                `sectors/${encodeURIComponent(sectorId)}/blocks/${encodeURIComponent(blockId)}/`
            ) + '?all=1';
            const link = (label, sectorId, blockId = 0) => `<a href="${esc(propertiesUrl(sectorId, blockId))}" title="View properties">${label}</a>`;
            const countLink = (count, sectorId, blockId = 0) => (num(count) ? link(num(count), sectorId, blockId) : num(count));
            const findBlockId = (sectorId, block) => block.block_id || (D.blockIds || {})[`${sectorId}|${String(block.block ?? '').trim().toLowerCase()}`];

            function sectorRows(s) {
                const blocks = s.block_data || [];
                const key = `sw-${s.id}`;
                const parent = `
                    <tr class="row-toggle${hasCounts(s) ? '' : ' is-empty'}"${blocks.length ? ` data-toggle-blocks="${key}"` : ''}>
                        <td class="text-start">${link(esc(s.name, ''), s.id)}${blocks.length ? '<i class="bi bi-chevron-right row-arrow"></i>' : ''}</td>
                        ${countCells(s, countLink(s.total_properties, s.id))}
                    </tr>`;
                const children = blocks.map(block => {
                    const blockId = findBlockId(s.id, block);
                    const name = esc(block.block, 'Unknown');
                    return `
                    <tr class="row-child${hasCounts(block) ? '' : ' is-empty'}" data-parent="${key}" hidden>
                        <td class="text-start">${blockId ? link(name, s.id, blockId) : name}</td>
                        ${countCells(block, blockId ? countLink(block.total_properties, s.id, blockId) : num(block.total_properties))}
                    </tr>`;
                }).join('');
                return parent + children;
            }

            async function load() {
                body.innerHTML = emptyRow(5, 'Loading...');
                const query = `page=${state.page}&per_page=${state.perPage}&search=${encodeURIComponent(state.query)}`;
                try {
                    const res = await getJson(`/sector-wise-details?${query}`);
                    if (!res || !res.data) { body.innerHTML = emptyRow(5, 'Invalid response', 'state-msg--error'); return; }
                    body.innerHTML = res.data.length ? res.data.map(sectorRows).join('') : emptyRow(5, 'No sectors found');
                    const total = res.total || 0;
                    const start = total ? (res.current_page - 1) * res.per_page + 1 : 0;
                    const end = Math.min(res.current_page * res.per_page, total);
                    $('#sectorInfo').textContent = `Showing ${start} to ${end} of ${total} sectors`;
                    renderPager($('#sectorPager'), res, page => { state.page = page; load(); });
                } catch (error) {
                    console.error('Sector load error:', error);
                    body.innerHTML = emptyRow(5, `Data could not be loaded (${esc(error.message)})`, 'state-msg--error');
                }
            }

            const runSearch = () => { state.query = search.value.trim(); state.page = 1; load(); };
            $('#sectorSearchBtn').addEventListener('click', runSearch);
            search.addEventListener('keydown', event => { if (event.key === 'Enter') runSearch(); });
            $('#sectorPerPage').addEventListener('change', event => { state.perPage = parseInt(event.target.value, 10); state.page = 1; load(); });

            return { load };
        })();

        /* =====================================================
           10. ENTRY CREATION (grouped by date)
        ===================================================== */
        const entryCreation = (() => {
            const body = $('#entryBody'), pager = $('#entryPager');
            let requestId = 0;
            async function load(page = 1) {
                const current = ++requestId;
                const start = $('#entryCorrectionStart').value, end = $('#entryCorrectionEnd').value;
                if (start && end && end < start) {
                    body.innerHTML = '<p class="state-msg state-msg--error">To date must be on or after From date.</p>';
                    pager.innerHTML = ''; return;
                }
                body.innerHTML = '<p class="state-msg">Loading...</p>'; pager.innerHTML = '';
                const params = new URLSearchParams({page, search: $('#entryCorrectionSearch').value.trim()});
                if (start) params.set('start', start);
                if (end) params.set('end', end);
                try {
                    const res = await getJson(`${D.routes.entries}?${params}`);
                    if (current !== requestId) return;
                    let number = (res.current_page - 1) * res.per_page;
                    const dates = Object.keys(res.groups || {});
                    body.innerHTML = dates.length ? dates.map(date => `
                        <div class="date-group"><div class="date-group__head"><span><i class="bi bi-calendar3"></i> ${esc(date)}</span></div>
                        <div class="table-wrap"><table class="table table--md">
                            <thead><tr><th>#</th><th>User</th><th>Applicant name</th><th>Plot no</th><th>Sector</th><th>Block</th><th>Updated date</th><th>Action</th></tr></thead>
                            <tbody>${res.groups[date].map(r => `<tr><td>${++number}</td><td>${esc(r.user_name)}</td><td>${esc(r.applicant_name)}</td><td>${esc(r.plot_no)}</td><td>${esc(r.sector)}</td><td>${esc(r.block)}</td><td>${esc(r.date)}</td><td>${viewLink(r.detail_url)}</td></tr>`).join('')}</tbody>
                        </table></div></div>`).join('') : '<p class="state-msg">No records match these filters.</p>';
                    renderPager(pager, res, next => load(next));
                } catch (error) {
                    if (current !== requestId) return;
                    body.innerHTML = '<p class="state-msg state-msg--error">Data could not be loaded.</p>';
                }
            }
            $('#entryCorrectionFilters').addEventListener('submit', event => { event.preventDefault(); load(); });
            $('#entryCorrectionSearch').addEventListener('input', debounce(() => load(), 400));
            $('#entryCorrectionReset').addEventListener('click', () => { $('#entryCorrectionFilters').reset(); load(); });
            return { load };
        })();

        /* =====================================================
           11. ENTRIES (stats by sector, block and user)
        ===================================================== */
        const entryStats = (() => {
            const sectorBody = $('#entriesSectorBody');
            const usersBody = $('#entriesUsersBody');
            let request = 0;
            let appliedRange = {};

            const filter = mountRangeFilter($('#entriesFilter'), { onChange: () => load() });

            const sectorRows = s => {
                const key = `es-${esc(s.sector_id ?? 'x')}`;
                const blocks = s.blocks || [];
                return `
                    <tr class="row-toggle" data-toggle-blocks="${key}">
                        <td class="text-start">${esc(s.sector_name)}<i class="bi bi-chevron-right row-arrow"></i></td>
                        <td><button type="button" class="badge badge--info" data-entry-sector="${esc(s.sector_id ?? '')}" data-entry-title="${esc(s.sector_name)} — Total entries" aria-label="View entries for ${esc(s.sector_name)}">${nf(s.entries)}</button></td>
                    </tr>` + blocks.map(b => `
                    <tr class="row-child" data-parent="${key}" hidden>
                        <td class="text-start">${esc(b.block_name)}</td>
                        <td><button type="button" class="badge badge--info" data-entry-sector="${esc(s.sector_id ?? '')}" data-entry-block="${esc(b.block_id ?? '')}" data-entry-title="${esc(s.sector_name)} / ${esc(b.block_name)} — Total entries" aria-label="View entries for ${esc(b.block_name)}">${nf(b.entries)}</button></td>
                    </tr>`).join('');
            };

            const userRow = u => `
                <tr>
                    <td class="text-start"><div class="person"><span class="avatar">${esc(initials(u.user_name))}</span><strong>${esc(u.user_name)}</strong></div></td>
                    <td>${nf(u.today)}</td><td>${nf(u.yesterday)}</td><td>${badge(u.entries)}</td>
                </tr>`;

            function drawCharts(res) {
                const topSectors = (res.sectors || []).slice(0, 8);
                drawChart('entriesSector', $('#entriesSectorChart'), columnBar({
                    labels: topSectors.map(s => s.sector_name),
                    values: topSectors.map(s => s.entries),
                    colors: COLORS.indigo,
                    tooltipLabel: value => `${nf(value)} entries`,
                }));

                const days = (res.dates || []).slice(0, 30).reverse();
                const axis = { grid: { display: false }, border: { display: true, color: '#1F3342', width: 2 } };
                drawChart('entriesDay', $('#entriesDayChart'), {
                    type: 'line',
                    data: {
                        labels: days.map(d => shortDate(d.date).slice(0, 5)),
                        datasets: [{
                            data: days.map(d => d.entries),
                            fill: true,
                            tension: 0,
                            borderColor: COLORS.teal,
                            borderWidth: 2,
                            backgroundColor: ctx => areaFill(ctx.chart),
                            pointRadius: days.length < 3 ? 4 : 0,
                            pointHoverRadius: 5,
                            pointBackgroundColor: COLORS.teal,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: { display: false },
                            tooltip: { callbacks: { title: items => shortDate(days[items[0].dataIndex].date), label: ctx => `${nf(ctx.parsed.y)} entries` } },
                        },
                        scales: {
                            x: { ...axis, ticks: { maxTicksLimit: isNarrow() ? 6 : 10, maxRotation: 0 } },
                            y: { ...axis, beginAtZero: true, ticks: { precision: 0 } },
                        },
                    },
                });
            }

            async function load() {
                const id = ++request;
                const { start, end } = filter.values();
                if (start && end && end < start) return;

                const params = new URLSearchParams({ today: toIso(new Date()) });
                if (start) params.set('start', start);
                if (end) params.set('end', end);
                usersBody.innerHTML = emptyRow(4, 'Loading...');
                sectorBody.innerHTML = emptyRow(2, 'Loading...');

                try {
                    const res = await getJson(`${D.routes.entryStats}?${params}`);
                    if (id !== request) return;

                    $('#entriesTotal').textContent = nf(res.total);
                    filter.setCount('today', res.today_total);
                    filter.setCount('yesterday', res.yesterday_total);
                    setStat('entryToday', res.today_total);
                    setStat('entryYesterday', res.yesterday_total);
                    setStat('entryTotal', res.all_total);

                    sectorBody.innerHTML = (res.sectors || []).map(sectorRows).join('') || emptyRow(2, 'No entries for these dates.');
                    usersBody.innerHTML = (res.data || []).map(userRow).join('') || emptyRow(4, 'No completed entries for these dates.');
                    appliedRange = {...filter.values()};
                drawCharts(res);
                } catch (error) {
                    if (id !== request) return;
                    console.error('Entry stats error:', error);
                    sectorBody.innerHTML = emptyRow(2, 'Entries could not be loaded. Try again.', 'state-msg--error');
                    usersBody.innerHTML = '';
                }
            }

            return { filter, load, range: () => ({...appliedRange}) };
        })();

        /* =====================================================
           12. DATA REVIEW (QA users + detail modal)
        ===================================================== */
        const review = (() => {
            const body = $('#reviewBody');
            const detailBody = $('#reviewDetailBody');
            const modalElement = $('#reviewModal');
            const dashboardStyle = getComputedStyle($('.dash'));
            ['--ink','--ink-soft','--ink-mute','--surface','--surface-alt','--line','--line-soft','--teal','--teal-deep','--teal-wash','--radius-lg','--radius-md'].forEach(key => modalElement.style.setProperty(key, dashboardStyle.getPropertyValue(key)));
            document.body.appendChild(modalElement);
            let modalPreviousFocus = null;
            const modal = {
                show() {
                    modalPreviousFocus = document.activeElement;
                    modalElement.hidden = false;
                    modalElement.setAttribute('aria-hidden', 'false');
                    document.body.classList.add('modal-open');
                    modalElement.dispatchEvent(new Event('shown.bs.modal'));
                },
                hide() {
                    modalElement.hidden = true;
                    modalElement.setAttribute('aria-hidden', 'true');
                    document.body.classList.remove('modal-open');
                    modalElement.dispatchEvent(new Event('hidden.bs.modal'));
                    if (modalPreviousFocus) modalPreviousFocus.focus();
                }
            };
            modalElement.querySelector('[data-bs-dismiss="modal"]').addEventListener('click', () => modal.hide());
            modalElement.addEventListener('click', event => { if (event.target === modalElement) modal.hide(); });
            modalElement.addEventListener('keydown', event => { if (event.key === 'Escape') modal.hide(); });
            document.addEventListener('click', event => {
                const target = event.target.closest('#entriesSectorBody [data-entry-sector]');
                if (!target) return;
                event.preventDefault();
                event.stopPropagation();
                const range = entryStats.range();
                const extra = {sector_id: target.dataset.entrySector, entry_start: range.start || '', entry_end: range.end || ''};
                if (target.hasAttribute('data-entry-block')) { extra.block_scope = 1; extra.block_id = target.dataset.entryBlock; }
                openDetail('all', 'entries', target.dataset.entryTitle, extra);
            }, true);

            const countCell = (user, type, label, value, tone) => `
                <td><button type="button" class="badge badge--${tone}" data-uid="${esc(user.is_summary ? 'all' : user.id)}" data-type="${type}" data-title="${esc(user.name, '')} - ${label}">${nf(value)}</button></td>`;

            async function load() {
                body.innerHTML = emptyRow(7, 'Loading...');
                try {
                    const res = await getJson(D.routes.reviewStats);
                    const rows = res.data || [];
                    if (!rows.length) { body.innerHTML = emptyRow(7, 'No QA users found'); return; }
                    body.innerHTML = rows.map(u => `
                        <tr>
                            <td><strong>${esc(u.name)}</strong></td>
                            <td>${esc(u.sectors)}</td>
                            <td>${u.assigned_blocks ? esc(u.assigned_blocks) : '<span class="note">No blocks assigned</span>'}</td>
                            ${countCell(u, 'forms', 'Total forms in sectors', u.sector_total_forms, 'info')}
                            ${countCell(u, 'checked', 'Total checked', u.total_checked, 'info')}
                            ${countCell(u, 'verified', 'Verified', u.verified, 'ok')}
                            ${countCell(u, 'issue', 'Issue', u.issue, 'bad')}
                        </tr>`).join('');
                } catch (error) {
                    console.error('Review stats error:', error);
                    body.innerHTML = emptyRow(7, 'Error loading data', 'state-msg--error');
                }
            }

            let detailTable = null;
            let detailSelection = {};
            function openDetail(userId, type, title, extra = {}) {
                sessionStorage.setItem('dataReviewState', JSON.stringify({ userId, type, title, extra }));
                detailSelection = {user_id: userId, type, ...extra};
                $('#reviewModalTitle').textContent = title;
                modal.show();
                if (detailTable) { detailTable.search('').order([[0,'desc']]).ajax.reload(); return; }
                const text = jQuery.fn.dataTable.render.text();
                detailTable = jQuery('#reviewDetailTable').DataTable({
                    serverSide: true, processing: true, autoWidth: false,
                    pageLength: 10, lengthMenu: [10,25,50,100], searchDelay: 400,
                    order: [[0,'desc']],
                    dom: '<"review-table-tools"lf>rt<"review-table-footer"ip>',
                    ajax: {url: '/data-review-details', data: function (data) { Object.assign(data, detailSelection); }},
                    columns: [
                        {data:'number', orderable:false, searchable:false},
                        {data:'applicant_name', render:text}, {data:'application_no', render:text},
                        {data:'plot_no', render:text}, {data:'sector', render:text}, {data:'block', render:text},
                        {data:'detail_url', orderable:false, searchable:false, render:function (url) { return viewLink(url); }}
                    ],
                    language: { search:'Search forms:', searchPlaceholder:'Applicant, plot, sector or user', emptyTable:'No forms found.' }
                });
            }
            $('#reviewModal').addEventListener('shown.bs.modal', () => { if (detailTable) detailTable.columns.adjust(); });

            body.addEventListener('click', event => {
                const target = event.target.closest('[data-uid]');
                if (target) openDetail(target.dataset.uid, target.dataset.type, target.dataset.title);
            });
            $('#reviewModal').addEventListener('hidden.bs.modal', () => sessionStorage.removeItem('dataReviewState'));

            // Coming back from a detail page: reopen the same modal
            window.addEventListener('pageshow', () => {
                const raw = sessionStorage.getItem('dataReviewState');
                if (!raw) return;
                try {
                    const saved = JSON.parse(raw);
                    showPanel(saved.type === 'entries' ? panels.entries : panels.review);
                    if (saved.type === 'entries') entryStats.load(); else load();
                    openDetail(saved.userId, saved.type, saved.title, saved.extra || {});
                } catch (error) { /* ignore a corrupt saved state */ }
            });

            return { load, openDetail };
        })();

        /* =====================================================
           13. KPI CARDS + TABS
        ===================================================== */
        const statHtml = ({ label, bind, value, action, files }) => {
            const content = `${esc(label)} <b${bind ? ` data-bind="${bind}"` : ''}>${nf(bind ? store[bind] : value)}</b>`;
            if (!action) return `<span class="kpi__stat">${content}</span>`;
            return `<button type="button" class="kpi__stat" data-action="${action}"${files ? ` data-files="${files}"` : ''}>${content}</button>`;
        };

        const kpiHtml = ({ tone, icon, title, value, bind, caption, meter, verification = false, stats = [], actions = [] }) => `
            <article class="kpi kpi--${tone}${verification ? ' kpi--verification' : ''}">
                <header class="kpi__head">
                    <span class="kpi__icon"><i class="bi bi-${icon}"></i></span>
                    <h3 class="kpi__title">${esc(title)}</h3>
                </header>
                ${verification ? '<div class="verification-intro"><span class="verification-emblem" aria-hidden="true"><i class="bi bi-clipboard-check"></i></span><div><strong>Review</strong><span>Accurate records, better decisions</span></div></div>' : `<p class="kpi__value"${bind ? ` data-bind="${bind}"` : ''}>${value}</p>`}
                ${caption ? `<p class="kpi__caption">${esc(caption)}</p>` : ''}
                ${meter === undefined ? '' : `<div class="meter" role="img" aria-label="${meter}% uploaded"><div class="meter__bar" style="width:${meter}%"></div></div>`}
                ${stats.length ? `<div class="kpi__stats">${stats.map(statHtml).join('')}</div>` : ''}
                ${actions.length ? `<div class="kpi__actions">${actions.map(a => `<button type="button" class="kpi__link" data-action="${a.action}">${esc(a.label)} <i class="bi bi-chevron-right"></i></button>`).join('')}</div>` : ''}
            </article>`;

        const scanningStackCards = () => [
            {title:'Files on server',bind:'filesTotal',action:'server-all',label:'Explore folders',icon:'folder2-open',today:'serverToday',yesterday:'serverYesterday'},
            {title:'Entries',bind:'entryTotal',action:'entries',label:'View entries',icon:'journal-check',today:'entryToday',yesterday:'entryYesterday'}
        ].map(card => `<article class="scan-stack">
            <div class="scan-stack__content"><h3>${card.title}</h3><strong class="scan-stack__value" data-bind="${card.bind}">${nf(store[card.bind])}</strong>
                <div class="scan-stack__stats"><span>Today <b data-bind="${card.today}">${nf(store[card.today])}</b></span><span>Yesterday <b data-bind="${card.yesterday}">${nf(store[card.yesterday])}</b></span></div>
            </div>
            <button type="button" class="scan-stack__action" data-action="${card.action}"><i class="bi bi-${card.icon}" aria-hidden="true"></i>${card.label}</button>
        </article>`);

        const cardSets = {
            scanning: () => [
                kpiHtml({
                    tone: 'teal', icon: 'hdd-stack', title: 'Files on server', bind: 'filesTotal', value: nf(store.filesTotal),
                    caption: 'Property document files found',
                    stats: [
                        { label: 'Today', bind: 'serverToday', action: 'server-today' },
                        { label: 'Yesterday', bind: 'serverYesterday', action: 'server-yesterday' },
                        { label: 'Sectors selected', bind: 'sectorsSelected' },
                    ],
                    actions: [{ label: 'Browse folders', action: 'server-all' }],
                }),
                kpiHtml({
                    tone: 'indigo', icon: 'journal-check', title: 'Entries', bind: 'entryTotal', value: nf(store.entryTotal),
                    caption: 'Total entries recorded',
                    stats: [
                        { label: 'Today', bind: 'entryToday' },
                        { label: 'Yesterday', bind: 'entryYesterday' },
                    ],
                    actions: [{ label: 'Sector and block details', action: 'entries' }],
                }),
            ],
            properties: () => {
                const uploaded = num(D.files.uploaded);
                const remaining = num(D.files.remaining);
                const total = uploaded + remaining;
                return [
                    kpiHtml({
                        tone: 'teal', icon: 'buildings', title: 'Properties', value: nf(D.totalProperties), caption: 'Registered properties',
                        actions: [{ label: 'Sector wise detail', action: 'sector-detail' }],
                    }),
                    kpiHtml({
                        tone: 'indigo', icon: 'rulers', title: 'Property size', value: nf(D.sizeGroups), caption: 'Size groups',
                        actions: [{ label: 'Size wise breakdown', action: 'size' }],
                    }),
                    kpiHtml({
                        tone: 'amber', icon: 'shield-check', title: 'Data Verification', verification: true, caption: '',
                        actions: [{ label: 'Entry correction', action: 'entry' }, { label: 'Data review', action: 'review' }],
                    }),
                    kpiHtml({
                        tone: 'slate', icon: 'cloud-arrow-up', title: 'Files status', value: `${total ? Math.round(uploaded / total * 100) : 0}%`, caption: 'Files uploaded',
                        meter: total ? Math.round(uploaded / total * 100) : 0,
                        stats: [
                            { label: 'Uploaded', value: uploaded, action: 'uploaded', files: 'uploaded' },
                            { label: 'Remaining', value: remaining, action: 'remaining', files: 'remaining' },
                        ],
                    }),
                ];
            },
        };

        cardSets.overview = () => [...cardSets.scanning(), cardSets.properties()[2], cardSets.properties()[3]];

        const actions = {
            'sector-detail': () => { if (togglePanel(panels.sector)) sectorTable.load(); },
            size: () => { panels.size.hidden = !panels.size.hidden; },
            entries: () => { if (togglePanel(panels.entries)) { entryStats.load(); scrollToEl(panels.entries); } },
            review: () => { if (togglePanel(panels.review)) review.load(); },
            entry: () => { filesStatus.clear(); if (togglePanel(panels.entry)) { entryCreation.load(); scrollToEl(panels.entry); } },
            uploaded: () => filesStatus.open('uploaded'),
            remaining: () => filesStatus.open('remaining'),
            'server-all': () => serverFiles.openRange('all'),
            'server-today': () => serverFiles.openRange('today'),
            'server-yesterday': () => serverFiles.openRange('yesterday'),
        };
        $('#overviewSummary').addEventListener('click', event => {
            const target = event.target.closest('[data-overview-action]');
            if (target) actions[target.dataset.overviewAction]?.();
        });
        $('#kpiGrid').addEventListener('click', event => {
            const target = event.target.closest('[data-action]');
            if (target) actions[target.dataset.action]?.();
        });

        const tabs = (() => {
            const buttons = $$('#dashTabs [data-tab]');
            let active = null;

            function activate(name) {
                active = name;
                $('.hero__title').textContent = name === 'overview' ? 'Overview' : name === 'scanning' ? 'Scanning' : 'Properties';
                buttons.forEach(b => b.setAttribute('aria-selected', String(b.dataset.tab === name)));
                hideAllPanels();
                filesStatus.clear();
                panels.size.hidden = true;
                $('#kpiGrid').classList.toggle('kpi-grid--pair', name === 'scanning');
                $('#kpiGrid').innerHTML = (name === 'scanning' ? scanningStackCards() : cardSets[name]()).join('');
                $$('[data-tab-only]').forEach(el => { el.hidden = el.dataset.tabOnly !== name; });
                if (name === 'scanning') filesChart.resize();
            }

            buttons.forEach(b => b.addEventListener('click', () => { if (!b.disabled) activate(b.dataset.tab); }));
            return { activate, current: () => active };
        })();

        /* =====================================================
           14. PROPERTY CHARTS
        ===================================================== */
        doughnut('category', $('#categoryChart'), ['House', 'Commercial', 'Plot'],
            [num(D.categoryData.House), num(D.categoryData.Commercial), num(D.categoryData.Plot)],
            [CATEGORY_COLORS.House, CATEGORY_COLORS.Commercial, CATEGORY_COLORS.Plot]);

        const allotmentLabels = Object.keys(D.allotment || {});
        doughnut('allotment', $('#allotmentChart'), allotmentLabels, Object.values(D.allotment || {}).map(num), seriesColors(allotmentLabels.length));

        const ownershipLabels = Object.keys(D.ownership || {});
        doughnut('ownership', $('#ownershipChart'), ownershipLabels, Object.values(D.ownership || {}).map(num), seriesColors(ownershipLabels.length));

        /* Sector wise grouped bar (click a sector to see its blocks) */
        const sectorBar = (() => {
            const inner = $('#barInner');
            const backBtn = $('#barBack');
            let view = { type: 'sector' };

            const datasets = (items, getValue) => D.categories.map(category => ({
                label: category,
                data: items.map(item => num(getValue(item, category))),
                backgroundColor: CATEGORY_COLORS[category] || COLORS.slate,
                borderRadius: 4,
                barPercentage: .8,
                categoryPercentage: .8,
            }));

            function draw(labels, sets, { onClick = null, tooltipTitle = null } = {}) {
                // Many labels: let the chart scroll horizontally so every label stays readable
                inner.style.minWidth = `${labels.length * (isNarrow() ? 64 : 40)}px`;
                drawChart('sectorBar', $('#barChart'), {
                    type: 'bar',
                    data: { labels, datasets: sets },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        onClick: (event, items) => { if (onClick && items.length) onClick(items[0].index); },
                        onHover: (event, items) => { event.native.target.style.cursor = onClick && items.length ? 'pointer' : 'default'; },
                        plugins: {
                            legend: { position: 'top', labels: { boxWidth: 12, font: { size: isNarrow() ? 11 : 13 } } },
                            tooltip: { mode: 'index', intersect: false, callbacks: tooltipTitle ? { title: tooltipTitle } : {} },
                        },
                        scales: {
                            x: { grid: { display: false }, ticks: { autoSkip: false, maxRotation: 60, minRotation: isNarrow() ? 45 : 0, font: { size: isNarrow() ? 10 : 12 } } },
                            y: { beginAtZero: true, ticks: { precision: 0 } },
                        },
                    },
                });
            }

            function showSectors() {
                view = { type: 'sector' };
                $('#barTitle').textContent = 'Sector wise properties';
                backBtn.hidden = true;
                draw(D.sectors.map(s => s.name), datasets(D.sectors, (s, category) => (s.counts || {})[category]),
                    { onClick: i => D.sectors[i] && showBlocks(D.sectors[i].id, D.sectors[i].name) });
            }

            function showBlocks(sectorId, sectorName) {
                view = { type: 'block', id: sectorId, name: sectorName };
                $('#barTitle').textContent = `${sectorName}: block wise properties`;
                backBtn.hidden = false;
                const blocks = (D.blocks[sectorId] || {}).blocks || {};
                const names = Object.keys(blocks);
                if (!names.length) { draw(['No blocks found'], []); return; }
                draw(names, datasets(names, (name, category) => blocks[name][category]), { tooltipTitle: items => `Block ${items[0].label}` });
            }

            backBtn.addEventListener('click', showSectors);

            // Redraw when the screen switches between mobile and desktop sizing
            let wasNarrow = isNarrow();
            window.addEventListener('resize', debounce(() => {
                if (isNarrow() === wasNarrow) return;
                wasNarrow = isNarrow();
                if (view.type === 'block') showBlocks(view.id, view.name); else showSectors();
            }));

            return { show: showSectors };
        })();

        /* =====================================================
           15. INIT
        ===================================================== */
        $('#todayLabel').textContent = new Date().toLocaleDateString('en-GB', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });

        tabs.activate('overview');
        sectorBar.show();
        serverFiles.load(1);
        entryStats.filter.setRange('today');   // also fills the Entries card
        filesChart.filter.setRange('today');   // new chart: today's files by sector

        // Keep the server numbers fresh while the Scanning tab is open
        setInterval(() => {
            if (!document.hidden && ['overview', 'scanning'].includes(tabs.current()) && !serverFiles.isLoading()) serverFiles.load();
        }, 30000);
    });
    </script>

</x-app-layout>
