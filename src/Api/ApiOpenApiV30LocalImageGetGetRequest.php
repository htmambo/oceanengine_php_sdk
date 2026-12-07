<?php

/**
 * 本文件由 go2php 生成，源: api_local_image_get_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

/**
 * 获取图片素材
 */
class ApiOpenApiV30LocalImageGetGetRequest
{
    private \Oceanengine\ApiClient $apiClient;

    /** @var int 本地推广告主ID */
    private ?int $localAccountId = null;
    /** @var \Oceanengine\Models\LocalImageGetV30Filtering 图片过滤条件 */
    private ?\Oceanengine\Models\LocalImageGetV30Filtering $filtering = null;
    /** @var int 页面大小，默认20 */
    private ?int $pageSize = null;
    /** @var int 页码，默认1 */
    private ?int $page = null;

    /** @var string|null Access-Token */
    private ?string $accessToken = null;

    private bool $logEnabled = false;

    public function __construct(LocalImageGetV30ApiService $service)
    {
        $this->apiClient = $service->getApiClient();
    }

    /**
     * 本地推广告主ID
     */
    public function localAccountId(int $localAccountId): self
    {
        $this->localAccountId = $localAccountId;
        return $this;
    }

    /**
     * 图片过滤条件
     */
    public function filtering(\Oceanengine\Models\LocalImageGetV30Filtering $filtering): self
    {
        $this->filtering = $filtering;
        return $this;
    }

    /**
     * 页面大小，默认20
     */
    public function pageSize(int $pageSize): self
    {
        $this->pageSize = $pageSize;
        return $this;
    }

    /**
     * 页码，默认1
     */
    public function page(int $page): self
    {
        $this->page = $page;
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
     * 获取图片素材
     */
    public function execute(): \Oceanengine\Models\LocalImageGetV30Response
    {
        if ($this->localAccountId === null) {
            throw new \InvalidArgumentException('localAccountId is required and must be specified');
        }
        $queryParams = [];
        $formParams = [];
        $files = [];
        $headers = [];
        $queryParams['local_account_id'] = $this->localAccountId;
        if ($this->filtering !== null) {
            $__encoded0 = json_encode($this->filtering);
            if ($__encoded0 === false) {
                throw new \RuntimeException('Failed to encode parameter: filtering');
            }
            $queryParams['filtering'] = $__encoded0;
        }
        if ($this->pageSize !== null) {
            $queryParams['page_size'] = $this->pageSize;
        }
        if ($this->page !== null) {
            $queryParams['page'] = $this->page;
        }
        $body = null;

        $queryString = $this->apiClient->buildQuery($queryParams);
        $url = '/open_api/v3.0/local/image/get/' . ($queryString === '' ? '' : '?' . $queryString);
        $requestContext = $this->apiClient->prepareRequest('GET', $url, $headers, $body, $files);
        $requestContext['accessToken'] = $this->accessToken;
        $requestContext['enableLog'] = $this->logEnabled;
        $result = $this->apiClient->call($requestContext, \Oceanengine\Models\LocalImageGetV30Response::class);

        return $result['model'];
    }
}
