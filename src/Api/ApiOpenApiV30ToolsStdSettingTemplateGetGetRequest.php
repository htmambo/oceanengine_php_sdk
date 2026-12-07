<?php

/**
 * 本文件由 go2php 生成，源: api_tools_std_setting_template_get_v30.go
 */

declare(strict_types=1);

namespace Oceanengine\Api;

/**
 * 查询标准项目Setting模板
 */
class ApiOpenApiV30ToolsStdSettingTemplateGetGetRequest
{
    private \Oceanengine\ApiClient $apiClient;

    /** @var string 模板数据集：BASE 为基础模板，FULL 为完整模板。 */
    private ?string $dataset = null;
    /** @var string 广告类型，例如 ALL。 */
    private ?string $adType = null;
    /** @var string 推广目的，例如 APP。 */
    private ?string $landingType = null;
    /** @var string 营销目标，例如 VIDEO_AND_IMAGE。 */
    private ?string $marketingGoal = null;
    /** @var \Oceanengine\Models\ToolsStdSettingTemplateGetV30TemplateDeliveryMedium 投放载体，delivery_medium 与 multi_delivery_medium 必须且只能填写一个。 */
    private ?\Oceanengine\Models\ToolsStdSettingTemplateGetV30TemplateDeliveryMedium $templateDeliveryMedium = null;
    /** @var int 广告主账户 ID，选填；模板查询条件不依赖该字段。 */
    private ?int $advertiserId = null;
    /** @var string 已确定的浅层转化目标；与 available_goals 至少提供一个。 */
    private ?string $externalAction = null;
    /** @var bool 是否仅查询未设置深度优化目标的模板。true 时 DEA 按 UNSET_OR_0 匹配，不能同时传入具体 deep_external_action；false 或不传时沿用 deep_external_action 条件。仍需满足 available_goals 和 deep_bid_type 条件。 */
    private ?bool $allowNoDeep = null;
    /** @var string 已确定的深度转化目标；allow_no_deep 为 true 时请省略本字段，否则未传时不限制。 */
    private ?string $deepExternalAction = null;
    /** @var string 已确定的深度出价方式，未传时不限制。 */
    private ?string $deepBidType = null;
    /** @var \Oceanengine\Models\ToolsStdSettingTemplateGetV30ConfirmedFieldsInner[] 其他已确认的 Setting 字段，多个字段同时满足；固定查询条件使用对应独立参数。 */
    private ?array $confirmedFields = null;
    /** @var \Oceanengine\Models\ToolsStdSettingTemplateGetV30AvailableGoalsInner[] 允许的转化目标组合，与 external_action 至少提供一个。 */
    private ?array $availableGoals = null;
    /** @var int 单次返回数量，范围 1～100，未传默认 100。 */
    private ?int $limit = null;
    /** @var string 上一页返回的 next_cursor；续页使用相同的查询条件。 */
    private ?string $cursor = null;

    /** @var string|null Access-Token */
    private ?string $accessToken = null;

    private bool $logEnabled = false;

    public function __construct(ToolsStdSettingTemplateGetV30ApiService $service)
    {
        $this->apiClient = $service->getApiClient();
    }

    /**
     * 模板数据集：BASE 为基础模板，FULL 为完整模板。
     */
    public function dataset(string $dataset): self
    {
        $this->dataset = $dataset;
        return $this;
    }

    /**
     * 广告类型，例如 ALL。
     */
    public function adType(string $adType): self
    {
        $this->adType = $adType;
        return $this;
    }

    /**
     * 推广目的，例如 APP。
     */
    public function landingType(string $landingType): self
    {
        $this->landingType = $landingType;
        return $this;
    }

    /**
     * 营销目标，例如 VIDEO_AND_IMAGE。
     */
    public function marketingGoal(string $marketingGoal): self
    {
        $this->marketingGoal = $marketingGoal;
        return $this;
    }

    /**
     * 投放载体，delivery_medium 与 multi_delivery_medium 必须且只能填写一个。
     */
    public function templateDeliveryMedium(\Oceanengine\Models\ToolsStdSettingTemplateGetV30TemplateDeliveryMedium $templateDeliveryMedium): self
    {
        $this->templateDeliveryMedium = $templateDeliveryMedium;
        return $this;
    }

    /**
     * 广告主账户 ID，选填；模板查询条件不依赖该字段。
     */
    public function advertiserId(int $advertiserId): self
    {
        $this->advertiserId = $advertiserId;
        return $this;
    }

    /**
     * 已确定的浅层转化目标；与 available_goals 至少提供一个。
     */
    public function externalAction(string $externalAction): self
    {
        $this->externalAction = $externalAction;
        return $this;
    }

    /**
     * 是否仅查询未设置深度优化目标的模板。true 时 DEA 按 UNSET_OR_0 匹配，不能同时传入具体 deep_external_action；false 或不传时沿用 deep_external_action 条件。仍需满足 available_goals 和 deep_bid_type 条件。
     */
    public function allowNoDeep(bool $allowNoDeep): self
    {
        $this->allowNoDeep = $allowNoDeep;
        return $this;
    }

