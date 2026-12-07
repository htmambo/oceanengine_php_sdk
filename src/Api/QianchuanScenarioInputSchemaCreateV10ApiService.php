<?php

/**
 * 本文件由 go2php 生成，源: api_qianchuan_scenario_input_schema_create_v10.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class QianchuanScenarioInputSchemaCreateV10ApiService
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
     * 按候选双快照标识读取发布态主执行方案的动态输入契约
     */
    public function post(): ApiOpenApiV10QianchuanScenarioInputSchemaCreatePostRequest
    {
        return new ApiOpenApiV10QianchuanScenarioInputSchemaCreatePostRequest($this);
    }
}
