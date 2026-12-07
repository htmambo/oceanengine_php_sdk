<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class LocalCarouselUpdateV30ResponseDataCarousel implements \JsonSerializable
{
    /**
     * @var \Oceanengine\Models\LocalCarouselUpdateV30ResponseDataCarouselAudio
     */
    protected ?\Oceanengine\Models\LocalCarouselUpdateV30ResponseDataCarouselAudio $audio = null;

    /**
     * 图文ID
     * @var int
     */
    protected ?int $carouselId = null;

    /**
     * 图文标题
     * @var string
     */
    protected ?string $fileName = null;

    /**
     * 图文内图片信息
     * @var \Oceanengine\Models\LocalCarouselUpdateV30ResponseDataCarouselImagesInner[]
     */
    protected ?array $images = null;

    /**
     * 图文URI
     * @var string
     */
    protected ?string $uri = null;

    /**
     * @return \Oceanengine\Models\LocalCarouselUpdateV30ResponseDataCarouselAudio
     */
    public function getAudio(): ?\Oceanengine\Models\LocalCarouselUpdateV30ResponseDataCarouselAudio
    {
        return $this->audio;
    }

    /**
     * @param \Oceanengine\Models\LocalCarouselUpdateV30ResponseDataCarouselAudio $audio
     * @return self
     */
    public function setAudio(?\Oceanengine\Models\LocalCarouselUpdateV30ResponseDataCarouselAudio $audio): self
    {
        $this->audio = $audio;
        return $this;
    }

    /**
     * 图文ID
     * @return int
     */
    public function getCarouselId(): ?int
    {
        return $this->carouselId;
    }

    /**
     * 图文ID
     * @param int $carouselId
     * @return self
     */
    public function setCarouselId(?int $carouselId): self
    {
        $this->carouselId = $carouselId;
        return $this;
    }

    /**
     * 图文标题
     * @return string
     */
    public function getFileName(): ?string
    {
        return $this->fileName;
    }

    /**
     * 图文标题
     * @param string $fileName
     * @return self
     */
    public function setFileName(?string $fileName): self
    {
        $this->fileName = $fileName;
        return $this;
    }

    /**
     * 图文内图片信息
     * @return \Oceanengine\Models\LocalCarouselUpdateV30ResponseDataCarouselImagesInner[]
     */
    public function getImages(): ?array
    {
        return $this->images;
    }

    /**
     * 图文内图片信息
     * @param \Oceanengine\Models\LocalCarouselUpdateV30ResponseDataCarouselImagesInner[] $images
     * @return self
     */
    public function setImages(?array $images): self
    {
        $this->images = $images;
        return $this;
    }

    /**
     * 图文URI
     * @return string
     */
    public function getUri(): ?string
    {
        return $this->uri;
    }

    /**
     * 图文URI
     * @param string $uri
     * @return self
     */
    public function setUri(?string $uri): self
    {
        $this->uri = $uri;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->audio !== null) {
            $result['audio'] = $this->audio;
        }
        if ($this->carouselId !== null) {
            $result['carousel_id'] = $this->carouselId;
        }
        if ($this->fileName !== null) {
            $result['file_name'] = $this->fileName;
        }
        if ($this->images !== null) {
            $result['images'] = $this->images;
        }
        if ($this->uri !== null) {
            $result['uri'] = $this->uri;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['audio'] ?? null) !== null && is_array($v)) {
            $obj->audio = \Oceanengine\Models\LocalCarouselUpdateV30ResponseDataCarouselAudio::fromArray($v);
        }
        if (($v = $data['carousel_id'] ?? null) !== null) {
            $obj->carouselId = (int) $v;
        }
        if (($v = $data['file_name'] ?? null) !== null) {
            $obj->fileName = (string) $v;
        }
        if (($v = $data['images'] ?? null) !== null && is_array($v)) {
            $obj->images = array_map(fn ($vv) => \Oceanengine\Models\LocalCarouselUpdateV30ResponseDataCarouselImagesInner::fromArray($vv), $v);
        }
        if (($v = $data['uri'] ?? null) !== null) {
            $obj->uri = (string) $v;
        }
        return $obj;
    }
}
