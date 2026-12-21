function initializePublicationUpload(form) {
    if (!('upload' in new XMLHttpRequest()) || !window.FormData) return

    const progress = form.querySelector('[data-publication-progress]')
    const status = form.querySelector('[data-upload-status]')
    const percentage = form.querySelector('[data-upload-percentage]')
    const bar = form.querySelector('[data-upload-bar]')
    const errors = form.querySelector('[data-publication-errors]')
    let uploading = false

    function showError(messages) {
        uploading = false
        progress.hidden = true
        disabledControls.forEach(([control, wasDisabled]) => { control.disabled = wasDisabled })
        errors.replaceChildren()
        const heading = document.createElement('strong')
        heading.textContent = 'Upload could not be completed'
        const list = document.createElement('ul')
        messages.forEach((message) => {
            const item = document.createElement('li')
            item.textContent = message
            list.append(item)
        })
        errors.append(heading, list)
        errors.hidden = false
        errors.focus()
    }

    function updateProgress(event) {
        if (!event.lengthComputable || !event.total) {
            bar.removeAttribute('value')
            percentage.textContent = ''
            return
        }
        const value = Math.min(100, Math.round(event.loaded * 100 / event.total))
        bar.value = value
        percentage.textContent = `${value}%`
    }

    let disabledControls = []
    form.addEventListener('submit', (event) => {
        if (event.defaultPrevented) return
        if (uploading) {
            event.preventDefault()
            return
        }
        if (!Array.from(form.querySelectorAll('input[type="file"]')).some((input) => input.files.length)) return

        event.preventDefault()
        const data = new FormData(form)
        const request = new XMLHttpRequest()
        request.open(form.method, form.action)
        request.setRequestHeader('Accept', 'application/json')
        request.setRequestHeader('X-Requested-With', 'XMLHttpRequest')

        uploading = true
        errors.hidden = true
        progress.hidden = false
        bar.value = 0
        percentage.textContent = '0%'
        status.textContent = 'Uploading files…'
        disabledControls = Array.from(form.querySelectorAll('input:not([type="hidden"]), select, textarea, button[type="submit"]'))
            .map((control) => [control, control.disabled])
        disabledControls.forEach(([control]) => { control.disabled = true })
        progress.scrollIntoView({ block: 'nearest' })

        request.upload.addEventListener('progress', updateProgress)
        request.upload.addEventListener('load', () => {
            bar.value = 100
            percentage.textContent = '100%'
            status.textContent = 'Upload complete. Saving publication…'
        })
        request.addEventListener('load', () => {
            let response = null
            try {
                response = JSON.parse(request.responseText)
            } catch {
                // Nginx can return an HTML error page.
            }

            if (request.status >= 200 && request.status < 300 && response?.redirect) {
                const destination = new URL(response.redirect, window.location.href)
                if (destination.origin === window.location.origin) {
                    window.location.assign(destination.href)
                    return
                }
            }
            if (request.status === 422 && response?.errors) {
                showError(Object.values(response.errors).flat())
            } else if (request.status === 413) {
                showError(['The server rejected the upload as too large. Check the file size and Nginx upload limit.'])
            } else if (request.status === 419 || request.status === 401) {
                showError(['Your session may have expired. Sign in again before retrying.'])
            } else {
                showError(['The server could not confirm the save. Check the publication list before retrying.'])
            }
        })
        request.addEventListener('error', () => {
            showError(['The connection was interrupted. Check the publication list before retrying.'])
        })
        request.addEventListener('abort', () => {
            showError(['The upload was interrupted. Check the publication list before retrying.'])
        })
        try {
            request.send(data)
        } catch {
            showError(['The upload could not be started. Please try again.'])
        }
    })
}

document.querySelectorAll('[data-publication-upload]').forEach(initializePublicationUpload)
