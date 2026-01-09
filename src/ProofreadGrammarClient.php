<?php

declare(strict_types=1);

namespace SharpAPI\ContentProofread;

use GuzzleHttp\Exception\GuzzleException;
use SharpAPI\Core\Client\SharpApiClient;

/**
 * Proofread text and check grammar using AI
 *
 * @package SharpAPI\ContentProofread
 * @api
 */
class ProofreadGrammarClient extends SharpApiClient
{
    public function __construct(
        string $apiKey,
        ?string $apiBaseUrl = 'https://sharpapi.com/api/v1',
        ?string $userAgent = 'SharpAPIPHPContentProofread/1.0.0'
    ) {
        parent::__construct($apiKey, $apiBaseUrl, $userAgent);
    }

    /**
     * Proofread text and check grammar using AI
     *
     * @param string $content The text content to process
     * @param string $language Output language (default: English)
     * @return string Status URL for polling the job result
     * @throws GuzzleException
     * @api
     */
    public function proofreadText(
        string $content,
        string $language = 'English'
    ): string {
        $response = $this->makeRequest('POST', '/content/proofread', array_filter([
            'content' => $content,
            'language' => $language
        ], fn($v) => $v !== null));

        return $this->parseStatusUrl($response);
    }
}
