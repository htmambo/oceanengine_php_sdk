<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class StarOrderPicGetV2ResponseDataOrderPicListInner implements \JsonSerializable
{
    /**
     * 任务ID
     * @var int
     */
    protected ?int $orderId = null;

    /**
     * 图文作品列表
     * @var \Oceanengine\Models\StarOrderPicGetV2ResponseDataOrderPicListInnerPicListInner[]
     */
    protected ?array $picList = null;

    /**
     * 任务ID
     * @return int
     */
    public function getOrderId(): ?int
    {
        return $this->orderId;
    }

    /**
     * 任务ID
     * @param int $orderId
     * @return self
     */
    public function setOrderId(?int $orderId): self
    {
        $this->orderId = $orderId;
        return $this;
    }

    /**
     * 图文作品列表
     * @return \Oceanengine\Models\StarOrderPicGetV2ResponseDataOrderPicListInnerPicListInner[]
     */
    public function getPicList(): ?array
    {
        return $this->picList;
    }

    /**
     * 图文作品列表
     * @param \Oceanengine\Models\StarOrderPicGetV2ResponseDataOrderPicListInnerPicListInner[] $picList
     * @return self
     */
    public function setPicList(?array $picList): self
    {
        $this->picList = $picList;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->orderId !== null) {
            $result['order_id'] = $this->orderId;
        }
        if ($this->picList !== null) {
            $result['pic_list'] = $this->picList;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['order_id'] ?? null) !== null) {
            $obj->orderId = (int) $v;
        }
        if (($v = $data['pic_list'] ?? null) !== null && is_array($v)) {
            $obj->picList = array_map(fn ($vv) => \Oceanengine\Models\StarOrderPicGetV2ResponseDataOrderPicListInnerPicListInner::fromArray($vv), $v);
        }
        return $obj;
    }
}
