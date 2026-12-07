<?php

/**
 * 本文件由 go2php 生成，源: api_tools_ebp_video_tags_update_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class ToolsEbpVideoTagsUpdateV30ApiService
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
     * 批量更新视频标签
     */
    public function post(): ApiOpenApiV30ToolsEbpVideoTagsUpdatePostRequest
    {
        return new ApiOpenApiV30ToolsEbpVideoTagsUpdatePostRequest($this);
    }
}
