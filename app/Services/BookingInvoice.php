<?php

namespace App\Services;

use App\Models\Booking;

class BookingInvoice
{
    public static function eligible(Booking $b): bool
    {
        return ($b->booking_details['test_mode'] ?? false) === true
            && in_array($b->status, ['confirmed', 'completed', 'cancelled'], true)
            && $b->payments()->where('provider', 'stripe')->whereNotNull('paid_at')->whereIn('status', ['paid', 'refunded', 'partially_refunded'])->exists();
    }

    public static function render(Booking $b): string
    {
        $payments = $b->payments()->where('provider', 'stripe')->whereNotNull('paid_at')->whereIn('status', ['paid', 'refunded', 'partially_refunded'])->get();
        $gross = $payments->sum('amount');
        $refund = $payments->sum('refunded_amount');
        $lines = [
            ['VISIT JORDAN', 24], ['TEST PAYMENT RECEIPT / INVOICE', 17], ['Educational simulation - not a tax invoice', 10],
            ['Invoice: VJ-INV-'.$b->id, 13], ['Booking: #'.$b->id, 12],
            ['Service: '.ucfirst(str_replace('_', ' ', $b->booking_type)), 12],
            ['Status: '.ucfirst($b->status), 12],
            ['Payment date (UTC): '.$payments->min('paid_at'), 12],
            ['Reference: '.($b->external_booking_reference ?? ('VJ-'.$b->id)), 12],
            ['Travelers: '.$b->party_size, 12],
            ['Paid: '.$b->currency.' '.number_format($gross, 3, '.', ''), 13],
            ['Refunded: '.$b->currency.' '.number_format($refund, 3, '.', ''), 13],
            ['Net paid: '.$b->currency.' '.number_format($gross - $refund, 3, '.', ''), 15],
            ['No real charge or commercial reservation is issued.', 10],
        ];
        $stream = "0.15 0.18 0.22 rg\n";
        $y = 780;
        foreach ($lines as [$text,$size]) {
            $text = preg_replace('/[^\x20-\x7E]/', '?', (string) $text);
            $text = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
            $stream .= 'BT /F1 '.$size.' Tf 54 '.$y.' Td ('.$text.") Tj ET\n";
            $y -= ($size >= 17 ? 40 : 30);
        }
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            '<< /Length '.strlen($stream)." >>\nstream\n".$stream.'endstream',
        ];
        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $i => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($i + 1)." 0 obj\n".$object."\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 ".count($offsets)."\n0000000000 65535 f \n";
        foreach (array_slice($offsets, 1) as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        return $pdf."trailer\n<< /Size ".count($offsets)." /Root 1 0 R >>\nstartxref\n".$xref."\n%%EOF\n";
    }
}
