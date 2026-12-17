<?php

// File generated from our OpenAPI spec

namespace Stripe\EventData;

/**
 * @property string $health_insight The insight ID.
 * @property (object{ends_at: int, payment_method_type: string, starts_at: int}&\Stripe\StripeObject) $maintenance_window The maintenance window.
 * @property string $summary A short description of the insight.
 */
class V2CoreHealthPaymentMethodMaintenanceWindowRescheduledEventData extends \Stripe\StripeObject {}
