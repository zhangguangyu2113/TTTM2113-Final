
<?php

class DashboardController extends Controller
{
    private $orderModel;
    private $orderDetailModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (
            !isset($_SESSION['staff_role']) ||
            $_SESSION['staff_role'] !== 'Admin'
        ) {
            http_response_code(403);
            exit('Access Denied: Admin permission required.');
        }

        $this->orderModel = $this->model('ordermodel');
        $this->orderDetailModel = $this->model('orderdetailmodel');
    }

    public function index()
    {
        // Retrieve actual database data.
        $monthlySales = $this->orderModel->getMonthlySalesTrend();
        $bestProducts = $this->orderDetailModel->getBestSellingProducts();

        $monthlyAnalysis = '';
        $productAnalysis = '';
        $apiError = '';

        $configPath = __DIR__ . '/../config/gemini.php';

        if (!file_exists($configPath)) {

            $apiError = 'Gemini configuration file was not found.';

        } else {

            $config = require $configPath;

            $apiKey = trim($config['api_key'] ?? '');
            $model = trim($config['model'] ?? 'gemini-3.5-flash-lite');
            $timeout = (int)($config['timeout'] ?? 12);

            if (
                $apiKey === '' ||
                $apiKey === 'PASTE_YOUR_NEW_API_KEY_HERE'
            ) {

                $apiError = 'Please configure your Gemini API Key in config/gemini.php.';

            } elseif (!function_exists('curl_init')) {

                $apiError = 'PHP cURL extension is not enabled.';

            } else {

                $monthlyJson = json_encode(
                    $monthlySales,
                    JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
                );

                $productJson = json_encode(
                    $bestProducts,
                    JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
                );

                // Monthly Sales Analysis Prompt.
                $monthlyPrompt = "
You are a professional business sales analyst.

Analyse the following actual monthly sales data
from Weekly Desk Pad Calendars, a Malaysian store.

Actual database data:
{$monthlyJson}

Requirements:
1. Explain the monthly sales trend.
2. Identify the highest and lowest sales months if data exists.
3. Discuss possible business implications.
4. Give two practical business recommendations.
5. Never invent figures or unsupported reasons.
6. Clearly state if historical data is insufficient.
7. All monetary values MUST use Malaysian Ringgit (RM).
8. Never use USD or the dollar symbol ($).
9. Always refer to the business as Weekly Desk Pad Calendars.
10. Do not refer to the business as Winter Gloves Store.
11. Distinguish actual database figures from estimated revenue.

Important:
Revenue is estimated using current product prices,
not historical transaction prices.

Write the analysis in professional English.
Use Markdown headings, bold text and bullet points.
Keep the analysis clear and concise.
";

                // Product Performance Analysis Prompt.
                $productPrompt = "
You are a professional product performance analyst.

Analyse the following actual best-selling product data
from Weekly Desk Pad Calendars, a Malaysian store.

Actual database data:
{$productJson}

Requirements:
1. Identify the best-selling products based on total quantities sold.
2. Compare the sales performance of the products.
3. Explain what the results suggest about product demand.
4. Give two practical inventory or marketing recommendations.
5. Never invent figures or products.
6. Clearly state if historical data is insufficient.
7. All monetary values MUST use Malaysian Ringgit (RM).
8. Never use USD or the dollar symbol ($).
9. Always refer to the business as Weekly Desk Pad Calendars.
10. Do not refer to the business as Winter Gloves Store.
11. Distinguish actual database figures from estimated revenue.

Important:
Revenue is estimated using current product prices,
not historical transaction prices.

Write a complete analysis in professional English.
Use Markdown headings, bold text and bullet points.

Your response MUST contain these sections:
1. Best-Selling Products Identification
2. Product Sales Comparison
3. Product Demand and Business Implications
4. Practical Inventory and Marketing Recommendations

Do not stop after the introduction.
Complete all four sections before finishing.
Keep the analysis concise but informative.
";

                // Generate cache keys using model, actual data and prompt.
                $monthlyCacheKey = 'dashboard_monthly_' .
                    hash('sha256', $model . $monthlyJson . $monthlyPrompt);

                $productCacheKey = 'dashboard_products_' .
                    hash('sha256', $model . $productJson . $productPrompt);

                // Check existing successful analysis.
                $monthlyAnalysis =
                    $_SESSION[$monthlyCacheKey] ?? '';

                $productAnalysis =
                    $_SESSION[$productCacheKey] ?? '';

                // Request 1: Monthly Sales Analysis.
                if ($monthlyAnalysis === '') {

                    $monthlyResult = $this->generateGeminiAnalysis(
                        $apiKey,
                        $model,
                        $monthlyPrompt,
                        $timeout,
                        1600
                    );

                    if ($monthlyResult['success']) {

                        $monthlyAnalysis = $monthlyResult['text'];

                        $_SESSION[$monthlyCacheKey] = $monthlyAnalysis;

                    } else {

                        $apiError = 'Sales Analysis: ' .
                            $monthlyResult['error'];
                    }
                }

                // Stop additional request if quota is exhausted.
                $quotaExceeded = (
                    isset($monthlyResult) &&
                    $monthlyResult['http_code'] === 429
                );

                // Request 2: Product Performance Analysis.
                if (
                    $productAnalysis === '' &&
                    !$quotaExceeded
                ) {

                    $productResult = $this->generateGeminiAnalysis(
                        $apiKey,
                        $model,
                        $productPrompt,
                        $timeout,
                        2400
                    );

                    if ($productResult['success']) {

                        $productAnalysis = $productResult['text'];

                        $_SESSION[$productCacheKey] = $productAnalysis;

                    } else {

                        $apiError .=
                            ($apiError !== '' ? ' | ' : '') .
                            'Product Analysis: ' .
                            $productResult['error'];
                    }
                }

                if ($quotaExceeded && $productAnalysis === '') {

                    $apiError .=
                        ' | Product Analysis skipped because Gemini quota is exhausted.';
                }
            }
        }

        $this->view('dashboard', [
            'monthlySales' => $monthlySales,
            'bestProducts' => $bestProducts,
            'monthlyAnalysis' => $monthlyAnalysis,
            'productAnalysis' => $productAnalysis,
            'apiError' => $apiError
        ]);
    }

    private function generateGeminiAnalysis(
        $apiKey,
        $model,
        $prompt,
        $timeout = 12,
        $maxOutputTokens = 1600
    ) {

        $url = 'https://generativelanguage.googleapis.com/v1beta/models/' .
            rawurlencode($model) .
            ':generateContent';

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.3,
                'maxOutputTokens' => $maxOutputTokens
            ]
        ];

        $jsonPayload = json_encode($payload);

        if ($jsonPayload === false) {

            return [
                'success' => false,
                'text' => '',
                'error' => 'Failed to encode Gemini request.',
                'http_code' => 0
            ];
        }

        // Maximum two attempts.
        // HTTP 429 will never be retried.
        $maxAttempts = 2;

        $lastError = 'Unknown Gemini API error.';
        $lastCode = 0;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {

            $ch = curl_init($url);

            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'x-goog-api-key: ' . $apiKey
                ],
                CURLOPT_POSTFIELDS => $jsonPayload,

                CURLOPT_CONNECTTIMEOUT => 5,

                CURLOPT_TIMEOUT => max(
                    8,
                    min(30, $timeout)
                )
            ]);

            $response = curl_exec($ch);

            $curlError = curl_error($ch);

            $httpCode = (int)curl_getinfo(
                $ch,
                CURLINFO_HTTP_CODE
            );

            curl_close($ch);

            $lastCode = $httpCode;

            if ($response === false) {

                $lastError = 'Connection failed: ' . $curlError;

                if ($attempt < $maxAttempts) {
                    sleep(1);
                    continue;
                }

                break;
            }

            $result = json_decode($response, true);

            // Quota exceeded: stop immediately.
            if ($httpCode === 429) {

                $lastError =
                    'Gemini API quota exceeded (429). ' .
                    'Please wait for quota reset or check billing.';

                break;
            }

            // Retry temporary server errors only once.
            if (in_array(
                $httpCode,
                [408, 500, 502, 503, 504],
                true
            )) {

                $lastError =
                    'Gemini API error (' . $httpCode . '): ' .
                    ($result['error']['message'] ??
                        'Temporary service issue.');

                if ($attempt < $maxAttempts) {
                    sleep(1);
                    continue;
                }

                break;
            }

            // Other API errors.
            if ($httpCode < 200 || $httpCode >= 300) {

                $lastError =
                    'Gemini API error (' . $httpCode . '): ' .
                    ($result['error']['message'] ??
                        'Unknown API error.');

                break;
            }

            // Check whether Gemini returned a candidate.
            if (
                empty($result['candidates']) ||
                !isset($result['candidates'][0]['content']['parts'])
            ) {

                $lastError =
                    'Gemini returned no valid text candidate.';

                break;
            }

            $candidate = $result['candidates'][0];

            // Read ALL text parts, not only parts[0].
            $textParts = [];

            foreach ($candidate['content']['parts'] as $part) {

                if (
                    isset($part['text']) &&
                    is_string($part['text'])
                ) {
                    $textParts[] = $part['text'];
                }
            }

            $text = trim(implode("\n", $textParts));

            if ($text === '') {

                $lastError = 'Gemini returned an empty response.';

                break;
            }

            // Detect output token limit truncation.
            $finishReason = $candidate['finishReason'] ?? '';

            if ($finishReason === 'MAX_TOKENS') {

                $lastError =
                    'Gemini response was truncated because the output token limit was reached.';

                break;
            }

            if (
                $finishReason !== '' &&
                !in_array(
                    $finishReason,
                    ['STOP', 'FINISH_REASON_UNSPECIFIED'],
                    true
                )
            ) {

                $lastError =
                    'Gemini response did not finish normally. Reason: ' .
                    $finishReason;

                break;
            }

            return [
                'success' => true,
                'text' => $text,
                'error' => '',
                'http_code' => $httpCode
            ];
        }

        return [
            'success' => false,
            'text' => '',
            'error' => $lastError,
            'http_code' => $lastCode
        ];
    }
}

?>
