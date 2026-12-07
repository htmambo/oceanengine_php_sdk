<?php

/**
 * 本文件由 go2php 生成，源: api_qianchuan_audience_diagnosis_get_v10.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class QianchuanAudienceDiagnosisGetV10ApiService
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
     * 查询店铺两期经营摘要、趋势与诊断；当前为固定快照 PPE 测试
     */
    public function get(): ApiOpenApiV10QianchuanAudienceDiagnosisGetGetRequest
    {
        return new ApiOpenApiV10QianchuanAudienceDiagnosisGetGetRequest($this);
    }
}
