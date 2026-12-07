<?php

/**
 * 本文件由 go2php 生成，源: api_local_promotion_reject_reason_get_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

/**
 * 批量获取广告审核建议
 */
class ApiOpenApiV30LocalPromotionRejectReasonGetGetRequest
{
    private \Oceanengine\ApiClient $apiClient;

    /** @var int 本地推投放账户ID */
    private ?int $localAccountId = null;
    /** @var int[] 单元id列表，与project_ids有且只能传入一组 */
    private ?array $promotionIds = null;
    /** @var int[] OC项目id列表，与promotion_ids有且只能传入一组 */
    private ?array $projectIds = null;

    /** @var string|null Access-Token */
    private ?string $accessToken = null;

    private bool $logEnabled = false;

    public function __construct(LocalPromotionRejectReasonGetV30ApiService $service)
    {
        $this->apiClient = $service->getApiClient();
    }

    /**
     * 本地推投放账户ID
     */
    public function localAccountId(int $localAccountId): self
    {
        $this->localAccountId = $localAccountId;
        return $this;
    }

    /**
     * 单元id列表，与project_ids有且只能传入一组
     */
    public function promotionIds(array $promotionIds): self
    {
        $this->promotionIds = $promotionIds;
        return $this;
    }

    /**
     * OC项目id列表，与promotion_ids有且只能传入一组
     */
    public function projectIds(array $projectIds): self
    {
        $this->projectIds = $projectIds;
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
     * 批量获取广告审核建议
     */
    public function execute(): \Oceanengine\Models\LocalPromotionRejectReasonGetV30Response
    {
        if ($this->localAccountId === null) {
            throw new \InvalidArgumentException('localAccountId is required and must be specified');
        }
        $queryParams = [];
        $formParams = [];
        $files = [];
        $headers = [];
        $queryParams['local_account_id'] = $this->localAccountId;
        if ($this->promotionIds !== null) {
            $queryParams['promotion_ids'] = $this->promotionIds;
        }
        if ($this->projectIds !== null) {
            $queryParams['project_ids'] = $this->projectIds;
        }
        $body = null;

        $queryString = $this->apiClient->buildQuery($queryParams);
        $url = '/open_api/v3.0/local/promotion/reject_reason/get/' . ($queryString === '' ? '' : '?' . $queryString);
        $requestContext = $this->apiClient->prepareRequest('GET', $url, $headers, $body, $files);
        $requestContext['accessToken'] = $this->accessToken;
        $requestContext['enableLog'] = $this->logEnabled;
        $result = $this->apiClient->call($requestContext, \Oceanengine\Models\LocalPromotionRejectReasonGetV30Response::class);

        return $result['model'];
    }
}
