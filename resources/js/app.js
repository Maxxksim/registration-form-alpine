import Alpine from 'alpinejs'
import L from 'leaflet'
import 'leaflet/dist/leaflet.css'
import flatpickr from 'flatpickr'
import 'flatpickr/dist/flatpickr.min.css'
import 'flatpickr/dist/themes/dark.css'
import 'intl-tel-input/dist/css/intlTelInput.css'
import intlTelInput from 'intl-tel-input/intlTelInputWithUtils'
import request from './request'
import photo from './photo.js'

import markerIcon from 'leaflet/dist/images/marker-icon.png'
import markerIcon2x from 'leaflet/dist/images/marker-icon-2x.png'
import markerShadow from 'leaflet/dist/images/marker-shadow.png'

delete L.Icon.Default.prototype._getIconUrl

L.Icon.Default.mergeOptions({
  iconUrl: markerIcon,
  iconRetinaUrl: markerIcon2x,
  shadowUrl: markerShadow,
})



Alpine.data('steps', (initData) => ({
  ...request(initData),
  ...photo(),
  currentStep: initData.currentStep,
  countMembers: initData.countMembers,
  sharingData: initData.sharingData,
  errors: {},
  sending: false,

  get sharingFacebookUrl () {
    return 'https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(this.sharingData.url)
  },

  get sharingTwitterUrl () {
    return 'https://twitter.com/intent/tweet?text=' + encodeURIComponent(this.sharingData.text)
      + '&url=' + encodeURIComponent(this.sharingData.url)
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
    this.$el.classList.add('max-w-[400px]')
    const picker = flatpickr(this.$el, {
      dateFormat: 'Y-m-d',
      maxDate: 'today',
    })

    window.addEventListener('set-birthdate', (event) => {
      picker.setDate(event.detail || '')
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
        container: 'w-full block z-20 max-w-[400px]',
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

    window.addEventListener('set-phone', (event) => {
      iti.setNumber(event.detail || '')
      updateHiddenInput()
    })
  },
}))

Alpine.data('pagination', () => ({
  loading: false,
  error: '',

  async loadMore (url, listId) {
    if (this.loading) {
      return
    }

    this.loading = true
    this.error = ''

    try {
      const response = await fetch(url)

      if (!response.ok) {
        this.error = 'Loading error-message.blade.php. Try again later, please'
        return
      }

      const page = new DOMParser().parseFromString(await response.text(), 'text/html')
      const list = page.querySelector(listId)
      const loadMore = page.querySelector('#load-more')

      this.$root.querySelector(listId).insertAdjacentHTML('beforeend', list.innerHTML)
      this.$root.querySelector('#load-more').innerHTML = loadMore.innerHTML

    } catch (e) {
      this.error = e.message
    } finally {
      this.loading = false
    }
  },
}))

Alpine.data('AdminLogin', () => ({
  ...request(),

  async login (event) {
    await this.post(event.target.action, new FormData(event.target))
  },
}))

Alpine.data('member', (initData = {}) => ({
  ...initData,
  ...request(),
  removeConfirming: false,

  edit () {
    const data = Object.fromEntries(Object.keys(initData).map(key => [key, this[key]]))

    this.$dispatch('edit-member', { url: this.$root.dataset.updateUrl, data })
  },

  refresh (updatedMember) {
    if (updatedMember.id === this.id) {
      Object.assign(this, updatedMember)
    }
  },

  async toggleVisibility () {
    const data = await this.patch(this.$root.dataset.visibilityUrl, { is_visible: !this.is_visible })

    if (data) {
      Object.assign(this, data)
    }
  },

  async remove () {
    const data = await this.delete(this.$root.dataset.deleteUrl)

    if (data) {
      this.$root.remove()
    }
  },
}))

Alpine.data('memberEditor', () => ({
  ...request(),
  ...photo(),
  open: false,
  action: '',
  currentData: {},

  show ({ url, data }) {
    this.action = url
    this.currentData = data
    this.errors = {}
    this.open = true
    this.$dispatch('set-phone', data.phone)
    this.$dispatch('set-birthdate', data.birthdate)
  },

  close () {
    this.open = false

    if (this.$refs.photo) {
      this.$refs.photo.value = ''
    }
  },

  async update (event) {
    const data = await this.patch(event.target.action, new FormData(event.target))

    if (!data) {
      return
    }

    this.$dispatch('member-updated', data)
    this.close()
  },
}))

window.Alpine = Alpine
Alpine.start()