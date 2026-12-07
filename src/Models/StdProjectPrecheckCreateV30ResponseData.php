<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class StdProjectPrecheckCreateV30ResponseData implements \JsonSerializable
{
    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedback
     */
    protected ?\Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedback $feedback = null;

    /**
     * 分析任务 ID
     * @var int
     */
    protected ?int $taskId = null;

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedback
     */
    public function getFeedback(): ?\Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedback
    {
        return $this->feedback;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedback $feedback
     * @return self
     */
    public function setFeedback(?\Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedback $feedback): self
    {
        $this->feedback = $feedback;
        return $this;
    }

    /**
     * 分析任务 ID
     * @return int
     */
    public function getTaskId(): ?int
    {
        return $this->taskId;
    }

    /**
     * 分析任务 ID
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
        if ($this->feedback !== null) {
            $result['feedback'] = $this->feedback;
        }
        if ($this->taskId !== null) {
            $result['task_id'] = $this->taskId;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['feedback'] ?? null) !== null && is_array($v)) {
            $obj->feedback = \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedback::fromArray($v);
        }
        if (($v = $data['task_id'] ?? null) !== null) {
            $obj->taskId = (int) $v;
        }
        return $obj;
    }
}
