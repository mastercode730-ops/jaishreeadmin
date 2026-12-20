<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . '../vendor/autoload.php';  // Load Firebase SDK

use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Firebase\Messaging\WebPushConfig;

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
 * Sends FCM HTTP v1 notifications accurately to a single token or an array of tokens
 * using sendMulticast() in batches of 500 (never leaks single-user notifications to a global topic).
 */
if (!function_exists('send_firebase_notification')) {
    function send_firebase_notification($deviceTokens, $title, $message) {
        // Normalize input to a clean unique array of non-empty tokens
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
            $messaging = get_firebase_messaging();
            $notification = Notification::create($title, $message);
            $webPush = WebPushConfig::fromArray([
                'notification' => [
                    'title' => $title,
                    'body' => $message,
                    'icon' => 'https://agnibaba.com/agni-baba-logo.png',
                    'badge' => 'https://agnibaba.com/agni-baba-logo.png',
                ],
                'fcm_options' => [
                    'link' => 'https://agnibaba.com/dashboard',
                ],
            ]);

            $cloudMessage = CloudMessage::new()
                ->withNotification($notification)
                ->withWebPushConfig($webPush)
                ->withData([
                    'title' => (string)$title,
                    'body' => (string)$message,
                    'click_action' => 'https://agnibaba.com/dashboard',
                ]);

            $totalSuccess = 0;
            $totalFailure = 0;
            $sampleError = '';

            // Firebase multicast supports up to 500 tokens per batch
            foreach (array_chunk($tokens, 500) as $chunk) {
                $report = $messaging->sendMulticast($cloudMessage, $chunk);
                $totalSuccess += $report->successes()->count();
                $totalFailure += $report->failures()->count();

                if ($sampleError === '' && $report->hasFailures()) {
                    foreach ($report->failures()->getItems() as $failure) {
                        $sampleError = $failure->error()->getMessage();
                        break;
                    }
                }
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
