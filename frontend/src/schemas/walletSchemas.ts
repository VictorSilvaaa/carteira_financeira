import * as yup from 'yup'

const amountSchema = yup
  .string()
  .required('Informe um valor.')
  .matches(/^\d+(\.\d{1,2})?$/, 'Use o formato 0.00.')
  .test('gt-zero', 'O valor deve ser maior que zero.', value => {
    if (!value) return false
    return Number(value) > 0
  })

export const depositSchema = yup.object({
  amount: amountSchema,
  description: yup.string().max(255, 'Máximo de 255 caracteres.').optional()
})

export const transferSchema = yup.object({
  recipient_email: yup.string().email('Informe um e-mail válido.').required('O e-mail é obrigatório.'),
  amount: amountSchema,
  description: yup.string().max(255, 'Máximo de 255 caracteres.').optional()
})

export const reversalSchema = yup.object({
  reason: yup.string().max(255, 'Máximo de 255 caracteres.').optional()
})
