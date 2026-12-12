import { useLanguage } from '../../i18n/useLanguage.js'

const MediaPageHeading = ({ title, light = false }) => {
  const { t } = useLanguage()

  return (
    <div className="mb-7 flex flex-wrap items-end justify-between gap-3">
      <h2 className={`text-2xl font-bold leading-tight sm:text-[1.75rem] ${light ? 'text-white' : 'text-[var(--media-primary-text)]'}`}>{t(title)}</h2>
    </div>
  )
}

export default MediaPageHeading
