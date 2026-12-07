<?php

/**
 * 本文件由 go2php 生成，源: api_local_oc_project_create_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class LocalOcProjectCreateV30ApiService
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
     * 新版OC创建项目
     */
    public function post(): ApiOpenApiV30LocalOcProjectCreatePostRequest
    {
        return new ApiOpenApiV30LocalOcProjectCreatePostRequest($this);
    }
}
