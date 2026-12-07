<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class LocalCarouselUpdateV30ResponseDataCarouselAudio implements \JsonSerializable
{
    /**
     * 音频ID
     * @var int
     */
    protected ?int $audioId = null;

    /**
     * 音频播放地址
     * @var string
     */
    protected ?string $audioUrl = null;

    /**
     * 音频ID
     * @return int
     */
    public function getAudioId(): ?int
    {
        return $this->audioId;
    }

    /**
     * 音频ID
     * @param int $audioId
     * @return self
     */
    public function setAudioId(?int $audioId): self
    {
        $this->audioId = $audioId;
        return $this;
    }

    /**
     * 音频播放地址
     * @return string
     */
    public function getAudioUrl(): ?string
    {
        return $this->audioUrl;
    }

    /**
     * 音频播放地址
     * @param string $audioUrl
     * @return self
     */
    public function setAudioUrl(?string $audioUrl): self
    {
        $this->audioUrl = $audioUrl;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->audioId !== null) {
            $result['audio_id'] = $this->audioId;
        }
        if ($this->audioUrl !== null) {
            $result['audio_url'] = $this->audioUrl;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['audio_id'] ?? null) !== null) {
            $obj->audioId = (int) $v;
        }
        if (($v = $data['audio_url'] ?? null) !== null) {
            $obj->audioUrl = (string) $v;
        }
        return $obj;
    }
}
