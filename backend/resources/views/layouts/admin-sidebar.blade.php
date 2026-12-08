<aside class="admin-sidebar">
    <a class="admin-brand" href="{{ route('admin.dashboard') }}">
        <img class="admin-brand-logo" src="{{ asset('images/dhammaschoollogo.png') }}" alt="">
        <span class="admin-brand-name">Dhamma School Foundation</span>
    </a>

    <p class="admin-nav-label">Administration</p>
    <nav class="admin-nav" aria-label="Admin navigation">
        @can('users.view')
            <a @class(['active' => request()->routeIs('admin.users.*')]) href="{{ route('admin.users.index') }}">
                <span class="admin-nav-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="7" r="4"></circle>
                        <path d="M4 21a8 8 0 0 1 16 0"></path>
                    </svg>
                </span>
                <span>User Management</span>
            </a>
        @endcan
        @can('management-accounts.view')
            <a @class(['active' => request()->routeIs('admin.management-accounts.*')])
                href="{{ route('admin.management-accounts.index') }}">
                <span class="admin-nav-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="6.5" r="3.5"></circle>
                        <path d="M4 21c.5-4.1 3.2-6.2 8-6.2s7.5 2.1 8 6.2"></path>
                        <path d="m9.5 15 2.5 2 2.5-2M12 17l-1 4h2l-1-4"></path>
                    </svg>
                </span>
                <span>Admin Management</span>
            </a>
        @endcan
        @can('roles.view')
            <a @class(['active' => request()->routeIs('admin.roles.*')]) href="{{ route('admin.roles.index') }}">
                <span class="admin-nav-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M12 3 20 6v5c0 5-3.4 8.5-8 10-4.6-1.5-8-5-8-10V6l8-3Z"></path>
                    </svg>
                </span>
                <span>Roles</span>
            </a>
        @endcan
        @can('items.view')
            <a @class(['active' => request()->routeIs('admin.items.*')]) href="{{ route('admin.items.index') }}">
                <span class="admin-nav-icon" aria-hidden="true">I</span>
                <span>Items</span>
            </a>
        @endcan
        @can('orders.view')
            <a @class(['active' => request()->routeIs('admin.orders.*')]) href="{{ route('admin.orders.index') }}">
                <span class="admin-nav-icon" aria-hidden="true">O</span>
                <span>Orders</span>
            </a>
        @endcan
        @can('payment-methods.view')
            <a @class(['active' => request()->routeIs('admin.payment-methods.*')])
                href="{{ route('admin.payment-methods.index') }}">
                <span class="admin-nav-icon" aria-hidden="true">P</span>
                <span>Payment Methods</span>
            </a>
        @endcan
        @can('announcements.view')
            <a @class(['active' => request()->routeIs('admin.announcements.*')])
                href="{{ route('admin.announcements.index') }}">
                <span class="admin-nav-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 13V8a1 1 0 0 1 1-1h2l10-4v16L7 15H5a1 1 0 0 1-1-1v-1Z"></path>
                        <path d="m7 15 2 6h4l-2-5"></path>
                        <path d="M21 8v5"></path>
                    </svg>
                </span>
                <span>Announcements</span>
            </a>
        @endcan
        @canany(['tot-grades.view', 'tot-lessons.view'])
            <div>
                <p id="tot-management-nav-label" class="admin-nav-label">Training Videos</p>
                <div class="admin-nav" role="group" aria-labelledby="tot-management-nav-label">
                    @can('tot-grades.view')
                        <a @class(['active' => request()->routeIs('admin.tot.student.index') || (request()->routeIs('admin.tot.grades.*') && request('collection', 'student') === 'student')])
                            href="{{ route('admin.tot.student.index') }}">
                            <span class="admin-nav-icon" aria-hidden="true">G</span>
                            <span>Student Teaching Videos</span>
                        </a>
                        <a @class(['active' => request()->routeIs('admin.tot.teacher.index') || (request()->routeIs('admin.tot.grades.*') && request('collection') === 'teacher')]) href="{{ route('admin.tot.teacher.index') }}"><span class="admin-nav-icon" aria-hidden="true">T</span><span>Teacher Training Videos</span></a>
                    @endcan
                    @can('tot-lessons.view')
                        <a @class(['active' => request()->routeIs('admin.tot.student.lessons') || (request()->routeIs('admin.tot.lessons.*') && request('collection', 'student') === 'student')]) href="{{ route('admin.tot.student.lessons') }}">
                            <span class="admin-nav-icon" aria-hidden="true">L</span>
                            <span>Student Video Lessons</span>
                        </a>
                        <a @class(['active' => request()->routeIs('admin.tot.teacher.lessons') || (request()->routeIs('admin.tot.lessons.*') && request('collection') === 'teacher')]) href="{{ route('admin.tot.teacher.lessons') }}"><span class="admin-nav-icon" aria-hidden="true">L</span><span>Teacher Video Lessons</span></a>
                    @endcan
                </div>
            </div>
        @endcanany
        @can('activities.view')
            <a @class(['active' => request()->routeIs('admin.activities.*')])
                href="{{ route('admin.activities.index') }}">
                <span class="admin-nav-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                        <path d="m10 9 5 3-5 3V9Z"></path>
                    </svg>
                </span>
                <span>Activities</span>
            </a>
        @endcan
    </nav>
</aside>
