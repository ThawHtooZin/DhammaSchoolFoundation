@extends('admin.layouts.app')
@section('title', 'Magazines & Journals')
@section('page-title', 'Magazines & Journals')
@section('content')
    <div class="page-heading"><div><h1>Magazines &amp; Journals</h1><p>Manage magazine and journal publications and PDF files.</p></div>@can('media-magazines.create')<a class="button button-primary" href="{{ route('admin.media.magazines.create') }}">Add publication</a>@endcan</div>
    @php
        $pdfCapacityBytes = \App\Services\MagazinePdfStorage::CAPACITY_BYTES;
        $pdfPercent = min(100, $pdfUsedBytes / $pdfCapacityBytes * 100);
        $pdfUsedLabel = $pdfUsedBytes >= 1024 ** 3
            ? number_format($pdfUsedBytes / 1024 ** 3, 2).' GB'
            : number_format($pdfUsedBytes / 1024 ** 2, 1).' MB';
    @endphp
    <section class="card" style="margin-bottom: 18px" aria-labelledby="pdf-storage-title">
        <div class="card-body">
            <h2 id="pdf-storage-title">PDF storage</h2>
            <p class="text-muted">Magazines and journals share this 2 GB limit. Drafts are included.</p>
            <progress value="{{ min($pdfUsedBytes, $pdfCapacityBytes) }}" max="{{ $pdfCapacityBytes }}" aria-label="PDF storage used" style="display: block; width: 100%; height: 16px; accent-color: #126b36; margin: 12px 0"></progress>
            <p><strong>{{ $pdfUsedLabel }} of 2 GB used</strong> · {{ number_format($pdfPercent, 1) }}%</p>
            @if($pdfUsedBytes > $pdfCapacityBytes)
                <p class="text-error">Existing PDFs exceed the storage limit. Remove PDFs to free space.</p>
            @endif
        </div>
    </section>
    <section class="card">
        <div class="table-wrap">
            <table>
                <thead><tr><th>Publication</th><th>Type</th><th>Publication date</th><th>PDF</th><th>Status</th><th>Order</th><th></th></tr></thead>
                <tbody>
                    @forelse ($issues as $issue)
                        <tr>
                            <td><a href="{{ route('admin.media.magazines.show', $issue) }}">{{ $issue->title_en }}</a></td>
                            <td>{{ $issue->is_journal ? 'Journal' : 'Magazine' }}</td>
                            <td>{{ $issue->publication_date->format('Y-m-d') }}</td>
                            <td>
                                @if($issue->pdf_path)
                                    <a href="{{ route('admin.media.magazines.pdf', $issue) }}" target="_blank" rel="noreferrer">Open PDF</a>
                                    @if($issue->pdf_size !== null)<span class="text-muted"> · {{ number_format($issue->pdf_size / 1024 / 1024, 1) }} MB</span>@endif
                                @else
                                    <span class="text-muted">Not uploaded</span>
                                @endif
                            </td>
                            <td>{{ $issue->is_published ? 'Published' : 'Draft' }}</td>
                            <td>
                                @can('media-magazines.reorder')
                                    <form class="actions" method="POST" action="{{ route('admin.media.magazines.reorder', $issue) }}">
                                        @csrf
                                        <input aria-label="Issue order" class="form-control w-20" name="sort_order" type="number" min="0" value="{{ $issue->sort_order }}">
                                        <button class="button">Save order</button>
                                    </form>
                                @else
                                    {{ $issue->sort_order }}
                                @endcan
                            </td>
                            <td class="actions">
                                <a class="button" href="{{ route('admin.media.magazines.show', $issue) }}">View</a>
                                @can('media-magazines.update')<a class="button" href="{{ route('admin.media.magazines.edit', $issue) }}">Edit</a>@endcan
                                @can('media-magazines.publish')
                                    <form method="POST" action="{{ route('admin.media.magazines.publication', $issue) }}">
                                        @csrf
                                        <input type="hidden" name="is_published" value="{{ $issue->is_published ? 0 : 1 }}">
                                        <button class="button" type="submit">{{ $issue->is_published ? 'Unpublish' : 'Publish' }}</button>
                                    </form>
                                @endcan
                                @can('media-magazines.delete')
                                    <form method="POST" action="{{ route('admin.media.magazines.destroy', $issue) }}" onsubmit="return confirm('Delete this issue?')">
                                        @csrf @method('DELETE')
                                        <button class="button button-danger" type="submit">Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-muted">No magazine or journal publications yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $issues->links() }}</div>
    </section>
@endsection
