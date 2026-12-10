<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\PriceProductMerchantRelationshipMerchantPortalGui\Communication\Checker;

use Generated\Shared\Transfer\MerchantRelationshipTransfer;
use Spryker\Zed\PriceProductMerchantRelationshipMerchantPortalGui\Dependency\Facade\PriceProductMerchantRelationshipMerchantPortalGuiToMerchantRelationshipFacadeInterface;
use Spryker\Zed\PriceProductMerchantRelationshipMerchantPortalGui\Dependency\Facade\PriceProductMerchantRelationshipMerchantPortalGuiToMerchantUserFacadeInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class MerchantRelationshipOwnershipChecker implements MerchantRelationshipOwnershipCheckerInterface
{
    /**
     * @var array<int, int|null>
     */
    protected static array $merchantIdsIndexedByIdMerchantRelationship = [];

    public function __construct(
        protected PriceProductMerchantRelationshipMerchantPortalGuiToMerchantUserFacadeInterface $merchantUserFacade,
        protected PriceProductMerchantRelationshipMerchantPortalGuiToMerchantRelationshipFacadeInterface $merchantRelationshipFacade
    ) {
    }

    /**
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException
     */
    public function assertMerchantRelationshipOwnedByCurrentMerchant(int $idMerchantRelationship): void
    {
        if ($this->isMerchantRelationshipOwnedByCurrentMerchant($idMerchantRelationship)) {
            return;
        }

        throw new NotFoundHttpException(sprintf('Merchant relationship is not found for id %d.', $idMerchantRelationship));
    }

    protected function isMerchantRelationshipOwnedByCurrentMerchant(int $idMerchantRelationship): bool
    {
        $idMerchant = $this->findIdMerchantByIdMerchantRelationship($idMerchantRelationship);

        if ($idMerchant === null) {
            return false;
        }

        return $idMerchant === $this->merchantUserFacade->getCurrentMerchantUser()->getIdMerchantOrFail();
    }

    protected function findIdMerchantByIdMerchantRelationship(int $idMerchantRelationship): ?int
    {
        if (array_key_exists($idMerchantRelationship, static::$merchantIdsIndexedByIdMerchantRelationship)) {
            return static::$merchantIdsIndexedByIdMerchantRelationship[$idMerchantRelationship];
        }

        $merchantRelationshipTransfer = $this->merchantRelationshipFacade->findMerchantRelationshipById(
            (new MerchantRelationshipTransfer())->setIdMerchantRelationship($idMerchantRelationship),
        );

        static::$merchantIdsIndexedByIdMerchantRelationship[$idMerchantRelationship] = $merchantRelationshipTransfer?->getFkMerchant();

        return static::$merchantIdsIndexedByIdMerchantRelationship[$idMerchantRelationship];
    }
}
