<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class StarOrderPicGetV2ResponseDataOrderPicListInnerPicListInner implements \JsonSerializable
{
    /**
     * 审核状态
     * @var int
     */
    protected ?int $auditStatus = null;

    /**
     * 资源创建时间，Unix 时间戳
     * @var int
     */
    protected ?int $createTime = null;

    /**
     * 详细审核信息
     * @var \Oceanengine\Models\StarOrderPicGetV2ResponseDataOrderPicListInnerPicListInnerDetailAuditInfoInner[]
     */
    protected ?array $detailAuditInfo = null;

    /**
     * 作品图片地址，按图片顺序返回
     * @var string[]
     */
    protected ?array $imageUrls = null;

    /**
     * 已发布作品ID
     * @var int
     */
    protected ?int $itemId = null;

    /**
     * 在线状态：1 公开，2 非公开
     * @var int
     */
    protected ?int $onlineStatus = null;

    /**
     * 图文资源ID
     * @var int
     */
    protected ?int $resourceId = null;

    /**
     * 资源状态
     * @var int
     */
    protected ?int $status = null;

    /**
     * 图文标题或文案
     * @var string
     */
    protected ?string $title = null;

    /**
     * 审核状态
     * @return int
     */
    public function getAuditStatus(): ?int
    {
        return $this->auditStatus;
    }

    /**
     * 审核状态
     * @param int $auditStatus
     * @return self
     */
    public function setAuditStatus(?int $auditStatus): self
    {
        $this->auditStatus = $auditStatus;
        return $this;
    }

    /**
     * 资源创建时间，Unix 时间戳
     * @return int
     */
    public function getCreateTime(): ?int
    {
        return $this->createTime;
    }

    /**
     * 资源创建时间，Unix 时间戳
     * @param int $createTime
     * @return self
     */
    public function setCreateTime(?int $createTime): self
    {
        $this->createTime = $createTime;
        return $this;
    }

    /**
     * 详细审核信息
     * @return \Oceanengine\Models\StarOrderPicGetV2ResponseDataOrderPicListInnerPicListInnerDetailAuditInfoInner[]
     */
    public function getDetailAuditInfo(): ?array
    {
        return $this->detailAuditInfo;
    }

    /**
     * 详细审核信息
     * @param \Oceanengine\Models\StarOrderPicGetV2ResponseDataOrderPicListInnerPicListInnerDetailAuditInfoInner[] $detailAuditInfo
     * @return self
     */
    public function setDetailAuditInfo(?array $detailAuditInfo): self
    {
        $this->detailAuditInfo = $detailAuditInfo;
        return $this;
    }

    /**
     * 作品图片地址，按图片顺序返回
     * @return string[]
     */
    public function getImageUrls(): ?array
    {
        return $this->imageUrls;
    }

    /**
     * 作品图片地址，按图片顺序返回
     * @param string[] $imageUrls
     * @return self
     */
    public function setImageUrls(?array $imageUrls): self
    {
        $this->imageUrls = $imageUrls;
        return $this;
    }

    /**
     * 已发布作品ID
     * @return int
     */
    public function getItemId(): ?int
    {
        return $this->itemId;
    }

    /**
     * 已发布作品ID
     * @param int $itemId
     * @return self
     */
    public function setItemId(?int $itemId): self
    {
        $this->itemId = $itemId;
        return $this;
    }

    /**
     * 在线状态：1 公开，2 非公开
     * @return int
     */
    public function getOnlineStatus(): ?int
    {
        return $this->onlineStatus;
    }

    /**
     * 在线状态：1 公开，2 非公开
     * @param int $onlineStatus
     * @return self
     */
    public function setOnlineStatus(?int $onlineStatus): self
    {
        $this->onlineStatus = $onlineStatus;
        return $this;
    }

    /**
     * 图文资源ID
     * @return int
     */
    public function getResourceId(): ?int
    {
        return $this->resourceId;
    }

    /**
     * 图文资源ID
     * @param int $resourceId
     * @return self
     */
    public function setResourceId(?int $resourceId): self
    {
        $this->resourceId = $resourceId;
        return $this;
    }

    /**
     * 资源状态
     * @return int
     */
    public function getStatus(): ?int
    {
        return $this->status;
    }

    /**
     * 资源状态
     * @param int $status
     * @return self
     */
    public function setStatus(?int $status): self
    {
        $this->status = $status;
        return $this;
    }

    /**
     * 图文标题或文案
     * @return string
     */
    public function getTitle(): ?string
    {
        return $this->title;
    }

    /**
     * 图文标题或文案
     * @param string $title
     * @return self
     */
    public function setTitle(?string $title): self
    {
        $this->title = $title;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->auditStatus !== null) {
            $result['audit_status'] = $this->auditStatus;
        }
        if ($this->createTime !== null) {
            $result['create_time'] = $this->createTime;
        }
        if ($this->detailAuditInfo !== null) {
            $result['detail_audit_info'] = $this->detailAuditInfo;
        }
        if ($this->imageUrls !== null) {
            $result['image_urls'] = $this->imageUrls;
        }
        if ($this->itemId !== null) {
            $result['item_id'] = $this->itemId;
        }
        if ($this->onlineStatus !== null) {
            $result['online_status'] = $this->onlineStatus;
        }
        if ($this->resourceId !== null) {
            $result['resource_id'] = $this->resourceId;
        }
        if ($this->status !== null) {
            $result['status'] = $this->status;
        }
        if ($this->title !== null) {
            $result['title'] = $this->title;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['audit_status'] ?? null) !== null) {
            $obj->auditStatus = (int) $v;
        }
        if (($v = $data['create_time'] ?? null) !== null) {
            $obj->createTime = (int) $v;
        }
        if (($v = $data['detail_audit_info'] ?? null) !== null && is_array($v)) {
            $obj->detailAuditInfo = array_map(fn ($vv) => \Oceanengine\Models\StarOrderPicGetV2ResponseDataOrderPicListInnerPicListInnerDetailAuditInfoInner::fromArray($vv), $v);
        }
        if (($v = $data['image_urls'] ?? null) !== null && is_array($v)) {
            $obj->imageUrls = $v;
        }
        if (($v = $data['item_id'] ?? null) !== null) {
            $obj->itemId = (int) $v;
        }
        if (($v = $data['online_status'] ?? null) !== null) {
            $obj->onlineStatus = (int) $v;
        }
        if (($v = $data['resource_id'] ?? null) !== null) {
            $obj->resourceId = (int) $v;
        }
        if (($v = $data['status'] ?? null) !== null) {
            $obj->status = (int) $v;
        }
        if (($v = $data['title'] ?? null) !== null) {
            $obj->title = (string) $v;
        }
        return $obj;
    }
}
