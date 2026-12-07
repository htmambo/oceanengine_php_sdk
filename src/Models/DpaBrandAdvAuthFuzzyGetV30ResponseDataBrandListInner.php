<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class DpaBrandAdvAuthFuzzyGetV30ResponseDataBrandListInner implements \JsonSerializable
{
    /**
     * 电商原始品牌 ID；包含多个电商品牌时返回首个非空 ID，无匹配电商品牌时为空
     * @var int
     */
    protected ?int $anyEcommerceBrandId = null;

    /**
     * @var \Oceanengine\Models\DpaBrandAdvAuthFuzzyGetV30DataBrandListAvailableStatus
     */
    protected ?string $availableStatus = null;

    /**
     * 归一化品牌的数据来源汇总列表；按来源筛选后，仍返回该品牌的来源汇总
     * @var string[]
     */
    protected ?array $mergeBrandDataSourceList = null;

    /**
     * 归一化品牌id
     * @var int
     */
    protected ?int $mergeBrandId = null;

    /**
     * 归一化品牌 Logo 地址
     * @var string
     */
    protected ?string $mergeBrandLogoUrl = null;

    /**
     * 归一化品牌名称
     * @var string
     */
    protected ?string $mergeBrandName = null;

    /**
     * 归一化品牌中文名称
     * @var string
     */
    protected ?string $mergeBrandNameCn = null;

    /**
     * 归一化品牌英文名称
     * @var string
     */
    protected ?string $mergeBrandNameEn = null;

    /**
     * 归一化品牌包含的品牌类型列表
     * @var string[]
     */
    protected ?array $mergeBrandTypeList = null;

    /**
     * @var \Oceanengine\Models\DpaBrandAdvAuthFuzzyGetV30ResponseDataBrandListInnerYuntuBrandDetail
     */
    protected ?\Oceanengine\Models\DpaBrandAdvAuthFuzzyGetV30ResponseDataBrandListInnerYuntuBrandDetail $yuntuBrandDetail = null;

    /**
     * 电商原始品牌 ID；包含多个电商品牌时返回首个非空 ID，无匹配电商品牌时为空
     * @return int
     */
    public function getAnyEcommerceBrandId(): ?int
    {
        return $this->anyEcommerceBrandId;
    }

    /**
     * 电商原始品牌 ID；包含多个电商品牌时返回首个非空 ID，无匹配电商品牌时为空
     * @param int $anyEcommerceBrandId
     * @return self
     */
    public function setAnyEcommerceBrandId(?int $anyEcommerceBrandId): self
    {
        $this->anyEcommerceBrandId = $anyEcommerceBrandId;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\DpaBrandAdvAuthFuzzyGetV30DataBrandListAvailableStatus
     */
    public function getAvailableStatus(): ?string
    {
        return $this->availableStatus;
    }

    /**
     * @param \Oceanengine\Models\DpaBrandAdvAuthFuzzyGetV30DataBrandListAvailableStatus $availableStatus
     * @return self
     */
    public function setAvailableStatus(?string $availableStatus): self
    {
        $this->availableStatus = $availableStatus;
        return $this;
    }

    /**
     * 归一化品牌的数据来源汇总列表；按来源筛选后，仍返回该品牌的来源汇总
     * @return string[]
     */
    public function getMergeBrandDataSourceList(): ?array
    {
        return $this->mergeBrandDataSourceList;
    }

    /**
     * 归一化品牌的数据来源汇总列表；按来源筛选后，仍返回该品牌的来源汇总
     * @param string[] $mergeBrandDataSourceList
     * @return self
     */
    public function setMergeBrandDataSourceList(?array $mergeBrandDataSourceList): self
    {
        $this->mergeBrandDataSourceList = $mergeBrandDataSourceList;
        return $this;
    }

    /**
     * 归一化品牌id
     * @return int
     */
    public function getMergeBrandId(): ?int
    {
        return $this->mergeBrandId;
    }

    /**
     * 归一化品牌id
     * @param int $mergeBrandId
     * @return self
     */
    public function setMergeBrandId(?int $mergeBrandId): self
    {
        $this->mergeBrandId = $mergeBrandId;
        return $this;
    }

    /**
     * 归一化品牌 Logo 地址
     * @return string
     */
    public function getMergeBrandLogoUrl(): ?string
    {
        return $this->mergeBrandLogoUrl;
    }

    /**
     * 归一化品牌 Logo 地址
     * @param string $mergeBrandLogoUrl
     * @return self
     */
    public function setMergeBrandLogoUrl(?string $mergeBrandLogoUrl): self
    {
        $this->mergeBrandLogoUrl = $mergeBrandLogoUrl;
        return $this;
    }

    /**
     * 归一化品牌名称
     * @return string
     */
    public function getMergeBrandName(): ?string
    {
        return $this->mergeBrandName;
    }

    /**
     * 归一化品牌名称
     * @param string $mergeBrandName
     * @return self
     */
    public function setMergeBrandName(?string $mergeBrandName): self
    {
        $this->mergeBrandName = $mergeBrandName;
        return $this;
    }

    /**
     * 归一化品牌中文名称
     * @return string
     */
    public function getMergeBrandNameCn(): ?string
    {
        return $this->mergeBrandNameCn;
    }

    /**
     * 归一化品牌中文名称
     * @param string $mergeBrandNameCn
     * @return self
     */
    public function setMergeBrandNameCn(?string $mergeBrandNameCn): self
    {
        $this->mergeBrandNameCn = $mergeBrandNameCn;
        return $this;
    }

    /**
     * 归一化品牌英文名称
     * @return string
     */
    public function getMergeBrandNameEn(): ?string
    {
        return $this->mergeBrandNameEn;
    }

    /**
     * 归一化品牌英文名称
     * @param string $mergeBrandNameEn
     * @return self
     */
    public function setMergeBrandNameEn(?string $mergeBrandNameEn): self
    {
        $this->mergeBrandNameEn = $mergeBrandNameEn;
        return $this;
    }

    /**
     * 归一化品牌包含的品牌类型列表
     * @return string[]
     */
    public function getMergeBrandTypeList(): ?array
    {
        return $this->mergeBrandTypeList;
    }

    /**
     * 归一化品牌包含的品牌类型列表
     * @param string[] $mergeBrandTypeList
     * @return self
     */
    public function setMergeBrandTypeList(?array $mergeBrandTypeList): self
    {
        $this->mergeBrandTypeList = $mergeBrandTypeList;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\DpaBrandAdvAuthFuzzyGetV30ResponseDataBrandListInnerYuntuBrandDetail
     */
    public function getYuntuBrandDetail(): ?\Oceanengine\Models\DpaBrandAdvAuthFuzzyGetV30ResponseDataBrandListInnerYuntuBrandDetail
    {
        return $this->yuntuBrandDetail;
    }

    /**
     * @param \Oceanengine\Models\DpaBrandAdvAuthFuzzyGetV30ResponseDataBrandListInnerYuntuBrandDetail $yuntuBrandDetail
     * @return self
     */
    public function setYuntuBrandDetail(?\Oceanengine\Models\DpaBrandAdvAuthFuzzyGetV30ResponseDataBrandListInnerYuntuBrandDetail $yuntuBrandDetail): self
    {
        $this->yuntuBrandDetail = $yuntuBrandDetail;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->anyEcommerceBrandId !== null) {
            $result['any_ecommerce_brand_id'] = $this->anyEcommerceBrandId;
        }
        if ($this->availableStatus !== null) {
            $result['available_status'] = $this->availableStatus;
        }
        if ($this->mergeBrandDataSourceList !== null) {
            $result['merge_brand_data_source_list'] = $this->mergeBrandDataSourceList;
        }
        if ($this->mergeBrandId !== null) {
            $result['merge_brand_id'] = $this->mergeBrandId;
        }
        if ($this->mergeBrandLogoUrl !== null) {
            $result['merge_brand_logo_url'] = $this->mergeBrandLogoUrl;
        }
        if ($this->mergeBrandName !== null) {
            $result['merge_brand_name'] = $this->mergeBrandName;
        }
        if ($this->mergeBrandNameCn !== null) {
            $result['merge_brand_name_cn'] = $this->mergeBrandNameCn;
        }
        if ($this->mergeBrandNameEn !== null) {
            $result['merge_brand_name_en'] = $this->mergeBrandNameEn;
        }
        if ($this->mergeBrandTypeList !== null) {
            $result['merge_brand_type_list'] = $this->mergeBrandTypeList;
        }
        if ($this->yuntuBrandDetail !== null) {
            $result['yuntu_brand_detail'] = $this->yuntuBrandDetail;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['any_ecommerce_brand_id'] ?? null) !== null) {
            $obj->anyEcommerceBrandId = (int) $v;
        }
        if (($v = $data['available_status'] ?? null) !== null) {
            $obj->availableStatus = (string) $v;
        }
        if (($v = $data['merge_brand_data_source_list'] ?? null) !== null && is_array($v)) {
            $obj->mergeBrandDataSourceList = $v;
        }
        if (($v = $data['merge_brand_id'] ?? null) !== null) {
            $obj->mergeBrandId = (int) $v;
        }
        if (($v = $data['merge_brand_logo_url'] ?? null) !== null) {
            $obj->mergeBrandLogoUrl = (string) $v;
        }
        if (($v = $data['merge_brand_name'] ?? null) !== null) {
            $obj->mergeBrandName = (string) $v;
        }
        if (($v = $data['merge_brand_name_cn'] ?? null) !== null) {
            $obj->mergeBrandNameCn = (string) $v;
        }
        if (($v = $data['merge_brand_name_en'] ?? null) !== null) {
            $obj->mergeBrandNameEn = (string) $v;
        }
        if (($v = $data['merge_brand_type_list'] ?? null) !== null && is_array($v)) {
            $obj->mergeBrandTypeList = $v;
        }
        if (($v = $data['yuntu_brand_detail'] ?? null) !== null && is_array($v)) {
            $obj->yuntuBrandDetail = \Oceanengine\Models\DpaBrandAdvAuthFuzzyGetV30ResponseDataBrandListInnerYuntuBrandDetail::fromArray($v);
        }
        return $obj;
    }
}
