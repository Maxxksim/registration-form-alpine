export default (initData = {}) => ({
  errors: {},
  sending: false,

  get (url) {
    return this.request(url, { method: 'GET' })
  },

  post (event) {
    const form = event.target
    return this.request(form.action, { method: 'POST', body: new FormData(form) })
  },

  async request (url, options) {
    if (this.sending) return
    this.sending = true
    this.errors = {}

    try {
      const response = await fetch(url, {
        ...options,
        headers: { Accept: 'application/json', ...options.headers },
      })

      if (response.redirected) {
        window.location.assign(response.url)
        return
      }

      const data = await response.json()

      if (response.status === 422) {
        this.errors = data.errors
        return
      }

      if (!response.ok) {
        this.showError(data.message)
        return
      }

      this.setResult(data)
      return data
    } catch (error) {
      console.error(error)
    } finally {
      this.sending = false
    }
  },

  setResult (data) {
    for (const field of Object.keys(initData)) {
      if (Object.hasOwn(data, field)) {
        this[field] = data[field]
      }
    }
  },

  showError (message) {
    window.dispatchEvent(new CustomEvent('error-message', { detail: { message } }))
  }
})