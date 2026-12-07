<?php

/**
 * 本文件由 go2php 生成，源: api_tools_ebp_ai_interactive_upload_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class ToolsEbpAiInteractiveUploadV30ApiService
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
     * 升级版工作台上传互动素材
     */
    public function post(): ApiOpenApiV30ToolsEbpAiInteractiveUploadPostRequest
    {
        return new ApiOpenApiV30ToolsEbpAiInteractiveUploadPostRequest($this);
    }
}
