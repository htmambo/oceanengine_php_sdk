<?php

declare(strict_types=1);

namespace Oceanengine\Models;

class StdProjectPrecheckCreateV30ResponseDataFeedbackResultsInner implements \JsonSerializable
{
    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackResultsInnerError
     */
    protected ?\Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackResultsInnerError $error = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30DataFeedbackResultsStage
     */
    protected ?string $stage = null;

    /**
     * @var \Oceanengine\Models\StdProjectPrecheckCreateV30DataFeedbackResultsStatus
     */
    protected ?string $status = null;

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackResultsInnerError
     */
    public function getError(): ?\Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackResultsInnerError
    {
        return $this->error;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackResultsInnerError $error
     * @return self
     */
    public function setError(?\Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackResultsInnerError $error): self
    {
        $this->error = $error;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30DataFeedbackResultsStage
     */
    public function getStage(): ?string
    {
        return $this->stage;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30DataFeedbackResultsStage $stage
     * @return self
     */
    public function setStage(?string $stage): self
    {
        $this->stage = $stage;
        return $this;
    }

    /**
     * @return \Oceanengine\Models\StdProjectPrecheckCreateV30DataFeedbackResultsStatus
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }

    /**
     * @param \Oceanengine\Models\StdProjectPrecheckCreateV30DataFeedbackResultsStatus $status
     * @return self
     */
    public function setStatus(?string $status): self
    {
        $this->status = $status;
        return $this;
    }

    /**
     * @return array<string,mixed>
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        $result = [];
        if ($this->error !== null) {
            $result['error'] = $this->error;
        }
        if ($this->stage !== null) {
            $result['stage'] = $this->stage;
        }
        if ($this->status !== null) {
            $result['status'] = $this->status;
        }
        return $result;
    }

    public static function fromArray(array $data): self
    {
        $obj = new self();
        if (($v = $data['error'] ?? null) !== null && is_array($v)) {
            $obj->error = \Oceanengine\Models\StdProjectPrecheckCreateV30ResponseDataFeedbackResultsInnerError::fromArray($v);
        }
        if (($v = $data['stage'] ?? null) !== null) {
            $obj->stage = (string) $v;
        }
        if (($v = $data['status'] ?? null) !== null) {
            $obj->status = (string) $v;
        }
        return $obj;
    }
}
