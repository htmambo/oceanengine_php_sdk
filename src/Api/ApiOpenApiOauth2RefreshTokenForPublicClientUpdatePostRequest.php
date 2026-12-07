<?php

/**
 * 本文件由 go2php 生成，源: api_oauth2_refresh_token_for_public_client_update.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

/**
 * 供无法安全保存 App Secret 的 Public Client 使用 app_id 和 refresh_token 刷新 Access Token 与 Refresh Token；仅服务端白名单中的 App ID 可调用。
 */
class ApiOpenApiOauth2RefreshTokenForPublicClientUpdatePostRequest
{
    private \Oceanengine\ApiClient $apiClient;

    private ?\Oceanengine\Models\Oauth2RefreshTokenForPublicClientUpdateRequest $oauth2RefreshTokenForPublicClientUpdateRequest = null;

    /** @var string|null Access-Token */
    private ?string $accessToken = null;

    private bool $logEnabled = false;

    public function __construct(Oauth2RefreshTokenForPublicClientUpdateApiService $service)
    {
        $this->apiClient = $service->getApiClient();
    }

    public function oauth2RefreshTokenForPublicClientUpdateRequest(\Oceanengine\Models\Oauth2RefreshTokenForPublicClientUpdateRequest $oauth2RefreshTokenForPublicClientUpdateRequest): self
    {
        $this->oauth2RefreshTokenForPublicClientUpdateRequest = $oauth2RefreshTokenForPublicClientUpdateRequest;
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
     * 供无法安全保存 App Secret 的 Public Client 使用 app_id 和 refresh_token 刷新 Access Token 与 Refresh Token；仅服务端白名单中的 App ID 可调用。
     */
    public function execute(): \Oceanengine\Models\Oauth2RefreshTokenForPublicClientUpdateResponse
    {
        $queryParams = [];
        $formParams = [];
        $files = [];
        $headers = [];
        $headers['Content-Type'] = 'application/json';
        $body = json_encode($this->oauth2RefreshTokenForPublicClientUpdateRequest);
        if ($body === false) {
            throw new \RuntimeException('Failed to encode request body');
        }

        $queryString = $this->apiClient->buildQuery($queryParams);
        $url = '/open_api/oauth2/refresh_token_for_public_client/update/' . ($queryString === '' ? '' : '?' . $queryString);
        $requestContext = $this->apiClient->prepareRequest('POST', $url, $headers, $body, $files);
        $requestContext['accessToken'] = $this->accessToken;
        $requestContext['enableLog'] = $this->logEnabled;
        $result = $this->apiClient->call($requestContext, \Oceanengine\Models\Oauth2RefreshTokenForPublicClientUpdateResponse::class);

        return $result['model'];
    }
}
