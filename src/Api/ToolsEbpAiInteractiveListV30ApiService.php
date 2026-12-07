<?php

/**
 * 本文件由 go2php 生成，源: api_tools_ebp_ai_interactive_list_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class ToolsEbpAiInteractiveListV30ApiService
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
     * 获取账户可用的互动素材
     */
    public function get(): ApiOpenApiV30ToolsEbpAiInteractiveListGetRequest
    {
        return new ApiOpenApiV30ToolsEbpAiInteractiveListGetRequest($this);
    }
}
