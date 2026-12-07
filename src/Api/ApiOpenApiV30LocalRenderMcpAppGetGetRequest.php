<?php

/**
 * 本文件由 go2php 生成，源: api_local_render_mcp_app_get_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

/**
 * 按 template_id 和 data 渲染 MCP App。先经 common_ability/load_template_schema 获取 Schema；本工具直接调用，返回 Surface，无需账户参数，不执行业务修改。
 */
class ApiOpenApiV30LocalRenderMcpAppGetGetRequest
{
    private \Oceanengine\ApiClient $apiClient;

    /** @var string 已通过 load_template_schema 加载的已发布模板 ID。 */
    private ?string $templateId = null;
    /** @var array 严格符合该模板 data_schema 的数据对象，字段随模板定义动态变化。 */
    private ?array $data = null;

    /** @var string|null Access-Token */
    private ?string $accessToken = null;

    private bool $logEnabled = false;

    public function __construct(LocalRenderMcpAppGetV30ApiService $service)
    {
        $this->apiClient = $service->getApiClient();
    }

    /**
     * 已通过 load_template_schema 加载的已发布模板 ID。
     */
    public function templateId(string $templateId): self
    {
        $this->templateId = $templateId;
        return $this;
    }

    /**
     * 严格符合该模板 data_schema 的数据对象，字段随模板定义动态变化。
     */
    public function data(array $data): self
    {
        $this->data = $data;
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
     * 按 template_id 和 data 渲染 MCP App。先经 common_ability/load_template_schema 获取 Schema；本工具直接调用，返回 Surface，无需账户参数，不执行业务修改。
     */
    public function execute(): string
    {
        if ($this->templateId === null) {
            throw new \InvalidArgumentException('templateId is required and must be specified');
        }
        if (strlen($this->templateId) < 1) {
            throw new \InvalidArgumentException('templateId must have at least 1 elements');
        }
        if ($this->data === null) {
            throw new \InvalidArgumentException('data is required and must be specified');
        }
        $queryParams = [];
        $formParams = [];
        $files = [];
        $headers = [];
        $queryParams['template_id'] = $this->templateId;
        $queryParams['data'] = $this->data;
        $body = null;

        $queryString = $this->apiClient->buildQuery($queryParams);
        $url = '/open_api/v3.0/local/render_mcp_app/get/' . ($queryString === '' ? '' : '?' . $queryString);
        $requestContext = $this->apiClient->prepareRequest('GET', $url, $headers, $body, $files);
        $requestContext['accessToken'] = $this->accessToken;
        $requestContext['enableLog'] = $this->logEnabled;
        $requestContext['responseType'] = 'binary';
        $result = $this->apiClient->call($requestContext, \Oceanengine\Api\BinaryResponse::class);

        return $result['model'];
    }
}
