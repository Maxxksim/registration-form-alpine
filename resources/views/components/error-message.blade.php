@php
    $error = $errors->first('error') ?: session('error');
@endphp

<div x-data="{
        visible: false,
        message: '',
        timer: null,
        show(msg) {
            this.message = msg;
            this.visible = true;
            clearTimeout(this.timer);
            this.timer = setTimeout(() => this.visible = false, 5000);
        }
     }"
     x-init="@js($error) && show(@js($error))"
     x-on:error-message.window="show($event.detail.message)"
     x-show="visible"
     x-cloak
     x-transition.opacity
     class="fixed top-4 z-50 w-full max-w-md text-red-700 bg-red-50 border border-red-200 rounded-md ml-5 p-3 shadow animate-pulse"
     x-text="message">
</div>