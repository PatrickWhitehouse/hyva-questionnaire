<?php

declare(strict_types=1);

namespace Cascade\Questionnaire\Controller\Submit;

use Cascade\Questionnaire\Api\Data\SubmissionInterfaceFactory;
use Cascade\Questionnaire\Api\SubmissionRepositoryInterface;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\Area;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Data\Form\FormKey\Validator as FormKeyValidator;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Framework\Serialize\Serializer\Json as JsonSerializer;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;
use Psr\Log\LoggerInterface;

class Index implements HttpPostActionInterface
{
    private const CONFIG_EMAIL_ENABLED = 'cd_questionnaire/email/enabled';
    private const CONFIG_EMAIL_RECIPIENT = 'cd_questionnaire/email/recipient';
    private const CONFIG_EMAIL_SENDER = 'cd_questionnaire/email/sender';
    private const CONFIG_EMAIL_TEMPLATE = 'cd_questionnaire/email/template';

    public function __construct(
        private readonly RequestInterface $request,
        private readonly JsonFactory $jsonFactory,
        private readonly FormKeyValidator $formKeyValidator,
        private readonly SubmissionInterfaceFactory $submissionFactory,
        private readonly SubmissionRepositoryInterface $submissionRepository,
        private readonly StoreManagerInterface $storeManager,
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly TransportBuilder $transportBuilder,
        private readonly JsonSerializer $json,
        private readonly LoggerInterface $logger,
    ) {
    }

    public function execute(): Json
    {
        $result = $this->jsonFactory->create();

        if (!$this->formKeyValidator->validate($this->request)) {
            return $result->setData([
                'success' => false,
                'message' => 'Invalid form key. Please refresh the page and try again.',
            ]);
        }

        try {
            $body = $this->json->unserialize($this->request->getContent());
        } catch (\Exception $e) {
            return $result->setData([
                'success' => false,
                'message' => 'Invalid request data.',
            ]);
        }

        $questionnaireId = $body['questionnaire_id'] ?? '';
        $customerEmail = $body['customer_email'] ?? '';
        $responses = $body['responses'] ?? [];

        if (!$questionnaireId || !$responses) {
            return $result->setData([
                'success' => false,
                'message' => 'Missing required data.',
            ]);
        }

        try {
            $storeId = (int) $this->storeManager->getStore()->getId();

            $submission = $this->submissionFactory->create();
            $submission->setQuestionnaireId($questionnaireId);
            $submission->setCustomerEmail($customerEmail ?: null);
            $submission->setResponseData($this->json->serialize($responses));
            $submission->setStoreId($storeId);
            $this->submissionRepository->save($submission);

            $this->sendEmailNotification($questionnaireId, $customerEmail, $responses);

            return $result->setData([
                'success' => true,
                'message' => 'Submission saved successfully.',
            ]);
        } catch (\Exception $e) {
            $this->logger->error('Questionnaire submission failed: ' . $e->getMessage(), [
                'questionnaire_id' => $questionnaireId,
            ]);

            return $result->setData([
                'success' => false,
                'message' => 'An error occurred while saving your submission. Please try again.',
            ]);
        }
    }

    private function sendEmailNotification(
        string $questionnaireId,
        string $customerEmail,
        array $responses,
    ): void {
        $enabled = $this->scopeConfig->isSetFlag(
            self::CONFIG_EMAIL_ENABLED,
            ScopeInterface::SCOPE_STORE,
        );

        if (!$enabled) {
            return;
        }

        $recipient = $this->scopeConfig->getValue(
            self::CONFIG_EMAIL_RECIPIENT,
            ScopeInterface::SCOPE_STORE,
        );

        if (!$recipient) {
            return;
        }

        $sender = $this->scopeConfig->getValue(
            self::CONFIG_EMAIL_SENDER,
            ScopeInterface::SCOPE_STORE,
        ) ?: 'general';

        $template = $this->scopeConfig->getValue(
            self::CONFIG_EMAIL_TEMPLATE,
            ScopeInterface::SCOPE_STORE,
        ) ?: 'cd_questionnaire_email_template';

        try {
            $transport = $this->transportBuilder
                ->setTemplateIdentifier($template)
                ->setTemplateOptions([
                    'area' => Area::AREA_FRONTEND,
                    'store' => $this->storeManager->getStore()->getId(),
                ])
                ->setTemplateVars([
                    'questionnaire_id' => $questionnaireId,
                    'customer_email' => $customerEmail ?: 'Not provided',
                    'submission_date' => date('Y-m-d H:i:s'),
                    'responses' => $this->buildResponsesHtml($responses),
                ])
                ->setFromByScope($sender)
                ->addTo($recipient)
                ->getTransport();

            $transport->sendMessage();
        } catch (\Exception $e) {
            $this->logger->error('Questionnaire email notification failed: ' . $e->getMessage());
        }
    }

    private function buildResponsesHtml(array $responses): string
    {
        $html = '';

        foreach ($responses as $step) {
            $stepTitle = $step['step_title'] ?? 'Step';
            $html .= '<h3 style="margin: 16px 0 8px; font-size: 16px; font-weight: bold;">'
                . htmlspecialchars($stepTitle) . '</h3>';
            $html .= '<table style="width: 100%; border-collapse: collapse; margin-bottom: 16px;">';

            foreach ($step['questions'] ?? [] as $question) {
                $label = htmlspecialchars($question['label'] ?? '');
                $answer = htmlspecialchars($question['answer'] ?? '');
                $html .= '<tr>'
                    . '<td style="padding: 8px; border: 1px solid #e5e7eb; font-weight: 600; width: 40%; vertical-align: top;">'
                    . $label . '</td>'
                    . '<td style="padding: 8px; border: 1px solid #e5e7eb;">'
                    . ($answer ?: '<em style="color: #9ca3af;">No answer</em>') . '</td>'
                    . '</tr>';
            }

            $html .= '</table>';
        }

        return $html;
    }
}
