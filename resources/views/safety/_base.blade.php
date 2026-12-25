<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css">
<style>
    .main-content:has(.sf-wrap) { padding: 20px; }

    .sf-wrap {
        position: relative;
        height: calc(100vh - 110px);
        min-height: 560px;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
        background: #dfe9ec;
        font-family: Arial, sans-serif;
        color: #2d3b45;
    }
    #sfMap { position: absolute; inset: 0; z-index: 1; }

    .sf-search {
        position: absolute; top: 16px; left: 16px; z-index: 500;
        display: flex; align-items: center; gap: 8px;
        width: min(420px, calc(100% - 32px));
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(6px);
        border-radius: 999px;
        padding: 6px 8px 6px 18px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.14);
    }
    .sf-search input { flex: 1; border: 0; background: transparent; font-size: 15px; outline: none; color: #2d3b45; min-width: 0; }
    .sf-search button {
        border: 0; background: #2f7d86; color: #fff; border-radius: 50%;
        width: 34px; height: 34px; cursor: pointer; font-size: 16px;
    }

    .sf-locate {
        position: absolute; left: 16px; bottom: 104px; z-index: 500;
        width: 40px; height: 40px; border-radius: 50%; border: 0; cursor: pointer;
        background: #2f7d86; color: #fff; font-size: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
    }

    .sf-panel {
        position: absolute; top: 16px; right: 16px; z-index: 500;
        width: 350px; max-width: calc(100% - 32px); max-height: calc(100% - 32px); overflow: auto;
        background: rgba(255, 255, 255, 0.93);
        backdrop-filter: blur(8px);
        border-radius: 18px; padding: 16px 18px;
        box-shadow: 0 6px 24px rgba(0, 0, 0, 0.18);
    }
    .sf-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; }
    .sf-head h2 { margin: 0; font-size: 18px; font-weight: 600; }
    .sf-badge { background: #d9e6e8; border-radius: 999px; padding: 4px 16px; font-size: 13px; }
    .sf-tabs { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 10px; }
    .sf-tab {
        flex: 1 1 auto; border: 0; border-radius: 10px; padding: 7px 10px; cursor: pointer; white-space: nowrap;
        background: #eef3f4; color: #2d3b45; font-size: 12.5px;
    }
    .sf-tab.on { background: #2f7d86; color: #fff; }

    .sf-field { margin: 12px 0; }
    .sf-label { display: flex; align-items: center; justify-content: space-between; gap: 8px; font-size: 15px; margin-bottom: 6px; }
    .sf-label span.ic {
        display: inline-flex; align-items: center; justify-content: center;
        width: 28px; height: 28px; border-radius: 8px; background: #d9e6e8; margin-right: 8px; font-size: 14px;
    }
    .sf-label .lt { display: flex; align-items: center; }
    .sf-toggle button { border: 0; background: #eef3f4; padding: 3px 9px; font-size: 12px; cursor: pointer; }
    .sf-toggle button:first-child { border-radius: 6px 0 0 6px; }
    .sf-toggle button:last-child { border-radius: 0 6px 6px 0; }
    .sf-toggle button.on { background: #b9d3d6; }

    .sf-input, .sf-select, .sf-textarea {
        width: 100%; border: 0; border-bottom: 1px solid #b8c4c7; background: #eef3f4;
        border-radius: 8px 8px 0 0; padding: 9px 10px; font-size: 14px; color: #2d3b45; font-family: inherit;
    }
    .sf-textarea { min-height: 84px; resize: vertical; }
    .sf-time { display: flex; align-items: center; gap: 8px; background: #eef3f4; border-radius: 8px; padding: 8px 10px; }
    .sf-time input, .sf-time select {
        width: 56px; text-align: center; border: 0; border-bottom: 1px solid #9fb0b4;
        background: transparent; font-size: 18px; color: #2d3b45; padding: 4px 0;
    }
    .sf-time b { font-size: 20px; }

    .sf-btn {
        width: 100%; border: 0; border-radius: 12px; padding: 11px; cursor: pointer;
        background: #2f7d86; color: #fff; font-size: 15px; margin-top: 6px;
    }
    .sf-btn.alt { background: #eef3f4; color: #2d3b45; }
    .sf-btn:disabled { opacity: 0.6; cursor: wait; }
    .sf-msg { margin-top: 10px; font-size: 13px; min-height: 18px; }
    .sf-msg.err { color: #b3261e; }
    .sf-msg.ok { color: #1b6b3a; }

    .sf-list { list-style: none; margin: 0; padding: 0; }
    .sf-item { background: #eef3f4; border-radius: 10px; padding: 10px 12px; margin-bottom: 8px; font-size: 13.5px; cursor: pointer; }
    .sf-item small { display: block; color: #66787d; margin-top: 3px; }
    .sf-item .row { display: flex; gap: 6px; margin-top: 8px; }
    .sf-item .row button { flex: 1; border: 0; border-radius: 8px; padding: 6px; cursor: pointer; font-size: 12.5px; background: #d9e6e8; }
    .sf-item .row button.danger { background: #f6d6d3; color: #8a1d16; }
    .sf-item .row button.good { background: #cfe8d6; color: #1b5e33; }
    .sf-status { float: right; font-size: 11px; padding: 2px 8px; border-radius: 999px; background: #e1e7e8; }
    .sf-status.verified { background: #cfe8d6; color: #1b5e33; }
    .sf-status.pending { background: #fff0c9; color: #7a5a00; }
    .sf-status.rejected { background: #f6d6d3; color: #8a1d16; }
    .sf-empty { color: #66787d; font-size: 13px; padding: 6px 2px; }

    .sf-check { display: flex; align-items: center; gap: 8px; background: #eef3f4; border-radius: 8px; padding: 9px 10px; font-size: 14px; margin-bottom: 8px; }

    .sf-overview {
        position: absolute; left: 70px; bottom: 16px; z-index: 500;
        width: 400px; max-width: calc(100% - 100px);
        background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(8px);
        border-radius: 18px; padding: 14px 16px; box-shadow: 0 6px 24px rgba(0, 0, 0, 0.18);
    }
    .sf-overview .top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
    .sf-overview h3 { margin: 0; font-size: 16px; font-weight: 600; }
    .sf-overview select { border: 1px solid #2d3b45; border-radius: 999px; padding: 4px 10px; background: transparent; font-size: 13px; }
    .sf-bars { display: flex; align-items: flex-end; gap: 6px; height: 130px; border-bottom: 1px solid #2d3b45; }
    .sf-bar { flex: 1; display: flex; flex-direction: column; justify-content: flex-end; align-items: center; height: 100%; }
    .sf-bar i { display: block; width: 100%; border-radius: 4px 4px 0 0; min-height: 2px; }
    .sf-bar em { font-style: normal; font-size: 11px; margin-bottom: 2px; }
    .sf-bar-labels { display: flex; gap: 6px; margin-top: 4px; }
    .sf-bar-labels span { flex: 1; text-align: center; font-size: 10.5px; color: #66787d; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }


    .sf-gemini {
        display: inline-block; margin-top: 8px; padding: 7px 16px; cursor: pointer; font-size: 13.5px; color: #2d3b45;
        border: 2px solid transparent; border-radius: 999px;
        background: linear-gradient(#fff, #fff) padding-box, linear-gradient(90deg, #f6d365, #8fb4ff, #f68b8b) border-box;
    }
    .sf-gemini:disabled { opacity: 0.6; cursor: wait; }

    .sf-legend { display: flex; align-items: center; gap: 8px; font-size: 12px; color: #66787d; margin: 4px 0 8px; }
    .sf-legend-bar { flex: 1; height: 10px; border-radius: 999px; background: linear-gradient(90deg, #ffe08a, #ffb347, #f0603a, #c1272d, #7b1fa2); }

    .rq-check { display: flex; gap: 8px; align-items: flex-start; margin-top: 8px; font-size: 13px; }
    .rq-count { display: inline-block; min-width: 18px; margin-left: 6px; padding: 0 6px; border-radius: 999px; background: #c1272d; color: #fff; font-size: 11px; font-weight: 700; }
    .rk-me { background: #e4eff1; border-radius: 12px; padding: 10px 12px; font-size: 14px; margin-bottom: 10px; }
    .rk-me small { display: block; color: #66787d; margin-top: 4px; }
    .rk-self { background: #e4eff1; }
    .rk-note { font-size: 12px; color: #66787d; margin-top: 10px; }
    .rk-badge { display: inline-block; font-size: 11px; font-weight: 700; color: #fff; border-radius: 999px; padding: 1px 9px; margin-left: 4px; }
    .rk-badge.bronze { background: #b8742a; }
    .rk-badge.silver { background: #8d99a6; }
    .rk-badge.gold { background: #d4a017; }

    .sf-field { position: relative; }
    .sf-suggest {
        position: absolute; left: 0; right: 0; top: 100%; z-index: 600;
        margin: 2px 0 0; padding: 4px 0; list-style: none;
        background: #fff; border-radius: 12px; box-shadow: 0 6px 20px rgba(0, 0, 0, 0.22);
        max-height: 240px; overflow-y: auto; text-align: left;
    }
    .sf-suggest[hidden] { display: none; }
    .sf-suggest li { padding: 8px 14px; font-size: 13px; line-height: 1.35; color: #2d3b45; cursor: pointer; }
    .sf-suggest li:hover, .sf-suggest li.on { background: #e4eff1; }
    .sf-search .sf-suggest { left: 8px; right: 8px; top: calc(100% + 4px); }
    .sf-input:not([readonly]) { outline: none; }
    .sf-input:focus { background: #e4eff1; border-bottom-color: #2f7d86; }

    .flatpickr-calendar { z-index: 2000 !important; }

    @media (max-width: 820px) {
        .sf-panel { width: calc(100% - 32px); top: auto; bottom: 16px; max-height: 55%; }
        .sf-overview { display: none; }
        .sf-locate { bottom: auto; top: 76px; }
    }
</style>
