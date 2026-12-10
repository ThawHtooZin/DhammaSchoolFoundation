<aside class="admin-sidebar">
    <a class="admin-brand" href="{{ route('admin.dashboard') }}">
        <img class="admin-brand-logo" src="{{ asset('images/dhammaschoollogo.png') }}" alt="Dhamma School Foundation">
        <span class="admin-brand-name">Dhamma School Foundation</span>
    </a>

    <nav class="admin-nav" aria-label="Admin navigation">
        <a @class(['active' => request()->routeIs('admin.dashboard')]) aria-current="{{ request()->routeIs('admin.dashboard') ? 'page' : 'false' }}" href="{{ route('admin.dashboard') }}">
            <span class="admin-nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="8" height="8"/><rect x="13" y="3" width="8" height="5"/><rect x="13" y="10" width="8" height="11"/><rect x="3" y="13" width="8" height="8"/></svg></span>
            <span>Dashboard</span>
        </a>

        @canany(['users.view', 'management-accounts.view', 'roles.view'])
            <details class="admin-nav-group" @if(request()->routeIs('admin.users.*', 'admin.management-accounts.*', 'admin.roles.*')) open @endif>
                <summary><span>People &amp; access</span><svg class="admin-nav-chevron" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m6 8 4 4 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></summary>
                <div class="admin-nav-group-links">
                    @can('users.view')
                        <a @class(['active' => request()->routeIs('admin.users.*')]) aria-current="{{ request()->routeIs('admin.users.*') ? 'page' : 'false' }}" href="{{ route('admin.users.index') }}"><span>User Management</span></a>
                    @endcan
                    @can('management-accounts.view')
                        <a @class(['active' => request()->routeIs('admin.management-accounts.*')]) aria-current="{{ request()->routeIs('admin.management-accounts.*') ? 'page' : 'false' }}" href="{{ route('admin.management-accounts.index') }}"><span>Admin Management</span></a>
                    @endcan
                    @can('roles.view')
                        <a @class(['active' => request()->routeIs('admin.roles.*')]) aria-current="{{ request()->routeIs('admin.roles.*') ? 'page' : 'false' }}" href="{{ route('admin.roles.index') }}"><span>Roles</span></a>
                    @endcan
                </div>
            </details>
        @endcanany

        @canany(['items.view', 'orders.view', 'payment-methods.view'])
            <details class="admin-nav-group" @if(request()->routeIs('admin.items.*', 'admin.orders.*', 'admin.payment-methods.*')) open @endif>
                <summary><span>Store</span><svg class="admin-nav-chevron" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m6 8 4 4 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></summary>
                <div class="admin-nav-group-links">
                    @can('items.view')<a @class(['active' => request()->routeIs('admin.items.*')]) aria-current="{{ request()->routeIs('admin.items.*') ? 'page' : 'false' }}" href="{{ route('admin.items.index') }}"><span>Items</span></a>@endcan
                    @can('orders.view')<a @class(['active' => request()->routeIs('admin.orders.*')]) aria-current="{{ request()->routeIs('admin.orders.*') ? 'page' : 'false' }}" href="{{ route('admin.orders.index') }}"><span>Orders</span></a>@endcan
                    @can('payment-methods.view')<a @class(['active' => request()->routeIs('admin.payment-methods.*')]) aria-current="{{ request()->routeIs('admin.payment-methods.*') ? 'page' : 'false' }}" href="{{ route('admin.payment-methods.index') }}"><span>Payment methods</span></a>@endcan
                </div>
            </details>
        @endcanany

        @canany(['announcements.view', 'activities.view'])
            <details class="admin-nav-group" @if(request()->routeIs('admin.announcements.*', 'admin.activities.*')) open @endif>
                <summary><span>Content</span><svg class="admin-nav-chevron" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m6 8 4 4 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></summary>
                <div class="admin-nav-group-links">
                    @can('announcements.view')<a @class(['active' => request()->routeIs('admin.announcements.*')]) aria-current="{{ request()->routeIs('admin.announcements.*') ? 'page' : 'false' }}" href="{{ route('admin.announcements.index') }}"><span>Announcements</span></a>@endcan
                    @can('activities.view')<a @class(['active' => request()->routeIs('admin.activities.*')]) aria-current="{{ request()->routeIs('admin.activities.*') ? 'page' : 'false' }}" href="{{ route('admin.activities.index') }}"><span>Activities</span></a>@endcan
                </div>
            </details>
        @endcanany

        @canany(['tot-grades.view', 'tot-lessons.view'])
            <details class="admin-nav-group" @if(request()->routeIs('admin.tot.*')) open @endif>
                <summary><span>Training videos</span><svg class="admin-nav-chevron" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m6 8 4 4 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></summary>
                <div class="admin-nav-group-links">
                    @can('tot-grades.view')
                        <a @class(['active' => request()->routeIs('admin.tot.student.index') || (request()->routeIs('admin.tot.grades.*') && request('collection', 'student') === 'student')]) aria-current="{{ (request()->routeIs('admin.tot.student.index') || (request()->routeIs('admin.tot.grades.*') && request('collection', 'student') === 'student')) ? 'page' : 'false' }}" href="{{ route('admin.tot.student.index') }}"><span>Student courses</span></a>
                        <a @class(['active' => request()->routeIs('admin.tot.teacher.index') || (request()->routeIs('admin.tot.grades.*') && request('collection') === 'teacher')]) aria-current="{{ (request()->routeIs('admin.tot.teacher.index') || (request()->routeIs('admin.tot.grades.*') && request('collection') === 'teacher')) ? 'page' : 'false' }}" href="{{ route('admin.tot.teacher.index') }}"><span>Teacher courses</span></a>
                    @endcan
                    @can('tot-lessons.view')
                        <a @class(['active' => request()->routeIs('admin.tot.student.lessons') || (request()->routeIs('admin.tot.lessons.*') && request('collection', 'student') === 'student')]) aria-current="{{ (request()->routeIs('admin.tot.student.lessons') || (request()->routeIs('admin.tot.lessons.*') && request('collection', 'student') === 'student')) ? 'page' : 'false' }}" href="{{ route('admin.tot.student.lessons') }}"><span>Student lessons</span></a>
                        <a @class(['active' => request()->routeIs('admin.tot.teacher.lessons') || (request()->routeIs('admin.tot.lessons.*') && request('collection') === 'teacher')]) aria-current="{{ (request()->routeIs('admin.tot.teacher.lessons') || (request()->routeIs('admin.tot.lessons.*') && request('collection') === 'teacher')) ? 'page' : 'false' }}" href="{{ route('admin.tot.teacher.lessons') }}"><span>Teacher lessons</span></a>
                    @endcan
                </div>
            </details>
        @endcanany

        @canany(['media-gallery.view', 'media-magazines.view', 'media-classes.view', 'media-grade-songs.view', 'media-dhamma-songs.view'])
            <details class="admin-nav-group" @if(request()->routeIs('admin.media.*')) open @endif>
                <summary><span>Media library</span><svg class="admin-nav-chevron" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m6 8 4 4 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></summary>
                <div class="admin-nav-group-links">
                    @can('media-gallery.view')<a @class(['active' => request()->routeIs('admin.media.gallery.*')]) aria-current="{{ request()->routeIs('admin.media.gallery.*') ? 'page' : 'false' }}" href="{{ route('admin.media.gallery.index') }}"><span>Photo gallery</span></a>@endcan
                    @can('media-magazines.view')<a @class(['active' => request()->routeIs('admin.media.magazines.*')]) aria-current="{{ request()->routeIs('admin.media.magazines.*') ? 'page' : 'false' }}" href="{{ route('admin.media.magazines.index') }}"><span>Magazines</span></a>@endcan
                    @canany(['media-classes.view', 'media-grade-songs.view'])
                        @can('media-classes.view')<a @class(['active' => request()->routeIs('admin.media.classes.*')]) aria-current="{{ request()->routeIs('admin.media.classes.*') ? 'page' : 'false' }}" href="{{ route('admin.media.classes.index') }}"><span>Song classes</span></a>@endcan
                        @can('media-grade-songs.view')<a @class(['active' => request()->routeIs('admin.media.grade-songs.*')]) aria-current="{{ request()->routeIs('admin.media.grade-songs.*') ? 'page' : 'false' }}" href="{{ route('admin.media.grade-songs.index') }}"><span>Songs by class</span></a>@endcan
                    @endcanany
                    @can('media-dhamma-songs.view')<a @class(['active' => request()->routeIs('admin.media.dhamma-songs.*')]) aria-current="{{ request()->routeIs('admin.media.dhamma-songs.*') ? 'page' : 'false' }}" href="{{ route('admin.media.dhamma-songs.index') }}"><span>Dhamma School Songs</span></a>@endcan
                </div>
            </details>
        @endcanany
    </nav>
</aside>
