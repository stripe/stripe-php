<?php

// File generated from our OpenAPI spec

namespace Stripe\V2\Core;

/**
 * The result of an Account tax information requirements update. This does not indicate that tax information collection is complete.
 *
 * @property string $object String representing the object's type. Objects of the same type share the same value of the object field.
 * @property bool $livemode Has the value <code>true</code> if the object exists in live mode or the value <code>false</code> if the object exists in test mode.
 * @property bool $success Whether the update completed successfully. This does not indicate that tax information collection is complete.
 */
class AccountTaxInformationRequirementsUpdateResult extends \Stripe\ApiResource
{
    const OBJECT_NAME = 'v2.core.account_tax_information_requirements_update_result';
}
