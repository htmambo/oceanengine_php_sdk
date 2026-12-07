<?php

/**
 * 本文件由 go2php 生成，源: api_local_common_ability_get_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

/**
 * get_tool_definition查询工具定义与输入参数，load_template_schema加载当前已发布模板的名称、描述和 data_schema，无需账户参数。
 */
class ApiOpenApiV30LocalCommonAbilityGetGetRequest
{
    private \Oceanengine\ApiClient $apiClient;

    /** @var string 实际执行的子工具名称，必须属于当前领域。 */
    private ?string $realToolName = null;
    /** @var array 子工具的业务输入参数对象，字段及类型遵循 get_tool_definition 返回的定义；无需填写下游账户对象。 */
    private ?array $realToolArguments = null;

    /** @var string|null Access-Token */
    private ?string $accessToken = null;

    private bool $logEnabled = false;

    public function __construct(LocalCommonAbilityGetV30ApiService $service)
    {
        $this->apiClient = $service->getApiClient();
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
     * get_tool_definition查询工具定义与输入参数，load_template_schema加载当前已发布模板的名称、描述和 data_schema，无需账户参数。
     */
    public function execute(): string
    {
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
        $queryParams['real_tool_name'] = $this->realToolName;
        $queryParams['real_tool_arguments'] = $this->realToolArguments;
        $body = null;

        $queryString = $this->apiClient->buildQuery($queryParams);
        $url = '/open_api/v3.0/local/common_ability/get/' . ($queryString === '' ? '' : '?' . $queryString);
        $requestContext = $this->apiClient->prepareRequest('GET', $url, $headers, $body, $files);
        $requestContext['accessToken'] = $this->accessToken;
        $requestContext['enableLog'] = $this->logEnabled;
        $requestContext['responseType'] = 'binary';
        $result = $this->apiClient->call($requestContext, \Oceanengine\Api\BinaryResponse::class);

        return $result['model'];
    }
}
