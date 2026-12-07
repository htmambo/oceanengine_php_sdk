<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class AdvertiserAdvInfoListV2ResponseData implements \JsonSerializable
{
    /**
     * @var \Oceanengine\Models\AdvertiserAdvInfoListV2ResponseDataAccountInfosInner[]
     */
    protected ?array $accountInfos = null;

    /**
     * @return \Oceanengine\Models\AdvertiserAdvInfoListV2ResponseDataAccountInfosInner[]
     */
    public function getAccountInfos(): ?array
    {
        return $this->accountInfos;
    }

    /**
     * @param \Oceanengine\Models\AdvertiserAdvInfoListV2ResponseDataAccountInfosInner[] $accountInfos
     * @return self
     */
    public function setAccountInfos(?array $accountInfos): self
    {
        $this->accountInfos = $accountInfos;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->accountInfos !== null) {
            $result['account_infos'] = $this->accountInfos;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['account_infos'] ?? null) !== null && is_array($v)) {
            $obj->accountInfos = array_map(fn ($vv) => \Oceanengine\Models\AdvertiserAdvInfoListV2ResponseDataAccountInfosInner::fromArray($vv), $v);
        }
        return $obj;
    }
}
