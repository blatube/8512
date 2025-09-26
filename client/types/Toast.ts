export type ToastType = 'success' | 'error' | 'warning' | 'info' | 'default'

export type ToastPosition =
  | 'top-right'
  | 'top-left'
  | 'top-center'
  | 'bottom-right'
  | 'bottom-left'
  | 'bottom-center'

export interface Toast {
  id: string
  message: string
  type: ToastType
  position?: ToastPosition
  duration?: number
  dismissible?: boolean
}

export interface ToastOptions {
  type?: ToastType
  position?: ToastPosition
  duration?: number
  dismissible?: boolean
}