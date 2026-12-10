<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\PriceProductMerchantRelationshipMerchantPortalGui\Communication\Plugin\ProductMerchantPortalGui;

use Codeception\Stub;
use Codeception\Stub\Expected;
use Codeception\Test\Unit;
use Generated\Shared\Transfer\MerchantRelationshipTransfer;
use Generated\Shared\Transfer\MerchantUserTransfer;
use Generated\Shared\Transfer\PriceProductCriteriaTransfer;
use Generated\Shared\Transfer\PriceProductDimensionTransfer;
use Generated\Shared\Transfer\PriceProductTableViewTransfer;
use Generated\Shared\Transfer\PriceProductTransfer;
use Spryker\Zed\PriceProductMerchantRelationshipMerchantPortalGui\Communication\Plugin\ProductMerchantPortalGui\MerchantRelationshipPriceProductMapperPlugin;
use Spryker\Zed\PriceProductMerchantRelationshipMerchantPortalGui\Dependency\Facade\PriceProductMerchantRelationshipMerchantPortalGuiToMerchantRelationshipFacadeBridge;
use Spryker\Zed\PriceProductMerchantRelationshipMerchantPortalGui\Dependency\Facade\PriceProductMerchantRelationshipMerchantPortalGuiToMerchantUserFacadeBridge;
use Spryker\Zed\PriceProductMerchantRelationshipMerchantPortalGui\PriceProductMerchantRelationshipMerchantPortalGuiDependencyProvider;
use SprykerTest\Zed\PriceProductMerchantRelationshipMerchantPortalGui\PriceProductMerchantRelationshipMerchantPortalGuiCommunicationTester;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group PriceProductMerchantRelationshipMerchantPortalGui
 * @group Communication
 * @group Plugin
 * @group ProductMerchantPortalGui
 * @group MerchantRelationshipPriceProductMapperPluginTest
 * Add your own group annotations below this line
 */
class MerchantRelationshipPriceProductMapperPluginTest extends Unit
{
    protected const int ID_CURRENT_MERCHANT = 2147483101;

    protected const int ID_OTHER_MERCHANT = 2147483102;

    protected const int ID_MERCHANT_RELATIONSHIP_OF_OTHER_MERCHANT_FOR_REQUEST_DATA = 2147483103;

    protected const int ID_MERCHANT_RELATIONSHIP_OF_CURRENT_MERCHANT = 2147483104;

    protected const int ID_MERCHANT_RELATIONSHIP_OF_OTHER_MERCHANT_FOR_TABLE_DATA = 2147483105;

    protected const int ID_MERCHANT_RELATIONSHIP_OF_OTHER_MERCHANT_FOR_CRITERIA = 2147483106;

    protected const int ID_MERCHANT_RELATIONSHIP_NOT_EXISTING = 2147483107;

    protected const int ID_MERCHANT_RELATIONSHIP_FOR_REPEATED_LOOKUP = 2147483108;

    protected PriceProductMerchantRelationshipMerchantPortalGuiCommunicationTester $tester;

    public function testMapRequestDataToPriceProductTransferThrowsExceptionForMerchantRelationshipOfAnotherMerchant(): void
    {
        // Arrange
        $this->setMerchantRelationshipOwner(static::ID_MERCHANT_RELATIONSHIP_OF_OTHER_MERCHANT_FOR_REQUEST_DATA, static::ID_OTHER_MERCHANT);

        // Expect
        $this->expectException(NotFoundHttpException::class);

        // Act
        $this->createPlugin()->mapRequestDataToPriceProductTransfer(
            [PriceProductTableViewTransfer::ID_MERCHANT_RELATIONSHIP => static::ID_MERCHANT_RELATIONSHIP_OF_OTHER_MERCHANT_FOR_REQUEST_DATA],
            $this->createPriceProductTransfer(),
        );
    }

    public function testMapRequestDataToPriceProductTransferAppliesMerchantRelationshipOfCurrentMerchant(): void
    {
        // Arrange
        $this->setMerchantRelationshipOwner(static::ID_MERCHANT_RELATIONSHIP_OF_CURRENT_MERCHANT, static::ID_CURRENT_MERCHANT);

        // Act
        $priceProductTransfer = $this->createPlugin()->mapRequestDataToPriceProductTransfer(
            [PriceProductTableViewTransfer::ID_MERCHANT_RELATIONSHIP => static::ID_MERCHANT_RELATIONSHIP_OF_CURRENT_MERCHANT],
            $this->createPriceProductTransfer(),
        );

        // Assert
        $this->assertSame(static::ID_MERCHANT_RELATIONSHIP_OF_CURRENT_MERCHANT, $priceProductTransfer->getPriceDimensionOrFail()->getIdMerchantRelationship());
    }

