const MAX_PHOTO_KB = 3072
export default () => ({
  hasPhoto: false,


  cancelPhoto () {
    this.$refs.photo.value = ''
    this.hasPhoto = false
    this.errors.photo = ''
  },

  choosePhoto (event) {
    const input = event.target
    const file = input.files[0] ?? null

    if (file && file.size > MAX_PHOTO_KB * 1024) {
      this.rejectPhoto(input, `The photo must not be greater than ${MAX_PHOTO_KB} kilobytes.`)
      return
    }
    this.errors.photo = ''

    if (file) {
      this.hasPhoto = true
      return
    }
    this.hasPhoto = false
  },

  rejectPhoto (input, message) {
    input.value = ''
    this.hasPhoto = false
    this.errors.photo = message
  },
})