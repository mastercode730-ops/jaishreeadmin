<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Native PostgreSQL + Telegram/WhatsApp Broadcast Library for Betting King Admin Panel
 * Connects directly to the shared Supabase PostgreSQL database so all linked websites
 * and group notifications update immediately with zero dependency on Render.
 */
class Betting_king_db
{
    private $pdo = null;

    // Shared Supabase PostgreSQL credentials (same DB used by linked result websites)
    private $dsn = 'pgsql:host=aws-0-ap-northeast-1.pooler.supabase.com;port=5432;dbname=postgres;sslmode=require';
    private $dbUser = 'postgres.ujfmnrqxmmtondsxhldf';
    private $dbPass = 'Bettingking@123';

    private $brandedBanners = array(
        'AgACAgUAAyEGAATprb6VAAMLaoKnKzqcGd7vTQcPg9gVyVCNOvUAArESaxsc2xFUUMWZ44vRJIYBAAMCAAN5AAM9BA',
        'AgACAgUAAyEGAATprb6VAAMOaoKpErfXubCaYwABPhzuraJL0_o8AAK0EmsbHNsRVLydyko6edQqAQADAgADeQADPQQ',
        'AgACAgUAAyEGAATprb6VAAMMaoKnLbBlcoo_iJ3V3ISXBK2lA5oAArISaxsc2xFUpL8X1AzgXzsBAAMCAAN5AAM9BA',
        'AgACAgUAAyEGAATprb6VAAMNaoKnL52DD-97hYIJDIvMOm667CIAArMSaxsc2xFUBvNSLTfRAAGsAQADAgADeQADPQQ',
    );

    public function __construct()
    {
        date_default_timezone_set('Asia/Kolkata');
    }

    private function conn()
    {
        if ($this->pdo === null) {
            $this->pdo = new PDO($this->dsn, $this->dbUser, $this->dbPass, array(
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_TIMEOUT => 10,
            ));
        }
        return $this->pdo;
    }

    public function nameToSlug($name)
    {
        $slug = strtolower(trim((string)$name));
        $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
        $slug = preg_replace('/\s+/', '-', $slug);
        return $slug;
    }

    public function getSetting($key, $default = '')
    {
        $stmt = $this->conn()->prepare('SELECT value FROM settings WHERE key = ? LIMIT 1');
        $stmt->execute(array($key));
        $row = $stmt->fetch();
        return ($row && isset($row['value'])) ? $row['value'] : $default;
    }

    public function setSetting($key, $value)
    {
        $stmt = $this->conn()->prepare(
            'INSERT INTO settings (key, value) VALUES (?, ?) ON CONFLICT (key) DO UPDATE SET value = EXCLUDED.value'
        );
        $stmt->execute(array($key, (string)$value));
    }

    public function getAllSettings()
    {
        $rows = $this->conn()->query('SELECT key, value FROM settings')->fetchAll();
        $out = array();
        foreach ($rows as $r) {
            $out[$r['key']] = $r['value'];
        }
        return $out;
    }

    public function saveBroadcastSettings($data)
    {
        $allowed = array(
            'notify_telegram',
            'notify_whatsapp',
            'notify_send_to',
            'telegram_bot_token',
            'telegram_chat_id',
            'telegram_use_image',
            'telegram_image_url',
            'whatsapp_phone',
            'whatsapp_api_key',
        );
        foreach ($allowed as $key) {
            if (array_key_exists($key, $data)) {
                $this->setSetting($key, $data[$key]);
            }
        }
        return true;
    }

    public function getAnnouncement()
    {
        return array(
            'active' => $this->getSetting('announcement_active', '0') === '1',
            'text' => $this->getSetting('current_announcement', ''),
        );
    }

    public function saveAnnouncement($text)
    {
        $text = trim((string)$text);
        $this->setSetting('current_announcement', $text);
        $this->setSetting('announcement_active', $text !== '' ? '1' : '0');
        return true;
    }

    public function clearAnnouncement()
    {
        $this->setSetting('current_announcement', '');
        $this->setSetting('announcement_active', '0');
        return true;
    }

