<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class StarOrderPicGetV2ResponseData implements \JsonSerializable
{
    /**
     * 任务图文信息
     * @var \Oceanengine\Models\StarOrderPicGetV2ResponseDataOrderPicListInner[]
     */
    protected ?array $orderPicList = null;

    /**
     * 任务图文信息
     * @return \Oceanengine\Models\StarOrderPicGetV2ResponseDataOrderPicListInner[]
     */
    public function getOrderPicList(): ?array
    {
        return $this->orderPicList;
    }

    /**
     * 任务图文信息
     * @param \Oceanengine\Models\StarOrderPicGetV2ResponseDataOrderPicListInner[] $orderPicList
     * @return self
     */
    public function setOrderPicList(?array $orderPicList): self
    {
        $this->orderPicList = $orderPicList;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->orderPicList !== null) {
            $result['order_pic_list'] = $this->orderPicList;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['order_pic_list'] ?? null) !== null && is_array($v)) {
            $obj->orderPicList = array_map(fn ($vv) => \Oceanengine\Models\StarOrderPicGetV2ResponseDataOrderPicListInner::fromArray($vv), $v);
        }
        return $obj;
    }
}
