<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerFeature\Client\AiCommerce;

use Aws\BedrockAgentRuntime\BedrockAgentRuntimeClient;
use Spryker\Client\AiFoundation\AiFoundationClientInterface;
use Spryker\Client\AvailabilityStorage\AvailabilityStorageClientInterface;
use Spryker\Client\Catalog\CatalogClientInterface;
use Spryker\Client\CategoryStorage\CategoryStorageClientInterface;
use Spryker\Client\CmsStorage\CmsStorageClientInterface;
use Spryker\Client\Currency\CurrencyClientInterface;
use Spryker\Client\GlossaryStorage\GlossaryStorageClientInterface;
use Spryker\Client\Kernel\AbstractFactory;
use Spryker\Client\Locale\LocaleClientInterface;
use Spryker\Client\MerchantStorage\MerchantStorageClientInterface;
use Spryker\Client\Money\MoneyClientInterface;
use Spryker\Client\Permission\PermissionClientInterface;
use Spryker\Client\Price\PriceClientInterface;
use Spryker\Client\PriceProduct\PriceProductClientInterface;
use Spryker\Client\PriceProductStorage\PriceProductStorageClientInterface;
use Spryker\Client\ProductAlternativeStorage\ProductAlternativeStorageClientInterface;
use Spryker\Client\ProductAttachmentStorage\ProductAttachmentStorageClientInterface;
use Spryker\Client\ProductBundleStorage\ProductBundleStorageClientInterface;
use Spryker\Client\ProductCategoryStorage\ProductCategoryStorageClientInterface;
use Spryker\Client\ProductDiscontinuedStorage\ProductDiscontinuedStorageClientInterface;
use Spryker\Client\ProductImageStorage\ProductImageStorageClientInterface;
use Spryker\Client\ProductLabelStorage\ProductLabelStorageClientInterface;
use Spryker\Client\ProductOfferStorage\ProductOfferStorageClientInterface;
use Spryker\Client\ProductOptionStorage\ProductOptionStorageClientInterface;
use Spryker\Client\ProductRelationStorage\ProductRelationStorageClientInterface;
use Spryker\Client\ProductReviewStorage\ProductReviewStorageClientInterface;
use Spryker\Client\ProductSetPageSearch\ProductSetPageSearchClientInterface;
use Spryker\Client\ProductSetStorage\ProductSetStorageClientInterface;
use Spryker\Client\ProductStorage\ProductStorageClientInterface;
use Spryker\Client\Storage\StorageClientInterface;
use Spryker\Client\Store\StoreClientInterface;
use SprykerFeature\Client\AiCommerce\BedrockKnowledgeBase\Mapper\BedrockKnowledgeBasePassageMapper;
use SprykerFeature\Client\AiCommerce\BedrockKnowledgeBase\Mapper\BedrockKnowledgeBasePassageMapperInterface;
use SprykerFeature\Client\AiCommerce\BedrockKnowledgeBase\Query\BedrockKnowledgeBaseRetrievalFilterBuilder;
use SprykerFeature\Client\AiCommerce\BedrockKnowledgeBase\Query\BedrockKnowledgeBaseRetrievalFilterBuilderInterface;
use SprykerFeature\Client\AiCommerce\BedrockKnowledgeBase\Reader\BedrockKnowledgeBasePassageReader;
use SprykerFeature\Client\AiCommerce\BedrockKnowledgeBase\Reader\BedrockKnowledgeBasePassageReaderInterface;
use SprykerFeature\Client\AiCommerce\BedrockKnowledgeBase\Reader\BedrockKnowledgeBaseReferenceReader;
use SprykerFeature\Client\AiCommerce\BedrockKnowledgeBase\Reader\BedrockKnowledgeBaseReferenceReaderInterface;
use SprykerFeature\Client\AiCommerce\Dependency\KnowledgeSearch\KnowledgeSearchPluginInterface;
use SprykerFeature\Client\AiCommerce\KnowledgeDocument\KnowledgeDocumentPassageFilter;
use SprykerFeature\Client\AiCommerce\KnowledgeDocument\KnowledgeDocumentPassageFilterInterface;
use SprykerFeature\Client\AiCommerce\KnowledgeDocument\KnowledgeDocumentScopeResolver;
use SprykerFeature\Client\AiCommerce\KnowledgeDocument\KnowledgeDocumentScopeResolverInterface;
use SprykerFeature\Client\AiCommerce\KnowledgeDocument\KnowledgeDocumentSearcher;
use SprykerFeature\Client\AiCommerce\KnowledgeDocument\KnowledgeDocumentSearcherInterface;
use SprykerFeature\Client\AiCommerce\KnowledgeDocument\KnowledgeDocumentSearchRequestValidator;
use SprykerFeature\Client\AiCommerce\KnowledgeDocument\KnowledgeDocumentSearchRequestValidatorInterface;
use SprykerFeature\Client\AiCommerce\KnowledgeDocument\KnowledgeDocumentSearchResultBuilder;
use SprykerFeature\Client\AiCommerce\KnowledgeDocument\KnowledgeDocumentSearchResultBuilderInterface;
use SprykerFeature\Client\AiCommerce\KnowledgeDocument\KnowledgeDocumentUrlSanitizer;
use SprykerFeature\Client\AiCommerce\KnowledgeDocument\KnowledgeDocumentUrlSanitizerInterface;
use SprykerFeature\Client\AiCommerce\ProductAttachmentKnowledgeDocument\ProductAttachmentDocumentScopeResolver;
use SprykerFeature\Client\AiCommerce\ProductAttachmentKnowledgeDocument\ProductAttachmentDocumentScopeResolverInterface;
use SprykerFeature\Client\AiCommerce\SearchByImage\AiSearchByImageTermResolver;
use SprykerFeature\Client\AiCommerce\SearchByImage\AiSearchByImageTermResolverInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Action\ActionItemOfferResolver;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Action\ActionItemOfferResolverInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Agent\AgentSelector;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Agent\AgentSelectorInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Agent\ProductDiscoveryChatRequestExpander;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Agent\ProductDiscoveryChatRequestExpanderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Agent\ProductDiscoveryToolNameResolver;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Agent\ProductDiscoveryToolNameResolverInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Attachment\AttachmentValidator;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Attachment\AttachmentValidatorInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Category\CategoryNodeNameReader;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Category\CategoryNodeNameReaderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Category\CategoryTreeFormatter;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Category\CategoryTreeFormatterInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Choice\ChoiceOfferReader;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Choice\ChoiceOfferReaderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Choice\ChoiceOfferRegistry;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Choice\ChoiceOfferRegistryInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Comparison\ComparisonRegistry;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Comparison\ComparisonRegistryInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Comparison\ProductComparisonAttributeCollector;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Comparison\ProductComparisonAttributeCollectorInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Comparison\ProductComparisonBuilder;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Comparison\ProductComparisonBuilderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Conversation\ConversationCollectionDeleter;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Conversation\ConversationCollectionDeleterInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Conversation\ConversationCollectionReader;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Conversation\ConversationCollectionReaderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Conversation\ConversationMessageCollectionReader;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Conversation\ConversationMessageCollectionReaderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Conversation\ConversationMessageExtractor;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Conversation\ConversationMessageExtractorInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Conversation\ConversationReferenceDeriver;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Conversation\ConversationReferenceDeriverInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Conversation\ShownProductReader;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Conversation\ShownProductReaderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Conversation\ShownProductRegistry;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Conversation\ShownProductRegistryInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Document\DocumentSearchReader;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Document\DocumentSearchReaderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Document\DocumentToolArgumentMapper;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Document\DocumentToolArgumentMapperInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Document\KnowledgeSourceDisplayReader;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Document\KnowledgeSourceDisplayReaderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Gate\StorefrontAssistantFeatureGate;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Gate\StorefrontAssistantFeatureGateInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Mapper\StorefrontAssistantProductMapper;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Mapper\StorefrontAssistantProductMapperInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Mapper\StorefrontAssistantRequestMapper;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Mapper\StorefrontAssistantRequestMapperInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Mapper\StorefrontAssistantStoreUrlMapper;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Mapper\StorefrontAssistantStoreUrlMapperInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\PageContext\PageContextProductResolver;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\PageContext\PageContextProductResolverInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Price\StorefrontAssistantPriceFormatter;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Price\StorefrontAssistantPriceFormatterInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Product\DisplayProductReader;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Product\DisplayProductReaderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Product\DisplayProductReasonResolver;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Product\DisplayProductReasonResolverInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Product\PriceOutlierMarker;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Product\PriceOutlierMarkerInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Product\PriceProductProductExpander;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Product\ProductAbstractIdResolver;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Product\ProductAbstractIdResolverInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Product\ProductCollectionExpander;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Product\ProductCollectionExpanderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Product\ProductExpanderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Product\ProductImageProductExpander;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Product\ProductLabelProductExpander;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Product\ProductStorageProductExpander;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Product\StoreUrlProductExpander;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Product\ToolResultProductEnricher;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Product\ToolResultProductEnricherInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Product\ToolResultProductExpander;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Product\ToolResultProductExpanderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ProductDetails\MerchantProductOfferBuilder;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ProductDetails\MerchantProductOfferBuilderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ProductDetails\ProductAttributeDetailsExpander;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ProductDetails\ProductAvailabilityDetailsExpander;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ProductDetails\ProductBundleDetailsExpander;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ProductDetails\ProductDetailsExpanderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ProductDetails\ProductDetailsReader;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ProductDetails\ProductDetailsReaderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ProductDetails\ProductDiscontinuedDetailsExpander;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ProductDetails\ProductOfferDetailsExpander;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ProductDetails\ProductOptionDetailsExpander;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ProductDetails\ProductReviewDetailsExpander;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ProductDetails\ProductVolumePriceDetailsExpander;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ProductRelation\ProductRelationIdReader;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ProductRelation\ProductRelationIdReaderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ProductRelation\ProductRelationReader;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ProductRelation\ProductRelationReaderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ProductRelation\RelatedProductCategoryFilter;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ProductRelation\RelatedProductCategoryFilterInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ProductSet\ProductSetReader;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ProductSet\ProductSetReaderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Prompt\PageContextSystemPromptComposer;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Prompt\PageContextSystemPromptComposerInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Prompt\ProductDiscoveryPromptRequestBuilder;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Prompt\ProductDiscoveryPromptRequestBuilderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\CatalogSearchArgumentResolver;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\CatalogSearchArgumentResolverInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\CatalogSearchPageResolver;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\CatalogSearchPageResolverInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\CatalogSearchRangeFinder;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\CatalogSearchRangeFinderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\CatalogSearchReader;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\CatalogSearchReaderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\CatalogSearchRefinementMapper;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\CatalogSearchRefinementMapperInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\CatalogSearchResultExpander;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\CatalogSearchResultExpanderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\CatalogSearchResultMapper;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\CatalogSearchResultMapperInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\CatalogSearchResultRegistry;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\CatalogSearchResultRegistryInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\CatalogSearchZeroResultAnalyzer;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\CatalogSearchZeroResultAnalyzerInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\CatalogSuggestionReader;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\CatalogSuggestionReaderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\DisplayProductRefinementExpander;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\DisplayProductRefinementExpanderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\ProductLabelNameResolver;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\ProductLabelNameResolverInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\RefinementChipBuilder;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\RefinementChipBuilderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\SearchFilterConfigReader;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\SearchFilterConfigReaderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\SearchResultDataExtractor;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\SearchResultDataExtractorInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\SeeAllLinkBuilder;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\SeeAllLinkBuilderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\SuggestionResultFormatter;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Search\SuggestionResultFormatterInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Setup\SetupProposalBuilder;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Setup\SetupProposalBuilderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ShopPage\ShopPageReader;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ShopPage\ShopPageReaderInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ShopPage\ShopPageTextExtractor;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\ShopPage\ShopPageTextExtractorInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Storage\ConversationStorage;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Storage\ConversationStorageInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\StorefrontAssistantChatStreamer;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\StorefrontAssistantChatStreamerInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Tool\ToolArgumentNormalizer;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Tool\ToolArgumentNormalizerInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Translation\StorefrontAssistantTranslator;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Translation\StorefrontAssistantTranslatorInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Validator\ConversationReferenceValidator;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Validator\ConversationReferenceValidatorInterface;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Validator\StorefrontAssistantChatRequestValidator;
use SprykerFeature\Client\AiCommerce\StorefrontAssistant\Validator\StorefrontAssistantChatRequestValidatorInterface;
use SprykerFeature\Shared\AiCommerce\Conversation\RegeneratedPromptMarker;
use SprykerFeature\Shared\AiCommerce\Stream\MessageStreamer;
use SprykerFeature\Shared\AiCommerce\Stream\MessageStreamerInterface;
use SprykerFeature\Shared\AiCommerce\Stream\StreamBlockTracker;
use SprykerFeature\Shared\AiCommerce\Stream\StreamBlockTrackerInterface;
use SprykerFeature\Shared\AiCommerce\Stream\StreamEventEmitter;
use SprykerFeature\Shared\AiCommerce\Stream\StreamEventEmitterInterface;
use SprykerFeature\Shared\AiCommerce\Stream\ToolCallEventStreamer;
use SprykerFeature\Shared\AiCommerce\Stream\ToolCallEventStreamerInterface;
use SprykerFeature\Shared\AiCommerce\Stream\ToolCallIdResolver;
use SprykerFeature\Shared\AiCommerce\Stream\ToolCallIdResolverInterface;

