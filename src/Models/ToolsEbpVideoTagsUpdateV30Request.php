<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class ToolsEbpVideoTagsUpdateV30Request implements \JsonSerializable
{
    /**
     * @var int
     */
    protected ?int $accountId = null;

    /**
     * 账户类型，当前仅支持 EBP，默认 EBP
     * @var string
     */
    protected ?string $accountType = null;

    /**
     * @var \Oceanengine\Models\ToolsEbpVideoTagsUpdateV30Action
     */
    protected ?string $action = null;

    /**
     * 自定义标签
     * @var string[]
     */
    protected ?array $customTagNames = null;

    /**
     * 视频素材 material_id 列表
     * @var int[]
     */
    protected ?array $materialIds = null;

    /**
     * 系统标签
     * @var \Oceanengine\Models\ToolsEbpVideoTagsUpdateV30SystemTagNames[]
     */
    protected ?array $systemTagNames = null;

    /**
     * @return int
     */
    public function getAccountId(): ?int
    {
        return $this->accountId;
    }

    /**
     * @param int $accountId
     * @return self
     */
    public function setAccountId(?int $accountId): self
    {
        $this->accountId = $accountId;
        return $this;
    }

    /**
     * 账户类型，当前仅支持 EBP，默认 EBP
     * @return string
     */
    public function getAccountType(): ?string
    {
        return $this->accountType;
    }

    /**
     * 账户类型，当前仅支持 EBP，默认 EBP
     * @param string $accountType
     * @return self
     */
    public function setAccountType(?string $accountType): self
    {
        $this->accountType = $accountType;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\ToolsEbpVideoTagsUpdateV30Action
     */
    public function getAction(): ?string
    {
        return $this->action;
    }

    /**
     * @param \Oceanengine\Models\ToolsEbpVideoTagsUpdateV30Action $action
     * @return self
     */
    public function setAction(?string $action): self
    {
        $this->action = $action;
        return $this;
    }

    /**
     * 自定义标签
     * @return string[]
     */
    public function getCustomTagNames(): ?array
    {
        return $this->customTagNames;
    }

    /**
     * 自定义标签
     * @param string[] $customTagNames
     * @return self
     */
    public function setCustomTagNames(?array $customTagNames): self
    {
        $this->customTagNames = $customTagNames;
        return $this;
    }

    /**
     * 视频素材 material_id 列表
     * @return int[]
     */
    public function getMaterialIds(): ?array
    {
        return $this->materialIds;
    }

    /**
     * 视频素材 material_id 列表
     * @param int[] $materialIds
     * @return self
     */
    public function setMaterialIds(?array $materialIds): self
    {
        $this->materialIds = $materialIds;
        return $this;
    }

    /**
     * 系统标签
     * @return \Oceanengine\Models\ToolsEbpVideoTagsUpdateV30SystemTagNames[]
     */
    public function getSystemTagNames(): ?array
    {
        return $this->systemTagNames;
    }

    /**
     * 系统标签
     * @param \Oceanengine\Models\ToolsEbpVideoTagsUpdateV30SystemTagNames[] $systemTagNames
     * @return self
     */
    public function setSystemTagNames(?array $systemTagNames): self
    {
        $this->systemTagNames = $systemTagNames;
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
        if ($this->action !== null) {
            $result['action'] = $this->action;
        }
        if ($this->customTagNames !== null) {
            $result['custom_tag_names'] = $this->customTagNames;
        }
        if ($this->materialIds !== null) {
            $result['material_ids'] = $this->materialIds;
        }
        if ($this->systemTagNames !== null) {
            $result['system_tag_names'] = $this->systemTagNames;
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
        if (($v = $data['action'] ?? null) !== null) {
            $obj->action = (string) $v;
        }
        if (($v = $data['custom_tag_names'] ?? null) !== null && is_array($v)) {
            $obj->customTagNames = $v;
        }
        if (($v = $data['material_ids'] ?? null) !== null && is_array($v)) {
            $obj->materialIds = $v;
        }
        if (($v = $data['system_tag_names'] ?? null) !== null && is_array($v)) {
            $obj->systemTagNames = $v;
        }
        return $obj;
    }
}