    public function testMapTableDataToPriceProductTransferThrowsExceptionForMerchantRelationshipOfAnotherMerchant(): void
    {
        // Arrange
        $this->setMerchantRelationshipOwner(static::ID_MERCHANT_RELATIONSHIP_OF_OTHER_MERCHANT_FOR_TABLE_DATA, static::ID_OTHER_MERCHANT);

        // Expect
        $this->expectException(NotFoundHttpException::class);

        // Act
        $this->createPlugin()->mapTableDataToPriceProductTransfer(
            [PriceProductTableViewTransfer::ID_MERCHANT_RELATIONSHIP => static::ID_MERCHANT_RELATIONSHIP_OF_OTHER_MERCHANT_FOR_TABLE_DATA],
            $this->createPriceProductTransfer(),
        );
    }

    public function testMapRequestDataToPriceProductCriteriaTransferThrowsExceptionForMerchantRelationshipOfAnotherMerchant(): void
    {
        // Arrange
        $this->setMerchantRelationshipOwner(static::ID_MERCHANT_RELATIONSHIP_OF_OTHER_MERCHANT_FOR_CRITERIA, static::ID_OTHER_MERCHANT);

        // Expect
        $this->expectException(NotFoundHttpException::class);

        // Act
        $this->createPlugin()->mapRequestDataToPriceProductCriteriaTransfer(
            [PriceProductTableViewTransfer::ID_MERCHANT_RELATIONSHIP => static::ID_MERCHANT_RELATIONSHIP_OF_OTHER_MERCHANT_FOR_CRITERIA],
            new PriceProductCriteriaTransfer(),
        );
    }

    public function testMapRequestDataToPriceProductTransferThrowsExceptionForMerchantRelationshipThatDoesNotExist(): void
    {
        // Arrange
        $this->setMerchantRelationshipFacade(Expected::atLeastOnce(null));

        // Expect
        $this->expectException(NotFoundHttpException::class);

        // Act
        $this->createPlugin()->mapRequestDataToPriceProductTransfer(
            [PriceProductTableViewTransfer::ID_MERCHANT_RELATIONSHIP => static::ID_MERCHANT_RELATIONSHIP_NOT_EXISTING],
            $this->createPriceProductTransfer(),
        );
    }

    public function testMapTableDataToPriceProductTransferReadsMerchantRelationshipOncePerId(): void
    {
        // Arrange
        $this->setMerchantRelationshipFacade(Expected::once($this->createMerchantRelationshipTransfer(static::ID_MERCHANT_RELATIONSHIP_FOR_REPEATED_LOOKUP, static::ID_CURRENT_MERCHANT)));
        $data = [PriceProductTableViewTransfer::ID_MERCHANT_RELATIONSHIP => static::ID_MERCHANT_RELATIONSHIP_FOR_REPEATED_LOOKUP];

        // Act
        $this->createPlugin()->mapTableDataToPriceProductTransfer($data, $this->createPriceProductTransfer());
        $priceProductTransfer = $this->createPlugin()->mapTableDataToPriceProductTransfer($data, $this->createPriceProductTransfer());

        // Assert
        $this->assertSame(static::ID_MERCHANT_RELATIONSHIP_FOR_REPEATED_LOOKUP, $priceProductTransfer->getPriceDimensionOrFail()->getIdMerchantRelationship());
    }

    protected function setMerchantRelationshipOwner(int $idMerchantRelationship, int $idMerchant): void
    {
        $this->setMerchantRelationshipFacade($this->createMerchantRelationshipTransfer($idMerchantRelationship, $idMerchant));
    }

    protected function setMerchantRelationshipFacade(mixed $findMerchantRelationshipByIdResult): void
    {
        $this->tester->setDependency(
            PriceProductMerchantRelationshipMerchantPortalGuiDependencyProvider::FACADE_MERCHANT_USER,
            Stub::make(PriceProductMerchantRelationshipMerchantPortalGuiToMerchantUserFacadeBridge::class, [
                'getCurrentMerchantUser' => (new MerchantUserTransfer())->setIdMerchant(static::ID_CURRENT_MERCHANT),
            ]),
        );
        $this->tester->setDependency(
            PriceProductMerchantRelationshipMerchantPortalGuiDependencyProvider::FACADE_MERCHANT_RELATIONSHIP,
            Stub::make(PriceProductMerchantRelationshipMerchantPortalGuiToMerchantRelationshipFacadeBridge::class, [
                'findMerchantRelationshipById' => $findMerchantRelationshipByIdResult,
            ], $this),
        );
    }

    protected function createMerchantRelationshipTransfer(int $idMerchantRelationship, int $idMerchant): MerchantRelationshipTransfer
    {
        return (new MerchantRelationshipTransfer())
            ->setIdMerchantRelationship($idMerchantRelationship)
            ->setFkMerchant($idMerchant);
    }

    protected function createPlugin(): MerchantRelationshipPriceProductMapperPlugin
    {
        $merchantRelationshipPriceProductMapperPlugin = new MerchantRelationshipPriceProductMapperPlugin();
        $merchantRelationshipPriceProductMapperPlugin->setFactory($this->tester->getFactory());

        return $merchantRelationshipPriceProductMapperPlugin;
    }

    protected function createPriceProductTransfer(): PriceProductTransfer
    {
        return (new PriceProductTransfer())->setPriceDimension(new PriceProductDimensionTransfer());
    }
}