/**
 * @method \SprykerFeature\Client\AiCommerce\AiCommerceConfig getConfig()
 *
 * @SuppressWarnings("PHPMD.ExcessiveClassComplexity")
 * @SuppressWarnings("PHPMD.TooManyMethods")
 * @SuppressWarnings("PHPMD.ExcessiveClassLength")
 */
class AiCommerceFactory extends AbstractFactory
{
    public function createAiSearchByImageTermResolver(): AiSearchByImageTermResolverInterface
    {
        return new AiSearchByImageTermResolver(
            $this->getAiFoundationClient(),
            $this->getConfig(),
        );
    }

    public function createStorefrontAssistantFeatureGate(): StorefrontAssistantFeatureGateInterface
    {
        return new StorefrontAssistantFeatureGate($this->getConfig());
    }

    public function createStreamEventEmitter(): StreamEventEmitterInterface
    {
        return new StreamEventEmitter();
    }

    public function createStreamBlockTracker(): StreamBlockTrackerInterface
    {
        return new StreamBlockTracker($this->createStreamEventEmitter());
    }

    public function createMessageStreamer(): MessageStreamerInterface
    {
        return new MessageStreamer(
            $this->createStreamEventEmitter(),
            $this->createStreamBlockTracker(),
        );
    }

    public function createToolCallIdResolver(): ToolCallIdResolverInterface
    {
        return new ToolCallIdResolver();
    }

