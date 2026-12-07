<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class MaterialPackageGetV10ResponseDataPackagesInner implements \JsonSerializable
{
    /**
     * @var string
     */
    protected ?string $generatedAt = null;

    /**
     * @var int[]
     */
    protected ?array $legoMidList = null;

    /**
     * material IDs encoded as strings
     * @var string
     */
    protected ?string $materialDetailsJson = null;

    /**
     * @var string
     */
    protected ?string $packageId = null;

    /**
     * @var string[]
     */
    protected ?array $tags = null;

    /**
     * @return string
     */
    public function getGeneratedAt(): ?string
    {
        return $this->generatedAt;
    }

    /**
     * @param string $generatedAt
     * @return self
     */
    public function setGeneratedAt(?string $generatedAt): self
    {
        $this->generatedAt = $generatedAt;
        return $this;
    }

    /**
     * @return int[]
     */
    public function getLegoMidList(): ?array
    {
        return $this->legoMidList;
    }

    /**
     * @param int[] $legoMidList
     * @return self
     */
    public function setLegoMidList(?array $legoMidList): self
    {
        $this->legoMidList = $legoMidList;
        return $this;
    }

    /**
     * material IDs encoded as strings
     * @return string
     */
    public function getMaterialDetailsJson(): ?string
    {
        return $this->materialDetailsJson;
    }

    /**
     * material IDs encoded as strings
     * @param string $materialDetailsJson
     * @return self
     */
    public function setMaterialDetailsJson(?string $materialDetailsJson): self
    {
        $this->materialDetailsJson = $materialDetailsJson;
        return $this;
    }

    /**
     * @return string
     */
    public function getPackageId(): ?string
    {
        return $this->packageId;
    }

    /**
     * @param string $packageId
     * @return self
     */
    public function setPackageId(?string $packageId): self
    {
        $this->packageId = $packageId;
        return $this;
    }

    /**
     * @return string[]
     */
    public function getTags(): ?array
    {
        return $this->tags;
    }

    /**
     * @param string[] $tags
     * @return self
     */
    public function setTags(?array $tags): self
    {
        $this->tags = $tags;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->generatedAt !== null) {
            $result['generated_at'] = $this->generatedAt;
        }
        if ($this->legoMidList !== null) {
            $result['lego_mid_list'] = $this->legoMidList;
        }
        if ($this->materialDetailsJson !== null) {
            $result['material_details_json'] = $this->materialDetailsJson;
        }
        if ($this->packageId !== null) {
            $result['package_id'] = $this->packageId;
        }
        if ($this->tags !== null) {
            $result['tags'] = $this->tags;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['generated_at'] ?? null) !== null) {
            $obj->generatedAt = (string) $v;
        }
        if (($v = $data['lego_mid_list'] ?? null) !== null && is_array($v)) {
            $obj->legoMidList = $v;
        }
        if (($v = $data['material_details_json'] ?? null) !== null) {
            $obj->materialDetailsJson = (string) $v;
        }
        if (($v = $data['package_id'] ?? null) !== null) {
            $obj->packageId = (string) $v;
        }
        if (($v = $data['tags'] ?? null) !== null && is_array($v)) {
            $obj->tags = $v;
        }
        return $obj;
    }
}
