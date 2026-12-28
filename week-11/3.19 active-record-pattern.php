<?php

require __DIR__ . '/vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;

enum InvoiceStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
}

class Invoice extends Model
{
    protected function casts(): array
    {
        return [
            'status' => InvoiceStatus::class,
        ];
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }
}

class InvoiceItem extends Model
{
    public $timestamps = false;

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}

$capsule = new Capsule();

$capsule->addConnection([
    'driver' => 'sqlite',
    'database' => ':memory:',
]);

$capsule->setAsGlobal();
$capsule->bootEloquent();

Capsule::schema()->create('invoices', function (Blueprint $table) {
    $table->id();
    $table->string('invoice_number');
    $table->decimal('amount', 10, 2);
    $table->string('status');
    $table->timestamps();
});

Capsule::schema()->create('invoice_items', function (Blueprint $table) {
    $table->id();
    $table->foreignId('invoice_id');
    $table->string('description');
    $table->integer('quantity');
    $table->decimal('unit_price', 10, 2);
});

$invoice = new Invoice();
$invoice->invoice_number = 'INV-1001';
$invoice->amount = 45;
$invoice->status = InvoiceStatus::Pending;
$invoice->save();

$items = [
    ['Web Hosting', 1, 15],
    ['Domain Name', 1, 10],
];

foreach ($items as [$description, $quantity, $unitPrice]) {
    $item = new InvoiceItem();
    $item->description = $description;
    $item->quantity = $quantity;
    $item->unit_price = $unitPrice;
    $item->invoice()->associate($invoice);
    $item->save();
}

echo 'Invoice: ' . $invoice->invoice_number . PHP_EOL;
echo 'Status: ' . $invoice->status->value . PHP_EOL;
echo 'Items: ' . $invoice->items->count() . PHP_EOL;

$invoice->status = InvoiceStatus::Paid;
$invoice->save();

$found = Invoice::find($invoice->id);

echo 'Updated status: ' . $found->status->value . PHP_EOL;
echo 'First item: ' . $found->items->first()->description . PHP_EOL;
echo 'Paid invoices: ' . Invoice::where('status', InvoiceStatus::Paid->value)->count() . PHP_EOL;
