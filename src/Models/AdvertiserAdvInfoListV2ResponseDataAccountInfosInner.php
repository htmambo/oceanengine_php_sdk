<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class AdvertiserAdvInfoListV2ResponseDataAccountInfosInner implements \JsonSerializable
{
    /**
     * @var int
     */
    protected ?int $appKey = null;

    /**
     * @var string
     */
    protected ?string $createTime = null;

    /**
     * @var string
     */
    protected ?string $email = null;

    /**
     * @var int
     */
    protected ?int $id = null;

    /**
     * @var string
     */
    protected ?string $name = null;

    /**
     * @var \Oceanengine\Models\AdvertiserAdvInfoListV2ResponseDataAccountInfosInnerPunishDetailInner[]
     */
    protected ?array $punishDetail = null;

    /**
     * @var string
     */
    protected ?string $reason = null;

    /**
     * @var int
     */
    protected ?int $role = null;

    /**
     * @var int
     */
    protected ?int $status = null;

    /**
     * @return int
     */
    public function getAppKey(): ?int
    {
        return $this->appKey;
    }

    /**
     * @param int $appKey
     * @return self
     */
    public function setAppKey(?int $appKey): self
    {
        $this->appKey = $appKey;
        return $this;
    }

    /**
     * @return string
     */
    public function getCreateTime(): ?string
    {
        return $this->createTime;
    }

    /**
     * @param string $createTime
     * @return self
     */
    public function setCreateTime(?string $createTime): self
    {
        $this->createTime = $createTime;
        return $this;
    }

    /**
     * @return string
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }

    /**
     * @param string $email
     * @return self
     */
    public function setEmail(?string $email): self
    {
        $this->email = $email;
        return $this;
    }

    /**
     * @return int
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @param int $id
     * @return self
     */
    public function setId(?int $id): self
    {
        $this->id = $id;
        return $this;
    }

    /**
     * @return string
     */
    public function getName(): ?string
    {
        return $this->name;
    }

    /**
     * @param string $name
     * @return self
     */
    public function setName(?string $name): self
    {
        $this->name = $name;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\AdvertiserAdvInfoListV2ResponseDataAccountInfosInnerPunishDetailInner[]
     */
    public function getPunishDetail(): ?array
    {
        return $this->punishDetail;
    }

    /**
     * @param \Oceanengine\Models\AdvertiserAdvInfoListV2ResponseDataAccountInfosInnerPunishDetailInner[] $punishDetail
     * @return self
     */
    public function setPunishDetail(?array $punishDetail): self
    {
        $this->punishDetail = $punishDetail;
        return $this;
    }

    /**
     * @return string
     */
    public function getReason(): ?string
    {
        return $this->reason;
    }

    /**
     * @param string $reason
     * @return self
     */
    public function setReason(?string $reason): self
    {
        $this->reason = $reason;
        return $this;
    }

    /**
     * @return int
     */
    public function getRole(): ?int
    {
        return $this->role;
    }

    /**
     * @param int $role
     * @return self
     */
    public function setRole(?int $role): self
    {
        $this->role = $role;
        return $this;
    }

    /**
     * @return int
     */
    public function getStatus(): ?int
    {
        return $this->status;
    }

    /**
     * @param int $status
     * @return self
     */
    public function setStatus(?int $status): self
    {
        $this->status = $status;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->appKey !== null) {
            $result['app_key'] = $this->appKey;
        }
        if ($this->createTime !== null) {
            $result['create_time'] = $this->createTime;
        }
        if ($this->email !== null) {
            $result['email'] = $this->email;
        }
        if ($this->id !== null) {
            $result['id'] = $this->id;
        }
        if ($this->name !== null) {
            $result['name'] = $this->name;
        }
        if ($this->punishDetail !== null) {
            $result['punish_detail'] = $this->punishDetail;
        }
        if ($this->reason !== null) {
            $result['reason'] = $this->reason;
        }
        if ($this->role !== null) {
            $result['role'] = $this->role;
        }
        if ($this->status !== null) {
            $result['status'] = $this->status;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['app_key'] ?? null) !== null) {
            $obj->appKey = (int) $v;
        }
        if (($v = $data['create_time'] ?? null) !== null) {
            $obj->createTime = (string) $v;
        }
        if (($v = $data['email'] ?? null) !== null) {
            $obj->email = (string) $v;
        }
        if (($v = $data['id'] ?? null) !== null) {
            $obj->id = (int) $v;
        }
        if (($v = $data['name'] ?? null) !== null) {
            $obj->name = (string) $v;
        }
        if (($v = $data['punish_detail'] ?? null) !== null && is_array($v)) {
            $obj->punishDetail = array_map(fn ($vv) => \Oceanengine\Models\AdvertiserAdvInfoListV2ResponseDataAccountInfosInnerPunishDetailInner::fromArray($vv), $v);
        }
        if (($v = $data['reason'] ?? null) !== null) {
            $obj->reason = (string) $v;
        }
        if (($v = $data['role'] ?? null) !== null) {
            $obj->role = (int) $v;
        }
        if (($v = $data['status'] ?? null) !== null) {
            $obj->status = (int) $v;
        }
        return $obj;
    }
}