    public function getAllGames()
    {
        $stmt = $this->conn()->query('SELECT * FROM games ORDER BY category DESC, display_order ASC, id ASC');
        return $stmt->fetchAll();
    }

    public function getTodayBoard($dateStr = null)
    {
        $todayStr = ($dateStr && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateStr)) ? $dateStr : date('Y-m-d');
        $yesterdayStr = date('Y-m-d', strtotime($todayStr . ' -1 day'));

        $games = $this->conn()->query(
            'SELECT * FROM games WHERE is_active = 1 ORDER BY category DESC, display_order ASC, id ASC'
        )->fetchAll();

        $stmt = $this->conn()->prepare('SELECT game_code, result_date, number, remarks, updated_at FROM results WHERE result_date IN (?, ?)');
        $stmt->execute(array($todayStr, $yesterdayStr));
        $results = $stmt->fetchAll();

        $map = array();
        foreach ($results as $r) {
            $map[$r['game_code']][$r['result_date']] = $r;
        }

        $board = array();
        foreach ($games as $g) {
            $code = $g['code'];
            $board[] = array(
                'id' => $g['id'],
                'code' => $code,
                'name' => $g['name'],
                'slug' => !empty($g['slug']) ? $g['slug'] : $this->nameToSlug($g['name']),
                'draw_time' => $g['draw_time'],
                'category' => $g['category'],
                'is_main' => (int)$g['is_main'],
                'is_highlight' => (int)$g['is_highlight'],
                'is_active' => (int)$g['is_active'],
                'yesterday_number' => isset($map[$code][$yesterdayStr]['number']) ? $map[$code][$yesterdayStr]['number'] : '--',
                'today_number' => isset($map[$code][$todayStr]['number']) ? $map[$code][$todayStr]['number'] : 'XX',
                'today_remarks' => isset($map[$code][$todayStr]['remarks']) ? $map[$code][$todayStr]['remarks'] : '',
                'updated_at' => isset($map[$code][$todayStr]['updated_at']) ? $map[$code][$todayStr]['updated_at'] : null,
            );
        }

