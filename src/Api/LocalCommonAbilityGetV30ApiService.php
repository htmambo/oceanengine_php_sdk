<?php

/**
 * 本文件由 go2php 生成，源: api_local_common_ability_get_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class LocalCommonAbilityGetV30ApiService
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
     * get_tool_definition查询工具定义与输入参数，load_template_schema加载当前已发布模板的名称、描述和 data_schema，无需账户参数。
     */
    public function get(): ApiOpenApiV30LocalCommonAbilityGetGetRequest
    {
        return new ApiOpenApiV30LocalCommonAbilityGetGetRequest($this);
    }
}
