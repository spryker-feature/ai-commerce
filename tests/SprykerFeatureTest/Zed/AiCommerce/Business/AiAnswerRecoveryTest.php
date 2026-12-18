<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerFeatureTest\Zed\AiCommerce\Business;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\BackofficeAssistantPromptRequestTransfer;
use Generated\Shared\Transfer\SmartCmsContentRequestTransfer;
use Orm\Zed\Discount\Persistence\SpyDiscountQuery;
use SprykerFeature\Zed\AiCommerce\Communication\Plugin\Agent\DiscountManagementAgentPlugin;
use SprykerFeature\Zed\AiCommerce\Communication\Plugin\Agent\FormFillAgentPlugin;
use SprykerFeature\Zed\AiCommerce\Communication\Plugin\Agent\GeneralAgentPlugin;
use SprykerFeature\Zed\AiCommerce\Communication\Plugin\Agent\OrderManagementAgentPlugin;
use SprykerFeature\Zed\AiCommerce\Communication\Plugin\AiFoundation\DiscountManagementToolSetPlugin;
use SprykerFeature\Zed\AiCommerce\Dependency\BackofficeAssistant\BackofficeAssistantAgentPluginInterface;
use SprykerFeatureTest\Zed\AiCommerce\AiCommerceBusinessTester;
use SprykerTest\Zed\AiFoundation\Helper\AiFoundationHelper;

/**
 * @group SprykerFeatureTest
 * @group Zed
 * @group AiCommerce
 * @group Business
 * @group AiAnswerRecoveryTest
 */
class AiAnswerRecoveryTest extends Unit
{
    protected const string ANSWER_MESSAGE = 'The requested information.';

    protected const string ANSWER_REASONING = 'The question is about the shop.';

    protected const string PLAIN_TEXT_ANSWER = 'The model forgot the format.';

    protected const string EXPLANATION = 'The content needs no change.';

    protected const string CREATE_DISCOUNT_TOOL_NAME = 'create_discount';

    protected AiCommerceBusinessTester $tester;

    /**
     * @dataProvider provideAgentPlugins
     */
    public function testGivenAnswerWithoutReasoningMessageWhenAgentIsExecutedThenMessageIsReturnedWithOneCall(
        BackofficeAssistantAgentPluginInterface $agentPlugin
    ): void {
        // Arrange
        $this->tester->haveScriptedAiResponses([$this->createAnswer(['agent' => $agentPlugin->getName(), 'message' => static::ANSWER_MESSAGE])]);

        // Act
        $backofficeAssistantPromptResponseTransfer = $agentPlugin->executeAgent($this->createAgentRequest());

        // Assert
        $this->assertSame(static::ANSWER_MESSAGE, $backofficeAssistantPromptResponseTransfer->getMessage());
        $this->assertSame($agentPlugin->getName(), $backofficeAssistantPromptResponseTransfer->getAgent());
        $this->assertNull($backofficeAssistantPromptResponseTransfer->getReasoningMessage());
        $this->tester->seeAiRequestCount(1);
    }

    /**
     * @dataProvider provideAgentPlugins
     */
    public function testGivenPlainTextAnswerWhenAgentIsExecutedThenAnswerOfTheRetryIsReturned(
        BackofficeAssistantAgentPluginInterface $agentPlugin
    ): void {
        // Arrange
        $this->tester->haveScriptedAiResponses([
            static::PLAIN_TEXT_ANSWER,
            $this->createAnswer([
                'agent' => $agentPlugin->getName(),
                'message' => static::ANSWER_MESSAGE,
                'reasoning_message' => static::ANSWER_REASONING,
            ]),
        ]);

        // Act
        $backofficeAssistantPromptResponseTransfer = $agentPlugin->executeAgent($this->createAgentRequest());

        // Assert
        $this->assertSame(static::ANSWER_MESSAGE, $backofficeAssistantPromptResponseTransfer->getMessage());
        $this->assertSame(static::ANSWER_REASONING, $backofficeAssistantPromptResponseTransfer->getReasoningMessage());
        $this->tester->seeAiRequestCount(2);
    }

    /**
     * @dataProvider provideAgentPlugins
     */
    public function testGivenAnswerWithoutMessageWhenAgentIsExecutedThenNoMessageIsReturnedAfterTwoCalls(
        BackofficeAssistantAgentPluginInterface $agentPlugin
    ): void {
        // Arrange
        $answer = $this->createAnswer(['agent' => $agentPlugin->getName(), 'reasoning_message' => static::ANSWER_REASONING]);
        $this->tester->haveScriptedAiResponses([$answer, $answer]);

        // Act
        $backofficeAssistantPromptResponseTransfer = $agentPlugin->executeAgent($this->createAgentRequest());

        // Assert
        $this->assertNull($backofficeAssistantPromptResponseTransfer->getMessage());
        $this->tester->seeAiRequestCount(2);
    }

