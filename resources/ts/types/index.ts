export interface LoginForm {
    email: string
    password: string
}

export interface User {
    id?: number
    email?: string
}

export interface Authorisation {
    token: string
    type: 'bearer'
}

export interface AuthorisationUser {
    user: User
    authorisation: Authorisation
}
