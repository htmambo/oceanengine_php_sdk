<?php

/**
 * 本文件由 go2php 生成，源: api_tools_ebp_ai_interactive_list_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

/**
 * 获取账户可用的互动素材
 */
class ApiOpenApiV30ToolsEbpAiInteractiveListGetRequest
{
    private \Oceanengine\ApiClient $apiClient;

    /** @var int 账户id */
    private ?int $accountId = null;
    /** @var string 账户类型，默认仅允许填写AD */
    private ?string $accountType = null;
    /** @var \Oceanengine\Models\ToolsEbpAiInteractiveListV30Filtering 过滤器 */
    private ?\Oceanengine\Models\ToolsEbpAiInteractiveListV30Filtering $filtering = null;
    /** @var int 页码，不传则默认为1 */
    private ?int $page = null;
    /** @var int 页面大小，不传则设置默认值10，不能超过100 */
    private ?int $pageSize = null;

    /** @var string|null Access-Token */
    private ?string $accessToken = null;

    private bool $logEnabled = false;

    public function __construct(ToolsEbpAiInteractiveListV30ApiService $service)
    {
        $this->apiClient = $service->getApiClient();
    }

    /**
     * 账户id
     */
    public function accountId(int $accountId): self
    {
        $this->accountId = $accountId;
        return $this;
    }

    /**
     * 账户类型，默认仅允许填写AD
     */
    public function accountType(string $accountType): self
    {
        $this->accountType = $accountType;
        return $this;
    }

    /**
     * 过滤器
     */
    public function filtering(\Oceanengine\Models\ToolsEbpAiInteractiveListV30Filtering $filtering): self
    {
        $this->filtering = $filtering;
        return $this;
    }

    /**
     * 页码，不传则默认为1
     */
    public function page(int $page): self
    {
        $this->page = $page;
        return $this;
    }

    /**
     * 页面大小，不传则设置默认值10，不能超过100
     */
    public function pageSize(int $pageSize): self
    {
        $this->pageSize = $pageSize;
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
     * 获取账户可用的互动素材
     */
    public function execute(): \Oceanengine\Models\ToolsEbpAiInteractiveListV30Response
    {
        if ($this->accountId === null) {
            throw new \InvalidArgumentException('accountId is required and must be specified');
        }
        if ($this->accountType === null) {
            throw new \InvalidArgumentException('accountType is required and must be specified');
        }
        $queryParams = [];
        $formParams = [];
        $files = [];
        $headers = [];
        $queryParams['account_id'] = $this->accountId;
        $queryParams['account_type'] = $this->accountType;
        if ($this->filtering !== null) {
            $__encoded0 = json_encode($this->filtering);
            if ($__encoded0 === false) {
                throw new \RuntimeException('Failed to encode parameter: filtering');
            }
            $queryParams['filtering'] = $__encoded0;
        }
        if ($this->page !== null) {
            $queryParams['page'] = $this->page;
        }
        if ($this->pageSize !== null) {
            $queryParams['page_size'] = $this->pageSize;
        }
        $body = null;

        $queryString = $this->apiClient->buildQuery($queryParams);
        $url = '/open_api/v3.0/tools/ebp/ai_interactive/list/' . ($queryString === '' ? '' : '?' . $queryString);
        $requestContext = $this->apiClient->prepareRequest('GET', $url, $headers, $body, $files);
        $requestContext['accessToken'] = $this->accessToken;
        $requestContext['enableLog'] = $this->logEnabled;
        $result = $this->apiClient->call($requestContext, \Oceanengine\Models\ToolsEbpAiInteractiveListV30Response::class);

        return $result['model'];
    }
}
