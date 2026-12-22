const dirtyLists = new Set()
const revisions = new Map()
let draggedItem = null
let draggedList = null

function itemsIn(list) {
    return Array.from(list.children).filter((child) => child.matches('[data-sort-item]'))
}

function orderForm(list) {
    return document.getElementById(list.dataset.sortForm)
}

function refreshControls(list) {
    const items = itemsIn(list)
    items.forEach((item, index) => {
        const up = item.querySelector('[data-sort-up]')
        const down = item.querySelector('[data-sort-down]')
        if (up) up.disabled = index === 0
        if (down) down.disabled = index === items.length - 1
    })
}

function markChanged(list) {
    const form = orderForm(list)
    if (!form) return
    dirtyLists.add(form.id)
    revisions.set(form.id, (revisions.get(form.id) || 0) + 1)
    const save = form.querySelector('[data-sort-save]')
    if (!form.dataset.saving) save.disabled = false
    form.querySelector('[data-sort-status]').textContent = 'Order changed. Save to apply.'
    refreshControls(list)
}

document.querySelectorAll('[data-sort-list]').forEach((list) => {
    refreshControls(list)

    list.addEventListener('click', (event) => {
        const button = event.target.closest('[data-sort-up], [data-sort-down]')
        if (!button || button.closest('[data-sort-list]') !== list) return
        const item = button.closest('[data-sort-item]')
        const items = itemsIn(list)
        const index = items.indexOf(item)
        const next = index + (button.matches('[data-sort-up]') ? -1 : 1)
        if (next < 0 || next >= items.length) return
        if (next < index) list.insertBefore(item, items[next])
        else list.insertBefore(item, items[next].nextElementSibling)
        markChanged(list)
        const focusTarget = button.disabled ? item.querySelector('[data-sort-handle]') : button
        focusTarget?.focus()
    })

    list.addEventListener('dragstart', (event) => {
        const handle = event.target.closest('[data-sort-handle]')
        if (!handle || handle.closest('[data-sort-list]') !== list) return
        draggedItem = handle.closest('[data-sort-item]')
        draggedList = list
        event.dataTransfer.effectAllowed = 'move'
        event.dataTransfer.setData('text/plain', 'directory-order')
        draggedItem.classList.add('directory-dragging')
    })

    list.addEventListener('dragover', (event) => {
        if (draggedList !== list || event.target.closest('[data-sort-list]') !== list) return
        const target = event.target.closest('[data-sort-item]')
        if (!target || target === draggedItem || target.parentElement !== list) return
        event.preventDefault()
        const heading = target.querySelector(':scope > .card-body > .directory-group-heading')
        const bounds = (heading || target).getBoundingClientRect()
        const after = event.clientY > bounds.top + bounds.height / 2
        list.insertBefore(draggedItem, after ? target.nextElementSibling : target)
        markChanged(list)
    })

    list.addEventListener('drop', (event) => {
        if (draggedList === list) event.preventDefault()
    })
})

document.addEventListener('dragend', () => {
    draggedItem?.classList.remove('directory-dragging')
    draggedItem = null
    draggedList = null
})

document.querySelectorAll('.directory-save-order, [id^="member-order-"]').forEach((form) => {
    if (!form.matches('form') || !form.querySelector('[data-sort-save]')) return

    form.addEventListener('submit', async (event) => {
        event.preventDefault()
        if (form.dataset.saving) return
        const save = form.querySelector('[data-sort-save]')
        const status = form.querySelector('[data-sort-status]')
        const revision = revisions.get(form.id)
        form.dataset.saving = 'true'
        save.disabled = true
        status.textContent = 'Saving order…'

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            })
            if (!response.ok) {
                const payload = await response.json().catch(() => ({}))
                throw new Error(Object.values(payload.errors || {}).flat()[0] || payload.message || 'Could not save order.')
            }
            if (revision === revisions.get(form.id)) {
                dirtyLists.delete(form.id)
                status.textContent = 'Order saved.'
            } else {
                status.textContent = 'Saved. New changes still need saving.'
            }
        } catch (error) {
            status.textContent = error.message || 'Could not save order. Please try again.'
        } finally {
            delete form.dataset.saving
            save.disabled = !dirtyLists.has(form.id)
        }
    })
})

window.addEventListener('beforeunload', (event) => {
    if (dirtyLists.size) {
        event.preventDefault()
        event.returnValue = ''
    }
})

document.querySelectorAll('[data-directory-photo]').forEach((field) => {
    const input = field.querySelector('input[type="file"]')
    const preview = field.querySelector('[data-photo-preview]')
    const remove = field.querySelector('[data-remove-photo]')
    const error = field.querySelector('[data-photo-error]')
    const original = preview.dataset.originalSrc
    let objectUrl = null

    function updatePreview() {
        if (objectUrl) URL.revokeObjectURL(objectUrl)
        objectUrl = null
        const file = input.files[0]
        let message = ''
        if (file?.size > 5 * 1024 * 1024) message = 'The photo must be 5 MB or smaller.'
        else if (file?.type && !['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            message = 'Choose a JPEG, PNG or WebP image.'
        }
        input.setCustomValidity(message)
        error.textContent = message
        if (file && remove) remove.checked = false
        if (file && !message) objectUrl = URL.createObjectURL(file)
        const src = objectUrl || (remove?.checked ? '' : original)
        preview.hidden = !src
        if (src) preview.src = src
        else preview.removeAttribute('src')
    }

    input.addEventListener('change', updatePreview)
    remove?.addEventListener('change', () => {
        if (remove.checked) input.value = ''
        updatePreview()
    })
})
