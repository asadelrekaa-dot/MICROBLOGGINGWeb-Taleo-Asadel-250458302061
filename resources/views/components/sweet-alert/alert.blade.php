<div 
    x-data="{}"
    x-init="
        @if (session()->has('sweet-alert'))
            $nextTick(() => {
                Swal.fire({
                    icon: @json(session('sweet-alert.icon')),
                    title: @json(session('sweet-alert.title')),
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                })
            })
        @endif
    "
></div>
