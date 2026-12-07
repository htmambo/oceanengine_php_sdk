<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class LocalCarouselUpdateV30ResponseDataCarouselImagesInner implements \JsonSerializable
{
    /**
     * 图片高度
     * @var int
     */
    protected ?int $height = null;

    /**
     * 图片ID
     * @var int
     */
    protected ?int $imageId = null;

    /**
     * 图片比例
     * @var float
     */
    protected ?float $ratio = null;

    /**
     * 图片URL
     * @var string
     */
    protected ?string $url = null;

    /**
     * 图片宽度
     * @var int
     */
    protected ?int $width = null;

    /**
     * 图片高度
     * @return int
     */
    public function getHeight(): ?int
    {
        return $this->height;
    }

    /**
     * 图片高度
     * @param int $height
     * @return self
     */
    public function setHeight(?int $height): self
    {
        $this->height = $height;
        return $this;
    }

    /**
     * 图片ID
     * @return int
     */
    public function getImageId(): ?int
    {
        return $this->imageId;
    }

    /**
     * 图片ID
     * @param int $imageId
     * @return self
     */
    public function setImageId(?int $imageId): self
    {
        $this->imageId = $imageId;
        return $this;
    }

    /**
     * 图片比例
     * @return float
     */
    public function getRatio(): ?float
    {
        return $this->ratio;
    }

    /**
     * 图片比例
     * @param float $ratio
     * @return self
     */
    public function setRatio(?float $ratio): self
    {
        $this->ratio = $ratio;
        return $this;
    }

    /**
     * 图片URL
     * @return string
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }

    /**
     * 图片URL
     * @param string $url
     * @return self
     */
    public function setUrl(?string $url): self
    {
        $this->url = $url;
        return $this;
    }

    /**
     * 图片宽度
     * @return int
     */
    public function getWidth(): ?int
    {
        return $this->width;
    }

    /**
     * 图片宽度
     * @param int $width
     * @return self
     */
    public function setWidth(?int $width): self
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
        if ($this->height !== null) {
            $result['height'] = $this->height;
        }
        if ($this->imageId !== null) {
            $result['image_id'] = $this->imageId;
        }
        if ($this->ratio !== null) {
            $result['ratio'] = $this->ratio;
        }
        if ($this->url !== null) {
            $result['url'] = $this->url;
        }
        if ($this->width !== null) {
            $result['width'] = $this->width;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['height'] ?? null) !== null) {
            $obj->height = (int) $v;
        }
        if (($v = $data['image_id'] ?? null) !== null) {
            $obj->imageId = (int) $v;
        }
        if (($v = $data['ratio'] ?? null) !== null) {
            $obj->ratio = (float) $v;
        }
        if (($v = $data['url'] ?? null) !== null) {
            $obj->url = (string) $v;
        }
        if (($v = $data['width'] ?? null) !== null) {
            $obj->width = (int) $v;
        }
        return $obj;
    }
}
