<?php

/**
 * 本文件由 go2php 生成，源: api_local_render_mcp_app_get_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class LocalRenderMcpAppGetV30ApiService
{
    private \Oceanengine\ApiClient $apiClient;

    public function __construct(\Oceanengine\ApiClient $apiClient)
    {
        $this->apiClient = $apiClient;
    }

    public function getApiClient(): \Oceanengine\ApiClient
    {
        return $this->apiClient;
    }

    /**
     * 按 template_id 和 data 渲染 MCP App。先经 common_ability/load_template_schema 获取 Schema；本工具直接调用，返回 Surface，无需账户参数，不执行业务修改。
     */
    public function get(): ApiOpenApiV30LocalRenderMcpAppGetGetRequest
    {
        return new ApiOpenApiV30LocalRenderMcpAppGetGetRequest($this);
    }
}
