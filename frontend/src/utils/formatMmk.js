export function formatMmk(amount) {
  if (!Number.isInteger(amount)) {
    throw new TypeError('MMK amounts must be integers.')
  }

  return `${amount.toLocaleString('en-US')} MMK`
}
