<?php

/**
 * 本文件由 go2php 生成，源: api_local_carousel_update_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

/**
 * 上传图文素材
 */
class ApiOpenApiV30LocalCarouselUpdatePostRequest
{
    private \Oceanengine\ApiClient $apiClient;

    private ?\Oceanengine\Models\LocalCarouselUpdateV30Request $localCarouselUpdateV30Request = null;

    /** @var string|null Access-Token */
    private ?string $accessToken = null;

    private bool $logEnabled = false;

    public function __construct(LocalCarouselUpdateV30ApiService $service)
    {
        $this->apiClient = $service->getApiClient();
    }

    public function localCarouselUpdateV30Request(\Oceanengine\Models\LocalCarouselUpdateV30Request $localCarouselUpdateV30Request): self
    {
        $this->localCarouselUpdateV30Request = $localCarouselUpdateV30Request;
        return $this;
    }

    public function accessToken(string $accessToken): self
    {
        $this->accessToken = $accessToken;
        return $this;
    }

    public function withLog(bool $enable): self
    {
        $this->logEnabled = $enable;
        return $this;
    }

    /**
     * @throws \InvalidArgumentException
     * 上传图文素材
     */
    public function execute(): \Oceanengine\Models\LocalCarouselUpdateV30Response
    {
        $queryParams = [];
        $formParams = [];
        $files = [];
        $headers = [];
        $headers['Content-Type'] = 'application/json';
        $body = json_encode($this->localCarouselUpdateV30Request);
        if ($body === false) {
            throw new \RuntimeException('Failed to encode request body');
        }

        $queryString = $this->apiClient->buildQuery($queryParams);
        $url = '/open_api/v3.0/local/carousel/update/' . ($queryString === '' ? '' : '?' . $queryString);
        $requestContext = $this->apiClient->prepareRequest('POST', $url, $headers, $body, $files);
        $requestContext['accessToken'] = $this->accessToken;
        $requestContext['enableLog'] = $this->logEnabled;
        $result = $this->apiClient->call($requestContext, \Oceanengine\Models\LocalCarouselUpdateV30Response::class);

        return $result['model'];
    }
}