    /**
     * @return array<string, array<\SprykerFeature\Zed\AiCommerce\Dependency\BackofficeAssistant\BackofficeAssistantAgentPluginInterface>>
     */
    public static function provideAgentPlugins(): array
    {
        return [
            'general' => [new GeneralAgentPlugin()],
            'order management' => [new OrderManagementAgentPlugin()],
            'discount management' => [new DiscountManagementAgentPlugin()],
            'form fill' => [new FormFillAgentPlugin()],
        ];
    }

    public function testGivenWrappedAnswerWithoutItsLastBraceWhenOrderManagementAgentIsExecutedThenMessageIsReturnedWithOneCall(): void
    {
        // Arrange
        $this->tester->haveScriptedAiResponses([<<<'JSON'
        {"type":"object","properties":{"message":"This order (ID 36, reference DE--402814-261565-3478) contains **1 product**:\n\n| Product | SKU | Qty | Unit Price | State |\n|---|---|---|---|---|\n| Acer Chromebook C730-C8T7 | 136_24425591 | 1 | 332.65 EUR | new |\n\n[View Order](/sales/detail?id-sales-order=36)","reasoning_message":"The user asked which products the order has, so I retrieved the order details by its numeric ID (36) and listed its items.","agent":"Order Management"}
        JSON]);

        // Act
        $backofficeAssistantPromptResponseTransfer = (new OrderManagementAgentPlugin())->executeAgent($this->createAgentRequest());

        // Assert
        $this->assertStringStartsWith('This order (ID 36, reference DE--402814-261565-3478)', (string)$backofficeAssistantPromptResponseTransfer->getMessage());
        $this->assertSame('Order Management', $backofficeAssistantPromptResponseTransfer->getAgent());
        $this->tester->seeAiRequestCount(1);
    }

    /**
     * @dataProvider provideSchemaEchoes
     */
    public function testGivenSchemaEchoWhenOrderManagementAgentIsExecutedThenRetryHasTheReasonAndItsAnswerIsReturned(string $schemaEcho): void
    {
        // Arrange
        $this->tester->haveScriptedAiResponses([
            $schemaEcho,
            $this->createAnswer(['agent' => 'Order Management', 'message' => static::ANSWER_MESSAGE, 'reasoning_message' => static::ANSWER_REASONING]),
        ]);

        // Act
        $backofficeAssistantPromptResponseTransfer = (new OrderManagementAgentPlugin())->executeAgent($this->createAgentRequest());

        // Assert
        $this->assertSame(static::ANSWER_MESSAGE, $backofficeAssistantPromptResponseTransfer->getMessage());
        $this->tester->seeAiRequestCount(2);
        $this->tester->seeInLastAiRequest($schemaEcho);
        $this->tester->seeInLastAiRequest('Missing or empty properties: message, agent.');
    }

    /**
     * @return array<string, array<string>>
     */
    public static function provideSchemaEchoes(): array
    {
        $schema = <<<'JSON'
        {"type":"object","properties":{"message":{"description":"Response message to be displayed to the user.","type":"string"},"reasoning_message":{"description":"Message to be displayed to the user as a reason why 'Guardrail' or 'Order Management' agent is selected.","type":"string"},"agent":{"description":"Set 'Order Management' by default and answer to user is provided. Set 'Guardrail' if user's intent is not related supported agent functionality..","type":"string"}},"required":["message","reasoning_message","agent"],"additionalProperties":false}
        JSON;
        $text = <<<'TEXT'
        Order DE--402814-261565-3478 has one product:

        - **Acer Chromebook C730-C8T7** (SKU 136_24425591), quantity 1, state `new`

        [View Order](/sales/detail?id-sales-order=36)
        TEXT;

        return [
            'only the schema' => [$schema],
            'schema in a code block with text after it' => [sprintf("```json\n%s\n```\n\n%s", $schema, $text)],
        ];
    }

    public function testGivenInvalidAnswerAfterDiscountCreationWhenAgentIsExecutedThenDiscountIsCreatedOnce(): void
    {
        // Arrange
        $displayName = sprintf('Answer recovery %s', uniqid());
        $this->tester->haveScriptedAiResponses([
            $this->createDiscountToolCall($displayName),
            static::PLAIN_TEXT_ANSWER,
            $this->createDiscountToolCall(sprintf('%s again', $displayName)),
            $this->createAnswer(['agent' => 'Discount Management', 'message' => static::ANSWER_MESSAGE]),
        ], [new DiscountManagementToolSetPlugin()]);

        // Act
        $backofficeAssistantPromptResponseTransfer = (new DiscountManagementAgentPlugin())->executeAgent($this->createAgentRequest());

        // Assert
        $this->assertSame(static::ANSWER_MESSAGE, $backofficeAssistantPromptResponseTransfer->getMessage());
        $this->assertSame(1, SpyDiscountQuery::create()->filterByDisplayName_Like(sprintf('%s%%', $displayName))->count());
        $this->tester->seeAiRequestCount(4);
    }

    public function testGivenEmptyPlaceholdersWithExplanationWhenCmsContentIsGeneratedThenExplanationIsReturned(): void
    {
        // Arrange
        $this->tester->haveScriptedAiResponses([$this->createAnswer(['explanation' => static::EXPLANATION, 'placeholders' => []])]);

        // Act
        $smartCmsContentResponseTransfer = $this->tester->getFacade()->generateCmsContent($this->createCmsRequest());

        // Assert
        $this->assertTrue($smartCmsContentResponseTransfer->getIsSuccessful());
        $this->assertSame(static::EXPLANATION, $smartCmsContentResponseTransfer->getExplanation());
        $this->assertCount(0, $smartCmsContentResponseTransfer->getPlaceholders());
        $this->tester->seeAiRequestCount(1);
    }

    /**
     * @dataProvider provideInvalidCmsAnswers
     *
     * @param array<string, mixed> $invalidAnswer
     */
    public function testGivenAnswerWithoutUsableContentWhenCmsContentIsGeneratedThenResponseFailsAfterTwoCalls(array $invalidAnswer): void
    {
        // Arrange
        $this->tester->haveScriptedAiResponses([$this->createAnswer($invalidAnswer), $this->createAnswer($invalidAnswer)]);

        // Act
        $smartCmsContentResponseTransfer = $this->tester->getFacade()->generateCmsContent($this->createCmsRequest());

        // Assert
        $this->assertFalse($smartCmsContentResponseTransfer->getIsSuccessful());
        $this->assertGreaterThan(0, $smartCmsContentResponseTransfer->getErrors()->count());
        $this->tester->seeAiRequestCount(2);
    }

    /**
     * @return array<string, array<array<string, mixed>>>
     */
    public static function provideInvalidCmsAnswers(): array
    {
        return [
            'empty explanation' => [['explanation' => '', 'placeholders' => []]],
            'blank explanation' => [['explanation' => '  ', 'placeholders' => []]],
            'no explanation' => [['placeholders' => []]],
            'placeholders are missing' => [['explanation' => static::EXPLANATION]],
            'placeholders have a wrong name' => [['explanation' => static::EXPLANATION, 'placeholder' => [['name' => 'title']]]],
            'placeholders are in a partial schema wrapper' => [[
                'type' => 'object',
                'explanation' => static::EXPLANATION,
                'properties' => ['placeholders' => [['name' => 'title']]],
            ]],
            'schema wrapper with empty values' => [['type' => 'object', 'properties' => [], 'explanation' => '', 'placeholders' => []]],
        ];
    }

    protected function createAgentRequest(): BackofficeAssistantPromptRequestTransfer
    {
        return (new BackofficeAssistantPromptRequestTransfer())->setPrompt('Help me.');
    }

    protected function createCmsRequest(): SmartCmsContentRequestTransfer
    {
        return (new SmartCmsContentRequestTransfer())->setUserPrompt('Improve the title.')->setEntityType('page');
    }

    /**
     * @param array<string, mixed> $answer
     */
    protected function createAnswer(array $answer): string
    {
        return json_encode($answer, JSON_THROW_ON_ERROR);
    }

    /**
     * @return array<array<string, mixed>>
     */
    protected function createDiscountToolCall(string $displayName): array
    {
        return [
            [
                AiFoundationHelper::TOOL_NAME => static::CREATE_DISCOUNT_TOOL_NAME,
                AiFoundationHelper::TOOL_ARGUMENTS => [
                    'displayName' => $displayName,
                    'discountType' => 'cart_rule',
                    'validFrom' => '2026-01-01 00:00:00',
                    'validTo' => '2036-12-31 23:59:59',
                    'isExclusive' => false,
                    'calculatorPlugin' => 'PLUGIN_CALCULATOR_PERCENTAGE',
                    'amount' => 1000,
                    'minimumItemAmount' => 1,
                ],
            ],
        ];
    }
}
