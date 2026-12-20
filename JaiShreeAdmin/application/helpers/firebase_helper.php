<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . '../vendor/autoload.php';  // Load Google Auth / Firebase SDK

use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

if (!function_exists('get_firebase_messaging')) {
    function get_firebase_messaging() {
        $serviceAccountPath = APPPATH . "config/firebase-service-account.json";
        if (!file_exists($serviceAccountPath)) {
            throw new Exception("Firebase service account file not found.");
        }
        $firebase = (new Factory)->withServiceAccount($serviceAccountPath);
        return $firebase->createMessaging();
    }
}

if (!function_exists('subscribe_to_topic')) {
    function subscribe_to_topic($topic, $deviceTokens) {
        $messaging = get_firebase_messaging();
        $messaging->subscribeToTopic($topic, $deviceTokens);
        return "Users subscribed to topic: $topic";
    }
}

if (!function_exists('send_topic_notification')) {
    function send_topic_notification($topic, $title, $message) {
        $messaging = get_firebase_messaging();
        $notification = Notification::create($title, $message);
        $cloudMessage = CloudMessage::withTarget('topic', $topic)->withNotification($notification);
        return $messaging->send($cloudMessage);
    }
}

/**
 * Sends push notifications directly via Firebase Cloud Messaging HTTP v1 API
 * (https://fcm.googleapis.com/v1/projects/{project_id}/messages:send)
 * using parallel curl_multi batches (avoids Google's retired /batch endpoint).
 */
if (!function_exists('send_firebase_notification')) {
    function send_firebase_notification($deviceTokens, $title, $message, $validateOnly = false) {
        if (is_string($deviceTokens)) {
            $trimmed = trim($deviceTokens);
            $tokens = $trimmed !== '' ? [$trimmed] : [];
        } elseif (is_array($deviceTokens)) {
            $tokens = array_values(array_unique(array_filter(array_map('trim', $deviceTokens))));
        } else {
            $tokens = [];
        }

        if (empty($tokens)) {
            return [
                'status' => false,
                'total' => 0,
                'success_count' => 0,
                'failure_count' => 0,
                'error' => 'No valid FCM device tokens provided.',
            ];
        }

        try {
            $serviceAccountPath = APPPATH . "config/firebase-service-account.json";
            if (!file_exists($serviceAccountPath)) {
                throw new Exception("Firebase service account file not found.");
            }

            $saJson = json_decode(file_get_contents($serviceAccountPath), true);
            $projectId = $saJson['project_id'] ?? 'aghorimatka-2697d';

            $client = new Google\Client();
            $client->setAuthConfig($serviceAccountPath);
            $client->addScope("https://www.googleapis.com/auth/firebase.messaging");
            $tokenResp = $client->fetchAccessTokenWithAssertion();

            if (empty($tokenResp['access_token'])) {
                throw new Exception("Failed to obtain Firebase OAuth2 access token.");
            }
            $accessToken = $tokenResp['access_token'];
            $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";
            $headers = [
                "Authorization: Bearer {$accessToken}",
                "Content-Type: application/json",
            ];

            $totalSuccess = 0;
            $totalFailure = 0;
            $sampleError = '';

            // Send in parallel batches of 25 using curl_multi
            foreach (array_chunk($tokens, 25) as $chunk) {
                $mh = curl_multi_init();
                $handles = [];

                foreach ($chunk as $tok) {
                    $payload = [
                        'validate_only' => (bool)$validateOnly,
                        'message' => [
                            'token' => $tok,
                            'notification' => [
                                'title' => (string)$title,
                                'body' => (string)$message,
                            ],
                            'webpush' => [
                                'notification' => [
                                    'title' => (string)$title,
                                    'body' => (string)$message,
                                    'icon' => 'https://agnibaba.com/agni-baba-logo.png',
                                    'badge' => 'https://agnibaba.com/agni-baba-logo.png',
                                ],
                                'fcm_options' => [
                                    'link' => 'https://agnibaba.com/dashboard',
                                ],
                            ],
                            'data' => [
                                'title' => (string)$title,
                                'body' => (string)$message,
                                'click_action' => 'https://agnibaba.com/dashboard',
                            ],
                        ],
                    ];

                    $ch = curl_init($url);
                    curl_setopt_array($ch, [
                        CURLOPT_POST => true,
                        CURLOPT_HTTPHEADER => $headers,
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_TIMEOUT => 15,
                        CURLOPT_POSTFIELDS => json_encode($payload),
                    ]);
                    curl_multi_add_handle($mh, $ch);
                    $handles[] = $ch;
                }

                $running = null;
                do {
                    curl_multi_exec($mh, $running);
                    if ($running) {
                        curl_multi_select($mh, 0.2);
                    }
                } while ($running > 0);

                foreach ($handles as $ch) {
                    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    $body = curl_multi_getcontent($ch);
                    if ($httpCode >= 200 && $httpCode < 300) {
                        $totalSuccess++;
                    } else {
                        $totalFailure++;
                        if ($sampleError === '') {
                            $decoded = json_decode((string)$body, true);
                            $sampleError = $decoded['error']['message'] ?? ("HTTP {$httpCode}");
                        }
                    }
                    curl_multi_remove_handle($mh, $ch);
                    curl_close($ch);
                }

                curl_multi_close($mh);
            }

            return [
                'status' => $totalSuccess > 0,
                'total' => count($tokens),
                'success_count' => $totalSuccess,
                'failure_count' => $totalFailure,
                'error' => $sampleError,
            ];
        } catch (Throwable $e) {
            return [
                'status' => false,
                'total' => count($tokens),
                'success_count' => 0,
                'failure_count' => count($tokens),
                'error' => $e->getMessage(),
            ];
        }
    }
}
