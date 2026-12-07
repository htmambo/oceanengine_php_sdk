<?php

/**
 * 本文件由 go2php 生成，源: api_material_duplicate_risk_get_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class MaterialDuplicateRiskGetV30ApiService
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
     * 根据项目投放设置或项目ID，查询命中重复投放风险的素材
     */
    public function get(): ApiOpenApiV30MaterialDuplicateRiskGetGetRequest
    {
        return new ApiOpenApiV30MaterialDuplicateRiskGetGetRequest($this);
    }
}
