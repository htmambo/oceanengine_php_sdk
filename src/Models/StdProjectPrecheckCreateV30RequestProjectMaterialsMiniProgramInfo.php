<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class StdProjectPrecheckCreateV30RequestProjectMaterialsMiniProgramInfo implements \JsonSerializable
{
    /**
     * project_materials.mini_program_info.app_id 参数
     * @var string
     */
    protected ?string $appId = null;

    /**
     * project_materials.mini_program_info.params 参数
     * @var string
     */
    protected ?string $params = null;

    /**
     * project_materials.mini_program_info.start_path 参数
     * @var string
     */
    protected ?string $startPath = null;

    /**
     * project_materials.mini_program_info.url 参数
     * @var string
     */
    protected ?string $url = null;

    /**
     * project_materials.mini_program_info.app_id 参数
     * @return string
     */
    public function getAppId(): ?string
    {
        return $this->appId;
    }

    /**
     * project_materials.mini_program_info.app_id 参数
     * @param string $appId
     * @return self
     */
    public function setAppId(?string $appId): self
    {
        $this->appId = $appId;
        return $this;
    }

    /**
     * project_materials.mini_program_info.params 参数
     * @return string
     */
    public function getParams(): ?string
    {
        return $this->params;
    }

    /**
     * project_materials.mini_program_info.params 参数
     * @param string $params
     * @return self
     */
    public function setParams(?string $params): self
    {
        $this->params = $params;
        return $this;
    }

    /**
     * project_materials.mini_program_info.start_path 参数
     * @return string
     */
    public function getStartPath(): ?string
    {
        return $this->startPath;
    }

    /**
     * project_materials.mini_program_info.start_path 参数
     * @param string $startPath
     * @return self
     */
    public function setStartPath(?string $startPath): self
    {
        $this->startPath = $startPath;
        return $this;
    }

    /**
     * project_materials.mini_program_info.url 参数
     * @return string
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }

    /**
     * project_materials.mini_program_info.url 参数
     * @param string $url
     * @return self
     */
    public function setUrl(?string $url): self
    {
        $this->url = $url;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->appId !== null) {
            $result['app_id'] = $this->appId;
        }
        if ($this->params !== null) {
            $result['params'] = $this->params;
        }
        if ($this->startPath !== null) {
            $result['start_path'] = $this->startPath;
        }
        if ($this->url !== null) {
            $result['url'] = $this->url;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['app_id'] ?? null) !== null) {
            $obj->appId = (string) $v;
        }
        if (($v = $data['params'] ?? null) !== null) {
            $obj->params = (string) $v;
        }
        if (($v = $data['start_path'] ?? null) !== null) {
            $obj->startPath = (string) $v;
        }
        if (($v = $data['url'] ?? null) !== null) {
            $obj->url = (string) $v;
        }
        return $obj;
    }
}
