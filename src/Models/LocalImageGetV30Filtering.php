<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class LocalImageGetV30Filtering implements \JsonSerializable
{
    /**
     * 上传时间结束日期，格式yyyy-mm-dd
     * @var string
     */
    protected ?string $endTime = null;

    /**
     * 图片高度
     * @var float
     */
    protected ?float $height = null;

    /**
     * 图片ID列表，与material_ids、signatures三选一，最多100个
     * @var string[]
     */
    protected ?array $imageIds = null;

    /**
     * 素材ID列表，与image_ids、signatures三选一，最多100个
     * @var int[]
     */
    protected ?array $materialIds = null;

    /**
     * 图片宽高比列表，按0.05精度浮动匹配
     * @var float[]
     */
    protected ?array $ratio = null;

    /**
     * 图片MD5列表，与image_ids、material_ids三选一，最多100个
     * @var string[]
     */
    protected ?array $signatures = null;

    /**
     * 上传时间起始日期，格式yyyy-mm-dd
     * @var string
     */
    protected ?string $startTime = null;

    /**
     * 图片宽度
     * @var float
     */
    protected ?float $width = null;

    /**
     * 上传时间结束日期，格式yyyy-mm-dd
     * @return string
     */
    public function getEndTime(): ?string
    {
        return $this->endTime;
    }

    /**
     * 上传时间结束日期，格式yyyy-mm-dd
     * @param string $endTime
     * @return self
     */
    public function setEndTime(?string $endTime): self
    {
        $this->endTime = $endTime;
        return $this;
    }

    /**
     * 图片高度
     * @return float
     */
    public function getHeight(): ?float
    {
        return $this->height;
    }

    /**
     * 图片高度
     * @param float $height
     * @return self
     */
    public function setHeight(?float $height): self
    {
        $this->height = $height;
        return $this;
    }

    /**
     * 图片ID列表，与material_ids、signatures三选一，最多100个
     * @return string[]
     */
    public function getImageIds(): ?array
    {
        return $this->imageIds;
    }

    /**
     * 图片ID列表，与material_ids、signatures三选一，最多100个
     * @param string[] $imageIds
     * @return self
     */
    public function setImageIds(?array $imageIds): self
    {
        $this->imageIds = $imageIds;
        return $this;
    }

    /**
     * 素材ID列表，与image_ids、signatures三选一，最多100个
     * @return int[]
     */
    public function getMaterialIds(): ?array
    {
        return $this->materialIds;
    }

    /**
     * 素材ID列表，与image_ids、signatures三选一，最多100个
     * @param int[] $materialIds
     * @return self
     */
    public function setMaterialIds(?array $materialIds): self
    {
        $this->materialIds = $materialIds;
        return $this;
    }

    /**
     * 图片宽高比列表，按0.05精度浮动匹配
     * @return float[]
     */
    public function getRatio(): ?array
    {
        return $this->ratio;
    }

    /**
     * 图片宽高比列表，按0.05精度浮动匹配
     * @param float[] $ratio
     * @return self
     */
    public function setRatio(?array $ratio): self
    {
        $this->ratio = $ratio;
        return $this;
    }

    /**
     * 图片MD5列表，与image_ids、material_ids三选一，最多100个
     * @return string[]
     */
    public function getSignatures(): ?array
    {
        return $this->signatures;
    }

    /**
     * 图片MD5列表，与image_ids、material_ids三选一，最多100个
     * @param string[] $signatures
     * @return self
     */
    public function setSignatures(?array $signatures): self
    {
        $this->signatures = $signatures;
        return $this;
    }

    /**
     * 上传时间起始日期，格式yyyy-mm-dd
     * @return string
     */
    public function getStartTime(): ?string
    {
        return $this->startTime;
    }

    /**
     * 上传时间起始日期，格式yyyy-mm-dd
     * @param string $startTime
     * @return self
     */
    public function setStartTime(?string $startTime): self
    {
        $this->startTime = $startTime;
        return $this;
    }

    /**
     * 图片宽度
     * @return float
     */
    public function getWidth(): ?float
    {
        return $this->width;
    }

    /**
     * 图片宽度
     * @param float $width
     * @return self
     */
    public function setWidth(?float $width): self
    {
        $this->width = $width;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->endTime !== null) {
            $result['end_time'] = $this->endTime;
        }
        if ($this->height !== null) {
            $result['height'] = $this->height;
        }
        if ($this->imageIds !== null) {
            $result['image_ids'] = $this->imageIds;
        }
        if ($this->materialIds !== null) {
            $result['material_ids'] = $this->materialIds;
        }
        if ($this->ratio !== null) {
            $result['ratio'] = $this->ratio;
        }
        if ($this->signatures !== null) {
            $result['signatures'] = $this->signatures;
        }
        if ($this->startTime !== null) {
            $result['start_time'] = $this->startTime;
        }
        if ($this->width !== null) {
            $result['width'] = $this->width;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['end_time'] ?? null) !== null) {
            $obj->endTime = (string) $v;
        }
        if (($v = $data['height'] ?? null) !== null) {
            $obj->height = (float) $v;
        }
        if (($v = $data['image_ids'] ?? null) !== null && is_array($v)) {
            $obj->imageIds = $v;
        }
        if (($v = $data['material_ids'] ?? null) !== null && is_array($v)) {
            $obj->materialIds = $v;
        }
        if (($v = $data['ratio'] ?? null) !== null && is_array($v)) {
            $obj->ratio = $v;
        }
        if (($v = $data['signatures'] ?? null) !== null && is_array($v)) {
            $obj->signatures = $v;
        }
        if (($v = $data['start_time'] ?? null) !== null) {
            $obj->startTime = (string) $v;
        }
        if (($v = $data['width'] ?? null) !== null) {
            $obj->width = (float) $v;
        }
        return $obj;
    }
}
