import PageLayout from '../components/PageLayout.jsx'
import { useAuth } from '../auth/useAuth.js'

export default function ProfilePage() {
  const { user } = useAuth()

  return (
    <PageLayout title="Profile" breadcrumbItems={['Profile']}>
      <section className="mx-auto max-w-2xl px-4 py-10 sm:px-6">
        <div className="rounded-2xl border border-green-100 bg-white p-6 shadow-sm sm:p-8">
          <p className="text-sm text-gray-600">
            Your account information
          </p>
          <dl className="mt-6 divide-y divide-gray-100">
            <div className="grid gap-1 py-4 sm:grid-cols-[150px_1fr]">
              <dt className="text-sm font-medium text-gray-500">Name</dt>
              <dd className="font-semibold text-gray-900">{user?.name}</dd>
            </div>
            <div className="grid gap-1 py-4 sm:grid-cols-[150px_1fr]">
              <dt className="text-sm font-medium text-gray-500">Email</dt>
              <dd className="font-semibold text-gray-900">{user?.email}</dd>
            </div>
          </dl>
        </div>
      </section>
    </PageLayout>
  )
}
