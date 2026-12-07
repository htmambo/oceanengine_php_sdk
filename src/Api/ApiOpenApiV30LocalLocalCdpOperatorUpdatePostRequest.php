<?php

/**
 * 本文件由 go2php 生成，源: api_local_local_cdp_operator_update_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

/**
 * 提供普通登录用户对当前广告主在本地推广告平台标准投放下的单个项目名称、启停、年龄定向、投放时间和每周投放时段修改能力。不支持全域投放，每次仅修改一种设置。
 */
class ApiOpenApiV30LocalLocalCdpOperatorUpdatePostRequest
{
    private \Oceanengine\ApiClient $apiClient;

    private ?\Oceanengine\Models\LocalLocalCdpOperatorUpdateV30Request $localLocalCdpOperatorUpdateV30Request = null;

    /** @var string|null Access-Token */
    private ?string $accessToken = null;

    private bool $logEnabled = false;

    public function __construct(LocalLocalCdpOperatorUpdateV30ApiService $service)
    {
        $this->apiClient = $service->getApiClient();
    }

    public function localLocalCdpOperatorUpdateV30Request(\Oceanengine\Models\LocalLocalCdpOperatorUpdateV30Request $localLocalCdpOperatorUpdateV30Request): self
    {
        $this->localLocalCdpOperatorUpdateV30Request = $localLocalCdpOperatorUpdateV30Request;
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
     * 提供普通登录用户对当前广告主在本地推广告平台标准投放下的单个项目名称、启停、年龄定向、投放时间和每周投放时段修改能力。不支持全域投放，每次仅修改一种设置。
     */
    public function execute(): string
    {
        $queryParams = [];
        $formParams = [];
        $files = [];
        $headers = [];
        $headers['Content-Type'] = 'application/json';
        $body = json_encode($this->localLocalCdpOperatorUpdateV30Request);
        if ($body === false) {
            throw new \RuntimeException('Failed to encode request body');
        }

        $queryString = $this->apiClient->buildQuery($queryParams);
        $url = '/open_api/v3.0/local/local_cdp_operator/update/' . ($queryString === '' ? '' : '?' . $queryString);
        $requestContext = $this->apiClient->prepareRequest('POST', $url, $headers, $body, $files);
        $requestContext['accessToken'] = $this->accessToken;
        $requestContext['enableLog'] = $this->logEnabled;
        $requestContext['responseType'] = 'binary';
        $result = $this->apiClient->call($requestContext, \Oceanengine\Api\BinaryResponse::class);

        return $result['model'];
    }
}
