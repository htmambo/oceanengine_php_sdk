<?php

/**
 * 本文件由 go2php 生成，源: api_qianchuan_scenario_create_v10.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

/**
 * 基于独立自然语言问题返回最多五个当前可执行的发布态场景候选
 */
class ApiOpenApiV10QianchuanScenarioCreatePostRequest
{
    private \Oceanengine\ApiClient $apiClient;

    private ?\Oceanengine\Models\QianchuanScenarioCreateV10Request $qianchuanScenarioCreateV10Request = null;

    /** @var string|null Access-Token */
    private ?string $accessToken = null;

    private bool $logEnabled = false;

    public function __construct(QianchuanScenarioCreateV10ApiService $service)
    {
        $this->apiClient = $service->getApiClient();
    }

    public function qianchuanScenarioCreateV10Request(\Oceanengine\Models\QianchuanScenarioCreateV10Request $qianchuanScenarioCreateV10Request): self
    {
        $this->qianchuanScenarioCreateV10Request = $qianchuanScenarioCreateV10Request;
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
     * 基于独立自然语言问题返回最多五个当前可执行的发布态场景候选
     */
    public function execute(): string
    {
        $queryParams = [];
        $formParams = [];
        $files = [];
        $headers = [];
        $headers['Content-Type'] = 'application/json';
        $body = json_encode($this->qianchuanScenarioCreateV10Request);
        if ($body === false) {
            throw new \RuntimeException('Failed to encode request body');
        }

        $queryString = $this->apiClient->buildQuery($queryParams);
        $url = '/open_api/v1.0/qianchuan_scenario/create/' . ($queryString === '' ? '' : '?' . $queryString);
        $requestContext = $this->apiClient->prepareRequest('POST', $url, $headers, $body, $files);
        $requestContext['accessToken'] = $this->accessToken;
        $requestContext['enableLog'] = $this->logEnabled;
        $requestContext['responseType'] = 'binary';
        $result = $this->apiClient->call($requestContext, \Oceanengine\Api\BinaryResponse::class);

        return $result['model'];
    }
}
