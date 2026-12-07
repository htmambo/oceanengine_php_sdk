<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class Oauth2RefreshTokenForPublicClientUpdateResponseData implements \JsonSerializable
{
    /**
     * 刷新后的 Access Token。
     * @var string
     */
    protected ?string $accessToken = null;

    /**
     * Access Token 剩余有效时间，单位为秒。
     * @var int
     */
    protected ?int $expiresIn = null;

    /**
     * 刷新后的 Refresh Token。
     * @var string
     */
    protected ?string $refreshToken = null;

    /**
     * Refresh Token 剩余有效时间，单位为秒。
     * @var int
     */
    protected ?int $refreshTokenExpiresIn = null;

    /**
     * 刷新后的 Access Token。
     * @return string
     */
    public function getAccessToken(): ?string
    {
        return $this->accessToken;
    }

    /**
     * 刷新后的 Access Token。
     * @param string $accessToken
     * @return self
     */
    public function setAccessToken(?string $accessToken): self
    {
        $this->accessToken = $accessToken;
        return $this;
    }

    /**
     * Access Token 剩余有效时间，单位为秒。
     * @return int
     */
    public function getExpiresIn(): ?int
    {
        return $this->expiresIn;
    }

    /**
     * Access Token 剩余有效时间，单位为秒。
     * @param int $expiresIn
     * @return self
     */
    public function setExpiresIn(?int $expiresIn): self
    {
        $this->expiresIn = $expiresIn;
        return $this;
    }

    /**
     * 刷新后的 Refresh Token。
     * @return string
     */
    public function getRefreshToken(): ?string
    {
        return $this->refreshToken;
    }

    /**
     * 刷新后的 Refresh Token。
     * @param string $refreshToken
     * @return self
     */
    public function setRefreshToken(?string $refreshToken): self
    {
        $this->refreshToken = $refreshToken;
        return $this;
    }

    /**
     * Refresh Token 剩余有效时间，单位为秒。
     * @return int
     */
    public function getRefreshTokenExpiresIn(): ?int
    {
        return $this->refreshTokenExpiresIn;
    }

    /**
     * Refresh Token 剩余有效时间，单位为秒。
     * @param int $refreshTokenExpiresIn
     * @return self
     */
    public function setRefreshTokenExpiresIn(?int $refreshTokenExpiresIn): self
    {
        $this->refreshTokenExpiresIn = $refreshTokenExpiresIn;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->accessToken !== null) {
            $result['access_token'] = $this->accessToken;
        }
        if ($this->expiresIn !== null) {
            $result['expires_in'] = $this->expiresIn;
        }
        if ($this->refreshToken !== null) {
            $result['refresh_token'] = $this->refreshToken;
        }
        if ($this->refreshTokenExpiresIn !== null) {
            $result['refresh_token_expires_in'] = $this->refreshTokenExpiresIn;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['access_token'] ?? null) !== null) {
            $obj->accessToken = (string) $v;
        }
        if (($v = $data['expires_in'] ?? null) !== null) {
            $obj->expiresIn = (int) $v;
        }
        if (($v = $data['refresh_token'] ?? null) !== null) {
            $obj->refreshToken = (string) $v;
        }
        if (($v = $data['refresh_token_expires_in'] ?? null) !== null) {
            $obj->refreshTokenExpiresIn = (int) $v;
        }
        return $obj;
    }
}
