<?php

/**
 * 本文件由 go2php 生成，源: api_std_project_precheck_diagnosis_get_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

/**
 * 获取标准项目预校验失败诊断原因
 */
class ApiOpenApiV30StdProjectPrecheckDiagnosisGetGetRequest
{
    private \Oceanengine\ApiClient $apiClient;

    /** @var int 广告主ID，用于校验诊断任务的账户归属 */
    private ?int $advertiserId = null;
    /** @var int[] 诊断任务ID列表，单次最多查询25个任务 */
    private ?array $taskIds = null;

    /** @var string|null Access-Token */
    private ?string $accessToken = null;

    private bool $logEnabled = false;

    public function __construct(StdProjectPrecheckDiagnosisGetV30ApiService $service)
    {
        $this->apiClient = $service->getApiClient();
    }

    /**
     * 广告主ID，用于校验诊断任务的账户归属
     */
    public function advertiserId(int $advertiserId): self
    {
        $this->advertiserId = $advertiserId;
        return $this;
    }

    /**
     * 诊断任务ID列表，单次最多查询25个任务
     */
    public function taskIds(array $taskIds): self
    {
        $this->taskIds = $taskIds;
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
     * 获取标准项目预校验失败诊断原因
     */
    public function execute(): \Oceanengine\Models\StdProjectPrecheckDiagnosisGetV30Response
    {
        if ($this->advertiserId === null) {
            throw new \InvalidArgumentException('advertiserId is required and must be specified');
        }
        if ($this->advertiserId < 1) {
            throw new \InvalidArgumentException('advertiserId must be greater than 1');
        }
        if ($this->taskIds === null) {
            throw new \InvalidArgumentException('taskIds is required and must be specified');
        }
        if (count($this->taskIds) > 25) {
            throw new \InvalidArgumentException('taskIds must have less than 25 elements');
        }
        $queryParams = [];
        $formParams = [];
        $files = [];
        $headers = [];
        $queryParams['advertiser_id'] = $this->advertiserId;
        $queryParams['task_ids'] = $this->taskIds;
        $body = null;

        $queryString = $this->apiClient->buildQuery($queryParams);
        $url = '/open_api/v3.0/std_project_precheck_diagnosis/get/' . ($queryString === '' ? '' : '?' . $queryString);
        $requestContext = $this->apiClient->prepareRequest('GET', $url, $headers, $body, $files);
        $requestContext['accessToken'] = $this->accessToken;
        $requestContext['enableLog'] = $this->logEnabled;
        $result = $this->apiClient->call($requestContext, \Oceanengine\Models\StdProjectPrecheckDiagnosisGetV30Response::class);

        return $result['model'];
    }
}
