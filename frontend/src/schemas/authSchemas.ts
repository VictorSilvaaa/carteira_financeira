import * as yup from 'yup'

export const loginSchema = yup.object({
  email: yup.string().email('Informe um e-mail válido.').required('O e-mail é obrigatório.'),
  password: yup.string().required('A senha é obrigatória.')
})

export const registerSchema = yup.object({
  name: yup.string().min(3, 'O nome deve ter pelo menos 3 caracteres.').required('O nome é obrigatório.'),
  email: yup.string().email('Informe um e-mail válido.').required('O e-mail é obrigatório.'),
  password: yup.string().min(6, 'A senha deve ter pelo menos 6 caracteres.').required('A senha é obrigatória.'),
  password_confirmation: yup
    .string()
    .oneOf([yup.ref('password')], 'As senhas não conferem.')
    .required('Confirme a senha.')
})
