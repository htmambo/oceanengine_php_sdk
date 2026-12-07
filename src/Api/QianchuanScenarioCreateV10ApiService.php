<?php

/**
 * 本文件由 go2php 生成，源: api_qianchuan_scenario_create_v10.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class QianchuanScenarioCreateV10ApiService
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
     * 基于独立自然语言问题返回最多五个当前可执行的发布态场景候选
     */
    public function post(): ApiOpenApiV10QianchuanScenarioCreatePostRequest
    {
        return new ApiOpenApiV10QianchuanScenarioCreatePostRequest($this);
    }
}
