<?php

/**
 * 本文件由 go2php 生成，源: api_tools_ebp_ai_interactive_upload_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

/**
 * 升级版工作台上传互动素材
 */
class ApiOpenApiV30ToolsEbpAiInteractiveUploadPostRequest
{
    private \Oceanengine\ApiClient $apiClient;

    private ?\Oceanengine\Models\ToolsEbpAiInteractiveUploadV30Request $toolsEbpAiInteractiveUploadV30Request = null;

    /** @var string|null Access-Token */
    private ?string $accessToken = null;

    private bool $logEnabled = false;

    public function __construct(ToolsEbpAiInteractiveUploadV30ApiService $service)
    {
        $this->apiClient = $service->getApiClient();
    }

    public function toolsEbpAiInteractiveUploadV30Request(\Oceanengine\Models\ToolsEbpAiInteractiveUploadV30Request $toolsEbpAiInteractiveUploadV30Request): self
    {
        $this->toolsEbpAiInteractiveUploadV30Request = $toolsEbpAiInteractiveUploadV30Request;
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
     * 升级版工作台上传互动素材
     */
    public function execute(): \Oceanengine\Models\ToolsEbpAiInteractiveUploadV30Response
    {
        $queryParams = [];
        $formParams = [];
        $files = [];
        $headers = [];
        $headers['Content-Type'] = 'application/json';
        $body = json_encode($this->toolsEbpAiInteractiveUploadV30Request);
        if ($body === false) {
            throw new \RuntimeException('Failed to encode request body');
        }

        $queryString = $this->apiClient->buildQuery($queryParams);
        $url = '/open_api/v3.0/tools/ebp/ai_interactive/upload/' . ($queryString === '' ? '' : '?' . $queryString);
        $requestContext = $this->apiClient->prepareRequest('POST', $url, $headers, $body, $files);
        $requestContext['accessToken'] = $this->accessToken;
        $requestContext['enableLog'] = $this->logEnabled;
        $result = $this->apiClient->call($requestContext, \Oceanengine\Models\ToolsEbpAiInteractiveUploadV30Response::class);

        return $result['model'];
    }
}
