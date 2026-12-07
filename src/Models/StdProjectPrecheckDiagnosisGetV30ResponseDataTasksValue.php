<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class StdProjectPrecheckDiagnosisGetV30ResponseDataTasksValue implements \JsonSerializable
{
    /**
     * 预校验是否可以重试
     * @var bool
     */
    protected ?bool $canRetry = null;

    /**
     * 诊断服务分析失败的原因
     * @var string
     */
    protected ?string $failureReason = null;

    /**
     * 诊断任务状态：PENDING 等待分析、ANALYZING 分析中、SUCCEEDED 分析成功、FAILED 分析失败
     * @var string
     */
    protected ?string $status = null;

    /**
     * 标准项目预校验失败原因的诊断总结
     * @var string
     */
    protected ?string $summary = null;

    /**
     * 诊断任务ID
     * @var int
     */
    protected ?int $taskId = null;

    /**
     * 预校验是否可以重试
     * @return bool
     */
    public function getCanRetry(): ?bool
    {
        return $this->canRetry;
    }

    /**
     * 预校验是否可以重试
     * @param bool $canRetry
     * @return self
     */
    public function setCanRetry(?bool $canRetry): self
    {
        $this->canRetry = $canRetry;
        return $this;
    }

    /**
     * 诊断服务分析失败的原因
     * @return string
     */
    public function getFailureReason(): ?string
    {
        return $this->failureReason;
    }

    /**
     * 诊断服务分析失败的原因
     * @param string $failureReason
     * @return self
     */
    public function setFailureReason(?string $failureReason): self
    {
        $this->failureReason = $failureReason;
        return $this;
    }

    /**
     * 诊断任务状态：PENDING 等待分析、ANALYZING 分析中、SUCCEEDED 分析成功、FAILED 分析失败
     * @return string
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }

    /**
     * 诊断任务状态：PENDING 等待分析、ANALYZING 分析中、SUCCEEDED 分析成功、FAILED 分析失败
     * @param string $status
     * @return self
     */
    public function setStatus(?string $status): self
    {
        $this->status = $status;
        return $this;
    }

    /**
     * 标准项目预校验失败原因的诊断总结
     * @return string
     */
    public function getSummary(): ?string
    {
        return $this->summary;
    }

    /**
     * 标准项目预校验失败原因的诊断总结
     * @param string $summary
     * @return self
     */
    public function setSummary(?string $summary): self
    {
        $this->summary = $summary;
        return $this;
    }

    /**
     * 诊断任务ID
     * @return int
     */
    public function getTaskId(): ?int
    {
        return $this->taskId;
    }

    /**
     * 诊断任务ID
     * @param int $taskId
     * @return self
     */
    public function setTaskId(?int $taskId): self
    {
        $this->taskId = $taskId;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->canRetry !== null) {
            $result['can_retry'] = $this->canRetry;
        }
        if ($this->failureReason !== null) {
            $result['failure_reason'] = $this->failureReason;
        }
        if ($this->status !== null) {
            $result['status'] = $this->status;
        }
        if ($this->summary !== null) {
            $result['summary'] = $this->summary;
        }
        if ($this->taskId !== null) {
            $result['task_id'] = $this->taskId;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['can_retry'] ?? null) !== null) {
            $obj->canRetry = (bool) $v;
        }
        if (($v = $data['failure_reason'] ?? null) !== null) {
            $obj->failureReason = (string) $v;
        }
        if (($v = $data['status'] ?? null) !== null) {
            $obj->status = (string) $v;
        }
        if (($v = $data['summary'] ?? null) !== null) {
            $obj->summary = (string) $v;
        }
        if (($v = $data['task_id'] ?? null) !== null) {
            $obj->taskId = (int) $v;
        }
        return $obj;
    }
}
