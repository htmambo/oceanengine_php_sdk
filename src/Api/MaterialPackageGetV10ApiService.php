<?php

/**
 * 本文件由 go2php 生成，源: api_material_package_get_v10.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class MaterialPackageGetV10ApiService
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
     * QueryMaterialPackages：查询素材标签数据集与高维消耗，按规则返回素材包及筛选证据；消耗P25/P10按素材数量取消耗降序前25%/10%。仅查询和组包，不决定补充时机，不创建、追加、删除素材或修改投放状态。
     */
    public function get(): ApiOpenApiV10MaterialPackageGetGetRequest
    {
        return new ApiOpenApiV10MaterialPackageGetGetRequest($this);
    }
}
