<?php

/**
 * 本文件由 go2php 生成，源: api_std_project_precheck_diagnosis_get_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class StdProjectPrecheckDiagnosisGetV30ApiService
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
     * 获取标准项目预校验失败诊断原因
     */
    public function get(): ApiOpenApiV30StdProjectPrecheckDiagnosisGetGetRequest
    {
        return new ApiOpenApiV30StdProjectPrecheckDiagnosisGetGetRequest($this);
    }
}
