<style>
  .bk-wrap {
    width: 100%;
    max-width: 100%;
    margin: 0 auto;
    box-sizing: border-box;
    color: #1e293b;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
  }
  .bk-wrap *, .bk-wrap *::before, .bk-wrap *::after {
    box-sizing: border-box;
  }

  /* Header */
  .bk-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 12px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 10px 16px;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
  }
  .bk-header-left {
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .bk-logo-badge {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
    box-shadow: 0 3px 10px rgba(79, 70, 229, 0.22);
  }
  .bk-title {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.2;
  }
  .bk-subtitle {
    font-size: 11.5px;
    color: #64748b;
    margin-top: 1px;
  }
  .bk-header-right {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
  }
  .bk-live-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
  }
  .bk-live-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #10b981;
    animation: bkPulse 1.8s infinite;
  }
  @keyframes bkPulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.45; transform: scale(1.2); }
  }

  /* KPI Strip */
  .bk-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
    margin-bottom: 12px;
  }
  .bk-kpi {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 10px 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 1px 4px rgba(15, 23, 42, 0.03);
  }
  .bk-kpi-label {
    font-size: 11px;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.4px;
  }
  .bk-kpi-val {
    font-size: 20px;
    font-weight: 800;
    color: #0f172a;
    margin-top: 1px;
  }
  .bk-kpi-icon {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
  }

  /* Tabs */
  .bk-tabs {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    margin-bottom: 12px;
    background: #ffffff;
    padding: 5px;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
  }
  .bk-tab-btn {
    border: none;
    background: transparent;
    color: #475569;
    font-size: 13px;
    font-weight: 600;
    padding: 7px 14px;
    border-radius: 7px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.16s ease;
  }
  .bk-tab-btn:hover {
    background: #f1f5f9;
    color: #0f172a;
  }
  .bk-tab-btn.active {
    background: #4f46e5;
    color: #ffffff;
    box-shadow: 0 3px 10px rgba(79, 70, 229, 0.25);
  }
  .bk-tab-pane {
    display: none;
  }
  .bk-tab-pane.active {
    display: block;
  }

  /* Cards */
  .bk-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    overflow: hidden;
  }
  .bk-card-head {
    padding: 10px 14px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    background: #fafbff;
  }
  .bk-card-title {
    margin: 0;
    font-size: 14px;
    font-weight: 700;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 7px;
  }
  .bk-card-body {
    padding: 14px;
  }

  /* Split Grid */
  .bk-publish-grid {
    display: grid;
    grid-template-columns: minmax(300px, 360px) minmax(0, 1fr);
    gap: 14px;
    align-items: start;
  }
  .bk-two-col {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    gap: 14px;
    align-items: start;
  }

  /* Form Controls */
  .bk-field {
    margin-bottom: 10px;
  }
  .bk-label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: #334155;
    margin-bottom: 4px;
  }
  .bk-input, .bk-select, .bk-textarea {
    width: 100%;
    padding: 8px 10px;
    border: 1.5px solid #cbd5e1;
    border-radius: 8px;
    font-size: 13px;
    color: #0f172a;
    background: #ffffff;
    transition: border-color 0.15s, box-shadow 0.15s;
    outline: none;
  }
  .bk-input:focus, .bk-select:focus, .bk-textarea:focus {
    border-color: #4f46e5;
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
  }
  .bk-number-input {
    font-size: 26px;
    font-weight: 800;
    text-align: center;
    letter-spacing: 6px;
    padding: 8px;
    color: #312e81;
    background: #f8fafc;
  }

  /* Buttons */
  .bk-btn-primary {
    background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
    color: #ffffff;
    border: none;
    border-radius: 10px;
    padding: 11px 18px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: transform 0.12s, box-shadow 0.15s;
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
  }
  .bk-btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(79, 70, 229, 0.32);
  }
  .bk-btn-primary:disabled {
    opacity: 0.65;
    cursor: not-allowed;
    transform: none;
  }
  .bk-btn-soft {
    background: #f1f5f9;
    color: #334155;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 7px 12px;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.15s;
  }
  .bk-btn-soft:hover {
    background: #e2e8f0;
    color: #0f172a;
  }
  .bk-btn-danger-soft {
    background: #fef2f2;
    color: #b91c1c;
    border: 1px solid #fecaca;
    border-radius: 8px;
    padding: 7px 12px;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
  }
  .bk-btn-danger-soft:hover {
    background: #fee2e2;
  }

  /* Tables — Compact, Internal Scroll, Sticky Headers (No Long Page Scroll) */
  .bk-table-wrap {
    overflow-x: auto;
    overflow-y: auto;
    max-height: calc(100vh - 335px);
    min-height: 260px;
  }
  .bk-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12.8px;
  }
  .bk-table th {
    position: sticky;
    top: 0;
    z-index: 2;
    background: #f8fafc;
    color: #475569;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    padding: 8px 10px;
    border-bottom: 1px solid #e2e8f0;
    text-align: left;
    white-space: nowrap;
  }
  .bk-table td {
    padding: 7px 10px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
  }
  .bk-table tbody tr:hover {
    background: #f8fafc;
  }

  /* Badges */
  .bk-num-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 44px;
    padding: 4px 10px;
    border-radius: 8px;
    font-weight: 800;
    font-size: 14px;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
  }
  .bk-num-done {
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
  }
  .bk-num-wait {
    background: #fffbeb;
    color: #b45309;
    border: 1px solid #fde68a;
  }
  .bk-num-prev {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #e2e8f0;
  }
  .bk-cat-badge {
    font-size: 11px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 999px;
  }
  .bk-cat-LIVE { background: #fee2e2; color: #b91c1c; }
  .bk-cat-NEXT { background: #e0e7ff; color: #3730a3; }
  .bk-cat-REST { background: #f1f5f9; color: #475569; }

  /* Toast */
  .bk-toast {
    position: fixed;
    top: 80px;
    right: 24px;
    z-index: 9999;
    min-width: 280px;
    max-width: 420px;
    padding: 13px 16px;
    border-radius: 11px;
    font-size: 13.5px;
    font-weight: 600;
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.18);
    display: none;
    align-items: center;
    gap: 10px;
  }
  .bk-toast.show { display: flex; }
  .bk-toast.ok { background: #065f46; color: #ffffff; }
  .bk-toast.err { background: #991b1b; color: #ffffff; }

  /* Switch */
  .bk-switch-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 12px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 9px;
    margin-bottom: 12px;
  }
  .bk-switch-row label {
    margin: 0;
    font-size: 13.5px;
    font-weight: 600;
    color: #1e293b;
    cursor: pointer;
  }

  @media (max-width: 1100px) {
    .bk-publish-grid { grid-template-columns: 1fr; }
    .bk-kpi-grid { grid-template-columns: repeat(2, 1fr); }
  }
  @media (max-width: 768px) {
    .bk-two-col { grid-template-columns: 1fr; }
    .bk-kpi-grid { grid-template-columns: 1fr 1fr; gap: 10px; }
    .bk-header { padding: 12px 14px; }
  }
</style>

<div id="bkToast" class="bk-toast"></div>

<div class="bk-wrap">
  <!-- Header -->
  <div class="bk-header">
    <div class="bk-header-left">
      <div class="bk-logo-badge"><i class="mdi mdi-crown"></i></div>
      <div>
        <h3 class="bk-title">Betting King Admin Panel</h3>
        <div class="bk-subtitle">Direct Supabase Live Sync &bull; Linked Websites &amp; Telegram/WhatsApp Broadcasts</div>
      </div>
    </div>
    <div class="bk-header-right">
      <span class="bk-live-pill">
        <span class="bk-live-dot"></span>
        <span>DB Connected &bull; <span id="bkIstClock">--:--:--</span></span>
      </span>
      <button type="button" class="bk-btn-soft" onclick="bkLoadAll()">
        <i class="mdi mdi-refresh"></i> Refresh
      </button>
    </div>
  </div>

  <!-- KPI Summary -->
  <div class="bk-kpi-grid">
    <div class="bk-kpi">
      <div>
        <div class="bk-kpi-label">Active Games</div>
        <div class="bk-kpi-val" id="kpiActive">-</div>
      </div>
      <div class="bk-kpi-icon" style="background:#eef2ff;color:#4f46e5;"><i class="mdi mdi-gamepad-variant"></i></div>
    </div>
    <div class="bk-kpi">
      <div>
        <div class="bk-kpi-label">Published Today</div>
        <div class="bk-kpi-val" id="kpiPublished" style="color:#059669;">-</div>
      </div>
      <div class="bk-kpi-icon" style="background:#ecfdf5;color:#059669;"><i class="mdi mdi-check-circle-outline"></i></div>
    </div>
    <div class="bk-kpi">
      <div>
        <div class="bk-kpi-label">Pending Today</div>
        <div class="bk-kpi-val" id="kpiPending" style="color:#d97706;">-</div>
      </div>
      <div class="bk-kpi-icon" style="background:#fffbeb;color:#d97706;"><i class="mdi mdi-clock-outline"></i></div>
    </div>
    <div class="bk-kpi">
      <div>
        <div class="bk-kpi-label">Group Broadcast</div>
        <div id="kpiBroadcast" style="margin-top:6px;font-size:12.5px;font-weight:700;color:#475569;">Loading...</div>
      </div>
      <div class="bk-kpi-icon" style="background:#f0f9ff;color:#0284c7;"><i class="mdi mdi-send"></i></div>
    </div>
  </div>

  <!-- Navigation Tabs -->
  <div class="bk-tabs">
    <button type="button" class="bk-tab-btn active" data-tab="publish" onclick="bkSwitchTab('publish', this)">
      <i class="mdi mdi-bullhorn"></i> Publish Result &amp; Live Board
    </button>
    <button type="button" class="bk-tab-btn" data-tab="games" onclick="bkSwitchTab('games', this)">
      <i class="mdi mdi-view-grid"></i> Games Manager
    </button>
    <button type="button" class="bk-tab-btn" data-tab="broadcast" onclick="bkSwitchTab('broadcast', this)">
      <i class="mdi mdi-telegram"></i> Telegram &amp; WhatsApp Settings
    </button>
    <button type="button" class="bk-tab-btn" data-tab="announcement" onclick="bkSwitchTab('announcement', this)">
      <i class="mdi mdi-message-text"></i> Announcement &amp; History
    </button>
  </div>

  <!-- TAB 1: PUBLISH RESULT + LIVE BOARD -->
  <div id="tab-publish" class="bk-tab-pane active">
    <div class="bk-publish-grid">
      <!-- Publish Form -->
      <div class="bk-card">
        <div class="bk-card-head">
          <h5 class="bk-card-title"><i class="mdi mdi-flash" style="color:#4f46e5;"></i> Publish Result</h5>
          <span id="bkSelectedBadge" class="bk-cat-badge bk-cat-NEXT">Select Game</span>
        </div>
        <div class="bk-card-body">
          <form id="bkPublishForm" onsubmit="bkSubmitResult(event)">
            <div class="bk-field">
              <label class="bk-label" for="bkDate">Result Date</label>
              <input type="date" id="bkDate" class="bk-input" onchange="bkLoadAll()" required />
            </div>

            <div class="bk-field">
              <label class="bk-label" for="bkGameSelect">Select Game</label>
              <select id="bkGameSelect" class="bk-select" onchange="bkOnGameSelect()" required>
                <option value="">-- Loading games... --</option>
              </select>
            </div>

            <div class="bk-field">
              <label class="bk-label" for="bkNumber">Lucky Number (00 – 99)</label>
              <input type="text" id="bkNumber" class="bk-input bk-number-input" maxlength="2" inputmode="numeric" placeholder="00" required />
            </div>

            <div class="bk-field">
              <label class="bk-label" for="bkDrawTime">Draw Time (Optional Update)</label>
              <input type="text" id="bkDrawTime" class="bk-input" placeholder="e.g. 02:20 PM" />
            </div>

            <div class="bk-field">
              <label class="bk-label" for="bkRemarks">Announcement / Remarks (Optional)</label>
              <textarea id="bkRemarks" class="bk-textarea" rows="2" placeholder="Optional message shown on linked websites & group broadcast..."></textarea>
            </div>

            <button type="submit" id="bkPublishBtn" class="bk-btn-primary" style="width:100%;">
              <i class="mdi mdi-rocket-launch"></i> Publish Result &amp; Notify Groups
            </button>
          </form>

          <div id="bkPublishFeedback" style="display:none;margin-top:14px;padding:12px;border-radius:10px;background:#f8fafc;border:1px solid #e2e8f0;font-size:12.5px;"></div>
        </div>
      </div>

      <!-- Today's Live Board -->
      <div class="bk-card">
        <div class="bk-card-head">
          <h5 class="bk-card-title">
            <i class="mdi mdi-scoreboard-outline" style="color:#059669;"></i>
            Live Result Board (<span id="bkBoardDate">--</span>)
          </h5>
          <input type="text" id="bkBoardSearch" class="bk-input" style="max-width:220px;padding:6px 10px;font-size:13px;" placeholder="Search game..." oninput="bkRenderBoard()" />
        </div>
        <div class="bk-table-wrap">
          <table class="bk-table">
            <thead>
              <tr>
                <th>Game</th>
                <th>Draw Time</th>
                <th style="text-align:center;">Yesterday</th>
                <th style="text-align:center;">Today</th>
                <th style="text-align:right;">Action</th>
              </tr>
            </thead>
            <tbody id="bkBoardBody">
              <tr><td colspan="5" style="text-align:center;padding:28px;color:#64748b;">Loading live board...</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- TAB 2: GAMES MANAGER -->
  <div id="tab-games" class="bk-tab-pane">
    <div class="bk-publish-grid">
      <div class="bk-card">
        <div class="bk-card-head">
          <h5 class="bk-card-title"><i class="mdi mdi-plus-circle-outline" style="color:#4f46e5;"></i> Add / Edit Game</h5>
          <button type="button" class="bk-btn-soft" onclick="bkResetGameForm()">Reset</button>
        </div>
        <div class="bk-card-body">
          <form id="bkGameForm" onsubmit="bkSubmitGame(event)">
            <div class="bk-field">
              <label class="bk-label">Game Code (Unique, e.g. DS, FB, GB, GL)</label>
              <input type="text" id="gCode" class="bk-input" placeholder="e.g. DS" required />
            </div>
            <div class="bk-field">
              <label class="bk-label">Game Name</label>
              <input type="text" id="gName" class="bk-input" placeholder="e.g. DESAWAR" required />
            </div>
            <div class="bk-field">
              <label class="bk-label">Draw Time</label>
              <input type="text" id="gDrawTime" class="bk-input" placeholder="e.g. 05:00 AM" required />
            </div>
            <div class="bk-two-col" style="gap:10px;">
              <div class="bk-field">
                <label class="bk-label">Category</label>
                <select id="gCategory" class="bk-select">
                  <option value="LIVE">LIVE</option>
                  <option value="NEXT">NEXT</option>
                  <option value="REST" selected>REST</option>
                </select>
              </div>
              <div class="bk-field">
                <label class="bk-label">Display Order</label>
                <input type="number" id="gOrder" class="bk-input" value="10" />
              </div>
            </div>
            <div class="bk-switch-row">
              <label for="gActive">Active on Linked Websites</label>
              <input type="checkbox" id="gActive" checked style="width:18px;height:18px;" />
            </div>
            <div class="bk-switch-row">
              <label for="gMain">Main Featured Game</label>
              <input type="checkbox" id="gMain" style="width:18px;height:18px;" />
            </div>
            <div class="bk-switch-row">
              <label for="gHighlight">Highlight Game</label>
              <input type="checkbox" id="gHighlight" style="width:18px;height:18px;" />
            </div>
            <button type="submit" id="bkSaveGameBtn" class="bk-btn-primary" style="width:100%;">
              <i class="mdi mdi-content-save"></i> Save Game
            </button>
          </form>
        </div>
      </div>

      <div class="bk-card">
        <div class="bk-card-head">
          <h5 class="bk-card-title"><i class="mdi mdi-format-list-bulleted" style="color:#0f172a;"></i> All Games</h5>
          <span id="bkTotalGamesCount" class="bk-cat-badge bk-cat-REST">0 Games</span>
        </div>
        <div class="bk-table-wrap">
          <table class="bk-table">
            <thead>
              <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Draw Time</th>
                <th>Category</th>
                <th>Status</th>
                <th style="text-align:right;">Action</th>
              </tr>
            </thead>
            <tbody id="bkGamesBody">
              <tr><td colspan="6" style="text-align:center;padding:24px;color:#64748b;">Loading games...</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- TAB 3: TELEGRAM & WHATSAPP BROADCAST SETTINGS -->
  <div id="tab-broadcast" class="bk-tab-pane">
    <form id="bkSettingsForm" onsubmit="bkSaveSettings(event)">
      <div class="bk-two-col">
        <!-- Telegram Card -->
        <div class="bk-card">
          <div class="bk-card-head">
            <h5 class="bk-card-title"><i class="mdi mdi-telegram" style="color:#0284c7;"></i> Telegram Group Broadcast</h5>
            <button type="button" class="bk-btn-soft" onclick="bkTestChannel('telegram')">
              <i class="mdi mdi-send"></i> Send Test
            </button>
          </div>
          <div class="bk-card-body">
            <div class="bk-switch-row">
              <label for="sNotifyTelegram">Enable Telegram Auto-Broadcast</label>
              <input type="checkbox" id="sNotifyTelegram" style="width:18px;height:18px;" />
            </div>
            <div class="bk-field">
              <label class="bk-label">Telegram Bot Token</label>
              <input type="text" id="sTgToken" class="bk-input" placeholder="123456:ABC-DEF..." />
            </div>
            <div class="bk-field">
              <label class="bk-label">Telegram Group / Channel Chat IDs (comma or new line for multiple)</label>
              <textarea id="sTgChatIds" class="bk-textarea" rows="3" placeholder="-1001234567890"></textarea>
            </div>
            <div class="bk-switch-row">
              <label for="sTgUseImage">Send With Promotional Banner Image</label>
              <input type="checkbox" id="sTgUseImage" checked style="width:18px;height:18px;" />
            </div>
            <div class="bk-field">
              <label class="bk-label">Custom Banner Image URL (Leave blank for default rotating banners)</label>
              <input type="text" id="sTgImageUrl" class="bk-input" placeholder="https://..." />
            </div>
          </div>
        </div>

        <!-- WhatsApp & Channel Routing Card -->
        <div class="bk-card">
          <div class="bk-card-head">
            <h5 class="bk-card-title"><i class="mdi mdi-whatsapp" style="color:#16a34a;"></i> WhatsApp &amp; Routing</h5>
            <button type="button" class="bk-btn-soft" onclick="bkTestChannel('whatsapp')">
              <i class="mdi mdi-send"></i> Send Test
            </button>
          </div>
          <div class="bk-card-body">
            <div class="bk-switch-row">
              <label for="sNotifyWhatsapp">Enable WhatsApp Auto-Broadcast (CallMeBot)</label>
              <input type="checkbox" id="sNotifyWhatsapp" style="width:18px;height:18px;" />
            </div>
            <div class="bk-field">
              <label class="bk-label">WhatsApp Phone (with country code, e.g. +9198...)</label>
              <input type="text" id="sWaPhone" class="bk-input" placeholder="+9198XXXXXXXX" />
            </div>
            <div class="bk-field">
              <label class="bk-label">CallMeBot API Key</label>
              <input type="text" id="sWaKey" class="bk-input" placeholder="CallMeBot API Key" />
            </div>
            <div class="bk-field">
              <label class="bk-label">Default Broadcast Target</label>
              <select id="sSendTo" class="bk-select">
                <option value="both">Both (Telegram &amp; WhatsApp)</option>
                <option value="telegram">Telegram Only</option>
                <option value="whatsapp">WhatsApp Only</option>
              </select>
            </div>
            <button type="submit" id="bkSaveSettingsBtn" class="bk-btn-primary" style="width:100%;margin-top:8px;">
              <i class="mdi mdi-content-save"></i> Save Broadcast Settings
            </button>
          </div>
        </div>
      </div>
    </form>
  </div>

  <!-- TAB 4: ANNOUNCEMENT & RECENT HISTORY -->
  <div id="tab-announcement" class="bk-tab-pane">
    <div class="bk-card" style="margin-bottom:12px;">
      <div class="bk-card-head">
        <h5 class="bk-card-title"><i class="mdi mdi-bullhorn-outline" style="color:#d97706;"></i> Linked Websites Announcement Banner</h5>
        <span id="bkAnnStatus" class="bk-cat-badge bk-cat-REST">Inactive</span>
      </div>
      <div class="bk-card-body" style="padding:10px 14px;">
        <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
          <input type="text" id="bkAnnText" class="bk-input" style="flex:1;min-width:240px;" placeholder="Enter announcement text to show across linked websites..." />
          <button type="button" class="bk-btn-primary" style="padding:8px 14px;font-size:13px;" onclick="bkSaveAnnouncement()">
            <i class="mdi mdi-check"></i> Update
          </button>
          <button type="button" class="bk-btn-danger-soft" style="padding:8px 14px;font-size:13px;" onclick="bkClearAnnouncement()">
            <i class="mdi mdi-close"></i> Clear
          </button>
        </div>
      </div>
    </div>

    <div class="bk-card">
      <div class="bk-card-head">
        <h5 class="bk-card-title"><i class="mdi mdi-history" style="color:#4f46e5;"></i> Recent Published Results</h5>
        <input type="text" id="bkRecentSearch" class="bk-input" style="max-width:220px;padding:6px 10px;font-size:12.5px;" placeholder="Filter by game or date..." oninput="bkRenderRecent()" />
      </div>
      <div class="bk-table-wrap" style="max-height:calc(100vh - 395px);">
        <table class="bk-table">
          <thead>
            <tr>
              <th>Date</th>
              <th>Game</th>
              <th style="text-align:center;">Number</th>
              <th>Remarks</th>
              <th>Updated At</th>
            </tr>
          </thead>
          <tbody id="bkRecentBody">
            <tr><td colspan="5" style="text-align:center;padding:24px;color:#64748b;">Loading history...</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
(function() {
  var API_BASE = "<?php echo base_url('admin/bk_api/'); ?>";
  var state = { board: [], games: [], recent: [], announcement: { active: false, text: '' }, settingsLoaded: false };

  function updateClock() {
    try {
      var now = new Date();
      var ist = now.toLocaleTimeString('en-IN', { timeZone: 'Asia/Kolkata', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
      var el = document.getElementById('bkIstClock');
      if (el) el.textContent = ist;
    } catch (e) {}
  }
  updateClock();
  setInterval(updateClock, 1000);

  function showToast(msg, isErr) {
    var t = document.getElementById('bkToast');
    t.className = 'bk-toast show ' + (isErr ? 'err' : 'ok');
    t.innerHTML = '<i class="mdi ' + (isErr ? 'mdi-alert-circle' : 'mdi-check-circle') + '"></i><span>' + escHtml(msg) + '</span>';
    clearTimeout(window._bkToastTimer);
    window._bkToastTimer = setTimeout(function() { t.classList.remove('show'); }, 4000);
  }

  function escHtml(s) {
    return String(s == null ? '' : s)
      .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }

  async function apiCall(action, method, body) {
    var opts = { method: method || 'GET', headers: {} };
    if (body) {
      opts.headers['Content-Type'] = 'application/json';
      opts.body = JSON.stringify(body);
    }
    var res = await fetch(API_BASE + action, opts);
    var data = await res.json();
    if (!res.ok || !data.success) {
      throw new Error(data.error || 'Request failed');
    }
    return data;
  }

  window.bkSwitchTab = function(tab, btn) {
    document.querySelectorAll('.bk-tab-pane').forEach(function(p) { p.classList.remove('active'); });
    document.querySelectorAll('.bk-tab-btn').forEach(function(b) { b.classList.remove('active'); });
    var pane = document.getElementById('tab-' + tab);
    if (pane) pane.classList.add('active');
    if (btn) btn.classList.add('active');
    if (tab === 'broadcast' && !state.settingsLoaded) {
      bkLoadSettings();
    }
  };

  window.bkLoadAll = async function() {
    try {
      var dateInput = document.getElementById('bkDate');
      var q = dateInput && dateInput.value ? ('board?date=' + encodeURIComponent(dateInput.value)) : 'board';
      var data = await apiCall(q, 'GET');

      if (dateInput && !dateInput.value) dateInput.value = data.today_date;
      document.getElementById('bkBoardDate').textContent = data.today_date;

      state.board = data.board || [];
      state.games = data.games || [];
      state.recent = data.recent || [];
      state.announcement = data.announcement || { active: false, text: '' };

      // KPIs
      var published = state.board.filter(function(g) { return g.today_number && g.today_number !== 'XX'; }).length;
      var pending = state.board.length - published;
      document.getElementById('kpiActive').textContent = state.board.length;
      document.getElementById('kpiPublished').textContent = published;
      document.getElementById('kpiPending').textContent = pending;

      var bs = data.broadcast_status || {};
      var tgBadge = bs.telegram ? '<span style="color:#0284c7;">Telegram ON</span>' : '<span style="color:#94a3b8;">Telegram OFF</span>';
      var waBadge = bs.whatsapp ? '<span style="color:#16a34a;">WA ON</span>' : '<span style="color:#94a3b8;">WA OFF</span>';
      document.getElementById('kpiBroadcast').innerHTML = tgBadge + ' &bull; ' + waBadge;

      bkPopulateGameSelect();
      bkRenderBoard();
      bkRenderGames();
      bkRenderAnnouncement();
      bkRenderRecent();
    } catch (err) {
      showToast('Failed to load data: ' + err.message, true);
    }
  };

  function bkPopulateGameSelect() {
    var sel = document.getElementById('bkGameSelect');
    var prev = sel.value;
    var html = '<option value="">-- Choose a Game --</option>';
    state.board.forEach(function(g) {
      var tag = (g.today_number && g.today_number !== 'XX') ? ('Today: ' + g.today_number) : 'Pending';
      html += '<option value="' + escHtml(g.code) + '">' + escHtml(g.name) + ' (' + escHtml(g.code) + ') — ' + escHtml(g.draw_time || '') + ' [' + tag + ']</option>';
    });
    sel.innerHTML = html;
    if (prev) sel.value = prev;
  }

  window.bkOnGameSelect = function() {
    var code = document.getElementById('bkGameSelect').value;
    var g = state.board.find(function(x) { return x.code === code; });
    var badge = document.getElementById('bkSelectedBadge');
    if (g) {
      document.getElementById('bkDrawTime').value = g.draw_time || '';
      document.getElementById('bkNumber').value = (g.today_number && g.today_number !== 'XX') ? g.today_number : '';
      badge.textContent = g.code + ' • ' + (g.draw_time || 'No time');
    } else {
      badge.textContent = 'Select Game';
    }
  };

  window.bkSelectForPublish = function(code) {
    document.getElementById('bkGameSelect').value = code;
    bkOnGameSelect();
    var numEl = document.getElementById('bkNumber');
    numEl.focus();
    numEl.select();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  window.bkRenderBoard = function() {
    var q = (document.getElementById('bkBoardSearch').value || '').trim().toLowerCase();
    var rows = state.board.filter(function(g) {
      return !q || g.name.toLowerCase().indexOf(q) !== -1 || g.code.toLowerCase().indexOf(q) !== -1;
    });
    var tbody = document.getElementById('bkBoardBody');
    if (!rows.length) {
      tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;padding:22px;color:#64748b;">No matching games found.</td></tr>';
      return;
    }
    tbody.innerHTML = rows.map(function(g) {
      var isDone = g.today_number && g.today_number !== 'XX';
      return '<tr>' +
        '<td><div style="font-weight:700;color:#0f172a;">' + escHtml(g.name) + '</div>' +
        '<div style="font-size:11.5px;color:#64748b;">' + escHtml(g.code) + ' <span class="bk-cat-badge bk-cat-' + escHtml(g.category || 'REST') + '">' + escHtml(g.category || 'REST') + '</span></div></td>' +
        '<td style="color:#475569;font-weight:600;">' + escHtml(g.draw_time || '--') + '</td>' +
        '<td style="text-align:center;"><span class="bk-num-badge bk-num-prev">' + escHtml(g.yesterday_number || '--') + '</span></td>' +
        '<td style="text-align:center;"><span class="bk-num-badge ' + (isDone ? 'bk-num-done' : 'bk-num-wait') + '">' + escHtml(g.today_number || 'XX') + '</span></td>' +
        '<td style="text-align:right;"><button type="button" class="bk-btn-soft" onclick="bkSelectForPublish(\'' + escHtml(g.code).replace(/'/g, "\\'") + '\')"><i class="mdi mdi-pencil"></i> Publish</button></td>' +
      '</tr>';
    }).join('');
  };

  window.bkSubmitResult = async function(e) {
    e.preventDefault();
    var btn = document.getElementById('bkPublishBtn');
    var code = document.getElementById('bkGameSelect').value;
    var date = document.getElementById('bkDate').value;
    var num = document.getElementById('bkNumber').value.trim();
    var drawTime = document.getElementById('bkDrawTime').value.trim();
    var remarks = document.getElementById('bkRemarks').value.trim();

    if (!code || !/^\d{1,2}$/.test(num)) {
      showToast('Please select a game and enter a valid 2-digit number (00-99).', true);
      return;
    }

    btn.disabled = true;
    btn.innerHTML = '<i class="mdi mdi-loading mdi-spin"></i> Publishing &amp; Sending Broadcasts...';
    try {
      var data = await apiCall('publish', 'POST', {
        game_code: code,
        date: date,
        number: num.padStart(2, '0'),
        draw_time: drawTime,
        remarks: remarks
      });
      showToast(data.message || 'Result published!', false);

      var fb = document.getElementById('bkPublishFeedback');
      var n = (data.result && data.result.notifications) || {};
      var lines = ['<div><strong>DB Updated:</strong> ' + escHtml(data.result.game_name) + ' &rarr; <strong>' + escHtml(data.result.number) + '</strong> (' + escHtml(data.result.date) + ')</div>'];
      if (n.telegram) {
        lines.push('<div><strong>Telegram:</strong> ' + (n.telegram.success ? ('Sent to ' + n.telegram.count + '/' + n.telegram.total + ' group(s)') : ('Failed: ' + escHtml(n.telegram.error))) + '</div>');
      } else {
        lines.push('<div><strong>Telegram:</strong> Disabled in settings</div>');
      }
      if (n.whatsapp) {
        lines.push('<div><strong>WhatsApp:</strong> ' + (n.whatsapp.success ? 'Sent successfully' : ('Failed: ' + escHtml(n.whatsapp.error))) + '</div>');
      }
      fb.innerHTML = lines.join('');
      fb.style.display = 'block';
      document.getElementById('bkRemarks').value = '';
      await bkLoadAll();
    } catch (err) {
      showToast(err.message, true);
    } finally {
      btn.disabled = false;
      btn.innerHTML = '<i class="mdi mdi-rocket-launch"></i> Publish Result &amp; Notify Groups';
    }
  };

  function bkRenderGames() {
    document.getElementById('bkTotalGamesCount').textContent = state.games.length + ' Games';
    var tbody = document.getElementById('bkGamesBody');
    if (!state.games.length) {
      tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:20px;color:#64748b;">No games found.</td></tr>';
      return;
    }
    tbody.innerHTML = state.games.map(function(g) {
      var active = Number(g.is_active) === 1;
      return '<tr>' +
        '<td style="font-weight:700;">' + escHtml(g.code) + '</td>' +
        '<td>' + escHtml(g.name) + '</td>' +
        '<td>' + escHtml(g.draw_time || '--') + '</td>' +
        '<td><span class="bk-cat-badge bk-cat-' + escHtml(g.category || 'REST') + '">' + escHtml(g.category || 'REST') + '</span></td>' +
        '<td><button type="button" class="bk-btn-soft" style="' + (active ? 'background:#ecfdf5;color:#047857;border-color:#a7f3d0;' : 'background:#fef2f2;color:#b91c1c;border-color:#fecaca;') + '" onclick="bkToggleGame(\'' + escHtml(g.code).replace(/'/g, "\\'") + '\',' + (active ? 'false' : 'true') + ')">' + (active ? 'Active' : 'Inactive') + '</button></td>' +
        '<td style="text-align:right;"><button type="button" class="bk-btn-soft" onclick="bkEditGame(\'' + escHtml(g.code).replace(/'/g, "\\'") + '\')"><i class="mdi mdi-pencil"></i> Edit</button></td>' +
      '</tr>';
    }).join('');
  }

  window.bkEditGame = function(code) {
    var g = state.games.find(function(x) { return x.code === code; });
    if (!g) return;
    document.getElementById('gCode').value = g.code;
    document.getElementById('gName').value = g.name;
    document.getElementById('gDrawTime').value = g.draw_time || '';
    document.getElementById('gCategory').value = g.category || 'REST';
    document.getElementById('gOrder').value = g.display_order || 0;
    document.getElementById('gActive').checked = Number(g.is_active) === 1;
    document.getElementById('gMain').checked = Number(g.is_main) === 1;
    document.getElementById('gHighlight').checked = Number(g.is_highlight) === 1;
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  window.bkResetGameForm = function() {
    document.getElementById('bkGameForm').reset();
    document.getElementById('gActive').checked = true;
  };

  window.bkSubmitGame = async function(e) {
    e.preventDefault();
    var btn = document.getElementById('bkSaveGameBtn');
    btn.disabled = true;
    try {
      await apiCall('save_game', 'POST', {
        code: document.getElementById('gCode').value.trim(),
        name: document.getElementById('gName').value.trim(),
        draw_time: document.getElementById('gDrawTime').value.trim(),
        category: document.getElementById('gCategory').value,
        display_order: parseInt(document.getElementById('gOrder').value || '0', 10),
        is_active: document.getElementById('gActive').checked ? 1 : 0,
        is_main: document.getElementById('gMain').checked ? 1 : 0,
        is_highlight: document.getElementById('gHighlight').checked ? 1 : 0
      });
      showToast('Game saved successfully!', false);
      bkResetGameForm();
      await bkLoadAll();
    } catch (err) {
      showToast(err.message, true);
    } finally {
      btn.disabled = false;
    }
  };

  window.bkToggleGame = async function(code, nextActive) {
    try {
      await apiCall('toggle_game', 'POST', { game_code: code, is_active: nextActive ? 1 : 0 });
      showToast(code + ' is now ' + (nextActive ? 'Active' : 'Inactive'), false);
      await bkLoadAll();
    } catch (err) {
      showToast(err.message, true);
    }
  };

  async function bkLoadSettings() {
    try {
      var data = await apiCall('settings_get', 'GET');
      var s = data.settings || {};
      document.getElementById('sNotifyTelegram').checked = s.notify_telegram === '1';
      document.getElementById('sTgToken').value = s.telegram_bot_token || '';
      document.getElementById('sTgChatIds').value = s.telegram_chat_id || '';
      document.getElementById('sTgUseImage').checked = s.telegram_use_image !== '0';
      document.getElementById('sTgImageUrl').value = s.telegram_image_url || '';
      document.getElementById('sNotifyWhatsapp').checked = s.notify_whatsapp === '1';
      document.getElementById('sWaPhone').value = s.whatsapp_phone || '';
      document.getElementById('sWaKey').value = s.whatsapp_api_key || '';
      document.getElementById('sSendTo').value = s.notify_send_to || 'both';
      state.settingsLoaded = true;
    } catch (err) {
      showToast('Failed to load broadcast settings: ' + err.message, true);
    }
  }

  window.bkSaveSettings = async function(e) {
    e.preventDefault();
    var btn = document.getElementById('bkSaveSettingsBtn');
    btn.disabled = true;
    try {
      await apiCall('settings_save', 'POST', {
        notify_telegram: document.getElementById('sNotifyTelegram').checked ? '1' : '0',
        telegram_bot_token: document.getElementById('sTgToken').value.trim(),
        telegram_chat_id: document.getElementById('sTgChatIds').value.trim(),
        telegram_use_image: document.getElementById('sTgUseImage').checked ? '1' : '0',
        telegram_image_url: document.getElementById('sTgImageUrl').value.trim(),
        notify_whatsapp: document.getElementById('sNotifyWhatsapp').checked ? '1' : '0',
        whatsapp_phone: document.getElementById('sWaPhone').value.trim(),
        whatsapp_api_key: document.getElementById('sWaKey').value.trim(),
        notify_send_to: document.getElementById('sSendTo').value
      });
      showToast('Broadcast settings saved!', false);
      await bkLoadAll();
    } catch (err) {
      showToast(err.message, true);
    } finally {
      btn.disabled = false;
    }
  };

  window.bkTestChannel = async function(channel) {
    try {
      var res = await apiCall(channel === 'telegram' ? 'test_telegram' : 'test_whatsapp', 'POST', {});
      showToast((channel === 'telegram' ? 'Telegram' : 'WhatsApp') + ' test message sent!', false);
    } catch (err) {
      showToast(err.message, true);
    }
  };

  function bkRenderAnnouncement() {
    var st = document.getElementById('bkAnnStatus');
    document.getElementById('bkAnnText').value = state.announcement.text || '';
    if (state.announcement.active && state.announcement.text) {
      st.textContent = 'Active on Websites';
      st.className = 'bk-cat-badge bk-cat-LIVE';
    } else {
      st.textContent = 'Inactive';
      st.className = 'bk-cat-badge bk-cat-REST';
    }
  }

  window.bkSaveAnnouncement = async function() {
    try {
      await apiCall('announcement_save', 'POST', { text: document.getElementById('bkAnnText').value.trim() });
      showToast('Website announcement updated!', false);
      await bkLoadAll();
    } catch (err) {
      showToast(err.message, true);
    }
  };

  window.bkClearAnnouncement = async function() {
    try {
      await apiCall('announcement_clear', 'POST', {});
      showToast('Website announcement cleared!', false);
      await bkLoadAll();
    } catch (err) {
      showToast(err.message, true);
    }
  };

  window.bkRenderRecent = function() {
    var tbody = document.getElementById('bkRecentBody');
    var qEl = document.getElementById('bkRecentSearch');
    var q = qEl ? (qEl.value || '').trim().toLowerCase() : '';
    var rows = state.recent.filter(function(r) {
      return !q || (r.game_name || '').toLowerCase().indexOf(q) !== -1 || (r.game_code || '').toLowerCase().indexOf(q) !== -1 || (r.result_date || '').indexOf(q) !== -1;
    });
    if (!rows.length) {
      tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;padding:20px;color:#64748b;">No matching results found.</td></tr>';
      return;
    }
    tbody.innerHTML = rows.map(function(r) {
      var ts = r.updated_at ? String(r.updated_at).split('.')[0].replace('T', ' ') : '-';
      return '<tr>' +
        '<td style="font-weight:600;white-space:nowrap;">' + escHtml(r.result_date) + '</td>' +
        '<td><strong>' + escHtml(r.game_name) + '</strong> <span style="color:#64748b;font-size:11.5px;">(' + escHtml(r.game_code) + ')</span></td>' +
        '<td style="text-align:center;"><span class="bk-num-badge bk-num-done">' + escHtml(r.number) + '</span></td>' +
        '<td style="color:#475569;">' + escHtml(r.remarks || '-') + '</td>' +
        '<td style="color:#64748b;font-size:12px;white-space:nowrap;">' + escHtml(ts) + '</td>' +
      '</tr>';
    }).join('');
  };

  // Initial load
  bkLoadAll();
})();
</script>
