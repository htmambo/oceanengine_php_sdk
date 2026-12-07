<?php

/**
 * 本文件由 go2php 生成，源: api_material_duplicate_risk_get_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

/**
 * 根据项目投放设置或项目ID，查询命中重复投放风险的素材
 */
class ApiOpenApiV30MaterialDuplicateRiskGetGetRequest
{
    private \Oceanengine\ApiClient $apiClient;

    /** @var int 投放账户 ID。 */
    private ?int $advertiserId = null;
    /** @var int[] 待查询的素材 ID，正整数，最多 1000 个。 */
    private ?array $materialIds = null;
    /** @var int 投中查询的项目 ID，与 project_info 二选一。 */
    private ?int $projectId = null;
    /** @var \Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfo 投前查询的项目投放设置，与 project_id 二选一。 */
    private ?\Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfo $projectInfo = null;

    /** @var string|null Access-Token */
    private ?string $accessToken = null;

    private bool $logEnabled = false;

    public function __construct(MaterialDuplicateRiskGetV30ApiService $service)
    {
        $this->apiClient = $service->getApiClient();
    }

    /**
     * 投放账户 ID。
     */
    public function advertiserId(int $advertiserId): self
    {
        $this->advertiserId = $advertiserId;
        return $this;
    }

    /**
     * 待查询的素材 ID，正整数，最多 1000 个。
     */
    public function materialIds(array $materialIds): self
    {
        $this->materialIds = $materialIds;
        return $this;
    }

    /**
     * 投中查询的项目 ID，与 project_info 二选一。
     */
    public function projectId(int $projectId): self
    {
        $this->projectId = $projectId;
        return $this;
    }

    /**
     * 投前查询的项目投放设置，与 project_id 二选一。
     */
    public function projectInfo(\Oceanengine\Models\MaterialDuplicateRiskGetV30ProjectInfo $projectInfo): self
    {
        $this->projectInfo = $projectInfo;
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
     * 根据项目投放设置或项目ID，查询命中重复投放风险的素材
     */
    public function execute(): \Oceanengine\Models\MaterialDuplicateRiskGetV30Response
    {
        if ($this->advertiserId === null) {
            throw new \InvalidArgumentException('advertiserId is required and must be specified');
        }
        if ($this->advertiserId < 1) {
            throw new \InvalidArgumentException('advertiserId must be greater than 1');
        }
        if ($this->materialIds === null) {
            throw new \InvalidArgumentException('materialIds is required and must be specified');
        }
        if (count($this->materialIds) < 1) {
            throw new \InvalidArgumentException('materialIds must have at least 1 elements');
        }
        if (count($this->materialIds) > 1000) {
            throw new \InvalidArgumentException('materialIds must have less than 1000 elements');
        }
        $queryParams = [];
        $formParams = [];
        $files = [];
        $headers = [];
        $queryParams['advertiser_id'] = $this->advertiserId;
        if ($this->projectId !== null) {
            $queryParams['project_id'] = $this->projectId;
        }
        if ($this->projectInfo !== null) {
            $__encoded0 = json_encode($this->projectInfo);
            if ($__encoded0 === false) {
                throw new \RuntimeException('Failed to encode parameter: projectInfo');
            }
            $queryParams['project_info'] = $__encoded0;
        }
        $queryParams['material_ids'] = $this->materialIds;
        $body = null;

        $queryString = $this->apiClient->buildQuery($queryParams);
        $url = '/open_api/v3.0/material/duplicate_risk/get/' . ($queryString === '' ? '' : '?' . $queryString);
        $requestContext = $this->apiClient->prepareRequest('GET', $url, $headers, $body, $files);
        $requestContext['accessToken'] = $this->accessToken;
        $requestContext['enableLog'] = $this->logEnabled;
        $result = $this->apiClient->call($requestContext, \Oceanengine\Models\MaterialDuplicateRiskGetV30Response::class);

        return $result['model'];
    }
}
