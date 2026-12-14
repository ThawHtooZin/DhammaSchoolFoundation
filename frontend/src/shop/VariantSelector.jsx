import { useLanguage } from '../i18n/useLanguage.js'

function matches(variant, selection, groupName, valueName) {
  if (variant.optionValues?.[groupName] !== valueName) return false
  return Object.entries(selection).every(([key, value]) => key === groupName || variant.optionValues?.[key] === value)
}

export default function VariantSelector({ product, selection, onSelect }) {
  const { t } = useLanguage()
  const groups = Object.entries(product.options || {})

  if (groups.length === 0) return null

  return (
    <div className="dsf-option-groups">
      {groups.map(([groupName, values]) => (
        <fieldset className="dsf-option-group" key={groupName}>
          <legend>{t(groupName)}</legend>
          <div className="dsf-option-buttons">
            {Object.entries(values || {}).map(([valueName, config]) => {
              const matchingVariants = product.variants.filter((variant) => matches(variant, selection, groupName, valueName))
              const available = matchingVariants.some((variant) => variant.isActive && variant.stock > 0)
              const thumbnail = matchingVariants.map((variant) => variant.buttonImages?.[groupName]).find(Boolean)
                || config?.thumbnail_url
              return (
                <button
                  aria-pressed={selection[groupName] === valueName}
                  className="dsf-option-button"
                  disabled={!available}
                  key={valueName}
                  onClick={() => onSelect(groupName, valueName)}
                  type="button"
                >
                  {thumbnail && <img alt="" src={thumbnail} />}
                  <span>{t(valueName)}</span>
                </button>
              )
            })}
          </div>
        </fieldset>
      ))}
    </div>
  )
}
