<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class MaterialPackageGetV10ResponseData implements \JsonSerializable
{
    /**
     * @var array<string,string>
     */
    protected ?array $extra = null;

    /**
     * @var \Oceanengine\Models\MaterialPackageGetV10ResponseDataPackagesInner[]
     */
    protected ?array $packages = null;

    /**
     * @var string
     */
    protected ?string $resMsg = null;

    /**
     * @var bool
     */
    protected ?bool $success = null;

    /**
     * @return array<string,string>
     */
    public function getExtra(): ?array
    {
        return $this->extra;
    }

    /**
     * @param array<string,string> $extra
     * @return self
     */
    public function setExtra(?array $extra): self
    {
        $this->extra = $extra;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\MaterialPackageGetV10ResponseDataPackagesInner[]
     */
    public function getPackages(): ?array
    {
        return $this->packages;
    }

    /**
     * @param \Oceanengine\Models\MaterialPackageGetV10ResponseDataPackagesInner[] $packages
     * @return self
     */
    public function setPackages(?array $packages): self
    {
        $this->packages = $packages;
        return $this;
    }

    /**
     * @return string
     */
    public function getResMsg(): ?string
    {
        return $this->resMsg;
    }

    /**
     * @param string $resMsg
     * @return self
     */
    public function setResMsg(?string $resMsg): self
    {
        $this->resMsg = $resMsg;
        return $this;
    }

    /**
     * @return bool
     */
    public function getSuccess(): ?bool
    {
        return $this->success;
    }

    /**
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
        if ($this->extra !== null) {
            $result['extra'] = $this->extra;
        }
        if ($this->packages !== null) {
            $result['packages'] = $this->packages;
        }
        if ($this->resMsg !== null) {
            $result['res_msg'] = $this->resMsg;
        }
        if ($this->success !== null) {
            $result['success'] = $this->success;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['extra'] ?? null) !== null && is_array($v)) {
            $obj->extra = $v;
        }
        if (($v = $data['packages'] ?? null) !== null && is_array($v)) {
            $obj->packages = array_map(fn ($vv) => \Oceanengine\Models\MaterialPackageGetV10ResponseDataPackagesInner::fromArray($vv), $v);
        }
        if (($v = $data['res_msg'] ?? null) !== null) {
            $obj->resMsg = (string) $v;
        }
        if (($v = $data['success'] ?? null) !== null) {
            $obj->success = (bool) $v;
        }
        return $obj;
    }
}
