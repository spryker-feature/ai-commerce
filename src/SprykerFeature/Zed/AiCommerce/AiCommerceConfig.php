<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerFeature\Zed\AiCommerce;

use Generated\Shared\Transfer\DataImporterDataSourceConfigurationTransfer;
use Spryker\Zed\Kernel\AbstractBundleConfig;
use SprykerFeature\Shared\AiCommerce\AiCommerceConstants;

/**
 * @method \SprykerFeature\Shared\AiCommerce\AiCommerceConfig getSharedConfig()
 *
 * @SuppressWarnings("PHPMD.ExcessiveClassComplexity")
 */
class AiCommerceConfig extends AbstractBundleConfig
{
    /**
     * Specification:
     * - Defines the data import type of the product attachment knowledge selection.
     *
     * @api
     */
    public const string IMPORT_TYPE_PRODUCT_ATTACHMENT_KNOWLEDGE_SELECTION = 'product-attachment-knowledge-selection';

    protected const string PRODUCT_ATTACHMENT_KNOWLEDGE_SELECTION_IMPORT_FILE_NAME = 'product_attachment_knowledge_selection.csv';

    protected const string PRODUCT_ATTACHMENT_KNOWLEDGE_SELECTION_IMPORT_DIRECTORY = '/data/import/common/common/';

    protected const string MODULE_NAME = 'AiCommerce';

    protected const string CONFIGURATION_KEY_AI_COMMERCE_BACKOFFICE_ASSISTANT_GENERAL_IS_ENABLED = 'ai_commerce:backoffice_assistant:general:is_enabled';

    protected const string CONFIGURATION_KEY_ORDER_MANAGEMENT_AGENT_IS_ENABLED = 'ai_commerce:backoffice_assistant:general:is_order_management_agent_enabled';

    protected const string CONFIGURATION_KEY_DISCOUNT_MANAGEMENT_AGENT_IS_ENABLED = 'ai_commerce:backoffice_assistant:general:is_discount_management_agent_enabled';

    protected const string CONFIGURATION_KEY_FORM_FILL_AGENT_IS_ENABLED = 'ai_commerce:backoffice_assistant:general:is_form_fill_agent_enabled';

    protected const string CONFIGURATION_KEY_SMART_CMS_GENERAL_IS_ENABLED = 'ai_commerce:smart_cms:general:is_enabled';

    protected const bool SMART_CMS_DEFAULT_IS_ENABLED = false;

    protected const bool BACKOFFICE_ASSISTANT_DEFAULT_IS_ENABLED = false;

    protected const int BACKOFFICE_ASSISTANT_ATTACHMENT_MAX_FILE_SIZE_BYTES = 5242880;

    protected const int BACKOFFICE_ASSISTANT_ATTACHMENT_MAX_TOTAL_SIZE_BYTES = 10485760;

    protected const int BACKOFFICE_ASSISTANT_ATTACHMENT_MAX_COUNT = 5;

    protected const int CONVERSATION_LIST_LIMIT = 50;

    /**
     * @var array<string>
     */
    protected const array BACKOFFICE_ASSISTANT_ATTACHMENT_ALLOWED_MEDIA_TYPES = [
        'image/png',
        'image/jpeg',
        'image/gif',
        'image/webp',
        'application/pdf',
        'text/plain',
        'text/csv',
    ];

    protected const string AI_TRANSLATION_PROMPT_TEMPLATE = 'Support me in translating the following text `%s` from %s to %s locale(s) for an online shop, ensuring native speaker fluency.
        Generate accurate and contextually fitting translations to enhance the user experience.
        The texts to be translated may contain URLs, URL paths, HTML, unicode characters or some word enclosed by the character "%%", please don\'t translate them.';

    protected const string AI_TRANSLATION_COLLECTION_PROMPT_TEMPLATE = 'Support me in translating the following text `%s` from %s to each of the following locales: %s, for an online shop, ensuring native speaker fluency.
        Generate accurate and contextually fitting translations for each locale to enhance the user experience. Return one translation item per requested locale.
        The texts to be translated may contain URLs, URL paths, HTML, unicode characters or some word enclosed by the character "%%", please don\'t translate them.';

