<?php

declare(strict_types=1);

namespace Cascade\Questionnaire\Model;

use Cascade\Questionnaire\Api\Data\SubmissionInterface;
use Cascade\Questionnaire\Model\ResourceModel\Submission as SubmissionResource;
use Magento\Framework\Model\AbstractModel;

class Submission extends AbstractModel implements SubmissionInterface
{
    protected function _construct(): void
    {
        $this->_init(SubmissionResource::class);
    }

    public function getQuestionnaireId(): ?string
    {
        return $this->getData(self::QUESTIONNAIRE_ID);
    }

    public function setQuestionnaireId(string $questionnaireId): self
    {
        return $this->setData(self::QUESTIONNAIRE_ID, $questionnaireId);
    }

    public function getCustomerEmail(): ?string
    {
        return $this->getData(self::CUSTOMER_EMAIL);
    }

    public function setCustomerEmail(?string $email): self
    {
        return $this->setData(self::CUSTOMER_EMAIL, $email);
    }

    public function getResponseData(): ?string
    {
        return $this->getData(self::RESPONSE_DATA);
    }

    public function setResponseData(string $responseData): self
    {
        return $this->setData(self::RESPONSE_DATA, $responseData);
    }

    public function getStoreId(): int
    {
        return (int) $this->getData(self::STORE_ID);
    }

    public function setStoreId(int $storeId): self
    {
        return $this->setData(self::STORE_ID, $storeId);
    }

    public function getCreatedAt(): ?string
    {
        return $this->getData(self::CREATED_AT);
    }

    public function setCreatedAt(string $createdAt): self
    {
        return $this->setData(self::CREATED_AT, $createdAt);
    }
}
