<?php

/**
 * 本文件由 go2php 生成，源: api_std_project_precheck_create_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class StdProjectPrecheckCreateV30ApiService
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
     * 创建标准项目预校验
     */
    public function post(): ApiOpenApiV30StdProjectPrecheckCreatePostRequest
    {
        return new ApiOpenApiV30StdProjectPrecheckCreatePostRequest($this);
    }
}
