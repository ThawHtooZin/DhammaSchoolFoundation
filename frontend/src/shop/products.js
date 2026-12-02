export const CATEGORIES = ['All', 'Towels', 'Clothing']

export const PRODUCTS = [
  {
    id: 'tetron-towel-adult',
    name: 'Tetron Towel — Adult',
    category: 'Towels',
    price: 3000,
    variant: 'Adult size',
  },
  {
    id: 'tetron-towel-child',
    name: 'Tetron Towel — Child',
    category: 'Towels',
    price: 2500,
    variant: 'Child size',
  },
  {
    id: 'tshirt-adult-s',
    name: 'Foundation T-Shirt — Adult S',
    category: 'Clothing',
    price: 6500,
    variant: 'Adult · S',
  },
  {
    id: 'tshirt-adult-m',
    name: 'Foundation T-Shirt — Adult M',
    category: 'Clothing',
    price: 6500,
    variant: 'Adult · M',
  },
  {
    id: 'tshirt-adult-l',
    name: 'Foundation T-Shirt — Adult L',
    category: 'Clothing',
    price: 6500,
    variant: 'Adult · L',
  },
  {
    id: 'tshirt-adult-xl',
    name: 'Foundation T-Shirt — Adult XL',
    category: 'Clothing',
    price: 6500,
    variant: 'Adult · XL',
  },
  {
    id: 'tshirt-child-s',
    name: 'Foundation T-Shirt — Child S',
    category: 'Clothing',
    price: 5500,
    variant: 'Child · S',
  },
  {
    id: 'tshirt-child-m',
    name: 'Foundation T-Shirt — Child M',
    category: 'Clothing',
    price: 5500,
    variant: 'Child · M',
  },
]

export function formatMmk(amount) {
  return `${amount.toLocaleString('en-US')} MMK`
}
