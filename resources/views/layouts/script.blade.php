
<script src="{{url('/')}}/assets/js/plugins/toastr-init.js"></script>

<script>
function spinner() {
    //return html = '<div class="spinner-border text-success" role="status"><span class="visually-hidden">Loading...</span></div>';
    return html = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...';
}
function small_spinner() {
    //return html = '<div class="spinner-border text-success" role="status"><span class="visually-hidden">Loading...</span></div>';
    return html = '<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div>';
}
function success_alert(position, icon, title, timer) {
    Swal.fire({
        title: title,
        position: position,
        icon: icon,
        timer: timer,
        showConfirmButton: !1,

    });
}
$('.number_allowed_only').on('input', function () {
    let value = this.value;

    // Remove any character that's not a digit or a dot
    value = value.replace(/[^0-9.]/g, '');

    // Allow only one dot
    const parts = value.split('.');
    if (parts.length > 2) {
        value = parts[0] + '.' + parts[1];
    }

    this.value = value;
});
$('body').on('input', '.number_allowed_only', function () {
    let value = this.value;

    // Remove any character that's not a digit or a dot
    value = value.replace(/[^0-9.]/g, '');

    // Allow only one dot
    const parts = value.split('.');
    if (parts.length > 2) {
        value = parts[0] + '.' + parts[1];
    }

    this.value = value;
});

function dateOnlyFormate(data) {

    const date = new Date(data);
    d = new Intl.DateTimeFormat('en-GB', {year: "numeric", month: "short", day: "2-digit"}).format(date).split(" ").join("-");
    return d;
}


function toast_success(message) {
    //toastr.success(message, "Success");
    toastr.success(
            message,
            "Success",
            {
                showMethod: "slideDown",
                hideMethod: "slideUp",
                positionClass: "toast-middle-center",
                timeOut: 3000}
    );
}
function toast_error(message) {

    toastr.error(
            message,
            "Error",
            {
                showMethod: "slideDown",
                hideMethod: "slideUp",
                positionClass: "toast-middle-center",
                timeOut: 2000}
    );

}
</script>