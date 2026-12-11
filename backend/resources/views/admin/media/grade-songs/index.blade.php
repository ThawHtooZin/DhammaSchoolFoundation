@extends('admin.layouts.app')
@section('title', 'Songs by Grade')
@section('page-title', 'Songs by Grade')
@section('content')
    @php
        $gradeBands = ['Primary' => [], 'Middle' => [], 'High' => [], 'Other' => []];
        foreach ($grades as $grade) {
            $gradeName = trim($grade->name_en);
            if (strcasecmp($gradeName, 'Kindergarten') === 0 || preg_match('/^Grade\\s*[1-5]$/i', $gradeName)) {
                $gradeBands['Primary'][] = $grade;
            } elseif (preg_match('/^Grade\\s*[6-9]$/i', $gradeName)) {
                $gradeBands['Middle'][] = $grade;
            } elseif (preg_match('/^Grade\\s*(1[0-2])$/i', $gradeName)) {
                $gradeBands['High'][] = $grade;
            } else {
                $gradeBands['Other'][] = $grade;
            }
        }
        $invalidForm = old('_form');
    @endphp

    <div class="page-heading">
        <div>
            <h1>Songs by Grade</h1>
            <p>Manage audio tracks by grade and school level.</p>
        </div>
        @can('media-grades.create')
            <button class="button button-primary" data-open-dialog="add-grade-dialog" type="button">Add grade</button>
        @endcan
    </div>

    @if ($grades->isEmpty())
        <section class="card card-body"><p class="m-0 text-muted">No grades have been created yet.</p></section>
    @else
        <div class="grade-bands-grid">
            @foreach ($gradeBands as $bandName => $bandGrades)
                @if ($bandName !== 'Other' || count($bandGrades))
                    <section class="grade-band {{ $bandName === 'Other' ? 'grade-band-other' : '' }}">
                    <h2>{{ $bandName }}</h2>
                    @if (count($bandGrades))
                        <div aria-label="{{ $bandName }} grades" class="grade-accordion-list">
                            @foreach ($bandGrades as $grade)
                            <details class="grade-accordion" name="song-grade-accordion" @if ($grade->id === $selectedGradeId) open @endif>
                                <summary class="grade-accordion-summary">
                                    <span class="grade-accordion-name">{{ $grade->name_en }}</span>
                                    <span class="grade-accordion-summary-meta">
                                        <span>{{ $grade->songs_count }} {{ $grade->songs_count === 1 ? 'song' : 'songs' }}</span>
                                        <span aria-hidden="true" class="grade-accordion-chevron">⌄</span>
                                    </span>
                                </summary>

                                <div class="grade-accordion-content">
                                    <div class="grade-accordion-management">
                                        <span class="badge {{ $grade->is_active ? 'badge-success' : 'badge-muted' }}">{{ $grade->is_active ? 'Active' : 'Inactive' }}</span>
                                        <div class="grade-accordion-actions">
                                            @can('media-grades.update')
                                                <button class="button" data-open-dialog="edit-grade-{{ $grade->id }}-dialog" type="button">Edit grade</button>
                                            @endcan
                                            @can('media-grades.activate')
                                                <form method="POST" action="{{ route('admin.media.grades.activation', $grade) }}">
                                                    @csrf
                                                    <input name="is_active" type="hidden" value="{{ $grade->is_active ? 0 : 1 }}">
                                                    <input name="selected_grade_id" type="hidden" value="{{ $grade->id }}">
                                                    <button class="button" type="submit">{{ $grade->is_active ? 'Deactivate' : 'Activate' }}</button>
                                                </form>
                                            @endcan
                                            @can('media-grades.delete')
                                                @if (! $grade->songs_count)
                                                    <form method="POST" action="{{ route('admin.media.grades.destroy', $grade) }}" onsubmit="return confirm('Delete this grade?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="button button-danger" type="submit">Delete grade</button>
                                                    </form>
                                                @endif
                                            @endcan
                                            @can('media-grade-songs.create')
                                                @if ($grade->is_active)
                                                    <button class="button button-primary" data-open-dialog="add-song-{{ $grade->id }}-dialog" type="button">Add audio</button>
                                                @endif
                                            @endcan
                                        </div>
                                    </div>

                                    @can('media-grade-songs.view')
                                        <div class="grade-song-list" data-grade-song-list>
                                            @forelse ($grade->songs as $song)
                                                <article class="grade-song-row" data-grade-song>
                                                    <div class="grade-song-information">
                                                        <h3>{{ $song->title_en }}</h3>
                                                    </div>
                                                    <audio aria-label="Preview {{ $song->title_en }}" class="grade-song-audio" controls preload="none" src="{{ route('api.media-files.show', ['mediaType' => 'song', 'mediaId' => $song->id, 'variant' => 'grade']) }}"></audio>
                                                    <div class="grade-song-actions">
                                                        @can('media-grade-songs.update')
                                                            <button class="button" data-open-dialog="edit-song-{{ $song->id }}-dialog" type="button">Edit audio</button>
                                                        @endcan
                                                        @can('media-grade-songs.delete')
                                                            <form method="POST" action="{{ route('admin.media.grade-songs.destroy', $song) }}" onsubmit="return confirm('Delete this song?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button class="button button-danger" type="submit">Delete</button>
                                                            </form>
                                                        @endcan
                                                    </div>
                                                </article>
                                            @empty
                                                <p class="grade-song-empty">No songs have been added to this grade yet.</p>
                                            @endforelse
                                            @if ($grade->songs->count() > 4)
                                                @php($songPageCount = (int) ceil($grade->songs->count() / 4))
                                                <nav aria-label="{{ $grade->name_en }} song pages" class="grade-song-pagination" data-grade-song-pagination>
                                                    <button aria-label="Previous page" class="grade-song-page-button" data-page-direction="previous" disabled type="button">
                                                        <svg aria-hidden="true" viewBox="0 0 20 20" fill="none"><path d="m12.5 4.5-5 5 5 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" /></svg>
                                                    </button>
                                                    <span aria-live="polite" class="grade-song-page-count" data-page-count>1 / {{ $songPageCount }}</span>
                                                    <button aria-label="Next page" class="grade-song-page-button" data-page-direction="next" type="button">
                                                        <svg aria-hidden="true" viewBox="0 0 20 20" fill="none"><path d="m7.5 4.5 5 5-5 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" /></svg>
                                                    </button>
                                                </nav>
                                            @endif
                                        </div>
                                    @else
                                        <p class="grade-song-empty">You do not have permission to view songs for this grade.</p>
                                    @endcan
                                </div>
                            </details>
                            @endforeach
                        </div>
                    @else
                        <p class="grade-band-empty">No grades in this level yet.</p>
                    @endif
                    </section>
                @endif
            @endforeach
        </div>
    @endif

    @can('media-grades.create')
        <dialog class="admin-modal" data-form-key="create-grade" id="add-grade-dialog">
            <form class="admin-modal-form" method="POST" action="{{ route('admin.media.grades.store') }}">
                @csrf
                <input name="_form" type="hidden" value="create-grade">
                <div class="admin-modal-header"><div><h2>Add grade</h2><p>Set the grade name and display order.</p></div><button aria-label="Close" class="modal-close" data-close-dialog type="button">×</button></div>
                <div class="form-grid">
                    <div class="form-field"><label for="new-grade-name-en">Grade name</label><input class="form-control" id="new-grade-name-en" maxlength="80" name="name_en" required value="{{ $invalidForm === 'create-grade' ? old('name_en') : '' }}">@error('name_en')<p class="text-error">{{ $message }}</p>@enderror</div>
                    <div class="form-field"><label for="new-grade-sort-order">Display order</label><input class="form-control" id="new-grade-sort-order" min="0" name="sort_order" required type="number" value="{{ $invalidForm === 'create-grade' ? old('sort_order', 0) : 0 }}">@error('sort_order')<p class="text-error">{{ $message }}</p>@enderror</div>
                    <div class="form-field"><label class="inline-flex items-center gap-2"><input name="is_active" type="checkbox" value="1" @checked($invalidForm === 'create-grade' ? old('is_active') : true)> Active for new songs</label></div>
                </div>
                <div class="admin-modal-footer"><button class="button" data-close-dialog type="button">Cancel</button><button class="button button-primary" type="submit">Create grade</button></div>
            </form>
        </dialog>
    @endcan

    @foreach ($grades as $grade)
        @can('media-grades.update')
            <dialog class="admin-modal" data-form-key="edit-grade-{{ $grade->id }}" id="edit-grade-{{ $grade->id }}-dialog">
                <form class="admin-modal-form" method="POST" action="{{ route('admin.media.grades.update', $grade) }}">
                    @csrf @method('PATCH')
                    <input name="_form" type="hidden" value="edit-grade-{{ $grade->id }}">
                    <div class="admin-modal-header"><div><h2>Edit {{ $grade->name_en }}</h2><p>Update this grade.</p></div><button aria-label="Close" class="modal-close" data-close-dialog type="button">×</button></div>
                    <div class="form-grid">
                        <div class="form-field"><label for="edit-grade-{{ $grade->id }}-name-en">Grade name</label><input class="form-control" id="edit-grade-{{ $grade->id }}-name-en" maxlength="80" name="name_en" required value="{{ $invalidForm === 'edit-grade-'.$grade->id ? old('name_en') : $grade->name_en }}">@error('name_en')@if($invalidForm === 'edit-grade-'.$grade->id)<p class="text-error">{{ $message }}</p>@endif @enderror</div>
                        <div class="form-field"><label for="edit-grade-{{ $grade->id }}-sort-order">Display order</label><input class="form-control" id="edit-grade-{{ $grade->id }}-sort-order" min="0" name="sort_order" required type="number" value="{{ $invalidForm === 'edit-grade-'.$grade->id ? old('sort_order', $grade->sort_order) : $grade->sort_order }}"></div>
                        <div class="form-field"><label class="inline-flex items-center gap-2"><input name="is_active" type="checkbox" value="1" @checked($invalidForm === 'edit-grade-'.$grade->id ? old('is_active') : $grade->is_active)> Active for new songs</label></div>
                    </div>
                    <div class="admin-modal-footer"><button class="button" data-close-dialog type="button">Cancel</button><button class="button button-primary" type="submit">Save grade</button></div>
                </form>
            </dialog>
        @endcan

        @can('media-grade-songs.create')
            @if ($grade->is_active)
                <dialog class="admin-modal" data-form-key="add-song-{{ $grade->id }}" id="add-song-{{ $grade->id }}-dialog">
                    <form class="admin-modal-form" enctype="multipart/form-data" method="POST" action="{{ route('admin.media.grade-songs.store') }}">
                        @csrf
                        <input name="_form" type="hidden" value="add-song-{{ $grade->id }}">
                        <input name="grade_id" type="hidden" value="{{ $grade->id }}">
                        <div class="admin-modal-header"><div><h2>Add audio to {{ $grade->name_en }}</h2><p>Upload an audio track for this grade.</p></div><button aria-label="Close" class="modal-close" data-close-dialog type="button">×</button></div>
                        <div class="form-grid">
                            <div class="form-field"><label for="new-song-{{ $grade->id }}-title">Song title</label><input class="form-control" id="new-song-{{ $grade->id }}-title" maxlength="255" name="title_en" required value="{{ $invalidForm === 'add-song-'.$grade->id ? old('title_en') : '' }}">@error('title_en')@if($invalidForm === 'add-song-'.$grade->id)<p class="text-error">{{ $message }}</p>@endif @enderror</div>
                            <div class="form-field full"><label for="new-song-{{ $grade->id }}-audio">Audio file (MP3, M4A, OGG, WAV)</label><input class="form-control" id="new-song-{{ $grade->id }}-audio" name="audio" type="file" accept="audio/mpeg,audio/mp4,audio/ogg,audio/wav" required>@error('audio')@if($invalidForm === 'add-song-'.$grade->id)<p class="text-error">{{ $message }}</p>@endif @enderror</div>
                        </div>
                        <div class="admin-modal-footer"><button class="button" data-close-dialog type="button">Cancel</button><button class="button button-primary" type="submit">Add audio</button></div>
                    </form>
                </dialog>
            @endif
        @endcan

        @can('media-grade-songs.update')
            @foreach ($grade->songs as $song)
                <dialog class="admin-modal" data-form-key="edit-song-{{ $song->id }}" id="edit-song-{{ $song->id }}-dialog">
                    <form class="admin-modal-form" enctype="multipart/form-data" method="POST" action="{{ route('admin.media.grade-songs.update', $song) }}">
                        @csrf @method('PATCH')
                        <input name="_form" type="hidden" value="edit-song-{{ $song->id }}">
                        <div class="admin-modal-header"><div><h2>Edit audio</h2><p>{{ $song->title_en }} · {{ $grade->name_en }}</p></div><button aria-label="Close" class="modal-close" data-close-dialog type="button">×</button></div>
                        <div class="form-grid">
                            <div class="form-field"><label for="edit-song-{{ $song->id }}-grade">Grade</label><select class="form-control" id="edit-song-{{ $song->id }}-grade" name="grade_id" required>@foreach($grades->where('is_active', true) as $activeGrade)<option value="{{ $activeGrade->id }}" @selected(($invalidForm === 'edit-song-'.$song->id ? old('grade_id', $song->grade_id) : $song->grade_id) == $activeGrade->id)>{{ $activeGrade->name_en }}</option>@endforeach</select>@error('grade_id')@if($invalidForm === 'edit-song-'.$song->id)<p class="text-error">{{ $message }}</p>@endif @enderror</div>
                            <div class="form-field"><label for="edit-song-{{ $song->id }}-title">Song title</label><input class="form-control" id="edit-song-{{ $song->id }}-title" maxlength="255" name="title_en" required value="{{ $invalidForm === 'edit-song-'.$song->id ? old('title_en') : $song->title_en }}">@error('title_en')@if($invalidForm === 'edit-song-'.$song->id)<p class="text-error">{{ $message }}</p>@endif @enderror</div>
                            <div class="form-field"><label for="edit-song-{{ $song->id }}-audio">Replace audio file (optional)</label><input class="form-control" id="edit-song-{{ $song->id }}-audio" name="audio" type="file" accept="audio/mpeg,audio/mp4,audio/ogg,audio/wav"></div>
                        </div>
                        <div class="admin-modal-footer"><button class="button" data-close-dialog type="button">Cancel</button><button class="button button-primary" type="submit">Save audio</button></div>
                    </form>
                </dialog>
            @endforeach
        @endcan
    @endforeach
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('[data-open-dialog]').forEach((button) => {
            button.addEventListener('click', () => document.getElementById(button.dataset.openDialog)?.showModal());
        });
        document.querySelectorAll('[data-close-dialog]').forEach((button) => {
            button.addEventListener('click', () => button.closest('dialog')?.close());
        });
        const invalidForm = @json($invalidForm);
        if (invalidForm) {
            document.querySelector(`[data-form-key="${CSS.escape(invalidForm)}"]`)?.showModal();
        }
        document.querySelectorAll('.admin-modal').forEach((dialog) => {
            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) dialog.close();
            });
        });
        document.querySelectorAll('[data-grade-song-list]').forEach((list) => {
            const songs = Array.from(list.querySelectorAll('[data-grade-song]'));
            const pagination = list.querySelector('[data-grade-song-pagination]');
            if (!pagination) return;

            const pageSize = 4;
            const pageCount = Math.ceil(songs.length / pageSize);
            const pageCountLabel = pagination.querySelector('[data-page-count]');
            let currentPage = 1;

            const renderPage = () => {
                songs.forEach((song, index) => {
                    song.hidden = index < (currentPage - 1) * pageSize || index >= currentPage * pageSize;
                });
                pageCountLabel.textContent = `${currentPage} / ${pageCount}`;
                pagination.querySelector('[data-page-direction="previous"]').disabled = currentPage === 1;
                pagination.querySelector('[data-page-direction="next"]').disabled = currentPage === pageCount;
            };

            pagination.querySelectorAll('[data-page-direction]').forEach((button) => {
                button.addEventListener('click', () => {
                    currentPage += button.dataset.pageDirection === 'next' ? 1 : -1;
                    renderPage();
                });
            });

            renderPage();
        });
    </script>
@endpush