    public function createToolCallEventStreamer(): ToolCallEventStreamerInterface
    {
        return new ToolCallEventStreamer(
            $this->createStreamEventEmitter(),
            $this->createStreamBlockTracker(),
            $this->createToolCallIdResolver(),
            $this->getConfig()->getStorefrontAssistantSseAiConfigurationNames(),
            $this->getConfig()->getStorefrontAssistantCustomerFacingToolNames(),
            [
                $this->createDisplayProductRefinementExpander(),
                $this->createToolResultProductEnricher(),
            ],
        );
    }

    public function createStorefrontAssistantChatStreamer(): StorefrontAssistantChatStreamerInterface
    {
        return new StorefrontAssistantChatStreamer(
            $this->createStorefrontAssistantChatRequestValidator(),
            $this->createConversationStorage(),
            $this->createAgentSelector(),
            $this->createMessageStreamer(),
            $this->createStorefrontAssistantTranslator(),
            $this->createShownProductRegistry(),
            $this->createCatalogSearchResultRegistry(),
            $this->createChoiceOfferRegistry(),
            $this->createComparisonRegistry(),
        );
    }

    public function createStorefrontAssistantChatRequestValidator(): StorefrontAssistantChatRequestValidatorInterface
    {
        return new StorefrontAssistantChatRequestValidator(
            $this->createStorefrontAssistantFeatureGate(),
            $this->createStorefrontAssistantAttachmentValidator(),
            $this->createConversationReferenceValidator(),
            $this->getConfig(),
        );
    }

    public function createConversationReferenceValidator(): ConversationReferenceValidatorInterface
    {
        return new ConversationReferenceValidator($this->getConfig());
    }

    public function createStorefrontAssistantTranslator(): StorefrontAssistantTranslatorInterface
    {
        return new StorefrontAssistantTranslator(
            $this->getGlossaryStorageClient(),
            $this->getLocaleClient(),
        );
    }

