<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerFeature\Zed\AiCommerce;

use Aws\BedrockAgent\BedrockAgentClient;
use Orm\Zed\Content\Persistence\SpyContentQuery;
use Orm\Zed\Discount\Persistence\SpyDiscountQuery;
use Orm\Zed\Sales\Persistence\SpySalesOrderItemQuery;
use Spryker\Zed\Kernel\AbstractBundleDependencyProvider;
use Spryker\Zed\Kernel\Container;
use SprykerFeature\Shared\AiCommerce\BedrockKnowledgeBase\Logger\BedrockKnowledgeBaseRequestLogMiddleware;
use SprykerFeature\Zed\AiCommerce\Communication\Plugin\KnowledgeStore\BedrockKnowledgeBaseKnowledgeStorePlugin;
use SprykerFeature\Zed\AiCommerce\Dependency\KnowledgeStore\KnowledgeStorePluginInterface;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * @method \SprykerFeature\Zed\AiCommerce\AiCommerceConfig getConfig()
 */
class AiCommerceDependencyProvider extends AbstractBundleDependencyProvider
{
    public const string FACADE_AI_FOUNDATION = 'FACADE_AI_FOUNDATION';

    public const string FACADE_CONTENT_GUI = 'FACADE_CONTENT_GUI';

    public const string FACADE_DISCOUNT = 'FACADE_DISCOUNT';

    public const string FACADE_TRANSLATOR = 'FACADE_TRANSLATOR';

    public const string FACADE_OMS = 'FACADE_OMS';

    public const string FACADE_SALES = 'FACADE_SALES';

    public const string FACADE_USER = 'FACADE_USER';

    public const string PLUGINS_BACKOFFICE_ASSISTANT_AGENT = 'PLUGINS_BACKOFFICE_ASSISTANT_AGENT';

    public const string PROPEL_QUERY_DISCOUNT = 'PROPEL_QUERY_DISCOUNT';

    public const string FACADE_CATEGORY = 'FACADE_CATEGORY';

    public const string FACADE_LOCALE = 'FACADE_LOCALE';

    public const string SERVICE_UTIL_ENCODING = 'SERVICE_UTIL_ENCODING';

    public const string PROPEL_QUERY_SALES_ORDER_ITEM = 'PROPEL_QUERY_SALES_ORDER_ITEM';

    public const string PROPEL_QUERY_CONTENT = 'PROPEL_QUERY_CONTENT';

    public const string PLUGINS_CONTENT_GUI_EDITOR = 'PLUGINS_CONTENT_GUI_EDITOR';

    public const string FACADE_PRODUCT_ATTACHMENT = 'FACADE_PRODUCT_ATTACHMENT';

    public const string FACADE_PRODUCT = 'FACADE_PRODUCT';

    public const string CLIENT_QUEUE = 'CLIENT_QUEUE';

    public const string HTTP_CLIENT = 'HTTP_CLIENT';

    public const string PLUGINS_KNOWLEDGE_DOCUMENT_SOURCE = 'PLUGINS_KNOWLEDGE_DOCUMENT_SOURCE';

    public const string PLUGIN_KNOWLEDGE_STORE = 'PLUGIN_KNOWLEDGE_STORE';

    public const string BEDROCK_AGENT_CLIENT = 'BEDROCK_AGENT_CLIENT';

    /**
     * @uses \Spryker\Zed\Form\Communication\Plugin\Application\FormApplicationPlugin::SERVICE_FORM_CSRF_PROVIDER
     */
    public const string SERVICE_FORM_CSRF_PROVIDER = 'form.csrf_provider';

    public function provideCommunicationLayerDependencies(Container $container): Container
    {
        $container = parent::provideCommunicationLayerDependencies($container);
        $container = $this->addUserFacade($container);
        $container = $this->addCsrfProviderService($container);
        $container = $this->addTranslatorFacade($container);
        $container = $this->addAiFoundationFacade($container);
        $container = $this->addBackofficeAssistantAgentPlugins($container);
        $container = $this->addLocaleFacade($container);

        return $container;
    }

