<?php
declare(strict_types=1);

/**
 * Thin client for the Denkim API (denkimAPILogic / MainPackages.*).
 *
 * Wraps three endpoints:
 *   - AdministratorLogin              (authenticate a real Wallet Yangu / admin account)
 *   - AdministratorCreatePaymentRequest (create a pending Wallet Yangu payment request)
 *   - AdministratorFetchPaymentRequest  (poll payment requests by status/direction)
 *
 * Every method returns a plain array shaped like:
 *   ['success' => bool, 'data' => array|null, 'error' => string|null]
 * so callers never need to touch cURL, HTTP codes, or raw JSON directly.
 */
final class DenkimClient
{
    private string $baseUrl;
    private string $apiKey;
    private int $timeoutSeconds;

    public function __construct(string $baseUrl, string $apiKey, int $timeoutSeconds = 15)
    {
        $this->baseUrl = rtrim($baseUrl, '/') . '/';
        $this->apiKey = $apiKey;
        $this->timeoutSeconds = $timeoutSeconds;
    }

    /**
     * Authenticates a real administrator / merchant Wallet Yangu account.
     * Client-only accounts are not matched by this endpoint (Denkim API docs).
     */
    public function login(string $username, string $password, ?string $playerId = null): array
    {
        $username = trim($username);
        if ($username === '' || $password === '') {
            return ['success' => false, 'data' => null, 'error' => 'Enter your email address and password.'];
        }

        $fields = ['username' => $username, 'password' => $password];
        if ($playerId !== null && $playerId !== '') {
            $fields['player_id'] = $playerId;
        }

        $result = $this->post('MainPackages.AdministratorLogin', $fields, [
            'Origin: /login.php',
        ]);

        if (!$result['success']) {
            return $result;
        }

        $json = $result['data'];

        // The API returns an empty body for blank credentials and can 500 on
        // malformed requests; both are already caught in post(). From here we
        // only need to check the documented `check` flag.
        if (empty($json['check'])) {
            return ['success' => false, 'data' => null, 'error' => 'Invalid email address or password.'];
        }

        return ['success' => true, 'data' => $json, 'error' => null];
    }

    /**
     * Creates (or reuses) a pending payment request from $fromEmail to $toEmail.
     * Requires an active session obtained from login().
     */
    public function createPaymentRequest(
        string $sessionKey,
        string $cookie,
        string $fromEmail,
        string $toEmail,
        string $purpose,
        int $amount
    ): array {
        if ($sessionKey === '' || $fromEmail === '' || $toEmail === '' || $purpose === '') {
            return ['success' => false, 'data' => null, 'error' => 'Please fill in the required fields'];
        }
        if ($amount <= 0) {
            return ['success' => false, 'data' => null, 'error' => 'Amount must be a whole number greater than 0.'];
        }
        if (strcasecmp($fromEmail, $toEmail) === 0) {
            return ['success' => false, 'data' => null, 'error' => 'Sender Cannot be same as recipient.'];
        }

        $fields = [
            'session_key' => $sessionKey,
            // Denkim accepts the encrypted session as a form field as well as
            // the Cookie header. Supplying both is the documented portable
            // session pattern and avoids relying on a server-side cookie jar.
            'Cookie_as_parameter' => $cookie,
            'from_email' => $fromEmail,
            'to_email' => $toEmail,
            'purpose' => $purpose,
            'amount' => $amount,
        ];

        $result = $this->post('MainPackages.AdministratorCreatePaymentRequest', $fields, [
            'Cookie: ' . $cookie,
            'Origin: /account.php',
        ]);

        if (!$result['success']) {
            return $result;
        }

        $json = $result['data'];
        if (empty($json['check'])) {
            return ['success' => false, 'data' => null, 'error' => $json['message'] ?? 'Could not create payment request.'];
        }

        return ['success' => true, 'data' => $json, 'error' => null];
    }