    public function getGlossaryStorageClient(): GlossaryStorageClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_GLOSSARY_STORAGE);
    }

    public function createStorefrontAssistantAttachmentValidator(): AttachmentValidatorInterface
    {
        return new AttachmentValidator($this->getConfig());
    }

    public function createAgentSelector(): AgentSelectorInterface
    {
        return new AgentSelector(
            $this->createStorefrontAssistantFeatureGate(),
            $this->getStorefrontAssistantAgentPlugins(),
            $this->createStorefrontAssistantTranslator(),
        );
    }

    public function createToolResultProductExpander(): ToolResultProductExpanderInterface
    {
        return new ToolResultProductExpander(
            $this->createStorefrontAssistantProductMapper(),
            $this->createProductCollectionExpander(),
        );
    }

    public function createToolResultProductEnricher(): ToolResultProductEnricherInterface
    {
        return new ToolResultProductEnricher($this->createToolResultProductExpander());
    }

    public function createStorefrontAssistantProductMapper(): StorefrontAssistantProductMapperInterface
    {
        return new StorefrontAssistantProductMapper();
    }

    public function createProductCollectionExpander(): ProductCollectionExpanderInterface
    {
        return new ProductCollectionExpander(
            $this->getProductExpanders(),
            $this->getStorefrontAssistantProductCollectionExpanderPlugins(),
            $this->getStoreClient(),
            $this->getLocaleClient(),
        );
    }

    /**
     * @return array<\SprykerFeature\Client\AiCommerce\StorefrontAssistant\Product\ProductExpanderInterface>
     */
    public function getProductExpanders(): array
    {
        return [
            $this->createProductStorageProductExpander(),
            $this->createProductLabelProductExpander(),
            $this->createProductImageProductExpander(),
            $this->createPriceProductProductExpander(),
            $this->createStoreUrlProductExpander(),
        ];
    }

    public function createProductStorageProductExpander(): ProductExpanderInterface
    {
        return new ProductStorageProductExpander($this->getProductStorageClient());
    }

    public function createProductLabelProductExpander(): ProductExpanderInterface
    {
        return new ProductLabelProductExpander($this->getProductLabelStorageClient());
    }

    public function createProductImageProductExpander(): ProductExpanderInterface
    {
        return new ProductImageProductExpander($this->getProductImageStorageClient());
    }

    public function createStoreUrlProductExpander(): ProductExpanderInterface
    {
        return new StoreUrlProductExpander($this->createStorefrontAssistantStoreUrlMapper());
    }

    public function createStorefrontAssistantStoreUrlMapper(): StorefrontAssistantStoreUrlMapperInterface
    {
        return new StorefrontAssistantStoreUrlMapper(
            $this->getStoreClient(),
            $this->getConfig()->isStorefrontAssistantStoreRoutingEnabled(),
        );
    }

    public function createPriceProductProductExpander(): ProductExpanderInterface
    {
        return new PriceProductProductExpander(
            $this->getPriceProductStorageClient(),
            $this->getProductOfferStorageClient(),
            $this->getMoneyClient(),
            $this->getPriceClient(),
            $this->getCurrencyClient(),
            $this->getPriceProductClient(),
        );
    }

    public function createPageContextSystemPromptComposer(): PageContextSystemPromptComposerInterface
    {
        return new PageContextSystemPromptComposer($this->createCategoryTreeFormatter(), $this->getConfig());
    }

    public function createPageContextProductResolver(): PageContextProductResolverInterface
    {
        return new PageContextProductResolver(
            $this->createProductAbstractIdResolver(),
            $this->getProductStorageClient(),
            $this->getProductLabelStorageClient(),
            $this->getStoreClient(),
        );
    }

    public function createProductAbstractIdResolver(): ProductAbstractIdResolverInterface
    {
        return new ProductAbstractIdResolver($this->getProductStorageClient());
    }

    public function createSearchFilterConfigReader(): SearchFilterConfigReaderInterface
    {
        return new SearchFilterConfigReader($this->getSearchConfigExpanderPlugins());
    }

    public function createSuggestionResultFormatter(): SuggestionResultFormatterInterface
    {
        return new SuggestionResultFormatter($this->createStorefrontAssistantStoreUrlMapper());
    }

    public function createCatalogSearchReader(): CatalogSearchReaderInterface
    {
        return new CatalogSearchReader(
            $this->getCatalogClient(),
            $this->createToolArgumentNormalizer(),
            $this->createCatalogSearchArgumentResolver(),
            $this->createCatalogSearchResultMapper(),
            $this->createSearchFilterConfigReader(),
            $this->createCatalogSearchZeroResultAnalyzer(),
            $this->createShownProductRegistry(),
            $this->createCatalogSearchResultRegistry(),
            $this->createCatalogSearchResultExpander(),
        );
    }

    public function createCatalogSearchResultExpander(): CatalogSearchResultExpanderInterface
    {
        return new CatalogSearchResultExpander(
            $this->createToolResultProductExpander(),
            $this->createPriceOutlierMarker(),
        );
    }

    public function createCatalogSearchResultRegistry(): CatalogSearchResultRegistryInterface
    {
        return new CatalogSearchResultRegistry();
    }

    public function createRefinementChipBuilder(): RefinementChipBuilderInterface
    {
        return new RefinementChipBuilder(
            $this->createCatalogSearchArgumentResolver(),
            $this->createStorefrontAssistantPriceFormatter(),
            $this->getCategoryStorageClient(),
            $this->getLocaleClient(),
            $this->getStoreClient(),
        );
    }

    public function createDisplayProductRefinementExpander(): DisplayProductRefinementExpanderInterface
    {
        return new DisplayProductRefinementExpander(
            $this->createCatalogSearchResultRegistry(),
            $this->createRefinementChipBuilder(),
            $this->createSeeAllLinkBuilder(),
            $this->getConfig()->getStorefrontAssistantMaxRefinementChips(),
        );
    }

    public function createSeeAllLinkBuilder(): SeeAllLinkBuilderInterface
    {
        return new SeeAllLinkBuilder(
            $this->getCategoryStorageClient(),
            $this->getLocaleClient(),
            $this->getStoreClient(),
            DisplayProductReader::MAX_PRODUCTS,
            $this->createStorefrontAssistantStoreUrlMapper(),
        );
    }

    public function createCatalogSearchZeroResultAnalyzer(): CatalogSearchZeroResultAnalyzerInterface
    {
        return new CatalogSearchZeroResultAnalyzer($this->createCatalogSearchArgumentResolver());
    }

    public function createCatalogSearchArgumentResolver(): CatalogSearchArgumentResolverInterface
    {
        return new CatalogSearchArgumentResolver(
            $this->createCatalogSearchPageResolver(),
            $this->createProductLabelNameResolver(),
        );
    }

    public function createProductLabelNameResolver(): ProductLabelNameResolverInterface
    {
        return new ProductLabelNameResolver(
            $this->getProductLabelStorageClient(),
            $this->getLocaleClient(),
            $this->getStoreClient(),
        );
    }

    public function createCatalogSearchPageResolver(): CatalogSearchPageResolverInterface
    {
        return new CatalogSearchPageResolver();
    }

    public function createCatalogSearchResultMapper(): CatalogSearchResultMapperInterface
    {
        return new CatalogSearchResultMapper(
            $this->createCatalogSearchRefinementMapper(),
            $this->createCatalogSearchPageResolver(),
            $this->createSearchResultDataExtractor(),
            $this->createCatalogSearchZeroResultAnalyzer(),
            $this->createCategoryNodeNameReader(),
        );
    }

    public function createPriceOutlierMarker(): PriceOutlierMarkerInterface
    {
        return new PriceOutlierMarker($this->getConfig()->getStorefrontAssistantPriceOutlierFactor());
    }

    public function createCatalogSearchRefinementMapper(): CatalogSearchRefinementMapperInterface
    {
        return new CatalogSearchRefinementMapper(
            $this->createCatalogSearchArgumentResolver(),
            $this->createSearchResultDataExtractor(),
            $this->createCatalogSearchRangeFinder(),
        );
    }

    public function createCatalogSearchRangeFinder(): CatalogSearchRangeFinderInterface
    {
        return new CatalogSearchRangeFinder(
            $this->createSearchResultDataExtractor(),
            $this->createStorefrontAssistantPriceFormatter(),
        );
    }

    public function createCategoryNodeNameReader(): CategoryNodeNameReaderInterface
    {
        return new CategoryNodeNameReader(
            $this->getCategoryStorageClient(),
            $this->getLocaleClient(),
            $this->getStoreClient(),
        );
    }

    public function createStorefrontAssistantPriceFormatter(): StorefrontAssistantPriceFormatterInterface
    {
        return new StorefrontAssistantPriceFormatter(
            $this->getMoneyClient(),
            $this->getCurrencyClient(),
        );
    }

    public function createSearchResultDataExtractor(): SearchResultDataExtractorInterface
    {
        return new SearchResultDataExtractor();
    }

    public function createCatalogSuggestionReader(): CatalogSuggestionReaderInterface
    {
        return new CatalogSuggestionReader(
            $this->getCatalogClient(),
            $this->createSuggestionResultFormatter(),
            $this->createToolArgumentNormalizer(),
        );
    }

    public function createDisplayProductReader(): DisplayProductReaderInterface
    {
        return new DisplayProductReader(
            $this->createToolResultProductExpander(),
            $this->createToolArgumentNormalizer(),
            $this->createShownProductRegistry(),
            $this->createDisplayProductReasonResolver(),
            $this->createPriceOutlierMarker(),
            $this->createCatalogSearchResultRegistry(),
            $this->createComparisonRegistry(),
        );
    }

    public function createDisplayProductReasonResolver(): DisplayProductReasonResolverInterface
    {
        return new DisplayProductReasonResolver();
    }

    public function createProductDetailsReader(): ProductDetailsReaderInterface
    {
        return new ProductDetailsReader(
            $this->createToolArgumentNormalizer(),
            $this->createProductAbstractIdResolver(),
            $this->getProductStorageClient(),
            $this->createToolResultProductExpander(),
            $this->getStoreClient(),
            $this->getLocaleClient(),
            $this->getProductDetailsExpanders(),
        );
    }

    /**
     * @return array<\SprykerFeature\Client\AiCommerce\StorefrontAssistant\ProductDetails\ProductDetailsExpanderInterface>
     */
    public function getProductDetailsExpanders(): array
    {
        return [
            $this->createProductAttributeDetailsExpander(),
            $this->createProductDiscontinuedDetailsExpander(),
            $this->createProductAvailabilityDetailsExpander(),
            $this->createProductOptionDetailsExpander(),
            $this->createProductOfferDetailsExpander(),
            $this->createProductReviewDetailsExpander(),
            $this->createProductBundleDetailsExpander(),
            $this->createProductVolumePriceDetailsExpander(),
        ];
    }

    public function createProductVolumePriceDetailsExpander(): ProductDetailsExpanderInterface
    {
        return new ProductVolumePriceDetailsExpander(
            $this->getPriceProductStorageClient(),
            $this->getPermissionClient(),
            $this->createStorefrontAssistantPriceFormatter(),
            $this->createActionItemOfferResolver(),
        );
    }

    public function createProductBundleDetailsExpander(): ProductDetailsExpanderInterface
    {
        return new ProductBundleDetailsExpander(
            $this->getProductBundleStorageClient(),
            $this->getProductStorageClient(),
            $this->createStorefrontAssistantStoreUrlMapper(),
        );
    }

    public function createProductSetReader(): ProductSetReaderInterface
    {
        return new ProductSetReader(
            $this->getProductSetPageSearchClient(),
            $this->getProductSetStorageClient(),
            $this->getProductStorageClient(),
            $this->getStoreClient(),
            $this->getLocaleClient(),
            $this->createStorefrontAssistantStoreUrlMapper(),
        );
    }

    public function createProductReviewDetailsExpander(): ProductDetailsExpanderInterface
    {
        return new ProductReviewDetailsExpander($this->getProductReviewStorageClient());
    }

    public function createChoiceOfferReader(): ChoiceOfferReaderInterface
    {
        return new ChoiceOfferReader(
            $this->createToolArgumentNormalizer(),
            $this->createChoiceOfferRegistry(),
        );
    }

    public function createChoiceOfferRegistry(): ChoiceOfferRegistryInterface
    {
        return new ChoiceOfferRegistry();
    }

    public function createSetupProposalBuilder(): SetupProposalBuilderInterface
    {
        return new SetupProposalBuilder(
            $this->createToolResultProductExpander(),
            $this->createToolArgumentNormalizer(),
            $this->createShownProductRegistry(),
            $this->createStorefrontAssistantPriceFormatter(),
            $this->createDisplayProductReasonResolver(),
        );
    }

    public function createActionItemOfferResolver(): ActionItemOfferResolverInterface
    {
        return new ActionItemOfferResolver($this->getProductOfferStorageClient());
    }

    public function createProductDiscoveryChatRequestExpander(): ProductDiscoveryChatRequestExpanderInterface
    {
        return new ProductDiscoveryChatRequestExpander(
            $this->getLocaleClient(),
            $this->createPageContextProductResolver(),
        );
    }

    public function createProductDiscoveryToolNameResolver(): ProductDiscoveryToolNameResolverInterface
    {
        return new ProductDiscoveryToolNameResolver();
    }

    public function createProductComparisonBuilder(): ProductComparisonBuilderInterface
    {
        return new ProductComparisonBuilder(
            $this->createToolArgumentNormalizer(),
            $this->createProductDetailsReader(),
            $this->getGlossaryStorageClient(),
            $this->getLocaleClient(),
            $this->createComparisonRegistry(),
            $this->createStorefrontAssistantStoreUrlMapper(),
            $this->getConfig()->isStorefrontAssistantProductComparisonPageEnabled(),
            $this->createProductComparisonAttributeCollector(),
        );
    }

    public function createProductComparisonAttributeCollector(): ProductComparisonAttributeCollectorInterface
    {
        return new ProductComparisonAttributeCollector();
    }

    public function createComparisonRegistry(): ComparisonRegistryInterface
    {
        return new ComparisonRegistry();
    }

    public function createProductAttributeDetailsExpander(): ProductDetailsExpanderInterface
    {
        return new ProductAttributeDetailsExpander();
    }

    public function createProductDiscontinuedDetailsExpander(): ProductDetailsExpanderInterface
    {
        return new ProductDiscontinuedDetailsExpander(
            $this->getProductDiscontinuedStorageClient(),
            $this->getProductAlternativeStorageClient(),
        );
    }

    public function createProductAvailabilityDetailsExpander(): ProductDetailsExpanderInterface
    {
        return new ProductAvailabilityDetailsExpander($this->getAvailabilityStorageClient());
    }

    public function createProductOptionDetailsExpander(): ProductDetailsExpanderInterface
    {
        return new ProductOptionDetailsExpander(
            $this->getProductOptionStorageClient(),
            $this->getGlossaryStorageClient(),
            $this->createStorefrontAssistantPriceFormatter(),
        );
    }

    public function createProductOfferDetailsExpander(): ProductDetailsExpanderInterface
    {
        return new ProductOfferDetailsExpander(
            $this->getProductOfferStorageClient(),
            $this->getPermissionClient(),
            $this->createStorefrontAssistantPriceFormatter(),
            $this->createMerchantProductOfferBuilder(),
        );
    }

    public function createMerchantProductOfferBuilder(): MerchantProductOfferBuilderInterface
    {
        return new MerchantProductOfferBuilder(
            $this->getPriceProductStorageClient(),
            $this->getMerchantStorageClient(),
            $this->createStorefrontAssistantPriceFormatter(),
        );
    }

    public function createProductRelationReader(): ProductRelationReaderInterface
    {
        return new ProductRelationReader(
            $this->createToolArgumentNormalizer(),
            $this->createProductRelationIdReader(),
            $this->getProductStorageClient(),
            $this->getProductCategoryStorageClient(),
            $this->createToolResultProductExpander(),
            $this->createCatalogSearchReader(),
            $this->getStoreClient(),
            $this->getLocaleClient(),
            $this->createRelatedProductCategoryFilter(),
        );
    }

    public function createRelatedProductCategoryFilter(): RelatedProductCategoryFilterInterface
    {
        return new RelatedProductCategoryFilter($this->getProductCategoryStorageClient());
    }

    public function createProductRelationIdReader(): ProductRelationIdReaderInterface
    {
        return new ProductRelationIdReader(
            $this->getProductRelationStorageClient(),
            $this->getProductAlternativeStorageClient(),
        );
    }

    public function createShopPageReader(): ShopPageReaderInterface
    {
        return new ShopPageReader(
            $this->createToolArgumentNormalizer(),
            $this->getCmsStorageClient(),
            $this->createShopPageTextExtractor(),
            $this->getStoreClient(),
            $this->getLocaleClient(),
            $this->createStorefrontAssistantStoreUrlMapper(),
        );
    }

    public function createShopPageTextExtractor(): ShopPageTextExtractorInterface
    {
        return new ShopPageTextExtractor();
    }

    public function createToolArgumentNormalizer(): ToolArgumentNormalizerInterface
    {
        return new ToolArgumentNormalizer();
    }

    /**
     * @return list<\Spryker\Client\SearchExtension\Dependency\Plugin\SearchConfigExpanderPluginInterface>
     */
    public function getSearchConfigExpanderPlugins(): array
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::PLUGINS_SEARCH_CONFIG_EXPANDER);
    }

    public function createCategoryTreeFormatter(): CategoryTreeFormatterInterface
    {
        return new CategoryTreeFormatter(
            $this->getCategoryStorageClient(),
            $this->getStoreClient(),
            $this->getLocaleClient(),
            $this->getConfig()->getStorefrontAssistantCategoryTreeLimit(),
        );
    }

    /**
     * @return array<\SprykerFeature\Client\AiCommerce\Dependency\StorefrontAssistant\StorefrontAssistantAgentPluginInterface>
     */
    public function getStorefrontAssistantAgentPlugins(): array
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::PLUGINS_STOREFRONT_ASSISTANT_AGENT);
    }

    public function getProductImageStorageClient(): ProductImageStorageClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_PRODUCT_IMAGE_STORAGE);
    }

    public function getPriceProductStorageClient(): PriceProductStorageClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_PRICE_PRODUCT_STORAGE);
    }

    public function getProductOfferStorageClient(): ProductOfferStorageClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_PRODUCT_OFFER_STORAGE);
    }

    public function getMoneyClient(): MoneyClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_MONEY);
    }

    public function getPriceClient(): PriceClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_PRICE);
    }

    public function getPriceProductClient(): PriceProductClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_PRICE_PRODUCT);
    }

    public function getCurrencyClient(): CurrencyClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_CURRENCY);
    }

    /**
     * @return array<\SprykerFeature\Client\AiCommerce\Dependency\StorefrontAssistant\StorefrontAssistantProductCollectionExpanderPluginInterface>
     */
    public function getStorefrontAssistantProductCollectionExpanderPlugins(): array
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::PLUGINS_STOREFRONT_ASSISTANT_PRODUCT_COLLECTION_EXPANDER);
    }

    public function getCatalogClient(): CatalogClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_CATALOG);
    }

    public function getCategoryStorageClient(): CategoryStorageClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_CATEGORY_STORAGE);
    }

    public function getProductStorageClient(): ProductStorageClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_PRODUCT_STORAGE);
    }

    public function getStoreClient(): StoreClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_STORE);
    }

    public function createBedrockKnowledgeBasePassageReader(): BedrockKnowledgeBasePassageReaderInterface
    {
        return new BedrockKnowledgeBasePassageReader(
            $this->getBedrockAgentRuntimeClient(),
            $this->createBedrockKnowledgeBaseReferenceReader(),
            $this->createBedrockKnowledgeBaseRetrievalFilterBuilder(),
            $this->createBedrockKnowledgeBasePassageMapper(),
            $this->getConfig(),
        );
    }

    public function createBedrockKnowledgeBaseReferenceReader(): BedrockKnowledgeBaseReferenceReaderInterface
    {
        return new BedrockKnowledgeBaseReferenceReader($this->getConfig());
    }

    public function createBedrockKnowledgeBaseRetrievalFilterBuilder(): BedrockKnowledgeBaseRetrievalFilterBuilderInterface
    {
        return new BedrockKnowledgeBaseRetrievalFilterBuilder();
    }

    public function createBedrockKnowledgeBasePassageMapper(): BedrockKnowledgeBasePassageMapperInterface
    {
        return new BedrockKnowledgeBasePassageMapper();
    }

    public function getBedrockAgentRuntimeClient(): BedrockAgentRuntimeClient
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::BEDROCK_AGENT_RUNTIME_CLIENT);
    }

    public function getLocaleClient(): LocaleClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_LOCALE);
    }

    public function getProductLabelStorageClient(): ProductLabelStorageClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_PRODUCT_LABEL_STORAGE);
    }

    public function getAvailabilityStorageClient(): AvailabilityStorageClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_AVAILABILITY_STORAGE);
    }

    public function getProductDiscontinuedStorageClient(): ProductDiscontinuedStorageClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_PRODUCT_DISCONTINUED_STORAGE);
    }

    public function getProductAlternativeStorageClient(): ProductAlternativeStorageClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_PRODUCT_ALTERNATIVE_STORAGE);
    }

    public function getProductOptionStorageClient(): ProductOptionStorageClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_PRODUCT_OPTION_STORAGE);
    }

    public function getMerchantStorageClient(): MerchantStorageClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_MERCHANT_STORAGE);
    }

    public function getPermissionClient(): PermissionClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_PERMISSION);
    }

    public function getProductRelationStorageClient(): ProductRelationStorageClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_PRODUCT_RELATION_STORAGE);
    }

    public function getProductCategoryStorageClient(): ProductCategoryStorageClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_PRODUCT_CATEGORY_STORAGE);
    }

    public function getCmsStorageClient(): CmsStorageClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_CMS_STORAGE);
    }

    public function getProductReviewStorageClient(): ProductReviewStorageClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_PRODUCT_REVIEW_STORAGE);
    }

    public function getProductSetPageSearchClient(): ProductSetPageSearchClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_PRODUCT_SET_PAGE_SEARCH);
    }

    public function getProductSetStorageClient(): ProductSetStorageClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_PRODUCT_SET_STORAGE);
    }

    public function getProductBundleStorageClient(): ProductBundleStorageClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_PRODUCT_BUNDLE_STORAGE);
    }

    public function createStorefrontAssistantRequestMapper(): StorefrontAssistantRequestMapperInterface
    {
        return new StorefrontAssistantRequestMapper($this->createRegeneratedPromptMarker());
    }

    public function createProductDiscoveryPromptRequestBuilder(): ProductDiscoveryPromptRequestBuilderInterface
    {
        return new ProductDiscoveryPromptRequestBuilder(
            $this->createConversationReferenceDeriver(),
            $this->createStorefrontAssistantRequestMapper(),
            $this->createPageContextSystemPromptComposer(),
            $this->createProductDiscoveryChatRequestExpander(),
            $this->createCategoryTreeFormatter(),
            $this->createProductDiscoveryToolNameResolver(),
            $this->getConfig(),
        );
    }

    public function createConversationReferenceDeriver(): ConversationReferenceDeriverInterface
    {
        return new ConversationReferenceDeriver();
    }

    public function createConversationStorage(): ConversationStorageInterface
    {
        return new ConversationStorage(
            $this->getStorageClient(),
            $this->getConfig(),
        );
    }

    public function createConversationCollectionReader(): ConversationCollectionReaderInterface
    {
        return new ConversationCollectionReader(
            $this->createConversationStorage(),
            $this->getConfig(),
        );
    }

    public function createConversationCollectionDeleter(): ConversationCollectionDeleterInterface
    {
        return new ConversationCollectionDeleter(
            $this->createConversationStorage(),
            $this->getAiFoundationClient(),
            $this->createConversationReferenceDeriver(),
            $this->createConversationReferenceValidator(),
        );
    }

    public function createConversationMessageCollectionReader(): ConversationMessageCollectionReaderInterface
    {
        return new ConversationMessageCollectionReader(
            $this->createConversationStorage(),
            $this->getAiFoundationClient(),
            $this->createConversationMessageExtractor(),
            $this->createConversationReferenceDeriver(),
            $this->createToolResultProductEnricher(),
            $this->createConversationReferenceValidator(),
            $this->getConfig(),
        );
    }

    public function createConversationMessageExtractor(): ConversationMessageExtractorInterface
    {
        return new ConversationMessageExtractor($this->createRegeneratedPromptMarker());
    }

    public function createShownProductRegistry(): ShownProductRegistryInterface
    {
        return new ShownProductRegistry($this->createShownProductReader());
    }

    public function createShownProductReader(): ShownProductReaderInterface
    {
        return new ShownProductReader(
            $this->getAiFoundationClient(),
            $this->createConversationMessageExtractor(),
            $this->createConversationReferenceDeriver(),
            $this->getConfig(),
        );
    }

    public function getStorageClient(): StorageClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_STORAGE);
    }

    public function getAiFoundationClient(): AiFoundationClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_AI_FOUNDATION);
    }

    public function createRegeneratedPromptMarker(): RegeneratedPromptMarker
    {
        return new RegeneratedPromptMarker();
    }

    public function createKnowledgeDocumentSearcher(): KnowledgeDocumentSearcherInterface
    {
        return new KnowledgeDocumentSearcher(
            $this->createKnowledgeDocumentSearchRequestValidator(),
            $this->createKnowledgeDocumentScopeResolver(),
            $this->createKnowledgeDocumentSearchResultBuilder(),
            $this->createKnowledgeDocumentPassageFilter(),
            $this->getKnowledgeSearchPlugin(),
            $this->getLocaleClient(),
            $this->getStoreClient(),
            $this->getConfig(),
        );
    }

    public function createKnowledgeDocumentSearchRequestValidator(): KnowledgeDocumentSearchRequestValidatorInterface
    {
        return new KnowledgeDocumentSearchRequestValidator($this->getConfig());
    }

    public function createKnowledgeDocumentScopeResolver(): KnowledgeDocumentScopeResolverInterface
    {
        return new KnowledgeDocumentScopeResolver($this->getKnowledgeDocumentScopeResolverPlugins());
    }

    public function createKnowledgeDocumentSearchResultBuilder(): KnowledgeDocumentSearchResultBuilderInterface
    {
        return new KnowledgeDocumentSearchResultBuilder();
    }

    public function createKnowledgeDocumentUrlSanitizer(): KnowledgeDocumentUrlSanitizerInterface
    {
        return new KnowledgeDocumentUrlSanitizer();
    }

    public function createKnowledgeDocumentPassageFilter(): KnowledgeDocumentPassageFilterInterface
    {
        return new KnowledgeDocumentPassageFilter($this->getConfig());
    }

    public function createProductAttachmentDocumentScopeResolver(): ProductAttachmentDocumentScopeResolverInterface
    {
        return new ProductAttachmentDocumentScopeResolver(
            $this->createProductAbstractIdResolver(),
            $this->getProductStorageClient(),
            $this->getProductAttachmentStorageClient(),
        );
    }

    public function createDocumentSearchReader(): DocumentSearchReaderInterface
    {
        return new DocumentSearchReader(
            $this->createToolArgumentNormalizer(),
            $this->createKnowledgeDocumentSearcher(),
            $this->createDocumentToolArgumentMapper(),
        );
    }

    public function createDocumentToolArgumentMapper(): DocumentToolArgumentMapperInterface
    {
        return new DocumentToolArgumentMapper();
    }

    public function createKnowledgeSourceDisplayReader(): KnowledgeSourceDisplayReaderInterface
    {
        return new KnowledgeSourceDisplayReader(
            $this->createToolArgumentNormalizer(),
            $this->createDocumentToolArgumentMapper(),
            $this->createKnowledgeDocumentScopeResolver(),
            $this->createKnowledgeDocumentUrlSanitizer(),
            $this->getLocaleClient(),
            $this->getStoreClient(),
            $this->getConfig(),
        );
    }

    /**
     * @return list<\SprykerFeature\Client\AiCommerce\Dependency\KnowledgeDocument\KnowledgeDocumentScopeResolverPluginInterface>
     */
    public function getKnowledgeDocumentScopeResolverPlugins(): array
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::PLUGINS_KNOWLEDGE_DOCUMENT_SCOPE_RESOLVER);
    }

    public function getKnowledgeSearchPlugin(): KnowledgeSearchPluginInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::PLUGIN_KNOWLEDGE_SEARCH);
    }

    public function getProductAttachmentStorageClient(): ProductAttachmentStorageClientInterface
    {
        return $this->getProvidedDependency(AiCommerceDependencyProvider::CLIENT_PRODUCT_ATTACHMENT_STORAGE);
    }
}
