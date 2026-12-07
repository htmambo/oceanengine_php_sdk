<?php

/**
 * 本文件由 go2php 生成，源: api_advertiser_adv_info_list_v2.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class AdvertiserAdvInfoListV2ApiService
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
     * 用于给Agent，提供批量获取投放账户信息
     */
    public function get(): ApiOpenApi2AdvertiserAdvInfoListGetRequest
    {
        return new ApiOpenApi2AdvertiserAdvInfoListGetRequest($this);
    }
}
