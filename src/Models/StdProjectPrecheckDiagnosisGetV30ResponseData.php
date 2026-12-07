<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class StdProjectPrecheckDiagnosisGetV30ResponseData implements \JsonSerializable
{
    /**
     * 按任务ID索引的诊断结果
     * @var array<string,\Oceanengine\Models\StdProjectPrecheckDiagnosisGetV30ResponseDataTasksValue>
     */
    protected ?array $tasks = null;

    /**
     * 按任务ID索引的诊断结果
     * @return array<string,\Oceanengine\Models\StdProjectPrecheckDiagnosisGetV30ResponseDataTasksValue>
     */
    public function getTasks(): ?array
    {
        return $this->tasks;
    }

    /**
     * 按任务ID索引的诊断结果
     * @param array<string,\Oceanengine\Models\StdProjectPrecheckDiagnosisGetV30ResponseDataTasksValue> $tasks
     * @return self
     */
    public function setTasks(?array $tasks): self
    {
        $this->tasks = $tasks;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->tasks !== null) {
            $result['tasks'] = $this->tasks;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['tasks'] ?? null) !== null && is_array($v)) {
            $obj->tasks = array_map(fn ($vv) => \Oceanengine\Models\StdProjectPrecheckDiagnosisGetV30ResponseDataTasksValue::fromArray($vv), $v);
        }
        return $obj;
    }
}
