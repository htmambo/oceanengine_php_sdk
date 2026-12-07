<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class LocalLocalCdpOperatorUpdateV30Request implements \JsonSerializable
{
    /**
     * 当前本地推广告主账户 ID，必须是调用者已获授权的账户。
     * @var int
     */
    protected ?int $localAccountId = null;

    /**
     * 子工具的业务输入参数对象，字段及类型遵循 get_tool_definition 返回的定义；无需填写下游账户对象。
     * @var array<string,mixed>
     */
    protected ?array $realToolArguments = null;

    /**
     * 实际执行的子工具名称，必须属于当前领域。
     * @var string
     */
    protected ?string $realToolName = null;

    /**
     * 当前本地推广告主账户 ID，必须是调用者已获授权的账户。
     * @return int
     */
    public function getLocalAccountId(): ?int
    {
        return $this->localAccountId;
    }

    /**
     * 当前本地推广告主账户 ID，必须是调用者已获授权的账户。
     * @param int $localAccountId
     * @return self
     */
    public function setLocalAccountId(?int $localAccountId): self
    {
        $this->localAccountId = $localAccountId;
        return $this;
    }

    /**
     * 子工具的业务输入参数对象，字段及类型遵循 get_tool_definition 返回的定义；无需填写下游账户对象。
     * @return array<string,mixed>
     */
    public function getRealToolArguments(): ?array
    {
        return $this->realToolArguments;
    }

    /**
     * 子工具的业务输入参数对象，字段及类型遵循 get_tool_definition 返回的定义；无需填写下游账户对象。
     * @param array<string,mixed> $realToolArguments
     * @return self
     */
    public function setRealToolArguments(?array $realToolArguments): self
    {
        $this->realToolArguments = $realToolArguments;
        return $this;
    }

    /**
     * 实际执行的子工具名称，必须属于当前领域。
     * @return string
     */
    public function getRealToolName(): ?string
    {
        return $this->realToolName;
    }

    /**
     * 实际执行的子工具名称，必须属于当前领域。
     * @param string $realToolName
     * @return self
     */
    public function setRealToolName(?string $realToolName): self
    {
        $this->realToolName = $realToolName;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->localAccountId !== null) {
            $result['local_account_id'] = $this->localAccountId;
        }
        if ($this->realToolArguments !== null) {
            $result['real_tool_arguments'] = $this->realToolArguments;
        }
        if ($this->realToolName !== null) {
            $result['real_tool_name'] = $this->realToolName;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['local_account_id'] ?? null) !== null) {
            $obj->localAccountId = (int) $v;
        }
        if (($v = $data['real_tool_arguments'] ?? null) !== null && is_array($v)) {
            $obj->realToolArguments = $v;
        }
        if (($v = $data['real_tool_name'] ?? null) !== null) {
            $obj->realToolName = (string) $v;
        }
        return $obj;
    }
}
