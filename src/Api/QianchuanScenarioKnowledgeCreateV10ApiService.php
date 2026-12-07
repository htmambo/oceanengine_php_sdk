<?php

/**
 * 本文件由 go2php 生成，源: api_qianchuan_scenario_knowledge_create_v10.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class QianchuanScenarioKnowledgeCreateV10ApiService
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
     * 按候选双快照标识读取同一发布记录的完整场景知识
     */
    public function post(): ApiOpenApiV10QianchuanScenarioKnowledgeCreatePostRequest
    {
        return new ApiOpenApiV10QianchuanScenarioKnowledgeCreatePostRequest($this);
    }
}
