@extends('admin.layouts.app')
@section('title', 'Photo gallery')
@section('page-title', 'Photo gallery')
@section('content')
    <div class="page-heading"><div><h1>Photo gallery</h1><p>Albums, photos, and publication status.</p></div>@can('media-gallery.create')<a class="button button-primary" href="{{ route('admin.media.gallery.create') }}">Add album</a>@endcan</div>
    <section class="card"><div class="table-wrap"><table><thead><tr><th>Album</th><th>Photos</th><th>Status</th><th>Order</th><th></th></tr></thead><tbody>
        @forelse ($albums as $album)
            <tr><td><a href="{{ route('admin.media.gallery.show', $album) }}">{{ $album->title_en }}</a><div class="text-muted">{{ $album->title_my }}</div></td><td>{{ $album->photos_count }}</td><td>{{ $album->is_published ? 'Published' : 'Draft' }}</td><td>@can('media-gallery.reorder')<form class="actions" method="POST" action="{{ route('admin.media.gallery.reorder', $album) }}">@csrf<input aria-label="Album order" class="form-control w-20" name="sort_order" type="number" min="0" value="{{ $album->sort_order }}"><button class="button" type="submit">Save</button></form>@else{{ $album->sort_order }}@endcan</td><td class="actions"><a class="button" href="{{ route('admin.media.gallery.show', $album) }}">View</a>@can('media-gallery.update')<a class="button" href="{{ route('admin.media.gallery.edit', $album) }}">Edit</a>@endcan
                @can('media-gallery.publish')<form method="POST" action="{{ route('admin.media.gallery.publication', $album) }}">@csrf<input type="hidden" name="is_published" value="{{ $album->is_published ? 0 : 1 }}"><button class="button" type="submit">{{ $album->is_published ? 'Unpublish' : 'Publish' }}</button></form>@endcan
                @can('media-gallery.delete')<form method="POST" action="{{ route('admin.media.gallery.destroy', $album) }}" onsubmit="return confirm('Delete this album and its photos?')">@csrf @method('DELETE')<button class="button button-danger" type="submit">Delete</button></form>@endcan</td></tr>
        @empty<tr><td colspan="5" class="text-muted">No albums yet.</td></tr>@endforelse
    </tbody></table></div><div class="pagination">{{ $albums->links() }}</div></section>
@endsection
