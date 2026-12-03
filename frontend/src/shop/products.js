export function mapApiItemToProduct(item) {
  return {
    id: item.id,
    name: item.name,
    category: item.category,
    description: item.description,
    price: item.price,
    imageUrl: item.image_url,
    variant: item.category,
  }
}

export function formatMmk(amount) {
  return `${amount.toLocaleString('en-US')} MMK`
}
