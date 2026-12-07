<?php

/**
 * 本文件由 go2php 生成，源: api_local_image_get_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class LocalImageGetV30ApiService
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
     * 获取图片素材
     */
    public function get(): ApiOpenApiV30LocalImageGetGetRequest
    {
        return new ApiOpenApiV30LocalImageGetGetRequest($this);
    }
}
