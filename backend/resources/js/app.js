import './product-image-optimization.js'

const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;',
}[character]))

function initializeVariantBuilder(root) {
    const groupsList = root.querySelector('[data-groups-list]')
    const variantsList = root.querySelector('[data-variants-list]')
    const countLabel = root.querySelector('[data-variant-count]')
    let groups = JSON.parse(root.dataset.groups || '[]')
    const existingVariants = JSON.parse(root.dataset.variants || '[]')

    function renderGroups() {
        groupsList.innerHTML = groups.map((group, groupIndex) => `
            <section class="variant-group" data-group="${groupIndex}">
                <div class="variant-group-top">
                    <label class="sr-only" for="group-name-${groupIndex}">Option group name</label>
                    <input class="form-control" id="group-name-${groupIndex}" name="option_groups[${groupIndex}][name]" value="${escapeHtml(group.name)}" placeholder="Option name, e.g. Grade" required data-group-name>
                    <button type="button" class="button button-danger" data-remove-group="${groupIndex}">Remove group</button>
                </div>
                <div data-values>
                    ${(group.values || []).map((value, valueIndex) => `
                        <div class="variant-value" data-value="${valueIndex}">
                            <label class="sr-only" for="group-${groupIndex}-value-${valueIndex}">Option value</label>
                            <input class="form-control" id="group-${groupIndex}-value-${valueIndex}" name="option_groups[${groupIndex}][values][${valueIndex}][name]" value="${escapeHtml(value.name)}" placeholder="Value, e.g. G1" required data-value-name>
                            <input type="file" accept="image/*" name="option_groups[${groupIndex}][values][${valueIndex}][thumbnail]" aria-label="Optional image for ${escapeHtml(value.name || 'option value')}" data-value-thumbnail>
                            ${value.thumbnail_path ? `<span class="text-muted">Image saved</span>` : ''}
                            <button type="button" class="button" data-remove-value="${groupIndex}:${valueIndex}">Remove</button>
                        </div>`).join('')}
                </div>
                <button type="button" class="button mt-3" data-add-value="${groupIndex}">Add value</button>
            </section>`).join('')

        groupsList.querySelectorAll('[data-group-name], [data-value-name]').forEach((input) => {
            input.addEventListener('input', renderVariants)
        })
        groupsList.querySelectorAll('[data-add-value]').forEach((button) => button.addEventListener('click', () => {
            syncGroupsFromDom()
            groups[Number(button.dataset.addValue)].values.push({ name: '', thumbnail_path: null })
            renderGroups()
            renderVariants()
        }))
        groupsList.querySelectorAll('[data-remove-value]').forEach((button) => button.addEventListener('click', () => {
            const [groupIndex, valueIndex] = button.dataset.removeValue.split(':').map(Number)
            syncGroupsFromDom()
            groups[groupIndex].values.splice(valueIndex, 1)
            renderGroups()
            renderVariants()
        }))
        groupsList.querySelectorAll('[data-remove-group]').forEach((button) => button.addEventListener('click', () => {
            syncGroupsFromDom()
            groups.splice(Number(button.dataset.removeGroup), 1)
            renderGroups()
            renderVariants()
        }))
    }

    function readGroups() {
        return Array.from(groupsList.querySelectorAll('[data-group]')).map((section) => ({
            name: section.querySelector('[data-group-name]').value.trim(),
            values: Array.from(section.querySelectorAll('[data-value-name]')).map((input) => input.value.trim()),
        }))
    }

    function syncGroupsFromDom() {
        const current = readGroups()
        groups = current.map((group, groupIndex) => ({
            ...group,
            values: group.values.map((name, valueIndex) => ({
                name,
                thumbnail_path: groups[groupIndex]?.values[valueIndex]?.thumbnail_path || null,
            })),
        }))
    }

    function getCombinations(availableGroups) {
        if (!availableGroups.length) return [{}]
        return availableGroups.reduce((combinations, group) => combinations.flatMap((combo) =>
            group.values.length ? group.values.map((value) => ({ ...combo, [group.name]: value })) : []
        ), [{}])
    }

    function signature(values) {
        return JSON.stringify(Object.fromEntries(Object.entries(values).sort(([a], [b]) => a < b ? -1 : a > b ? 1 : 0)))
    }

    function renderVariants() {
        const combinations = getCombinations(readGroups())
        countLabel.textContent = `${combinations.length} combination${combinations.length === 1 ? '' : 's'}`
        const existingBySignature = new Map(existingVariants.map((variant) => [signature(variant.option_values || {}), variant]))
        const currentDefault = variantsList.querySelector('input[type=checkbox][data-default]:checked')
        const checkedSignature = currentDefault?.dataset.signature
        const savedDefault = existingVariants.find((variant) => variant.is_default)
        const savedDefaultSignature = savedDefault ? signature(savedDefault.option_values || {}) : null
        const defaultSignature = [checkedSignature, savedDefaultSignature].find((candidate) =>
            candidate && combinations.some((item) => signature(item) === candidate)
        ) ?? signature(combinations[0] || {})

        variantsList.innerHTML = combinations.map((values, index) => {
            const key = signature(values)
            const prior = existingBySignature.get(key) || {}
            const isDefault = key === defaultSignature
            const title = Object.entries(values).map(([name, value]) => `${name}: ${value}`).join(' · ') || 'Default variant'
            return `
                <details class="variant-row" ${index === 0 ? 'open' : ''}>
                    <summary>${escapeHtml(title)}</summary>
                    <div class="variant-row-body">
                        ${Object.entries(values).map(([name, value]) => `<input type="hidden" name="variants[${index}][option_values][${escapeHtml(name)}]" value="${escapeHtml(value)}">`).join('')}
                        <label class="form-field"><span>Price (MMK)</span><input class="form-control" name="variants[${index}][price]" type="number" min="1" step="1" value="${escapeHtml(prior.price ?? '')}" required></label>
                        <label class="form-field"><span>Stock</span><input class="form-control" name="variants[${index}][stock_quantity]" type="number" min="0" value="${escapeHtml(prior.stock_quantity ?? 0)}" required></label>
                        <input type="hidden" name="variants[${index}][is_default]" value="0">
                        <label class="full"><input type="checkbox" name="variants[${index}][is_default]" value="1" data-default data-signature='${escapeHtml(key)}' ${isDefault ? 'checked' : ''}> Default variant</label>
                        <input type="hidden" name="variants[${index}][is_active]" value="0">
                        <label class="full"><input type="checkbox" name="variants[${index}][is_active]" value="1" ${prior.is_active === false ? '' : 'checked'}> Available for purchase</label>
                        <div class="form-field full"><span>Gallery images</span>
                            <input type="hidden" name="variants[${index}][replace_images]" value="1">
                            <div class="variant-image-list">${(prior.images || []).map((image) => `<label class="variant-image-chip"><input type="checkbox" checked name="variants[${index}][keep_image_ids][]" value="${image.id}"><img src="${escapeHtml(image.url)}" alt=""><span>Keep image</span></label>`).join('')}</div>
                            <input class="form-control" type="file" name="variants[${index}][images][]" accept="image/*" multiple aria-label="Upload images for ${escapeHtml(title)}">
                        </div>
                    </div>
                </details>`
        }).join('')

        variantsList.querySelectorAll('[data-default]').forEach((checkbox) => checkbox.addEventListener('change', () => {
            if (checkbox.checked) {
                variantsList.querySelectorAll('[data-default]').forEach((other) => { if (other !== checkbox) other.checked = false })
            } else if (!variantsList.querySelector('[data-default]:checked')) {
                checkbox.checked = true
            }
        }))
    }

    root.querySelector('[data-add-group]').addEventListener('click', () => {
        syncGroupsFromDom()
        groups.push({ name: '', values: [{ name: '', thumbnail_path: null }] })
        renderGroups()
        renderVariants()
    })

    renderGroups()
    renderVariants()
    root.querySelector('[data-add-group]').disabled = false
    root.querySelector('[data-builder-warning]')?.remove()
}

document.querySelectorAll('[data-variant-builder]').forEach(initializeVariantBuilder)