    protected const string PRODUCT_CATEGORY_SUGGESTION_PROMPT_TEMPLATE = 'Based on the provided product name and description, suggest the most fitting product categories from the existing categories list for optimal placement in an e-commerce store.
        Product name: %s
        Product description: %s
        Existing categories in format {"categoryName": "categoryId", ...}:
        %s';

    protected const string CONTENT_IMPROVER_PROMPT_TEMPLATE = 'Improve the following text for an e-commerce product by enhancing clarity, grammar, structure, and readability while maintaining the original meaning and tone.
        Make it more professional and engaging for potential customers.
        Text to improve: %s';

    protected const string IMAGE_ALT_TEXT_PROMPT_TEMPLATE = 'Describe the most important characteristics of the main object you can identify in the image e.g. manufacturer, model, color, part number or any identification number that help me to define the HTML alt text for best SEO using the language from locale %s.';

    protected const int PROMPT_MAX_RETRIES = 2;

    protected const int SMART_CMS_CONTENT_ITEM_LOOKUP_LIMIT = 100;

    /**
     * @uses \SprykerFeature\Zed\AiCommerce\Communication\Plugin\AiFoundation\SmartCmsContentToolSetPlugin::TOOL_SET_SMART_CMS_CONTENT
     *
     * @var array<string>
     */
    protected const array SMART_CMS_TOOL_SET_NAMES = [
        'smart_cms_content_tools',
    ];

    /**
     * @var array<string>
     */
    protected const array ALLOWED_IMAGE_URL_SCHEMES = [
        'http',
        'https',
    ];

    /**
     * @var array<string>
     */
    protected const array IMAGE_FETCH_ALLOWED_MEDIA_TYPES = [
        'image/png',
        'image/jpeg',
        'image/gif',
        'image/webp',
    ];

    protected const int KNOWLEDGE_DOCUMENT_MAX_FILE_SIZE_BYTES = 52428800;

    protected const int KNOWLEDGE_DOCUMENT_INDEX_MAX_ATTEMPTS = 3;

    protected const int KNOWLEDGE_DOCUMENT_DOWNLOAD_TIMEOUT_SECONDS = 30;

    protected const int KNOWLEDGE_DOCUMENT_INDEX_QUEUE_CHUNK_SIZE = 10;

    protected const int KNOWLEDGE_DOCUMENT_REINDEX_PAGE_SIZE = 100;

    protected const int KNOWLEDGE_DOCUMENT_STATUS_REFRESH_PAGE_SIZE = 100;

    protected const int BEDROCK_KNOWLEDGE_BASE_MAX_INLINE_DOCUMENT_SIZE_BYTES = 5242880;

    protected const int BEDROCK_KNOWLEDGE_BASE_SETUP_STATUS_CHECK_ATTEMPTS = 60;

    protected const int BEDROCK_KNOWLEDGE_BASE_SETUP_STATUS_CHECK_INTERVAL_SECONDS = 5;

    protected const array BEDROCK_KNOWLEDGE_BASE_INLINE_TEXT_MIME_TYPES = [
        'text/plain',
        'text/markdown',
        'text/csv',
    ];

    protected const array BEDROCK_KNOWLEDGE_BASE_MEDIA_EXTRACTION_CONFIGURATION = [
        'imageExtractionConfiguration' => ['imageExtractionStatus' => 'ENABLED'],
    ];

    protected const string ERROR_CODE_AI_PROVIDER_REQUEST_ERROR = 'AI_PROVIDER_REQUEST_ERROR';

    protected const string ERROR_MESSAGE_AI_PROVIDER_REQUEST_ERROR_TEMPLATE = 'AI %s is not available because an error occurred while trying to reach out to the AI provider.';

