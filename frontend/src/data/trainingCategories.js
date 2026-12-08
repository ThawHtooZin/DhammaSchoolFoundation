export const TRAINING_CATEGORIES = [
  { id: 'primary', title: 'Primary', translationKey: 'Primary' },
  { id: 'middle', title: 'Middle', translationKey: 'Middle' },
  { id: 'high', title: 'High School', translationKey: 'High School' },
]

export function getTrainingCategory(searchParams) {
  const category = searchParams.get('category')
  return TRAINING_CATEGORIES.some((item) => item.id === category)
    ? category
    : TRAINING_CATEGORIES[0].id
}

