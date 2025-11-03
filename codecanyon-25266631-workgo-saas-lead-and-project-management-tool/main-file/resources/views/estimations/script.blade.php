<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script type="text/javascript" src="{{ asset('custom/js/html2pdf.bundle.min.js') }}"></script>

@auth('web')
    <?php $url =route('estimations.show',$estimation->id); ?>

@endauth

@if(!\Auth::check())
  <?php $urlnonauth =route('pay.estimation',\Illuminate\Support\Facades\Crypt::encrypt($estimation->id));?>
@endif

<script>
  'use strict';

function closeScript() {

        @if( \Auth::guard('web')->check())

        setTimeout(function () {
            window.location.href = '{{ $url }}';
        }, 1000);

    @else
        setTimeout(function () {
            window.location.href = '{{ $urlnonauth }}';
        }, 1000);

    @endif

}

    $(window).on('load', function () {
        var element = document.getElementById('boxes');
        var opt = {
            filename: '{{\App\Models\Utility::estimateNumberFormat($estimation->estimation_id)}}',
            image: {type: 'jpeg', quality: 1},
            html2canvas: {scale: 4, dpi: 72, letterRendering: true},
            jsPDF: {unit: 'in', format: 'A4'}
        };

        html2pdf().set(opt).from(element).save().then(closeScript);
    });


    document.addEventListener('DOMContentLoaded', function () {
    const qrToggle = document.getElementById('is_qr_enabled');

    qrToggle.addEventListener('change', function () {
        const isChecked = this.checked ? 'on' : 'off';

        // Send AJAX request to update setting
        fetch('/update-qrcode-setting', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                is_qr_enabled: isChecked
            })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            // Optional: Handle success response
        })
        .catch(error => {
            console.error('There was a problem with the fetch operation:', error);
            // Optional: Handle error
        });
    });
});
</script>
