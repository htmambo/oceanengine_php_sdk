<?php

/**
 * 本文件由 go2php 生成，源: api_local_oc_project_update_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

/**
 * 仅支持通过 project_id 更新 OC 项目；STD 项目返回参数错误。项目级字段调用 LocalProjectUpdate，素材/卡片等单元级字段从项目模型自动解析 OneCampaignPromotionId 后调用 LocalDeliveryUpdate。
 */
class ApiOpenApiV30LocalOcProjectUpdatePostRequest
{
    private \Oceanengine\ApiClient $apiClient;

    private ?\Oceanengine\Models\LocalOcProjectUpdateV30Request $localOcProjectUpdateV30Request = null;

    /** @var string|null Access-Token */
    private ?string $accessToken = null;

    private bool $logEnabled = false;

    public function __construct(LocalOcProjectUpdateV30ApiService $service)
    {
        $this->apiClient = $service->getApiClient();
    }

    public function localOcProjectUpdateV30Request(\Oceanengine\Models\LocalOcProjectUpdateV30Request $localOcProjectUpdateV30Request): self
    {
        $this->localOcProjectUpdateV30Request = $localOcProjectUpdateV30Request;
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
     * 仅支持通过 project_id 更新 OC 项目；STD 项目返回参数错误。项目级字段调用 LocalProjectUpdate，素材/卡片等单元级字段从项目模型自动解析 OneCampaignPromotionId 后调用 LocalDeliveryUpdate。
     */
    public function execute(): \Oceanengine\Models\LocalOcProjectUpdateV30Response
    {
        $queryParams = [];
        $formParams = [];
        $files = [];
        $headers = [];
        $headers['Content-Type'] = 'application/json';
        $body = json_encode($this->localOcProjectUpdateV30Request);
        if ($body === false) {
            throw new \RuntimeException('Failed to encode request body');
        }

        $queryString = $this->apiClient->buildQuery($queryParams);
        $url = '/open_api/v3.0/local/oc_project/update/' . ($queryString === '' ? '' : '?' . $queryString);
        $requestContext = $this->apiClient->prepareRequest('POST', $url, $headers, $body, $files);
        $requestContext['accessToken'] = $this->accessToken;
        $requestContext['enableLog'] = $this->logEnabled;
        $result = $this->apiClient->call($requestContext, \Oceanengine\Models\LocalOcProjectUpdateV30Response::class);

        return $result['model'];
    }
}
