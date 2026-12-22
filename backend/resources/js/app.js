import './product-image-optimization.js'
import './magazine-pdf-upload.js'
import './publication-upload.js'
import './public-directory.js'

const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;',
}[character]))

function initializeVariantBuilder(root) {
    const groupsList = root.querySelector('[data-groups-list]')
    const variantsList = root.querySelector('[data-variants-list]')
    const countLabel = root.querySelector('[data-variant-count]')
    let groups = JSON.parse(root.dataset.groups || '[]')
    const existingVariants = JSON.parse(root.dataset.variants || '[]')
    const drafts = new Map()
    const galleries = new Map()
    const galleryUploads = new WeakMap()
    const supportsFormDataEvent = 'FormDataEvent' in window
    const form = root.closest('form')

    if (supportsFormDataEvent) form?.addEventListener('formdata', (event) => {
        root.querySelectorAll('[data-gallery]').forEach((gallery) => {
            const input = gallery.querySelector('[data-gallery-upload]')
            event.formData.delete(input.name)
            for (const entry of galleryUploads.get(gallery) || []) {
                event.formData.append(input.name, entry.file, entry.file.name)
            }
        })
    })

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
                            <details class="option-button-image">
                                <summary>Optional button image${value.thumbnail_path ? ' · Saved' : ''}</summary>
                                <small>For the option selector only. Add product photos in the variant gallery below.</small>
                                <input type="file" accept="image/*" name="option_groups[${groupIndex}][values][${valueIndex}][thumbnail]" aria-label="Optional option-button image for ${escapeHtml(value.name || 'option value')}" data-value-thumbnail>
                            </details>
                            <button type="button" class="button" data-remove-value="${groupIndex}:${valueIndex}">Remove</button>
                        </div>`).join('')}
                </div>
                <button type="button" class="button mt-3" data-add-value="${groupIndex}">Add value</button>
            </section>`).join('')

        groupsList.querySelectorAll('[data-group]').forEach((section, groupIndex) => {
            section.querySelectorAll('[data-value-thumbnail]').forEach((input, valueIndex) => {
                const savedInput = groups[groupIndex].values[valueIndex].thumbnailInput
                if (savedInput) {
                    savedInput.name = input.name
                    input.replaceWith(savedInput)
                }
            })
        })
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
        const sections = Array.from(groupsList.querySelectorAll('[data-group]'))
        groups = current.map((group, groupIndex) => ({
            ...group,
            values: group.values.map((name, valueIndex) => ({
                name,
                thumbnail_path: groups[groupIndex]?.values[valueIndex]?.thumbnail_path || null,
                thumbnailInput: sections[groupIndex].querySelectorAll('[data-value-thumbnail]')[valueIndex],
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

    function createGallery(index, images) {
        const gallery = document.createElement('div')
        gallery.className = 'form-field full'
        gallery.dataset.gallery = ''
        gallery.innerHTML = `
            <span>Product gallery photos</span>
            <input type="hidden" data-replace-images value="1">
            <div class="variant-image-list" data-gallery-list></div>
            <label class="form-field"><span>Add product photos</span><input class="form-control" type="file" accept="image/*" multiple data-gallery-upload></label>
            <small>Use the arrows to change image order. The first image is the cover. Removals take effect when you save.</small>
            <small data-gallery-status role="status"></small>`
        const list = gallery.querySelector('[data-gallery-list]')
        const upload = gallery.querySelector('[data-gallery-upload]')
        const status = gallery.querySelector('[data-gallery-status]')
        const entries = images.map((image) => ({ id: image.id, url: image.url }))
        const uploads = []
        galleryUploads.set(gallery, uploads)
        let variantIndex = index

        function render() {
            list.innerHTML = entries.map((entry, position) => {
                const token = entry.id ? `existing:${entry.id}` : `upload:${uploads.indexOf(entry)}`
                const field = `variants[${variantIndex}]`
                return `
                    <div class="variant-image-chip">
                        ${entry.url ? `<img src="${escapeHtml(entry.url)}" alt="">` : ''}
                        <span>${position === 0 ? 'Cover' : `Image ${position + 1}`}${entry.file ? ` · New · ${escapeHtml(entry.file.name)}` : ''}</span>
                        <input type="hidden" name="${field}[image_order][]" value="${token}">
                        ${entry.id ? `<input type="hidden" name="${field}[keep_image_ids][]" value="${entry.id}">` : ''}
                        <button type="button" class="button" data-move="-1" aria-label="Move image ${position + 1} earlier" ${position === 0 ? 'disabled' : ''}>↑</button>
                        <button type="button" class="button" data-move="1" aria-label="Move image ${position + 1} later" ${position === entries.length - 1 ? 'disabled' : ''}>↓</button>
                        <button type="button" class="button" data-remove-image aria-label="Remove image ${position + 1}" ${entry.file && !supportsFormDataEvent ? 'disabled title="Choose a new selection to replace pending photos"' : ''}>Remove</button>
                    </div>`
            }).join('')
        }

        gallery.setVariantIndex = (newIndex) => {
            variantIndex = newIndex
            gallery.querySelector('[data-replace-images]').name = `variants[${newIndex}][replace_images]`
            upload.name = `variants[${newIndex}][images][]`
            render()
        }

        upload.addEventListener('change', () => {
            const selected = Array.from(upload.files)
            if (!selected.length) return
            if (!supportsFormDataEvent) {
                uploads.forEach((entry) => { if (entry.url) URL.revokeObjectURL(entry.url) })
                uploads.length = 0
                for (let i = entries.length - 1; i >= 0; i--) {
                    if (entries[i].file) entries.splice(i, 1)
                }
                if (selected.length > 20) {
                    upload.value = ''
                    status.textContent = 'Choose up to 20 photos at a time.'
                    render()
                    return
                }
            }
            const available = Math.max(0, 20 - uploads.length)
            selected.slice(0, available).forEach((file) => {
                const entry = { file, url: typeof URL.createObjectURL === 'function' ? URL.createObjectURL(file) : null }
                uploads.push(entry)
                entries.push(entry)
            })
            if (supportsFormDataEvent) upload.value = ''
            status.textContent = selected.length > available ? 'You can upload up to 20 images at a time.' : ''
            render()
        })

        list.addEventListener('click', (event) => {
            const button = event.target.closest('button')
            if (!button) return
            const position = Array.from(list.children).indexOf(button.closest('.variant-image-chip'))
            if (position < 0) return
            if (button.hasAttribute('data-remove-image')) {
                const [entry] = entries.splice(position, 1)
                if (!entry.id) {
                    uploads.splice(uploads.indexOf(entry), 1)
                    if (entry.url) URL.revokeObjectURL(entry.url)
                }
                render()
                return
            }
            const direction = Number(button.dataset.move)
            const target = position + direction
            if (target < 0 || target >= entries.length) return
            ;[entries[position], entries[target]] = [entries[target], entries[position]]
            render()
            const moved = list.children[target]
            const focus = moved.querySelector(`[data-move="${direction}"]:not(:disabled)`) || moved.querySelector('button:not(:disabled)')
            focus?.focus()
        })
        gallery.setVariantIndex(index)
        return gallery
    }

    function renderVariants() {
        variantsList.querySelectorAll('[data-variant-key]').forEach((row) => {
            const key = row.dataset.variantKey
            drafts.set(key, {
                price: row.querySelector('[data-variant-price]').value,
                stock_quantity: row.querySelector('[data-variant-stock]').value,
                is_active: row.querySelector('[data-variant-active]').checked,
            })
            galleries.set(key, row.querySelector('[data-gallery]'))
        })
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
            const prior = { ...existingBySignature.get(key), ...drafts.get(key) }
            const isDefault = key === defaultSignature
            const title = Object.entries(values).map(([name, value]) => `${name}: ${value}`).join(' · ') || 'Default variant'
            return `
                <details class="variant-row" data-variant-key="${escapeHtml(key)}" ${index === 0 ? 'open' : ''}>
                    <summary>${escapeHtml(title)}</summary>
                    <div class="variant-row-body">
                        ${Object.entries(values).map(([name, value]) => `<input type="hidden" name="variants[${index}][option_values][${escapeHtml(name)}]" value="${escapeHtml(value)}">`).join('')}
                        <label class="form-field"><span>Price (MMK)</span><input class="form-control" data-variant-price name="variants[${index}][price]" type="number" min="1" step="1" value="${escapeHtml(prior.price ?? '')}" required></label>
                        <label class="form-field"><span>Stock</span><input class="form-control" data-variant-stock name="variants[${index}][stock_quantity]" type="number" min="0" value="${escapeHtml(prior.stock_quantity ?? 0)}" required></label>
                        <input type="hidden" name="variants[${index}][is_default]" value="0">
                        <label class="full"><input type="checkbox" name="variants[${index}][is_default]" value="1" data-default data-signature='${escapeHtml(key)}' ${isDefault ? 'checked' : ''}> Default variant</label>
                        <input type="hidden" name="variants[${index}][is_active]" value="0">
                        <label class="full"><input type="checkbox" data-variant-active name="variants[${index}][is_active]" value="1" ${prior.is_active === false ? '' : 'checked'}> Available for purchase</label>
                        <div data-gallery-slot></div>
                    </div>
                </details>`
        }).join('')

        variantsList.querySelectorAll('[data-variant-key]').forEach((row, index) => {
            const key = row.dataset.variantKey
            const gallery = galleries.get(key) || createGallery(index, existingBySignature.get(key)?.images || [])
            gallery.setVariantIndex(index)
            row.querySelector('[data-gallery-slot]').replaceWith(gallery)
        })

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
        const group = groupsList.lastElementChild
        group?.scrollIntoView({ behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth', block: 'center' })
        group?.querySelector('[data-group-name]')?.focus({ preventScroll: true })
    })

    renderGroups()
    renderVariants()
    root.querySelector('[data-add-group]').disabled = false
    root.querySelector('[data-builder-warning]')?.remove()
}

document.querySelectorAll('[data-variant-builder]').forEach(initializeVariantBuilder)