        return array(
            'today_date' => $todayStr,
            'yesterday_date' => $yesterdayStr,
            'data' => $board,
        );
    }

    public function getRecentResults($limit = 30)
    {
        $limit = max(1, min(100, (int)$limit));
        $sql = "SELECT r.id, r.game_code, COALESCE(g.name, r.game_code) AS game_name, r.result_date, r.number, r.remarks, r.updated_at
                FROM results r
                LEFT JOIN games g ON g.code = r.game_code
                ORDER BY r.updated_at DESC NULLS LAST, r.result_date DESC, r.id DESC
                LIMIT {$limit}";
        return $this->conn()->query($sql)->fetchAll();
    }

    public function publishResult($gameCode, $date, $number, $remarks = '', $drawTime = '')
    {
        $gameCode = trim((string)$gameCode);
        $date = trim((string)$date);
        $formattedNumber = str_pad(preg_replace('/\D/', '', (string)$number), 2, '0', STR_PAD_LEFT);
        $remarksText = trim((string)$remarks);
        $drawTime = trim((string)$drawTime);

        if ($gameCode === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || strlen($formattedNumber) > 2) {
            throw new Exception('Invalid game, date, or 2-digit number (00-99).');
        }

        $stmt = $this->conn()->prepare(
            'INSERT INTO results (game_code, result_date, number, remarks, updated_at)
             VALUES (?, ?, ?, ?, CURRENT_TIMESTAMP)
             ON CONFLICT (game_code, result_date) DO UPDATE SET
               number = EXCLUDED.number,
               remarks = EXCLUDED.remarks,
               updated_at = CURRENT_TIMESTAMP'
        );
        $stmt->execute(array($gameCode, $date, $formattedNumber, $remarksText));

        if ($drawTime !== '') {
            $dtStmt = $this->conn()->prepare('UPDATE games SET draw_time = ? WHERE code = ?');
            $dtStmt->execute(array($drawTime, $gameCode));
        }

        if ($remarksText !== '') {
            $this->setSetting('current_announcement', $remarksText);
            $this->setSetting('announcement_active', '1');
        }

        $gStmt = $this->conn()->prepare('SELECT name FROM games WHERE code = ? LIMIT 1');
        $gStmt->execute(array($gameCode));
        $gRow = $gStmt->fetch();
        $gameName = $gRow ? $gRow['name'] : $gameCode;

        $notifications = $this->sendResultNotifications($gameName, $gameCode, $formattedNumber, $date, $remarksText);

        return array(
            'game_code' => $gameCode,
            'game_name' => $gameName,
            'date' => $date,
            'number' => $formattedNumber,
            'notifications' => $notifications,
        );
    }

    public function saveGame($data)
    {
        $code = strtoupper(trim((string)($data['code'] ?? '')));
        $name = trim((string)($data['name'] ?? ''));
        $drawTime = trim((string)($data['draw_time'] ?? ''));
        $category = strtoupper(trim((string)($data['category'] ?? 'REST')));
        if (!in_array($category, array('LIVE', 'NEXT', 'REST'), true)) {
            $category = 'REST';
        }
        $isMain = !empty($data['is_main']) ? 1 : 0;
        $isHighlight = !empty($data['is_highlight']) ? 1 : 0;
        $displayOrder = isset($data['display_order']) ? (int)$data['display_order'] : 0;
        $isActive = isset($data['is_active']) ? (!empty($data['is_active']) ? 1 : 0) : 1;

        if ($code === '' || $name === '') {
            throw new Exception('Game code and name are required.');
        }

        $slug = $this->nameToSlug($name);
        $stmt = $this->conn()->prepare(
            'INSERT INTO games (code, name, slug, draw_time, category, is_main, is_highlight, display_order, is_active)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
             ON CONFLICT (code) DO UPDATE SET
               name = EXCLUDED.name,
               slug = EXCLUDED.slug,
               draw_time = EXCLUDED.draw_time,
               category = EXCLUDED.category,
               is_main = EXCLUDED.is_main,
               is_highlight = EXCLUDED.is_highlight,
               display_order = EXCLUDED.display_order,
               is_active = EXCLUDED.is_active'
        );
        $stmt->execute(array($code, $name, $slug, $drawTime, $category, $isMain, $isHighlight, $displayOrder, $isActive));
        return true;
    }

    public function toggleGameActive($gameCode, $isActive)
    {
        $stmt = $this->conn()->prepare('UPDATE games SET is_active = ? WHERE code = ?');
        $stmt->execute(array($isActive ? 1 : 0, trim((string)$gameCode)));
        return true;
    }

    public function buildResultMessage($gameName, $gameCode, $number, $date, $remarks = '')
    {
        $formattedDate = implode('-', array_reverse(explode('-', $date)));
        $time = date('h:i A');
        $msg = "🏆 <b>SATTA KING RESULT</b> 🏆\n"
             . "━━━━━━━━━━━━━━━━━━━━\n"
             . "🎮 <b>Game:</b> {$gameName} ({$gameCode})\n"
             . "🔢 <b>Lucky Number:</b> <b>{$number}</b>\n"
             . "📅 <b>Date:</b> {$formattedDate}\n"
             . "⏰ <b>Time:</b> {$time}\n"
             . "━━━━━━━━━━━━━━━━━━━━";

        if (trim((string)$remarks) !== '') {
            $msg .= "\n📢 <b>Announcement:</b> " . trim((string)$remarks);
        }
        $msg .= "\n\n✅ <i>Check live results on our website!</i>";
        return $msg;
    }

    public function sendResultNotifications($gameName, $gameCode, $number, $date, $remarks = '')
    {
        $sendTo = $this->getSetting('notify_send_to', 'both');
        $notifyTelegram = $this->getSetting('notify_telegram', '0') === '1';
        $notifyWhatsapp = $this->getSetting('notify_whatsapp', '0') === '1';

        $message = $this->buildResultMessage($gameName, $gameCode, $number, $date, $remarks);
        $out = array('telegram' => null, 'whatsapp' => null);

        if ($notifyTelegram && ($sendTo === 'both' || $sendTo === 'telegram')) {
            $out['telegram'] = $this->sendTelegramMessage($message);
        }
        if ($notifyWhatsapp && ($sendTo === 'both' || $sendTo === 'whatsapp')) {
            $out['whatsapp'] = $this->sendWhatsAppMessage($message);
        }
        return $out;
    }

    public function sendTelegramMessage($message)
    {
        $botToken = trim($this->getSetting('telegram_bot_token', ''));
        $chatIdRaw = trim($this->getSetting('telegram_chat_id', ''));
        if ($botToken === '' || $chatIdRaw === '') {
            return array('success' => false, 'error' => 'Telegram not configured');
        }

        $useImage = $this->getSetting('telegram_use_image', '1') !== '0';
        $customImageUrl = trim($this->getSetting('telegram_image_url', ''));
        $bannerIdx = (int)($this->getSetting('telegram_banner_idx', '0'));
        $photoUrl = $customImageUrl !== '' ? $customImageUrl : $this->brandedBanners[$bannerIdx % count($this->brandedBanners)];
        $this->setSetting('telegram_banner_idx', ($bannerIdx + 1) % count($this->brandedBanners));

        $chatIds = array_values(array_filter(array_map('trim', preg_split('/[\r\n,;]+/', $chatIdRaw))));
        if (empty($chatIds)) {
            return array('success' => false, 'error' => 'No valid Telegram Chat IDs found');
        }

        $baseApi = 'https://api.telegram.org/bot' . $botToken;
        $successCount = 0;
        $lastError = '';

        foreach ($chatIds as $chatId) {
            $sent = false;
            if ($useImage && $photoUrl !== '') {
                $res = $this->httpPostJson($baseApi . '/sendPhoto', array(
                    'chat_id' => $chatId,
                    'photo' => $photoUrl,
                    'caption' => $message,
                    'parse_mode' => 'HTML',
                ));
                if (!empty($res['ok'])) {
                    $sent = true;
                }
            }
            if (!$sent) {
                $res = $this->httpPostJson($baseApi . '/sendMessage', array(
                    'chat_id' => $chatId,
                    'text' => $message,
                    'parse_mode' => 'HTML',
                ));
                if (!empty($res['ok'])) {
                    $sent = true;
                } else {
                    $lastError = isset($res['description']) ? $res['description'] : 'Telegram API error';
                }
            }
            if ($sent) {
                $successCount++;
            }
        }

        if ($successCount > 0) {
            return array('success' => true, 'count' => $successCount, 'total' => count($chatIds));
        }
        return array('success' => false, 'error' => $lastError ?: 'Failed to send to Telegram');
    }

    public function sendWhatsAppMessage($message)
    {
        $phone = trim($this->getSetting('whatsapp_phone', ''));
        $apiKey = trim($this->getSetting('whatsapp_api_key', ''));
        if ($phone === '' || $apiKey === '') {
            return array('success' => false, 'error' => 'WhatsApp not configured');
        }

        $plain = strip_tags($message);
        $url = 'https://api.callmebot.com/whatsapp.php?phone=' . rawurlencode($phone)
             . '&text=' . rawurlencode($plain)
             . '&apikey=' . rawurlencode($apiKey);

        $ch = curl_init($url);
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_SSL_VERIFYPEER => false,
        ));
        $body = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($body !== false && $code >= 200 && $code < 300 && stripos($body, 'success') !== false) {
            return array('success' => true);
        }
        return array('success' => false, 'error' => $err ?: trim((string)$body));
    }

    private function httpPostJson($url, $payload)
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, array(
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
            CURLOPT_POSTFIELDS => json_encode($payload),
        ));
        $resp = curl_exec($ch);
        curl_close($ch);
        $decoded = json_decode((string)$resp, true);
        return is_array($decoded) ? $decoded : array('ok' => false, 'description' => 'Invalid response');
    }
}
