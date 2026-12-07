<?php

/**
 * 本文件由 go2php 生成，源: api_oauth2_refresh_token_for_public_client_update.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

class Oauth2RefreshTokenForPublicClientUpdateApiService
{
    private \Oceanengine\ApiClient $apiClient;

    public function __construct(\Oceanengine\ApiClient $apiClient)
    {
        $this->apiClient = $apiClient;
    }

    public function getApiClient(): \Oceanengine\ApiClient
    {
        return $this->apiClient;
    }

    /**
     * 供无法安全保存 App Secret 的 Public Client 使用 app_id 和 refresh_token 刷新 Access Token 与 Refresh Token；仅服务端白名单中的 App ID 可调用。
     */
    public function post(): ApiOpenApiOauth2RefreshTokenForPublicClientUpdatePostRequest
    {
        return new ApiOpenApiOauth2RefreshTokenForPublicClientUpdatePostRequest($this);
    }
}
