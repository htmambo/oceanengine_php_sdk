<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class StarDemandCreateChallengeV2RequestDemandInfoChallengeRequirementContentRequirementsInner implements \JsonSerializable
{
    /**
     * 文本要求内容；提及类不传
     * @var string
     */
    protected ?string $content = null;

    /**
     * true 为硬性要求，false 为非硬性要求；每条必须显式设置
     * @var bool
     */
    protected ?bool $isRequired = null;

    /**
     * 要求分类，同一分类可有多条要求
     * @var int
     */
    protected ?int $label = null;

    /**
     * 提及类必填且大于 0；由 label 区分话题 ID 或抖音用户 UID
     * @var int
     */
    protected ?int $mentionId = null;

    /**
     * 文本要求内容；提及类不传
     * @return string
     */
    public function getContent(): ?string
    {
        return $this->content;
    }

    /**
     * 文本要求内容；提及类不传
     * @param string $content
     * @return self
     */
    public function setContent(?string $content): self
    {
        $this->content = $content;
        return $this;
    }

    /**
     * true 为硬性要求，false 为非硬性要求；每条必须显式设置
     * @return bool
     */
    public function getIsRequired(): ?bool
    {
        return $this->isRequired;
    }

    /**
     * true 为硬性要求，false 为非硬性要求；每条必须显式设置
     * @param bool $isRequired
     * @return self
     */
    public function setIsRequired(?bool $isRequired): self
    {
        $this->isRequired = $isRequired;
        return $this;
    }

    /**
     * 要求分类，同一分类可有多条要求
     * @return int
     */
    public function getLabel(): ?int
    {
        return $this->label;
    }

    /**
     * 要求分类，同一分类可有多条要求
     * @param int $label
     * @return self
     */
    public function setLabel(?int $label): self
    {
        $this->label = $label;
        return $this;
    }

    /**
     * 提及类必填且大于 0；由 label 区分话题 ID 或抖音用户 UID
     * @return int
     */
    public function getMentionId(): ?int
    {
        return $this->mentionId;
    }

    /**
     * 提及类必填且大于 0；由 label 区分话题 ID 或抖音用户 UID
     * @param int $mentionId
     * @return self
     */
    public function setMentionId(?int $mentionId): self
    {
        $this->mentionId = $mentionId;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->content !== null) {
            $result['content'] = $this->content;
        }
        if ($this->isRequired !== null) {
            $result['is_required'] = $this->isRequired;
        }
        if ($this->label !== null) {
            $result['label'] = $this->label;
        }
        if ($this->mentionId !== null) {
            $result['mention_id'] = $this->mentionId;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['content'] ?? null) !== null) {
            $obj->content = (string) $v;
        }
        if (($v = $data['is_required'] ?? null) !== null) {
            $obj->isRequired = (bool) $v;
        }
        if (($v = $data['label'] ?? null) !== null) {
            $obj->label = (int) $v;
        }
        if (($v = $data['mention_id'] ?? null) !== null) {
            $obj->mentionId = (int) $v;
        }
        return $obj;
    }
}
