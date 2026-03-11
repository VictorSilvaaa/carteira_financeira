const BR_NUMBER_FORMAT = new Intl.NumberFormat('pt-BR', {
  minimumFractionDigits: 2,
  maximumFractionDigits: 2
})

const BR_CURRENCY_FORMAT = new Intl.NumberFormat('pt-BR', {
  style: 'currency',
  currency: 'BRL',
  minimumFractionDigits: 2,
  maximumFractionDigits: 2
})

export const formatMoneyDisplay = (value: number) => BR_NUMBER_FORMAT.format(value)

export const formatCurrencyBRL = (value: number) => BR_CURRENCY_FORMAT.format(value)

export const formatCurrencyBRLSafe = (value: string | number) => {
  const amount = typeof value === 'number' ? value : Number(value)
  return Number.isNaN(amount) ? 'R$ 0,00' : formatCurrencyBRL(amount)
}

export const digitsToAmount = (digits: string) => Number(digits) / 100

export const handleMoneyKeydown = (event: KeyboardEvent) => {
  if (event.ctrlKey || event.metaKey) return
  const allowedKeys = [
    'Backspace',
    'Delete',
    'ArrowLeft',
    'ArrowRight',
    'ArrowUp',
    'ArrowDown',
    'Home',
    'End',
    'Tab'
  ]
  if (allowedKeys.includes(event.key)) return
  if (/^[0-9]$/.test(event.key)) return
  if (event.key === '.' || event.key === ',') return
  event.preventDefault()
}