    /**
     * Specification:
     * - Returns true if the Backoffice Assistant feature is enabled.
     *
     * @api
     */
    public function isBackofficeAssistantEnabled(): bool
    {
        return (bool)filter_var($this->getModuleConfig(static::CONFIGURATION_KEY_AI_COMMERCE_BACKOFFICE_ASSISTANT_GENERAL_IS_ENABLED, static::BACKOFFICE_ASSISTANT_DEFAULT_IS_ENABLED), FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Specification:
     * - Returns true if the Smart CMS content editing panel is enabled on the CMS Page and CMS Block glossary editors.
     *
     * @api
     */
    public function isSmartCmsEnabled(): bool
    {
        return (bool)filter_var($this->getModuleConfig(static::CONFIGURATION_KEY_SMART_CMS_GENERAL_IS_ENABLED, static::SMART_CMS_DEFAULT_IS_ENABLED), FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Specification:
     * - Returns the AI configuration name used for the Smart CMS feature, or null to use the default.
     *
     * @api
     */
    public function getSmartCmsAiConfigurationName(): ?string
    {
        return null;
    }

    /**
     * Specification:
     * - Returns the maximum allowed file size in bytes for a single Backoffice Assistant attachment.
     *
     * @api
     */
    public function getBackofficeAssistantAttachmentMaxFileSizeBytes(): int
    {
        return static::BACKOFFICE_ASSISTANT_ATTACHMENT_MAX_FILE_SIZE_BYTES;
    }

    /**
     * Specification:
     * - Returns the maximum allowed total size in bytes for all Backoffice Assistant attachments combined.
     *
     * @api
     */
    public function getBackofficeAssistantAttachmentMaxTotalSizeBytes(): int
    {
        return static::BACKOFFICE_ASSISTANT_ATTACHMENT_MAX_TOTAL_SIZE_BYTES;
    }

    /**
     * Specification:
     * - Returns the maximum number of attachments allowed per Backoffice Assistant message.
     *
     * @api
     */
    public function getBackofficeAssistantAttachmentMaxCount(): int
    {
        return static::BACKOFFICE_ASSISTANT_ATTACHMENT_MAX_COUNT;
    }

    /**
     * @api
     *
     * @return array<string>
     */
    public function getBackofficeAssistantAttachmentAllowedMediaTypes(): array
    {
        return static::BACKOFFICE_ASSISTANT_ATTACHMENT_ALLOWED_MEDIA_TYPES;
    }

    /**
     * Specification:
     * - Returns the absolute path to the Backoffice navigation cache file.
     *
     * @api
     */
    public function getBackofficeNavigationCachePath(): string
    {
        return APPLICATION_ROOT_DIR . '/src/Generated/Zed/Navigation/codeBucket/navigation.cache';
    }

    /**
     * Specification:
     * - Returns true if the Order Management Agent is enabled.
     *
     * @api
     */
    public function isOrderManagementAgentEnabled(): bool
    {
        return (bool)filter_var($this->getModuleConfig(static::CONFIGURATION_KEY_ORDER_MANAGEMENT_AGENT_IS_ENABLED, true), FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Specification:
     * - Returns true if the Discount Management Agent is enabled.
     *
     * @api
     */
    public function isDiscountManagementAgentEnabled(): bool
    {
        return (bool)filter_var($this->getModuleConfig(static::CONFIGURATION_KEY_DISCOUNT_MANAGEMENT_AGENT_IS_ENABLED, true), FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Specification:
     * - Returns the conversation list limit for the Backoffice Assistant.
     *
     * @api
     */
    public function getConversationListLimit(): int
    {
        return static::CONVERSATION_LIST_LIMIT;
    }

    /**
     * Specification:
     * - Returns the list of available discount types for AI tool parameters.
     *
     * @link \Spryker\Shared\Discount\DiscountConstants::TYPE_VOUCHER
     * @link \Spryker\Shared\Discount\DiscountConstants::TYPE_CART_RULE
     *
     * @api
     *
     * @return array<string>
     */
    public function getDiscountTypes(): array
    {
        return [
            'voucher',
            'cart_rule',
        ];
    }

    /**
     * Specification:
     * - Returns the list of available calculator plugin names for AI tool parameters.
     *
     * @link \Spryker\Zed\Discount\DiscountDependencyProvider::PLUGIN_CALCULATOR_PERCENTAGE
     * @link \Spryker\Zed\Discount\DiscountDependencyProvider::PLUGIN_CALCULATOR_FIXED
     *
     * @api
     *
     * @return array<string>
     */
    public function getCalculatorPluginNames(): array
    {
        return [
            'PLUGIN_CALCULATOR_PERCENTAGE',
            'PLUGIN_CALCULATOR_FIXED',
        ];
    }

    /**
     * @var array<string>
     */
    protected const array FORM_FILL_EXCLUDED_FORM_NAMES = [
        'user',
        'customer',
        'api-key',
        'merchant',
        'address',
        'shipment_group_form',
    ];

    /**
     * Specification:
     * - Returns true if the Form Fill Agent is enabled.
     *
     * @api
     */
    public function isFormFillAgentEnabled(): bool
    {
        return (bool)filter_var($this->getModuleConfig(static::CONFIGURATION_KEY_FORM_FILL_AGENT_IS_ENABLED, false), FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Specification:
     * - Returns form names whose field values must not be captured into the assistant context.
     * - Protects personal and sensitive data from being sent to the LLM.
     *
     * @api
     *
     * @return array<string>
     */
    public function getFormFillExcludedFormNames(): array
    {
        return static::FORM_FILL_EXCLUDED_FORM_NAMES;
    }

    /**
     * Specification:
     * - Returns the names of AI configurations that should be used for the Backoffice Assistant SSE event.
     *
     * @api
     *
     * @return array<string>
     */
    public function getBackofficeAssistantSseAiConfigurationNames(): array
    {
        return array_values(array_filter([
            $this->getGeneralAgentAiConfigurationName(),
            $this->getOrderManagementAgentAiConfigurationName(),
            $this->getDiscountManagementAgentAiConfigurationName(),
            $this->getFormFillAgentAiConfigurationName(),
        ]));
    }

    /**
     * Specification:
     * - Returns the AI configuration name used by the Intent Router, or null to use the default.
     *
     * @api
     */
    public function getIntentRouterAiConfigurationName(): ?string
    {
        return null;
    }

    /**
     * Specification:
     * - Returns the AI configuration name used by the General agent, or null to use the default.
     *
     * @api
     */
    public function getGeneralAgentAiConfigurationName(): ?string
    {
        return null;
    }

    /**
     * Specification:
     * - Returns the AI configuration name used by the Order Management agent, or null to use the default.
     *
     * @api
     */
    public function getOrderManagementAgentAiConfigurationName(): ?string
    {
        return null;
    }

    /**
     * Specification:
     * - Returns the AI configuration name used by the Discount Management agent, or null to use the default.
     *
     * @api
     */
    public function getDiscountManagementAgentAiConfigurationName(): ?string
    {
        return null;
    }

    /**
     * Specification:
     * - Returns the AI configuration name used by the Form Fill agent, or null to use the default.
     *
     * @api
     */
    public function getFormFillAgentAiConfigurationName(): ?string
    {
        return null;
    }

    /**
     * Specification:
     * - Returns the prompt text used to generate an HTML alt text for a product image for the given locale.
     *
     * @api
     */
    public function getImageAltTextPrompt(string $locale): string
    {
        $systemPrompt = (string)$this->getModuleConfig(AiCommerceConstants::CONFIGURATION_KEY_SMART_PIM_IMAGE_ALT_TEXT_PROMPT, static::IMAGE_ALT_TEXT_PROMPT_TEMPLATE);
        if (trim($systemPrompt) === '') {
            $systemPrompt = static::IMAGE_ALT_TEXT_PROMPT_TEMPLATE;
        }

        return sprintf($systemPrompt, $locale);
    }

    /**
     * Specification:
     * - Returns the prompt template used to request AI-powered product content translation.
     *
     * @api
     */
    public function getAiTranslationPromptTemplate(): string
    {
        $systemPrompt = (string)$this->getModuleConfig(AiCommerceConstants::CONFIGURATION_KEY_SMART_PIM_TRANSLATION_PROMPT, static::AI_TRANSLATION_PROMPT_TEMPLATE);
        if (trim($systemPrompt) === '') {
            return static::AI_TRANSLATION_PROMPT_TEMPLATE;
        }

        return $systemPrompt;
    }

    /**
     * Specification:
     * - Returns the prompt template used to request AI-powered product content translation to a collection of locales in a single request.
     *
     * @api
     */
    public function getAiTranslationCollectionPromptTemplate(): string
    {
        $systemPrompt = (string)$this->getModuleConfig(AiCommerceConstants::CONFIGURATION_KEY_SMART_PIM_TRANSLATION_COLLECTION_PROMPT, static::AI_TRANSLATION_COLLECTION_PROMPT_TEMPLATE);
        if (trim($systemPrompt) === '') {
            return static::AI_TRANSLATION_COLLECTION_PROMPT_TEMPLATE;
        }

        return $systemPrompt;
    }

    /**
     * Specification:
     * - Returns the prompt template used to request AI-powered product category suggestions.
     *
     * @api
     */
    public function getProductCategorySuggestionPromptTemplate(): string
    {
        $systemPrompt = (string)$this->getModuleConfig(AiCommerceConstants::CONFIGURATION_KEY_SMART_PIM_CATEGORY_SUGGESTION_PROMPT, static::PRODUCT_CATEGORY_SUGGESTION_PROMPT_TEMPLATE);
        if (trim($systemPrompt) === '') {
            return static::PRODUCT_CATEGORY_SUGGESTION_PROMPT_TEMPLATE;
        }

        return $systemPrompt;
    }

    /**
     * Specification:
     * - Returns the AI configuration name used for the category suggestion feature, or null to use the default.
     *
     * @api
     */
    public function getCategorySuggestionAiConfigurationName(): ?string
    {
        return null;
    }

    /**
     * Specification:
     * - Returns the AI configuration name used for the translation feature, or null to use the default.
     *
     * @api
     */
    public function getTranslationAiConfigurationName(): ?string
    {
        return null;
    }

    /**
     * Specification:
     * - Returns the AI configuration name used for the image alt text feature, or null to use the default.
     *
     * @api
     */
    public function getImageAltTextAiConfigurationName(): ?string
    {
        return null;
    }

    /**
     * Specification:
     * - Returns the prompt template used to request AI-powered product content improvement.
     *
     * @api
     */
    public function getContentImproverPromptTemplate(): string
    {
        $systemPrompt = (string)$this->getModuleConfig(AiCommerceConstants::CONFIGURATION_KEY_SMART_PIM_CONTENT_IMPROVER_PROMPT, static::CONTENT_IMPROVER_PROMPT_TEMPLATE);
        if (trim($systemPrompt) === '') {
            return static::CONTENT_IMPROVER_PROMPT_TEMPLATE;
        }

        return $systemPrompt;
    }

    /**
     * Specification:
     * - Returns the AI configuration name used for the content improver feature, or null to use the default.
     *
     * @api
     */
    public function getContentImproverAiConfigurationName(): ?string
    {
        return null;
    }

    /**
     * Specification:
     * - Returns the maximum number of retries for AI prompt requests.
     *
     * @api
     */
    public function getPromptMaxRetries(): int
    {
        return static::PROMPT_MAX_RETRIES;
    }

    /**
     * Specification:
     * - Returns the maximum number of existing content items returned to the AI when it looks them up by type.
     * - Projects with large content-item catalogues should lower this or filter by type.
     *
     * @api
     */
    public function getSmartCmsContentItemLookupLimit(): int
    {
        return static::SMART_CMS_CONTENT_ITEM_LOOKUP_LIMIT;
    }

    /**
     * Specification:
     * - Returns the AiFoundation tool set names enabled for the Smart CMS prompt.
     * - These let the AI look up existing content items on demand while generating content.
     *
     * @api
     *
     * @return array<string>
     */
    public function getSmartCmsToolSetNames(): array
    {
        return static::SMART_CMS_TOOL_SET_NAMES;
    }

    /**
     * Specification:
     * - Returns the error code used when an AI provider request fails.
     *
     * @api
     */
    public function getErrorCodeAiProviderRequestError(): string
    {
        return static::ERROR_CODE_AI_PROVIDER_REQUEST_ERROR;
    }

    /**
     * Specification:
     * - Returns the error message template used when an AI provider request fails, with a placeholder for the operation name.
     *
     * @api
     */
    public function getErrorMessageAiProviderRequestErrorTemplate(): string
    {
        return static::ERROR_MESSAGE_AI_PROVIDER_REQUEST_ERROR_TEMPLATE;
    }

    /**
     * Specification:
     * - Returns true if Smart Product Management AI features are visible in the product form.
     *
     * @api
     */
    public function isSmartProductManagementEnabled(): bool
    {
        return true;
    }

    /**
     * Specification:
     * - Returns the URL schemes accepted when downloading an image. All other schemes are rejected to prevent SSRF via wrappers like file:// or phar://.
     *
     * @api
     *
     * @return array<string>
     */
    public function getAllowedImageUrlSchemes(): array
    {
        return static::ALLOWED_IMAGE_URL_SCHEMES;
    }

    /**
     * Specification:
     * - Returns the media types accepted when downloading an image. The downloaded bytes must match one of these types.
     *
     * @api
     *
     * @return array<string>
     */
    public function getImageFetchAllowedMediaTypes(): array
    {
        return static::IMAGE_FETCH_ALLOWED_MEDIA_TYPES;
    }

    /**
     * Specification:
     * - Returns the maximum size in bytes of a knowledge document.
     *
     * @api
     */
    public function getKnowledgeDocumentMaxFileSize(): int
    {
        return static::KNOWLEDGE_DOCUMENT_MAX_FILE_SIZE_BYTES;
    }

    /**
     * Specification:
     * - Returns the number of attempts to index a document after temporary failures. The document is marked as failed after the last attempt.
     *
     * @api
     */
    public function getKnowledgeDocumentIndexMaxAttempts(): int
    {
        return static::KNOWLEDGE_DOCUMENT_INDEX_MAX_ATTEMPTS;
    }

    /**
     * Specification:
     * - Returns the timeout in seconds of a knowledge document download.
     *
     * @api
     */
    public function getKnowledgeDocumentDownloadTimeout(): int
    {
        return static::KNOWLEDGE_DOCUMENT_DOWNLOAD_TIMEOUT_SECONDS;
    }

    /**
     * Specification:
     * - Returns the number of messages the `knowledge_document.index` queue worker reads in one chunk.
     *
     * @api
     */
    public function getKnowledgeDocumentIndexQueueChunkSize(): int
    {
        return static::KNOWLEDGE_DOCUMENT_INDEX_QUEUE_CHUNK_SIZE;
    }

    /**
     * Specification:
     * - Returns the number of sources read in one page during a knowledge document re-index.
     *
     * @api
     */
    public function getKnowledgeDocumentReindexPageSize(): int
    {
        return static::KNOWLEDGE_DOCUMENT_REINDEX_PAGE_SIZE;
    }

    /**
     * Specification:
     * - Returns the number of `processing` documents read in one page during a knowledge document status refresh.
     *
     * @api
     */
    public function getKnowledgeDocumentStatusRefreshPageSize(): int
    {
        return static::KNOWLEDGE_DOCUMENT_STATUS_REFRESH_PAGE_SIZE;
    }

    /**
     * Specification:
     * - Returns the `mediaExtractionConfiguration` of the custom data source.
     * - Enables the image extraction by default: the knowledge base indexes the content of standalone image files and of the images in PDF, Word and PowerPoint files.
     * - The setup adds the value when it creates the data source, and updates an existing data source that does not have it.
     * - An empty array keeps the media extraction of the data source unchanged.
     *
     * @api
     *
     * @return array<string, mixed>
     */
    public function getBedrockKnowledgeBaseMediaExtractionConfiguration(): array
    {
        return static::BEDROCK_KNOWLEDGE_BASE_MEDIA_EXTRACTION_CONFIGURATION;
    }

    /**
     * Specification:
     * - Returns the maximum size in bytes of a document that is sent inline to the Amazon Bedrock knowledge base.
     *
     * @api
     */
    public function getBedrockKnowledgeBaseMaxInlineDocumentSize(): int
    {
        return static::BEDROCK_KNOWLEDGE_BASE_MAX_INLINE_DOCUMENT_SIZE_BYTES;
    }

    /**
     * Specification:
     * - Returns the MIME types that are sent as inline text. Other MIME types are sent as inline bytes.
     *
     * @api
     *
     * @return array<string>
     */
    public function getBedrockKnowledgeBaseInlineTextMimeTypes(): array
    {
        return static::BEDROCK_KNOWLEDGE_BASE_INLINE_TEXT_MIME_TYPES;
    }

    /**
     * Specification:
     * - Returns how many times the knowledge store setup reads the status of the knowledge base or the data source before it fails.
     *
     * @api
     */
    public function getBedrockKnowledgeBaseSetupStatusCheckAttempts(): int
    {
        return static::BEDROCK_KNOWLEDGE_BASE_SETUP_STATUS_CHECK_ATTEMPTS;
    }

    /**
     * Specification:
     * - Returns the wait time in seconds between two status reads of the knowledge store setup.
     *
     * @api
     */
    public function getBedrockKnowledgeBaseSetupStatusCheckInterval(): int
    {
        return static::BEDROCK_KNOWLEDGE_BASE_SETUP_STATUS_CHECK_INTERVAL_SECONDS;
    }

    /**
     * Specification:
     * - Returns the AWS region of the Amazon Bedrock knowledge base.
     *
     * @api
     */
    public function getBedrockKnowledgeBaseAwsRegion(): string
    {
        return $this->getSharedConfig()->getBedrockKnowledgeBaseAwsRegion();
    }

    /**
     * Specification:
     * - Returns the constructor arguments of the AWS SDK client of the Amazon Bedrock knowledge base.
     *
     * @api
     *
     * @return array<string, mixed>
     */
    public function getBedrockKnowledgeBaseAwsClientConfiguration(): array
    {
        return $this->getSharedConfig()->getBedrockKnowledgeBaseAwsClientConfiguration();
    }

    /**
     * Specification:
     * - Returns the configured ID of the Amazon Bedrock knowledge base, or an empty string.
     *
     * @api
     */
    public function getBedrockKnowledgeBaseId(): string
    {
        return $this->getSharedConfig()->getBedrockKnowledgeBaseId();
    }

    /**
     * Specification:
     * - Returns the configured IDs of the custom data sources of the Amazon Bedrock knowledge base, keyed by knowledge document source type.
     *
     * @api
     *
     * @return array<string, string>
     */
    public function getBedrockKnowledgeBaseDataSourceIds(): array
    {
        return $this->getSharedConfig()->getBedrockKnowledgeBaseDataSourceIds();
    }

    /**
     * Specification:
     * - Returns the data import configuration of the product attachment knowledge selection.
     *
     * @api
     */
    public function getProductAttachmentKnowledgeSelectionDataImporterConfiguration(): DataImporterDataSourceConfigurationTransfer
    {
        return (new DataImporterDataSourceConfigurationTransfer())
            ->setImportType(static::IMPORT_TYPE_PRODUCT_ATTACHMENT_KNOWLEDGE_SELECTION)
            ->setFileName(static::PRODUCT_ATTACHMENT_KNOWLEDGE_SELECTION_IMPORT_FILE_NAME)
            ->setModuleName(static::MODULE_NAME)
            ->setDirectory(static::PRODUCT_ATTACHMENT_KNOWLEDGE_SELECTION_IMPORT_DIRECTORY);
    }
}
