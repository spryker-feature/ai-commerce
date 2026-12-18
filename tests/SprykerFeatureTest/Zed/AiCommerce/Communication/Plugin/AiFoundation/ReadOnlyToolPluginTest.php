<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerFeatureTest\Zed\AiCommerce\Communication\Plugin\AiFoundation;

use Codeception\Test\Unit;
use Spryker\Zed\AiFoundation\Dependency\Tools\ReadOnlyToolPluginInterface;
use Spryker\Zed\AiFoundation\Dependency\Tools\ToolPluginInterface;
use SprykerFeature\Zed\AiCommerce\Communication\Plugin\AiFoundation\Tool\CreateDiscountToolPlugin;
use SprykerFeature\Zed\AiCommerce\Communication\Plugin\AiFoundation\Tool\FillFormToolPlugin;
use SprykerFeature\Zed\AiCommerce\Communication\Plugin\AiFoundation\Tool\GetContentItemsToolPlugin;
use SprykerFeature\Zed\AiCommerce\Communication\Plugin\AiFoundation\Tool\GetDiscountDetailsToolPlugin;
use SprykerFeature\Zed\AiCommerce\Communication\Plugin\AiFoundation\Tool\GetNavigationToolPlugin;
use SprykerFeature\Zed\AiCommerce\Communication\Plugin\AiFoundation\Tool\GetOrderDetailsByIdToolPlugin;
use SprykerFeature\Zed\AiCommerce\Communication\Plugin\AiFoundation\Tool\GetOrderDetailsToolPlugin;
use SprykerFeature\Zed\AiCommerce\Communication\Plugin\AiFoundation\Tool\GetOrderManualEventsToolPlugin;
use SprykerFeature\Zed\AiCommerce\Communication\Plugin\AiFoundation\Tool\GetOrderOmsTransitionsToolPlugin;
use SprykerFeature\Zed\AiCommerce\Communication\Plugin\AiFoundation\Tool\GetOrderStateFlagsToolPlugin;
use SprykerFeature\Zed\AiCommerce\Communication\Plugin\AiFoundation\Tool\SkillBackofficeCapabilities\SkillBackofficeCapabilitiesToolPlugin;
use SprykerFeature\Zed\AiCommerce\Communication\Plugin\AiFoundation\Tool\SkillDiscountKnowledgeBase\SkillDiscountKnowledgeBaseToolPlugin;
use SprykerFeature\Zed\AiCommerce\Communication\Plugin\AiFoundation\Tool\SkillOrderManagementKnowledgeBase\SkillOrderManagementKnowledgeBaseToolPlugin;
use SprykerFeature\Zed\AiCommerce\Communication\Plugin\AiFoundation\Tool\UpdateDiscountToolPlugin;

/**
 * Auto-generated group annotations
 *
 * @group SprykerFeatureTest
 * @group Zed
 * @group AiCommerce
 * @group Communication
 * @group Plugin
 * @group AiFoundation
 * @group ReadOnlyToolPluginTest
 * Add your own group annotations below this line
 */
class ReadOnlyToolPluginTest extends Unit
{
    /**
     * @dataProvider readOnlyToolPluginClassDataProvider
     *
     * @param class-string<\Spryker\Zed\AiFoundation\Dependency\Tools\ToolPluginInterface> $toolPluginClass
     */
    public function testGivenAToolThatOnlyReadsDataWhenCheckingItsInterfacesThenItIsMarkedAsReadOnly(string $toolPluginClass): void
    {
        // Act
        $isReadOnly = is_subclass_of($toolPluginClass, ReadOnlyToolPluginInterface::class);

        // Assert
        $this->assertTrue($isReadOnly);
    }

    /**
     * @dataProvider writeToolPluginClassDataProvider
     *
     * @param class-string<\Spryker\Zed\AiFoundation\Dependency\Tools\ToolPluginInterface> $toolPluginClass
     */
    public function testGivenAToolWithSideEffectsWhenCheckingItsInterfacesThenItIsNotMarkedAsReadOnly(string $toolPluginClass): void
    {
        // Act
        $isReadOnly = is_subclass_of($toolPluginClass, ReadOnlyToolPluginInterface::class);

        // Assert
        $this->assertTrue(is_subclass_of($toolPluginClass, ToolPluginInterface::class));
        $this->assertFalse($isReadOnly);
    }

    /**
     * @return array<string, array<string>>
     */
    public function readOnlyToolPluginClassDataProvider(): array
    {
        return [
            'get_content_items' => [GetContentItemsToolPlugin::class],
            'get_discount_details' => [GetDiscountDetailsToolPlugin::class],
            'get_navigation' => [GetNavigationToolPlugin::class],
            'get_order_details' => [GetOrderDetailsToolPlugin::class],
            'get_order_details_by_id' => [GetOrderDetailsByIdToolPlugin::class],
            'get_order_manual_events' => [GetOrderManualEventsToolPlugin::class],
            'get_order_oms_transitions' => [GetOrderOmsTransitionsToolPlugin::class],
            'get_order_state_flags' => [GetOrderStateFlagsToolPlugin::class],
            'skill_backoffice_capabilities' => [SkillBackofficeCapabilitiesToolPlugin::class],
            'skill_discount_knowledge_base' => [SkillDiscountKnowledgeBaseToolPlugin::class],
            'skill_order_management_knowledge_base' => [SkillOrderManagementKnowledgeBaseToolPlugin::class],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public function writeToolPluginClassDataProvider(): array
    {
        return [
            'create_discount' => [CreateDiscountToolPlugin::class],
            'update_discount' => [UpdateDiscountToolPlugin::class],
            'fill_form' => [FillFormToolPlugin::class],
        ];
    }
}
