<?php

namespace App\Services;

use Symfony\Component\HttpKernel\Exception\HttpException;

class StripeCheckoutRejected extends HttpException
{
}
