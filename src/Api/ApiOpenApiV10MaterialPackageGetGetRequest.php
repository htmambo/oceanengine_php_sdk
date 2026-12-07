<?php

/**
 * 本文件由 go2php 生成，源: api_material_package_get_v10.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

/**
 * QueryMaterialPackages：查询素材标签数据集与高维消耗，按规则返回素材包及筛选证据；消耗P25/P10按素材数量取消耗降序前25%/10%。仅查询和组包，不决定补充时机，不创建、追加、删除素材或修改投放状态。
 */
class ApiOpenApiV10MaterialPackageGetGetRequest
{
    private \Oceanengine\ApiClient $apiClient;

    private ?int $advertiserId = null;
    private ?string $gamePackage = null;
    private ?int $externalAction = null;
    /** @var int supported products: 23, 10, 35 */
    private ?int $deepBidType = null;
    private ?int $mode = null;
    /** @var string RFC3339; defaults to now, Asia/Shanghai windows */
    private ?string $asOf = null;
    /** @var int[] already returned/consumed in caller */
    private ?array $excludeMaterialIds = null;
    private ?array $inputLegoMidList = null;
    private ?int $cusId = null;

    /** @var string|null Access-Token */
    private ?string $accessToken = null;

    private bool $logEnabled = false;

    public function __construct(MaterialPackageGetV10ApiService $service)
    {
        $this->apiClient = $service->getApiClient();
    }

    public function advertiserId(int $advertiserId): self
    {
        $this->advertiserId = $advertiserId;
        return $this;
    }

    public function gamePackage(string $gamePackage): self
    {
        $this->gamePackage = $gamePackage;
        return $this;
    }

    public function externalAction(int $externalAction): self
    {
        $this->externalAction = $externalAction;
        return $this;
    }

    /**
     * supported products: 23, 10, 35
     */
    public function deepBidType(int $deepBidType): self
    {
        $this->deepBidType = $deepBidType;
        return $this;
    }

    public function mode(int $mode): self
    {
        $this->mode = $mode;
        return $this;
    }

    /**
     * RFC3339; defaults to now, Asia/Shanghai windows
     */
    public function asOf(string $asOf): self
    {
        $this->asOf = $asOf;
        return $this;
    }

    /**
     * already returned/consumed in caller
     */
    public function excludeMaterialIds(array $excludeMaterialIds): self
    {
        $this->excludeMaterialIds = $excludeMaterialIds;
        return $this;
    }

    public function inputLegoMidList(array $inputLegoMidList): self
    {
        $this->inputLegoMidList = $inputLegoMidList;
        return $this;
    }

    public function cusId(int $cusId): self
    {
        $this->cusId = $cusId;
        return $this;
    }

    public function accessToken(string $accessToken): self
    {
        $this->accessToken = $accessToken;
        return $this;
    }

    public function withLog(bool $enable): self
    {
        $this->logEnabled = $enable;
        return $this;
    }

    /**
     * @throws \InvalidArgumentException
     * QueryMaterialPackages：查询素材标签数据集与高维消耗，按规则返回素材包及筛选证据；消耗P25/P10按素材数量取消耗降序前25%/10%。仅查询和组包，不决定补充时机，不创建、追加、删除素材或修改投放状态。
     */
    public function execute(): \Oceanengine\Models\MaterialPackageGetV10Response
    {
        if ($this->advertiserId === null) {
            throw new \InvalidArgumentException('advertiserId is required and must be specified');
        }
        if ($this->gamePackage === null) {
            throw new \InvalidArgumentException('gamePackage is required and must be specified');
        }
        if ($this->externalAction === null) {
            throw new \InvalidArgumentException('externalAction is required and must be specified');
        }
        if ($this->deepBidType === null) {
            throw new \InvalidArgumentException('deepBidType is required and must be specified');
        }
        if ($this->mode === null) {
            throw new \InvalidArgumentException('mode is required and must be specified');
        }
        $queryParams = [];
        $formParams = [];
        $files = [];
        $headers = [];
        $queryParams['advertiser_id'] = $this->advertiserId;
        $queryParams['game_package'] = $this->gamePackage;
        $queryParams['external_action'] = $this->externalAction;
        $queryParams['deep_bid_type'] = $this->deepBidType;
        $queryParams['mode'] = $this->mode;
        if ($this->asOf !== null) {
            $queryParams['as_of'] = $this->asOf;
        }
        if ($this->excludeMaterialIds !== null) {
            $queryParams['exclude_material_ids'] = $this->excludeMaterialIds;
        }
        if ($this->inputLegoMidList !== null) {
            $queryParams['input_lego_mid_list'] = $this->inputLegoMidList;
        }
        if ($this->cusId !== null) {
            $queryParams['cus_id'] = $this->cusId;
        }
        $body = null;

        $queryString = $this->apiClient->buildQuery($queryParams);
        $url = '/open_api/v1.0/material_package/get/' . ($queryString === '' ? '' : '?' . $queryString);
        $requestContext = $this->apiClient->prepareRequest('GET', $url, $headers, $body, $files);
        $requestContext['accessToken'] = $this->accessToken;
        $requestContext['enableLog'] = $this->logEnabled;
        $result = $this->apiClient->call($requestContext, \Oceanengine\Models\MaterialPackageGetV10Response::class);

        return $result['model'];
    }
}
