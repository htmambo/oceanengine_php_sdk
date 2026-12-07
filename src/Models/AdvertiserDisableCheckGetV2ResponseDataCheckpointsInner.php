<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class AdvertiserDisableCheckGetV2ResponseDataCheckpointsInner implements \JsonSerializable
{
    /**
     * @var \Oceanengine\Models\AdvertiserDisableCheckGetV2DataCheckpointsCheckpoint
     */
    protected ?string $checkpoint = null;

    /**
     * 检查项的详细信息
     * @var array<string,string>
     */
    protected ?array $detail = null;

    /**
     * true：通过检查点；false：未通过检查点
     * @var bool
     */
    protected ?bool $success = null;

    /**
     * @return \Oceanengine\Models\AdvertiserDisableCheckGetV2DataCheckpointsCheckpoint
     */
    public function getCheckpoint(): ?string
    {
        return $this->checkpoint;
    }

    /**
     * @param \Oceanengine\Models\AdvertiserDisableCheckGetV2DataCheckpointsCheckpoint $checkpoint
     * @return self
     */
    public function setCheckpoint(?string $checkpoint): self
    {
        $this->checkpoint = $checkpoint;
        return $this;
    }

    /**
     * 检查项的详细信息
     * @return array<string,string>
     */
    public function getDetail(): ?array
    {
        return $this->detail;
    }

    /**
     * 检查项的详细信息
     * @param array<string,string> $detail
     * @return self
     */
    public function setDetail(?array $detail): self
    {
        $this->detail = $detail;
        return $this;
    }

    /**
     * true：通过检查点；false：未通过检查点
     * @return bool
     */
    public function getSuccess(): ?bool
    {
        return $this->success;
    }

    /**
     * true：通过检查点；false：未通过检查点
     * @param bool $success
     * @return self
     */
    public function setSuccess(?bool $success): self
    {
        $this->success = $success;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->checkpoint !== null) {
            $result['checkpoint'] = $this->checkpoint;
        }
        if ($this->detail !== null) {
            $result['detail'] = $this->detail;
        }
        if ($this->success !== null) {
            $result['success'] = $this->success;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['checkpoint'] ?? null) !== null) {
            $obj->checkpoint = (string) $v;
        }
        if (($v = $data['detail'] ?? null) !== null && is_array($v)) {
            $obj->detail = $v;
        }
        if (($v = $data['success'] ?? null) !== null) {
            $obj->success = (bool) $v;
        }
        return $obj;
    }
}
