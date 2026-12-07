<?php

/**
 * 本文件由 go2php 生成，源: api_local_local_cdp_operator_update_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class LocalLocalCdpOperatorUpdateV30ApiService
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
     * 提供普通登录用户对当前广告主在本地推广告平台标准投放下的单个项目名称、启停、年龄定向、投放时间和每周投放时段修改能力。不支持全域投放，每次仅修改一种设置。
     */
    public function post(): ApiOpenApiV30LocalLocalCdpOperatorUpdatePostRequest
    {
        return new ApiOpenApiV30LocalLocalCdpOperatorUpdatePostRequest($this);
    }
}
