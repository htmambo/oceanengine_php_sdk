<?php

/**
 * 本文件由 go2php 生成，源: api_qianchuan_scenario_input_schema_create_v10.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

/**
 * 按候选双快照标识读取发布态主执行方案的动态输入契约
 */
class ApiOpenApiV10QianchuanScenarioInputSchemaCreatePostRequest
{
    private \Oceanengine\ApiClient $apiClient;

    /** @var string Cogna Service JWT（由轻舟安全注入，调用方无需传入） */
    private ?string $authorization = null;
    private ?\Oceanengine\Models\QianchuanScenarioInputSchemaCreateV10Request $qianchuanScenarioInputSchemaCreateV10Request = null;

    /** @var string|null Access-Token */
    private ?string $accessToken = null;

    private bool $logEnabled = false;

    public function __construct(QianchuanScenarioInputSchemaCreateV10ApiService $service)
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

    public function qianchuanScenarioInputSchemaCreateV10Request(\Oceanengine\Models\QianchuanScenarioInputSchemaCreateV10Request $qianchuanScenarioInputSchemaCreateV10Request): self
    {
        $this->qianchuanScenarioInputSchemaCreateV10Request = $qianchuanScenarioInputSchemaCreateV10Request;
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
     * 按候选双快照标识读取发布态主执行方案的动态输入契约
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
        $body = json_encode($this->qianchuanScenarioInputSchemaCreateV10Request);
        if ($body === false) {
            throw new \RuntimeException('Failed to encode request body');
        }

        $queryString = $this->apiClient->buildQuery($queryParams);
        $url = '/open_api/v1.0/qianchuan_scenario_input_schema/create/' . ($queryString === '' ? '' : '?' . $queryString);
        $requestContext = $this->apiClient->prepareRequest('POST', $url, $headers, $body, $files);
        $requestContext['accessToken'] = $this->accessToken;
        $requestContext['enableLog'] = $this->logEnabled;
        $requestContext['responseType'] = 'binary';
        $result = $this->apiClient->call($requestContext, \Oceanengine\Api\BinaryResponse::class);

        return $result['model'];
    }
}
