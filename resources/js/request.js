export default (initData = {}) => ({
  errors: {},
  sending: false,

  get (url) {
    return this.request(url, { method: 'GET' })
  },

  patch (url, body) {
    return this.request(url, { method: 'PATCH', body: body })
  },

  post (url, body) {
    return this.request(url, { method: 'POST', body: body })
  },

  delete (url, body) {
    return this.request(url, { method: 'DELETE', body: body })
  },

  async request (url, options) {
    if (this.sending) return
    this.sending = true
    this.errors = {}

    const isFormData = options.body instanceof FormData
    const headers = { Accept: 'application/json', ...options.headers }
    let body = options.body

    if (body && !isFormData) {
      headers['Content-Type'] = 'application/json'
      body = JSON.stringify(body)
    }

    try {
      const response = await fetch(url, {
        ...options,
        headers,
        body,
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

      if (data.redirect) {
        window.location.assign(data.redirect)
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