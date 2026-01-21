<?php

/**
 * Endpoint Testing Script
 * Tests all major endpoints in the Library Management System
 */

$baseUrl = 'http://127.0.0.1:8000';
$adminEmail = 'admin@library.com';
$adminPassword = 'password';
$memberEmail = 'member1@example.com';
$memberPassword = 'password';

// Initialize test results
$results = [
    'passed' => 0,
    'failed' => 0,
    'tests' => []
];

echo "===========================================\n";
echo "LIBRARY MANAGEMENT SYSTEM - ENDPOINT TESTS\n";
echo "===========================================\n\n";

/**
 * Helper function to make HTTP requests
 */
function makeRequest($url, $method = 'GET', $data = null, $cookies = null) {
    $ch = curl_init();
    
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_HEADER, true);
    
    if ($cookies) {
        curl_setopt($ch, CURLOPT_COOKIE, $cookies);
    }
    
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        }
    } elseif ($method !== 'GET') {
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        }
    }
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    
    curl_close($ch);
    
    $headers = substr($response, 0, $headerSize);
    $body = substr($response, $headerSize);
    
    // Extract cookies
    preg_match_all('/^Set-Cookie:\s*([^;]*)/mi', $headers, $matches);
    $cookieString = implode('; ', $matches[1]);
    
    return [
        'code' => $httpCode,
        'body' => $body,
        'headers' => $headers,
        'cookies' => $cookieString
    ];
}

/**
 * Test function
 */
function test($name, $url, $expectedCode, $method = 'GET', $data = null, $cookies = null) {
    global $results;
    
    echo "Testing: $name ... ";
    
    $response = makeRequest($url, $method, $data, $cookies);
    
    if ($response['code'] == $expectedCode) {
        echo "✓ PASSED (HTTP $response[code])\n";
        $results['passed']++;
        $results['tests'][] = ['name' => $name, 'status' => 'PASSED', 'code' => $response['code']];
        return $response;
    } else {
        echo "✗ FAILED (Expected $expectedCode, got $response[code])\n";
        $results['failed']++;
        $results['tests'][] = ['name' => $name, 'status' => 'FAILED', 'code' => $response['code']];
        return $response;
    }
}

/**
 * Extract CSRF token from HTML
 */
function extractCsrfToken($html) {
    if (preg_match('/<meta name="csrf-token" content="([^"]+)"/', $html, $matches)) {
        return $matches[1];
    }
    if (preg_match('/<input[^>]*name="_token"[^>]*value="([^"]+)"/', $html, $matches)) {
        return $matches[1];
    }
    return null;
}

echo "\n--- PUBLIC ENDPOINTS ---\n";
test('Homepage redirect', $baseUrl, 302);
test('Login page', $baseUrl . '/login', 200);
test('Register page', $baseUrl . '/register', 200);

echo "\n--- ADMIN AUTHENTICATION ---\n";
// Get login page to extract CSRF token
$loginPage = makeRequest($baseUrl . '/login');
$csrfToken = extractCsrfToken($loginPage['body']);

