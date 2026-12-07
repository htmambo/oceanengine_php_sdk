<?php

/**
 * 本文件由 go2php 生成，源: api_tools_ebp_ai_interactive_delete_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

/**
 * 升级版工作台删除互动素材
 */
class ApiOpenApiV30ToolsEbpAiInteractiveDeletePostRequest
{
    private \Oceanengine\ApiClient $apiClient;

    private ?\Oceanengine\Models\ToolsEbpAiInteractiveDeleteV30Request $toolsEbpAiInteractiveDeleteV30Request = null;

    /** @var string|null Access-Token */
    private ?string $accessToken = null;

    private bool $logEnabled = false;

    public function __construct(ToolsEbpAiInteractiveDeleteV30ApiService $service)
    {
        $this->apiClient = $service->getApiClient();
    }

    public function toolsEbpAiInteractiveDeleteV30Request(\Oceanengine\Models\ToolsEbpAiInteractiveDeleteV30Request $toolsEbpAiInteractiveDeleteV30Request): self
    {
        $this->toolsEbpAiInteractiveDeleteV30Request = $toolsEbpAiInteractiveDeleteV30Request;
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
     * 升级版工作台删除互动素材
     */
    public function execute(): \Oceanengine\Models\ToolsEbpAiInteractiveDeleteV30Response
    {
        $queryParams = [];
        $formParams = [];
        $files = [];
        $headers = [];
        $headers['Content-Type'] = 'application/json';
        $body = json_encode($this->toolsEbpAiInteractiveDeleteV30Request);
        if ($body === false) {
            throw new \RuntimeException('Failed to encode request body');
        }

        $queryString = $this->apiClient->buildQuery($queryParams);
        $url = '/open_api/v3.0/tools/ebp/ai_interactive/delete/' . ($queryString === '' ? '' : '?' . $queryString);
        $requestContext = $this->apiClient->prepareRequest('POST', $url, $headers, $body, $files);
        $requestContext['accessToken'] = $this->accessToken;
        $requestContext['enableLog'] = $this->logEnabled;
        $result = $this->apiClient->call($requestContext, \Oceanengine\Models\ToolsEbpAiInteractiveDeleteV30Response::class);

        return $result['model'];
    }
}
