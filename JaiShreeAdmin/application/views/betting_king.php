<style>
  .bk-panel-wrapper {
    display: flex;
    flex-direction: column;
    height: calc(100vh - 95px);
    min-height: 680px;
    background: #0b0d14;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.16);
    border: 1px solid rgba(15, 23, 42, 0.12);
  }
  .bk-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    padding: 10px 16px;
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    border-bottom: 1px solid rgba(251, 191, 36, 0.25);
    color: #f8fafc;
  }
  .bk-topbar-left {
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .bk-topbar-icon {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: #0f172a;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.35);
  }
  .bk-topbar-title {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
    letter-spacing: 0.2px;
    color: #ffffff;
  }
  .bk-topbar-sub {
    font-size: 11px;
    color: #94a3b8;
    display: block;
  }
  .bk-topbar-actions {
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .bk-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none !important;
    cursor: pointer;
    border: 1px solid rgba(255, 255, 255, 0.16);
    background: rgba(255, 255, 255, 0.08);
    color: #f8fafc !important;
    transition: all 0.18s ease;
  }
  .bk-btn:hover {
    background: rgba(251, 191, 36, 0.18);
    border-color: rgba(251, 191, 36, 0.55);
    color: #fbbf24 !important;
  }
  .bk-iframe-wrap {
    position: relative;
    flex: 1;
    width: 100%;
    background: #090b10;
  }
  .bk-iframe {
    width: 100%;
    height: 100%;
    border: 0;
    display: block;
    background: #090b10;
  }
  .bk-loader {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 12px;
    background: #0b0d14;
    color: #e2e8f0;
    z-index: 5;
    transition: opacity 0.25s ease;
  }
  .bk-loader.hidden {
    opacity: 0;
    pointer-events: none;
  }
  .bk-spinner {
    width: 40px;
    height: 40px;
    border: 3px solid rgba(251, 191, 36, 0.2);
    border-top-color: #fbbf24;
    border-radius: 50%;
    animation: bkSpin 0.8s linear infinite;
  }
  @keyframes bkSpin {
    to { transform: rotate(360deg); }
  }
  @media (max-width: 768px) {
    .bk-panel-wrapper {
      height: calc(100vh - 80px);
      min-height: 600px;
      border-radius: 8px;
    }
    .bk-topbar {
      padding: 8px 12px;
    }
  }
</style>

<div class="bk-panel-wrapper">
  <div class="bk-topbar">
    <div class="bk-topbar-left">
      <span class="bk-topbar-icon"><i class="mdi mdi-crown"></i></span>
      <div>
        <h4 class="bk-topbar-title">Betting King Admin Panel</h4>
        <span class="bk-topbar-sub">Live Result Publishing, Linked Websites Sync &amp; Group Broadcasts</span>
      </div>
    </div>
    <div class="bk-topbar-actions">
      <button type="button" class="bk-btn" onclick="reloadBettingKing()">
        <i class="mdi mdi-refresh"></i> Reload
      </button>
      <a href="/betting-king/admin.html" target="_blank" rel="noopener noreferrer" class="bk-btn">
        <i class="mdi mdi-open-in-new"></i> Fullscreen
      </a>
    </div>
  </div>

  <div class="bk-iframe-wrap">
    <div id="bkLoader" class="bk-loader">
      <div class="bk-spinner"></div>
      <div style="font-weight:600; font-size:14px;">Connecting to Betting King Admin Panel...</div>
      <div style="font-size:12px; color:#94a3b8;">Syncing live games, results &amp; broadcast settings</div>
    </div>
    <iframe
      id="bkIframe"
      class="bk-iframe"
      src="/betting-king/admin.html"
      title="Betting King Admin Panel"
      allow="clipboard-read; clipboard-write"
      onload="document.getElementById('bkLoader').classList.add('hidden');"
    ></iframe>
  </div>
</div>

<script>
  function reloadBettingKing() {
    var loader = document.getElementById('bkLoader');
    var frame = document.getElementById('bkIframe');
    if (loader) loader.classList.remove('hidden');
    if (frame) frame.src = '/betting-king/admin.html?t=' + Date.now();
  }
</script>
