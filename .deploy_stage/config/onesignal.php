<?php
/**
 * Centre de l'Occaz — Notifications Push via OneSignal
 *
 * Configuration :
 *   - Créer un compte sur https://onesignal.com
 *   - Créer une app Web Push
 *   - Copier l'App ID et la REST API Key dans config/database.php :
 *       define('ONESIGNAL_APP_ID',  'xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx');
 *       define('ONESIGNAL_REST_KEY', 'os_v2_app_xxxxxxxxxxxxxxxxxxxxxxxx');
 *
 * Usage :
 *   OneSignalNotifier::send('Nouvelle commande', 'BMW Série 3 — Jean Dupont', '/admin/commandes');
 */
class OneSignalNotifier
{
    /**
     * Envoie une notification push à tous les abonnés admin.
     *
     * @param string $title   Titre de la notification
     * @param string $message Corps du message
     * @param string $url     URL à ouvrir au clic (relatif au site)
     * @return bool
     */
    public static function send(string $title, string $message, string $url = '/admin/dashboard'): bool
    {
        $appId  = defined('ONESIGNAL_APP_ID')  ? ONESIGNAL_APP_ID  : '';
        $apiKey = defined('ONESIGNAL_REST_KEY') ? ONESIGNAL_REST_KEY : '';

        if (empty($appId) || empty($apiKey)) {
            return false; // OneSignal non configuré — silencieux
        }

        $fullUrl = BASE_URL . $url;

        $payload = json_encode([
            'app_id'            => $appId,
            'included_segments' => ['Subscribed Users'],
            'headings'          => ['en' => $title, 'fr' => $title],
            'contents'          => ['en' => $message, 'fr' => $message],
            'url'               => $fullUrl,
            'web_url'           => $fullUrl,
            'chrome_web_icon'   => BASE_URL . '/public/images/favicon.svg',
        ]);

        $ch = curl_init('https://onesignal.com/api/v1/notifications');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json; charset=utf-8',
                'Authorization: Basic ' . $apiKey,
            ],
            CURLOPT_TIMEOUT => 10,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            error_log('[OneSignal] Erreur ' . $httpCode . ' : ' . $response);
            return false;
        }

        return true;
    }
}
