@extends('admin.layouts.app')
@section('title', 'School Registers')
@section('page-title', 'School Registers')
@section('content')
    <div class="page-heading"><div><h1>School Registers</h1><p>Submitted school applications and class registers</p></div></div>
    <section class="card" aria-label="School register submissions">
        <div class="card-header"><h2>Submissions</h2><span class="badge">{{ $submissions->total() }} total</span></div>
        <div class="table-wrap">
            <table><thead><tr><th>School name</th><th>Application date</th><th>Submitted</th></tr></thead>
                <tbody>
                    @forelse ($submissions as $submission)
                        <tr><td><a class="school-register-link" href="{{ route('admin.school-registers.show', $submission) }}">{{ $submission->school_name }}</a></td><td>{{ $submission->application_date->format('Y-m-d') }}</td><td>{{ $submission->created_at->format('Y-m-d H:i') }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="text-muted">No school registers have been submitted.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $submissions->links() }}</div>
    </section>
@endsection
@push('styles')<style>.school-register-link{color:#126B36;font-weight:650}.school-register-link:hover{text-decoration:underline}</style>@endpush
