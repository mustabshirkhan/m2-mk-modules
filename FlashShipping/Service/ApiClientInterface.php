<?php
/**
 * This interface will be implementing by different client classes
 */

namespace MkMage\FlashShipping\Service;

use GuzzleHttp\Psr7\Response;

interface ApiClientInterface
{
    public function makeRequest(string $endpoint, string $requestMethod, array $params): Response;
}
