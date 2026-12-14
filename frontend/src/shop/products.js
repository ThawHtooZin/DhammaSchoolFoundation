export function mapApiItemToProduct(item) {
  const variants = (item.variants || []).map((variant) => ({
    id: variant.id,
    optionValues: variant.option_values || {},
    price: variant.price,
    stock: variant.stock_quantity,
    isDefault: Boolean(variant.is_default),
    isActive: Boolean(variant.is_active),
    buttonImages: variant.button_images || {},
    images: (variant.images || []).map((image) => ({
      id: image.id,
      url: image.image_url,
      alt: image.alt_text || item.name,
    })),
  }))
  const defaultVariant = variants.find((variant) => variant.isDefault) || variants[0]

  return {
    id: item.id,
    name: item.name,
    category: item.category,
    categoryId: item.category_id,
    categoryNameMm: item.category_name_mm,
    description: null,
    options: item.options || {},
    variants,
    defaultVariantId: defaultVariant?.id,
    price: defaultVariant?.price ?? item.price,
    imageUrl: defaultVariant?.images?.[0]?.url || item.image_url,
    variant: item.category,
  }
}

export function formatMmk(amount) {
  return `${amount.toLocaleString('en-US')} MMK`
}
