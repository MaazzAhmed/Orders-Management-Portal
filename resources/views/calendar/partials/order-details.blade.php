<p>
    <strong>Order ID:</strong>
    {{ $order->order_id }}
</p>

<p>
    <strong>Department:</strong>
    {{ optional($order->department)->name ?? 'N/A' }}
</p>

<p>
    <strong>Order Deadline:</strong>
    {{ optional($order->deadline)->format('d M Y h:i A') ?? 'N/A' }}
</p>

<p>
    <strong>Writer Deadline:</strong>
    {{ optional($order->writer_deadline)->format('d M Y h:i A') ?? 'N/A' }}
</p>

<p>
    <strong>Status:</strong>
    {{ $order->status ?? 'N/A' }}
</p>

<p>
    <strong>Service Type:</strong>
    {{ $order->service_type ?? 'N/A' }}
</p>

<p>
    <strong>Product Type:</strong>
    {{ $order->product_type ?? 'N/A' }}
</p>

<p>
    <strong>Academic Level:</strong>
    {{ $order->academic_level ?? 'N/A' }}
</p>

<p>
    <strong>Subject Area:</strong>
    {{ $order->subject_area ?? 'N/A' }}
</p>

<p>
    <strong>Referencing Style:</strong>
    {{ $order->referencing_style ?? 'N/A' }}
</p>

<p>
    <strong>Pages:</strong>
    {{ $order->number_of_pages ?? 'N/A' }}
</p>

<p>
    <strong>References:</strong>
    {{ $order->number_of_references ?? 'N/A' }}
</p>

@if($order->description)
    <hr>
    <h6 class="fw-bold">Order Description</h6>
    <div>
        {!! $order->description !!}
    </div>
@endif
