export function getContentMediaLayout(media) {
  const items = Array.isArray(media) ? media : []
  const count = items.length

  if (count === 0) {
    return { layout: 'empty', visibleItems: [], hiddenCount: 0 }
  }

  const visibleCount = count > 6 ? 4 : count
  const hiddenCount = Math.max(0, count - visibleCount)
  const visibleItems = items.slice(0, visibleCount).map((item, index) => ({
    ...item,
    index,
    showHiddenCount: index === visibleCount - 1 && hiddenCount > 0,
  }))

  let layout
  if (count === 1) {
    layout = 'single'
  } else if (count === 2) {
    layout = 'split'
  } else if (count === 3) {
    layout = 'featured'
  } else if (count === 4) {
    layout = 'grid-four'
  } else if (count === 5) {
    layout = 'grid-five'
  } else if (count === 6) {
    layout = 'grid-six'
  } else {
    layout = 'overflow'
  }

  return {
    layout,
    visibleItems,
    hiddenCount,
  }
}