if ($csrfToken) {
    echo "CSRF Token obtained: " . substr($csrfToken, 0, 20) . "...\n";
    
    // Login as admin
    $loginData = [
        '_token' => $csrfToken,
        'email' => $adminEmail,
        'password' => $adminPassword
    ];
    
    $loginResponse = test('Admin login', $baseUrl . '/login', 302, 'POST', $loginData);
    $adminCookies = $loginResponse['cookies'];
    
    if ($adminCookies) {
        echo "\n--- ADMIN DASHBOARD ---\n";
        test('Admin dashboard access', $baseUrl . '/admin/dashboard', 200, 'GET', null, $adminCookies);
        
        echo "\n--- ADMIN BOOK MANAGEMENT ---\n";
        test('List all books', $baseUrl . '/admin/books', 200, 'GET', null, $adminCookies);
        test('Create book page', $baseUrl . '/admin/books/create', 200, 'GET', null, $adminCookies);
        test('View book details', $baseUrl . '/admin/books/1', 200, 'GET', null, $adminCookies);
        test('Edit book page', $baseUrl . '/admin/books/1/edit', 200, 'GET', null, $adminCookies);
        
        echo "\n--- ADMIN MEMBER MANAGEMENT ---\n";
        test('List all members', $baseUrl . '/admin/members', 200, 'GET', null, $adminCookies);
        test('Create member page', $baseUrl . '/admin/members/create', 200, 'GET', null, $adminCookies);
        test('View member details', $baseUrl . '/admin/members/1', 200, 'GET', null, $adminCookies);
        test('Edit member page', $baseUrl . '/admin/members/1/edit', 200, 'GET', null, $adminCookies);
        
        echo "\n--- ADMIN TRANSACTION MANAGEMENT ---\n";
        test('List all transactions', $baseUrl . '/admin/transactions', 200, 'GET', null, $adminCookies);
        test('Create transaction page', $baseUrl . '/admin/transactions/create', 200, 'GET', null, $adminCookies);
        test('View transaction details', $baseUrl . '/admin/transactions/1', 200, 'GET', null, $adminCookies);
        test('Overdue transactions', $baseUrl . '/admin/transactions/overdue', 200, 'GET', null, $adminCookies);
        
        echo "\n--- ADMIN FINE MANAGEMENT ---\n";
        test('List all fines', $baseUrl . '/admin/fines', 200, 'GET', null, $adminCookies);
        
        // Logout
        $logoutPage = makeRequest($baseUrl . '/admin/dashboard', 'GET', null, $adminCookies);
        $logoutCsrf = extractCsrfToken($logoutPage['body']);
        if ($logoutCsrf) {
            test('Admin logout', $baseUrl . '/logout', 302, 'POST', ['_token' => $logoutCsrf], $adminCookies);
        }
    }
} else {
    echo "✗ Could not extract CSRF token\n";
}

echo "\n--- MEMBER AUTHENTICATION ---\n";
// Get fresh login page
$loginPage = makeRequest($baseUrl . '/login');
$csrfToken = extractCsrfToken($loginPage['body']);

if ($csrfToken) {
    // Login as member
    $loginData = [
        '_token' => $csrfToken,
        'email' => $memberEmail,
        'password' => $memberPassword
    ];
    
    $loginResponse = test('Member login', $baseUrl . '/login', 302, 'POST', $loginData);
    $memberCookies = $loginResponse['cookies'];
    
    if ($memberCookies) {
        echo "\n--- MEMBER DASHBOARD ---\n";
        test('Member dashboard access', $baseUrl . '/member/dashboard', 200, 'GET', null, $memberCookies);
        
        echo "\n--- MEMBER BOOK BROWSING ---\n";
        test('Browse books', $baseUrl . '/member/books', 200, 'GET', null, $memberCookies);
        test('View book details', $baseUrl . '/member/books/1', 200, 'GET', null, $memberCookies);
        
        echo "\n--- MEMBER TRANSACTIONS ---\n";
        test('Transaction history', $baseUrl . '/member/transactions', 200, 'GET', null, $memberCookies);
        test('Current loans', $baseUrl . '/member/transactions/current', 200, 'GET', null, $memberCookies);
        
        echo "\n--- MEMBER PROFILE ---\n";
        test('View profile', $baseUrl . '/member/profile', 200, 'GET', null, $memberCookies);
        test('Edit profile page', $baseUrl . '/member/profile/edit', 200, 'GET', null, $memberCookies);
        
        // Logout
        $logoutPage = makeRequest($baseUrl . '/member/dashboard', 'GET', null, $memberCookies);
        $logoutCsrf = extractCsrfToken($logoutPage['body']);
        if ($logoutCsrf) {
            test('Member logout', $baseUrl . '/logout', 302, 'POST', ['_token' => $logoutCsrf], $memberCookies);
        }
    }
}

echo "\n--- AUTHORIZATION TESTS ---\n";
test('Guests cannot access admin dashboard', $baseUrl . '/admin/dashboard', 302);
test('Guests cannot access member dashboard', $baseUrl . '/member/dashboard', 302);

echo "\n\n===========================================\n";
echo "TEST SUMMARY\n";
echo "===========================================\n";
echo "Total Tests: " . ($results['passed'] + $results['failed']) . "\n";
echo "✓ Passed: " . $results['passed'] . "\n";
echo "✗ Failed: " . $results['failed'] . "\n";
echo "Success Rate: " . round(($results['passed'] / ($results['passed'] + $results['failed'])) * 100, 2) . "%\n";

if ($results['failed'] > 0) {
    echo "\nFailed Tests:\n";
    foreach ($results['tests'] as $test) {
        if ($test['status'] === 'FAILED') {
            echo "  - {$test['name']} (HTTP {$test['code']})\n";
        }
    }
}

echo "\n";
