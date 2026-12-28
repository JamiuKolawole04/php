<h1>Invoices</h1>

@foreach ($invoices as $invoice)
    <p>
        {{ $invoice['invoice_number'] }} -
        ${{ $invoice['amount'] }} -
        @if ($invoice['paid'])
            Paid
        @else
            Unpaid
        @endif
    </p>
@endforeach
