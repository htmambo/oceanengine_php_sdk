<?php

/**
 * 本文件由 go2php 生成，源: api_tools_std_setting_template_get_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class ToolsStdSettingTemplateGetV30ApiService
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
     * 查询标准项目Setting模板
     */
    public function get(): ApiOpenApiV30ToolsStdSettingTemplateGetGetRequest
    {
        return new ApiOpenApiV30ToolsStdSettingTemplateGetGetRequest($this);
    }
}
