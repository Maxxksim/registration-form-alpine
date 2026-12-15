import Alpine from 'alpinejs'
import L from 'leaflet'
import 'leaflet/dist/leaflet.css'
import flatpickr from 'flatpickr'
import 'flatpickr/dist/flatpickr.min.css'
import 'flatpickr/dist/themes/dark.css'
import 'intl-tel-input/dist/css/intlTelInput.css'
import intlTelInput from 'intl-tel-input/intlTelInputWithUtils'

Alpine.data('steps', (initData) => ({
  currentStep: initData.currentStep,
  countMembers: initData.countMembers,
  errors: {},
  sending: false,

  async submitRequest (event) {
    if (this.sending) {
      return
    }

    const form = event.target

    this.sending = true
    this.errors = {}

    try {
      const response = await fetch(form.action, {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
        },
        body: new FormData(form),
      })

      const data = await response.json()

      if (!response.ok) {
        this.errors = data.errors
        return
      }

      this.currentStep = data.step

      if (data.step === 'thanks') {
        this.countMembers = data.countMembers
      }
    } catch (error) {
      console.error(error)
    } finally {
      this.sending = false
    }
  },
}))

Alpine.data('leafletMap', () => ({
  init () {
    const coords = [34.10114, -118.34376]
    const map = L.map(this.$el).setView(coords, 19)

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution:
        '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    }).addTo(map)

    L.marker(coords)
      .addTo(map)
      .bindTooltip('7060 Hollywood Blvd, Los Angeles, CA', {
        permanent: true,
        direction: 'top',
      })
  },
}))

Alpine.data('datePicker', () => ({
  init () {
    flatpickr(this.$el, {
      dateFormat: 'Y-m-d',
      maxDate: 'today',
    })
  },
}))

Alpine.data('phoneInput', (country) => ({
  init () {
    const phoneInput = this.$el
    const iti = intlTelInput(this.$el, {
      initialCountry: country,
      customPlaceholder: () => 'Enter your number',
      classNames: {
        input: 'border rounded-md w-full px-3 py-2 text-white bg-gray-800',
        container: 'w-full block z-20',
        selectedDialCode: 'text-white',
        countrySelector: 'bg-white text-black ',
      },
      formatAsYouType: true,
    })

    const hiddenPhoneInput = document.createElement('input')
    hiddenPhoneInput.type = 'hidden'
    hiddenPhoneInput.name = phoneInput.name
    phoneInput.removeAttribute('name')
    phoneInput.after(hiddenPhoneInput)

    const updateHiddenInput = () => {
      hiddenPhoneInput.value = iti.getNumber()
    }

    phoneInput.addEventListener('input', updateHiddenInput)
    phoneInput.addEventListener('countrychange', updateHiddenInput)
    iti.promise.then(updateHiddenInput)
  },
}))

window.Alpine = Alpine
Alpine.start()