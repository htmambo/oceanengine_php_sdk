<?php

/**
 * 本文件由 go2php 生成，源: api_local_oc_project_create_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

/**
 * 新版OC创建项目
 */
class ApiOpenApiV30LocalOcProjectCreatePostRequest
{
    private \Oceanengine\ApiClient $apiClient;

    private ?\Oceanengine\Models\LocalOcProjectCreateV30Request $localOcProjectCreateV30Request = null;

    /** @var string|null Access-Token */
    private ?string $accessToken = null;

    private bool $logEnabled = false;

    public function __construct(LocalOcProjectCreateV30ApiService $service)
    {
        $this->apiClient = $service->getApiClient();
    }

    public function localOcProjectCreateV30Request(\Oceanengine\Models\LocalOcProjectCreateV30Request $localOcProjectCreateV30Request): self
    {
        $this->localOcProjectCreateV30Request = $localOcProjectCreateV30Request;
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
     * 新版OC创建项目
     */
    public function execute(): \Oceanengine\Models\LocalOcProjectCreateV30Response
    {
        $queryParams = [];
        $formParams = [];
        $files = [];
        $headers = [];
        $headers['Content-Type'] = 'application/json';
        $body = json_encode($this->localOcProjectCreateV30Request);
        if ($body === false) {
            throw new \RuntimeException('Failed to encode request body');
        }

        $queryString = $this->apiClient->buildQuery($queryParams);
        $url = '/open_api/v3.0/local/oc_project/create/' . ($queryString === '' ? '' : '?' . $queryString);
        $requestContext = $this->apiClient->prepareRequest('POST', $url, $headers, $body, $files);
        $requestContext['accessToken'] = $this->accessToken;
        $requestContext['enableLog'] = $this->logEnabled;
        $result = $this->apiClient->call($requestContext, \Oceanengine\Models\LocalOcProjectCreateV30Response::class);

        return $result['model'];
    }
}
