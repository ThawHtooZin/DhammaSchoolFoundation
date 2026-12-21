function initializeMagazinePdfUpload(input) {
    const status = document.getElementById('pdf-validation')
    const maxBytes = Number(input.dataset.maxBytes)
    const availableBytes = Number(input.dataset.availableBytes)
    const formatMb = (bytes) => `${(bytes / 1024 / 1024).toFixed(1)} MB`

    function validatePdf() {
        const file = input.files[0]
        let error = ''

        if (file) {
            if (file.type !== 'application/pdf' && !/\.pdf$/i.test(file.name)) {
                error = 'Choose a PDF file.'
            } else if (file.size > maxBytes) {
                error = `The PDF must be ${formatMb(maxBytes)} or smaller.`
            } else if (file.size > availableBytes) {
                error = 'This PDF exceeds the remaining shared storage. Choose a smaller file or remove a publication PDF.'
            }
        }

        input.setCustomValidity(error)
        status.textContent = error || (file ? `Selected PDF: ${formatMb(file.size)}` : '')
        status.className = error ? 'text-error' : 'text-muted'
        return !error
    }

    input.addEventListener('change', validatePdf)
    input.form?.addEventListener('submit', (event) => {
        if (!validatePdf()) {
            event.preventDefault()
            input.reportValidity()
        }
    })
}

document.querySelectorAll('[data-pdf-upload]').forEach(initializeMagazinePdfUpload)
