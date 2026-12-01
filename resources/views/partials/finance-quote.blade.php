@php
    $message = 'Hello Konastone, I would like a vehicle financing quote.';

    if (isset($quoteVehicle) && $quoteVehicle->status !== \App\Enums\VehicleStatus::Sold) {
        $message .= ' Vehicle: '.$quoteVehicle->year.' '.$quoteVehicle->brand->name.' '.$quoteVehicle->model.' '.route('inventory.show', $quoteVehicle);
    }
@endphp
<a class="th-btn" href="{{ config('dealership.contact.whatsapp_url').'?'.http_build_query(['text' => $message], '', '&', PHP_QUERY_RFC3986) }}" target="_blank" rel="noopener noreferrer">Request a financing quote</a>
