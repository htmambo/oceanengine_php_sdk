<?php

/**
 * 本文件由 go2php 生成，源: api_qianchuan_audience_diagnosis_get_v10.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

/**
 * 查询店铺两期经营摘要、趋势与诊断；当前为固定快照 PPE 测试
 */
class ApiOpenApiV10QianchuanAudienceDiagnosisGetGetRequest
{
    private \Oceanengine\ApiClient $apiClient;

    /** @var string 店铺 ID */
    private ?string $shopId = null;
    /** @var string 统计粒度，仅支持 1D 或 7D */
    private ?string $displayGranularity = null;
    /** @var string 已授权公共空间的调用 Access Key */
    private ?string $xSpaceAccessKey = null;
    /** @var string 已授权公共空间的调用 Secret Key */
    private ?string $xSpaceSecretKey = null;

    /** @var string|null Access-Token */
    private ?string $accessToken = null;

    private bool $logEnabled = false;

    public function __construct(QianchuanAudienceDiagnosisGetV10ApiService $service)
    {
        $this->apiClient = $service->getApiClient();
    }

    /**
     * 店铺 ID
     */
    public function shopId(string $shopId): self
    {
        $this->shopId = $shopId;
        return $this;
    }

    /**
     * 统计粒度，仅支持 1D 或 7D
     */
    public function displayGranularity(string $displayGranularity): self
    {
        $this->displayGranularity = $displayGranularity;
        return $this;
    }

    /**
     * 已授权公共空间的调用 Access Key
     */
    public function xSpaceAccessKey(string $xSpaceAccessKey): self
    {
        $this->xSpaceAccessKey = $xSpaceAccessKey;
        return $this;
    }

    /**
     * 已授权公共空间的调用 Secret Key
     */
    public function xSpaceSecretKey(string $xSpaceSecretKey): self
    {
        $this->xSpaceSecretKey = $xSpaceSecretKey;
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
     * 查询店铺两期经营摘要、趋势与诊断；当前为固定快照 PPE 测试
     */
    public function execute(): string
    {
        if ($this->shopId === null) {
            throw new \InvalidArgumentException('shopId is required and must be specified');
        }
        if ($this->displayGranularity === null) {
            throw new \InvalidArgumentException('displayGranularity is required and must be specified');
        }
        $queryParams = [];
        $formParams = [];
        $files = [];
        $headers = [];
        $queryParams['shop_id'] = $this->shopId;
        $queryParams['display_granularity'] = $this->displayGranularity;
        if ($this->xSpaceAccessKey !== null) {
            $headers['x-space-access-key'] = $this->xSpaceAccessKey;
        }
        if ($this->xSpaceSecretKey !== null) {
            $headers['x-space-secret-key'] = $this->xSpaceSecretKey;
        }
        $body = null;

        $queryString = $this->apiClient->buildQuery($queryParams);
        $url = '/open_api/v1.0/qianchuan/audience/diagnosis/get/' . ($queryString === '' ? '' : '?' . $queryString);
        $requestContext = $this->apiClient->prepareRequest('GET', $url, $headers, $body, $files);
        $requestContext['accessToken'] = $this->accessToken;
        $requestContext['enableLog'] = $this->logEnabled;
        $requestContext['responseType'] = 'binary';
        $result = $this->apiClient->call($requestContext, \Oceanengine\Api\BinaryResponse::class);

        return $result['model'];
    }
}
