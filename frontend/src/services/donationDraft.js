const DATABASE_NAME = 'dsf-donation-drafts'
const STORE_NAME = 'drafts'
const DRAFT_KEY = 'active-donation'

function openDraftDatabase() {
  return new Promise((resolve, reject) => {
    if (!('indexedDB' in window)) {
      reject(new Error('This browser cannot save your donation draft.'))
      return
    }

    const request = indexedDB.open(DATABASE_NAME, 1)
    request.onupgradeneeded = () => {
      if (!request.result.objectStoreNames.contains(STORE_NAME)) {
        request.result.createObjectStore(STORE_NAME)
      }
    }
    request.onsuccess = () => resolve(request.result)
    request.onerror = () => reject(request.error || new Error('Unable to save your donation draft.'))
  })
}

export async function saveDonationDraft(values, file, idempotencyKey) {
  const database = await openDraftDatabase()
  try {
    await new Promise((resolve, reject) => {
      const transaction = database.transaction(STORE_NAME, 'readwrite')
      transaction.objectStore(STORE_NAME).put({
        values,
        slip: {
          blob: file,
          name: file.name,
          type: file.type,
          lastModified: file.lastModified,
        },
        idempotencyKey,
      }, DRAFT_KEY)
      transaction.oncomplete = resolve
      transaction.onerror = () => reject(transaction.error || new Error('Unable to save your donation draft.'))
      transaction.onabort = () => reject(transaction.error || new Error('Unable to save your donation draft.'))
    })
  } finally {
    database.close()
  }
}

export async function loadDonationDraft() {
  const database = await openDraftDatabase()
  try {
    return await new Promise((resolve, reject) => {
      const request = database.transaction(STORE_NAME, 'readonly').objectStore(STORE_NAME).get(DRAFT_KEY)
      request.onsuccess = () => resolve(request.result || null)
      request.onerror = () => reject(request.error || new Error('Unable to restore your donation draft.'))
    })
  } finally {
    database.close()
  }
}

export async function clearDonationDraft() {
  const database = await openDraftDatabase()
  try {
    await new Promise((resolve, reject) => {
      const transaction = database.transaction(STORE_NAME, 'readwrite')
      transaction.objectStore(STORE_NAME).delete(DRAFT_KEY)
      transaction.oncomplete = resolve
      transaction.onerror = () => reject(transaction.error || new Error('Unable to clear your donation draft.'))
      transaction.onabort = () => reject(transaction.error || new Error('Unable to clear your donation draft.'))
    })
  } finally {
    database.close()
  }
}
