<?php

/**
 * 本文件由 go2php 生成，源: api_local_oc_project_update_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class LocalOcProjectUpdateV30ApiService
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
     * 仅支持通过 project_id 更新 OC 项目；STD 项目返回参数错误。项目级字段调用 LocalProjectUpdate，素材/卡片等单元级字段从项目模型自动解析 OneCampaignPromotionId 后调用 LocalDeliveryUpdate。
     */
    public function post(): ApiOpenApiV30LocalOcProjectUpdatePostRequest
    {
        return new ApiOpenApiV30LocalOcProjectUpdatePostRequest($this);
    }
}
