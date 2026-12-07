<?php

/**
 * 本文件由 go2php 生成，源: api_std_project_precheck_create_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

/**
 * 创建标准项目预校验
 */
class ApiOpenApiV30StdProjectPrecheckCreatePostRequest
{
    private \Oceanengine\ApiClient $apiClient;

    private ?\Oceanengine\Models\StdProjectPrecheckCreateV30Request $stdProjectPrecheckCreateV30Request = null;

    /** @var string|null Access-Token */
    private ?string $accessToken = null;

    private bool $logEnabled = false;

    public function __construct(StdProjectPrecheckCreateV30ApiService $service)
    {
        $this->apiClient = $service->getApiClient();
    }

    public function stdProjectPrecheckCreateV30Request(\Oceanengine\Models\StdProjectPrecheckCreateV30Request $stdProjectPrecheckCreateV30Request): self
    {
        $this->stdProjectPrecheckCreateV30Request = $stdProjectPrecheckCreateV30Request;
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
     * 创建标准项目预校验
     */
    public function execute(): \Oceanengine\Models\StdProjectPrecheckCreateV30Response
    {
        $queryParams = [];
        $formParams = [];
        $files = [];
        $headers = [];
        $headers['Content-Type'] = 'application/json';
        $body = json_encode($this->stdProjectPrecheckCreateV30Request);
        if ($body === false) {
            throw new \RuntimeException('Failed to encode request body');
        }

        $queryString = $this->apiClient->buildQuery($queryParams);
        $url = '/open_api/v3.0/std_project_precheck/create/' . ($queryString === '' ? '' : '?' . $queryString);
        $requestContext = $this->apiClient->prepareRequest('POST', $url, $headers, $body, $files);
        $requestContext['accessToken'] = $this->accessToken;
        $requestContext['enableLog'] = $this->logEnabled;
        $result = $this->apiClient->call($requestContext, \Oceanengine\Models\StdProjectPrecheckCreateV30Response::class);

        return $result['model'];
    }
}
