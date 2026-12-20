<?php
$userRows = $users->result();
$pushReadyCount = 0;
foreach ($userRows as $ur) {
    if (!empty(trim((string)$ur->fcm_token))) {
        $pushReadyCount++;
    }
}
?>
<style>
.notif-grid {
  display: grid;
  grid-template-columns: 1.45fr 1fr;
  gap: 18px;
  align-items: start;
}
@media (max-width: 991px) {
  .notif-grid {
    grid-template-columns: 1fr;
  }
}
.notif-picker {
  position: relative;
}
.notif-picker-trigger {
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 10px 14px;
  border-radius: 10px;
  border: 1.5px solid #cbd5e1;
  background: #ffffff;
  color: #0f172a;
  font-size: 13.5px;
  font-weight: 600;
  cursor: pointer;
  transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.notif-picker-trigger:hover,
.notif-picker.open .notif-picker-trigger {
  border-color: #4f46e5;
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
}
.notif-picker-menu {
  display: none;
  position: absolute;
  top: calc(100% + 6px);
  left: 0;
  right: 0;
  background: #ffffff;
  border: 1px solid #cbd5e1;
  border-radius: 12px;
  box-shadow: 0 14px 32px rgba(15, 23, 42, 0.16);
  z-index: 1050;
  overflow: hidden;
}
.notif-picker.open .notif-picker-menu {
  display: block;
}
.notif-search-wrap {
  padding: 10px;
  background: #f8fafc;
  border-bottom: 1px solid #e2e8f0;
  position: relative;
}
.notif-search-wrap i {
  position: absolute;
  left: 20px;
  top: 50%;
  transform: translateY(-50%);
  color: #64748b;
  font-size: 13px;
}
.notif-search-input {
  width: 100%;
  padding: 8px 12px 8px 34px;
  border-radius: 8px;
  border: 1px solid #cbd5e1;
  font-size: 13px;
  outline: none;
}
.notif-search-input:focus {
  border-color: #4f46e5;
}
.notif-options-list {
  max-height: 250px;
  overflow-y: auto;
  padding: 6px;
}
.notif-option-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 8px 10px;
  border-radius: 8px;
  cursor: pointer;
  font-size: 13px;
  color: #1e293b;
  transition: background 0.12s ease;
}
.notif-option-item:hover {
  background: #eff6ff;
}
.notif-option-item.selected {
  background: #eef2ff;
  color: #3730a3;
  font-weight: 700;
}
.notif-pill-ready {
  font-size: 10.5px;
  padding: 2px 7px;
  border-radius: 999px;
  background: #dcfce7;
  color: #166534;
  font-weight: 700;
}
.notif-pill-none {
  font-size: 10.5px;
  padding: 2px 7px;
  border-radius: 999px;
  background: #f1f5f9;
  color: #64748b;
  font-weight: 600;
}
.notif-label {
  font-size: 12.5px;
  font-weight: 700;
  color: #334155;
  margin-bottom: 6px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.notif-input,
.notif-textarea {
  width: 100%;
  border-radius: 10px !important;
  border: 1.5px solid #cbd5e1 !important;
  padding: 10px 14px !important;
  font-size: 13.5px !important;
  color: #0f172a !important;
  background: #ffffff !important;
  transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.notif-input:focus,
.notif-textarea:focus {
  border-color: #4f46e5 !important;
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12) !important;
  outline: none;
}
.notif-textarea {
  min-height: 120px;
  resize: vertical;
  line-height: 1.5;
}
.notif-quick-chips {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
  margin-top: 8px;
}
.notif-chip {
  font-size: 11.5px;
  font-weight: 600;
  padding: 4px 10px;
  border-radius: 999px;
  border: 1px solid #cbd5e1;
  background: #f8fafc;
  color: #334155;
  cursor: pointer;
  transition: all 0.15s ease;
}
.notif-chip:hover {
  border-color: #4f46e5;
  background: #eef2ff;
  color: #3730a3;
}
.phone-preview-shell {
  background: linear-gradient(160deg, #0f172a 0%, #1e293b 100%);
  border-radius: 20px;
  padding: 18px;
  color: #f8fafc;
  border: 1px solid rgba(245, 183, 0, 0.25);
}
.phone-notif-card {
  background: rgba(255, 255, 255, 0.96);
  color: #0f172a;
  border-radius: 14px;
  padding: 12px 14px;
  display: flex;
  gap: 12px;
  align-items: flex-start;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
}
.phone-notif-logo {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  border: 1.5px solid #f5b700;
  object-fit: cover;
  flex-shrink: 0;
}
</style>

<div class="card">
  <div class="card-body">
    <div class="d-flex align-items-center justify-content-between flex-wrap mb-3 pb-2" style="border-bottom:1px solid #e2e8f0; gap:10px;">
      <div>
        <h4 class="mb-0 font-weight-bold" style="color:#0f172a;">
          <i class="fa fa-bell mr-2" style="color:#f5b700;"></i>Push Notification Center
        </h4>
        <small class="text-muted">Send instant push alerts to all users or a specific player</small>
      </div>
      <div class="d-flex align-items-center" style="gap:8px;">
        <span class="badge badge-dark p-2">Total Users: <?= count($userRows) ?></span>
        <span class="badge badge-success p-2">Push Ready: <?= $pushReadyCount ?></span>
      </div>
    </div>

    <?php if (!empty($success)): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius:10px;">
        <i class="fa fa-check-circle mr-1"></i> <?= htmlspecialchars($success) ?>
        <button type="button" class="close" data-dismiss="alert">&times;</button>
      </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius:10px;">
        <i class="fa fa-exclamation-triangle mr-1"></i> <?= htmlspecialchars($error) ?>
        <button type="button" class="close" data-dismiss="alert">&times;</button>
      </div>
    <?php endif; ?>

    <div class="notif-grid">
      <!-- Left: Compose Form -->
      <form method="POST" id="notifForm">
        <input type="hidden" name="user" id="selectedUserInput" value="0" required>

        <div class="form-group mb-3">
          <label class="notif-label">
            <span>Select Recipient</span>
            <span class="text-muted" style="font-weight:500; font-size:11px;">Search by mobile or name</span>
          </label>
          <div class="notif-picker" id="userPicker">
            <button type="button" class="notif-picker-trigger" id="pickerTrigger">
              <span id="pickerLabel">All Users (<?= $pushReadyCount ?> Push Ready)</span>
              <i class="fa fa-chevron-down text-muted"></i>
            </button>
            <div class="notif-picker-menu">
              <div class="notif-search-wrap">
                <i class="fa fa-search"></i>
                <input
                  type="text"
                  id="userSearchInput"
                  class="notif-search-input"
                  placeholder="Type mobile number or name to filter..."
                  autocomplete="off"
                >
              </div>
              <div class="notif-options-list" id="userOptionsList">
                <div
                  class="notif-option-item selected"
                  data-value="0"
                  data-search="all users broadcast"
                  data-label="All Users (<?= $pushReadyCount ?> Push Ready)"
                >
                  <span><i class="fa fa-users mr-2 text-primary"></i><strong>All Users (Broadcast)</strong></span>
                  <span class="notif-pill-ready"><?= $pushReadyCount ?> Active</span>
                </div>
                <?php foreach ($userRows as $row):
                    $hasFcm = !empty(trim((string)$row->fcm_token));
                    $uName = trim((string)$row->name);
                    $uMob = trim((string)$row->mobile);
                    $label = $uMob . ($uName !== '' ? " — " . $uName : "");
                ?>
                <div
                  class="notif-option-item"
                  data-value="<?= (int)$row->id ?>"
                  data-search="<?= strtolower(htmlspecialchars($uMob . ' ' . $uName)) ?>"
                  data-label="<?= htmlspecialchars($label) ?>"
                >
                  <span>
                    <strong style="font-family:monospace;"><?= htmlspecialchars($uMob) ?></strong>
                    <?php if ($uName !== ''): ?>
                      <span class="text-muted ml-1">• <?= htmlspecialchars($uName) ?></span>
                    <?php endif; ?>
                  </span>
                  <?php if ($hasFcm): ?>
                    <span class="notif-pill-ready">Push Ready</span>
                  <?php else: ?>
                    <span class="notif-pill-none">No Token</span>
                  <?php endif; ?>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>

        <div class="form-group mb-3">
          <label class="notif-label" for="notifTitleInput">
            <span>Notification Title</span>
            <span id="titleCounter" class="text-muted" style="font-weight:500; font-size:11px;">0 / 80</span>
          </label>
          <input
            type="text"
            id="notifTitleInput"
            name="title"
            maxlength="80"
            placeholder="e.g. DESAWAR Result Declared!"
            class="notif-input"
            required
          >
        </div>

        <div class="form-group mb-3">
          <label class="notif-label" for="notifMsgInput">
            <span>Notification Message</span>
            <span id="msgCounter" class="text-muted" style="font-weight:500; font-size:11px;">0 / 300</span>
          </label>
          <textarea
            id="notifMsgInput"
            name="message"
            maxlength="300"
            placeholder="Write a clear message for your players..."
            class="notif-textarea"
            required
          ></textarea>
          <div class="notif-quick-chips">
            <button type="button" class="notif-chip" data-t="Result Declared! 🎉" data-m="Aaj ka live result declare ho gaya hai. App open karein aur check karein!">+ Result Template</button>
            <button type="button" class="notif-chip" data-t="Market Open Now 🔥" data-m="Naya market open ho chuka hai! Abhi apna game play karein — Jodi 980 Rate.">+ Market Open</button>
            <button type="button" class="notif-chip" data-t="Fast Deposit & Withdrawal 💰" data-m="Instant UPI/QR Deposit aur 5-minute Withdrawal chalu hai. Abhi play karein!">+ Deposit Offer</button>
          </div>
        </div>

        <div class="d-flex justify-content-end pt-2">
          <button class="btn btn-success px-4 py-2" name="submit" value="1" type="submit" id="sendNotifBtn">
            <i class="fa fa-paper-plane mr-2"></i>Send Notification
          </button>
        </div>
      </form>

      <!-- Right: Live Mobile Notification Preview -->
      <div class="phone-preview-shell">
        <div class="d-flex align-items-center justify-content-between mb-3" style="font-size:11px; color:#94a3b8;">
          <span><i class="fa fa-mobile-alt mr-1"></i> Live Android Preview</span>
          <span>Now</span>
        </div>
        <div class="phone-notif-card">
          <img src="<?= base_url('assets/images/casino-logo.png?v=2') ?>" alt="AGNI BABA" class="phone-notif-logo">
          <div style="min-width:0; flex:1;">
            <div class="d-flex justify-content-between align-items-center">
              <span style="font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase;">AGNI BABA</span>
              <span style="font-size:10px; color:#94a3b8;">now</span>
            </div>
            <div id="previewTitle" style="font-size:13.5px; font-weight:700; color:#0f172a; margin-top:2px; word-break:break-word;">
              Notification Title Preview
            </div>
            <div id="previewMsg" style="font-size:12px; color:#475569; margin-top:3px; line-height:1.4; word-break:break-word;">
              Your message will appear here in real time as you type...
            </div>
          </div>
        </div>
        <div class="mt-3 p-2" style="background:rgba(255,255,255,0.06); border-radius:10px; font-size:11.5px; color:#cbd5e1; line-height:1.5;">
          <strong style="color:#f5b700;">Target:</strong> <span id="previewTarget">All Users (<?= $pushReadyCount ?> Push Ready)</span><br>
          <span style="color:#94a3b8;">Only users who allowed notifications on the AGNI BABA app/website have a Push Ready token.</span>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(function() {
  var picker = document.getElementById('userPicker');
  var trigger = document.getElementById('pickerTrigger');
  var search = document.getElementById('userSearchInput');
  var list = document.getElementById('userOptionsList');
  var hiddenInput = document.getElementById('selectedUserInput');
  var labelEl = document.getElementById('pickerLabel');
  var previewTarget = document.getElementById('previewTarget');

  trigger.addEventListener('click', function() {
    picker.classList.toggle('open');
    if (picker.classList.contains('open')) {
      setTimeout(function() { search.focus(); }, 50);
    }
  });

  document.addEventListener('click', function(e) {
    if (!picker.contains(e.target)) {
      picker.classList.remove('open');
    }
  });

  search.addEventListener('input', function() {
    var q = this.value.trim().toLowerCase();
    var items = list.querySelectorAll('.notif-option-item');
    items.forEach(function(item) {
      var hay = item.getAttribute('data-search') || '';
      item.style.display = (!q || hay.indexOf(q) !== -1) ? 'flex' : 'none';
    });
  });

  list.addEventListener('click', function(e) {
    var item = e.target.closest('.notif-option-item');
    if (!item) return;
    list.querySelectorAll('.notif-option-item').forEach(function(el) { el.classList.remove('selected'); });
    item.classList.add('selected');
    hiddenInput.value = item.getAttribute('data-value');
    var lbl = item.getAttribute('data-label');
    labelEl.textContent = lbl;
    previewTarget.textContent = lbl;
    picker.classList.remove('open');
  });

  var titleInput = document.getElementById('notifTitleInput');
  var msgInput = document.getElementById('notifMsgInput');
  var titleCount = document.getElementById('titleCounter');
  var msgCount = document.getElementById('msgCounter');
  var prevTitle = document.getElementById('previewTitle');
  var prevMsg = document.getElementById('previewMsg');

  function syncPreview() {
    titleCount.textContent = titleInput.value.length + ' / 80';
    msgCount.textContent = msgInput.value.length + ' / 300';
    prevTitle.textContent = titleInput.value.trim() || 'Notification Title Preview';
    prevMsg.textContent = msgInput.value.trim() || 'Your message will appear here in real time as you type...';
  }
  titleInput.addEventListener('input', syncPreview);
  msgInput.addEventListener('input', syncPreview);

  document.querySelectorAll('.notif-chip').forEach(function(chip) {
    chip.addEventListener('click', function() {
      titleInput.value = this.getAttribute('data-t');
      msgInput.value = this.getAttribute('data-m');
      syncPreview();
    });
  });

  document.getElementById('notifForm').addEventListener('submit', function() {
    var btn = document.getElementById('sendNotifBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin mr-2"></i>Sending...';
  });
})();
</script>
