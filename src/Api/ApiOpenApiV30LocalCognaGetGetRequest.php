<?php

/**
 * 本文件由 go2php 生成，源: api_local_cogna_get_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

/**
 * 用于本地推业务线的自然语言只读取数与基础分析，包括环比、指定周期同比、趋势、维度下钻、对象对比和同行基准对比。不支持其他业务线、投放修改、深度归因诊断或优化方案。
 */
class ApiOpenApiV30LocalCognaGetGetRequest
{
    private \Oceanengine\ApiClient $apiClient;

    /** @var int 当前本地推广告主账户 ID，必须是调用者已获授权的账户。 */
    private ?int $localAccountId = null;
    /** @var string 实际执行的子工具名称，必须属于当前领域。 */
    private ?string $realToolName = null;
    /** @var array 子工具的业务输入参数对象，字段及类型遵循 get_tool_definition 返回的定义；无需填写下游账户对象。 */
    private ?array $realToolArguments = null;

    /** @var string|null Access-Token */
    private ?string $accessToken = null;

    private bool $logEnabled = false;

    public function __construct(LocalCognaGetV30ApiService $service)
    {
        $this->apiClient = $service->getApiClient();
    }

    /**
     * 当前本地推广告主账户 ID，必须是调用者已获授权的账户。
     */
    public function localAccountId(int $localAccountId): self
    {
        $this->localAccountId = $localAccountId;
        return $this;
    }

    /**
     * 实际执行的子工具名称，必须属于当前领域。
     */
    public function realToolName(string $realToolName): self
    {
        $this->realToolName = $realToolName;
        return $this;
    }

    /**
     * 子工具的业务输入参数对象，字段及类型遵循 get_tool_definition 返回的定义；无需填写下游账户对象。
     */
    public function realToolArguments(array $realToolArguments): self
    {
        $this->realToolArguments = $realToolArguments;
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
     * 用于本地推业务线的自然语言只读取数与基础分析，包括环比、指定周期同比、趋势、维度下钻、对象对比和同行基准对比。不支持其他业务线、投放修改、深度归因诊断或优化方案。
     */
    public function execute(): string
    {
        if ($this->localAccountId === null) {
            throw new \InvalidArgumentException('localAccountId is required and must be specified');
        }
        if ($this->localAccountId < 1) {
            throw new \InvalidArgumentException('localAccountId must be greater than 1');
        }
        if ($this->realToolName === null) {
            throw new \InvalidArgumentException('realToolName is required and must be specified');
        }
        if ($this->realToolArguments === null) {
            throw new \InvalidArgumentException('realToolArguments is required and must be specified');
        }
        $queryParams = [];
        $formParams = [];
        $files = [];
        $headers = [];
        $queryParams['local_account_id'] = $this->localAccountId;
        $queryParams['real_tool_name'] = $this->realToolName;
        $queryParams['real_tool_arguments'] = $this->realToolArguments;
        $body = null;

        $queryString = $this->apiClient->buildQuery($queryParams);
        $url = '/open_api/v3.0/local/cogna/get/' . ($queryString === '' ? '' : '?' . $queryString);
        $requestContext = $this->apiClient->prepareRequest('GET', $url, $headers, $body, $files);
        $requestContext['accessToken'] = $this->accessToken;
        $requestContext['enableLog'] = $this->logEnabled;
        $requestContext['responseType'] = 'binary';
        $result = $this->apiClient->call($requestContext, \Oceanengine\Api\BinaryResponse::class);

        return $result['model'];
    }
}
