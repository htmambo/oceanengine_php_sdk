<?php

/**
 * 本文件由 go2php 生成，源: api_qianchuan_scenario_knowledge_create_v10.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

/**
 * 按候选双快照标识读取同一发布记录的完整场景知识
 */
class ApiOpenApiV10QianchuanScenarioKnowledgeCreatePostRequest
{
    private \Oceanengine\ApiClient $apiClient;

    /** @var string Cogna Service JWT（由轻舟安全注入，调用方无需传入） */
    private ?string $authorization = null;
    private ?\Oceanengine\Models\QianchuanScenarioKnowledgeCreateV10Request $qianchuanScenarioKnowledgeCreateV10Request = null;

    /** @var string|null Access-Token */
    private ?string $accessToken = null;

    private bool $logEnabled = false;

    public function __construct(QianchuanScenarioKnowledgeCreateV10ApiService $service)
    {
        $this->apiClient = $service->getApiClient();
    }

    /**
     * Cogna Service JWT（由轻舟安全注入，调用方无需传入）
     */
    public function authorization(string $authorization): self
    {
        $this->authorization = $authorization;
        return $this;
    }

    public function qianchuanScenarioKnowledgeCreateV10Request(\Oceanengine\Models\QianchuanScenarioKnowledgeCreateV10Request $qianchuanScenarioKnowledgeCreateV10Request): self
    {
        $this->qianchuanScenarioKnowledgeCreateV10Request = $qianchuanScenarioKnowledgeCreateV10Request;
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
     * 按候选双快照标识读取同一发布记录的完整场景知识
     */
    public function execute(): string
    {
        $queryParams = [];
        $formParams = [];
        $files = [];
        $headers = [];
        if ($this->authorization !== null) {
            $headers['authorization'] = $this->authorization;
        }
        $headers['Content-Type'] = 'application/json';
        $body = json_encode($this->qianchuanScenarioKnowledgeCreateV10Request);
        if ($body === false) {
            throw new \RuntimeException('Failed to encode request body');
        }

        $queryString = $this->apiClient->buildQuery($queryParams);
        $url = '/open_api/v1.0/qianchuan_scenario_knowledge/create/' . ($queryString === '' ? '' : '?' . $queryString);
        $requestContext = $this->apiClient->prepareRequest('POST', $url, $headers, $body, $files);
        $requestContext['accessToken'] = $this->accessToken;
        $requestContext['enableLog'] = $this->logEnabled;
        $requestContext['responseType'] = 'binary';
        $result = $this->apiClient->call($requestContext, \Oceanengine\Api\BinaryResponse::class);

        return $result['model'];
    }
}
