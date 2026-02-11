<?php

declare(strict_types=1);

namespace Cascade\Questionnaire\Api;

use Cascade\Questionnaire\Api\Data\SubmissionInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Api\SearchResultsInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

interface SubmissionRepositoryInterface
{
    /**
     * @throws NoSuchEntityException
     */
    public function getById(int $id): SubmissionInterface;

    /**
     * @throws CouldNotSaveException
     */
    public function save(SubmissionInterface $submission): SubmissionInterface;

    /**
     * @throws CouldNotDeleteException
     */
    public function delete(SubmissionInterface $submission): bool;

    public function getList(SearchCriteriaInterface $searchCriteria): SearchResultsInterface;
}
