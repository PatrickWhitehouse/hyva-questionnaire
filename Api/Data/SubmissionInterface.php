<?php

declare(strict_types=1);

namespace Cascade\Questionnaire\Api\Data;

interface SubmissionInterface
{
    public const ENTITY_ID = 'entity_id';
    public const QUESTIONNAIRE_ID = 'questionnaire_id';
    public const CUSTOMER_EMAIL = 'customer_email';
    public const RESPONSE_DATA = 'response_data';
    public const STORE_ID = 'store_id';
    public const CREATED_AT = 'created_at';

    public function getEntityId();

    public function setEntityId($entityId);

    public function getQuestionnaireId(): ?string;

    public function setQuestionnaireId(string $questionnaireId): self;

    public function getCustomerEmail(): ?string;

    public function setCustomerEmail(?string $email): self;

    public function getResponseData(): ?string;

    public function setResponseData(string $responseData): self;

    public function getStoreId(): int;

    public function setStoreId(int $storeId): self;

    public function getCreatedAt(): ?string;

    public function setCreatedAt(string $createdAt): self;
}
