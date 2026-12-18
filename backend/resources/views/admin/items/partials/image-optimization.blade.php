<section class="card" data-image-optimization
    data-pending-url="{{ route('admin.items.image-optimization.pending') }}"
    data-process-url="{{ route('admin.items.image-optimization.process', ['optimization' => '__id__']) }}"
    @if ($bulk)
        data-scan-url="{{ route('admin.items.image-optimization.scan') }}"
        data-storage-key="product-image-bulk-{{ auth('management')->id() }}"
    @endif
>
    @if ($bulk)
        <h2>Product image optimization</h2>
        <p>Convert existing product photos and option images once. Original files are kept.</p>
        <button class="button button-primary" type="button" data-image-bulk>Optimize all product images</button>
        @if ($failedImageCount > 0)
            <div data-image-previous-failures>
                <p>{{ $failedImageCount }} image(s) previously failed. Run optimization again to retry.</p>
                <ul>
                    @foreach ($failedImages as $image)
                        <li>{{ $image->source_path }} · {{ $image->error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    @else
        <h2>Product image optimization</h2>
    @endif
    <div data-image-progress hidden>
        <p data-image-status role="status" aria-live="polite"></p>
        <progress data-image-bar max="100" value="0" aria-label="Product image optimization progress" style="width: 100%"></progress>
        <p>Keep this page open while images are being processed.</p>
        <ul data-image-errors></ul>
        <button class="button" type="button" data-image-retry hidden>Retry</button>
    </div>
</section>
