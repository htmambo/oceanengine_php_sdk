<?php

/**
 * 本文件由 go2php 生成，源: api_material_subject_can_use_get_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class MaterialSubjectCanUseGetV30ApiService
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
     * 查询Mid是否可用-绑定主体上限规则
     */
    public function get(): ApiOpenApiV30MaterialSubjectCanUseGetGetRequest
    {
        return new ApiOpenApiV30MaterialSubjectCanUseGetGetRequest($this);
    }
}