    /**
     * 已确定的深度转化目标；allow_no_deep 为 true 时请省略本字段，否则未传时不限制。
     */
    public function deepExternalAction(string $deepExternalAction): self
    {
        $this->deepExternalAction = $deepExternalAction;
        return $this;
    }

    /**
     * 已确定的深度出价方式，未传时不限制。
     */
    public function deepBidType(string $deepBidType): self
    {
        $this->deepBidType = $deepBidType;
        return $this;
    }

    /**
     * 其他已确认的 Setting 字段，多个字段同时满足；固定查询条件使用对应独立参数。
     */
    public function confirmedFields(array $confirmedFields): self
    {
        $this->confirmedFields = $confirmedFields;
        return $this;
    }

    /**
     * 允许的转化目标组合，与 external_action 至少提供一个。
     */
    public function availableGoals(array $availableGoals): self
    {
        $this->availableGoals = $availableGoals;
        return $this;
    }

    /**
     * 单次返回数量，范围 1～100，未传默认 100。
     */
    public function limit(int $limit): self
    {
        $this->limit = $limit;
        return $this;
    }

    /**
     * 上一页返回的 next_cursor；续页使用相同的查询条件。
     */
    public function cursor(string $cursor): self
    {
        $this->cursor = $cursor;
        return $this;
    }

    public function accessToken(string $accessToken): self
    {
        $this->accessToken = $accessToken;
        return $this;
    }

    public function withLog(bool $enable): self
    {
        $this->logEnabled = $enable;
        return $this;
    }

    /**
     * @throws \InvalidArgumentException
     * 查询标准项目Setting模板
     */
    public function execute(): \Oceanengine\Models\ToolsStdSettingTemplateGetV30Response
    {
        if ($this->dataset === null) {
            throw new \InvalidArgumentException('dataset is required and must be specified');
        }
        if ($this->adType === null) {
            throw new \InvalidArgumentException('adType is required and must be specified');
        }
        if ($this->landingType === null) {
            throw new \InvalidArgumentException('landingType is required and must be specified');
        }
        if ($this->marketingGoal === null) {
            throw new \InvalidArgumentException('marketingGoal is required and must be specified');
        }
        if ($this->templateDeliveryMedium === null) {
            throw new \InvalidArgumentException('templateDeliveryMedium is required and must be specified');
        }
        $queryParams = [];
        $formParams = [];
        $files = [];
        $headers = [];
        if ($this->advertiserId !== null) {
            $queryParams['advertiser_id'] = $this->advertiserId;
        }
        $queryParams['dataset'] = $this->dataset;
        $queryParams['ad_type'] = $this->adType;
        $queryParams['landing_type'] = $this->landingType;
        $queryParams['marketing_goal'] = $this->marketingGoal;
        if ($this->externalAction !== null) {
            $queryParams['external_action'] = $this->externalAction;
        }
        if ($this->allowNoDeep !== null) {
            $queryParams['allow_no_deep'] = $this->allowNoDeep;
        }
        if ($this->deepExternalAction !== null) {
            $queryParams['deep_external_action'] = $this->deepExternalAction;
        }
        if ($this->deepBidType !== null) {
            $queryParams['deep_bid_type'] = $this->deepBidType;
        }
        $__encoded0 = json_encode($this->templateDeliveryMedium);
            if ($__encoded0 === false) {
                throw new \RuntimeException('Failed to encode parameter: templateDeliveryMedium');
            }
            $queryParams['template_delivery_medium'] = $__encoded0;
        if ($this->confirmedFields !== null) {
            $__encoded1 = json_encode($this->confirmedFields);
            if ($__encoded1 === false) {
                throw new \RuntimeException('Failed to encode parameter: confirmedFields');
            }
            $queryParams['confirmed_fields'] = $__encoded1;
        }
        if ($this->availableGoals !== null) {
            $__encoded2 = json_encode($this->availableGoals);
            if ($__encoded2 === false) {
                throw new \RuntimeException('Failed to encode parameter: availableGoals');
            }
            $queryParams['available_goals'] = $__encoded2;
        }
        if ($this->limit !== null) {
            $queryParams['limit'] = $this->limit;
        }
        if ($this->cursor !== null) {
            $queryParams['cursor'] = $this->cursor;
        }
        $body = null;

        $queryString = $this->apiClient->buildQuery($queryParams);
        $url = '/open_api/v3.0/tools/std_setting_template/get/' . ($queryString === '' ? '' : '?' . $queryString);
        $requestContext = $this->apiClient->prepareRequest('GET', $url, $headers, $body, $files);
        $requestContext['accessToken'] = $this->accessToken;
        $requestContext['enableLog'] = $this->logEnabled;
        $result = $this->apiClient->call($requestContext, \Oceanengine\Models\ToolsStdSettingTemplateGetV30Response::class);

        return $result['model'];
    }
}
