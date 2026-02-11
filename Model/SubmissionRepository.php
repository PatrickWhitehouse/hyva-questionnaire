<?php

declare(strict_types=1);

namespace Cascade\Questionnaire\Model;

use Cascade\Questionnaire\Api\Data\SubmissionInterface;
use Cascade\Questionnaire\Api\SubmissionRepositoryInterface;
use Cascade\Questionnaire\Model\ResourceModel\Submission as SubmissionResource;
use Cascade\Questionnaire\Model\ResourceModel\Submission\CollectionFactory;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Api\SearchResultsInterface;
use Magento\Framework\Api\SearchResultsInterfaceFactory;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

class SubmissionRepository implements SubmissionRepositoryInterface
{
    public function __construct(
        private readonly SubmissionResource $resource,
        private readonly SubmissionFactory $submissionFactory,
        private readonly CollectionFactory $collectionFactory,
        private readonly SearchResultsInterfaceFactory $searchResultsFactory,
        private readonly CollectionProcessorInterface $collectionProcessor,
    ) {
    }

    /**
     * @throws NoSuchEntityException
     */
    public function getById(int $id): SubmissionInterface
    {
        $submission = $this->submissionFactory->create();
        $this->resource->load($submission, $id);

        if (!$submission->getId()) {
            throw new NoSuchEntityException(__('Submission with ID "%1" does not exist.', $id));
        }

        return $submission;
    }

    /**
     * @throws CouldNotSaveException
     */
    public function save(SubmissionInterface $submission): SubmissionInterface
    {
        try {
            $this->resource->save($submission);
        } catch (\Exception $e) {
            throw new CouldNotSaveException(__('Could not save submission: %1', $e->getMessage()), $e);
        }

        return $submission;
    }

    /**
     * @throws CouldNotDeleteException
     */
    public function delete(SubmissionInterface $submission): bool
    {
        try {
            $this->resource->delete($submission);
        } catch (\Exception $e) {
            throw new CouldNotDeleteException(__('Could not delete submission: %1', $e->getMessage()), $e);
        }

        return true;
    }

    public function getList(SearchCriteriaInterface $searchCriteria): SearchResultsInterface
    {
        $collection = $this->collectionFactory->create();
        $this->collectionProcessor->process($searchCriteria, $collection);

        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($searchCriteria);
        $searchResults->setItems($collection->getItems());
        $searchResults->setTotalCount($collection->getSize());

        return $searchResults;
    }
}
