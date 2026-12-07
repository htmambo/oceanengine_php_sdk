<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class ToolsEbpAiInteractiveUploadV30Request implements \JsonSerializable
{
    /**
     * 账户id
     * @var int
     */
    protected ?int $accountId = null;

    /**
     * 账户类型， 默认仅允许填写EBP
     * @var string
     */
    protected ?string $accountType = null;

    /**
     * 素材名称
     * @var string
     */
    protected ?string $materialName = null;

    /**
     * 素材类型：当前默认仅支持basic，后续会新增组合素材等玩法
     * @var string
     */
    protected ?string $materialType = null;

    /**
     * 作品id，唯一标识
     * @var string
     */
    protected ?string $workId = null;

    /**
     * 账户id
     * @return int
     */
    public function getAccountId(): ?int
    {
        return $this->accountId;
    }

    /**
     * 账户id
     * @param int $accountId
     * @return self
     */
    public function setAccountId(?int $accountId): self
    {
        $this->accountId = $accountId;
        return $this;
    }

    /**
     * 账户类型， 默认仅允许填写EBP
     * @return string
     */
    public function getAccountType(): ?string
    {
        return $this->accountType;
    }

    /**
     * 账户类型， 默认仅允许填写EBP
     * @param string $accountType
     * @return self
     */
    public function setAccountType(?string $accountType): self
    {
        $this->accountType = $accountType;
        return $this;
    }

    /**
     * 素材名称
     * @return string
     */
    public function getMaterialName(): ?string
    {
        return $this->materialName;
    }

    /**
     * 素材名称
     * @param string $materialName
     * @return self
     */
    public function setMaterialName(?string $materialName): self
    {
        $this->materialName = $materialName;
        return $this;
    }

    /**
     * 素材类型：当前默认仅支持basic，后续会新增组合素材等玩法
     * @return string
     */
    public function getMaterialType(): ?string
    {
        return $this->materialType;
    }

    /**
     * 素材类型：当前默认仅支持basic，后续会新增组合素材等玩法
     * @param string $materialType
     * @return self
     */
    public function setMaterialType(?string $materialType): self
    {
        $this->materialType = $materialType;
        return $this;
    }

    /**
     * 作品id，唯一标识
     * @return string
     */
    public function getWorkId(): ?string
    {
        return $this->workId;
    }

    /**
     * 作品id，唯一标识
     * @param string $workId
     * @return self
     */
    public function setWorkId(?string $workId): self
    {
        $this->workId = $workId;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->accountId !== null) {
            $result['account_id'] = $this->accountId;
        }
        if ($this->accountType !== null) {
            $result['account_type'] = $this->accountType;
        }
        if ($this->materialName !== null) {
            $result['material_name'] = $this->materialName;
        }
        if ($this->materialType !== null) {
            $result['material_type'] = $this->materialType;
        }
        if ($this->workId !== null) {
            $result['work_id'] = $this->workId;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['account_id'] ?? null) !== null) {
            $obj->accountId = (int) $v;
        }
        if (($v = $data['account_type'] ?? null) !== null) {
            $obj->accountType = (string) $v;
        }
        if (($v = $data['material_name'] ?? null) !== null) {
            $obj->materialName = (string) $v;
        }
        if (($v = $data['material_type'] ?? null) !== null) {
            $obj->materialType = (string) $v;
        }
        if (($v = $data['work_id'] ?? null) !== null) {
            $obj->workId = (string) $v;
        }
        return $obj;
    }
}
