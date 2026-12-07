<?php

/**
 * 本文件由 go2php 生成，源: api_star_order_pic_get_v2.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class StarOrderPicGetV2ApiService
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
     * 按任务查询图文作品、图片及审核状态
     */
    public function get(): ApiOpenApi2StarOrderPicGetGetRequest
    {
        return new ApiOpenApi2StarOrderPicGetGetRequest($this);
    }
}
