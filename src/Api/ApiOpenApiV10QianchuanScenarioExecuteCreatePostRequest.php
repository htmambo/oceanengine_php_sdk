<?php

/**
 * 本文件由 go2php 生成，源: api_qianchuan_scenario_execute_create_v10.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

/**
 * 按冻结快照、输入契约版本和调用方依据 Schema 物化的通用动态输入执行已发布场景主 DAG
 */
class ApiOpenApiV10QianchuanScenarioExecuteCreatePostRequest
{
    private \Oceanengine\ApiClient $apiClient;

    /** @var string Cogna Service JWT（由轻舟安全注入，调用方无需传入） */
    private ?string $authorization = null;
    private ?\Oceanengine\Models\QianchuanScenarioExecuteCreateV10Request $qianchuanScenarioExecuteCreateV10Request = null;

    /** @var string|null Access-Token */
    private ?string $accessToken = null;

    private bool $logEnabled = false;

    public function __construct(QianchuanScenarioExecuteCreateV10ApiService $service)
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

    public function qianchuanScenarioExecuteCreateV10Request(\Oceanengine\Models\QianchuanScenarioExecuteCreateV10Request $qianchuanScenarioExecuteCreateV10Request): self
    {
        $this->qianchuanScenarioExecuteCreateV10Request = $qianchuanScenarioExecuteCreateV10Request;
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
     * 按冻结快照、输入契约版本和调用方依据 Schema 物化的通用动态输入执行已发布场景主 DAG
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
        $body = json_encode($this->qianchuanScenarioExecuteCreateV10Request);
        if ($body === false) {
            throw new \RuntimeException('Failed to encode request body');
        }

        $queryString = $this->apiClient->buildQuery($queryParams);
        $url = '/open_api/v1.0/qianchuan_scenario_execute/create/' . ($queryString === '' ? '' : '?' . $queryString);
        $requestContext = $this->apiClient->prepareRequest('POST', $url, $headers, $body, $files);
        $requestContext['accessToken'] = $this->accessToken;
        $requestContext['enableLog'] = $this->logEnabled;
        $requestContext['responseType'] = 'binary';
        $result = $this->apiClient->call($requestContext, \Oceanengine\Api\BinaryResponse::class);

        return $result['model'];
    }
}
