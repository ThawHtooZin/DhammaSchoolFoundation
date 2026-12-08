import { useSearchParams } from 'react-router-dom'
import { useLanguage } from '../i18n/useLanguage.js'
import { getTrainingCategory, TRAINING_CATEGORIES } from '../data/trainingCategories.js'

export default function TrainingCategoryTabs() {
  const { t } = useLanguage()
  const [searchParams, setSearchParams] = useSearchParams()
  const selectedCategory = getTrainingCategory(searchParams)

  function selectCategory(categoryId, shouldFocus = false) {
    const nextParams = new URLSearchParams(searchParams)
    nextParams.set('category', categoryId)
    setSearchParams(nextParams)
    if (shouldFocus) {
      requestAnimationFrame(() => document.getElementById(`training-category-${categoryId}`)?.focus())
    }
  }

  function handleTabKeyDown(event, currentIndex) {
    let nextIndex
    if (event.key === 'ArrowRight') nextIndex = (currentIndex + 1) % TRAINING_CATEGORIES.length
    if (event.key === 'ArrowLeft') nextIndex = (currentIndex - 1 + TRAINING_CATEGORIES.length) % TRAINING_CATEGORIES.length
    if (event.key === 'Home') nextIndex = 0
    if (event.key === 'End') nextIndex = TRAINING_CATEGORIES.length - 1
    if (nextIndex === undefined) return
    event.preventDefault()
    selectCategory(TRAINING_CATEGORIES[nextIndex].id, true)
  }

  return (
    <div role="tablist" aria-label={t('School category')} className="flex w-full gap-2 overflow-x-auto rounded-2xl bg-green-50 p-2">
      {TRAINING_CATEGORIES.map((category, index) => {
        const selected = category.id === selectedCategory
        return (
          <button
            key={category.id}
            type="button"
            role="tab"
            id={`training-category-${category.id}`}
            aria-controls="video-course-list"
            aria-selected={selected}
            tabIndex={selected ? 0 : -1}
            onClick={() => selectCategory(category.id)}
            onKeyDown={(event) => handleTabKeyDown(event, index)}
            className={`min-h-11 flex-1 whitespace-nowrap rounded-xl px-4 py-2 text-sm font-semibold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-800 ${selected ? 'bg-green-800 text-white shadow-sm' : 'text-green-900 hover:bg-white'}`}
          >
            {t(category.translationKey)}
          </button>
        )
      })}
    </div>
  )
}
