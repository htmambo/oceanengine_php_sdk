<?php

/**
 * 本文件由 go2php 生成，源: api_local_carousel_update_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class LocalCarouselUpdateV30ApiService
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
     * 上传图文素材
     */
    public function post(): ApiOpenApiV30LocalCarouselUpdatePostRequest
    {
        return new ApiOpenApiV30LocalCarouselUpdatePostRequest($this);
    }
}
