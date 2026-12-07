<?php

/**
 * 本文件由 go2php 生成，源: api_local_local_cdp_reader_get_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

/**
 * 提供当前广告主在本地推广告平台标准投放下的项目列表和详情查询能力，可查询项目数量、名称、状态、类型、出价、预算、定向、投放时间及其他项目属性。不涉及点击、转化、消耗等投后指标。
 */
class ApiOpenApiV30LocalLocalCdpReaderGetGetRequest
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

    public function __construct(LocalLocalCdpReaderGetV30ApiService $service)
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
     * 提供当前广告主在本地推广告平台标准投放下的项目列表和详情查询能力，可查询项目数量、名称、状态、类型、出价、预算、定向、投放时间及其他项目属性。不涉及点击、转化、消耗等投后指标。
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
        $url = '/open_api/v3.0/local/local_cdp_reader/get/' . ($queryString === '' ? '' : '?' . $queryString);
        $requestContext = $this->apiClient->prepareRequest('GET', $url, $headers, $body, $files);
        $requestContext['accessToken'] = $this->accessToken;
        $requestContext['enableLog'] = $this->logEnabled;
        $requestContext['responseType'] = 'binary';
        $result = $this->apiClient->call($requestContext, \Oceanengine\Api\BinaryResponse::class);

        return $result['model'];
    }
}
