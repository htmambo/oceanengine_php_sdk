<?php

/**
 * 本文件由 go2php 生成，源: api_local_local_cdp_reader_get_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class LocalLocalCdpReaderGetV30ApiService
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
     * 提供当前广告主在本地推广告平台标准投放下的项目列表和详情查询能力，可查询项目数量、名称、状态、类型、出价、预算、定向、投放时间及其他项目属性。不涉及点击、转化、消耗等投后指标。
     */
    public function get(): ApiOpenApiV30LocalLocalCdpReaderGetGetRequest
    {
        return new ApiOpenApiV30LocalLocalCdpReaderGetGetRequest($this);
    }
}
