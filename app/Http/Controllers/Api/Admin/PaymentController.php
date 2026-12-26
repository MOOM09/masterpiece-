<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Payment;

class PaymentController extends ReadOnlyController
{
    protected string $model = Payment::class;

    protected array $searchable = [
        'provider_payment_id', 'provider',
    ];

    protected array $filterable = [
        'status', 'provider', 'currency', 'booking_id',
    ];

    protected array $relations = ['booking'];
}