    /**
     * Fetches payment requests for an account, filtered by direction and status.
     *
     * @param array{limit?:int,skip?:int,sort_column?:string,sort_order?:string,phrase?:string} $options
     */
    public function fetchPaymentRequests(
        string $sessionKey,
        string $cookie,
        string $email,
        string $as,
        string $status,
        array $options = []
    ): array {
        if ($sessionKey === '' || $email === '' || $as === '' || $status === '') {
            return ['success' => false, 'data' => null, 'error' => 'Please fill in the required fields'];
        }

        $query = array_merge([
            'session_key' => $sessionKey,
            'as' => $as,
            'email' => $email,
            'status' => $status,
            'limit' => $options['limit'] ?? 1000,
            'skip' => $options['skip'] ?? 0,
            'sort_column' => $options['sort_column'] ?? 'time_stamp',
            'sort_order' => $options['sort_order'] ?? 'DESC',
            'phrase' => $options['phrase'] ?? '',
        ]);

        $result = $this->get('MainPackages.AdministratorFetchPaymentRequest', $query, [
            'Cookie: ' . $cookie,
            'Origin: /account.php',
        ]);

        if (!$result['success']) {
            return $result;
        }

        // Fetch returns a list rather than the {check, message} shape used by
        // the other two endpoints, so we pass the decoded JSON straight through.
        return ['success' => true, 'data' => $result['data'], 'error' => null];
    }

    // ---------------------------------------------------------------------
    // Low-level HTTP helpers
    // ---------------------------------------------------------------------

    private function post(string $action, array $fields, array $extraHeaders = []): array
    {
        $headers = array_merge([
            'Authorization: ' . $this->apiKey,
            'Content-Type: application/x-www-form-urlencoded',
        ], $extraHeaders);

        return $this->request('POST', $this->baseUrl . 'denkimAPILogic/' . $action, $headers, http_build_query($fields));
    }

    private function get(string $action, array $query, array $extraHeaders = []): array
    {
        $headers = array_merge([
            'Authorization: ' . $this->apiKey,
        ], $extraHeaders);

        $url = $this->baseUrl . 'denkimAPILogic/' . $action . '?' . http_build_query($query);
        return $this->request('GET', $url, $headers, null);
    }

    private function request(string $method, string $url, array $headers, ?string $body): array
    {
        $ch = curl_init($url);
        if ($ch === false) {
            return ['success' => false, 'data' => null, 'error' => 'Could not initialise the request to the payment service.'];
        }

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => $this->timeoutSeconds,
            CURLOPT_CONNECTTIMEOUT => $this->timeoutSeconds,
        ]);
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body ?? '');
        }

        $raw = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($raw === false || $curlError !== '') {
            error_log('Denkim API connection error [' . $url . ']: ' . $curlError);
            return ['success' => false, 'data' => null, 'error' => 'Could not reach the payment service. Please try again shortly.'];
        }

        // The docs note that missing/invalid params can return an empty body
        // or HTTP 500. An empty or non-JSON body remains a clean failure;
        // however, some API errors are JSON even when sent with HTTP 500, so
        // decode those below and let the endpoint-specific method show its
        // documented message (for example, an invalid recipient).
        if ($raw === '') {
            error_log('Denkim API non-JSON/5xx response [' . $url . '] HTTP ' . $httpCode . ': ' . substr($raw, 0, 500));
            return ['success' => false, 'data' => null, 'error' => 'The payment service could not process that request.'];
        }

        $json = json_decode($raw, true);
        if (!is_array($json)) {
            error_log('Denkim API unparsable response [' . $url . ']: ' . substr($raw, 0, 500));
            return ['success' => false, 'data' => null, 'error' => 'The payment service returned an unexpected response.'];
        }

        if ($httpCode >= 400 && empty($json['message']) && empty($json['check'])) {
            error_log('Denkim API HTTP error [' . $url . '] HTTP ' . $httpCode);
            return ['success' => false, 'data' => null, 'error' => 'The payment service could not process that request.'];
        }

        return ['success' => true, 'data' => $json, 'error' => null];
    }
}
