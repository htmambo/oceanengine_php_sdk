<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class Oauth2RefreshTokenForPublicClientUpdateRequest implements \JsonSerializable
{
    /**
     * 应用 ID；仅服务端 TCC 白名单中的 App ID 可调用。
     * @var int
     */
    protected ?int $appId = null;

    /**
     * 最新且有效的 Refresh Token。
     * @var string
     */
    protected ?string $refreshToken = null;

    /**
     * 应用 ID；仅服务端 TCC 白名单中的 App ID 可调用。
     * @return int
     */
    public function getAppId(): ?int
    {
        return $this->appId;
    }

    /**
     * 应用 ID；仅服务端 TCC 白名单中的 App ID 可调用。
     * @param int $appId
     * @return self
     */
    public function setAppId(?int $appId): self
    {
        $this->appId = $appId;
        return $this;
    }

    /**
     * 最新且有效的 Refresh Token。
     * @return string
     */
    public function getRefreshToken(): ?string
    {
        return $this->refreshToken;
    }

    /**
     * 最新且有效的 Refresh Token。
     * @param string $refreshToken
     * @return self
     */
    public function setRefreshToken(?string $refreshToken): self
    {
        $this->refreshToken = $refreshToken;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->appId !== null) {
            $result['app_id'] = $this->appId;
        }
        if ($this->refreshToken !== null) {
            $result['refresh_token'] = $this->refreshToken;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['app_id'] ?? null) !== null) {
            $obj->appId = (int) $v;
        }
        if (($v = $data['refresh_token'] ?? null) !== null) {
            $obj->refreshToken = (string) $v;
        }
        return $obj;
    }
}
