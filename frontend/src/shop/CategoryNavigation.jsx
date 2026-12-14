import { useLanguage } from '../i18n/useLanguage.js'

export default function CategoryNavigation({ categories, selected, onSelect }) {
  const { t, language } = useLanguage()

  return (
    <section className="dsf-category-section" aria-labelledby="shop-categories-title">
      <div className="dsf-shop-section-heading">
        <h2 id="shop-categories-title">{t('Browse categories')}</h2>
      </div>
      <nav aria-label={t('Browse categories')} className="dsf-category-links">
        <button aria-current={selected === null ? 'page' : undefined} onClick={() => onSelect(null)} type="button">{t('All items')}</button>
        {categories.map((category) => (
          <button aria-current={selected === category.id ? 'page' : undefined} key={category.id} onClick={() => onSelect(category.id)} type="button">{language === 'my' ? category.name_mm || category.name : category.name}</button>
        ))}
      </nav>
    </section>
  )
}
