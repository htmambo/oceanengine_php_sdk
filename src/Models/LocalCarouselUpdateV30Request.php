<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class LocalCarouselUpdateV30Request implements \JsonSerializable
{
    /**
     * 音频uri；不传时系统自动匹配纯音乐
     * @var string
     */
    protected ?string $audioUri = null;

    /**
     * 图文标题，最长255个字符
     * @var string
     */
    protected ?string $fileName = null;

    /**
     * 图文图片信息，图片数量2-35，重复图片会被过滤
     * @var \Oceanengine\Models\LocalCarouselUpdateV30RequestImagesInner[]
     */
    protected ?array $images = null;

    /**
     * 本地推广告主ID
     * @var int
     */
    protected ?int $localAccountId = null;

    /**
     * 音频uri；不传时系统自动匹配纯音乐
     * @return string
     */
    public function getAudioUri(): ?string
    {
        return $this->audioUri;
    }

    /**
     * 音频uri；不传时系统自动匹配纯音乐
     * @param string $audioUri
     * @return self
     */
    public function setAudioUri(?string $audioUri): self
    {
        $this->audioUri = $audioUri;
        return $this;
    }

    /**
     * 图文标题，最长255个字符
     * @return string
     */
    public function getFileName(): ?string
    {
        return $this->fileName;
    }

    /**
     * 图文标题，最长255个字符
     * @param string $fileName
     * @return self
     */
    public function setFileName(?string $fileName): self
    {
        $this->fileName = $fileName;
        return $this;
    }

    /**
     * 图文图片信息，图片数量2-35，重复图片会被过滤
     * @return \Oceanengine\Models\LocalCarouselUpdateV30RequestImagesInner[]
     */
    public function getImages(): ?array
    {
        return $this->images;
    }

    /**
     * 图文图片信息，图片数量2-35，重复图片会被过滤
     * @param \Oceanengine\Models\LocalCarouselUpdateV30RequestImagesInner[] $images
     * @return self
     */
    public function setImages(?array $images): self
    {
        $this->images = $images;
        return $this;
    }

    /**
     * 本地推广告主ID
     * @return int
     */
    public function getLocalAccountId(): ?int
    {
        return $this->localAccountId;
    }

    /**
     * 本地推广告主ID
     * @param int $localAccountId
     * @return self
     */
    public function setLocalAccountId(?int $localAccountId): self
    {
        $this->localAccountId = $localAccountId;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->audioUri !== null) {
            $result['audio_uri'] = $this->audioUri;
        }
        if ($this->fileName !== null) {
            $result['file_name'] = $this->fileName;
        }
        if ($this->images !== null) {
            $result['images'] = $this->images;
        }
        if ($this->localAccountId !== null) {
            $result['local_account_id'] = $this->localAccountId;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['audio_uri'] ?? null) !== null) {
            $obj->audioUri = (string) $v;
        }
        if (($v = $data['file_name'] ?? null) !== null) {
            $obj->fileName = (string) $v;
        }
        if (($v = $data['images'] ?? null) !== null && is_array($v)) {
            $obj->images = array_map(fn ($vv) => \Oceanengine\Models\LocalCarouselUpdateV30RequestImagesInner::fromArray($vv), $v);
        }
        if (($v = $data['local_account_id'] ?? null) !== null) {
            $obj->localAccountId = (int) $v;
        }
        return $obj;
    }
}
