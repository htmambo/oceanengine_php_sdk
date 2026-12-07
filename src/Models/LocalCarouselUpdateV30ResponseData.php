<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class LocalCarouselUpdateV30ResponseData implements \JsonSerializable
{
    /**
     * @var \Oceanengine\Models\LocalCarouselUpdateV30ResponseDataCarousel
     */
    protected ?\Oceanengine\Models\LocalCarouselUpdateV30ResponseDataCarousel $carousel = null;

    /**
     * @return \Oceanengine\Models\LocalCarouselUpdateV30ResponseDataCarousel
     */
    public function getCarousel(): ?\Oceanengine\Models\LocalCarouselUpdateV30ResponseDataCarousel
    {
        return $this->carousel;
    }

    /**
     * @param \Oceanengine\Models\LocalCarouselUpdateV30ResponseDataCarousel $carousel
     * @return self
     */
    public function setCarousel(?\Oceanengine\Models\LocalCarouselUpdateV30ResponseDataCarousel $carousel): self
    {
        $this->carousel = $carousel;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->carousel !== null) {
            $result['carousel'] = $this->carousel;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['carousel'] ?? null) !== null && is_array($v)) {
            $obj->carousel = \Oceanengine\Models\LocalCarouselUpdateV30ResponseDataCarousel::fromArray($v);
        }
        return $obj;
    }
}
