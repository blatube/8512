import type { Toast, ToastOptions, ToastPosition, ToastType } from "~/types/Toast";

export const useToast = () => {
  const toasts = useState<Toast[]>('toasts', () => [])

  const show = (message: string, options: ToastOptions = {}): string => {
    const toast: Toast = {
      id: Math.random().toString(36).substr(2, 9),
      message,
      type: options.type || 'default',
      position: options.position || 'bottom-center', // позиция по умолчанию
      duration: options.duration || 5000,
      dismissible: options.dismissible ?? true
    }

    toasts.value.push(toast)

    if (toast.duration && toast.duration > 0) {
      setTimeout(() => {
        dismiss(toast.id)
      }, toast.duration)
    }

    return toast.id
  }

  const dismiss = (id: string) => {
    const index = toasts.value.findIndex(toast => toast.id === id)
    if (index > -1) {
      toasts.value.splice(index, 1)
    }
  }

  // Методы с поддержкой позиционирования
  const success = (message: string, options: Omit<ToastOptions, 'type'> = {}) => {
    return show(message, { ...options, type: 'success' })
  }

  const error = (message: string, options: Omit<ToastOptions, 'type'> = {}) => {
    return show(message, { ...options, type: 'error' })
  }

  const warning = (message: string, options: Omit<ToastOptions, 'type'> = {}) => {
    return show(message, { ...options, type: 'warning' })
  }

  const info = (message: string, options: Omit<ToastOptions, 'type'> = {}) => {
    return show(message, { ...options, type: 'info' })
  }

  return {
    toasts: readonly(toasts),
    show,
    success,
    error,
    warning,
    info,
    dismiss
  }
}