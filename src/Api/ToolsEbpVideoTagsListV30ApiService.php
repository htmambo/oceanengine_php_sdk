<?php

/**
 * 本文件由 go2php 生成，源: api_tools_ebp_video_tags_list_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class ToolsEbpVideoTagsListV30ApiService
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
     * 查询素材标签信息
     */
    public function get(): ApiOpenApiV30ToolsEbpVideoTagsListGetRequest
    {
        return new ApiOpenApiV30ToolsEbpVideoTagsListGetRequest($this);
    }
}
