<?php

/**
 * 本文件由 go2php 生成，源: api_qianchuan_scenario_execute_create_v10.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class QianchuanScenarioExecuteCreateV10ApiService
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
     * 按冻结快照、输入契约版本和调用方依据 Schema 物化的通用动态输入执行已发布场景主 DAG
     */
    public function post(): ApiOpenApiV10QianchuanScenarioExecuteCreatePostRequest
    {
        return new ApiOpenApiV10QianchuanScenarioExecuteCreatePostRequest($this);
    }
}
