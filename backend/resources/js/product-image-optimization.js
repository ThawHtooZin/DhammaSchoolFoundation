const wait = (milliseconds) => new Promise((resolve) => setTimeout(resolve, milliseconds))

function initializeImageOptimization(root) {
    const bulkButton = root.querySelector('[data-image-bulk]')
    const retryButton = root.querySelector('[data-image-retry]')
    const progress = root.querySelector('[data-image-progress]')
    const bar = root.querySelector('[data-image-bar]')
    const status = root.querySelector('[data-image-status]')
    const errors = root.querySelector('[data-image-errors]')
    const previousFailures = root.querySelector('[data-image-previous-failures]')
    const token = document.querySelector('meta[name="csrf-token"]')?.content
    let running = false
    let mode = 'pending'
    let failures = []
    let interrupted = false
    let retryTargets = []

    function bulkMarker(action) {
        if (!root.dataset.storageKey) return false
        try {
            if (action === 'set') localStorage.setItem(root.dataset.storageKey, '1')
            if (action === 'clear') localStorage.removeItem(root.dataset.storageKey)
            return localStorage.getItem(root.dataset.storageKey) === '1'
        } catch {
            return false
        }
    }

    async function request(url, body) {
        const response = await fetch(url, {
            method: body ? 'POST' : 'GET',
            credentials: 'same-origin',
            cache: 'no-store',
            headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
            ...(body ? { body: JSON.stringify(body) } : {}),
        })
        if (response.redirected || !response.headers.get('content-type')?.includes('application/json')) {
            throw new Error('Your session may have expired. Sign in again and resume optimization.')
        }
        const data = await response.json()
        if (!response.ok) throw new Error(data.message || 'The image request failed.')
        return data
    }

    function showProgress(message, done, total) {
        progress.hidden = false
        status.textContent = message
        if (total === null) {
            bar.removeAttribute('value')
        } else {
            bar.value = total ? Math.min(100, Math.round(done * 100 / total)) : 100
        }
    }

    async function processImage(id) {
        const url = root.dataset.processUrl.replace('__id__', String(id))
        for (let attempt = 0; attempt < 80; attempt++) {
            const result = await request(url, {})
            if (result.status !== 'processing') return result
            await wait(2000)
        }
        throw new Error('An image is still processing. Resume in a few minutes.')
    }

    async function processList(ids, completed, total) {
        for (const id of ids) {
            const result = await processImage(id)
            if (result.status !== 'ready') failures.push({ id, error: result.error || 'Image could not be processed.' })
            completed++
            showProgress(`Processed ${completed} of ${total} images.`, completed, total)
        }
        return completed
    }

    async function runBulk() {
        bulkMarker('set')
        const ids = new Set()
        showProgress('Finding existing product images…', 0, null)
        for (const type of ['variants', 'options']) {
            let after = 0
            do {
                const page = await request(root.dataset.scanUrl, { type, after })
                page.ids.forEach((id) => ids.add(id))
                after = page.next
            } while (after !== null)
        }
        await processList([...ids], 0, ids.size)
        bulkMarker('clear')
    }

    async function runPending() {
        let completed = 0
        let total = 0
        while (true) {
            const page = await request(root.dataset.pendingUrl)
            if (!page.ids.length) break
            total = Math.max(total, completed + page.total)
            completed = await processList(page.ids, completed, total)
        }
        return completed > 0
    }

    async function execute(nextMode, retryIds = []) {
        if (running) return
        running = true
        mode = nextMode
        if (mode === 'retry') retryTargets = retryIds
        failures = []
        interrupted = false
        errors.replaceChildren()
        retryButton.hidden = true
        if (mode === 'bulk' && previousFailures) previousFailures.hidden = true
        if (bulkButton) bulkButton.disabled = true
        try {
            let showResult = true
            if (mode === 'bulk') await runBulk()
            else if (mode === 'retry') await processList(retryIds, 0, retryIds.length)
            else showResult = await runPending()

            if (showResult) {
                showProgress(failures.length ? `Finished with ${failures.length} failed image(s).` : 'Image optimization complete.', 1, 1)
            }
            if (failures.length) {
                failures.slice(0, 10).forEach(({ id, error }) => {
                    const item = document.createElement('li')
                    item.textContent = `Image ${id} — ${error}`
                    errors.append(item)
                })
                retryButton.hidden = false
            }
        } catch (error) {
            interrupted = true
            showProgress(`Optimization paused. ${error.message}`, 0, 1)
            retryButton.hidden = false
        } finally {
            running = false
            if (bulkButton) bulkButton.disabled = false
        }
    }

    bulkButton?.addEventListener('click', () => execute('bulk'))
    retryButton.addEventListener('click', () => {
        if (interrupted) execute(mode, mode === 'retry' ? retryTargets : [])
        else execute('retry', failures.map(({ id }) => id))
    })

    if (bulkButton && bulkMarker()) execute('bulk')
    else execute('pending')
}

document.querySelectorAll('[data-image-optimization]').forEach(initializeImageOptimization)