    public function provideBusinessLayerDependencies(Container $container): Container
    {
        $container = parent::provideBusinessLayerDependencies($container);

        $container = $this->addAiFoundationFacade($container);
        $container = $this->addContentGuiFacade($container);
        $container = $this->addDiscountFacade($container);
        $container = $this->addOmsFacade($container);
        $container = $this->addSalesFacade($container);
        $container = $this->addCategoryFacade($container);
        $container = $this->addLocaleFacade($container);
        $container = $this->addUtilEncodingService($container);
        $container = $this->addContentGuiEditorPlugins($container);
        $container = $this->addProductAttachmentFacade($container);
        $container = $this->addProductFacade($container);
        $container = $this->addQueueClient($container);
        $container = $this->addHttpClient($container);
        $container = $this->addKnowledgeDocumentSourcePlugins($container);
        $container = $this->addKnowledgeStorePlugin($container);
        $container = $this->addBedrockAgentClient($container);

        return $container;
    }

    public function providePersistenceLayerDependencies(Container $container): Container
    {
        $container = parent::providePersistenceLayerDependencies($container);
        $container = $this->addSalesOrderItemPropelQuery($container);
        $container = $this->addDiscountPropelQuery($container);
        $container = $this->addContentPropelQuery($container);

        return $container;
    }

    protected function addUserFacade(Container $container): Container
    {
        $container->set(static::FACADE_USER, function (Container $container) {
            return $container->getLocator()->user()->facade();
        });

        return $container;
    }

    protected function addAiFoundationFacade(Container $container): Container
    {
        $container->set(static::FACADE_AI_FOUNDATION, function (Container $container) {
            return $container->getLocator()->aiFoundation()->facade();
        });

        return $container;
    }

    protected function addTranslatorFacade(Container $container): Container
    {
        $container->set(static::FACADE_TRANSLATOR, function (Container $container) {
            return $container->getLocator()->translator()->facade();
        });

        return $container;
    }

    protected function addContentGuiFacade(Container $container): Container
    {
        $container->set(static::FACADE_CONTENT_GUI, function (Container $container) {
            return $container->getLocator()->contentGui()->facade();
        });

        return $container;
    }

    protected function addOmsFacade(Container $container): Container
    {
        $container->set(static::FACADE_OMS, function (Container $container) {
            return $container->getLocator()->oms()->facade();
        });

        return $container;
    }

    protected function addSalesFacade(Container $container): Container
    {
        $container->set(static::FACADE_SALES, function (Container $container) {
            return $container->getLocator()->sales()->facade();
        });

        return $container;
    }

    protected function addBackofficeAssistantAgentPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_BACKOFFICE_ASSISTANT_AGENT, function (): array {
            return $this->getBackofficeAssistantAgentPlugins();
        });

        return $container;
    }

    protected function addDiscountFacade(Container $container): Container
    {
        $container->set(static::FACADE_DISCOUNT, function (Container $container) {
            return $container->getLocator()->discount()->facade();
        });

        return $container;
    }

    protected function addDiscountPropelQuery(Container $container): Container
    {
        $container->set(static::PROPEL_QUERY_DISCOUNT, $container->factory(function (): SpyDiscountQuery {
            return SpyDiscountQuery::create();
        }));

        return $container;
    }

    protected function addSalesOrderItemPropelQuery(Container $container): Container
    {
        $container->set(static::PROPEL_QUERY_SALES_ORDER_ITEM, $container->factory(function (): SpySalesOrderItemQuery {
            return SpySalesOrderItemQuery::create();
        }));

        return $container;
    }

    protected function addContentPropelQuery(Container $container): Container
    {
        $container->set(static::PROPEL_QUERY_CONTENT, $container->factory(function (): SpyContentQuery {
            return SpyContentQuery::create();
        }));

        return $container;
    }

    protected function addContentGuiEditorPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_CONTENT_GUI_EDITOR, function (): array {
            return $this->getContentGuiEditorPlugins();
        });

        return $container;
    }

    protected function addCategoryFacade(Container $container): Container
    {
        $container->set(static::FACADE_CATEGORY, function (Container $container) {
            return $container->getLocator()->category()->facade();
        });

        return $container;
    }

    protected function addLocaleFacade(Container $container): Container
    {
        $container->set(static::FACADE_LOCALE, function (Container $container) {
            return $container->getLocator()->locale()->facade();
        });

        return $container;
    }

    protected function addUtilEncodingService(Container $container): Container
    {
        $container->set(static::SERVICE_UTIL_ENCODING, function (Container $container) {
            return $container->getLocator()->utilEncoding()->service();
        });

        return $container;
    }

    protected function addCsrfProviderService(Container $container): Container
    {
        $container->set(static::SERVICE_FORM_CSRF_PROVIDER, function (Container $container): CsrfTokenManagerInterface {
            return $container->getApplicationService(static::SERVICE_FORM_CSRF_PROVIDER);
        });

        return $container;
    }

    protected function addProductAttachmentFacade(Container $container): Container
    {
        $container->set(static::FACADE_PRODUCT_ATTACHMENT, function (Container $container) {
            return $container->getLocator()->productAttachment()->facade();
        });

        return $container;
    }

    protected function addProductFacade(Container $container): Container
    {
        $container->set(static::FACADE_PRODUCT, function (Container $container) {
            return $container->getLocator()->product()->facade();
        });

        return $container;
    }

    protected function addQueueClient(Container $container): Container
    {
        $container->set(static::CLIENT_QUEUE, function (Container $container) {
            return $container->getLocator()->queue()->client();
        });

        return $container;
    }

    protected function addHttpClient(Container $container): Container
    {
        $container->set(static::HTTP_CLIENT, function (): HttpClientInterface {
            return HttpClient::create();
        });

        return $container;
    }

    protected function addKnowledgeDocumentSourcePlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_KNOWLEDGE_DOCUMENT_SOURCE, function (): array {
            return $this->getKnowledgeDocumentSourcePlugins();
        });

        return $container;
    }

    protected function addKnowledgeStorePlugin(Container $container): Container
    {
        $container->set(static::PLUGIN_KNOWLEDGE_STORE, function (): KnowledgeStorePluginInterface {
            return $this->getKnowledgeStorePlugin();
        });

        return $container;
    }

    protected function addBedrockAgentClient(Container $container): Container
    {
        $container->set(static::BEDROCK_AGENT_CLIENT, function (): BedrockAgentClient {
            $bedrockAgentClient = new BedrockAgentClient($this->getConfig()->getBedrockKnowledgeBaseAwsClientConfiguration());
            $bedrockAgentClient->getHandlerList()->appendSign(new BedrockKnowledgeBaseRequestLogMiddleware(), BedrockKnowledgeBaseRequestLogMiddleware::NAME);

            return $bedrockAgentClient;
        });

        return $container;
    }

    /**
     * @api
     */
    protected function getKnowledgeStorePlugin(): KnowledgeStorePluginInterface
    {
        return new BedrockKnowledgeBaseKnowledgeStorePlugin();
    }

    /**
     * @api
     *
     * @return list<\SprykerFeature\Zed\AiCommerce\Dependency\KnowledgeDocument\KnowledgeDocumentSourcePluginInterface>
     */
    protected function getKnowledgeDocumentSourcePlugins(): array
    {
        return [];
    }

    /**
     * @api
     *
     * @return array<\SprykerFeature\Zed\AiCommerce\Dependency\BackofficeAssistant\BackofficeAssistantAgentPluginInterface>
     */
    protected function getBackofficeAssistantAgentPlugins(): array
    {
        return [];
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\ContentGuiExtension\Dependency\Plugin\ContentGuiEditorPluginInterface>
     */
    protected function getContentGuiEditorPlugins(): array
    {
        return [];
    }
}
