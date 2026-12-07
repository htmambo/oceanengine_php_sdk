<?php

/**
 * 本文件由 go2php 生成，源: api_local_cogna_get_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class LocalCognaGetV30ApiService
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
     * 用于本地推业务线的自然语言只读取数与基础分析，包括环比、指定周期同比、趋势、维度下钻、对象对比和同行基准对比。不支持其他业务线、投放修改、深度归因诊断或优化方案。
     */
    public function get(): ApiOpenApiV30LocalCognaGetGetRequest
    {
        return new ApiOpenApiV30LocalCognaGetGetRequest($this);
    }
}
